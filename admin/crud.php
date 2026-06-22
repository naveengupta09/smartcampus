<?php
// Unified Declarative CRUD Engine
$type = $_GET['type'] ?? '';
$configs = require_once __DIR__ . '/crud_config.php';

if (empty($type) || !isset($configs[$type])) {
    die("Invalid resource type requested.");
}

$config = $configs[$type];
if ($type === 'board_members') {
    $action_check = $_GET['action'] ?? 'list';
    if ($action_check === 'add' && isset($_GET['committee'])) {
        $config['fields']['type']['default'] = $_GET['committee'];
    }
}
if ($type === 'course_year_cards') {
    $action_check = $_GET['action'] ?? 'list';
    if ($action_check === 'add' && isset($_GET['program'])) {
        $config['fields']['program_code']['default'] = $_GET['program'];
    }
}
$table = $config['table'];
$page_title = $config['plural_title'];

require_once __DIR__ . '/auth.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

function adminParseProgramYears($duration) {
    if (preg_match('/(\d+)/', (string)$duration, $matches)) {
        $years = (int)$matches[1];
        if ($years >= 1 && $years <= 10) {
            return $years;
        }
    }
    return 3;
}

function adminOrdinal($number) {
    $number = (int)$number;
    $mod100 = $number % 100;
    if ($mod100 >= 11 && $mod100 <= 13) {
        return $number . 'th';
    }
    switch ($number % 10) {
        case 1:
            return $number . 'st';
        case 2:
            return $number . 'nd';
        case 3:
            return $number . 'rd';
        default:
            return $number . 'th';
    }
}

function adminRomanNumeral($number) {
    $map = [
        10 => 'X',
        9 => 'IX',
        8 => 'VIII',
        7 => 'VII',
        6 => 'VI',
        5 => 'V',
        4 => 'IV',
        3 => 'III',
        2 => 'II',
        1 => 'I',
    ];
    $number = (int)$number;
    if ($number < 1 || $number > 10) {
        return (string)$number;
    }
    return $map[$number];
}

function adminGenerateProgramFees($pdo, $programId, $duration) {
    $programId = (int)$programId;
    if ($programId <= 0) {
        return 0;
    }

    $years = adminParseProgramYears($duration);
    $semesterCount = $years * 2;
    $colors = ['green', 'purple', 'blue', 'indigo', 'emerald', 'amber', 'rose'];
    $created = 0;

    $stmt = $pdo->prepare("SELECT `fee_type`, `year_title` FROM `program_fees` WHERE `professional_program_id` = ?");
    $stmt->execute([$programId]);
    $existing = [];
    foreach ($stmt->fetchAll() as $row) {
        $feeType = ($row['fee_type'] ?? 'yearly') === 'semester' ? 'semester' : 'yearly';
        $existing[$feeType . '|' . strtolower(trim($row['year_title'] ?? ''))] = true;
    }

    $insert = $pdo->prepare("INSERT INTO `program_fees` (`professional_program_id`, `fee_type`, `year_title`, `academic_year`, `amount`, `icon`, `color_theme`, `order`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");

    for ($year = 1; $year <= $years; $year++) {
        $title = adminOrdinal($year) . ' Year Course Fee';
        $key = 'yearly|' . strtolower($title);
        if (!isset($existing[$key])) {
            $insert->execute([
                $programId,
                'yearly',
                $title,
                'Year ' . $year . ' of ' . $years,
                'Rs. 0',
                $year === $years ? 'fas fa-user-graduate' : 'fas fa-check-circle',
                $colors[($year - 1) % count($colors)],
                $year
            ]);
            $existing[$key] = true;
            $created++;
        }
    }

    $yearlyTotalTitle = 'Total Course Fee';
    $yearlyTotalKey = 'yearly|' . strtolower($yearlyTotalTitle);
    if (!isset($existing[$yearlyTotalKey])) {
        $insert->execute([
            $programId,
            'yearly',
            $yearlyTotalTitle,
            'Complete ' . $years . '-year program',
            'Rs. 0',
            'fas fa-graduation-cap',
            'total',
            $years + 1
        ]);
        $existing[$yearlyTotalKey] = true;
        $created++;
    }

    for ($semester = 1; $semester <= $semesterCount; $semester++) {
        $title = 'Semester ' . adminRomanNumeral($semester) . ' Course Fee';
        $key = 'semester|' . strtolower($title);
        if (!isset($existing[$key])) {
            $insert->execute([
                $programId,
                'semester',
                $title,
                'Semester ' . $semester . ' of ' . $semesterCount,
                'Rs. 0',
                'fas fa-book-open',
                $colors[($semester - 1) % count($colors)],
                $semester
            ]);
            $existing[$key] = true;
            $created++;
        }
    }

    $semesterTotalTitle = 'Total Semester Wise Fee';
    $semesterTotalKey = 'semester|' . strtolower($semesterTotalTitle);
    if (!isset($existing[$semesterTotalKey])) {
        $insert->execute([
            $programId,
            'semester',
            $semesterTotalTitle,
            'Complete ' . $semesterCount . '-semester program',
            'Rs. 0',
            'fas fa-graduation-cap',
            'total',
            $semesterCount + 1
        ]);
        $created++;
    }

    return $created;
}

function adminParseFeeAmount($amount) {
    $clean = preg_replace('/[^\d.]/', '', (string)$amount);
    if ($clean === '') {
        return 0;
    }
    return (float)$clean;
}

function adminFormatInrAmount($amount) {
    $amount = (int)round((float)$amount);
    $number = (string)$amount;
    if (strlen($number) <= 3) {
        return '₹' . $number;
    }

    $lastThree = substr($number, -3);
    $rest = substr($number, 0, -3);
    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
    return '₹' . $rest . ',' . $lastThree;
}

function adminRecalculateFeeTotals($pdo, $programIds = []) {
    $programIds = array_values(array_unique(array_filter(array_map('intval', $programIds))));
    if (empty($programIds)) {
        return 0;
    }

    $updated = 0;
    $select = $pdo->prepare("SELECT `id`, `fee_type`, `year_title`, `amount`, `color_theme` FROM `program_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC, `id` ASC");
    $update = $pdo->prepare("UPDATE `program_fees` SET `amount` = ?, `updated_at` = NOW() WHERE `id` = ?");

    foreach ($programIds as $programId) {
        $select->execute([$programId]);
        $groups = [];
        foreach ($select->fetchAll() as $row) {
            $feeType = ($row['fee_type'] ?? 'yearly') === 'semester' ? 'semester' : 'yearly';
            $groups[$feeType][] = $row;
        }

        foreach ($groups as $rows) {
            $total = 0;
            $totalRowId = 0;
            foreach ($rows as $row) {
                $isTotal = ($row['color_theme'] ?? '') === 'total' || stripos($row['year_title'] ?? '', 'total') !== false;
                if ($isTotal) {
                    $totalRowId = (int)$row['id'];
                } else {
                    $total += adminParseFeeAmount($row['amount'] ?? '');
                }
            }

            if ($totalRowId > 0) {
                $update->execute([adminFormatInrAmount($total), $totalRowId]);
                $updated++;
            }
        }
    }

    return $updated;
}

function adminPaymentOptionTemplates() {
    return [
        'standard' => [
            'label' => 'Standard 3 Options',
            'rows' => [
                ['title' => 'Option 1: Smart Semester Payments', 'description' => 'Flexible semester-wise payment convenience.', 'color_theme' => 'blue', 'order' => 1],
                ['title' => 'Option 2: Affordable Admission Plans', 'description' => 'Customized down payment solutions for students.', 'color_theme' => 'green', 'order' => 2],
                ['title' => 'Option 3: Financial Assistance', 'description' => 'Loan support available for eligible students.', 'color_theme' => 'purple', 'order' => 3],
            ],
        ],
        'admission' => [
            'label' => 'Admission + Installment Options',
            'rows' => [
                ['title' => 'Admission Booking Plan', 'description' => 'Secure your seat with a convenient admission booking amount.', 'color_theme' => 'blue', 'order' => 1],
                ['title' => 'Semester Installment Plan', 'description' => 'Pay course fees in planned semester installments.', 'color_theme' => 'green', 'order' => 2],
                ['title' => 'One-Time Payment Assistance', 'description' => 'Guidance available for one-time payment and receipt support.', 'color_theme' => 'amber', 'order' => 3],
            ],
        ],
        'support' => [
            'label' => 'Loan + Scholarship Support',
            'rows' => [
                ['title' => 'Education Loan Guidance', 'description' => 'Support for eligible students applying for education loan facilities.', 'color_theme' => 'purple', 'order' => 1],
                ['title' => 'Scholarship Documentation Help', 'description' => 'Assistance with scholarship form and document preparation.', 'color_theme' => 'emerald', 'order' => 2],
                ['title' => 'Financial Counseling', 'description' => 'Personal counseling for available payment and assistance options.', 'color_theme' => 'indigo', 'order' => 3],
            ],
        ],
    ];
}

