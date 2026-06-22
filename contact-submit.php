<?php
// Contact Form Submission Handler
require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('contact'));
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if (empty($name)) $errors[] = "Name is required.";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
if (empty($phone)) $errors[] = "Phone number is required.";
if (empty($message)) $errors[] = "Message is required.";
if (!verifyTurnstileResponse($_POST['cf-turnstile-response'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '')) {
    $errors[] = "Captcha verification failed. Please try again.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: ' . url('contact.php#contact-main'));
    exit;
}

try {
    // Save to Database
    $stmt = $pdo->prepare("INSERT INTO `contact_messages` (`name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, 0, NOW(), NOW())");
    $stmt->execute([$name, $email, $phone, $subject, $message]);
    $messageId = $pdo->lastInsertId();

    // Send notification emails
    $receiverEmail = adminNotificationEmail();
    $collegeName = $settings['college_name'] ?? 'BCA College';
    $displaySubject = $subject !== '' ? $subject : 'General enquiry';
    $adminLink = url('admin/messages.php');
    
    // Notification to Admin
    $adminBody = emailTemplate(
        'New Contact Enquiry Received',
        '<p>A new contact form entry has been saved in the admin dashboard.</p>'
        . '<table style="width:100%;border-collapse:collapse;margin:16px 0;border:1px solid #e2e8f0;">'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;width:160px;">Dashboard ID</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">#' . emailText($messageId) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Name</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($name) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Email</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($email) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Phone</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($phone) . '</td></tr>'
        . '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:bold;">Subject</td><td style="padding:10px;border-bottom:1px solid #e2e8f0;">' . emailText($displaySubject) . '</td></tr>'
        . '<tr><td style="padding:10px;background:#f8fafc;font-weight:bold;vertical-align:top;">Message</td><td style="padding:10px;">' . nl2br(emailText($message)) . '</td></tr>'
        . '</table>'
        . '<p><a href="' . emailText($adminLink) . '" style="display:inline-block;background:#1d4ed8;color:#ffffff;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:bold;">Open Contact Dashboard</a></p>',
        '#1d4ed8'
    );
    
    sendEmail($receiverEmail, "New Contact Enquiry: " . $displaySubject, $adminBody, $email, $name);

    // Auto-Responder to User
    $userBody = emailTemplate(
        'Thank you for contacting us',
        '<p>Dear ' . emailText($name) . ',</p>'
        . '<p>We have received your enquiry and saved it with our admissions/contact team.</p>'
        . '<div style="margin:16px 0;padding:14px;background:#eff6ff;border-left:4px solid #1d4ed8;border-radius:8px;">'
        . '<p style="margin:0;"><strong>Subject:</strong> ' . emailText($displaySubject) . '</p>'
        . '<p style="margin:8px 0 0;"><strong>Submitted Phone:</strong> ' . emailText($phone) . '</p>'
        . '</div>'
        . '<p>Our team will review your message and contact you shortly using the details provided.</p>'
        . '<p style="margin-top:18px;">Regards,<br><strong>' . emailText($collegeName) . ' Team</strong></p>',
        '#0f766e'
    );
                 
    sendEmail($email, "Acknowledgement: " . $collegeName, $userBody);

    $_SESSION['success'] = "Your message has been sent successfully. We will contact you soon.";
} catch (Exception $e) {
    $_SESSION['errors'] = ["An error occurred while saving your message: " . $e->getMessage()];
}

header('Location: ' . url('contact.php#contact-main'));
exit;
