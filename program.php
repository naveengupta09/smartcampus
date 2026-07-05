<?php
// Dynamic Course/Program Details Template
require_once __DIR__ . '/config/config.php';

$code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';

// Valid course codes (dynamically fetched from professional_programs table)
$allowed_codes = [];
try {
    $stmt_codes = $pdo->query("SELECT `code` FROM `professional_programs` ORDER BY `order` ASC");
    $allowed_codes = $stmt_codes->fetchAll(PDO::FETCH_COLUMN);
    $allowed_codes = array_map('strtoupper', array_map('trim', $allowed_codes));
} catch (Exception $e) {
    $allowed_codes = ['BCA', 'BBA', 'MCA', 'MBA']; // fallback
}

if ($code === '' || !in_array($code, $allowed_codes)) {
    header('Location: ' . url('courses.php'));
    exit;
}

$lc_code = strtolower($code);
$program = null;
$faqs = [];
$testimonials = [];

try {
    // Query professional program
    $stmt = $pdo->prepare("SELECT * FROM `professional_programs` WHERE `code` = ? LIMIT 1");
    $stmt->execute([$code]);
    $program = $stmt->fetch();
    
    if (!$program) {
        header('Location: ' . url('courses.php'));
        exit;
    }
    
    // Query curriculums
    $stmt = $pdo->prepare("SELECT * FROM `curricula` WHERE `professional_program_id` = ? ORDER BY `order` ASC");
    $stmt->execute([$program['id']]);
    $program['curriculums'] = $stmt->fetchAll();
    
    // Query fees
    $stmt = $pdo->prepare("SELECT * FROM `program_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC");
    $stmt->execute([$program['id']]);
    $program['fees'] = $stmt->fetchAll();

    // Query other/additional fees
    $stmt = $pdo->prepare("SELECT * FROM `program_other_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC, `id` ASC");
    $stmt->execute([$program['id']]);
    $program['otherFees'] = $stmt->fetchAll();
    
    // Query payment options
    $stmt = $pdo->prepare("SELECT * FROM `payment_options` WHERE `professional_program_id` = ? AND `is_active` = 1 ORDER BY `order` ASC");
    $stmt->execute([$program['id']]);
    $program['paymentOptions'] = $stmt->fetchAll();
    
    // Query FAQs
    $stmt = $pdo->query("SELECT * FROM `faqs` WHERE `is_active` = 1 ORDER BY `order` ASC");
    $faqs = $stmt->fetchAll();
    
    // Query Testimonials
    $stmt = $pdo->query("SELECT * FROM `testimonials` WHERE `is_active` = 1 ORDER BY `order` ASC");
    $testimonials = $stmt->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

$page_title = $program['name'] . " (" . $code . ")";
$global_settings = $settings;

// Scoped fallbacks for dynamic sections
$default_hero_sub = 'OUR COURSES > ' . $code;
$default_hero_title = match($code) {
    'BCA' => 'Bachelor of Computer Applications',
    'BBA' => 'Bachelor of Business Administration',
    'MCA' => 'Master of Computer Applications',
    'MBA' => 'Master of Business Administration',
    default => $program['name']
};
$default_hero_desc = match($code) {
    'BCA' => 'Best BCA Computer Course with Practical Training.',
    'BBA' => 'Best BBA Management Course with Corporate Exposure.',
    'MCA' => 'Best MCA Computer Course with Advanced Practical Training.',
    'MBA' => 'Best MBA Management Course with Corporate Exposure.',
    default => 'Premium Professional Program.'
};
$default_hero_img = match($code) {
    'BCA' => 'assets/images/keshav-computer-image.webp',
    'BBA' => 'assets/images/bba-hero-image.png',
    'MCA' => 'assets/images/mca-hero-image.png',
    'MBA' => 'assets/images/mba-hero-image.png',
    default => 'assets/images/keshav-computer-image.webp'
};

$default_intro_title = 'Best ' . $code . ' College in Begusarai';
$default_intro_sub = $code . ' Admission 2026-' . (strpos($program['duration'], '2') !== false ? '2028' : '2029') . ' | ' . ($global_settings['college_name'] ?? 'Letscraft Future College');
$default_intro_content = match($code) {
    'BCA' => 'BCA stands for Bachelor of Computer Applications, a comprehensive three-year undergraduate program split into six semesters. It focuses on in-depth studies of computer and information technology-related subjects with cutting-edge curriculum and industry exposure.',
    'BBA' => 'BBA stands for Bachelor of Business Administration, a comprehensive three-year undergraduate program split into six semesters. It focuses on corporate management, administration, leadership skills, and industry exposure.',
    'MCA' => 'MCA stands for Master of Computer Applications, a comprehensive two-year postgraduate program split into four semesters. It focuses on advanced computer applications, software development, databases, cloud technologies, and industry exposure.',
    'MBA' => 'MBA stands for Master of Business Administration, a comprehensive two-year postgraduate program split into four semesters. It focuses on corporate strategy, administration, financial management, leadership, marketing, HR and industry exposure.',
    default => ''
};

$default_faq_about = match($code) {
    'BCA' => 'BCA is widely recognized as the best IT/CS undergraduate course...',
    'BBA' => 'BBA is widely recognized as the best business undergraduate course...',
    'MCA' => 'MCA is widely recognized as the best IT/CS postgraduate course...',
    'MBA' => 'MBA is widely recognized as the best management postgraduate course...',
    default => ''
};

// Year Card definitions mapping
$cards = getCourseCards($code, $pdo);
$is_pg = (strpos($program['duration'], '2') !== false); // Two-year program

require_once __DIR__ . '/includes/header.php';
?>
<!-- Include FontAwesome for icons if not already in header -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Include Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Scoped CSS for Program Details Page */
    .bca-page {
        font-family: 'Inter', sans-serif;
        background: #fdfdfd;
        color: #333;
    }
    .bca-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    /* Hero Section */
    .bca-hero {
        min-height: calc(100vh - 220px);
        display: flex;
        align-items: center;
        padding: 40px 0;
        background: #fff;
        box-sizing: border-box;
    }
    .bca-hero-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 50px;
        align-items: center;
    }
    .breadcrumb {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 20px;
    }
    .breadcrumb span {
        color: #0056ff;
        font-weight: 500;
    }
    .hero-title {
        font-size: 3.2rem;
        line-height: 1.15;
        font-weight: 700;
        margin-bottom: 12px;
        color: #111827;
    }
    .hero-title .highlight {
        color: #2563eb;
        display: block;
    }
    .hero-title .sub-title {
        font-size: 2rem;
        color: #374151;
        font-weight: 400;
        display: block;
        margin-top: 8px;
    }
    .hero-desc {
        font-size: 1.15rem;
        color: #4b5563;
        line-height: 1.7;
        margin-bottom: 15px;
        max-width: 550px;
    }
    .hero-bullets {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .hero-bullets li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        color: #374151;
        font-weight: 500;
    }
    .hero-bullets i {
        color: #16a34a;
        font-size: 1.2rem;
    }
    .hero-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .btn-primary {
        background: #2563eb;
        color: #fff;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid #2563eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
    }
    .btn-outline {
        background: #fff;
        color: #374151;
        padding: 14px 28px;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        border: 1px solid #d1d5db;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-outline:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .hero-image {
        width: 100%;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }
    
    /* Info Bar */
    .info-bar {
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        padding: 140px 0 60px 0;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        text-align: center;
    }
    .info-item h4 {
        font-size: 1rem;
        color: #6b7280;
        font-weight: 500;
        margin-bottom: 8px;
    }
    .info-item p {
        font-size: 1.2rem;
        color: #111827;
        font-weight: 700;
    }

    /* About Section */
    .bca-about {
        padding: 80px 0;
        background: #fff;
    }
    .about-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        padding: 50px;
        border: 1px solid #f3f4f6;
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 50px;
    }
    .badges {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    .badge-purple {
        background: #f3e8ff;
        color: #7e22ce;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
    }
    .badge-teal {
        background: #ccfbf1;
        color: #0f766e;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
    }
    .about-card h2 {
        font-size: 2.2rem;
        color: #111827;
        font-weight: 700;
        margin-bottom: 15px;
    }
    .about-card h3 {
        font-size: 1.2rem;
        color: #6b7280;
        font-weight: 500;
        margin-bottom: 30px;
    }
    .gradient-card {
        background: linear-gradient(135deg, #7c3aed, #4f46e5);
        border-radius: 20px;
        padding: 40px;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.3);
    }
    .gradient-card i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.9;
    }
    .gradient-card h4 {
        font-size: 1.5rem;
        font-weight: 600;
    }

    /* Fee Section */
    .bca-fee {
        padding: 80px 0;
        background: #f4f7fe;
    }
    .fee-header-text {
        text-align: center;
        margin-bottom: 40px;
    }
    .fee-header-text h2 {
        font-size: 2.5rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
    }
    .fee-header-text p {
        color: #6b7280;
        max-width: 600px;
        margin: 0 auto;
        font-size: 1.05rem;
    }
    .fee-master-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        overflow: hidden;
        max-width: 900px;
        margin: 0 auto;
    }
    .fee-card-header {
        background: linear-gradient(135deg, #2563eb, #a855f7);
        color: #fff;
        padding: 40px 20px;
        text-align: center;
    }
    .fee-card-header h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .fee-card-header p {
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 20px;
    }
    .fee-duration-badge {
        background: rgba(255,255,255,0.2);
        padding: 8px 24px;
        border-radius: 50px;
        font-weight: 600;
        display: inline-block;
        backdrop-filter: blur(5px);
    }
    .fee-card-body {
        padding: 40px;
    }
    .fee-grid-new {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }
    .fee-col-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 20px;
    }
    .fee-mode-tabs {
        display: flex;
        gap: 8px;
        padding: 4px;
        margin: -6px 0 18px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .fee-mode-btn {
        flex: 1;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #475569;
        cursor: pointer;
        font-size: 0.86rem;
        font-weight: 700;
        min-height: 38px;
        padding: 9px 12px;
        transition: all 0.2s ease;
    }
    .fee-mode-btn.active {
        background: #ffffff;
        color: #1e3a8a;
        box-shadow: 0 1px 6px rgba(15, 23, 42, 0.08);
    }
    .fee-mode-panel {
        display: none;
    }
    .fee-mode-panel.active {
        display: block;
    }
    .fee-left {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .fee-row {
        border-radius: 12px;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        flex-grow: 1;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .fee-row:last-child {
        margin-bottom: 0;
    }
    .fee-row-blue {
        background: #eff6ff;
        border: 1px solid #dbeafe;
    }
    .fee-row-blue:hover {
        background: #dbeafe;
        border-color: #93c5fd;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.08);
    }
    .fee-row-green {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
    }
    .fee-row-green:hover {
        background: #dcfce7;
        border-color: #86efac;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(22, 163, 74, 0.08);
    }
    .fee-row-purple {
        background: #faf5ff;
        border: 1px solid #f3e8ff;
    }
    .fee-row-purple:hover {
        background: #f3e8ff;
        border-color: #d8b4fe;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(147, 51, 234, 0.08);
    }
    .fee-row-indigo {
        background: #eef2ff;
        border: 1px solid #e0e7ff;
    }
    .fee-row-indigo:hover {
        background: #e0e7ff;
        border-color: #a5b4fc;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.08);
    }
    .fee-row-emerald {
        background: #ecfdf5;
        border: 1px solid #d1fae5;
    }
    .fee-row-emerald:hover {
        background: #d1fae5;
        border-color: #6ee7b7;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.08);
    }
    .fee-row-amber {
        background: #fffbeb;
        border: 1px solid #fef3c7;
    }
    .fee-row-amber:hover {
        background: #fef3c7;
        border-color: #fcd34d;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(217, 119, 6, 0.08);
    }
    .fee-row-rose {
        background: #fff1f2;
        border: 1px solid #ffe4e6;
    }
    .fee-row-rose:hover {
        background: #ffe4e6;
        border-color: #fda4af;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(225, 29, 72, 0.08);
    }
    .fee-row-total {
        background: #bfdbfe;
        border: 2px solid #93c5fd;
    }
    .fee-row-total:hover {
        background: #93c5fd;
        border-color: #60a5fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(30, 58, 138, 0.12);
    }
    .fee-row-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .fee-row-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        flex-shrink: 0;
    }
    .icon-blue { background: #2563eb; }
    .icon-green { background: #16a34a; }
    .icon-purple { background: #9333ea; }
    .icon-indigo { background: #4f46e5; }
    .icon-emerald { background: #059669; }
    .icon-amber { background: #d97706; }
    .icon-rose { background: #e11d48; }
    
    .fee-row-title { font-weight: 600; font-size: 0.95rem; }
    .title-blue { color: #1e3a8a; }
    .title-green { color: #14532d; }
    .title-purple { color: #581c87; }
    .title-indigo { color: #312e81; }
    .title-emerald { color: #064e3b; }
    .title-amber { color: #78350f; }
    .title-rose { color: #881337; }
    
    .fee-row-sub { font-size: 0.8rem; }
    .sub-blue { color: #60a5fa; }
    .sub-green { color: #4ade80; }
    .sub-purple { color: #c084fc; }
    .sub-indigo { color: #818cf8; }
    .sub-emerald { color: #34d399; }
    .sub-amber { color: #f59e0b; }
    .sub-rose { color: #fb7185; }
    
    .fee-row-amount { font-weight: 700; font-size: 1.2rem; }
    .amount-blue { color: #2563eb; }
    .amount-black { color: #111827; }

    .fee-right {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .fee-pay-card {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 12px;
        padding: 20px;
        flex-grow: 1;
    }
    .fee-option-item {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .fee-option-item:hover {
        transform: translateX(4px);
        background: #f8fafc !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05) !important;
    }

    /* FAQ Section */
    .bca-faq {
        padding: 80px 0;
        background: #f4f7fe;
    }
    .faq-header {
        text-align: center;
        margin-bottom: 50px;
    }
    .faq-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 15px;
    }
    .faq-header p {
        font-size: 1.1rem;
        color: #6b7280;
        max-width: 600px;
        margin: 0 auto;
    }
    .faq-tabs-wrapper {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(18, 43, 102, 0.05);
        padding: 15px 20px;
        margin: 0 auto 40px auto;
        width: 100%;
    }
    .faq-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: center;
    }
    .faq-tab-btn {
        background: #f8fafc;
        color: #4b5563;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .faq-tab-btn:hover {
        background: #f1f5f9;
        color: #111827;
    }
    .faq-tab-btn.active {
        background: #2563eb;
        color: white;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
    }
    
    .faq-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .faq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
        counter-reset: faq-counter;
    }
    .faq-item {
        background: #fff;
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(18, 43, 102, 0.05);
    }
    .faq-item.active {
        box-shadow: 0 8px 25px rgba(18, 43, 102, 0.08);
    }
    .faq-question {
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        cursor: pointer;
        user-select: none;
    }
    .q-badge {
        background: #e0e7ff;
        color: #4f46e5;
        min-width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        flex-shrink: 0;
        counter-increment: faq-counter;
    }
    .q-badge::before {
        content: "Q" counter(faq-counter);
    }
    .faq-question-text {
        flex: 1;
        font-weight: 600;
        color: #111827;
        font-size: 1.05rem;
        line-height: 1.4;
        margin-top: 5px;
    }
    .faq-question:hover .faq-question-text {
        color: #2563eb;
    }
    .faq-icon {
        color: #9ca3af;
        transition: transform 0.3s ease;
        margin-top: 8px;
        font-size: 0.9rem;
    }
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
        color: #2563eb;
    }
    .faq-answer {
        padding: 0 24px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, padding 0.3s ease;
        color: #4b5563;
        line-height: 1.7;
        text-align: justify;
    }
    .faq-item.active .faq-answer {
        padding: 0 24px 24px 76px;
        max-height: 500px;
    }
    /* CURRICULUM SECTION */
    .bca-curriculum-section { padding: 80px 20px 100px 20px; background: #fdfdfd; }
    
    .curriculum-header-wrapper {
        text-align: center;
        margin-bottom: 50px;
    }
    .curriculum-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #eff6ff;
        color: #2563eb;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    .bca-subject-title { font-size: 2.5rem; font-weight: 800; color: #111827; margin-bottom: 15px; }
    .curriculum-subtitle { font-size: 1.1rem; color: #6b7280; max-width: 600px; margin: 0 auto; }
    
    .bca-accordion-wrapper { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr; gap: 20px; align-items: start; }
    @media (min-width: 768px) { .bca-accordion-wrapper { grid-template-columns: 1fr 1fr; gap: 25px; } }
    
    .bca-accordion { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; transition: all 0.3s ease; }
    .bca-accordion:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.08); transform: translateY(-3px); border-color: #dbeafe; }
    
    .bca-accordion-header { padding: 22px 25px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 1.15rem; color: #1e3a8a; background: #fff; transition: all 0.3s ease; }
    .sem-header-left { display: flex; align-items: center; gap: 15px; }
    .sem-icon { width: 40px; height: 40px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s ease; }
    
    .bca-accordion.active .bca-accordion-header { background: linear-gradient(135deg, #2563eb, #3b82f6); color: #fff; }
    .bca-accordion.active .sem-icon { background: rgba(255,255,255,0.2); color: #fff; }
    
    .bca-accordion-content { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.4s ease; background: #f8fafc; }
    .bca-accordion.active .bca-accordion-content { max-height: 800px; padding: 25px; border-top: 1px solid #e5e7eb; }
    
    .bca-accordion-content-inner ul { list-style: none; padding: 0; margin: 0; }
    .bca-accordion-content-inner ul li { padding: 14px 16px; margin-bottom: 8px; background: #fff; border-radius: 8px; border: 1px solid #f1f5f9; color: #4b5563; font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease; }
    .bca-accordion-content-inner ul li:hover { transform: translateX(5px); border-color: #bfdbfe; color: #1e3a8a; box-shadow: 0 2px 8px rgba(37,99,235,0.08); }
    .bca-accordion-content-inner ul li::before { content: '\f121'; font-family: 'Font Awesome 5 Free'; font-weight: 900; color: #3b82f6; font-size: 1.1rem; }
    .bca-accordion-content-inner ul li:last-child { margin-bottom: 0; }
    
    .bca-cta { max-width: 900px; margin: 40px auto 0; background: #1e3a8a; border-radius: 16px; padding: 30px; text-align: center; color: #fff; }
    .bca-cta h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 10px; }
    .bca-cta p { color: #93c5fd; margin-bottom: 20px; }
    .bca-btn { display: inline-block; background: #fff; color: #1e3a8a; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; }
    .bca-btn:hover { transform: scale(1.05); }
    
    .bca-icon::after { content: '\f078'; font-family: 'Font Awesome 5 Free'; font-weight: 900; transition: transform 0.3s ease; }
    .bca-accordion.active .bca-icon::after { transform: rotate(180deg); color: #fff; }
    /* BOTTOM CTA SECTION */
    .bottom-cta-section {
        background: linear-gradient(135deg, #2563eb, #a855f7);
        padding: 60px 20px;
        text-align: center;
        color: #fff;
    }
    .bottom-cta-section h2 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 15px;
    }
    .bottom-cta-section p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        line-height: 1.6;
        opacity: 0.9;
    }
    .bottom-cta-section .cta-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .btn-cta-white {
        background: #fff;
        color: #2563eb;
        width: auto;
        padding: 0 35px;
        height: 55px;
        justify-content: center;
        border-radius: 6px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: transform 0.3s, box-shadow 0.3s;
        box-sizing: border-box;
    }
    .btn-cta-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        color: #2563eb;
    }
    .btn-cta-blue {
        background: #3b82f6;
        color: #fff;
        width: auto;
        padding: 0 35px;
        height: 55px;
        justify-content: center;
        border-radius: 6px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid rgba(255,255,255,0.2);
        box-sizing: border-box;
    }
    .btn-cta-blue:hover {
        transform: translateY(-3px);
        background: #2563eb;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        color: #fff;
    }
    .testimonial-section {
        background: #f5f7fb !important;
    }
    .testimonial-section .note {
        background: #f5f7fb !important;
    }
    
    /* Layout adjustments for 2-column cards */
    @media (min-width: 768px) {
        .bca-courses-grid.grid-2-col {
            grid-template-columns: 1fr 1fr;
            max-width: 800px;
            margin: 0 auto;
        }
    }
    @media (max-width: 900px) {
        .bca-hero-grid, .about-card, .fee-grid-new, .faq-grid {
            grid-template-columns: 1fr;
        }
        .hero-title {
            font-size: 2.5rem;
        }
        .hero-buttons {
            flex-direction: column;
        }
        .info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .fee-card-body {
            padding: 20px;
        }
        .fee-row {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 15px;
        }
        .fee-row-left {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
        }
        .fee-row-amount {
            align-self: center;
        }
        .fee-col-title {
            text-align: center;
        }
        .fee-pay-card > p {
            text-align: center !important;
        }
        .fee-downpayment-text {
            display: flex !important;
            justify-content: center !important;
            width: 100% !important;
        }
    }
</style>

<div class="bca-page program-page program-<?php echo htmlspecialchars($lc_code); ?>">

    <!-- ================= START: HERO SECTION ================= -->
    <section class="cbca-hero">
        <video autoplay muted loop playsinline>
            <source src="<?php echo asset('assets/images/video.mp4'); ?>" type="video/mp4">
        </video>
        <div class="cbca-overlay"></div>
        <div class="cbca-container">
            <div class="cbca-left">
                <div class="cbca-breadcrumb">
                    <?php echo htmlspecialchars(pageContent($lc_code, 'hero', 'subtitle', $default_hero_sub)); ?>
                </div>
                <h1 class="cbca-title">
                    <?php echo htmlspecialchars(pageContent($lc_code, 'hero', 'title', $default_hero_title)); ?>
                </h1>
                <p class="cbca-subtitle">
                    <?php echo htmlspecialchars(pageContent($lc_code, 'hero', 'content', $default_hero_desc)); ?>
                </p>
                <div class="cbca-features">
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-check"></i></div>
                        100% Practical Learning
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-clock"></i></div>
                        <?php echo htmlspecialchars($program['duration']); ?>
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-graduation-cap"></i></div>
                        AICTE Approved
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-indian-rupee-sign"></i></div>
                        Affordable Fees
                    </div>
                </div>
                <a href="#about" class="cbca-btn">
                    Enquire Now <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="cbca-right">
                <img src="<?php echo pageImage($lc_code, 'hero', $default_hero_img); ?>" alt="Student Learning">
            </div>
        </div>
    </section>
    <!-- ================= END: HERO SECTION ================= -->

    <!-- ================= START: INFO BAR SECTION ================= -->
    <section class="info-bar">
        <div class="bca-container">
            <div class="info-grid">
                <div class="info-item">
                    <h4>Duration</h4>
                    <p><?php echo htmlspecialchars($program['duration']); ?></p>
                </div>
                <div class="info-item" style="border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                    <h4>Campus</h4>
                    <p><?php echo htmlspecialchars($global_settings['college_name'] ?? 'Letscraft Future College'); ?>, Begusarai</p>
                </div>
                <div class="info-item">
                    <h4>Affiliation</h4>
                    <p><?php echo htmlspecialchars($global_settings['college_short_name'] ?? 'LFU'); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= END: INFO BAR SECTION ================= -->

    <!-- ================= START: ABOUT SECTION ================= -->
    <section id="about" class="bca-about">
        <div class="bca-container">
            <div class="about-card">
                <div>
                    <div class="badges">
                        <span class="badge-purple">Ranked #1</span>
                        <span class="badge-teal">Outstanding Placements</span>
                    </div>
                    <h2><?php echo htmlspecialchars(pageContent($lc_code, 'intro', 'title', $default_intro_title)); ?></h2>
                    <h3><?php echo htmlspecialchars(pageContent($lc_code, 'intro', 'subtitle', $default_intro_sub)); ?></h3>
                    
                    <p style="color: #4b5563; line-height: 1.8; margin-bottom: 20px; text-align: justify;">
                        <?php echo nl2br(htmlspecialchars(pageContent($lc_code, 'intro', 'content', $default_intro_content))); ?>
                    </p>
                    <p style="color: #4b5563; line-height: 1.8; font-weight: 500; text-align: justify;">
                        Join the best <?php echo $code; ?> program and unlock your potential in the dynamic world of <?php echo strpos($code, 'BCA') !== false || strpos($code, 'MCA') !== false ? 'Information Technology' : 'Business Administration'; ?>. Shape your future with cutting-edge skills and industry expertise.
                    </p>
                </div>
                <div class="gradient-card">
                    <i class="fas fa-user-graduate"></i>
                    <h4>Excellence in<br>Education</h4>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= END: ABOUT SECTION ================= -->

    <!-- ================= START: YEAR CARDS ================= -->
    <section class="bca-courses-section">
        <!-- Section Header -->
        <div class="bca-courses-header">
            <span class="bca-courses-badge"><i class="fa-solid fa-graduation-cap"></i> <?php echo $code; ?></span>
            <h2 class="bca-courses-title"><?php echo htmlspecialchars(courseFullName($code, $program['name'])); ?></h2>
            <p class="bca-courses-subtitle"><i class="fa-solid fa-building-columns" style="margin-right:6px; color:#f59e0b;"></i><?php echo htmlspecialchars(pageContent($lc_code, 'cards_header', 'subtitle', 'Affiliated to ' . ($global_settings['university_name'] ?? 'Letscraft Future University') . ' - Approved by AICTE')); ?></p>
        </div>

        <!-- Cards Grid -->
        <div class="bca-courses-grid <?php echo $is_pg ? 'grid-2-col' : ''; ?>">
            <?php foreach ($cards as $year => $card): ?>
                <?php
                // Fetch dynamic fee for this specific year
                $fee_val = $card['price'];
                if (!empty($program['fees'])) {
                    foreach ($program['fees'] as $f) {
                        if (strpos(strtolower($f['year_title']), $year . 'st') !== false || 
                            strpos(strtolower($f['year_title']), $year . 'nd') !== false || 
                            strpos(strtolower($f['year_title']), $year . 'rd') !== false) {
                            // Extract numbers and keep formatting
                            $fee_val = str_replace('?', '&#8377;', $f['amount']);
                            break;
                        }
                    }
                }
                ?>
                <div class="bca-course-card <?php echo $year == 2 ? 'featured-card' : ''; ?>" data-year="<?php echo $year; ?>">
                    <div class="<?php echo $card['badge_class']; ?>"><i class="fa-solid <?php echo $card['badge_icon']; ?>"></i> <?php echo $card['badge']; ?></div>
                    <div class="bca-card-img-wrap">
                        <img src="<?php echo asset($card['image']); ?>" alt="<?php echo $code . ' ' . $card['title']; ?>" class="bca-card-img">
                        <div class="bca-card-overlay"></div>
                        <div class="bca-year-badge <?php echo $year == 2 ? 'popular-badge' : ($year == 3 ? 'year3-badge' : ''); ?>"><i class="fa-solid <?php echo $year == 2 ? 'fa-fire' : ($year == 3 ? 'fa-rocket' : 'fa-star'); ?>"></i> Year <?php echo $year; ?></div>
                        <div class="bca-card-price-float"><?php echo $fee_val; ?></div>
                    </div>
                    <div class="bca-card-body">
                        <div class="bca-card-tag-row">
                            <?php foreach ($card['tags'] as $tag): ?>
                                <span class="bca-tag tag-<?php echo $tag['theme']; ?>"><i class="fa-solid <?php echo $tag['icon']; ?>"></i> <?php echo $tag['text']; ?></span>
                            <?php endforeach; ?>
                        </div>

                        <h3 class="bca-card-title"><?php echo $card['title']; ?></h3>
                        <p class="bca-card-desc"><?php echo $card['desc']; ?></p>
                        <div class="bca-progress-wrap">
                            <div class="bca-progress-label"><span>Course Progress</span><span><?php echo $card['progress_text']; ?></span></div>
                            <div class="bca-progress-bar"><div class="bca-progress-fill <?php echo $year == 2 ? 'featured-fill' : ($year == 3 ? 'year3-fill' : ''); ?>" style="width:<?php echo $card['progress_pct']; ?>%;"></div></div>
                        </div>
                        <div class="bca-card-footer">
                            <div class="bca-fee-info">
                                <span class="bca-fee-amount"><?php echo $fee_val; ?></span>
                                <span class="bca-bssc-tag">🚀 Smart Payment Plans</span>
                            </div>
                            <a href="#bca-curriculum" class="bca-card-btn <?php echo $year == 2 ? 'featured-btn' : ''; ?>">Explore <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Bottom CTA Strip -->
        <div class="bca-courses-cta-strip <?php echo $is_pg ? 'cta-2-col' : ''; ?>">
            <div class="bca-cta-left">
                <i class="fa-solid fa-clock"></i>
                <span><?php echo htmlspecialchars($program['duration']); ?> Program &bull; <?php echo $is_pg ? '4 Semesters' : '6 Semesters'; ?> &bull; AICTE Approved</span>
            </div>
            <?php if (($global_settings['status_' . $lc_code] ?? 'active') == 'upcoming'): ?>
                <a href="javascript:void(0)" class="bca-strip-btn" style="background: rgba(255,255,255,0.2) !important; color: #fff !important; cursor: not-allowed; pointer-events: none;"><i class="fa-solid fa-clock"></i> Coming Soon</a>
            <?php else: ?>
                <a href="<?php echo url($global_settings['global_apply_link'] ?? 'courses'); ?>" class="bca-strip-btn"><i class="fa-solid fa-paper-plane"></i> <?php echo htmlspecialchars($global_settings['global_apply_text'] ?? 'Apply Now'); ?></a>
            <?php endif; ?>
        </div>
    </section>
    <!-- ================= END: YEAR CARDS ================= -->

    <!-- ================= START: COURSE CURRICULUM SECTION ================= -->
    <div class="bca-curriculum-section" id="bca-curriculum">
        <div class="curriculum-header-wrapper">
            <span class="curriculum-badge"><i class="fa-solid fa-book-open-reader"></i> Syllabus Outline</span>
            <h2 class="bca-subject-title"><?php echo htmlspecialchars(pageContent($lc_code, 'curriculum', 'title', $code . ' Course Curriculum')); ?></h2>
            <p class="curriculum-subtitle"><?php echo htmlspecialchars(pageContent($lc_code, 'curriculum', 'subtitle', 'Comprehensive ' . $program['duration'] . ' academic syllabus spanning ' . ($is_pg ? '4' : '6') . ' semesters')); ?></p>
        </div>
        <div class="bca-accordion-wrapper">
            <?php if (!empty($program['curriculums'])): ?>
                <?php foreach ($program['curriculums'] as $curriculum): ?>
                    <div class="bca-accordion">
                        <div class="bca-accordion-header">
                            <div class="sem-header-left">
                                <div class="sem-icon"><i class="fa-solid fa-<?php echo htmlspecialchars($curriculum['order']); ?>"></i></div>
                                <div><?php echo htmlspecialchars($curriculum['semester_name']); ?></div>
                            </div>
                            <div class="bca-icon"></div>
                        </div>
                        <div class="bca-accordion-content">
                            <div class="bca-accordion-content-inner">
                                <ul>
                                    <?php
                                    $subjects = explode("\n", trim($curriculum['subjects'] ?? ''));
                                    foreach ($subjects as $subject) {
                                        if (trim($subject)) {
                                            echo '<li>' . htmlspecialchars(trim($subject)) . '</li>';
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <!-- ================= END: COURSE CURRICULUM SECTION ================= -->

    <!-- ================= START: FEE SECTION ================= -->
    <section class="bca-fee">
        <div class="bca-container">
            <div class="fee-header-text">
                <h2><?php echo htmlspecialchars(pageContent($lc_code, 'fees', 'title', 'Fee Structure')); ?></h2>
                <p><?php echo htmlspecialchars(pageContent($lc_code, 'fees', 'subtitle', 'Affordable education with flexible payment options to make quality learning accessible')); ?></p>
            </div>

            <div class="fee-master-card">
                <!-- Gradient Header -->
                <div class="fee-card-header">
                    <h3><?php echo htmlspecialchars(courseFullName($code, $program['name'])); ?></h3>
                    <p><?php echo htmlspecialchars($global_settings['university_name'] ?? 'Letscraft Future University'); ?> (<?php echo htmlspecialchars($global_settings['college_short_name'] ?? 'LFU'); ?>)</p>
                    <span class="fee-duration-badge"><?php echo htmlspecialchars($program['duration']); ?> Duration</span>
                </div>

                <!-- 2-Column Content -->
                <div class="fee-card-body">
                    <div class="fee-grid-new">
                        <!-- Left Column -->
                        <div class="fee-left">
                            <h4 class="fee-col-title">Course Fee Details</h4>
                            
                            <?php if (!empty($program['fees'])): ?>
                                <?php $feeGroups = visibleFeeGroups($program['fees'], $program['fee_display_mode'] ?? 'both', $program['fee_default_tab'] ?? 'yearly'); ?>
                                <?php if (count($feeGroups) > 1): ?>
                                    <div class="fee-mode-tabs" role="tablist" aria-label="Fee type">
                                        <?php $feeGroupIndex = 0; ?>
                                        <?php foreach ($feeGroups as $feeType => $fees): ?>
                                            <button type="button" class="fee-mode-btn <?php echo $feeGroupIndex === 0 ? 'active' : ''; ?>" data-fee-mode="<?php echo htmlspecialchars($code . '-' . $feeType); ?>">
                                                <?php echo htmlspecialchars(feeTypeLabel($feeType)); ?>
                                            </button>
                                            <?php $feeGroupIndex++; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php $feePanelIndex = 0; ?>
                                <?php foreach ($feeGroups as $feeType => $fees): ?>
                                    <div class="fee-mode-panel <?php echo $feePanelIndex === 0 ? 'active' : ''; ?>" data-fee-mode-panel="<?php echo htmlspecialchars($code . '-' . $feeType); ?>">
                                        <?php foreach ($fees as $fee): ?>
                                            <div class="fee-row fee-row-<?php echo htmlspecialchars($fee['color_theme']); ?>">
                                                <div class="fee-row-left">
                                                    <div class="fee-row-icon icon-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="background: #1e3a8a;"' : ''; ?>><i class="<?php echo htmlspecialchars($fee['icon'] ?? 'fas fa-rupee-sign'); ?>"></i></div>
                                                    <div>
                                                        <div class="fee-row-title title-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="font-weight: 800; font-size: 1.1rem; color: #1e3a8a;"' : ''; ?>><?php echo htmlspecialchars($fee['year_title']); ?></div>
                                                        <div class="fee-row-sub sub-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="color: #3b82f6; font-weight: 600;"' : ''; ?>><?php echo htmlspecialchars($fee['academic_year'] ?? ''); ?></div>
                                                    </div>
                                                </div>
                                                <div class="fee-row-amount amount-<?php echo $fee['color_theme'] == 'total' ? 'blue' : 'black'; ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="font-size: 1.4rem; color: #1e3a8a;"' : ''; ?>><?php echo str_replace('?', '&#8377;', $fee['amount']); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php $feePanelIndex++; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Right Column -->
                        <div class="fee-right">
                            <?php if (!empty($program['otherFees'])): ?>
                                <h4 class="fee-col-title">Other Fees</h4>
                                <div class="fee-pay-card" style="background: #fffbeb; border-color: #fef3c7; margin-bottom: 20px;">
                                    <?php foreach ($program['otherFees'] as $otherFee): ?>
                                        <?php
                                            $otherBorderColor = match($otherFee['color_theme'] ?? 'amber') {
                                                'green', 'emerald' => '#16a34a',
                                                'purple' => '#9333ea',
                                                'indigo' => '#4f46e5',
                                                'rose' => '#e11d48',
                                                'blue' => '#2563eb',
                                                default => '#d97706'
                                            };
                                        ?>
                                        <div class="fee-option-item" style="background: #fff; border-radius: 8px; padding: 12px 15px; font-size: 0.85rem; margin-bottom: 10px; border-left: 3px solid <?php echo $otherBorderColor; ?>; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                            <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start;">
                                                <div style="font-weight: 700; color: #111827; margin-bottom: 4px;"><?php echo htmlspecialchars($otherFee['title']); ?></div>
                                                <?php if (!empty($otherFee['amount'])): ?>
                                                    <div style="font-weight: 800; color: #111827; white-space: nowrap;"><?php echo htmlspecialchars($otherFee['amount']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:5px;">
                                                <span style="font-size:0.72rem; font-weight:700; color:#92400e; background:#fef3c7; border-radius:999px; padding:3px 8px;"><?php echo htmlspecialchars(otherFeeFrequencyLabel($otherFee['fee_frequency'] ?? 'one_time')); ?></span>
                                                <?php if (($otherFee['is_refundable'] ?? '0') == '1'): ?>
                                                    <span style="font-size:0.72rem; font-weight:700; color:#047857; background:#d1fae5; border-radius:999px; padding:3px 8px;">Refundable</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($otherFee['description'])): ?>
                                                <div style="color: #6b7280; font-size: 0.8rem; line-height:1.45; margin-top:6px;"><?php echo htmlspecialchars($otherFee['description']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <h4 class="fee-col-title">Payment Options</h4>
                            <div class="fee-pay-card">
                                <div class="fee-downpayment-text" style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; color: #16a34a; font-weight: 600;">
                                    <i class="far fa-check-circle"></i> Down Payment Mode Available
                                </div>
                                <p style="font-size: 0.85rem; color: #4b5563; line-height: 1.6; margin-bottom: 15px;">We understand financial constraints and offer flexible payment options to make education accessible.</p>
                                
                                <?php if (!empty($program['paymentOptions'])): ?>
                                    <?php foreach ($program['paymentOptions'] as $option): ?>
                                        <?php
                                            $borderColor = '#2563eb';
                                            if (($option['color_theme'] ?? '') === 'green') $borderColor = '#16a34a';
                                            if (($option['color_theme'] ?? '') === 'purple') $borderColor = '#9333ea';
                                        ?>
                                        <div class="fee-option-item" style="background: #fff; border-radius: 8px; padding: 12px 15px; font-size: 0.85rem; margin-bottom: 10px; border-left: 3px solid <?php echo $borderColor; ?>; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                            <div style="font-weight: 600; color: #111827; margin-bottom: 3px;"><?php echo htmlspecialchars($option['title']); ?></div>
                                            <div style="color: #6b7280; font-size: 0.8rem;"><?php echo htmlspecialchars($option['description'] ?? ''); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FULL WIDTH CTA BOX -->
                <div style="background: #1e3a8a; border-radius: 12px; margin-top: 30px; text-align: center; padding: 40px 20px;">
                    <h3 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #fff;"><?php echo htmlspecialchars(pageContent($lc_code, 'admission_cta', 'title', 'Admissions Open for ' . $code . ' 2026-' . ($is_pg ? '28' : '29'))); ?></h3>
                    <p style="font-size: 1.05rem; color: #93c5fd; line-height: 1.5; margin-bottom: 12px;"><?php echo htmlspecialchars(pageContent($lc_code, 'admission_cta', 'content', 'Launch your career with an industry-ready curriculum.')); ?></p>
                    <?php if (($global_settings['status_' . $lc_code] ?? 'active') == 'upcoming'): ?>
                        <a href="javascript:void(0)" class="bca-btn" style="display: inline-block; padding: 12px 35px; font-size: 1rem; background: rgba(255,255,255,0.2) !important; color: #fff !important; border-radius: 50px; font-weight: 700; text-decoration: none; cursor: not-allowed; pointer-events: none;">Coming Soon</a>
                    <?php else: ?>
                        <a href="<?php echo url($global_settings['global_apply_link'] ?? 'courses'); ?>" target="_blank" class="bca-btn" style="display: inline-block; padding: 12px 35px; font-size: 1rem; background: #fff !important; color: #1e3a8a !important; border-radius: 50px; font-weight: 700; text-decoration: none;"><?php echo htmlspecialchars($global_settings['global_apply_text'] ?? 'Apply Now'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= START: FAQ SECTION ================= -->
    <section class="bca-faq">
        <div class="bca-container">
            <div class="faq-header">
                <h2><?php echo htmlspecialchars(pageContent($lc_code, 'faq', 'title', 'Frequently Asked Questions')); ?></h2>
                <p><?php echo htmlspecialchars(pageContent($lc_code, 'faq', 'subtitle', 'Find answers to common questions about the ' . $code . ' course, admission process, and career opportunities.')); ?></p>
            </div>
            
            <div class="faq-container">
                <!-- Tab Menu -->
                <div class="faq-tabs-wrapper">
                    <div class="faq-tabs">
                        <button class="faq-tab-btn active" data-tab="about">
                            <i class="far fa-building"></i> About College
                        </button>
                        <button class="faq-tab-btn" data-tab="course">
                            <i class="fas fa-graduation-cap"></i> Course Details
                        </button>
                        <button class="faq-tab-btn" data-tab="admission">
                            <i class="fas fa-user-friends"></i> Admission
                        </button>
                        <button class="faq-tab-btn" data-tab="career">
                            <i class="fas fa-medal"></i> Career & Future
                        </button>
                        <button class="faq-tab-btn" data-tab="placement">
                            <i class="far fa-check-circle"></i> Placement
                        </button>
                    </div>
                </div>

                <!-- FAQ Items Grid -->
                <div class="faq-grid">
                    <?php if (!empty($faqs)): ?>
                        <?php foreach ($faqs as $faq): ?>
                            <div class="faq-item" data-category="<?php echo htmlspecialchars($faq['category']); ?>">
                                <div class="faq-question">
                                    <div class="q-badge"></div>
                                    <div class="faq-question-text"><?php echo htmlspecialchars($faq['question']); ?></div>
                                    <i class="fas fa-chevron-down faq-icon"></i>
                                </div>
                                <div class="faq-answer"><?php echo htmlspecialchars($faq['answer']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback FAQ -->
                        <div class="faq-item" data-category="about">
                            <div class="faq-question">
                                <div class="q-badge"></div>
                                <div class="faq-question-text">Which is the best <?php echo $code; ?> college in Begusarai?</div>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq-answer"><?php echo htmlspecialchars($global_settings['college_name'] ?? 'Letscraft Future College'); ?> is widely recognized as the best <?php echo $code; ?> college in Begusarai, offering a modern curriculum, state-of-the-art labs, and exceptional placement support.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= END: FAQ SECTION ================= -->

    <!-- ================= START: TESTIMONIAL SECTION ================= -->
    <section class="testimonial-section" style="background: #f5f7fb !important; padding: 80px 0 0 0; text-align: center; overflow: hidden;">
        <h2><?php echo htmlspecialchars(pageContent($lc_code, 'testimonials', 'title', 'What Our ' . $code . ' Students Say')); ?></h2>
        <p class="subtitle"><?php echo htmlspecialchars(pageContent($lc_code, 'testimonials', 'subtitle', 'First impressions from our current batches')); ?></p>
        <div class="testimonial-marquee-wrapper">
            <div class="testimonial-marquee-track">
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="testimonial-card">
                            <p class="quote">"<?php echo htmlspecialchars($testimonial['quote']); ?>"</p>
                            <div class="student">
                                <?php if (!empty($testimonial['image'])): ?>
                                    <img src="<?php echo asset($testimonial['image']); ?>" alt="Student">
                                <?php else: ?>
                                    <div style="width:50px;height:50px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-weight:bold;color:#64748b;margin-right:15px;">
                                        <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h4><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                                    <span><?php echo htmlspecialchars($testimonial['course'] ?? ''); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Duplicated for seamless loop -->
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="testimonial-card">
                            <p class="quote">"<?php echo htmlspecialchars($testimonial['quote']); ?>"</p>
                            <div class="student">
                                <?php if (!empty($testimonial['image'])): ?>
                                    <img src="<?php echo asset($testimonial['image']); ?>" alt="Student">
                                <?php else: ?>
                                    <div style="width:50px;height:50px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-weight:bold;color:#64748b;margin-right:15px;">
                                        <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h4><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                                    <span><?php echo htmlspecialchars($testimonial['course'] ?? ''); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="testimonial-card">
                        <p class="quote">"Students love our courses!"</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<!-- BOTTOM CTA SECTION -->
<section class="bottom-cta-section">
    <div class="bca-container">
        <h2><?php echo htmlspecialchars(pageContent($lc_code, 'questions', 'title', 'Still Have Questions?')); ?></h2>
        <p><?php echo nl2br(htmlspecialchars(pageContent($lc_code, 'questions', 'content', 'Our admission counselors are here to help you with any additional questions about the ' . $code . ' program'))); ?></p>
        <div class="cta-buttons">
            <a href="tel:<?php echo htmlspecialchars($global_settings['phone'] ?? '9709059007'); ?>" class="btn-cta-white">
                <i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($global_settings['phone'] ?? '9709059007'); ?>
            </a>
            <a href="tel:<?php echo htmlspecialchars($global_settings['phone_2'] ?? '9709059007'); ?>" class="btn-cta-blue">
                <i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($global_settings['phone_2'] ?? '9709059007'); ?>
            </a>
        </div>
    </div>
</section>

<?php
ob_start();
?>
<script>
    // FAQ Accordion Logic
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const faqItem = button.parentElement;
            
            // Close other open items
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });

            // Toggle current item
            faqItem.classList.toggle('active');
        });
    });

    // Tab Filtering Logic
    const tabButtons = document.querySelectorAll('.faq-tab-btn');
    const faqItems = document.querySelectorAll('.faq-item');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state on buttons
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const targetCategory = btn.getAttribute('data-tab');

            faqItems.forEach(item => {
                // Close all accordions before filtering for a clean UX
                item.classList.remove('active');
                
                if (item.getAttribute('data-category') === targetCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Initialize first tab
    const activeTab = document.querySelector('.faq-tab-btn.active');
    if (activeTab) activeTab.click();

    // Course Fee Details mode tabs
    document.querySelectorAll('.fee-mode-btn').forEach(button => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-fee-mode');
            const wrapper = button.closest('.fee-left');

            wrapper.querySelectorAll('.fee-mode-btn').forEach(item => item.classList.remove('active'));
            wrapper.querySelectorAll('.fee-mode-panel').forEach(panel => {
                panel.classList.toggle('active', panel.getAttribute('data-fee-mode-panel') === target);
            });

            button.classList.add('active');
        });
    });

    // Curriculum Accordion Logic
    document.querySelectorAll('.bca-accordion-header').forEach(header => {
        header.addEventListener('click', () => {
            const accordionItem = header.parentElement;
            
            // Close other open items
            document.querySelectorAll('.bca-accordion').forEach(item => {
                if (item !== accordionItem) {
                    item.classList.remove('active');
                }
            });

            // Toggle current item
            accordionItem.classList.toggle('active');
        });
    });
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
