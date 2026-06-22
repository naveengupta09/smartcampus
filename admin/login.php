<?php
// Admin Login Page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/config/config.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$errors = [];
$login_val = '';
$remember_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_val = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $pin = trim($_POST['pin'] ?? '');
    $remember_val = isset($_POST['remember']) ? 'checked' : '';
    
    if (empty($login_val)) {
        $errors[] = 'Mobile No / Email is required.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }
    
    if (empty($errors)) {
        try {
            $field = filter_var($login_val, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
            
            $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `$field` = ? LIMIT 1");
            $stmt->execute([$login_val]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                if (!empty($user['admin_pin'])) {
                    if (empty($pin) || !password_verify($pin, $user['admin_pin'])) {
                        $errors[] = 'Please enter the correct 6 digit admin PIN.';
                    }
                }
                
                if (empty($errors)) {
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['name'];
                    $_SESSION['admin_email'] = $user['email'];
                    $_SESSION['admin_mobile'] = $user['mobile'] ?? '';
                    $_SESSION['admin_role'] = ($user['mobile'] ?? '') === '9709059007' ? 'superadmin' : 'admin';
                    
                    header('Location: ' . url('admin/dashboard.php'));
                    exit;
                }
            } else {
                $errors[] = 'The provided credentials do not match our records.';
            }
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

// Global settings mapping
$collegeName = $settings['college_name'] ?? 'Letscraft Future College';
$collegeShortName = $settings['college_short_name'] ?? 'LFC';
$erpLoginLink = $settings['header_erp_link'] ?? 'https://www.letscraftfuture.com/dashboard/login.php';
$websiteLink = trim($settings['admin_login_website_url'] ?? '') ?: (trim($settings['website_url'] ?? '') ?: url('/'));
$websiteLink = preg_match('/^https?:\/\//i', $websiteLink) ? $websiteLink : 'https://' . ltrim($websiteLink, '/');
$websiteHost = parse_url($websiteLink, PHP_URL_HOST) ?: 'letscraftfuture.com';
$websiteDisplayUrl = preg_replace('/^www\./', '', $websiteHost);
$websiteDisplayUrl = 'www.' . $websiteDisplayUrl;
$websiteDisplayUrl = trim($settings['admin_login_website_text'] ?? '') ?: $websiteDisplayUrl;
$brandLogo = isset($settings['header_logo']) && !empty($settings['header_logo'])
    ? asset($settings['header_logo'])
    : (isset($settings['footer_logo']) && !empty($settings['footer_logo'])
        ? asset($settings['footer_logo'])
        : asset('assets/college-logo.png'));
$logo = isset($settings['college_square_logo']) && !empty($settings['college_square_logo'])
    ? asset($settings['college_square_logo'])
    : (isset($settings['header_logo']) && !empty($settings['header_logo'])
        ? asset($settings['header_logo'])
        : asset('assets/images/rightimage-logo.webp'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($collegeName); ?></title>
    <link rel="icon" href="<?php echo isset($settings['college_square_logo']) && !empty($settings['college_square_logo']) ? asset($settings['college_square_logo']) : asset('favicon.ico'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --soft: #f8fafc;
            --danger: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', Arial, sans-serif;
            background:
                radial-gradient(circle at 15% 15%, rgba(59, 130, 246, 0.22), transparent 32%),
                radial-gradient(circle at 85% 20%, rgba(14, 165, 233, 0.18), transparent 30%),
                linear-gradient(135deg, #eef6ff 0%, #f8fafc 48%, #e0edff 100%);
            color: var(--ink);
        }

        .page-shell {
            --panel-height: 100svh;
            width: 100%;
            min-height: 100svh;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(0, .82fr);
            align-items: center;
            gap: 0;
            padding: 0;
        }

        .brand-panel {
            position: relative;
            overflow: hidden;
            height: var(--panel-height);
            min-height: 100svh;
            border-radius: 0;
            background:
                linear-gradient(180deg, rgba(7, 20, 48, 0.18), rgba(5, 20, 48, 0.86)),
                url('<?php echo asset($settings['admin_login_background_image'] ?? 'assets/images/lfccollegebuilding.png'); ?>') center/cover no-repeat;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 34px;
            color: #fff;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            inset: -35%;
            background:
                radial-gradient(circle at 28% 28%, rgba(255, 255, 255, 0.22), transparent 9%),
                linear-gradient(115deg, transparent 34%, rgba(255, 255, 255, 0.16) 48%, transparent 62%);
            opacity: .72;
            transform: translateX(-22%);
            animation: brandLightSweep 9s ease-in-out infinite;
            pointer-events: none;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            right: -80px;
            bottom: -80px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.24), transparent 68%);
            animation: brandGlowFloat 7s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .brand-top,
        .brand-bottom {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .brand-top {
            animation: brandFloatIn .85s ease both, brandLogoFloat 5.5s ease-in-out .9s infinite;
        }

        .brand-bottom {
            animation: brandRiseIn .75s ease .12s both;
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            width: fit-content;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0;
            border-radius: 0;
            background: transparent;
            border: 0;
            backdrop-filter: none;
            box-shadow: none;
            text-align: center;
        }

        .logo-box {
            width: 58px;
            height: 58px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.22);
            flex: none;
        }

        .logo-box img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-logo-box {
            width: auto;
            height: auto;
            border-radius: 0;
            background: transparent;
            border: 0;
            box-shadow: none;
        }

        .brand-logo-box img {
            width: 285px;
            height: 172px;
            object-fit: contain;
            border-radius: 36px;
        }

        .brand-kicker {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
        }

        .brand-top .brand-kicker {
            color: rgba(255, 255, 255, 0.78);
            font-size: 11px;
            letter-spacing: .13em;
        }

        .brand-top-title {
            display: block;
            margin-top: 3px;
            color: #fff;
            font-size: 17px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: 0;
            text-shadow: 0 2px 14px rgba(15, 23, 42, 0.32);
        }

        .brand-top-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 6px;
            color: rgba(255, 255, 255, 0.84);
            font-size: 11px;
            font-weight: 700;
        }

        .brand-top-subtitle i {
            color: #bfdbfe;
            font-size: 10px;
        }

        .brand-name {
            margin-top: 8px;
            margin-left: auto;
            margin-right: auto;
            max-width: 520px;
            font-size: clamp(26px, 3.2vw, 42px);
            line-height: 1.04;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-copy {
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            margin-top: 16px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 15px;
            line-height: 1.7;
        }

        .brand-badge-row {
            display: none;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px;
            font-weight: 800;
            backdrop-filter: blur(10px);
        }

        .brand-badge i {
            color: #bfdbfe;
        }

        .quick-points {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 28px;
            max-width: 560px;
            margin-left: auto;
            margin-right: auto;
        }

        .quick-point {
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 8px;
            padding: 14px;
            transform: translateY(0);
            transition: transform .24s ease, background .24s ease, border-color .24s ease;
            animation: quickPointIn .55s ease both;
        }

        .quick-point:nth-child(2) {
            animation-delay: .12s;
        }

        .quick-point:nth-child(3) {
            animation-delay: .24s;
        }

        .quick-point:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.34);
        }

        .quick-point i {
            color: #bfdbfe;
            margin-bottom: 10px;
        }

        .quick-point span {
            display: block;
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        @keyframes brandLightSweep {
            0%, 100% {
                transform: translateX(-28%);
                opacity: .34;
            }
            50% {
                transform: translateX(28%);
                opacity: .78;
            }
        }

        @keyframes brandGlowFloat {
            from {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: .45;
            }
            to {
                transform: translate3d(-28px, -24px, 0) scale(1.08);
                opacity: .72;
            }
        }

        @keyframes brandFloatIn {
            from {
                opacity: 0;
                transform: translateY(-14px) scale(.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes brandLogoFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes brandRiseIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes quickPointIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-panel::before,
            .brand-panel::after,
            .brand-top,
            .brand-bottom,
            .quick-point {
                animation: none !important;
            }

            .quick-point {
                transition: none;
            }
        }

        .login-card {
            width: min(496px, calc(100% - 88px));
            height: auto;
            min-height: 0;
            justify-self: center;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.78);
            border-radius: 14px;
            padding: 24px 34px;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-logo {
            width: 56px;
            height: 56px;
            margin: 0 auto 13px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 26px rgba(29, 78, 216, 0.11);
            overflow: hidden;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .login-logo:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(29, 78, 216, 0.16);
        }

        .login-logo img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .mobile-brand .logo-box {
            width: 50px;
            height: 50px;
        }

        .login-title {
            margin-top: 0;
            font-size: 27px;
            line-height: 1.16;
            font-weight: 800;
            letter-spacing: 0;
            text-align: center;
        }

        .login-subtitle {
            margin-top: 6px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.45;
            text-align: center;
        }

        .login-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr 44px;
            gap: 8px;
            margin: 16px 0 16px;
            padding: 6px;
            border: 1px solid #cbdaf4;
            border-radius: 12px;
            background: #edf4ff;
        }

        .login-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #1e293b;
            font: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: default;
            text-decoration: none;
        }

        .login-tab.active {
            background: #1558b0;
            color: #fff;
            box-shadow: 0 12px 24px rgba(21, 88, 176, 0.24);
        }

        .login-tab.link-tab {
            cursor: pointer;
        }

        .login-tab.link-tab:hover {
            background: #dbeafe;
            color: #1558b0;
        }

        .login-tab.disabled {
            opacity: .58;
            cursor: not-allowed;
        }

        .login-site-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border-radius: 9px;
            background: #f8fbff;
            border: 1px solid #d6e4fb;
            color: #17233b;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }

        .login-site-tab:hover {
            transform: translateY(-1px);
            background: #fff;
            border-color: #bfdbfe;
            color: var(--primary);
        }

        .alert {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            padding: 13px 14px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
        }

        form {
            margin-top: 0;
        }

        .field {
            margin-bottom: 17px;
        }

        .field-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
        }

        label {
            display: block;
            color: #17233b;
            font-size: 13px;
            font-weight: 800;
        }

        .input-wrap {
            position: relative;
        }

        .form-control {
            width: 100%;
            min-height: 42px;
            border: 1px solid #c4ccd8;
            border-radius: 5px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-size: 13.5px;
            outline: none;
            padding: 0 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
        }

        .toggle-password {
            position: absolute;
            right: 1px;
            top: 1px;
            width: 70px;
            height: calc(100% - 2px);
            border: 0;
            border-left: 1px solid #c4ccd8;
            background: #fff;
            color: #64748b;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        .toggle-password:hover {
            background: #eef6ff;
            color: var(--primary);
        }

        .password-input {
            padding-right: 82px;
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
        }

        .secure-note {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            font-weight: 700;
        }

        .btn-login {
            width: 100%;
            min-height: 46px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg, #4f7df3, #4c78f0);
            color: #fff;
            font: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(29, 78, 216, 0.24);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(29, 78, 216, 0.28);
        }

        .login-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 14px;
            padding-top: 13px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .trust-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            color: #64748b;
            font-size: 12px;
        }

        .trust-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .trust-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #60a5fa;
        }

        .trust-dot.green {
            background: #22c55e;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 800;
            white-space: nowrap;
        }

        .back-link:hover {
            color: var(--primary-dark);
        }

        .powered {
            color: #64748b;
            font-size: 12px;
            text-align: center;
            margin-top: 12px;
        }

        .powered a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 800;
        }

        @media (max-height: 720px) and (min-width: 981px) {
            .page-shell {
                --panel-height: 100svh;
                padding: 0;
                gap: 0;
            }

            .brand-panel {
                min-height: 100svh;
                padding: 26px;
            }

            .login-card {
                min-height: 0;
            }

            .brand-name {
                font-size: clamp(24px, 2.8vw, 34px);
            }

            .brand-copy {
                margin-top: 12px;
                font-size: 14px;
                line-height: 1.5;
            }

            .quick-points {
                margin-top: 18px;
            }

            .quick-point {
                padding: 11px;
            }

            .login-card {
                padding: 22px 28px;
            }

            .login-title {
                margin-top: 0;
                font-size: 25px;
            }

            .login-subtitle {
                font-size: 13px;
            }

            form {
                margin-top: 0;
            }

            .field {
                margin-bottom: 11px;
            }

            .form-control {
                min-height: 42px;
                font-size: 14px;
            }

            .form-meta {
                margin-bottom: 14px;
            }

            .btn-login {
                min-height: 44px;
            }

            .login-tabs {
                margin: 14px 0;
            }

            .login-footer {
                margin-top: 14px;
                padding-top: 13px;
            }

            .powered {
                margin-top: 9px;
            }
        }

        @media (max-width: 980px) {
            .page-shell {
                --panel-height: auto;
                grid-template-columns: 1fr;
                max-width: 520px;
                gap: 0;
                min-height: 100svh;
                padding: 18px 0;
            }

            .brand-panel {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .login-card {
                height: auto;
                min-height: calc(100svh - 36px);
            }
        }

        @media (max-width: 560px) {
            .page-shell {
                width: min(100% - 24px, 520px);
                padding: 18px 0;
            }

            .login-card {
                padding: 22px 24px;
            }

            .login-title {
                font-size: 25px;
            }

            .form-meta {
                align-items: center;
                flex-direction: row;
            }

            .login-footer {
                gap: 10px;
                font-size: 11px;
                justify-content: center;
                flex-wrap: nowrap;
            }

            .back-link {
                gap: 6px;
            }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <section class="brand-panel" aria-label="College admin portal">
            <div class="brand-top">
                <div class="brand-lockup">
                    <div class="logo-box brand-logo-box">
                        <img src="<?php echo $brandLogo; ?>" alt="<?php echo htmlspecialchars($collegeName); ?> logo" onerror="this.src='<?php echo $logo; ?>'">
                    </div>
                </div>
            </div>

            <div class="brand-bottom">
                <div class="brand-badge-row">
                    <span class="brand-badge"><i class="fa-solid fa-circle-check"></i> Secure Access</span>
                    <span class="brand-badge"><i class="fa-solid fa-cloud"></i> Live Website Control</span>
                </div>
                <div class="brand-kicker"><?php echo htmlspecialchars($settings['admin_login_kicker'] ?? 'Dynamic Website Management'); ?></div>
                <h1 class="brand-name"><?php echo htmlspecialchars(strtoupper($settings['admin_login_heading'] ?? $collegeName)); ?></h1>
                <p class="brand-copy"><?php echo htmlspecialchars($settings['admin_login_description'] ?? 'Manage website content, notices, gallery, enquiries, grievances, academic sections, header and footer settings from one secure panel.'); ?></p>

                <div class="quick-points">
                    <div class="quick-point">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Website content control</span>
                    </div>
                    <div class="quick-point">
                        <i class="fa-solid fa-envelope-open-text"></i>
                        <span>Inquiries and grievances</span>
                    </div>
                    <div class="quick-point">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Protected admin access</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="login-card" aria-label="Admin login form">
            <div class="mobile-brand">
                <div class="logo-box" style="margin-right: 12px;">
                    <img src="<?php echo $logo; ?>" alt="<?php echo htmlspecialchars($collegeShortName); ?> logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div>
                    <div class="brand-kicker" style="color:#64748b;">Admin Panel</div>
                    <strong><?php echo htmlspecialchars($collegeName); ?></strong>
                </div>
            </div>

            <a href="<?php echo $websiteLink; ?>" class="login-logo" aria-label="Visit website">
                <img src="<?php echo $logo; ?>" alt="<?php echo htmlspecialchars($collegeShortName); ?> logo" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode(substr($collegeShortName, 0, 1)); ?>&background=1d4ed8&color=fff'">
            </a>
            <h2 class="login-title">Welcome back</h2>
            <p class="login-subtitle">Please sign in to your account</p>

            <div class="login-tabs" aria-label="Login type">
                <button type="button" class="login-tab active">Website Panel</button>
                <?php if(!empty($erpLoginLink)): ?>
                    <a href="<?php echo $erpLoginLink; ?>" class="login-tab link-tab">ERP Login</a>
                <?php else: ?>
                    <span class="login-tab disabled">ERP Login</span>
                <?php endif; ?>
                <a href="<?php echo $websiteLink; ?>" class="login-site-tab" aria-label="Visit website" title="Visit Website">
                    <i class="fa-solid fa-globe"></i>
                </a>
            </div>

            <?php if(!empty($errors)): ?>
                <div class="alert" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true" style="margin-top: 3px;"></i>
                    <div>
                        <?php foreach($errors as $error): ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="POST" autocomplete="off" novalidate>
                <div class="field">
                    <div class="field-row">
                        <label for="login">Mobile No / Email</label>
                    </div>
                    <div class="input-wrap">
                        <input type="text" id="login" name="login" class="form-control" value="<?php echo htmlspecialchars($login_val); ?>" required autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="Enter mobile number or email" autofocus>
                    </div>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="password">Password</label>
                    </div>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" class="form-control password-input" required autocomplete="new-password" placeholder="Enter password">
                        <button type="button" class="toggle-password" aria-label="Show password" onclick="togglePassword()">
                            <span id="passwordIcon">Show</span>
                        </button>
                    </div>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="pin">6 Digit PIN <span style="color:#94a3b8; font-weight:700;">(if enabled)</span></label>
                    </div>
                    <div class="input-wrap">
                        <input type="password" id="pin" name="pin" class="form-control" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="new-password" placeholder="Enter 6 digit PIN">
                    </div>
                </div>

                <div class="form-meta">
                    <label class="remember" for="remember">
                        <input type="checkbox" id="remember" name="remember" value="1" <?php echo $remember_val; ?>>
                        <span>Remember me</span>
                    </label>
                    <span class="secure-note"><i class="fa-solid fa-shield-halved"></i> Admin only</span>
                </div>

                <button type="submit" class="btn-login">
                    Login
                </button>
            </form>

            <div class="login-footer">
                <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($collegeName); ?></span>
                <a href="<?php echo url('/'); ?>" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i> Website
                </a>
            </div>

            <div class="trust-row" aria-label="Login assurance">
                <span class="trust-item"><span class="trust-dot green"></span> Secure Login</span>
                <span class="trust-item"><span class="trust-dot"></span> 24/7 Support</span>
                <span class="trust-item"><span class="trust-dot"></span> Cloud Based</span>
            </div>

            <div class="powered">
                Powered by <a href="https://letscraftfuture.com" target="_blank" rel="noopener">LETSCRAFT FUTURE PRIVATE LIMITED</a>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            var password = document.getElementById('password');
            var icon = document.getElementById('passwordIcon');
            var isHidden = password.type === 'password';
            password.type = isHidden ? 'text' : 'password';
            icon.textContent = isHidden ? 'Hide' : 'Show';
        }
    </script>
</body>
</html>