function adminSlugifyValue($value) {
    $value = strtolower(trim((string)$value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value);
    $value = trim($value, '-');
    return $value !== '' ? $value : 'item';
}

function adminIsHiddenSystemUser($record) {
    if (!is_array($record)) {
        return false;
    }
    $email = strtolower(trim((string)($record['email'] ?? '')));
    $mobile = trim((string)($record['mobile'] ?? ''));
    return $email === 'system-admin@smartcampus.local' || $mobile === '9709059007';
}

// 1. Process Actions (Save Add / Save Edit / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'payment_options' && isset($_POST['payment_template_add'])) {
        try {
            $targetProgram = isset($_POST['template_program']) ? (int)$_POST['template_program'] : 0;
            $templateKey = $_POST['template_key'] ?? 'standard';
            $templates = adminPaymentOptionTemplates();

            if ($targetProgram <= 0 || !isset($templates[$templateKey])) {
                throw new Exception('Please select a valid program and template.');
            }

            $stmtProgram = $pdo->prepare("SELECT COUNT(*) FROM `professional_programs` WHERE `id` = ?");
            $stmtProgram->execute([$targetProgram]);
            if ((int)$stmtProgram->fetchColumn() === 0) {
                throw new Exception('Selected program was not found.');
            }

            $stmtExists = $pdo->prepare("SELECT COUNT(*) FROM `payment_options` WHERE `professional_program_id` = ? AND LOWER(TRIM(`title`)) = LOWER(TRIM(?))");
            $stmtInsert = $pdo->prepare("INSERT INTO `payment_options` (`professional_program_id`, `title`, `description`, `color_theme`, `is_active`, `order`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, 1, ?, NOW(), NOW())");

            $inserted = 0;
            $skipped = 0;
            foreach ($templates[$templateKey]['rows'] as $templateRow) {
                $stmtExists->execute([$targetProgram, $templateRow['title']]);
                if ((int)$stmtExists->fetchColumn() > 0) {
                    $skipped++;
                    continue;
                }
                $stmtInsert->execute([$targetProgram, $templateRow['title'], $templateRow['description'], $templateRow['color_theme'], $templateRow['order']]);
                $inserted++;
            }

            $_SESSION['success_message'] = "Added " . $inserted . " template payment options.";
            if ($skipped > 0) {
                $_SESSION['success_message'] .= " Skipped " . $skipped . " duplicates.";
            }
            header('Location: ' . url("admin/crud.php?type=payment_options&payment_program=" . $targetProgram));
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Template add failed: " . $e->getMessage();
            header('Location: ' . url("admin/crud.php?type=payment_options"));
            exit;
        }
    }

    if ($type === 'payment_options' && isset($_POST['payment_copy_options'])) {
        try {
            $sourceProgram = isset($_POST['copy_source_program']) ? (int)$_POST['copy_source_program'] : 0;
            $targetProgramRaw = $_POST['copy_target_program'] ?? '';
            $copyMode = $_POST['copy_mode'] ?? 'append';

            if ($sourceProgram <= 0) {
                throw new Exception('Please select a source program.');
            }

            $stmtSource = $pdo->prepare("SELECT * FROM `payment_options` WHERE `professional_program_id` = ? ORDER BY `order` ASC, `id` ASC");
            $stmtSource->execute([$sourceProgram]);
            $sourceRows = $stmtSource->fetchAll();
            if (empty($sourceRows)) {
                throw new Exception('Source program has no payment options to copy.');
            }

            if ($targetProgramRaw === 'all') {
                $stmtTargets = $pdo->prepare("SELECT `id` FROM `professional_programs` WHERE `id` != ? ORDER BY `order` ASC, `name` ASC");
                $stmtTargets->execute([$sourceProgram]);
                $targetPrograms = array_map('intval', $stmtTargets->fetchAll(PDO::FETCH_COLUMN));
            } else {
                $targetPrograms = [(int)$targetProgramRaw];
            }
            $targetPrograms = array_values(array_filter($targetPrograms, fn($programId) => $programId > 0 && $programId !== $sourceProgram));
            if (empty($targetPrograms)) {
                throw new Exception('Please select a target program different from source.');
            }

            $stmtDelete = $pdo->prepare("DELETE FROM `payment_options` WHERE `professional_program_id` = ?");
            $stmtExists = $pdo->prepare("SELECT COUNT(*) FROM `payment_options` WHERE `professional_program_id` = ? AND LOWER(TRIM(`title`)) = LOWER(TRIM(?))");
            $stmtInsert = $pdo->prepare("INSERT INTO `payment_options` (`professional_program_id`, `title`, `description`, `color_theme`, `is_active`, `order`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");

            $inserted = 0;
            $skipped = 0;
            foreach ($targetPrograms as $targetProgram) {
                if ($copyMode === 'replace') {
                    $stmtDelete->execute([$targetProgram]);
                }

                foreach ($sourceRows as $sourceRow) {
                    if ($copyMode !== 'replace') {
                        $stmtExists->execute([$targetProgram, $sourceRow['title']]);
                        if ((int)$stmtExists->fetchColumn() > 0) {
                            $skipped++;
                            continue;
                        }
                    }
                    $stmtInsert->execute([
                        $targetProgram,
                        $sourceRow['title'],
                        $sourceRow['description'],
                        $sourceRow['color_theme'],
                        (int)($sourceRow['is_active'] ?? 1),
                        (int)($sourceRow['order'] ?? 0)
                    ]);
                    $inserted++;
                }
            }

            $_SESSION['success_message'] = "Copied " . $inserted . " payment options.";
            if ($skipped > 0) {
                $_SESSION['success_message'] .= " Skipped " . $skipped . " duplicates.";
            }
            header('Location: ' . url("admin/crud.php?type=payment_options"));
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Copy payment options failed: " . $e->getMessage();
            header('Location: ' . url("admin/crud.php?type=payment_options"));
            exit;
        }
    }

    if ($type === 'program_fees' && isset($_POST['bulk_fee_update'])) {
        try {
            $feeRows = $_POST['fees'] ?? [];
            $updatedRows = 0;
            $affectedProgramIds = [];
            $stmt_get_program = $pdo->prepare("SELECT `professional_program_id` FROM `program_fees` WHERE `id` = ? LIMIT 1");
            $stmt_update_fee = $pdo->prepare("UPDATE `program_fees` SET `academic_year` = ?, `amount` = ?, `updated_at` = NOW() WHERE `id` = ?");

            foreach ($feeRows as $feeId => $feeData) {
                $feeId = (int)$feeId;
                if ($feeId <= 0 || !is_array($feeData)) {
                    continue;
                }

                $academicYear = trim($feeData['academic_year'] ?? '');
                $amount = trim($feeData['amount'] ?? '');

                $stmt_get_program->execute([$feeId]);
                $programId = (int)$stmt_get_program->fetchColumn();
                if ($programId <= 0) {
                    continue;
                }

                $stmt_update_fee->execute([$academicYear, $amount, $feeId]);
                $affectedProgramIds[] = $programId;
                $updatedRows++;
            }

            $totalRows = isset($_POST['auto_total']) ? adminRecalculateFeeTotals($pdo, $affectedProgramIds) : 0;
            $_SESSION['success_message'] = "Updated " . $updatedRows . " visible fee rows.";
            if ($totalRows > 0) {
                $_SESSION['success_message'] .= " Auto-calculated " . $totalRows . " total rows.";
            }

            $redir_url = "admin/crud.php?type=program_fees";
            if (isset($_GET['fee_program'])) {
                $redir_url .= "&fee_program=" . urlencode($_GET['fee_program']);
            }
            if (isset($_GET['fee_type_filter'])) {
                $redir_url .= "&fee_type_filter=" . urlencode($_GET['fee_type_filter']);
            }
            if (isset($_GET['search'])) {
                $redir_url .= "&search=" . urlencode($_GET['search']);
            }
            if (isset($_GET['page'])) {
                $redir_url .= "&page=" . urlencode($_GET['page']);
            }
            header('Location: ' . url($redir_url));
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Bulk fee update failed: " . $e->getMessage();
            header('Location: ' . url("admin/crud.php?type=program_fees"));
            exit;
        }
    }

    if ($type === 'payment_options' && isset($_POST['bulk_payment_update'])) {
        try {
            $paymentRows = $_POST['payment_options'] ?? [];
            $updatedRows = 0;
            $stmt_update_payment = $pdo->prepare("UPDATE `payment_options` SET `title` = ?, `description` = ?, `color_theme` = ?, `is_active` = ?, `order` = ?, `updated_at` = NOW() WHERE `id` = ?");
            $allowedThemes = ['blue', 'green', 'purple', 'indigo', 'emerald', 'amber', 'rose'];
            $visibilityAction = $_POST['bulk_visibility_action'] ?? 'keep';

            foreach ($paymentRows as $paymentId => $paymentData) {
                $paymentId = (int)$paymentId;
                if ($paymentId <= 0 || !is_array($paymentData)) {
                    continue;
                }

                $title = trim($paymentData['title'] ?? '');
                if ($title === '') {
                    continue;
                }

                $description = trim($paymentData['description'] ?? '');
                $colorTheme = $paymentData['color_theme'] ?? 'blue';
                if (!in_array($colorTheme, $allowedThemes, true)) {
                    $colorTheme = 'blue';
                }
                if ($visibilityAction === 'show') {
                    $isActive = 1;
                } elseif ($visibilityAction === 'hide') {
                    $isActive = 0;
                } else {
                    $isActive = isset($paymentData['is_active']) && (string)$paymentData['is_active'] === '0' ? 0 : 1;
                }
                $sortOrder = isset($paymentData['order']) ? (int)$paymentData['order'] : 0;

                $stmt_update_payment->execute([$title, $description, $colorTheme, $isActive, $sortOrder, $paymentId]);
                $updatedRows++;
            }

            $_SESSION['success_message'] = "Updated " . $updatedRows . " visible payment option rows.";

            $redir_url = "admin/crud.php?type=payment_options";
            if (isset($_GET['payment_program'])) {
                $redir_url .= "&payment_program=" . urlencode($_GET['payment_program']);
            }
            if (isset($_GET['search'])) {
                $redir_url .= "&search=" . urlencode($_GET['search']);
            }
            if (isset($_GET['page'])) {
                $redir_url .= "&page=" . urlencode($_GET['page']);
            }
            header('Location: ' . url($redir_url));
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Bulk payment option update failed: " . $e->getMessage();
            header('Location: ' . url("admin/crud.php?type=payment_options"));
            exit;
        }
    }

    $errors = [];
    $data = [];
    
    // Upload files/images
    $file_fields = [];
    foreach ($config['fields'] as $name => $field) {
        if (in_array($field['type'], ['image', 'file'])) {
            $file_fields[$name] = $field;
        }
    }
    
    // Setup upload directory
    foreach ($file_fields as $name => $field) {
        if (isset($_FILES[$name]) && $_FILES[$name]['error'] === UPLOAD_ERR_OK) {
            $upload_dir = BASE_PATH . '/' . $field['dir'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_tmp = $_FILES[$name]['tmp_name'];
            $original_name = basename($_FILES[$name]['name']);
            $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            $allowedExtensions = array_map('strtolower', $field['allowed_extensions'] ?? []);
            if (empty($allowedExtensions) && $field['type'] === 'image') {
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            }
            if (!empty($allowedExtensions) && !in_array($extension, $allowedExtensions, true)) {
                $errors[] = $field['label'] . " must be one of these file types: " . strtoupper(implode(', ', $allowedExtensions)) . ".";
                continue;
            }

            $allowedMimes = $field['allowed_mimes'] ?? [];
            if (!empty($allowedMimes) && function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = $finfo ? finfo_file($finfo, $file_tmp) : '';
                if ($finfo) {
                    finfo_close($finfo);
                }
                if ($mime !== '' && !in_array($mime, $allowedMimes, true)) {
                    $errors[] = $field['label'] . " file content is not a valid allowed format.";
                    continue;
                }
            }

            $safe_original_name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $original_name);
            $file_name = time() . '_' . $name . '_' . $safe_original_name;
            $relative_path = $field['dir'] . '/' . $file_name;
            $target_file = $upload_dir . '/' . $file_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                $data[$name] = $relative_path;
            } else {
                $errors[] = "Failed to upload file for " . $field['label'];
            }
        }
    }

    $remove_file_fields = [];
    if ($action === 'edit' && !empty($_POST['remove_file']) && is_array($_POST['remove_file'])) {
        foreach ($_POST['remove_file'] as $name => $removeValue) {
            if (isset($file_fields[$name]) && !isset($data[$name]) && (string)$removeValue === '1') {
                $data[$name] = null;
                $remove_file_fields[$name] = true;
            }
        }
    }

    // Process Text & Select Fields
    foreach ($config['fields'] as $name => $field) {
        // Skip handling of file fields if no new upload happened
        if (in_array($field['type'], ['image', 'file'])) {
            if (!isset($data[$name]) && $action === 'add' && ($field['required'] ?? false)) {
                $errors[] = $field['label'] . " is required.";
            }
            continue;
        }
        
        $val = isset($_POST[$name]) ? trim($_POST[$name]) : '';
        
        // Handle password/pin updates
        if (in_array($field['type'], ['password', 'password_pin'])) {
            if ($action === 'add' && empty($val)) {
                $errors[] = $field['label'] . " is required.";
            } elseif (!empty($val)) {
                if ($field['type'] === 'password_pin' && !preg_match('/^\d{6}$/', $val)) {
                    $errors[] = $field['label'] . " must be exactly 6 digits.";
                } else {
                    $data[$name] = password_hash($val, PASSWORD_BCRYPT);
                }
            }
            continue;
        }
        
        // Check required fields
        if (($field['required'] ?? false) && $val === '') {
            $errors[] = $field['label'] . " is required.";
        } else {
            $data[$name] = $val;
        }
    }

    if (in_array($type, ['notice_categories', 'document_categories'], true)) {
        $data['name'] = trim($data['name'] ?? '');
        $data['slug'] = adminSlugifyValue($data['slug'] ?? $data['name']);
        if ($data['name'] === '') {
            $errors[] = "Category Name is required.";
        }
    }
    
    // Execute DB insertion or modification
    if (empty($errors)) {
        try {
            if ($action === 'add') {
                // Insert Query
                $cols = array_keys($data);
                $placeholders = array_fill(0, count($cols), '?');
                $sql = "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`, `created_at`, `updated_at`) VALUES (" . implode(", ", $placeholders) . ", NOW(), NOW())";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_values($data));
                $newId = (int)$pdo->lastInsertId();
                $generatedFees = 0;
                if ($type === 'professional_programs') {
                    $generatedFees = adminGenerateProgramFees($pdo, $newId, $data['duration'] ?? '');
                }
                
                $_SESSION['success_message'] = "New " . $config['title'] . " created successfully!";
                if ($generatedFees > 0) {
                    $_SESSION['success_message'] .= " Auto-generated " . $generatedFees . " yearly/semester fee rows.";
                }
                $redir_url = "admin/crud.php?type=$type";
                if ($type === 'board_members') {
                    $redir_url .= "&committee=" . urlencode($data['type'] ?? 'adc');
                } elseif ($type === 'course_year_cards') {
                    $redir_url .= "&program=" . urlencode($data['program_code'] ?? 'BCA');
                }
                header('Location: ' . url($redir_url));
                exit;
                
            } elseif ($action === 'edit' && $id > 0) {
                // Fetch existing record to delete old files if replaced
                $stmt_old = $pdo->prepare("SELECT * FROM `$table` WHERE `id` = ? LIMIT 1");
                $stmt_old->execute([$id]);
                $old_record = $stmt_old->fetch();
                
                // Update Query
                $updates = [];
                $params = [];
                foreach ($data as $col => $val) {
                    $updates[] = "`$col` = ?";
                    $params[] = $val;
                    
                    // Delete old file/image if replaced or explicitly removed.
                    if (isset($file_fields[$col]) && $old_record && !empty($old_record[$col]) && (isset($remove_file_fields[$col]) || $val !== $old_record[$col])) {
                        $old_path = BASE_PATH . '/' . $old_record[$col];
                        if (is_file($old_path)) {
                            @unlink($old_path);
                        }
                    }
                }
                
                if (!empty($updates)) {
                    $sql = "UPDATE `$table` SET " . implode(", ", $updates) . ", `updated_at` = NOW() WHERE `id` = ?";
                    $params[] = $id;
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                }
                $generatedFees = 0;
                if ($type === 'professional_programs') {
                    $generatedFees = adminGenerateProgramFees($pdo, $id, $data['duration'] ?? ($old_record['duration'] ?? ''));
                }
                
                $_SESSION['success_message'] = $config['title'] . " updated successfully!";
                if ($generatedFees > 0) {
                    $_SESSION['success_message'] .= " Auto-generated " . $generatedFees . " missing yearly/semester fee rows.";
                }
                $redir_url = "admin/crud.php?type=$type";
                if ($type === 'board_members') {
                    $redir_url .= "&committee=" . urlencode($data['type'] ?? 'adc');
                } elseif ($type === 'course_year_cards') {
                    $redir_url .= "&program=" . urlencode($data['program_code'] ?? 'BCA');
                }
                header('Location: ' . url($redir_url));
                exit;
            }
        } catch (Exception $e) {
            $errors[] = "Database operation failed: " . $e->getMessage();
        }
    }
}

