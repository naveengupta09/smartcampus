<?php
$page_title = 'Backup & Restore';
require_once __DIR__ . '/auth.php';

$backupDir = BASE_PATH . '/backups';
$uploadsDir = BASE_PATH . '/uploads';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$denyFile = $backupDir . '/.htaccess';
if (!is_file($denyFile)) {
    file_put_contents($denyFile, "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n");
}

if (empty($_SESSION['backup_restore_token'])) {
    $_SESSION['backup_restore_token'] = bin2hex(random_bytes(24));
}
$csrfToken = $_SESSION['backup_restore_token'];

function backupRestoreTokenValid()
{
    return isset($_POST['csrf_token'], $_SESSION['backup_restore_token'])
        && hash_equals($_SESSION['backup_restore_token'], $_POST['csrf_token']);
}

function backupRestoreHumanSize($bytes)
{
    $bytes = (float)$bytes;
    $units = ['B', 'KB', 'MB', 'GB'];
    for ($i = 0; $bytes >= 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    return round($bytes, $i === 0 ? 0 : 2) . ' ' . $units[$i];
}

function backupRestoreSafeName($name)
{
    return preg_replace('/[^A-Za-z0-9._-]/', '', basename((string)$name));
}

function backupRestoreListFiles($backupDir)
{
    $files = [];
    foreach (glob($backupDir . '/*.{zip,sql}', GLOB_BRACE) ?: [] as $file) {
        if (!is_file($file)) {
            continue;
        }
        $files[] = [
            'name' => basename($file),
            'path' => $file,
            'size' => filesize($file),
            'time' => filemtime($file),
            'type' => strtolower(pathinfo($file, PATHINFO_EXTENSION)),
        ];
    }
    usort($files, function ($a, $b) {
        return $b['time'] <=> $a['time'];
    });
    return $files;
}

function backupRestoreDumpDatabase(PDO $pdo)
{
    $sql = "-- SmartCampus database backup\n";
    $sql .= "-- Generated at " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);
    foreach ($tables as $tableRow) {
        $table = $tableRow[0];
        $quotedTable = '`' . str_replace('`', '``', $table) . '`';
        $createRow = $pdo->query("SHOW CREATE TABLE $quotedTable")->fetch(PDO::FETCH_ASSOC);
        $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? '';

        $sql .= "DROP TABLE IF EXISTS $quotedTable;\n";
        $sql .= $createSql . ";\n\n";

        $stmt = $pdo->query("SELECT * FROM $quotedTable");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $columns = array_map(function ($column) {
                return '`' . str_replace('`', '``', $column) . '`';
            }, array_keys($row));
            $values = [];
            foreach ($row as $value) {
                $values[] = $value === null ? 'NULL' : $pdo->quote((string)$value);
            }
            $sql .= "INSERT INTO $quotedTable (" . implode(',', $columns) . ") VALUES (" . implode(',', $values) . ");\n";
        }
        $sql .= "\n";
    }

    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
    return $sql;
}

function backupRestoreAddDirectoryToZip(ZipArchive $zip, $dir, $baseDir)
{
    if (!is_dir($dir)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    $baseDir = rtrim(str_replace('\\', '/', realpath($baseDir)), '/') . '/';
    foreach ($iterator as $file) {
        $realPath = str_replace('\\', '/', $file->getRealPath());
        if (strpos($realPath, $baseDir) !== 0) {
            continue;
        }
        $relative = substr($realPath, strlen($baseDir));
        if ($file->isDir()) {
            $zip->addEmptyDir($relative);
        } else {
            $zip->addFile($file->getRealPath(), $relative);
        }
    }
}

function backupRestoreCreateBackup(PDO $pdo, $backupDir, $uploadsDir, $reason = 'manual')
{
    $timestamp = date('Ymd-His');
    $sql = backupRestoreDumpDatabase($pdo);

    if (class_exists('ZipArchive')) {
        $zipPath = $backupDir . '/smartcampus-' . $reason . '-' . $timestamp . '.zip';
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new Exception('Could not create backup zip file.');
        }
        $zip->addFromString('database.sql', $sql);
        $zip->addFromString('manifest.json', json_encode([
            'app' => 'SmartCampus',
            'created_at' => date('c'),
            'reason' => $reason,
            'contains' => ['database.sql', 'uploads/'],
        ], JSON_PRETTY_PRINT));
        if (is_dir($uploadsDir)) {
            backupRestoreAddDirectoryToZip($zip, $uploadsDir, dirname($uploadsDir));
        }
        $zip->close();
        return $zipPath;
    }

    $sqlPath = $backupDir . '/smartcampus-' . $reason . '-' . $timestamp . '.sql';
    file_put_contents($sqlPath, $sql);
    return $sqlPath;
}

