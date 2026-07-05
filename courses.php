<?php
// Courses Overview page
require_once __DIR__ . '/config/config.php';

$page_title = "Our Courses";

try {
    // Fetch professional programs and their relations
    $courses = $pdo->query("SELECT * FROM `professional_programs` ORDER BY `order` ASC")->fetchAll();
    foreach ($courses as $idx => $course) {
        $c_stmt = $pdo->prepare("SELECT * FROM `curricula` WHERE `professional_program_id` = ? ORDER BY `order` ASC");
        $c_stmt->execute([$course['id']]);
        $courses[$idx]['curriculums'] = $c_stmt->fetchAll();
        
        $f_stmt = $pdo->prepare("SELECT * FROM `program_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC");
        $f_stmt->execute([$course['id']]);
        $courses[$idx]['fees'] = $f_stmt->fetchAll();

        $o_stmt = $pdo->prepare("SELECT * FROM `program_other_fees` WHERE `professional_program_id` = ? ORDER BY `order` ASC, `id` ASC");
        $o_stmt->execute([$course['id']]);
        $courses[$idx]['otherFees'] = $o_stmt->fetchAll();
        
        $p_stmt = $pdo->prepare("SELECT * FROM `payment_options` WHERE `professional_program_id` = ? AND `is_active` = 1 ORDER BY `order` ASC");
        $p_stmt->execute([$course['id']]);
        $courses[$idx]['paymentOptions'] = $p_stmt->fetchAll();
    }
    
    $faqs = $pdo->query("SELECT * FROM `faqs` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
    $testimonials = $pdo->query("SELECT * FROM `testimonials` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Include FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Include Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="bca-page courses-overview-page">

    <!-- ================= START: HERO SECTION ================= -->
    <section class="cbca-hero">
        <video autoplay muted loop playsinline>
            <source src="<?php echo asset('assets/images/video.mp4'); ?>" type="video/mp4">
        </video>
        <div class="cbca-overlay"></div>
        <div class="cbca-container">
            <div class="cbca-left">
                <div class="cbca-breadcrumb">
                    <?php echo htmlspecialchars(pageContent('courses', 'hero', 'subtitle', 'OUR COURSES')); ?>
                </div>
                <h1 class="cbca-title">
                    <?php echo htmlspecialchars(pageContent('courses', 'hero', 'title', 'Explore Professional Programs')); ?>
                </h1>
                <p class="cbca-subtitle">
                    <?php echo htmlspecialchars(pageContent('courses', 'hero', 'content', 'Undergraduate & Postgraduate courses in IT & Management.')); ?>
                </p>
                <div class="cbca-features">
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-check"></i></div>
                        100% Practical Learning
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-graduation-cap"></i></div>
                        UG Program (BCA)
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fa-solid fa-building-columns"></i></div>
                        Affiliated to <?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?>
                    </div>
                    <div class="cbca-box">
                        <div class="cbca-icon"><i class="fas fa-users"></i></div>
                        Industry Placements
                    </div>
                </div>
                <a href="#course-overview" class="cbca-btn">
                    Enquire Now <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="cbca-right">
                <img src="<?php echo pageImage('courses', 'hero', 'assets/images/keshav-computer-image.webp'); ?>" alt="Student Learning">
            </div>
        </div>
    </section>
    <!-- ================= END: HERO SECTION ================= -->

    <!-- ================= START: INFO BAR SECTION ================= -->
    <section id="course-overview" class="info-bar">
        <div class="bca-container">
            <div class="info-grid">
                <div class="info-item">
                    <h4>Programs Offered</h4>
                    <p>UG (BCA)</p>
                </div>
                <div class="info-item" style="border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                    <h4>Campus</h4>
                    <p><?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?>, Begusarai</p>
                </div>
                <div class="info-item">
                    <h4>Affiliation</h4>
                    <p><?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?> Affiliated</p>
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
                    <h2><?php echo htmlspecialchars(pageContent('courses', 'intro', 'title', 'Top Professional Programs in Begusarai')); ?></h2>
                    <h3><?php echo htmlspecialchars(pageContent('courses', 'intro', 'subtitle', 'Admissions Open 2026 | ' . ($settings['college_name'] ?? 'Letscraft Future College'))); ?></h3>
                    
                    <p style="color: #4b5563; line-height: 1.8; margin-bottom: 20px; text-align: justify;">
                        <?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> is Begusarai's leading institute for IT and Management education. We offer professional undergraduate and postgraduate courses affiliated with <?php echo htmlspecialchars($settings['university_name'] ?? 'Letscraft Future University'); ?> (<?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?>), designed to build strong theoretical foundations and advanced practical expertise.
                    </p>
                    <p style="color: #4b5563; line-height: 1.8; font-weight: 500; text-align: justify;">
                        <?php echo nl2br(htmlspecialchars(pageContent('courses', 'intro', 'content', 'Admissions are currently open for all our premium programs including BCA, BBA, MCA, and MBA. Join us to shape your future with cutting-edge skills and industry expertise.'))); ?>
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

    <!-- ================= START: COURSES SHOWCASE SECTION ================= -->
    <section class="courses-section">
        <div class="bca-container">
            <div class="courses-header">
                <h2><?php echo htmlspecialchars(pageContent('courses', 'programs', 'title', 'Our Professional Programs')); ?></h2>
                <p><?php echo htmlspecialchars(pageContent('courses', 'programs', 'subtitle', 'Choose from our premium range of industry-aligned Undergraduate and Postgraduate courses affiliated with ' . ($settings['university_name'] ?? 'Letscraft Future University') . ' (' . ($settings['college_short_name'] ?? 'LFU') . ').')); ?></p>
            </div>
            <div class="courses-grid">
                <?php foreach ($courses as $course): ?>
                <div class="course-card">
                    <?php if (($settings['status_' . strtolower($course['code'])] ?? 'active') == 'upcoming'): ?>
                    <span class="course-badge badge-upcoming"><i class="fa-solid fa-clock"></i> Upcoming</span>
                    <?php else: ?>
                    <span class="course-badge <?php echo strtolower($course['badge'] ?? '') == 'postgraduate' ? 'badge-pg' : 'badge-ug'; ?>"><?php echo htmlspecialchars($course['badge']); ?></span>
                    <?php endif; ?>
                    <div class="course-icon-wrapper icon-<?php echo strtolower($course['code']); ?>">
                        <i class="fas <?php echo htmlspecialchars($course['icon'] ?? 'fa-laptop-code'); ?>"></i>
                    </div>
                    <h3 class="course-title-text"><?php echo htmlspecialchars($course['name']); ?></h3>
                    <div class="course-affiliation-text">
                        <i class="fa-solid fa-building-columns"></i> Affiliated to <?php echo htmlspecialchars($settings['university_short_name'] ?? 'LFU'); ?> | <?php echo htmlspecialchars($course['duration']); ?>
                    </div>
                    <p class="course-desc-text">
                        <?php echo htmlspecialchars($course['description']); ?>
                    </p>
                    <div class="course-highlights">
                        <?php if ($course['highlight1']): ?><div class="highlight-item item-<?php echo strtolower($course['code']); ?>"><i class="fas fa-check"></i> <?php echo htmlspecialchars($course['highlight1']); ?></div><?php endif; ?>
                        <?php if ($course['highlight2']): ?><div class="highlight-item item-<?php echo strtolower($course['code']); ?>"><i class="fas fa-check"></i> <?php echo htmlspecialchars($course['highlight2']); ?></div><?php endif; ?>
                        <?php if ($course['highlight3']): ?><div class="highlight-item item-<?php echo strtolower($course['code']); ?>"><i class="fas fa-check"></i> <?php echo htmlspecialchars($course['highlight3']); ?></div><?php endif; ?>
                        <?php if ($course['highlight4']): ?><div class="highlight-item item-<?php echo strtolower($course['code']); ?>"><i class="fas fa-check"></i> <?php echo htmlspecialchars($course['highlight4']); ?></div><?php endif; ?>
                    </div>
                    <div class="course-btn-group">
                        <?php if (($settings['status_' . strtolower($course['code'])] ?? 'active') == 'upcoming'): ?>
                        <a href="javascript:void(0)" class="course-btn btn-apply-card btn-disabled-card">Coming Soon</a>
                        <?php else: ?>
                        <a href="<?php echo url(strtolower($course['code'])); ?>" class="course-btn btn-apply-card">Apply Now</a>
                        <?php endif; ?>
                        <a href="<?php echo url(strtolower($course['code'])) . '#bca-curriculum'; ?>" class="course-btn btn-details-card">Syllabus & Fees <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- ================= END: COURSES SHOWCASE SECTION ================= -->

    <!-- ================= START: COURSE CURRICULUM SECTION ================= -->
    <div class="bca-curriculum-section" id="curriculum-section">
        <h2 class="bca-subject-title"><?php echo htmlspecialchars(pageContent('courses', 'curriculum', 'title', 'COURSE CURRICULUM')); ?></h2>
        
        <div class="courses-tab-wrapper">
            <div class="courses-tabs">
                <?php foreach ($courses as $index => $course): ?>
                <button class="courses-tab-btn <?php echo $index == 0 ? 'active' : ''; ?>" data-course-tab="<?php echo strtolower($course['code']); ?>">
                    <?php if ($course['icon'] && strpos($course['icon'], '<i') !== false): ?>
                        <?php echo $course['icon']; ?>
                    <?php elseif ($course['icon']): ?>
                        <i class="fa-solid <?php echo htmlspecialchars($course['icon']); ?>"></i>
                    <?php else: ?>
                        <i class="fa-solid fa-laptop-code"></i>
                    <?php endif; ?> 
                    <?php echo strtoupper($course['code']); ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($courses as $index => $course): ?>
        <div class="course-tab-panel <?php echo $index == 0 ? 'active' : ''; ?>" id="curriculum-panel-<?php echo strtolower($course['code']); ?>">
            <div class="bca-accordion-wrapper">
                <?php if (!empty($course['curriculums'])): ?>
                    <?php foreach ($course['curriculums'] as $curriculum): ?>
                    <div class="bca-accordion">
                        <div class="bca-accordion-header">
                            <div><?php echo htmlspecialchars($curriculum['semester_name']); ?></div>
                            <div class="bca-icon"></div>
                        </div>
                        <div class="bca-accordion-content">
                            <div class="bca-accordion-content-inner">
                                <ul>
                                    <?php foreach (explode("\n", trim($curriculum['subjects'])) as $subject): ?>
                                        <?php if (trim($subject)): ?>
                                            <li><?php echo htmlspecialchars(trim($subject)); ?></li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; grid-column: 1/-1;">Curriculum details will be updated soon.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div> <!-- End bca-curriculum-section -->

    <!-- ================= START: FEE SECTION ================= -->
    <section class="bca-fee" id="fee-section">
        <div class="bca-container">
            <div class="fee-header-text">
                <h2><?php echo htmlspecialchars(pageContent('courses', 'fees', 'title', 'Fee Structure')); ?></h2>
                <p><?php echo htmlspecialchars(pageContent('courses', 'fees', 'subtitle', 'Affordable education with flexible payment options to make quality learning accessible')); ?></p>
            </div>

            <div class="courses-tab-wrapper">
                <div class="courses-tabs">
                    <?php foreach ($courses as $index => $course): ?>
                    <button class="courses-tab-btn <?php echo $index == 0 ? 'active' : ''; ?>" data-fee-tab="<?php echo strtolower($course['code']); ?>">
                        <i class="fas <?php echo htmlspecialchars($course['icon'] ?? 'fa-graduation-cap'); ?>"></i> <?php echo strtoupper($course['code']); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Fees Panels loop -->
            <?php foreach ($courses as $index => $course): ?>
            <div class="fee-tab-panel <?php echo $index == 0 ? 'active' : ''; ?>" id="fee-panel-<?php echo strtolower($course['code']); ?>">
                <div class="fee-master-card">
                    <div class="fee-card-header fee-header-<?php echo strtolower($course['code']); ?>">
                        <h3><?php echo htmlspecialchars(courseFullName($course['code'], $course['name'])); ?></h3>
                        <p><?php echo htmlspecialchars($settings['university_name'] ?? 'Letscraft Future University'); ?> (<?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?>)</p>
                        <span class="fee-duration-badge"><?php echo htmlspecialchars($course['duration']); ?> Duration</span>
                    </div>
                    <div class="fee-card-body">
                        <div class="fee-grid-new">
                            <div class="fee-left">
                                <h4 class="fee-col-title">Course Fee Details</h4>
                                <?php if (!empty($course['fees'])): ?>
                                    <?php $feeGroups = visibleFeeGroups($course['fees'], $course['fee_display_mode'] ?? 'both', $course['fee_default_tab'] ?? 'yearly'); ?>
                                    <?php if (count($feeGroups) > 1): ?>
                                        <div class="fee-mode-tabs" role="tablist" aria-label="Fee type">
                                            <?php $feeGroupIndex = 0; ?>
                                            <?php foreach ($feeGroups as $feeType => $fees): ?>
                                                <button type="button" class="fee-mode-btn <?php echo $feeGroupIndex === 0 ? 'active' : ''; ?>" data-fee-mode="<?php echo htmlspecialchars(strtolower($course['code']) . '-' . $feeType); ?>">
                                                    <?php echo htmlspecialchars(feeTypeLabel($feeType)); ?>
                                                </button>
                                                <?php $feeGroupIndex++; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php $feePanelIndex = 0; ?>
                                    <?php foreach ($feeGroups as $feeType => $fees): ?>
                                        <div class="fee-mode-panel <?php echo $feePanelIndex === 0 ? 'active' : ''; ?>" data-fee-mode-panel="<?php echo htmlspecialchars(strtolower($course['code']) . '-' . $feeType); ?>">
                                            <?php foreach ($fees as $fee): ?>
                                                <div class="fee-row fee-row-<?php echo htmlspecialchars($fee['color_theme']); ?>">
                                                    <div class="fee-row-left">
                                                        <div class="fee-row-icon icon-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="background: #1e3a8a;"' : ''; ?>><i class="<?php echo htmlspecialchars($fee['icon'] ?? 'fa-solid fa-indian-rupee-sign'); ?>"></i></div>
                                                        <div>
                                                            <div class="fee-row-title title-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="font-weight: 800; font-size: 1.1rem; color: #1e3a8a;"' : ''; ?>><?php echo htmlspecialchars($fee['year_title']); ?></div>
                                                            <div class="fee-row-sub sub-<?php echo htmlspecialchars($fee['color_theme']); ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="color: #3b82f6; font-weight: 600;"' : ''; ?>><?php echo htmlspecialchars($fee['academic_year'] ?? ''); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="fee-row-amount amount-<?php echo $fee['color_theme'] == 'total' ? 'blue' : 'black'; ?>" <?php echo $fee['color_theme'] == 'total' ? 'style="font-size: 1.4rem; color: #1e3a8a;"' : ''; ?>><?php echo htmlspecialchars($fee['amount']); ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php $feePanelIndex++; ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p>No fee details updated.</p>
                                <?php endif; ?>
                            </div>
                            <div class="fee-right">
                                <?php if (!empty($course['otherFees'])): ?>
                                    <h4 class="fee-col-title">Other Fees</h4>
                                    <div class="fee-pay-card" style="background: #fffbeb; border-color: #fef3c7; margin-bottom: 20px;">
                                        <?php foreach ($course['otherFees'] as $otherFee): ?>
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
                                    
                                    <?php if (!empty($course['paymentOptions'])): ?>
                                        <?php foreach ($course['paymentOptions'] as $option): ?>
                                            <?php
                                                $borderColor = match($option['color_theme']) {
                                                    'green' => '#16a34a',
                                                    'purple' => '#9333ea',
                                                    default => '#2563eb' // blue
                                                };
                                            ?>
                                            <div class="fee-option-item" style="background: #fff; border-radius: 8px; padding: 12px 15px; font-size: 0.85rem; margin-bottom: 10px; border-left: 3px solid <?php echo $borderColor; ?>; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                                <div style="font-weight: 600; color: #111827; margin-bottom: 3px;"><?php echo htmlspecialchars($option['title']); ?></div>
                                                <div style="color: #6b7280; font-size: 0.8rem;"><?php echo htmlspecialchars($option['description']); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p style="font-size:0.8rem; color:#6b7280;">Standard payment modes apply.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="background: #1e3a8a; border-radius: 12px; margin-top: 30px; text-align: center; padding: 40px 20px;">
                            <h3 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #fff;"><?php echo htmlspecialchars(pageContent('courses', strtolower($course['code']) . '_cta', 'title', 'Admissions Open for ' . strtoupper($course['code']) . ' 2026-2029')); ?></h3>
                            <p style="font-size: 1.05rem; color: #93c5fd; line-height: 1.5; margin-bottom: 25px;"><?php echo htmlspecialchars(pageContent('courses', strtolower($course['code']) . '_cta', 'content', 'Launch your career with an industry-ready curriculum.')); ?></p>
                            <?php if (($settings['status_' . strtolower($course['code'])] ?? 'active') == 'upcoming'): ?>
                            <a href="javascript:void(0)" class="bca-btn" style="display: inline-block; padding: 12px 35px; font-size: 1rem; background: rgba(255,255,255,0.2) !important; color: #fff !important; border-radius: 50px; font-weight: 700; text-decoration: none; cursor: not-allowed; pointer-events: none;">Coming Soon</a>
                            <?php else: ?>
                            <a href="<?php echo url($settings['global_apply_link'] ?? 'courses'); ?>" target="_blank" class="bca-btn" style="display: inline-block; padding: 12px 35px; font-size: 1rem; background: #fff !important; color: #1e3a8a !important; border-radius: 50px; font-weight: 700; text-decoration: none;"><?php echo htmlspecialchars($settings['global_apply_text'] ?? 'Apply Now'); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ==============================================
         FAQS
    ================================================ -->
    <section class="bca-faq">
        <div class="bca-container">
            <div class="faq-header">
                <h2><?php echo htmlspecialchars(pageContent('courses', 'faq', 'title', 'Frequently Asked Questions')); ?></h2>
                <p><?php echo htmlspecialchars(pageContent('courses', 'faq', 'subtitle', 'Find answers to common questions about our professional courses, admission process, and career opportunities.')); ?></p>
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
                        <p style="text-align: center; grid-column: 1/-1;">FAQs will be updated shortly.</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= START: TESTIMONIAL SECTION ================= -->
    <section class="testimonial-section">
      <h2><?php echo htmlspecialchars(pageContent('courses', 'testimonials_header', 'title', 'Success Stories')); ?></h2>
      <p class="subtitle"><?php echo htmlspecialchars(pageContent('courses', 'testimonials_header', 'subtitle', 'Here is what our students have to say about their learning experience.')); ?></p>
      
      <div class="testimonial-marquee-wrapper">
        <div class="testimonial-marquee-track">
          <?php for ($i=0; $i<2; $i++): ?>
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                  <p class="quote">“<?php echo htmlspecialchars($testimonial['quote']); ?>”</p>
                  <div class="student">
                    <?php if ($testimonial['image']): ?>
                    <img src="<?php echo asset($testimonial['image']); ?>" alt="Student">
                    <?php else: ?>
                    <div style="width:50px;height:50px;background:#e2e8f0;border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-user text-slate-400"></i></div>
                    <?php endif; ?>
                    <div>
                      <h4><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                      <span><?php echo htmlspecialchars($testimonial['course']); ?></span>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
              <?php if ($i == 0): ?>
              <div class="testimonial-card">
                <p class="quote">“Testimonials from our graduates will appear here shortly.”</p>
                <div class="student">
                  <div style="width:50px;height:50px;background:#e2e8f0;border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-user text-slate-400"></i></div>
                  <div>
                    <h4>Admin</h4>
                    <span>College Website</span>
                  </div>
                </div>
              </div>
              <?php endif; ?>
            <?php endif; ?>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <!-- ================= START: BOTTOM CTA STRIP ================= -->
    <section class="bottom-cta-section">
        <h2><?php echo htmlspecialchars(pageContent('courses', 'footer_cta', 'title', 'Launch Your Professional Journey Today!')); ?></h2>
        <p><?php echo htmlspecialchars(pageContent('courses', 'footer_cta', 'content', 'Admissions are open for session 2026. Secure your seat in Begusarai\'s best professional college.')); ?></p>
        <div class="cta-buttons">
            <a href="<?php echo url($settings['global_apply_link'] ?? 'courses'); ?>" class="btn-cta-white"><?php echo htmlspecialchars($settings['global_apply_text'] ?? 'Apply Now'); ?></a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['header_whatsapp'] ?? '919709059007'); ?>?text=<?php echo urlencode($settings['global_whatsapp_message'] ?? 'Hello, I want to know more about admissions.'); ?>" target="_blank" class="btn-cta-blue"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
        </div>
    </section>
    
</div>

<?php
ob_start();
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Accordion setup
    const accordions = document.querySelectorAll(".bca-accordion");
    accordions.forEach(acc => {
        const header = acc.querySelector(".bca-accordion-header");
        header.addEventListener("click", () => {
            const isActive = acc.classList.contains("active");
            
            // Close other accordions in the same panel
            const panel = acc.closest(".course-tab-panel");
            if (panel) {
                panel.querySelectorAll(".bca-accordion").forEach(otherAcc => {
                    otherAcc.classList.remove("active");
                    otherAcc.querySelector(".bca-accordion-content").style.maxHeight = null;
                });
            }

            if (!isActive) {
                acc.classList.add("active");
                const content = acc.querySelector(".bca-accordion-content");
                content.style.maxHeight = content.scrollHeight + "px";
            }
        });
    });

    // Curriculum Tabs
    const courseBtns = document.querySelectorAll("[data-course-tab]");
    courseBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            courseBtns.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const tabId = btn.getAttribute("data-course-tab");
            document.querySelectorAll(".course-tab-panel").forEach(p => p.classList.remove("active"));
            
            const panel = document.getElementById("curriculum-panel-" + tabId);
            if (panel) {
                panel.classList.add("active");
            }
        });
    });

    // Fee Tabs
    const feeBtns = document.querySelectorAll("[data-fee-tab]");
    feeBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            feeBtns.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const tabId = btn.getAttribute("data-fee-tab");
            document.querySelectorAll(".fee-tab-panel").forEach(p => p.classList.remove("active"));
            
            const panel = document.getElementById("fee-panel-" + tabId);
            if (panel) {
                panel.classList.add("active");
            }
        });
    });

    // Course Fee Details mode tabs
    document.querySelectorAll(".fee-mode-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const target = btn.getAttribute("data-fee-mode");
            const wrapper = btn.closest(".fee-left");

            wrapper.querySelectorAll(".fee-mode-btn").forEach(b => b.classList.remove("active"));
            wrapper.querySelectorAll(".fee-mode-panel").forEach(panel => {
                panel.classList.toggle("active", panel.getAttribute("data-fee-mode-panel") === target);
            });

            btn.classList.add("active");
        });
    });

    // FAQ Tabs & Accordions
    const faqTabs = document.querySelectorAll(".faq-tab-btn");
    const faqItems = document.querySelectorAll(".faq-item");

    function filterFaqs(category) {
        faqItems.forEach(item => {
            if (item.getAttribute("data-category") === category) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
            item.classList.remove("active");
            item.querySelector(".faq-answer").style.maxHeight = null;
        });
    }

    faqTabs.forEach(tab => {
        tab.addEventListener("click", () => {
            faqTabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");
            filterFaqs(tab.getAttribute("data-tab"));
        });
    });

    // Initial FAQ filter
    filterFaqs("about");

    // FAQ Questions Accordion
    faqItems.forEach(item => {
        const question = item.querySelector(".faq-question");
        question.addEventListener("click", () => {
            const isActive = item.classList.contains("active");
            
            faqItems.forEach(otherItem => {
                otherItem.classList.remove("active");
                otherItem.querySelector(".faq-answer").style.maxHeight = null;
            });

            if (!isActive) {
                item.classList.add("active");
                const answer = item.querySelector(".faq-answer");
                answer.style.maxHeight = answer.scrollHeight + "px";
            }
        });
    });
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
