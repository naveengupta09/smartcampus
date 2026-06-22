<?php
// Grievance Form Submission Handler
require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('grievance'));
    exit;
}

$name = trim($_POST['name'] ?? '');
$role = trim($_POST['role'] ?? '');
$student_id = trim($_POST['student_id'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$category = trim($_POST['category'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if (empty($name)) $errors[] = "Name is required.";
if (empty($role)) $errors[] = "Role is required.";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
if (empty($phone)) $errors[] = "Phone number is required.";
if (empty($category)) $errors[] = "Category is required.";
if (empty($message)) $errors[] = "Description of grievance is required.";
if (!verifyTurnstileResponse($_POST['cf-turnstile-response'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '')) {
    $errors[] = "Captcha verification failed. Please try again.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: ' . url('grievance.php#grievanceSection'));
    exit;
}

try {
    // Generate unique reference code in GRV-YYYY-XXXXX format (e.g. GRV-2026-00001)
    $year = date('Y');
    
    // Get the maximum sequential number for the current year
    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM `grievances` WHERE `ref_code` LIKE ?");
    $stmtCount->execute(["GRV-$year-%"]);
    $count = (int)$stmtCount->fetchColumn();
    
    $nextNum = $count + 1;
    do {
        $ref_code = 'GRV-' . $year . '-' . str_pad($nextNum, 5, '0', STR_PAD_LEFT);
        
        // Double check uniqueness in case of concurrent requests or manually entered codes
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM `grievances` WHERE `ref_code` = ?");
        $stmtCheck->execute([$ref_code]);
        $exists = (int)$stmtCheck->fetchColumn() > 0;
        
        if ($exists) {
            $nextNum++;
        }
    } while ($exists);
    
    // Save to Database
    $stmt = $pdo->prepare("INSERT INTO `grievances` (`ref_code`, `name`, `role`, `student_id`, `email`, `phone`, `category`, `message`, `is_resolved`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, NOW(), NOW())");
    $stmt->execute([$ref_code, $name, $role, $student_id !== '' ? $student_id : null, $email, $phone, $category, $message]);

    // Sync to CRM API
    try {
        $crmEndpoint = (!empty($settings['crm_api_endpoint'])) ? $settings['crm_api_endpoint'] : ($env['CRM_API_ENDPOINT'] ?? 'http://localhost/collegecrm/api/v1/submit_grievance.php');
        $crmToken = (!empty($settings['crm_api_token'])) ? $settings['crm_api_token'] : ($env['CRM_API_TOKEN'] ?? 'crm_sec_grievance_token_9823471083427');

        if (!empty($crmEndpoint) && !empty($crmToken)) {
            $payload = [
                'student_name'   => $name,
                'email'          => $email,
                'mobile'         => $phone,
                'roll_no'        => $student_id !== '' ? $student_id : null,
                'grievance_type' => $category,
                'subject'        => 'Grievance regarding ' . $category,
                'description'    => $message
            ];

            $jsonData = json_encode($payload);
            $response = null;
            $httpCode = 0;
            $errorMsg = '';

            if (function_exists('curl_init')) {
                $ch = curl_init($crmEndpoint);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $crmToken,
                    'Content-Length: ' . strlen($jsonData)
                ]);
                curl_setopt($ch, CURLOPT_TIMEOUT, 4);
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $errorMsg = curl_error($ch);
                close_ch_connection: curl_close($ch);
            } else {
                $options = [
                    'http' => [
                        'method'  => 'POST',
                        'header'  => "Content-Type: application/json\r\n" .
                                     "Authorization: Bearer " . $crmToken . "\r\n" .
                                     "Content-Length: " . strlen($jsonData) . "\r\n",
                        'content' => $jsonData,
                        'timeout' => 4,
                        'ignore_errors' => true
                    ]
                ];
                $context = stream_context_create($options);
                $response = @file_get_contents($crmEndpoint, false, $context);
                if (isset($http_response_header)) {
                    preg_match('{HTTP\/\S*\s(\d{3})}', $http_response_header[0], $match);
                    $httpCode = intval($match[1] ?? 0);
                }
            }

            $logDir = BASE_PATH . '/uploads';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            $logFile = $logDir . '/crm_sync.log';
            $timestamp = date('Y-m-d H:i:s');
            
            if ($httpCode === 201 || $httpCode === 200) {
                $logMsg = "[$timestamp] SUCCESS: Grievance $ref_code synced. HTTP $httpCode. Response: $response\n";
                @file_put_contents($logFile, $logMsg, FILE_APPEND);
            } else {
                $logMsg = "[$timestamp] ERROR: Grievance $ref_code sync failed. HTTP $httpCode. Error: $errorMsg. Response: $response\n";
                @file_put_contents($logFile, $logMsg, FILE_APPEND);
                error_log("CRM Sync Failure for $ref_code: HTTP $httpCode - $response");
            }
        }
    } catch (Exception $crmEx) {
        $timestamp = date('Y-m-d H:i:s');
        $logFile = BASE_PATH . '/uploads/crm_sync.log';
        $logMsg = "[$timestamp] EXCEPTION: " . $crmEx->getMessage() . "\n";
        @file_put_contents($logFile, $logMsg, FILE_APPEND);
        error_log("CRM Sync Exception: " . $crmEx->getMessage());
    }

    // Send emails
    $receiverEmail = adminNotificationEmail();
    $collegeName = $settings['college_name'] ?? 'BCA College';
    $adminLink = url('admin/grievances.php');
    $statusLink = url('grievance.php');
    
    // Notification to Admin
    $adminBody = emailTemplate(
        'New Grievance Submitted',
        '<p>A new grievance has been saved in the admin dashboard and is pending review.</p>'
        . '<table style="width:100%;border-collapse:collapse;margin:16px 0;border:1px solid #e2e8f0;">'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;width:170px;">Reference Code</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#b91c1c;">' . emailText($ref_code) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Name</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($name) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Role</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($role) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Student/Employee ID</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($student_id !== '' ? $student_id : 'Not provided') . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Email</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($email) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Phone</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($phone) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Category</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($category) . '</td></tr>'
        . '<tr><td style="padding:10px;background:#f8fafc;font-weight:bold;vertical-align:top;">Details</td><td style="padding:10px;">' . nl2br(emailText($message)) . '</td></tr>'
        . '</table>'
        . '<p><a href="' . emailText($adminLink) . '" style="display:inline-block;background:#b91c1c;color:#ffffff;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:bold;">Open Grievance Dashboard</a></p>',
        '#b91c1c'
    );
    
    sendEmail($receiverEmail, "New Student Grievance: " . $ref_code, $adminBody, $email, $name);

    // Auto-Responder to User
    $userBody = emailTemplate(
        'Grievance Submitted Successfully',
        '<p>Dear ' . emailText($name) . ',</p>'
        . '<p>Your grievance has been registered successfully with the grievance cell.</p>'
        . '<div style="margin:16px 0;padding:14px;background:#fef2f2;border-left:4px solid #b91c1c;border-radius:8px;">'
        . '<p style="margin:0;"><strong>Reference Code:</strong> <span style="font-size:16px;color:#b91c1c;">' . emailText($ref_code) . '</span></p>'
        . '<p style="margin:8px 0 0;"><strong>Category:</strong> ' . emailText($category) . '</p>'
        . '<p style="margin:8px 0 0;"><strong>Status:</strong> Pending review</p>'
        . '</div>'
        . '<p>Please keep this reference code safe. You can use it to track your grievance status online.</p>'
        . '<p><a href="' . emailText($statusLink) . '" style="display:inline-block;background:#b91c1c;color:#ffffff;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:bold;">Track Grievance Status</a></p>'
        . '<p style="margin-top:18px;">Regards,<br><strong>' . emailText($collegeName) . ' Grievance Cell</strong></p>',
        '#b91c1c'
    );
                 
    sendEmail($email, "Grievance Registered: " . $ref_code, $userBody);

    $_SESSION['success'] = "Grievance submitted successfully. Your reference code is: " . $ref_code;
} catch (Exception $e) {
    $_SESSION['errors'] = ["An error occurred while filing your grievance: " . $e->getMessage()];
}

header('Location: ' . url('grievance.php#grievanceSection'));
exit;