function backupRestoreSplitSql($sql)
{
    $statements = [];
    $buffer = '';
    $inString = false;
    $quote = '';
    $length = strlen($sql);

    for ($i = 0; $i < $length; $i++) {
        $char = $sql[$i];
        $next = $i + 1 < $length ? $sql[$i + 1] : '';

        if (!$inString && $char === '-' && $next === '-') {
            while ($i < $length && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }
        if (!$inString && $char === '#') {
            while ($i < $length && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }
        if (!$inString && $char === '/' && $next === '*') {
            $i += 2;
            while ($i < $length - 1 && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                $i++;
            }
            $i++;
            continue;
        }
        if (($char === "'" || $char === '"') && ($i === 0 || $sql[$i - 1] !== '\\')) {
            if (!$inString) {
                $inString = true;
                $quote = $char;
            } elseif ($quote === $char) {
                $inString = false;
                $quote = '';
            }
        }
        if (!$inString && $char === ';') {
            $statement = trim($buffer);
            if ($statement !== '') {
                $statements[] = $statement;
            }
            $buffer = '';
            continue;
        }
        $buffer .= $char;
    }

    $statement = trim($buffer);
    if ($statement !== '') {
        $statements[] = $statement;
    }
    return $statements;
}

function backupRestoreApplySql(PDO $pdo, $sql)
{
    $statements = backupRestoreSplitSql($sql);
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    return count($statements);
}

function backupRestoreExtractUploads(ZipArchive $zip, $destination)
{
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }
    $destinationReal = rtrim(str_replace('\\', '/', realpath($destination)), '/') . '/';

    for ($i = 0; $i < $zip->numFiles; $i++) {
        $entry = $zip->getNameIndex($i);
        $normalized = str_replace('\\', '/', $entry);
        if (strpos($normalized, '../') !== false || strpos($normalized, '/..') !== false) {
            continue;
        }
        if (strpos($normalized, 'uploads/') !== 0) {
            continue;
        }

        $relative = substr($normalized, strlen('uploads/'));
        if ($relative === '') {
            continue;
        }
        $target = $destinationReal . $relative;
        $targetDir = dirname($target);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        if (substr($normalized, -1) === '/') {
            if (!is_dir($target)) {
                mkdir($target, 0755, true);
            }
            continue;
        }
        copy('zip://' . $zip->filename . '#' . $entry, $target);
    }
}

$action = $_GET['action'] ?? '';
if ($action === 'download') {
    $fileName = backupRestoreSafeName($_GET['file'] ?? '');
    $filePath = $backupDir . '/' . $fileName;
    if ($fileName === '' || !is_file($filePath)) {
        $_SESSION['error_message'] = 'Backup file not found.';
        header('Location: ' . url('admin/backup-restore.php'));
        exit;
    }
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!backupRestoreTokenValid()) {
            throw new Exception('Security token expired. Please try again.');
        }

        $postAction = $_POST['action'] ?? '';
        if ($postAction === 'create_backup') {
            $backupPath = backupRestoreCreateBackup($pdo, $backupDir, $uploadsDir, 'manual');
            $_SESSION['success_message'] = 'Backup created successfully: ' . basename($backupPath);
            header('Location: ' . url('admin/backup-restore.php'));
            exit;
        }

        if ($postAction === 'delete_backup') {
            $fileName = backupRestoreSafeName($_POST['file'] ?? '');
            $filePath = $backupDir . '/' . $fileName;
            if ($fileName === '' || !is_file($filePath)) {
                throw new Exception('Backup file not found.');
            }
            unlink($filePath);
            $_SESSION['success_message'] = 'Backup deleted successfully.';
            header('Location: ' . url('admin/backup-restore.php'));
            exit;
        }

        if ($postAction === 'restore_backup') {
            if (trim($_POST['restore_confirmation'] ?? '') !== 'RESTORE') {
                throw new Exception('Type RESTORE to confirm database restore.');
            }
            if (!isset($_FILES['restore_file']) || $_FILES['restore_file']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Please upload a valid .zip or .sql backup file.');
            }

            $extension = strtolower(pathinfo($_FILES['restore_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, ['zip', 'sql'], true)) {
                throw new Exception('Only .zip and .sql backup files are allowed.');
            }

            $preBackup = backupRestoreCreateBackup($pdo, $backupDir, $uploadsDir, 'before-restore');
            $statements = 0;

            if ($extension === 'sql') {
                $sql = file_get_contents($_FILES['restore_file']['tmp_name']);
                $statements = backupRestoreApplySql($pdo, $sql);
            } else {
                if (!class_exists('ZipArchive')) {
                    throw new Exception('ZipArchive is not available on this server.');
                }
                $zip = new ZipArchive();
                if ($zip->open($_FILES['restore_file']['tmp_name']) !== true) {
                    throw new Exception('Could not open uploaded backup zip.');
                }
                $sql = $zip->getFromName('database.sql');
                if ($sql === false) {
                    $zip->close();
                    throw new Exception('Backup zip must contain database.sql.');
                }
                $statements = backupRestoreApplySql($pdo, $sql);
                if (isset($_POST['restore_uploads']) && $_POST['restore_uploads'] === '1') {
                    backupRestoreExtractUploads($zip, $uploadsDir);
                }
                $zip->close();
            }

            $_SESSION['success_message'] = 'Restore completed. Applied ' . $statements . ' SQL statements. Safety backup created: ' . basename($preBackup);
            header('Location: ' . url('admin/backup-restore.php'));
            exit;
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
        header('Location: ' . url('admin/backup-restore.php'));
        exit;
    }
}

$backupFiles = backupRestoreListFiles($backupDir);
$zipAvailable = class_exists('ZipArchive');
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Backup & Restore</h2>
            <p class="text-sm text-slate-500 mt-1">Create safe backups of database and uploads, download them, or restore a backup when needed.</p>
        </div>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <input type="hidden" name="action" value="create_backup">
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-extrabold shadow-sm">
                <i class="fa-solid fa-cloud-arrow-down"></i>
                Create New Backup
            </button>
        </form>
    </div>

    <?php if (!$zipAvailable): ?>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
            PHP ZipArchive is not available. Database-only .sql backups will work, but uploads zip backup/restore needs ZipArchive enabled on hosting.
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 glass-panel overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-slate-800">Available Backups</h3>
                    <p class="text-xs text-slate-400 mt-1">Stored in protected backups folder.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-extrabold"><?php echo count($backupFiles); ?> files</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Backup File</th>
                            <th class="px-6 py-3">Created</th>
                            <th class="px-6 py-3">Size</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($backupFiles)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                                    <i class="fa-solid fa-box-archive text-3xl block mb-3 opacity-40"></i>
                                    No backups yet. Create one before uploading updates to live site.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($backupFiles as $file): ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-xl <?php echo $file['type'] === 'zip' ? 'bg-blue-50 text-blue-600' : 'bg-emerald-50 text-emerald-600'; ?> flex items-center justify-center">
                                                <i class="fa-solid <?php echo $file['type'] === 'zip' ? 'fa-file-zipper' : 'fa-database'; ?>"></i>
                                            </span>
                                            <div>
                                                <div class="font-bold text-slate-800"><?php echo htmlspecialchars($file['name']); ?></div>
                                                <div class="text-xs text-slate-400 uppercase"><?php echo htmlspecialchars($file['type']); ?> backup</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500 font-semibold"><?php echo date('d M Y, h:i A', $file['time']); ?></td>
                                    <td class="px-6 py-4 text-slate-500 font-semibold"><?php echo backupRestoreHumanSize($file['size']); ?></td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="<?php echo url('admin/backup-restore.php?action=download&file=' . urlencode($file['name'])); ?>" class="px-3 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-extrabold">
                                                <i class="fa-solid fa-download mr-1"></i> Download
                                            </a>
                                            <form method="POST" onsubmit="return confirm('Delete this backup file?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                                <input type="hidden" name="action" value="delete_backup">
                                                <input type="hidden" name="file" value="<?php echo htmlspecialchars($file['name']); ?>">
                                                <button type="submit" class="px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-extrabold">
                                                    <i class="fa-solid fa-trash-can mr-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-panel p-6 space-y-5">
            <div>
                <h3 class="font-extrabold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-rotate-left text-red-500"></i>
                    Restore Backup
                </h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">Restore will replace current database data with the uploaded backup. A safety backup is created automatically before restore starts.</p>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="action" value="restore_backup">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Upload Backup File</label>
                    <input type="file" name="restore_file" accept=".zip,.sql" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Allowed: SmartCampus .zip backup or database .sql backup.</p>
                </div>

                <label class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="restore_uploads" value="1" class="mt-1 rounded border-slate-300">
                    <span>
                        <span class="block text-sm font-bold text-slate-700">Restore uploaded files also</span>
                        <span class="block text-xs text-slate-500 mt-0.5">For zip backups only. Existing files with same names may be overwritten.</span>
                    </span>
                </label>

                <div>
                    <label class="block text-xs font-bold text-red-700 uppercase mb-2">Type RESTORE to confirm</label>
                    <input type="text" name="restore_confirmation" placeholder="RESTORE" required class="w-full bg-white border border-red-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-red-500">
                </div>

                <button type="submit" onclick="return confirm('Restore can replace live data. Continue?');" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-extrabold shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Restore Now
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