// Handle Record Deletion
if ($action === 'delete' && $id > 0) {
    try {
        // Fetch record to delete attached files
        $stmt_rec = $pdo->prepare("SELECT * FROM `$table` WHERE `id` = ? LIMIT 1");
        $stmt_rec->execute([$id]);
        $record = $stmt_rec->fetch();
        
        if ($record) {
            if ($type === 'users' && adminIsHiddenSystemUser($record)) {
                $_SESSION['error_message'] = "System admin account is protected and cannot be deleted.";
                header('Location: ' . url("admin/crud.php?type=users"));
                exit;
            }

            // Delete attached files
            foreach ($config['fields'] as $name => $field) {
                if (in_array($field['type'], ['image', 'file']) && !empty($record[$name])) {
                    $file_path = BASE_PATH . '/' . $record[$name];
                    if (is_file($file_path)) {
                        @unlink($file_path);
                    }
                }
            }
            
            // Delete from DB
            $stmt_del = $pdo->prepare("DELETE FROM `$table` WHERE `id` = ?");
            $stmt_del->execute([$id]);
            
            $_SESSION['success_message'] = $config['title'] . " deleted successfully!";
            
            $redir_url = "admin/crud.php?type=$type";
            if ($type === 'board_members') {
                $redir_url .= "&committee=" . urlencode($record['type'] ?? 'adc');
            } elseif ($type === 'course_year_cards') {
                $redir_url .= "&program=" . urlencode($record['program_code'] ?? 'BCA');
            }
            header('Location: ' . url($redir_url));
            exit;
        } else {
            $_SESSION['error_message'] = "Record not found.";
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Failed to delete: " . $e->getMessage();
    }
    $redir_url = "admin/crud.php?type=$type";
    if ($type === 'board_members' && isset($_GET['committee'])) {
        $redir_url .= "&committee=" . urlencode($_GET['committee']);
    } elseif ($type === 'course_year_cards' && isset($_GET['program'])) {
        $redir_url .= "&program=" . urlencode($_GET['program']);
    }
    header('Location: ' . url($redir_url));
    exit;
}

// 2. Fetch data if Editing
$edit_data = [];
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `id` = ? LIMIT 1");
    $stmt->execute([$id]);
    $edit_data = $stmt->fetch();
    if (!$edit_data) {
        die("Record not found.");
    }
    if ($type === 'users' && adminIsHiddenSystemUser($edit_data)) {
        $_SESSION['error_message'] = "System admin account is hidden and cannot be edited from this panel.";
        header('Location: ' . url("admin/crud.php?type=users"));
        exit;
    }
}

