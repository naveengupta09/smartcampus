<?php
// PHP Version: 7.3+ / 8.x
// Dynamic Database Connection Installer and SMTP Guide Panel

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', __DIR__);
$envPath = BASE_PATH . '/.env';
$envExamplePath = BASE_PATH . '/.env.example';
$sqlFilePath = BASE_PATH . '/database_import.sql';

// Check if .env exists, if not copy from example
if (!is_file($envPath) && is_file($envExamplePath)) {
    copy($envExamplePath, $envPath);
}

// Env Parser
function getEnvConfig($path) {
    $config = [];
    if (is_file($path)) {
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = explode('=', $line, 2);
            $value = trim($value);
            if ((strpos($value, '"') === 0 && substr($value, -1) === '"') || (strpos($value, "'") === 0 && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }
            $config[trim($key)] = $value;
        }
    }
    return $config;
}

// Env Writer
function setEnvConfig($path, $data) {
    $content = "";
    $keysFound = [];
    if (is_file($path)) {
        $lines = file($path);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
                $content .= $line;
                continue;
            }
            list($key, $val) = explode('=', $trimmed, 2);
            $key = trim($key);
            if (array_key_exists($key, $data)) {
                $content .= "{$key}=\"{$data[$key]}\"\r\n";
                $keysFound[$key] = true;
            } else {
                $content .= $line;
            }
        }
    }
    // Add any remaining keys
    foreach ($data as $key => $val) {
        if (!isset($keysFound[$key])) {
            $content .= "{$key}=\"{$val}\"\r\n";
        }
    }
    return file_put_contents($path, $content);
}

$currentEnv = getEnvConfig($envPath);
$error = '';
$success = false;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import') {
    $db_host = trim($_POST['db_host'] ?? 'localhost');
    $db_port = trim($_POST['db_port'] ?? '3306');
    $db_name = trim($_POST['db_name'] ?? 'bcacollege');
    $db_user = trim($_POST['db_user'] ?? 'root');
    $db_pass = trim($_POST['db_pass'] ?? '');

    try {
        // 1. Establish connection to MySQL server (without selecting DB first)
        $dsn = "mysql:host=$db_host;port=$db_port;charset=utf8mb4";
        $testPdo = new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]);

        // 2. Create database if it doesn't exist
        $testPdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // 3. Connect to the specific database
        $pdo = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true,
        ]);

        // 4. Update the .env file with the valid configuration
        setEnvConfig($envPath, [
            'DB_HOST' => $db_host,
            'DB_PORT' => $db_port,
            'DB_DATABASE' => $db_name,
            'DB_USERNAME' => $db_user,
            'DB_PASSWORD' => $db_pass,
            'DB_CONNECTION' => 'mysql'
        ]);

        // 5. Read SQL file and execute
        if (!is_file($sqlFilePath)) {
            throw new Exception("SQL import file 'database_import.sql' not found in the root directory.");
        }

        $lines = file($sqlFilePath);
        $queries = [];
        $tempQuery = '';
        foreach ($lines as $line) {
            $trimmed = trim($line);
            
            // Skip empty lines
            if ($trimmed === '') {
                continue;
            }
            
            // Skip standard comments
            if (strpos($trimmed, '--') === 0 || strpos($trimmed, '#') === 0) {
                continue;
            }
            
            // Skip block comments that are just comments (e.g. /* ... */ without a semicolon)
            if (strpos($trimmed, '/*') === 0 && strpos($trimmed, '*/') !== false && substr($trimmed, -1) !== ';') {
                continue;
            }
            
            $tempQuery .= $line;
            if (substr($trimmed, -1) === ';') {
                $queries[] = $tempQuery;
                $tempQuery = '';
            }
        }

        // Execute queries one by one
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        foreach ($queries as $q) {
            if (trim($q) !== '') {
                $pdo->exec($q);
            }
        }
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

        $success = true;
    } catch (PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    } catch (Exception $e) {
        $error = "System Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Campus - Database Setup & SMTP Configuration Manual</title>
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 10% 10%, #f0f4ff 0%, #f8fafc 60%, #e0ebff 100%);
            min-height: 100vh;
            color: #334155;
        }
        .premium-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(226, 232, 240, 0.8);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.06), 0 4px 16px -4px rgba(15, 23, 42, 0.02), 0 0 0 1px rgba(15, 23, 42, 0.02);
        }
        .premium-input {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            transition: all 0.22s ease;
        }
        .premium-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            outline: none;
        }
        .step-badge {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.05);
        }
    </style>
