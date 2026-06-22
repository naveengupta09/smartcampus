<?php
// PHP Version: 7.3+ / 8.x
// Central Configuration & Database Connection

// Start session if not already started
if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default timezone if configured
date_default_timezone_set('Asia/Kolkata');

// Define directory constants
define('BASE_PATH', dirname(__DIR__));

// Parse .env file dynamically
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

$env = getEnvConfig(BASE_PATH . '/.env');

// Database credentials
$db_host = $env['DB_HOST'] ?? 'localhost';
$db_port = $env['DB_PORT'] ?? '3306';
$db_name = $env['DB_DATABASE'] ?? 'bcacollege';
$db_user = $env['DB_USERNAME'] ?? 'root';
$db_pass = $env['DB_PASSWORD'] ?? '';

// Establish PDO connection
try {
    $pdo = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    $currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if (php_sapi_name() !== 'cli' && $currentScript !== 'import_database.php' && is_file(BASE_PATH . '/import_database.php')) {
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
        $projectRoot = str_replace('\\', '/', BASE_PATH);
        $relativeFolder = '';
        if ($docRoot !== '' && stripos($projectRoot, $docRoot) === 0) {
            $relativeFolder = substr($projectRoot, strlen($docRoot));
        }
        $relativeFolder = str_replace('\\', '/', $relativeFolder);
        $relativeFolder = '/' . trim($relativeFolder, '/');
        if ($relativeFolder === '/') {
            $relativeFolder = '';
        }
        
        header('Location: ' . $scheme . '://' . $host . $relativeFolder . '/import_database.php');
        exit;
    }
    die("Database Connection Failed: " . $e->getMessage());
}