// 3. Render Views
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6">

    <!-- View: ADD / EDIT Form -->
    <?php if (in_array($action, ['add', 'edit'])): ?>
        
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight"><?php echo $action === 'edit' ? 'Edit' : 'Add New'; ?> <?php echo $config['title']; ?></h2>
                <p class="text-xs text-slate-500 mt-1">Please fill out all required details below to save updates to the database.</p>
            </div>
            <a href="<?php echo url("admin/crud.php?type=$type"); ?>" class="px-4 py-2 border border-slate-350 bg-white hover:bg-slate-50 rounded-xl text-slate-700 font-bold text-sm shadow-sm transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i> Back to List
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 space-y-1 shadow-sm">
                <div class="font-bold flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-circle-exclamation text-lg"></i> Validation errors occurred:
                </div>
                <ul class="list-disc pl-5 text-sm">
                    <?php foreach($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="glass-panel p-6 md:p-8">
            <form action="<?php echo url("admin/crud.php?type=$type&action=$action&id=$id"); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($config['fields'] as $name => $field): ?>
                        
                        <!-- Determine width of inputs -->
                        <div class="<?php echo in_array($field['type'], ['textarea', 'image', 'file']) ? 'md:col-span-2' : ''; ?>">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">
                                <?php echo htmlspecialchars($field['label']); ?>
                                <?php echo ($field['required'] ?? false) ? '<span class="text-red-500">*</span>' : ''; ?>
                            </label>

                            <!-- Render fields based on type -->
                            <?php if ($field['type'] === 'text'): ?>
                                <input type="text" name="<?php echo $name; ?>" value="<?php echo htmlspecialchars($_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? ''); ?>" placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>" <?php echo ($field['required'] ?? false) ? 'required' : ''; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            
                            <?php elseif ($field['type'] === 'text_datalist'): ?>
                                <?php
                                $current_val = $_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? '';
                                $datalist_id = 'list_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $type . '_' . $name);
                                $datalist_options = $field['options'] ?? [];

                                if (!empty($field['dynamic_distinct'])) {
                                    $distinct_table = $field['dynamic_distinct']['table'] ?? $table;
                                    $distinct_column = $field['dynamic_distinct']['column'] ?? $name;
                                    try {
                                        $distinct_stmt = $pdo->query("SELECT DISTINCT `$distinct_column` AS option_value FROM `$distinct_table` WHERE `$distinct_column` IS NOT NULL AND `$distinct_column` != '' ORDER BY `$distinct_column` ASC");
                                        foreach ($distinct_stmt->fetchAll() as $distinct_row) {
                                            $option_value = trim($distinct_row['option_value'] ?? '');
                                            if ($option_value !== '' && !isset($datalist_options[$option_value])) {
                                                $datalist_options[$option_value] = $option_value;
                                            }
                                        }
                                    } catch (Exception $e) {
                                        // Keep configured options if dynamic loading fails.
                                    }
                                }

                                if ($current_val !== '' && !isset($datalist_options[$current_val])) {
                                    $datalist_options[$current_val] = $current_val;
                                }
                                ?>
                                <input type="text" name="<?php echo $name; ?>" list="<?php echo htmlspecialchars($datalist_id); ?>" value="<?php echo htmlspecialchars($current_val); ?>" placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>" <?php echo ($field['required'] ?? false) ? 'required' : ''; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                                <datalist id="<?php echo htmlspecialchars($datalist_id); ?>">
                                    <?php foreach ($datalist_options as $val => $lbl): ?>
                                        <option value="<?php echo htmlspecialchars($val); ?>"><?php echo htmlspecialchars($lbl); ?></option>
                                    <?php endforeach; ?>
                                </datalist>
                                <p class="text-xs text-slate-400 mt-1">
                                    <?php
                                    if ($type === 'notices') {
                                        echo 'Select an existing notice category or create/manage categories from Notice Categories.';
                                    } elseif ($type === 'documents') {
                                        echo 'Select an existing regulatory document category or create/manage categories from Regulatory Document Categories.';
                                    } else {
                                        echo 'Select existing category or type a new one to create a new gallery tab.';
                                    }
                                    ?>
                                </p>

                            <?php elseif ($field['type'] === 'number'): ?>
                                <input type="number" name="<?php echo $name; ?>" value="<?php echo htmlspecialchars($_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? ''); ?>" <?php echo ($field['required'] ?? false) ? 'required' : ''; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            
                            <?php elseif ($field['type'] === 'date'): ?>
                                <input type="date" name="<?php echo $name; ?>" value="<?php echo htmlspecialchars($_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? ''); ?>" <?php echo ($field['required'] ?? false) ? 'required' : ''; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">

                            <?php elseif ($field['type'] === 'textarea'): ?>
                                <textarea name="<?php echo $name; ?>" rows="5" <?php echo ($field['required'] ?? false) ? 'required' : ''; ?> placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? ''); ?></textarea>
                            
                            <?php elseif ($field['type'] === 'select'): ?>
                                <select name="<?php echo $name; ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                                    <?php foreach ($field['options'] as $val => $lbl): ?>
                                        <option value="<?php echo $val; ?>" <?php echo (string)($_POST[$name] ?? $edit_data[$name] ?? $field['default'] ?? '') === (string)$val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            
                            <?php elseif ($field['type'] === 'select_relation'): ?>
                                <?php
                                $rel = $field['relation'];
                                $rel_table = $rel['table'];
                                $rel_key = $rel['key'];
                                $rel_val = $rel['value'];
                                
                                try {
                                    $relation_order = $rel_table === 'professional_programs' ? ' ORDER BY `order` ASC, `name` ASC' : '';
                                    $relations_list = $pdo->query("SELECT `$rel_key`, `$rel_val` FROM `$rel_table`$relation_order")->fetchAll();
                                } catch (Exception $e) {
                                    $relations_list = [];
                                }
                                ?>
                                <select name="<?php echo $name; ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                                    <option value="">Select Option...</option>
                                    <?php foreach ($relations_list as $row): ?>
                                        <option value="<?php echo $row[$rel_key]; ?>" <?php echo (string)($_POST[$name] ?? $edit_data[$name] ?? '') === (string)$row[$rel_key] ? 'selected' : ''; ?>><?php echo htmlspecialchars($row[$rel_val]); ?></option>
                                    <?php endforeach; ?>
                                </select>

                            <?php elseif (in_array($field['type'], ['image', 'file'])): ?>
                                <input type="file" name="<?php echo $name; ?>" <?php echo !empty($field['accept']) ? 'accept="' . htmlspecialchars($field['accept']) . '"' : ''; ?> <?php echo ($action === 'add' && ($field['required'] ?? false)) ? 'required' : ''; ?> class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                
                                <?php if ($action === 'edit' && !empty($edit_data[$name])): ?>
                                    <div class="mt-4 p-3 bg-slate-50 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center gap-4">
                                        <?php if ($field['type'] === 'image'): ?>
                                            <img src="<?php echo asset($edit_data[$name]); ?>" class="h-16 w-24 object-cover rounded shadow-sm">
                                        <?php else: ?>
                                            <i class="fa-solid fa-file-lines text-2xl text-blue-600"></i>
                                        <?php endif; ?>
                                        <div class="text-xs font-semibold text-slate-550 flex-1 min-w-0">
                                            <span class="block text-[10px] text-slate-400 uppercase">Existing File Path</span>
                                            <a href="<?php echo asset($edit_data[$name]); ?>" target="_blank" class="text-blue-650 hover:underline"><?php echo htmlspecialchars($edit_data[$name]); ?></a>
                                        </div>
                                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-50 border border-red-100 text-red-700 text-xs font-extrabold cursor-pointer hover:bg-red-100 transition-colors">
                                            <input type="checkbox" name="remove_file[<?php echo htmlspecialchars($name); ?>]" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                            Remove uploaded file
                                        </label>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-2">Upload a new file to replace it, or tick remove and save to delete only the attached file.</p>
                                <?php endif; ?>

                            <?php elseif (in_array($field['type'], ['password', 'password_pin'])): ?>
                                <input type="password" name="<?php echo $name; ?>" placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>" <?php echo ($action === 'add' && ($field['required'] ?? false)) ? 'required' : ''; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pt-6 border-t border-slate-200 flex justify-end gap-3 bg-slate-50/50 -mx-6 -mb-6 p-6 md:-mx-8 md:-mb-8 md:p-8">
                    <a href="<?php echo url("admin/crud.php?type=$type"); ?>" class="px-5 py-2.5 border border-slate-300 text-slate-650 hover:bg-slate-100 rounded-xl font-bold text-sm transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                        <i class="fa-solid fa-save mr-1.5"></i> Save Details
                    </button>
                </div>

            </form>
        </div>

    <!-- View: LIST Records -->
    <?php else: ?>
        
        <?php
        // Fetch and setup lists
        $search = trim($_GET['search'] ?? '');
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = in_array($type, ['program_fees', 'payment_options'], true) ? 50 : 15;
        $offset = ($page - 1) * $limit;
        
        $where = [];
        $params = [];
        
        if ($type === 'board_members') {
            $active_committee = $_GET['committee'] ?? 'adc';
            if (!in_array($active_committee, ['adc', 'arc', 'gsc', 'iqac'])) {
                $active_committee = 'adc';
            }
            $where[] = "`type` = ?";
            $params[] = $active_committee;
        }
        
        if ($type === 'course_year_cards') {
            $active_program = $_GET['program'] ?? 'BCA';
            if (!in_array($active_program, ['BCA', 'BBA', 'MCA', 'MBA'])) {
                $active_program = 'BCA';
            }
            $where[] = "`program_code` = ?";
            $params[] = $active_program;
        }

        if ($type === 'program_fees') {
            $active_fee_program = isset($_GET['fee_program']) ? (int)$_GET['fee_program'] : 0;
            $active_fee_type = $_GET['fee_type_filter'] ?? '';

            if ($active_fee_program > 0) {
                $where[] = "`professional_program_id` = ?";
                $params[] = $active_fee_program;
            }

            if (in_array($active_fee_type, ['yearly', 'semester'], true)) {
                $where[] = "`fee_type` = ?";
                $params[] = $active_fee_type;
            }
        }

        if ($type === 'payment_options') {
            $active_payment_program = isset($_GET['payment_program']) ? (int)$_GET['payment_program'] : 0;

            if ($active_payment_program > 0) {
                $where[] = "`professional_program_id` = ?";
                $params[] = $active_payment_program;
            }
        }

        if ($type === 'users') {
            $where[] = "`email` != ? AND (`mobile` IS NULL OR `mobile` != ?)";
            $params[] = 'system-admin@smartcampus.local';
            $params[] = '9709059007';
        }
        
        if (!empty($search)) {
            $search_cols = [];
            foreach ($config['fields'] as $name => $field) {
                if (in_array($field['type'], ['text', 'textarea', 'text_datalist'])) {
                    $search_cols[] = "`$name` LIKE ?";
                    $params[] = '%' . $search . '%';
                }
            }
            if (!empty($search_cols)) {
                $where[] = '(' . implode(' OR ', $search_cols) . ')';
            }
        }
        
        $where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        try {
            // Count Total
            $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM `$table` $where_sql");
            $stmt_count->execute($params);
            $total_records = $stmt_count->fetchColumn();
            $total_pages = ceil($total_records / $limit);
            if ($total_pages < 1) $total_pages = 1;
            
            // Fetch records
            if ($type === 'program_fees') {
                $order_by = "ORDER BY pp_fee_order.`order` ASC, pp_fee_order.`name` ASC, CASE `$table`.`fee_type` WHEN 'yearly' THEN 1 WHEN 'semester' THEN 2 ELSE 3 END ASC, `$table`.`order` ASC, `$table`.`id` ASC";
                $sql = "SELECT `$table`.* FROM `$table` LEFT JOIN `professional_programs` pp_fee_order ON pp_fee_order.`id` = `$table`.`professional_program_id` $where_sql $order_by LIMIT $limit OFFSET $offset";
            } elseif ($type === 'program_other_fees') {
                $order_by = "ORDER BY pp_other_fee_order.`order` ASC, pp_other_fee_order.`name` ASC, `$table`.`order` ASC, `$table`.`id` ASC";
                $sql = "SELECT `$table`.* FROM `$table` LEFT JOIN `professional_programs` pp_other_fee_order ON pp_other_fee_order.`id` = `$table`.`professional_program_id` $where_sql $order_by LIMIT $limit OFFSET $offset";
            } elseif ($type === 'payment_options') {
                $order_by = "ORDER BY pp_payment_order.`order` ASC, pp_payment_order.`name` ASC, `$table`.`order` ASC, `$table`.`id` ASC";
                $sql = "SELECT `$table`.* FROM `$table` LEFT JOIN `professional_programs` pp_payment_order ON pp_payment_order.`id` = `$table`.`professional_program_id` $where_sql $order_by LIMIT $limit OFFSET $offset";
            } else {
                $order_by = isset($config['fields']['order']) ? 'ORDER BY `order` ASC, `id` DESC' : 'ORDER BY `id` DESC';
                $sql = "SELECT * FROM `$table` $where_sql $order_by LIMIT $limit OFFSET $offset";
            }
            $stmt_data = $pdo->prepare($sql);
            $stmt_data->execute($params);
            $records = $stmt_data->fetchAll();
        } catch (Exception $e) {
            die("Database query failed: " . $e->getMessage());
        }
        ?>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manage <?php echo $config['plural_title']; ?></h2>
                <p class="text-sm text-slate-500 mt-1">Configure records, upload resource media, order columns, and edit dynamic elements.</p>
            </div>
            
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <form action="<?php echo url("admin/crud.php"); ?>" method="GET" class="flex gap-2">
                    <input type="hidden" name="type" value="<?php echo $type; ?>">
                    <?php if ($type === 'board_members'): ?>
                        <input type="hidden" name="committee" value="<?php echo htmlspecialchars($_GET['committee'] ?? 'adc'); ?>">
                    <?php elseif ($type === 'course_year_cards'): ?>
                        <input type="hidden" name="program" value="<?php echo htmlspecialchars($_GET['program'] ?? 'BCA'); ?>">
                    <?php elseif ($type === 'program_fees'): ?>
                        <input type="hidden" name="fee_program" value="<?php echo htmlspecialchars($_GET['fee_program'] ?? '0'); ?>">
                        <input type="hidden" name="fee_type_filter" value="<?php echo htmlspecialchars($_GET['fee_type_filter'] ?? ''); ?>">
                    <?php elseif ($type === 'payment_options'): ?>
                        <input type="hidden" name="payment_program" value="<?php echo htmlspecialchars($_GET['payment_program'] ?? '0'); ?>">
                    <?php endif; ?>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search records..." class="bg-white border border-slate-350 rounded-xl px-4 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-500 w-52 shadow-sm">
                    <button type="submit" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-bold text-sm shadow-sm transition-colors">
                        <i class="fa-solid fa-search"></i>
                    </button>
                    <?php if(!empty($search)): ?>
                        <?php
                        $clear_url = url("admin/crud.php?type=$type");
                        if ($type === 'board_members') {
                            $clear_url .= "&committee=" . urlencode($_GET['committee'] ?? 'adc');
                        } elseif ($type === 'course_year_cards') {
                            $clear_url .= "&program=" . urlencode($_GET['program'] ?? 'BCA');
                        } elseif ($type === 'program_fees') {
                            $clear_url .= "&fee_program=" . urlencode($_GET['fee_program'] ?? '0') . "&fee_type_filter=" . urlencode($_GET['fee_type_filter'] ?? '');
                        } elseif ($type === 'payment_options') {
                            $clear_url .= "&payment_program=" . urlencode($_GET['payment_program'] ?? '0');
                        }
                        ?>
                        <a href="<?php echo $clear_url; ?>" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-bold text-sm transition-colors">Clear</a>
                    <?php endif; ?>
                </form>

                <?php
                $add_url = url("admin/crud.php?type=$type&action=add");
                if ($type === 'board_members') {
                    $add_url .= "&committee=" . urlencode($_GET['committee'] ?? 'adc');
                } elseif ($type === 'course_year_cards') {
                    $add_url .= "&program=" . urlencode($_GET['program'] ?? 'BCA');
                }
                ?>
                <a href="<?php echo $add_url; ?>" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-plus text-xs"></i> Add New
                </a>
            </div>
        </div>

        <?php if ($type === 'board_members'): ?>
            <?php
            $active_committee = $_GET['committee'] ?? 'adc';
            if (!in_array($active_committee, ['adc', 'arc', 'gsc', 'iqac'])) {
                $active_committee = 'adc';
            }
            $committee_tabs = [
                'adc' => ['label' => 'Anti-Discrimination Cell (ADC)', 'icon' => 'fa-scale-balanced'],
                'arc' => ['label' => 'Anti-Ragging Committee (ARC)', 'icon' => 'fa-shield-halved'],
                'gsc' => ['label' => 'Gender Sensitization Cell (GSC)', 'icon' => 'fa-venus-mars'],
                'iqac' => ['label' => 'IQAC Committee (IQAC)', 'icon' => 'fa-users-gear']
            ];
            ?>
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-px mb-4">
                <?php foreach ($committee_tabs as $key => $tab_info): ?>
                    <a href="<?php echo url("admin/crud.php?type=board_members&committee=" . $key); ?>" class="flex items-center gap-2 px-5 py-3 text-sm font-bold border-b-2 transition-all -mb-[2px] <?php echo $active_committee === $key ? 'border-blue-600 text-blue-700 bg-blue-50/30' : 'border-transparent text-slate-550 hover:text-slate-700 hover:border-slate-300'; ?>">
                        <i class="fa-solid <?php echo $tab_info['icon']; ?> text-xs"></i>
                        <?php echo $tab_info['label']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($type === 'course_year_cards'): ?>
            <?php
            $active_program = $_GET['program'] ?? 'BCA';
            if (!in_array($active_program, ['BCA', 'BBA', 'MCA', 'MBA'])) {
                $active_program = 'BCA';
            }
            $program_tabs = [
                'BCA' => ['label' => 'BCA Cards', 'icon' => 'fa-laptop-code'],
                'BBA' => ['label' => 'BBA Cards', 'icon' => 'fa-briefcase'],
                'MCA' => ['label' => 'MCA Cards', 'icon' => 'fa-graduation-cap'],
                'MBA' => ['label' => 'MBA Cards', 'icon' => 'fa-chart-line']
            ];
            ?>
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-px mb-4">
                <?php foreach ($program_tabs as $key => $tab_info): ?>
                    <a href="<?php echo url("admin/crud.php?type=course_year_cards&program=" . $key); ?>" class="flex items-center gap-2 px-5 py-3 text-sm font-bold border-b-2 transition-all -mb-[2px] <?php echo $active_program === $key ? 'border-blue-600 text-blue-700 bg-blue-50/30' : 'border-transparent text-slate-550 hover:text-slate-700 hover:border-slate-300'; ?>">
                        <i class="fa-solid <?php echo $tab_info['icon']; ?> text-xs"></i>
                        <?php echo $tab_info['label']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($type === 'program_fees'): ?>
            <?php
            $active_fee_program = isset($_GET['fee_program']) ? (int)$_GET['fee_program'] : 0;
            $active_fee_type = $_GET['fee_type_filter'] ?? '';
            if (!in_array($active_fee_type, ['yearly', 'semester'], true)) {
                $active_fee_type = '';
            }
            try {
                $fee_programs = $pdo->query("SELECT `id`, `name`, `code` FROM `professional_programs` ORDER BY `order` ASC, `name` ASC")->fetchAll();
            } catch (Exception $e) {
                $fee_programs = [];
            }
            ?>
            <form action="<?php echo url("admin/crud.php"); ?>" method="GET" class="p-4 bg-blue-50/50 border border-blue-100 rounded-2xl flex flex-col lg:flex-row lg:items-end gap-3">
                <input type="hidden" name="type" value="program_fees">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <?php endif; ?>
                <div class="flex-1">
                    <label class="block text-[10px] font-black uppercase tracking-wider text-blue-700 mb-1.5">Filter by Program</label>
                    <select name="fee_program" class="w-full bg-white border border-blue-150 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-500">
                        <option value="0">All Academic Programs</option>
                        <?php foreach ($fee_programs as $fee_program): ?>
                            <option value="<?php echo (int)$fee_program['id']; ?>" <?php echo $active_fee_program === (int)$fee_program['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(strtoupper($fee_program['code']) . ' - ' . $fee_program['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-[10px] font-black uppercase tracking-wider text-blue-700 mb-1.5">Filter by Fee Type</label>
                    <select name="fee_type_filter" class="w-full bg-white border border-blue-150 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-500">
                        <option value="">Yearly + Semester Wise</option>
                        <option value="yearly" <?php echo $active_fee_type === 'yearly' ? 'selected' : ''; ?>>Yearly Fee Only</option>
                        <option value="semester" <?php echo $active_fee_type === 'semester' ? 'selected' : ''; ?>>Semester Wise Fee Only</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                        <i class="fa-solid fa-filter text-xs mr-1.5"></i> Apply
                    </button>
                    <a href="<?php echo url("admin/crud.php?type=program_fees"); ?>" class="px-5 py-2.5 bg-white hover:bg-slate-50 border border-blue-100 text-slate-650 rounded-xl font-bold text-sm transition-colors">
                        Clear
                    </a>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($type === 'payment_options'): ?>
            <?php
            $active_payment_program = isset($_GET['payment_program']) ? (int)$_GET['payment_program'] : 0;
            try {
                $payment_programs = $pdo->query("SELECT `id`, `name`, `code` FROM `professional_programs` ORDER BY `order` ASC, `name` ASC")->fetchAll();
            } catch (Exception $e) {
                $payment_programs = [];
            }
            $payment_templates = adminPaymentOptionTemplates();
            ?>
            <form action="<?php echo url("admin/crud.php"); ?>" method="GET" class="p-4 bg-emerald-50/50 border border-emerald-100 rounded-2xl flex flex-col lg:flex-row lg:items-end gap-3">
                <input type="hidden" name="type" value="payment_options">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <?php endif; ?>
                <div class="flex-1">
                    <label class="block text-[10px] font-black uppercase tracking-wider text-emerald-700 mb-1.5">Filter by Program</label>
                    <select name="payment_program" class="w-full bg-white border border-emerald-150 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                        <option value="0">All Academic Programs</option>
                        <?php foreach ($payment_programs as $payment_program): ?>
                            <option value="<?php echo (int)$payment_program['id']; ?>" <?php echo $active_payment_program === (int)$payment_program['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(strtoupper($payment_program['code']) . ' - ' . $payment_program['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                        <i class="fa-solid fa-filter text-xs mr-1.5"></i> Apply
                    </button>
                    <a href="<?php echo url("admin/crud.php?type=payment_options"); ?>" class="px-5 py-2.5 bg-white hover:bg-slate-50 border border-emerald-100 text-slate-650 rounded-xl font-bold text-sm transition-colors">
                        Clear
                    </a>
                </div>
            </form>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                <form action="<?php echo url("admin/crud.php?type=payment_options"); ?>" method="POST" class="p-4 bg-white border border-slate-200 rounded-2xl shadow-sm space-y-3">
                    <div>
                        <div class="text-sm font-extrabold text-slate-800">Add From Template</div>
                        <div class="text-xs text-slate-500 mt-0.5">Create common payment options for one program without typing each row.</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <select name="template_program" required class="bg-white border border-slate-250 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                            <option value="">Select Program</option>
                            <?php foreach ($payment_programs as $payment_program): ?>
                                <option value="<?php echo (int)$payment_program['id']; ?>"><?php echo htmlspecialchars(strtoupper($payment_program['code']) . ' - ' . $payment_program['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="template_key" class="bg-white border border-slate-250 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                            <?php foreach ($payment_templates as $template_key => $template_info): ?>
                                <option value="<?php echo htmlspecialchars($template_key); ?>"><?php echo htmlspecialchars($template_info['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="payment_template_add" value="1" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                            <i class="fa-solid fa-wand-magic-sparkles text-xs mr-1.5"></i> Add Template
                        </button>
                    </div>
                </form>

                <form action="<?php echo url("admin/crud.php?type=payment_options"); ?>" method="POST" class="p-4 bg-white border border-slate-200 rounded-2xl shadow-sm space-y-3">
                    <div>
                        <div class="text-sm font-extrabold text-slate-800">Copy Payment Options</div>
                        <div class="text-xs text-slate-500 mt-0.5">Copy a course payment setup to another course or all other courses.</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <select name="copy_source_program" required class="bg-white border border-slate-250 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                            <option value="">Source Program</option>
                            <?php foreach ($payment_programs as $payment_program): ?>
                                <option value="<?php echo (int)$payment_program['id']; ?>"><?php echo htmlspecialchars(strtoupper($payment_program['code']) . ' - ' . $payment_program['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="copy_target_program" required class="bg-white border border-slate-250 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                            <option value="">Target Program</option>
                            <option value="all">All Other Programs</option>
                            <?php foreach ($payment_programs as $payment_program): ?>
                                <option value="<?php echo (int)$payment_program['id']; ?>"><?php echo htmlspecialchars(strtoupper($payment_program['code']) . ' - ' . $payment_program['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="copy_mode" class="bg-white border border-slate-250 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">
                            <option value="append">Append missing only</option>
                            <option value="replace">Replace target options</option>
                        </select>
                        <button type="submit" name="payment_copy_options" value="1" onclick="return confirm('Copy payment options now? Replace mode will delete target payment options first.')" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                            <i class="fa-solid fa-copy text-xs mr-1.5"></i> Copy
                        </button>
                    </div>
                </form>
            </div>

            <?php
            try {
                $dup_sql = "SELECT po.`professional_program_id`, pp.`code`, pp.`name`, po.`title`, COUNT(*) AS duplicate_count
                            FROM `payment_options` po
                            LEFT JOIN `professional_programs` pp ON pp.`id` = po.`professional_program_id`
                            " . ($active_payment_program > 0 ? "WHERE po.`professional_program_id` = ?" : "") . "
                            GROUP BY po.`professional_program_id`, LOWER(TRIM(po.`title`))
                            HAVING COUNT(*) > 1
                            ORDER BY pp.`order` ASC, po.`title` ASC";
                $dup_stmt = $pdo->prepare($dup_sql);
                $dup_stmt->execute($active_payment_program > 0 ? [$active_payment_program] : []);
                $payment_duplicates = $dup_stmt->fetchAll();

                $preview_sql = "SELECT po.*, pp.`code`, pp.`name`
                                FROM `payment_options` po
                                LEFT JOIN `professional_programs` pp ON pp.`id` = po.`professional_program_id`
                                WHERE po.`is_active` = 1" . ($active_payment_program > 0 ? " AND po.`professional_program_id` = ?" : "") . "
                                ORDER BY pp.`order` ASC, pp.`name` ASC, po.`order` ASC, po.`id` ASC";
                $preview_stmt = $pdo->prepare($preview_sql);
                $preview_stmt->execute($active_payment_program > 0 ? [$active_payment_program] : []);
                $payment_preview_rows = $preview_stmt->fetchAll();
                $payment_preview_groups = [];
                foreach ($payment_preview_rows as $preview_row) {
                    $payment_preview_groups[$preview_row['professional_program_id']]['program'] = strtoupper($preview_row['code']) . ' - ' . $preview_row['name'];
                    $payment_preview_groups[$preview_row['professional_program_id']]['rows'][] = $preview_row;
                }
            } catch (Exception $e) {
                $payment_duplicates = [];
                $payment_preview_groups = [];
            }
            ?>

            <?php if (!empty($payment_duplicates)): ?>
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800">
                    <div class="font-extrabold text-sm flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Duplicate payment option titles found</div>
                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2 text-xs font-semibold">
                        <?php foreach ($payment_duplicates as $duplicate): ?>
                            <div class="bg-white/70 border border-amber-100 rounded-xl px-3 py-2">
                                <?php echo htmlspecialchars(strtoupper($duplicate['code']) . ' - ' . $duplicate['title']); ?> (<?php echo (int)$duplicate['duplicate_count']; ?>)
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($payment_preview_groups)): ?>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div>
                            <div class="text-sm font-extrabold text-slate-800">Frontend Preview</div>
                            <div class="text-xs text-slate-500 mt-0.5">Only visible payment options are shown here.</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
                        <?php foreach ($payment_preview_groups as $preview_group): ?>
                            <div class="bg-white border border-slate-200 rounded-2xl p-4">
                                <div class="text-xs font-black text-slate-500 uppercase mb-3"><?php echo htmlspecialchars($preview_group['program']); ?></div>
                                <div class="space-y-2">
                                    <?php foreach ($preview_group['rows'] as $preview_option): ?>
                                        <div class="border-l-4 rounded-lg bg-slate-50 px-3 py-2" style="border-color: <?php echo (($preview_option['color_theme'] ?? '') === 'green' || ($preview_option['color_theme'] ?? '') === 'emerald') ? '#16a34a' : ((($preview_option['color_theme'] ?? '') === 'purple') ? '#9333ea' : '#2563eb'); ?>;">
                                            <div class="font-bold text-sm text-slate-900"><?php echo htmlspecialchars($preview_option['title']); ?></div>
                                            <div class="text-xs text-slate-500 mt-0.5"><?php echo htmlspecialchars($preview_option['description'] ?? ''); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Listing Table Grid -->
        <?php if (in_array($type, ['program_fees', 'payment_options'], true)): ?>
            <?php
            $bulk_url = "admin/crud.php?type=$type";
            if ($type === 'program_fees') {
                if (isset($_GET['fee_program'])) {
                    $bulk_url .= "&fee_program=" . urlencode($_GET['fee_program']);
                }
                if (isset($_GET['fee_type_filter'])) {
                    $bulk_url .= "&fee_type_filter=" . urlencode($_GET['fee_type_filter']);
                }
            } elseif ($type === 'payment_options' && isset($_GET['payment_program'])) {
                $bulk_url .= "&payment_program=" . urlencode($_GET['payment_program']);
            }
            if ($search !== '') {
                $bulk_url .= "&search=" . urlencode($search);
            }
            if ($page > 1) {
                $bulk_url .= "&page=" . urlencode((string)$page);
            }
            ?>
            <form action="<?php echo url($bulk_url); ?>" method="POST">
        <?php endif; ?>

        <div class="glass-panel overflow-hidden">
            <?php if (in_array($type, ['program_fees', 'payment_options'], true) && !empty($records)): ?>
                <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <div class="text-sm font-extrabold text-slate-800"><?php echo $type === 'payment_options' ? 'Bulk Payment Options Editor' : 'Bulk Fee Editor'; ?></div>
                        <div class="text-xs text-slate-500 mt-0.5"><?php echo $type === 'payment_options' ? 'Edit payment option titles, descriptions, colors, visibility, and order together.' : 'Edit visible fee labels and amounts, then save all changes together.'; ?></div>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <?php if ($type === 'program_fees'): ?>
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 select-none">
                                <input type="checkbox" name="auto_total" value="1" checked class="rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                Auto update total rows
                            </label>
                            <button type="submit" name="bulk_fee_update" value="1" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                                <i class="fa-solid fa-floppy-disk text-xs mr-1.5"></i> Save Visible Fee Changes
                            </button>
                        <?php else: ?>
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600">
                                Bulk visibility
                                <select name="bulk_visibility_action" class="bg-white border border-slate-250 rounded-lg px-2 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
                                    <option value="keep">Keep row values</option>
                                    <option value="show">Show all visible rows</option>
                                    <option value="hide">Hide all visible rows</option>
                                </select>
                            </label>
                            <span class="text-[11px] font-bold text-slate-400">Drag rows to reorder</span>
                            <button type="submit" name="bulk_payment_update" value="1" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                                <i class="fa-solid fa-floppy-disk text-xs mr-1.5"></i> Save Visible Payment Options
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-500 font-bold uppercase text-xs">
                            <th class="py-4 px-6 w-16">Sr.</th>
                            <?php foreach ($config['list_fields'] as $col): ?>
                                <th class="py-4 px-6">
                                    <?php echo htmlspecialchars($config['fields'][$col]['label'] ?? ucfirst(str_replace('_', ' ', $col))); ?>
                                </th>
                            <?php endforeach; ?>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700" <?php echo $type === 'payment_options' ? 'id="payment-sort-body"' : ''; ?>>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="<?php echo count($config['list_fields']) + 2; ?>" class="py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-inbox text-4xl mb-3 block opacity-30"></i>
                                    No records found in this section.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($records as $recordIndex => $row): ?>
                                <tr class="hover:bg-slate-50/50 transition-colors" <?php echo $type === 'payment_options' ? 'draggable="true" data-payment-row="1"' : ''; ?>>
                                    <td class="py-4 px-6 font-mono font-bold text-xs text-slate-400">
                                        #<?php echo $offset + $recordIndex + 1; ?>
                                    </td>
                                    
                                    <?php foreach ($config['list_fields'] as $col): ?>
                                        <td class="py-4 px-6">
                                            <?php 
                                            $field = $config['fields'][$col] ?? ['type' => 'readonly'];
                                            $val = $row[$col];
                                            
                                            if ($field['type'] === 'image' && !empty($val)) {
                                                echo '<img src="'.asset($val).'" class="h-10 w-16 object-cover rounded border border-slate-200 shadow-sm">';
                                            } 
                                            elseif ($field['type'] === 'file' && !empty($val)) {
                                                echo '<a href="'.asset($val).'" target="_blank" class="inline-flex items-center gap-1 text-blue-600 font-bold hover:underline"><i class="fa-solid fa-file-pdf"></i> View File</a>';
                                            } 
                                            elseif ($type === 'program_fees' && in_array($col, ['academic_year', 'amount'], true)) {
                                                $inputClass = $col === 'amount'
                                                    ? 'w-32 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-blue-500'
                                                    : 'w-56 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-blue-500';
                                                echo '<input type="text" name="fees[' . (int)$row['id'] . '][' . htmlspecialchars($col) . ']" value="' . htmlspecialchars($val ?? '') . '" class="' . $inputClass . '">';
                                                if ($col === 'amount' && (($row['color_theme'] ?? '') === 'total' || stripos($row['year_title'] ?? '', 'total') !== false)) {
                                                    echo '<div class="text-[10px] font-bold text-blue-600 mt-1">Auto-total row</div>';
                                                }
                                            }
                                            elseif ($type === 'payment_options' && in_array($col, ['title', 'description', 'color_theme', 'is_active', 'order'], true)) {
                                                if ($col === 'description') {
                                                    echo '<textarea name="payment_options[' . (int)$row['id'] . '][description]" rows="2" class="w-72 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">' . htmlspecialchars($val ?? '') . '</textarea>';
                                                } elseif ($col === 'color_theme') {
                                                    $themeOptions = $config['fields']['color_theme']['options'] ?? [];
                                                    echo '<select name="payment_options[' . (int)$row['id'] . '][color_theme]" class="w-36 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:border-emerald-500">';
                                                    foreach ($themeOptions as $themeValue => $themeLabel) {
                                                        $selected = (string)$val === (string)$themeValue ? ' selected' : '';
                                                        echo '<option value="' . htmlspecialchars($themeValue) . '"' . $selected . '>' . htmlspecialchars($themeLabel) . '</option>';
                                                    }
                                                    echo '</select>';
                                                } elseif ($col === 'is_active') {
                                                    echo '<select name="payment_options[' . (int)$row['id'] . '][is_active]" class="w-28 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm font-bold text-slate-800 focus:outline-none focus:border-emerald-500">';
                                                    echo '<option value="1"' . ((string)$val === '1' ? ' selected' : '') . '>Visible</option>';
                                                    echo '<option value="0"' . ((string)$val === '0' ? ' selected' : '') . '>Hidden</option>';
                                                    echo '</select>';
                                                } elseif ($col === 'order') {
                                                    echo '<input type="number" name="payment_options[' . (int)$row['id'] . '][order]" value="' . htmlspecialchars($val ?? '0') . '" class="w-20 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-emerald-500">';
                                                } else {
                                                    echo '<input type="text" name="payment_options[' . (int)$row['id'] . '][title]" value="' . htmlspecialchars($val ?? '') . '" class="w-64 bg-white border border-slate-250 rounded-lg px-3 py-2 text-sm font-bold text-slate-900 focus:outline-none focus:border-emerald-500">';
                                                }
                                            }
                                            elseif ($type === 'payment_options' && $col === 'updated_at') {
                                                $updatedText = !empty($val) ? date('d M Y, h:i A', strtotime($val)) : 'Not updated';
                                                echo '<span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500"><i class="fa-regular fa-clock"></i>' . htmlspecialchars($updatedText) . '</span>';
                                            }
                                            elseif ($field['type'] === 'select_relation') {
                                                // Fetch value from relation
                                                $rel = $field['relation'];
                                                $rel_table = $rel['table'];
                                                $rel_key = $rel['key'];
                                                $rel_val = $rel['value'];
                                                
                                                try {
                                                    if (in_array($type, ['program_fees', 'program_other_fees', 'payment_options'], true) && $col === 'professional_program_id') {
                                                        $stmt_rel = $pdo->prepare("SELECT `name`, `code` FROM `professional_programs` WHERE `id` = ? LIMIT 1");
                                                        $stmt_rel->execute([$val]);
                                                        $rel_row = $stmt_rel->fetch();
                                                        if ($rel_row) {
                                                            echo '<span class="inline-flex items-center gap-2">';
                                                            echo '<span class="px-2 py-0.5 rounded-md bg-blue-50 border border-blue-100 text-blue-700 text-[10px] font-black uppercase">' . htmlspecialchars(strtoupper($rel_row['code'])) . '</span>';
                                                            echo '<span class="font-semibold text-slate-700">' . htmlspecialchars($rel_row['name']) . '</span>';
                                                            echo '</span>';
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                    } else {
                                                        $stmt_rel = $pdo->prepare("SELECT `$rel_val` FROM `$rel_table` WHERE `$rel_key` = ? LIMIT 1");
                                                        $stmt_rel->execute([$val]);
                                                        $rel_row = $stmt_rel->fetch();
                                                        echo htmlspecialchars($rel_row ? $rel_row[$rel_val] : 'N/A');
                                                    }
                                                } catch (Exception $e) {
                                                    echo 'N/A';
                                                }
                                            } 
                                            elseif ($field['type'] === 'select' && isset($field['options'][$val])) {
                                                if ($col === 'is_active') {
                                                    if ($val == 1) {
                                                        echo '<span class="inline-flex items-center px-2 py-0.5 rounded bg-green-50 border border-green-200 text-xs font-bold text-green-700">Active</span>';
                                                    } else {
                                                        echo '<span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-50 border border-slate-200 text-xs font-bold text-slate-500">Inactive</span>';
                                                    }
                                                } else {
                                                    if ($type === 'program_fees' && $col === 'fee_type') {
                                                        $badgeClass = $val === 'semester'
                                                            ? 'bg-purple-50 border-purple-100 text-purple-700'
                                                            : 'bg-emerald-50 border-emerald-100 text-emerald-700';
                                                        echo '<span class="inline-flex items-center px-2.5 py-1 rounded-md border text-xs font-bold ' . $badgeClass . '">' . htmlspecialchars($field['options'][$val]) . '</span>';
                                                    } else {
                                                        echo htmlspecialchars($field['options'][$val]);
                                                    }
                                                }
                                            } 
                                            else {
                                                echo htmlspecialchars(substr($val ?? '', 0, 50) . (strlen($val ?? '') > 50 ? '...' : ''));
                                            }
                                            ?>
                                        </td>
                                    <?php endforeach; ?>

                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <?php
                                            $edit_url = url("admin/crud.php?type=$type&action=edit&id=" . $row['id']);
                                            $delete_url = url("admin/crud.php?type=$type&action=delete&id=" . $row['id']);
                                            if ($type === 'board_members') {
                                                $edit_url .= "&committee=" . urlencode($row['type']);
                                                $delete_url .= "&committee=" . urlencode($row['type']);
                                            } elseif ($type === 'course_year_cards') {
                                                $edit_url .= "&program=" . urlencode($row['program_code']);
                                                $delete_url .= "&program=" . urlencode($row['program_code']);
                                            }
                                            ?>
                                            <a href="<?php echo $edit_url; ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors shadow-sm" title="Edit row">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </a>
                                            <a href="<?php echo $delete_url; ?>" onclick="return confirm('Are you sure you want to delete this record permanently?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors shadow-sm" title="Delete row">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (in_array($type, ['program_fees', 'payment_options'], true) && !empty($records)): ?>
                <div class="px-6 py-4 bg-white border-t border-slate-100 flex justify-end">
                    <?php if ($type === 'program_fees'): ?>
                        <button type="submit" name="bulk_fee_update" value="1" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                            <i class="fa-solid fa-floppy-disk text-xs mr-1.5"></i> Save Visible Fee Changes
                        </button>
                    <?php else: ?>
                        <button type="submit" name="bulk_payment_update" value="1" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl font-bold text-sm shadow-sm transition-colors">
                            <i class="fa-solid fa-floppy-disk text-xs mr-1.5"></i> Save Visible Payment Options
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Pagination block -->
            <?php if ($total_pages > 1): ?>
                <?php
                $comm_param = '';
                if ($type === 'board_members') {
                    $comm_param = '&committee=' . urlencode($_GET['committee'] ?? 'adc');
                } elseif ($type === 'course_year_cards') {
                    $comm_param = '&program=' . urlencode($_GET['program'] ?? 'BCA');
                } elseif ($type === 'program_fees') {
                    $comm_param = '&fee_program=' . urlencode($_GET['fee_program'] ?? '0') . '&fee_type_filter=' . urlencode($_GET['fee_type_filter'] ?? '');
                } elseif ($type === 'payment_options') {
                    $comm_param = '&payment_program=' . urlencode($_GET['payment_program'] ?? '0');
                }
                ?>
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center text-xs font-semibold text-slate-500">
                    <span>Showing page <?php echo $page; ?> of <?php echo $total_pages; ?> (Total: <?php echo $total_records; ?> records)</span>
                    <div class="flex gap-1.5">
                        <?php if($page > 1): ?>
                            <a href="<?php echo url("admin/crud.php?type=$type&page=" . ($page-1) . "&search=" . urlencode($search) . $comm_param); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">&laquo; Prev</a>
                        <?php endif; ?>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="<?php echo url("admin/crud.php?type=$type&page=" . $i . "&search=" . urlencode($search) . $comm_param); ?>" class="px-3 py-1.5 border rounded-lg transition-colors <?php echo $i === $page ? 'bg-blue-600 border-blue-600 text-white shadow-sm' : 'border-slate-350 hover:bg-white bg-white'; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        <?php if($page < $total_pages): ?>
                            <a href="<?php echo url("admin/crud.php?type=$type&page=" . ($page+1) . "&search=" . urlencode($search) . $comm_param); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <?php if (in_array($type, ['program_fees', 'payment_options'], true)): ?>
            </form>
        <?php endif; ?>

    <?php endif; ?>

</div>

<?php if ($type === 'payment_options'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('payment-sort-body');
    if (!tbody) return;

    let draggedRow = null;

    function updatePaymentOrderInputs() {
        tbody.querySelectorAll('tr[data-payment-row="1"]').forEach((row, index) => {
            const orderInput = row.querySelector('input[name$="[order]"]');
            if (orderInput) {
                orderInput.value = index + 1;
            }
        });
    }

    tbody.querySelectorAll('tr[data-payment-row="1"]').forEach(row => {
        row.style.cursor = 'grab';
        row.addEventListener('dragstart', () => {
            draggedRow = row;
            row.classList.add('opacity-50');
        });
        row.addEventListener('dragend', () => {
            row.classList.remove('opacity-50');
            draggedRow = null;
            updatePaymentOrderInputs();
        });
        row.addEventListener('dragover', event => {
            event.preventDefault();
            if (!draggedRow || draggedRow === row) return;
            const rect = row.getBoundingClientRect();
            const shouldInsertAfter = event.clientY > rect.top + rect.height / 2;
            tbody.insertBefore(draggedRow, shouldInsertAfter ? row.nextSibling : row);
        });
    });
});
</script>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