</head>
<body class="py-12 px-4 flex items-center justify-center">

    <div class="w-full max-w-4xl">
        
        <!-- Header Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600/10 border border-blue-500/20 text-blue-600 text-3xl mb-4 shadow-sm ring-8 ring-blue-500/5">
                <i class="fa-solid fa-server"></i>
            </div>
            <h1 class="font-outfit text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight leading-none">Smart Campus Installer</h1>
            <p class="text-slate-500 text-sm mt-2">Dynamic Database Setup Tool & Live Server Configuration Panel</p>
        </div>

        <?php if (!$success): ?>
            <!-- Phase 1: Database Setup Form -->
            <div class="premium-card rounded-3xl p-6 md:p-10">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                    <span class="w-7 h-7 rounded-full step-badge font-extrabold text-sm flex items-center justify-center">1</span>
                    <h2 class="text-lg font-extrabold text-slate-800 font-outfit">Configure & Import Database</h2>
                </div>

                <?php if ($error): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex gap-3 leading-relaxed">
                        <i class="fa-solid fa-circle-exclamation text-base mt-0.5 shrink-0 text-red-500"></i>
                        <div>
                            <strong class="font-bold">Connection Failure:</strong> <?php echo htmlspecialchars($error); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="import">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">Database Host</label>
                            <input type="text" name="db_host" value="<?php echo htmlspecialchars($currentEnv['DB_HOST'] ?? 'localhost'); ?>" required class="w-full premium-input rounded-xl px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">Database Port</label>
                            <input type="text" name="db_port" value="<?php echo htmlspecialchars($currentEnv['DB_PORT'] ?? '3306'); ?>" required class="w-full premium-input rounded-xl px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">MySQL User</label>
                            <input type="text" name="db_user" value="<?php echo htmlspecialchars($currentEnv['DB_USERNAME'] ?? 'root'); ?>" required class="w-full premium-input rounded-xl px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">MySQL Password</label>
                            <input type="password" name="db_pass" value="<?php echo htmlspecialchars($currentEnv['DB_PASSWORD'] ?? ''); ?>" placeholder="Leave empty if none (default local XAMPP)" class="w-full premium-input rounded-xl px-4 py-3 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2 tracking-wider">Database Name</label>
                        <input type="text" name="db_name" value="<?php echo htmlspecialchars($currentEnv['DB_DATABASE'] ?? 'bcacollege'); ?>" required class="w-full premium-input rounded-xl px-4 py-3 text-sm">
                        <p class="text-xs text-slate-500 mt-1.5">If the database doesn't exist, the installer will attempt to create it automatically.</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="text-xs text-slate-500 flex items-center gap-2">
                            <i class="fa-solid fa-file-invoice text-slate-400"></i>
                            Target SQL: <span class="font-mono text-slate-800 font-semibold">database_import.sql</span>
                        </div>
                        <button type="submit" class="w-full md:w-auto px-8 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-650 hover:from-blue-750 hover:to-indigo-750 text-white rounded-xl font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Import & Configure
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="mt-4 text-center">
                <a href="index.php" class="text-xs text-slate-500 hover:text-slate-700 transition-colors">
                    <i class="fa-solid fa-chevron-left mr-1"></i> Go back to home page
                </a>
            </div>

        <?php else: ?>
            <!-- Phase 2: Setup Success & Premium SMTP/App Password Setup Instructions -->
            <div class="premium-card rounded-3xl p-6 md:p-10 space-y-8 animate-fadeIn">
                
                <!-- Success Banner -->
                <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-100 flex flex-col md:flex-row items-center gap-5 text-center md:text-left">
                    <div class="w-14 h-14 rounded-full bg-emerald-100 border border-emerald-200 flex items-center justify-center text-2xl shrink-0 shadow-sm text-emerald-600">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 font-outfit">Database Imported Successfully!</h3>
                        <p class="text-slate-500 text-xs mt-1">Website configurations are updated and credentials have been successfully loaded into the database.</p>
                    </div>
                </div>

                <!-- Credentials block -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200/60">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Default Admin Credentials</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200 uppercase">Super Admin</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="flex flex-col gap-1 p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-black">Admin Email</span>
                            <span class="text-slate-800 font-semibold select-all">admin@letscraftfuture.com</span>
                        </div>
                        <div class="flex flex-col gap-1 p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-black">Admin Mobile</span>
                            <span class="text-slate-800 font-semibold select-all">9999999999</span>
                        </div>
                        <div class="flex flex-col gap-1 p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-black">Admin Password</span>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-800 font-semibold select-all" id="pwd-field">admin123</span>
                                <button onclick="navigator.clipboard.writeText('admin123'); alert('Password copied to clipboard!');" class="text-slate-400 hover:text-slate-600" title="Copy"><i class="fa-solid fa-copy text-xs"></i></button>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1 p-3 bg-white rounded-xl border border-slate-200">
                            <span class="text-[10px] text-slate-400 uppercase font-black">Admin PIN</span>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-800 font-semibold select-all">123456</span>
                                <button onclick="navigator.clipboard.writeText('123456'); alert('PIN copied to clipboard!');" class="text-slate-400 hover:text-slate-600" title="Copy"><i class="fa-solid fa-copy text-xs"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="pt-2 flex justify-center">
                        <a href="admin/login.php" target="_blank" class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-sm transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-to-bracket text-[10px]"></i> Go to Admin Panel <i class="fa-solid fa-up-right-from-square text-[9px] opacity-70"></i>
                        </a>
                    </div>
                </div>

                <!-- SMTP & Google App Password Guide Section -->
                <div x-data="{ tab: 'gmail' }" class="space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-full step-badge font-extrabold text-sm flex items-center justify-center">2</span>
                            <h2 class="text-base font-bold text-slate-800 font-outfit">SMTP Mail Configuration Manual</h2>
                        </div>
                        
                        <!-- Tabs Navigation -->
                        <div class="flex p-0.5 rounded-lg bg-slate-100 border border-slate-200">
                            <button @click="tab = 'gmail'" :class="tab === 'gmail' ? 'bg-white text-slate-800 font-bold shadow-sm' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1 text-xs rounded-md transition-all focus:outline-none flex items-center gap-1.5">
                                <i class="fa-brands fa-google text-red-500"></i> Gmail
                            </button>
                            <button @click="tab = 'hostinger'" :class="tab === 'hostinger' ? 'bg-white text-slate-800 font-bold shadow-sm' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1 text-xs rounded-md transition-all focus:outline-none flex items-center gap-1.5">
                                <i class="fa-solid fa-server text-blue-500"></i> Hostinger
                            </button>
                        </div>
                    </div>

                    <!-- GMAIL SMTP GUIDE -->
                    <div x-show="tab === 'gmail'" class="space-y-6 animate-fadeIn">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">SMTP Host</span>
                                <span class="text-slate-800 text-sm font-semibold select-all">smtp.gmail.com</span>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">SMTP Port / Encryption</span>
                                <span class="text-slate-800 text-sm font-semibold">465 <span class="text-slate-400 font-normal">/</span> SSL</span>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200" title="Do not use normal Gmail password">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">SMTP Password Requirement</span>
                                <span class="text-orange-700 text-xs font-bold flex items-center gap-1"><i class="fa-solid fa-shield-halved"></i> 16-Digit Google App Password</span>
                            </div>
                        </div>

                        <!-- Step-by-step Google App Passwords Guide -->
                        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 space-y-4">
                            <h4 class="text-sm font-bold text-blue-800 flex items-center gap-2"><i class="fa-solid fa-key"></i> How to Get a Google App Password:</h4>
                            
                            <ol class="list-decimal list-inside text-slate-650 text-xs space-y-2.5 leading-relaxed">
                                <li>Open your Google Account settings by clicking the link: <a href="https://myaccount.google.com/security" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 font-bold">Google Security Dashboard <i class="fa-solid fa-up-right-from-square text-[9px]"></i></a></li>
                                <li>Under <strong>"How you sign in to Google"</strong>, ensure that <strong>2-Step Verification</strong> is turned <strong>ON</strong>. (App Passwords option requires 2-Step Verification to be enabled first).</li>
                                <li>Open the App Passwords configuration page directly: <a href="https://myaccount.google.com/apppasswords" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 font-bold">Google App Passwords Settings <i class="fa-solid fa-up-right-from-square text-[9px]"></i></a></li>
                                <li>Sign in if prompted. Enter a custom name for the app in the <strong>"App name"</strong> field (e.g. <code>College Website</code>).</li>
                                <li>Click <strong>Create</strong>. Google will instantly display a 16-character password (e.g., <code>abcd efgh ijkl mnop</code>) inside a yellow box.</li>
                                <li>Copy this 16-character code (spaces can be omitted or included, it handles both).</li>
                            </ol>
                            
                            <div class="p-3.5 rounded-xl bg-orange-50 border border-orange-200 text-orange-850 text-xs flex gap-2">
                                <i class="fa-solid fa-circle-exclamation shrink-0 text-orange-500 text-sm mt-0.5"></i>
                                <span><strong>Warning:</strong> Never input your normal Gmail account password in the SMTP Password field. It will fail. Always use the generated 16-character App Password.</span>
                            </div>
                        </div>

                        <!-- Where to configure info -->
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-3">
                            <h4 class="text-xs font-bold text-slate-450 uppercase tracking-wide">Where to Apply These Settings</h4>
                            <p class="text-slate-600 text-xs">Login to the <a href="admin/login.php" target="_blank" class="text-blue-600 hover:underline font-bold">Admin Panel</a> &rarr; go to <strong>Global Settings</strong> &rarr; click the <strong>SMTP Settings</strong> tab, and fill out:</p>
                            <ul class="list-disc list-inside text-slate-650 text-xs space-y-2 pl-2">
                                <li><strong>SMTP Host</strong>: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">smtp.gmail.com</code></li>
                                <li><strong>SMTP Port</strong>: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">465</code></li>
                                <li><strong>SMTP Encryption</strong>: Select <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">SSL</code></li>
                                <li><strong>SMTP Username</strong>: Your Gmail Address (e.g., <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">yourname@gmail.com</code>)</li>
                                <li><strong>SMTP Password</strong>: The 16-digit code you generated above</li>
                                <li><strong>From Email Address</strong>: Same as your Gmail address</li>
                                <li><strong>From Name</strong>: Your institution name (e.g., <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">BCA College</code>)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- HOSTINGER SMTP GUIDE -->
                    <div x-show="tab === 'hostinger'" class="space-y-6 animate-fadeIn" style="display: none;">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">SMTP Host</span>
                                <span class="text-slate-800 text-sm font-semibold select-all">smtp.hostinger.com</span>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">SMTP Port / Encryption</span>
                                <span class="text-slate-800 text-sm font-semibold">465 <span class="text-slate-400 font-normal">/</span> SSL</span>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                                <span class="block text-[10px] text-slate-400 uppercase font-black mb-1">Alternative Ports</span>
                                <span class="text-slate-800 text-xs font-semibold">587 <span class="text-slate-400 font-normal">/</span> TLS (If 465 is blocked)</span>
                            </div>
                        </div>

                        <!-- Step-by-step Hostinger Email creation guide -->
                        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 space-y-4">
                            <h4 class="text-sm font-bold text-blue-800 flex items-center gap-2"><i class="fa-solid fa-envelope"></i> Creating Email Account on Hostinger:</h4>
                            
                            <ol class="list-decimal list-inside text-slate-650 text-xs space-y-2.5 leading-relaxed">
                                <li>Log in to your **Hostinger hPanel**.</li>
                                <li>Navigate to the **Emails** section in hPanel and select your domain name.</li>
                                <li>Click on **Email Accounts** &rarr; **Create Email Account**.</li>
                                <li>Enter the mailbox name (e.g. <code>info@yourdomain.com</code>) and set a secure password.</li>
                                <li>Save the password securely (this password will be used directly as your SMTP password).</li>
                                <li>Click **Create**. Now scroll down and locate **Configuration Settings** &rarr; **Manual Configuration** to double-check host details (usually `smtp.hostinger.com` or Titan Mail: `smtp.titan.email`).</li>
                            </ol>
                        </div>

                        <!-- Where to configure info -->
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-3">
                            <h4 class="text-xs font-bold text-slate-450 uppercase tracking-wide">Where to Apply These Settings</h4>
                            <p class="text-slate-600 text-xs">Login to the <a href="admin/login.php" target="_blank" class="text-blue-600 hover:underline font-bold">Admin Panel</a> &rarr; go to <strong>Global Settings</strong> &rarr; click the <strong>SMTP Settings</strong> tab, and fill out:</p>
                            <ul class="list-disc list-inside text-slate-650 text-xs space-y-2 pl-2">
                                <li><strong>SMTP Host</strong>: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">smtp.hostinger.com</code></li>
                                <li><strong>SMTP Port</strong>: <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">465</code></li>
                                <li><strong>SMTP Encryption</strong>: Select <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">SSL</code></li>
                                <li><strong>SMTP Username</strong>: Your Hostinger domain email (e.g., <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">info@yourdomain.com</code>)</li>
                                <li><strong>SMTP Password</strong>: The email account password you created in Hostinger</li>
                                <li><strong>From Email Address</strong>: Same as your domain email address</li>
                                <li><strong>From Name</strong>: Your institution name (e.g., <code class="bg-white border border-slate-200 px-1.5 py-0.5 rounded text-slate-800 font-mono text-[11px]">BCA College</code>)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quick actions -->
                <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-xs text-slate-500 font-medium">Please delete <strong>import_database.php</strong> after finishing installation on live server for security.</span>
                    <a href="index.php" class="w-full sm:w-auto px-6 py-3 bg-slate-150 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-xs text-center border border-slate-350 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-house text-[10px]"></i> Go to Homepage
                    </a>
                </div>

            </div>
        <?php endif; ?>

    </div>

    <!-- Alpine JS framework compatibility -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>