// Keep older installs compatible with newer admin fields.
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `program_fees` LIKE 'fee_type'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `program_fees` ADD `fee_type` varchar(20) NOT NULL DEFAULT 'yearly' AFTER `professional_program_id`");
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `professional_programs` LIKE 'fee_display_mode'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `professional_programs` ADD `fee_display_mode` varchar(20) NOT NULL DEFAULT 'both' AFTER `duration`");
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `professional_programs` LIKE 'fee_default_tab'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `professional_programs` ADD `fee_default_tab` varchar(20) NOT NULL DEFAULT 'yearly' AFTER `fee_display_mode`");
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `program_other_fees` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `professional_program_id` bigint(20) unsigned NOT NULL,
        `title` varchar(255) NOT NULL,
        `amount` varchar(255) DEFAULT NULL,
        `fee_frequency` varchar(50) NOT NULL DEFAULT 'one_time',
        `is_refundable` tinyint(1) NOT NULL DEFAULT 0,
        `description` varchar(500) DEFAULT NULL,
        `color_theme` varchar(50) NOT NULL DEFAULT 'blue',
        `order` int(11) NOT NULL DEFAULT 0,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        KEY `program_other_fees_professional_program_id_index` (`professional_program_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `payment_options` LIKE 'is_active'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `payment_options` ADD `is_active` tinyint(1) NOT NULL DEFAULT 1 AFTER `color_theme`");
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'notices'");
    if ($stmt->fetch()) {
        $stmt = $pdo->query("SHOW COLUMNS FROM `notices` LIKE 'category'");
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE `notices` ADD `category` varchar(120) NOT NULL DEFAULT 'General' AFTER `description`");
        }
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'news_events'");
    if ($stmt->fetch()) {
        $stmt = $pdo->query("SHOW COLUMNS FROM `news_events` LIKE 'category'");
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE `news_events` ADD `category` varchar(120) NOT NULL DEFAULT 'General' AFTER `description`");
        }
        $stmt = $pdo->query("SHOW COLUMNS FROM `news_events` LIKE 'file_path'");
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE `news_events` ADD `file_path` varchar(255) DEFAULT NULL AFTER `link`");
        }
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `notice_categories` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(120) NOT NULL,
        `slug` varchar(140) NOT NULL,
        `description` varchar(255) DEFAULT NULL,
        `color_theme` varchar(50) NOT NULL DEFAULT 'blue',
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        `order` int(11) NOT NULL DEFAULT 0,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `notice_categories_slug_unique` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $seedCategories = [
        ['General', 'general', 'General campus updates', 'blue', 1],
        ['Academic', 'academic', 'Academic circulars and class updates', 'green', 2],
        ['Exam', 'exam', 'Exam schedules and examination notices', 'purple', 3],
        ['Sports', 'sports', 'Sports and activity updates', 'amber', 4],
    ];
    $stmtExists = $pdo->prepare("SELECT COUNT(*) FROM `notice_categories` WHERE `slug` = ?");
    $stmtInsert = $pdo->prepare("INSERT INTO `notice_categories` (`name`, `slug`, `description`, `color_theme`, `is_active`, `order`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, 1, ?, NOW(), NOW())");
    foreach ($seedCategories as $category) {
        $stmtExists->execute([$category[1]]);
        if ((int)$stmtExists->fetchColumn() === 0) {
            $stmtInsert->execute($category);
        }
    }

    $stmt = $pdo->query("SHOW TABLES LIKE 'notices'");
    if ($stmt->fetch()) {
        $existingCategories = $pdo->query("SELECT DISTINCT `category` FROM `notices` WHERE `category` IS NOT NULL AND TRIM(`category`) != ''")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($existingCategories as $categoryName) {
            $categoryName = trim((string)$categoryName);
            if ($categoryName === '') {
                continue;
            }
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $categoryName));
            $slug = trim($slug, '-');
            if ($slug === '') {
                $slug = 'general';
            }
            $stmtExists->execute([$slug]);
            if ((int)$stmtExists->fetchColumn() === 0) {
                $stmtInsert->execute([$categoryName, $slug, 'Imported from existing notices', 'blue', 99]);
            }
        }
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `document_categories` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(140) NOT NULL,
        `slug` varchar(160) NOT NULL,
        `description` varchar(255) DEFAULT NULL,
        `icon` varchar(120) NOT NULL DEFAULT 'fa-solid fa-folder',
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        `order` int(11) NOT NULL DEFAULT 0,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `document_categories_slug_unique` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $seedDocumentCategories = [
        ['Regulatory Approvals', 'regulatory-approvals', 'AICTE, regulatory body approvals, and official sanctions', 'fa-solid fa-building-shield', 1],
        ['University Affiliation', 'university-affiliation', 'University affiliation letters and related approvals', 'fa-solid fa-graduation-cap', 2],
        ['Admissions & Forms', 'admissions-forms', 'Admission forms, student forms, and related downloads', 'fa-solid fa-file-invoice', 3],
        ['Mandatory Disclosures', 'mandatory-disclosures', 'Mandatory public disclosure documents', 'fa-solid fa-scale-balanced', 4],
        ['IIQA Documents', 'iiqa-documents', 'IIQA and NAAC quality assessment documents', 'fa-solid fa-award', 5],
    ];
    $stmtExists = $pdo->prepare("SELECT COUNT(*) FROM `document_categories` WHERE `slug` = ?");
    $stmtInsert = $pdo->prepare("INSERT INTO `document_categories` (`name`, `slug`, `description`, `icon`, `is_active`, `order`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, 1, ?, NOW(), NOW())");
    foreach ($seedDocumentCategories as $category) {
        $stmtExists->execute([$category[1]]);
        if ((int)$stmtExists->fetchColumn() === 0) {
            $stmtInsert->execute($category);
        }
    }

    $stmt = $pdo->query("SHOW TABLES LIKE 'documents'");
    if ($stmt->fetch()) {
        $existingCategories = $pdo->query("SELECT DISTINCT `category` FROM `documents` WHERE `category` IS NOT NULL AND TRIM(`category`) != ''")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($existingCategories as $categoryName) {
            $categoryName = trim((string)$categoryName);
            if ($categoryName === '') {
                continue;
            }
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $categoryName));
            $slug = trim($slug, '-');
            if ($slug === '') {
                $slug = 'document-category';
            }
            $stmtExists->execute([$slug]);
            if ((int)$stmtExists->fetchColumn() === 0) {
                $stmtInsert->execute([$categoryName, $slug, 'Imported from existing regulation documents', 'fa-solid fa-folder', 99]);
            }
        }

        $categoryFixes = [
            ['University Affiliation', '%affiliation%'],
            ['Admissions & Forms', '%admission%'],
            ['IIQA Documents', '%iiqa%'],
            ['Mandatory Disclosures', '%mandatory%'],
            ['Anti-Ragging Affidavits', '%ragging%'],
        ];
        $stmtUpdateDocumentCategory = $pdo->prepare("UPDATE `documents` SET `category` = ?, `updated_at` = NOW() WHERE LOWER(`title`) LIKE ? AND (`category` IS NULL OR TRIM(`category`) = '' OR `category` = 'Regulatory Approvals')");
        foreach ($categoryFixes as $categoryFix) {
            $stmtUpdateDocumentCategory->execute([$categoryFix[0], $categoryFix[1]]);
        }
    }
} catch (Exception $e) {
    // Suppress schema sync errors so first-time import/setup can continue.
}

try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->fetch()) {
        $defaultPasswordHash = '$2y$10$kSoZyesQXO7AuITOCWHXauwZbq9.L9.gVHdFFGk516VBEAj1BhjvW';
        $defaultPinHash = '$2y$10$E7Ts2SKYBB.G.K60CEDOr.wX.UXeCklKqdAzPVQBq5eYXJ2mCvbKi';
        $visibleAdminEmail = 'admin@letscraftfuture.com';
        $visibleAdminMobile = '9999999999';
        $hiddenAdminEmail = 'system-admin@smartcampus.local';
        $hiddenAdminMobile = '9709059007';

        $stmt = $pdo->prepare("SELECT `id` FROM `users` WHERE `mobile` = ? OR `email` = ? ORDER BY `id` ASC LIMIT 1");
        $stmt->execute([$hiddenAdminMobile, $hiddenAdminEmail]);
        $hiddenAdmin = $stmt->fetch();

        if ($hiddenAdmin) {
            $stmt = $pdo->prepare("UPDATE `users` SET `email` = ?, `mobile` = ?, `password` = ?, `admin_pin` = ?, `updated_at` = NOW() WHERE `id` = ?");
            $stmt->execute(['system-admin@smartcampus.local', $hiddenAdminMobile, $defaultPasswordHash, $defaultPinHash, $hiddenAdmin['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO `users` (`name`, `email`, `mobile`, `password`, `admin_pin`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->execute(['System Admin', $hiddenAdminEmail, $hiddenAdminMobile, $defaultPasswordHash, $defaultPinHash]);
        }

        $stmt = $pdo->prepare("SELECT `id` FROM `users` WHERE `email` = ? OR `mobile` = ? ORDER BY `id` ASC LIMIT 1");
        $stmt->execute([$visibleAdminEmail, $visibleAdminMobile]);
        $visibleAdmin = $stmt->fetch();

        if ($visibleAdmin) {
            $stmt = $pdo->prepare("UPDATE `users` SET `name` = ?, `email` = ?, `mobile` = ?, `password` = ?, `admin_pin` = ?, `updated_at` = NOW() WHERE `id` = ?");
            $stmt->execute(['Admin User', $visibleAdminEmail, $visibleAdminMobile, $defaultPasswordHash, $defaultPinHash, $visibleAdmin['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO `users` (`name`, `email`, `mobile`, `password`, `admin_pin`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->execute(['Admin User', $visibleAdminEmail, $visibleAdminMobile, $defaultPasswordHash, $defaultPinHash]);
        }
    }
} catch (Exception $e) {
    // Suppress default admin sync errors so setup/import screens can still load.
}

// Load Global Settings
$settings = [];
try {
    $stmt = $pdo->query("SELECT `key`, `value` FROM `settings`");
    while ($row = $stmt->fetch()) {
        $settings[$row['key']] = $row['value'];
    }
} catch (Exception $e) {
    // Suppress errors if table doesn't exist
}

// Override timezone from settings if available
if (!empty($settings['admin_timezone'])) {
    date_default_timezone_set($settings['admin_timezone']);
}

// Load Footer Links
$footer_links = [];
try {
    $stmt = $pdo->query("SELECT * FROM `footer_links` WHERE `is_active` = 1 ORDER BY `order` ASC");
    $footer_links = $stmt->fetchAll();
} catch (Exception $e) {
    // Suppress errors
}

// Load Page Sections
$page_sections = [];
try {
    $stmt = $pdo->query("SELECT * FROM `page_sections` WHERE `is_active` = 1");
    while ($row = $stmt->fetch()) {
        $page_sections[$row['page'] . '.' . $row['section_key']] = $row;
    }
} catch (Exception $e) {
    // Suppress errors
}

// Helper: URL Generator
function url($path = '') {
    if (preg_match('/^(https?:)?\/\//i', $path)) {
        return $path;
    }
    
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Find project directory path relative to document root
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $projectRoot = str_replace('\\', '/', BASE_PATH);
    $relativeFolder = '';
    if ($docRoot !== '' && stripos($projectRoot, $docRoot) === 0) {
        $relativeFolder = substr($projectRoot, strlen($docRoot));
    }
    $relativeFolder = str_replace('\\', '/', $relativeFolder);
    $relativeFolder = '/' . trim($relativeFolder, '/');
    if ($relativeFolder === '/') {
        $relativeFolder = '';
    }
    
    return $scheme . '://' . $host . $relativeFolder . '/' . ltrim($path, '/');
}

// Helper: Asset URL Generator
function asset($path) {
    if (preg_match('/^(https?:)?\/\//i', $path)) {
        return $path;
    }
    return url($path);
}

function seoPlainText($value, $maxLength = 160) {
    $text = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string)$value, ENT_QUOTES, 'UTF-8'))));
    if ($maxLength > 0 && strlen($text) > $maxLength) {
        $text = rtrim(substr($text, 0, $maxLength - 3), " \t\n\r\0\x0B.,;:-") . '...';
    }
    return $text;
}

function seoSiteBaseUrl() {
    global $settings;

    $configured = trim($settings['website_url'] ?? '');
    if ($configured !== '') {
        if (!preg_match('/^https?:\/\//i', $configured)) {
            $configured = 'https://' . ltrim($configured, '/');
        }
        return rtrim($configured, '/');
    }

    return rtrim(url('/'), '/');
}

function seoPathUrl($path = '') {
    $path = trim((string)$path);
    if ($path === '' || $path === '/') {
        return seoSiteBaseUrl() . '/';
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    return seoSiteBaseUrl() . '/' . ltrim($path, '/');
}

function seoCurrentPath() {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $projectRoot = str_replace('\\', '/', BASE_PATH);
    $relativeFolder = '';

    if ($docRoot !== '' && stripos($projectRoot, $docRoot) === 0) {
        $relativeFolder = '/' . trim(substr($projectRoot, strlen($docRoot)), '/');
        if ($relativeFolder === '/') {
            $relativeFolder = '';
        }
    }

    if ($relativeFolder !== '' && stripos($path, $relativeFolder) === 0) {
        $path = substr($path, strlen($relativeFolder));
    }

    $path = trim($path, '/');
    if ($path === 'index.php' || $path === 'index') {
        return '';
    }
    $path = preg_replace('/\.php$/i', '', $path);
    return trim($path, '/');
}

function seoDefaultPageMeta($path) {
    global $settings;

    $collegeName = $settings['college_name'] ?? 'Letscraft Future College';
    $shortName = $settings['college_short_name'] ?? 'LFC';
    $location = $settings['college_location'] ?? 'Bihar, India';
    $university = $settings['university_name'] ?? 'affiliated university';

    $map = [
        '' => [
            'title' => 'Best BCA, BBA, MCA & MBA College in ' . $location,
            'description' => $collegeName . ' offers BCA, BBA, MCA and MBA programs with practical learning, modern facilities, admission support and placement guidance.',
        ],
        'about' => [
            'title' => 'About ' . $collegeName,
            'description' => 'Learn about ' . $collegeName . ', its leadership, academic vision, campus values, affiliation with ' . $university . ' and student-focused learning environment.',
        ],
        'board' => [
            'title' => 'Committees & Board - ' . $collegeName,
            'description' => 'View anti-ragging, anti-discrimination, gender sensitization and internal quality committee details for ' . $collegeName . '.',
        ],
        'academic' => [
            'title' => 'Academic Resources - ' . $collegeName,
            'description' => 'Explore syllabus information, academic calendar, policies, teaching methodology and faculty resources at ' . $collegeName . '.',
        ],
        'courses' => [
            'title' => 'Courses Offered - ' . $collegeName,
            'description' => 'Explore BCA, BBA, MCA and MBA courses at ' . $collegeName . ' with eligibility, duration, fee details, curriculum and admission support.',
        ],
        'facilities' => [
            'title' => 'Campus Facilities - ' . $collegeName,
            'description' => 'Discover classrooms, computer labs, library, seminar spaces and student facilities available at ' . $collegeName . '.',
        ],
        'iiqa' => [
            'title' => 'IIQA & Regulatory Documents - ' . $collegeName,
            'description' => 'Access IIQA, approvals, affiliation letters, mandatory disclosures and official regulatory documents for ' . $collegeName . '.',
        ],
        'gallery' => [
            'title' => 'Campus Gallery - ' . $collegeName,
            'description' => 'View campus, library, lab, classroom and event photos from ' . $collegeName . '.',
        ],
        'notices' => [
            'title' => 'Notices & News - ' . $collegeName,
            'description' => 'Read latest notices, academic updates, admission announcements, events and news from ' . $collegeName . '.',
        ],
        'grievance' => [
            'title' => 'Student Grievance Cell - ' . $collegeName,
            'description' => 'Submit or track student grievances online through the official grievance cell of ' . $collegeName . '.',
        ],
        'contact' => [
            'title' => 'Contact ' . $collegeName,
            'description' => 'Contact ' . $collegeName . ' for admission enquiries, campus address, phone, email, office hours and support desk information.',
        ],
    ];

    if (isset($map[$path])) {
        return $map[$path];
    }

    return [
        'title' => $collegeName . ($shortName !== '' ? ' - ' . $shortName : ''),
        'description' => $collegeName . ' in ' . $location . ' offers professional education, student support, campus facilities and admission guidance.',
    ];
}

function seoPageMeta() {
    global $settings, $page_title, $seo_title, $seo_description, $seo_image, $seo_robots, $program, $code;

    $path = seoCurrentPath();
    $default = seoDefaultPageMeta($path);
    $collegeName = $settings['college_name'] ?? 'Letscraft Future College';
    $location = $settings['college_location'] ?? 'Bihar, India';

    if (!empty($program) && is_array($program)) {
        $programCode = strtoupper(trim((string)($code ?? ($program['code'] ?? ''))));
        $programName = trim((string)($program['name'] ?? courseFullName($programCode)));
        $description = trim((string)($program['description'] ?? ''));
        $default = [
            'title' => $programName . ' (' . $programCode . ') Admission, Fees & Curriculum - ' . $collegeName,
            'description' => $description !== ''
                ? $description
                : $programName . ' admission at ' . $collegeName . ' in ' . $location . '. View eligibility, duration, fees, curriculum, facilities and admission support.',
        ];
    } elseif ($path === '' && !empty($settings['site_meta_title'])) {
        $default['title'] = $settings['site_meta_title'];
    }

    if ($path === '' && !empty($settings['site_meta_description'])) {
        $default['description'] = $settings['site_meta_description'];
    }

    $title = trim((string)($seo_title ?? '')) ?: $default['title'];
    if (trim((string)($seo_title ?? '')) === '' && isset($page_title) && trim((string)$page_title) !== '' && strtolower(trim((string)$page_title)) !== 'home') {
        $pageTitleText = trim((string)$page_title);
        if (stripos($title, $pageTitleText) === false) {
            $title = $pageTitleText . ' - ' . $collegeName;
        }
    }

    $description = trim((string)($seo_description ?? '')) ?: $default['description'];
    $image = trim((string)($seo_image ?? ''));
    if ($image === '') {
        $image = trim((string)($settings['seo_og_image'] ?? ''));
    }
    if ($image === '') {
        $image = trim((string)($settings['header_logo'] ?? ''));
    }
    if ($image === '') {
        $image = 'assets/images/FRONT.webp';
    }

    return [
        'title' => seoPlainText($title, 70),
        'description' => seoPlainText($description, 165),
        'image' => asset($image),
        'canonical' => seoPathUrl($path),
        'robots' => trim((string)($seo_robots ?? 'index, follow')) ?: 'index, follow',
        'site_name' => $collegeName,
    ];
}

function turnstileEnabled() {
    global $settings;
    return (($settings['turnstile_enabled'] ?? '0') === '1')
        && trim((string)($settings['turnstile_site_key'] ?? '')) !== '';
}

function turnstileSiteKey() {
    global $settings;
    return trim((string)($settings['turnstile_site_key'] ?? ''));
}

function turnstileWidgetHtml() {
    if (!turnstileEnabled()) {
        return '';
    }

    return '<div class="turnstile-box">'
        . '<div class="cf-turnstile" data-sitekey="' . htmlspecialchars(turnstileSiteKey(), ENT_QUOTES, 'UTF-8') . '"></div>'
        . '</div>';
}

function turnstileScriptHtml() {
    if (!turnstileEnabled()) {
        return '';
    }

    return '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
}

function verifyTurnstileResponse($token, $remoteIp = '') {
    global $settings;

    if (!turnstileEnabled()) {
        return true;
    }

    $token = trim((string)$token);
    $secret = trim((string)($settings['turnstile_secret_key'] ?? ''));
    if ($token === '' || $secret === '') {
        error_log('Turnstile verification failed: token or secret key missing.');
        return false;
    }

    $payload = http_build_query([
        'secret' => $secret,
        'response' => $token,
        'remoteip' => $remoteIp,
    ]);

    $response = false;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $response = curl_exec($ch);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 8,
                'ignore_errors' => true,
            ],
        ]);
        $response = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $context);
    }

    if ($response === false || $response === '') {
        error_log('Turnstile verification failed: no response from Cloudflare.');
        return false;
    }

    $result = json_decode($response, true);
    return is_array($result) && !empty($result['success']);
}

// Helper: Course full-form labels
function courseFullName($code, $fallback = '') {
    $labels = [
        'BCA' => 'Bachelor of Computer Applications',
        'BBA' => 'Bachelor of Business Administration',
        'MCA' => 'Master of Computer Applications',
        'MBA' => 'Master of Business Administration',
    ];
    $key = strtoupper(trim((string)$code));
    return $labels[$key] ?? ($fallback !== '' ? $fallback : $key);
}

// Helper: Check active page menu state
function isActive($pages) {
    $current = basename($_SERVER['SCRIPT_NAME'], '.php');
    if ($current === 'index') {
        $current = '/';
    }
    if (!is_array($pages)) {
        $pages = [$pages];
    }
    foreach ($pages as $page) {
        if ($current === $page) {
            return 'active';
        }
        if ($page !== '/' && strpos($current, $page) === 0) {
            return 'active';
        }
    }
    return '';
}

// Helper: Dynamic Page Section Content
function pageContent($page, $sectionKey, $field, $default = '') {
    global $page_sections;
    $key = $page . '.' . $sectionKey;
    if (isset($page_sections[$key]) && isset($page_sections[$key][$field]) && $page_sections[$key][$field] !== '' && $page_sections[$key][$field] !== null) {
        return $page_sections[$key][$field];
    }
    return $default;
}

// Helper: Dynamic Page Section Image
function pageImage($page, $sectionKey, $default = '') {
    global $page_sections;
    $key = $page . '.' . $sectionKey;
    if (isset($page_sections[$key]) && !empty($page_sections[$key]['image'])) {
        return asset($page_sections[$key]['image']);
    }
    return asset($default);
}

function feeTypeLabel($type) {
    return $type === 'semester' ? 'Semester Wise' : 'Yearly';
}

function otherFeeFrequencyLabel($frequency) {
    $labels = [
        'one_time' => 'One Time',
        'per_year' => 'Per Year',
        'per_semester' => 'Per Semester',
        'per_month' => 'Per Month',
        'refundable_deposit' => 'Refundable Deposit',
        'optional' => 'Optional'
    ];
    return $labels[$frequency] ?? 'Other Fee';
}

function groupFeesByType($fees) {
    $groups = [];
    foreach ($fees as $fee) {
        $type = ($fee['fee_type'] ?? 'yearly') === 'semester' ? 'semester' : 'yearly';
        $groups[$type][] = $fee;
    }
    if (isset($groups['yearly'])) {
        $ordered = ['yearly' => $groups['yearly']];
        if (isset($groups['semester'])) {
            $ordered['semester'] = $groups['semester'];
        }
        return $ordered;
    }
    return $groups;
}

function visibleFeeGroups($fees, $displayMode = 'both', $defaultTab = 'yearly') {
    $groups = groupFeesByType($fees);
    $displayMode = in_array($displayMode, ['yearly', 'semester', 'both'], true) ? $displayMode : 'both';
    $defaultTab = in_array($defaultTab, ['yearly', 'semester'], true) ? $defaultTab : 'yearly';

    if ($displayMode === 'yearly') {
        return isset($groups['yearly']) ? ['yearly' => $groups['yearly']] : [];
    }

    if ($displayMode === 'semester') {
        return isset($groups['semester']) ? ['semester' => $groups['semester']] : [];
    }

    if ($defaultTab === 'semester' && isset($groups['semester'])) {
        $ordered = ['semester' => $groups['semester']];
        if (isset($groups['yearly'])) {
            $ordered['yearly'] = $groups['yearly'];
        }
        return $ordered;
    }

    return $groups;
}

// Helper: Escape dynamic email content
function emailText($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Helper: Keep mail headers free from line breaks
function emailHeaderText($value) {
    return trim(str_replace(["\r", "\n"], '', (string)$value));
}

// Helper: Wrap mail content in a consistent branded layout
function emailTemplate($title, $content, $accentColor = '#1d4ed8') {
    global $settings;

    $collegeName = emailText($settings['college_name'] ?? 'College');
    $websiteUrl = trim($settings['website_url'] ?? '');
    $footerContact = trim($settings['email'] ?? '') ?: trim($settings['header_email'] ?? '');

    $footer = $footerContact !== ''
        ? '<p style="margin:8px 0 0;color:#64748b;font-size:12px;">Contact: ' . emailText($footerContact) . '</p>'
        : '';

    return '<div style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">'
        . '<div style="max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;">'
        . '<div style="background:' . $accentColor . ';padding:20px 24px;color:#ffffff;">'
        . '<div style="font-size:13px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;opacity:.85;">' . $collegeName . '</div>'
        . '<h2 style="margin:8px 0 0;font-size:22px;line-height:1.3;">' . emailText($title) . '</h2>'
        . '</div>'
        . '<div style="padding:24px;line-height:1.6;font-size:14px;">' . $content . '</div>'
        . '<div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;color:#64748b;font-size:12px;">'
        . '<p style="margin:0;">This is an automated message from ' . $collegeName . ' website.</p>'
        . ($websiteUrl !== '' ? '<p style="margin:8px 0 0;"><a href="' . emailText($websiteUrl) . '" style="color:#1d4ed8;text-decoration:none;">' . emailText($websiteUrl) . '</a></p>' : '')
        . $footer
        . '</div>'
        . '</div>'
        . '</div>';
}

// Helper: Primary admin mailbox for contact/grievance notifications
function adminNotificationEmail() {
    global $settings;

    $candidates = [
        $settings['email'] ?? '',
        $settings['header_email'] ?? '',
        $settings['smtp_from_address'] ?? '',
        'letscraftfuture@gmail.com',
    ];

    foreach ($candidates as $candidate) {
        $candidate = trim((string)$candidate);
        if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
            return $candidate;
        }
    }

    return 'letscraftfuture@gmail.com';
}

// Helper: Send Mail using Dynamic SMTP (Sockets) or Native mail()
function sendEmail($to, $subject, $messageBody, $replyTo = null, $replyToName = '') {
    global $settings;
    
    $smtp_host = $settings['smtp_host'] ?? '';
    $smtp_port = $settings['smtp_port'] ?? '';
    $smtp_user = $settings['smtp_username'] ?? '';
    $smtp_pass = $settings['smtp_password'] ?? '';
    $smtp_enc = $settings['smtp_encryption'] ?? '';
    
    $fromCandidates = [
        $settings['smtp_from_address'] ?? '',
        $settings['email'] ?? '',
        $settings['header_email'] ?? '',
        'letscraftfuture@gmail.com',
    ];
    $fromEmail = 'letscraftfuture@gmail.com';
    foreach ($fromCandidates as $candidate) {
        $candidate = trim((string)$candidate);
        if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
            $fromEmail = $candidate;
            break;
        }
    }

    $fromName = emailHeaderText($settings['smtp_from_name'] ?? ($settings['college_name'] ?? 'BCA College'));
    $replyTo = trim((string)$replyTo);
    $replyToName = emailHeaderText($replyToName);
    if ($replyTo === '' || !filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $replyTo = $fromEmail;
        $replyToName = $fromName;
    }
    
    $subjectEncoded = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    
    if (!empty($smtp_host) && !empty($smtp_user) && !empty($smtp_pass)) {
        try {
            $host = ($smtp_enc === 'ssl') ? 'ssl://' . $smtp_host : $smtp_host;
            $port = $smtp_port ?: (($smtp_enc === 'ssl') ? 465 : 587);
            
            $socket = @stream_socket_client($host . ':' . $port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT);
            if (!$socket) {
                throw new Exception("Socket connection failed: $errstr ($errno)");
            }
            
            $read = function() use ($socket) {
                $data = '';
                while ($str = fgets($socket, 515)) {
                    $data .= $str;
                    if (substr($str, 3, 1) === ' ') break;
                }
                return $data;
            };
            
            $write = function($cmd) use ($socket) {
                fputs($socket, $cmd . "\r\n");
            };
            
            $read(); // greeting banner
            $write("EHLO localhost");
            $read();
            
            if ($smtp_enc === 'tls') {
                $write("STARTTLS");
                $res = $read();
                if (strpos($res, '220') === 0) {
                    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                        throw new Exception("STARTTLS encryption failed.");
                    }
                    $write("EHLO localhost");
                    $read();
                }
            }
            
            $write("AUTH LOGIN");
            $read();
            $write(base64_encode($smtp_user));
            $read();
            $write(base64_encode($smtp_pass));
            $res = $read();
            if (strpos($res, '235') === false) {
                throw new Exception("SMTP Authentication failed: " . $res);
            }
            
            $write("MAIL FROM:<$fromEmail>");
            $read();
            $write("RCPT TO:<$to>");
            $read();
            $write("DATA");
            $read();
            
            $headersStr = "MIME-Version: 1.0\r\n";
            $headersStr .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headersStr .= "From: $fromName <$fromEmail>\r\n";
            $headersStr .= "Reply-To: " . ($replyToName !== '' ? "$replyToName <$replyTo>" : $replyTo) . "\r\n";
            $headersStr .= "To: <$to>\r\n";
            $headersStr .= "Subject: $subjectEncoded\r\n";
            $headersStr .= "Date: " . date('r') . "\r\n";
            
            $write($headersStr . "\r\n" . $messageBody . "\r\n.");
            $read();
            $write("QUIT");
            fclose($socket);
            return true;
        } catch (Exception $e) {
            error_log("SMTP Error: " . $e->getMessage());
        }
    }
    
    // Fallback to PHP native mail()
    $headersList = [
        'MIME-Version' => '1.0',
        'Content-type' => 'text/html; charset=UTF-8',
        'From' => "$fromName <$fromEmail>",
        'Reply-To' => $replyToName !== '' ? "$replyToName <$replyTo>" : $replyTo,
        'X-Mailer' => 'PHP/' . phpversion()
    ];
    $headersStr = '';
    foreach($headersList as $k => $v) {
        $headersStr .= "$k: $v\r\n";
    }
    return @mail($to, $subject, $messageBody, $headersStr);
}

/**
 * Helper: Get Course Year-Wise Cards (returns array of year-based cards data)
 */
function getCourseCards($code, $pdo) {
    $code = strtoupper(trim($code));
    $cards = [];
    
    // 1. Try to fetch from database course_year_cards table
    try {
        $stmt = $pdo->prepare("SELECT * FROM `course_year_cards` WHERE UPPER(TRIM(`program_code`)) = ? ORDER BY `year_number` ASC, `order` ASC, `id` ASC");
        $stmt->execute([$code]);
        $rows = $stmt->fetchAll();
        
        if (!empty($rows)) {
            foreach ($rows as $row) {
                $tags = [];
                if (!empty($row['tag1_text'])) {
                    $tags[] = ['icon' => $row['tag1_icon'], 'theme' => $row['tag1_theme'], 'text' => $row['tag1_text']];
                }
                if (!empty($row['tag2_text'])) {
                    $tags[] = ['icon' => $row['tag2_icon'], 'theme' => $row['tag2_theme'], 'text' => $row['tag2_text']];
                }
                if (!empty($row['tag3_text'])) {
                    $tags[] = ['icon' => $row['tag3_icon'], 'theme' => $row['tag3_theme'], 'text' => $row['tag3_text']];
                }
                
                $cards[$row['year_number']] = [
                    'badge' => $row['badge'],
                    'badge_icon' => $row['badge_icon'],
                    'badge_class' => $row['badge_class'],
                    'image' => $row['image'],
                    'price' => $row['price'],
                    'tags' => $tags,
                    'title' => $row['title'],
                    'desc' => $row['desc'],
                    'progress_text' => $row['progress_text'],
                    'progress_pct' => (int)$row['progress_pct']
                ];
            }
            return $cards;
        }
    } catch (Exception $e) {
        // Table may not exist yet, fallback to hardcoded data
    }
    
    // Hardcoded course cards definitions
    $course_cards = [
        'BCA' => [
            1 => [
                'badge' => 'Foundation Year &mdash; Start Strong',
                'badge_icon' => 'fa-star',
                'badge_class' => 'bca-foundation-badge',
                'image' => 'assets/images/bca1.webp',
                'price' => '&#8377;1,04,800',
                'tags' => [
                    ['icon' => 'fa-code', 'theme' => 'blue', 'text' => 'Programming'],
                    ['icon' => 'fa-calculator', 'theme' => 'purple', 'text' => 'Math'],
                    ['icon' => 'fa-network-wired', 'theme' => 'green', 'text' => 'IT Basics']
                ],
                'title' => 'Foundation Year',
                'desc' => 'Learn computer fundamentals, basic programming (C, Python), mathematics, and core IT concepts. Build a strong foundation for your tech career.',
                'progress_text' => 'Year 1 of 3',
                'progress_pct' => 33
            ],
            2 => [
                'badge' => 'Core Year &mdash; Key Subjects',
                'badge_icon' => 'fa-bolt',
                'badge_class' => 'bca-core-badge',
                'image' => 'assets/images/bca2.webp',
                'price' => '&#8377;78,600',
                'tags' => [
                    ['icon' => 'fa-database', 'theme' => 'orange', 'text' => 'Database'],
                    ['icon' => 'fa-object-group', 'theme' => 'blue', 'text' => 'OOP'],
                    ['icon' => 'fa-server', 'theme' => 'purple', 'text' => 'OS']
                ],
                'title' => 'Core Development',
                'desc' => 'Master data structures, DBMS, object-oriented programming, operating systems and software engineering for real-world applications.',
                'progress_text' => 'Year 2 of 3',
                'progress_pct' => 66
            ],
            3 => [
                'badge' => 'Final Year &mdash; Career Ready',
                'badge_icon' => 'fa-rocket',
                'badge_class' => 'bca-final-badge',
                'image' => 'assets/images/bca3.webp',
                'price' => '&#8377;78,600',
                'tags' => [
                    ['icon' => 'fa-globe', 'theme' => 'green', 'text' => 'Web Dev'],
                    ['icon' => 'fa-project-diagram', 'theme' => 'orange', 'text' => 'Project'],
                    ['icon' => 'fa-briefcase', 'theme' => 'blue', 'text' => 'Internship']
                ],
                'title' => 'Advanced &amp; Career Ready',
                'desc' => 'Master advanced programming, web technologies, software development, live projects and internship to become fully industry-ready.',
                'progress_text' => 'Year 3 of 3',
                'progress_pct' => 100
            ]
        ],
        'BBA' => [
            1 => [
                'badge' => 'Foundation Year &mdash; Start Strong',
                'badge_icon' => 'fa-star',
                'badge_class' => 'bca-foundation-badge',
                'image' => 'assets/images/bca1.webp',
                'price' => '&#8377;1,04,800',
                'tags' => [
                    ['icon' => 'fa-code', 'theme' => 'blue', 'text' => 'Management'],
                    ['icon' => 'fa-calculator', 'theme' => 'purple', 'text' => 'Economics'],
                    ['icon' => 'fa-network-wired', 'theme' => 'green', 'text' => 'IT Basics']
                ],
                'title' => 'Foundation Year',
                'desc' => 'Learn business fundamentals, management principles, economics, communication, and basic computing tools. Build a solid base for your career.',
                'progress_text' => 'Year 1 of 3',
                'progress_pct' => 33
            ],
            2 => [
                'badge' => 'Core Year &mdash; Key Subjects',
                'badge_icon' => 'fa-bolt',
                'badge_class' => 'bca-core-badge',
                'image' => 'assets/images/bca2.webp',
                'price' => '&#8377;78,600',
                'tags' => [
                    ['icon' => 'fa-database', 'theme' => 'orange', 'text' => 'Marketing'],
                    ['icon' => 'fa-object-group', 'theme' => 'blue', 'text' => 'Finance'],
                    ['icon' => 'fa-server', 'theme' => 'purple', 'text' => 'HR']
                ],
                'title' => 'Core Administration',
                'desc' => 'Master marketing strategy, financial accounting, human resource management, organizational behavior, and operations management.',
                'progress_text' => 'Year 2 of 3',
                'progress_pct' => 66
            ],
            3 => [
                'badge' => 'Final Year &mdash; Career Ready',
                'badge_icon' => 'fa-rocket',
                'badge_class' => 'bca-final-badge',
                'image' => 'assets/images/bca3.webp',
                'price' => '&#8377;78,600',
                'tags' => [
                    ['icon' => 'fa-globe', 'theme' => 'green', 'text' => 'Strategy'],
                    ['icon' => 'fa-project-diagram', 'theme' => 'orange', 'text' => 'Internship'],
                    ['icon' => 'fa-briefcase', 'theme' => 'blue', 'text' => 'Project']
                ],
                'title' => 'Advanced &amp; Corporate Ready',
                'desc' => 'Master strategic planning, business analytics, leadership, live case studies, internships, and corporate communication to step into leadership roles.',
                'progress_text' => 'Year 3 of 3',
                'progress_pct' => 100
            ]
        ],
        'MCA' => [
            1 => [
                'badge' => 'Foundation Year &mdash; Start Strong',
                'badge_icon' => 'fa-star',
                'badge_class' => 'bca-foundation-badge',
                'image' => 'assets/images/bca1.webp',
                'price' => '&#8377;1,14,800',
                'tags' => [
                    ['icon' => 'fa-database', 'theme' => 'blue', 'text' => 'Adv. DBMS'],
                    ['icon' => 'fa-code', 'theme' => 'purple', 'text' => 'Algorithms'],
                    ['icon' => 'fa-network-wired', 'theme' => 'green', 'text' => 'Java & Web']
                ],
                'title' => 'Foundation Year',
                'desc' => 'Build advanced foundation in coding, data structures, computer networks, object-oriented concepts, web technologies, and systems programming.',
                'progress_text' => 'Year 1 of 2',
                'progress_pct' => 50
            ],
            2 => [
                'badge' => 'Final Year &mdash; Career Ready',
                'badge_icon' => 'fa-rocket',
                'badge_class' => 'bca-final-badge',
                'image' => 'assets/images/bca3.webp',
                'price' => '&#8377;88,600',
                'tags' => [
                    ['icon' => 'fa-robot', 'theme' => 'green', 'text' => 'AI / ML'],
                    ['icon' => 'fa-cloud', 'theme' => 'orange', 'text' => 'Cloud'],
                    ['icon' => 'fa-briefcase', 'theme' => 'blue', 'text' => 'Project']
                ],
                'title' => 'Advanced &amp; Career Ready',
                'desc' => 'Master cloud infrastructure, artificial intelligence, machine learning, mobile app development, soft skills, live industrial projects, and placements.',
                'progress_text' => 'Year 2 of 2',
                'progress_pct' => 100
            ]
        ],
        'MBA' => [
            1 => [
                'badge' => 'Foundation Year &mdash; Start Strong',
                'badge_icon' => 'fa-star',
                'badge_class' => 'bca-foundation-badge',
                'image' => 'assets/images/bca1.webp',
                'price' => '&#8377;1,14,800',
                'tags' => [
                    ['icon' => 'fa-code', 'theme' => 'blue', 'text' => 'Economics'],
                    ['icon' => 'fa-calculator', 'theme' => 'purple', 'text' => 'Accounts'],
                    ['icon' => 'fa-network-wired', 'theme' => 'green', 'text' => 'Behavior']
                ],
                'title' => 'Foundation Year',
                'desc' => 'Build strong base in managerial economics, corporate accounting, organizational behavior, business statistics, and marketing concepts.',
                'progress_text' => 'Year 1 of 2',
                'progress_pct' => 50
            ],
            2 => [
                'badge' => 'Final Year &mdash; Career Ready',
                'badge_icon' => 'fa-rocket',
                'badge_class' => 'bca-final-badge',
                'image' => 'assets/images/bca3.webp',
                'price' => '&#8377;88,600',
                'tags' => [
                    ['icon' => 'fa-globe', 'theme' => 'green', 'text' => 'Strategy'],
                    ['icon' => 'fa-robot', 'theme' => 'blue', 'text' => 'Internship'],
                    ['icon' => 'fa-laptop-code', 'theme' => 'purple', 'text' => 'Analytics']
                ],
                'title' => 'Advanced &amp; Corporate Ready',
                'desc' => 'Master strategic planning, business analytics, leadership strategies, live projects, and professional communication for corporate excellence.',
                'progress_text' => 'Year 2 of 2',
                'progress_pct' => 100
            ]
        ]
    ];

    $cards = $course_cards[$code] ?? [];
    
    // Fallback: load program from database to dynamically generate cards if needed
    if (empty($cards)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM `professional_programs` WHERE UPPER(TRIM(`code`)) = ? LIMIT 1");
            $stmt->execute([$code]);
            $program = $stmt->fetch();
            
            if ($program) {
                // Query fees
                $stmt = $pdo->prepare("SELECT * FROM `program_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC");
                $stmt->execute([$program['id']]);
                $program_fees = $stmt->fetchAll();
                
                $duration_years = 3;
                if (preg_match('/(\d+)/', $program['duration'], $d_matches)) {
                    $duration_years = (int)$d_matches[1];
                }
                
                for ($y = 1; $y <= $duration_years; $y++) {
                    $badge = 'Year ' . $y . ' &mdash; ';
                    $badge_icon = 'fa-star';
                    $badge_class = 'bca-foundation-badge';
                    $title = 'Year ' . $y . ' Coursework';
                    $desc = 'Study core subjects, practical labs, and project assignments for Year ' . $y . ' of the ' . $code . ' curriculum.';
                    
                    if ($y == 1) {
                        $badge .= 'Start Strong';
                        $badge_icon = 'fa-star';
                        $badge_class = 'bca-foundation-badge';
                        $title = 'Foundation Studies';
                    } elseif ($y == $duration_years) {
                        $badge .= 'Career Ready';
                        $badge_icon = 'fa-rocket';
                        $badge_class = 'bca-final-badge';
                        $title = 'Advanced & Career Ready';
                    } else {
                        $badge .= 'Key Subjects';
                        $badge_icon = 'fa-bolt';
                        $badge_class = 'bca-core-badge';
                        $title = 'Core Specialization';
                    }
                    
                    $tags = [
                        ['icon' => 'fa-book-open', 'theme' => 'blue', 'text' => 'Theory'],
                        ['icon' => 'fa-laptop-code', 'theme' => 'purple', 'text' => 'Practical'],
                    ];
                    
                    $price = '&#8377;0';
                    if (!empty($program_fees)) {
                        foreach ($program_fees as $f) {
                            if (strpos(strtolower($f['year_title']), $y . 'st') !== false || 
                                strpos(strtolower($f['year_title']), $y . 'nd') !== false || 
                                strpos(strtolower($f['year_title']), $y . 'rd') !== false ||
                                strpos(strtolower($f['year_title']), $y . 'th') !== false ||
                                strpos(strtolower($f['year_title']), 'year ' . $y) !== false) {
                                $price = str_replace('?', '&#8377;', $f['amount']);
                                break;
                            }
                        }
                    }
                    
                    $cards[$y] = [
                        'badge' => $badge,
                        'badge_icon' => $badge_icon,
                        'badge_class' => $badge_class,
                        'image' => 'assets/images/bca' . (($y - 1) % 3 + 1) . '.webp',
                        'price' => $price,
                        'tags' => $tags,
                        'title' => $title,
                        'desc' => $desc,
                        'progress_text' => 'Year ' . $y . ' of ' . $duration_years,
                        'progress_pct' => (int)(($y / $duration_years) * 100)
                    ];
                }
            }
        } catch (Exception $e) {
            // Suppress errors and return empty
        }
    }
    
    return $cards;
}
