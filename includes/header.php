<?php
// Global header template
global $settings, $footer_links, $page_sections;
$global_settings = $settings; // For compatibility
$global_footer_links = $footer_links;

$topbarEmail = trim($settings['email'] ?? '');
if ($topbarEmail === '') {
    $topbarEmail = trim($settings['header_email'] ?? '');
}
if ($topbarEmail === '') {
    $topbarEmail = trim($settings['smtp_from_address'] ?? '');
}
if ($topbarEmail === '') {
    $topbarEmail = 'letscraftfuture@gmail.com';
}

$showBcaMenu = ($settings['menu_show_bca'] ?? 'yes') === 'yes';
$showBbaMenu = ($settings['menu_show_bba'] ?? 'yes') === 'yes';
$showMcaMenu = ($settings['menu_show_mca'] ?? 'yes') === 'yes';
$showMbaMenu = ($settings['menu_show_mba'] ?? 'yes') === 'yes';
$showUgPrograms = (($settings['menu_show_ug'] ?? 'yes') === 'yes') && ($showBcaMenu || $showBbaMenu);
$showPgPrograms = (($settings['menu_show_pg'] ?? 'yes') === 'yes') && ($showMcaMenu || $showMbaMenu);
$activeCourseTab = $showUgPrograms ? 'ug' : ($showPgPrograms ? 'pg' : '');
$seoMeta = seoPageMeta();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($seoMeta['title']); ?></title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($seoMeta['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> Begusarai, <?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?>, BCA college Begusarai, Best BCA College in Bihar, <?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?> Begusarai, Computer Science college Begusarai">
    <meta name="author" content="<?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($seoMeta['robots']); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($seoMeta['canonical']); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($seoMeta['site_name']); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($seoMeta['canonical']); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($seoMeta['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($seoMeta['description']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($seoMeta['image']); ?>">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($seoMeta['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($seoMeta['description']); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($seoMeta['image']); ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?php echo (isset($settings['college_square_logo']) && !empty($settings['college_square_logo'])) ? asset($settings['college_square_logo']) : asset('assets/images/favicon-pns.webp'); ?>">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>?v=<?php echo time(); ?>">
    <?php if (isset($page_styles)) echo $page_styles; ?>
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
    <div class="top-container">
        <div class="top-left">
            <?php if (($settings['topbar_phone_visible'] ?? '1') == '1'): ?>
            <span><a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? '+919709059007'); ?>"><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($settings['phone'] ?? '+91-970-905-9007'); ?></a></span>
            <?php endif; ?>
            <?php 
                $topbarSecondField = $settings['topbar_second_field'] ?? 'secondary_phone'; 
                // Fallback to legacy toggle if topbar_second_field is not explicitly set
                if (!isset($settings['topbar_second_field'])) {
                    $topbarSecondField = !empty($settings['phone_2']) ? 'secondary_phone' : ((($settings['topbar_email_visible'] ?? '1') == '1') ? 'email' : 'hidden');
                }
            ?>
            <?php if ($topbarSecondField === 'email' && $topbarEmail !== ''): ?>
                <span><a href="mailto:<?php echo htmlspecialchars($topbarEmail); ?>"><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($topbarEmail); ?></a></span>
            <?php elseif ($topbarSecondField === 'secondary_phone' && !empty($settings['phone_2'])): ?>
                <span><a href="tel:<?php echo htmlspecialchars($settings['phone_2']); ?>"><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($settings['phone_2']); ?></a></span>
            <?php endif; ?>
        </div>
        <div class="top-marquee-container">
            <span class="top-marquee-tag"><i class="fa-solid fa-bullhorn"></i></span>
            <?php
                $marqueeBehavior = $settings['header_marquee_behavior'] ?? 'alternate';
                $marqueeText = $settings['header_marquee_text'] ?? (($settings['college_short_name'] ?? 'LFU') . ' College Code : ' . ($settings['college_code'] ?? '000') . ' | AISHE CODE : ' . ($settings['aishe_code'] ?? 'C-12345'));
                $marqueeLink = trim($settings['header_marquee_link'] ?? '');
                if ($marqueeLink === '') {
                    $marqueeLink = 'notices';
                }
                $marqueeTarget = ($settings['header_marquee_target'] ?? 'same') === 'new' ? '_blank' : '_self';
                $marqueeRel = $marqueeTarget === '_blank' ? ' rel="noopener"' : '';
                $marqueeItems = explode("\n", str_replace("\r", "", $marqueeText));
            ?>
            <?php if ($marqueeBehavior === 'static'): ?>
                <div class="top-marquee-static">
                    <?php 
                    $filteredItems = array_filter($marqueeItems);
                    $totalItems = count($filteredItems);
                    $currentIndex = 0;
                    foreach ($filteredItems as $item): 
                        $currentIndex++;
                    ?>
                        <span class="marquee-item">
                            <i class="fa-solid fa-star text-gold"></i> 
                            <a href="<?php echo url($marqueeLink); ?>" target="<?php echo $marqueeTarget; ?>"<?php echo $marqueeRel; ?> class="marquee-apply-link">
                                <?php echo htmlspecialchars(trim($item)); ?>
                                <?php if ($currentIndex === $totalItems): ?>
                                    <i class="fa-solid fa-star text-gold"></i>
                                <?php endif; ?>
                            </a>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <marquee behavior="<?php echo htmlspecialchars($marqueeBehavior); ?>" direction="left" scrollamount="<?php echo $marqueeBehavior == 'scroll' ? '5' : '2'; ?>" onmouseover="this.stop();" onmouseout="this.start();" class="top-marquee">
                    <?php foreach (array_filter($marqueeItems) as $item): ?>
                        <span class="marquee-item">
                            <i class="fa-solid fa-star text-gold"></i> 
                            <a href="<?php echo url($marqueeLink); ?>" target="<?php echo $marqueeTarget; ?>"<?php echo $marqueeRel; ?> class="marquee-apply-link">
                                <?php echo htmlspecialchars(trim($item)); ?>
                                <?php if ($marqueeBehavior != 'scroll'): ?>
                                    <i class="fa-solid fa-star text-gold"></i>
                                <?php endif; ?>
                            </a>
                        </span>
                        <?php if ($marqueeBehavior == 'scroll') echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
                    <?php endforeach; ?>
                </marquee>
            <?php endif; ?>
        </div>
        <div class="top-right">
            <a href="<?php echo url($settings['topbar_btn1_link'] ?? 'grievance'); ?>" class="top-grievance-btn"><i class="fa-solid fa-bullhorn"></i> <?php echo htmlspecialchars($settings['topbar_btn1_text'] ?? 'GRIEVANCE'); ?></a>
            <a href="<?php echo url($settings['topbar_btn2_link'] ?? ($settings['header_apply_link'] ?? 'contact')); ?>" target="_blank" class="top-apply-btn"><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($settings['topbar_btn2_text'] ?? 'APPLY NOW'); ?></a>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<header class="web-header" id="webHeader">
    <div class="web-container">
        <a href="<?php echo url('/'); ?>" class="web-logo">
            <img src="<?php echo isset($settings['header_logo']) ? asset($settings['header_logo']) : asset('assets/college-logo.png'); ?>" alt="<?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> Logo">
        </a>
        <nav class="web-nav" id="webNav">
            <a href="<?php echo url('/'); ?>" class="nav-home-link <?php echo isActive('/'); ?>"><i class="fa-solid fa-house home-icon"></i><span class="home-text">Home</span></a>
            <a href="<?php echo url('about'); ?>" class="<?php echo isActive('about'); ?>">About</a>
            <div class="dropdown <?php echo isActive('board'); ?>">
                <a href="<?php echo url('board'); ?>" class="<?php echo isActive('board'); ?>">Board <i class="fa-solid fa-chevron-down nav-caret"></i></a>
                <div class="dropdown-menu">
                    <a href="<?php echo url('board#discrimination'); ?>" class="dropdown-item-premium">
                        <div class="dropdown-item-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="dropdown-item-content">
                            <span class="dropdown-item-title">Anti Discrimination</span>
                            <span class="dropdown-item-desc">Equality and fair treatment cell</span>
                        </div>
                    </a>
                    <a href="<?php echo url('board#ragging'); ?>" class="dropdown-item-premium">
                        <div class="dropdown-item-icon"><i class="fa-solid fa-gavel"></i></div>
                        <div class="dropdown-item-content">
                            <span class="dropdown-item-title">Anti-Ragging Committee</span>
                            <span class="dropdown-item-desc">Ensuring a safe, friendly campus</span>
                        </div>
                    </a>
                    <a href="<?php echo url('board#gender'); ?>" class="dropdown-item-premium">
                        <div class="dropdown-item-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <div class="dropdown-item-content">
                            <span class="dropdown-item-title">Gender Sensitization</span>
                            <span class="dropdown-item-desc">Fostering gender equality & respect</span>
                        </div>
                    </a>
                </div>
            </div>
            <a href="<?php echo url('academic'); ?>" class="<?php echo isActive('academic'); ?>">Academic</a>
            <div class="dropdown <?php echo isActive(['courses', 'bca', 'bba', 'mca', 'mba']); ?>">
                <a href="<?php echo url('courses'); ?>" class="<?php echo isActive(['courses', 'bca', 'bba', 'mca', 'mba']); ?>">Courses <i class="fa-solid fa-chevron-down nav-caret"></i></a>
                <div class="dropdown-menu" id="courses-dropdown-menu">
                    <div class="course-tabs-container">
                        <!-- Tab Headers -->
                        <div class="course-tabs-header">
                            <?php if ($showUgPrograms): ?>
                            <button type="button" class="course-tab-btn <?php echo $activeCourseTab === 'ug' ? 'active' : ''; ?>" onclick="switchCourseTab(event, 'ug-programs')">Undergraduate</button>
                            <?php endif; ?>
                            <?php if ($showPgPrograms): ?>
                            <button type="button" class="course-tab-btn <?php echo $activeCourseTab === 'pg' ? 'active' : ''; ?>" onclick="switchCourseTab(event, 'pg-programs')">Postgraduate</button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Tab Body: UG -->
                        <?php if ($showUgPrograms): ?>
                        <div id="ug-programs" class="course-tab-content <?php echo $activeCourseTab === 'ug' ? 'active' : ''; ?>" <?php echo $activeCourseTab === 'ug' ? '' : 'style="display: none;"'; ?>>
                            <?php if ($showBcaMenu): ?>
                            <a href="<?php echo url('bca'); ?>" class="dropdown-item-premium <?php echo isActive('bca'); ?>">
                                <div class="dropdown-item-icon"><i class="fa-solid fa-laptop-code"></i></div>
                                <div class="dropdown-item-content">
                                    <span class="dropdown-item-title">BCA (Bachelor of Computer Application)</span>
                                    <span class="dropdown-item-desc">Affiliated to <?php echo htmlspecialchars($settings['university_short_name'] ?? 'LFU'); ?>, <?php echo htmlspecialchars($settings['university_location'] ?? 'Patna'); ?> | Approved by AICTE</span>
                                </div>
                            </a>
                            <?php endif; ?>
                            
                            <?php if ($showBbaMenu): ?>
                            <a href="<?php echo url('bba'); ?>" class="dropdown-item-premium <?php echo isActive('bba'); ?>">
                                <div class="dropdown-item-icon"><i class="fa-solid fa-chart-line"></i></div>
                                <div class="dropdown-item-content">
                                    <span class="dropdown-item-title">BBA (Bachelor of Business Administration)</span>
                                    <span class="dropdown-item-desc">Affiliated to <?php echo htmlspecialchars($settings['university_short_name'] ?? 'LFU'); ?>, <?php echo htmlspecialchars($settings['university_location'] ?? 'Patna'); ?> | Approved by AICTE</span>
                                </div>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Tab Body: PG -->
                        <?php if ($showPgPrograms): ?>
                        <div id="pg-programs" class="course-tab-content <?php echo $activeCourseTab === 'pg' ? 'active' : ''; ?>" <?php echo $activeCourseTab === 'pg' ? 'style="display: block;"' : 'style="display: none;"'; ?>>
                            <?php if ($showMcaMenu): ?>
                            <a href="<?php echo url('mca'); ?>" class="dropdown-item-premium <?php echo isActive('mca'); ?>">
                                <div class="dropdown-item-icon"><i class="fa-solid fa-code"></i></div>
                                <div class="dropdown-item-content">
                                    <span class="dropdown-item-title">MCA (Master of Computer Applications)</span>
                                    <span class="dropdown-item-desc">Affiliated to <?php echo htmlspecialchars($settings['university_short_name'] ?? 'LFU'); ?>, <?php echo htmlspecialchars($settings['university_location'] ?? 'Patna'); ?> | Approved by AICTE</span>
                                </div>
                            </a>
                            <?php endif; ?>
                            
                            <?php if ($showMbaMenu): ?>
                            <a href="<?php echo url('mba'); ?>" class="dropdown-item-premium <?php echo isActive('mba'); ?>">
                                <div class="dropdown-item-icon"><i class="fa-solid fa-briefcase"></i></div>
                                <div class="dropdown-item-content">
                                    <span class="dropdown-item-title">MBA (Master of Business Administration)</span>
                                    <span class="dropdown-item-desc">Affiliated to <?php echo htmlspecialchars($settings['university_short_name'] ?? 'LFU'); ?>, <?php echo htmlspecialchars($settings['university_location'] ?? 'Patna'); ?> | Approved by AICTE</span>
                                </div>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <a href="<?php echo url('facilities'); ?>" class="<?php echo isActive('facilities'); ?>">Facilities</a>
            <a href="<?php echo url('iiqa'); ?>" class="<?php echo isActive('iiqa'); ?>">IIQA</a>
            <a href="<?php echo url('gallery'); ?>" class="<?php echo isActive('gallery'); ?>">Gallery</a>
            <?php if (($settings['menu_show_notices'] ?? 'yes') === 'yes'): ?>
            <a href="<?php echo url('notices'); ?>" class="<?php echo isActive('notices'); ?>">Notices</a>
            <?php endif; ?>
            <a href="<?php echo url('contact'); ?>" class="<?php echo isActive('contact'); ?>">Contact</a>
            <div class="mobile-buttons-container" style="display:none;">
                <a href="<?php echo url($settings['global_apply_link'] ?? 'courses'); ?>" target="_blank" class="mobile-btn mobile-apply-now-btn"><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($settings['global_apply_text'] ?? 'Apply Now'); ?></a>
                <a href="<?php echo htmlspecialchars($settings['header_erp_link'] ?? 'https://www.letscraftfuture.com/dashboard/login.php'); ?>" class="mobile-btn mobile-erp-login-btn"><i class="fa-solid fa-right-to-bracket"></i> ERP Login</a>
            </div>
            <div class="mobile-social-bar" style="display:none;">
                <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? '+919709059007'); ?>" class="social-icon-btn"><i class="fa-solid fa-phone"></i></a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['header_whatsapp'] ?? '919709059007'); ?>?text=<?php echo urlencode($settings['global_whatsapp_message'] ?? 'Hello, I want to know more about admission.'); ?>" target="_blank" class="social-icon-btn"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="mailto:<?php echo htmlspecialchars($topbarEmail); ?>" class="social-icon-btn"><i class="fa-solid fa-envelope"></i></a>
                <a href="<?php echo url('/'); ?>" target="_blank" class="social-icon-btn"><i class="fa-solid fa-globe"></i></a>
            </div>
        </nav>
        <a href="<?php echo htmlspecialchars($settings['header_erp_link'] ?? 'https://www.letscraftfuture.com/dashboard/login.php'); ?>" class="apply-btn">ERP Login <i class="fa-solid fa-arrow-right"></i></a>
        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>
