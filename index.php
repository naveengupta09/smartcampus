<?php
// Home page
require_once __DIR__ . '/config/config.php';

$page_title = "Home";

// Fetch data
try {
    $sliders = $pdo->query("SELECT * FROM `sliders` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
    $testimonials = $pdo->query("SELECT * FROM `testimonials` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
    $notices = $pdo->query("SELECT * FROM `notices` ORDER BY `date` DESC")->fetchAll();
    $newsEvents = $pdo->query("SELECT * FROM `news_events` ORDER BY `date` DESC")->fetchAll();
    $courses = $pdo->query("SELECT * FROM `courses` ORDER BY `order` ASC")->fetchAll();
    $facilities = $pdo->query("SELECT * FROM `facilities` WHERE `is_active` = 1 AND `type` = 'amenity' ORDER BY `order` ASC LIMIT 6")->fetchAll();
    $recruiters = $pdo->query("SELECT * FROM `recruiters` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

function homeFacilityIconClass($facility) {
    $title = strtolower($facility['title'] ?? '');
    $configuredIcon = trim($facility['icon'] ?? '');

    $iconMap = [
        'library' => 'fa-solid fa-book-open-reader',
        'lab' => 'fa-solid fa-computer',
        'computer' => 'fa-solid fa-desktop',
        'classroom' => 'fa-solid fa-chalkboard-user',
        'online' => 'fa-solid fa-file-lines',
        'project' => 'fa-solid fa-diagram-project',
        'case' => 'fa-solid fa-clipboard-list',
        'training' => 'fa-solid fa-code',
        'job' => 'fa-solid fa-user-tie',
        'placement' => 'fa-solid fa-handshake',
        'wi-fi' => 'fa-solid fa-wifi',
        'wifi' => 'fa-solid fa-wifi',
        'cctv' => 'fa-solid fa-video',
        'surveillance' => 'fa-solid fa-video',
        'help desk' => 'fa-solid fa-id-card',
        'cafeteria' => 'fa-solid fa-utensils',
        'water' => 'fa-solid fa-faucet-drip',
        'power' => 'fa-solid fa-plug-circle-bolt',
    ];

    foreach ($iconMap as $needle => $iconClass) {
        if (strpos($title, $needle) !== false) {
            return $iconClass;
        }
    }

    if (preg_match('/fa-(solid|regular|brands)\s+fa-[a-z0-9-]+/i', $configuredIcon, $match)) {
        return $match[0];
    }

    return 'fa-solid fa-check';
}

function homeResolvedUrl($link) {
    $link = trim((string)$link);
    if ($link === '') {
        return '';
    }
    return preg_match('/^https?:\/\//i', $link) ? $link : url($link);
}

function homeFileMeta($path) {
    $extension = strtolower(pathinfo((string)$path, PATHINFO_EXTENSION));
    if ($extension === 'pdf') {
        return ['icon' => 'fa-solid fa-file-pdf', 'label' => 'View PDF'];
    }
    if (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
        return ['icon' => 'fa-solid fa-file-image', 'label' => 'View Image'];
    }
    return ['icon' => 'fa-solid fa-file-lines', 'label' => 'View File'];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- =================  PREMIUM BCA HERO (SOLID BUTTON VERSION) ================= -->
<div class="bca-fullwidth">
    <section class="bca-hero-slider">
        <!-- INTERACTIVE CANVAS PARTICLES -->
        <canvas id="slider-particles"></canvas>
        
        <!-- Slides Container -->
        <div class="slides-container">
            <?php if (!empty($sliders)): ?>
                <?php foreach ($sliders as $index => $slider): ?>
                <div class="slide <?php echo $index == 0 ? 'active' : ''; ?> no-zoom" style="background-image: linear-gradient(135deg, rgba(8, 26, 56, 0.70) 0%, rgba(11, 44, 95, 0.40) 50%, rgba(15, 23, 42, 0.75) 100%), url('<?php echo asset($slider['image']); ?>'); background-position: center !important; background-size: 100% 100% !important; background-repeat: no-repeat !important;">
                    <div class="bca-hero-content">
                        <?php if ($slider['badge']): ?>
                            <?php 
                                $slider_icons = [
                                    0 => 'fa-solid fa-graduation-cap',
                                    1 => 'fa-solid fa-laptop-code',
                                    2 => 'fa-solid fa-book'
                                ];
                                $slide_icon = $slider_icons[$index] ?? 'fa-solid fa-star';
                            ?>
                            <div class="join-badge"><i class="<?php echo $slide_icon; ?>"></i> <?php echo htmlspecialchars($slider['badge']); ?></div>
                        <?php endif; ?>
                        <h1>
                            <?php if ($slider['title_small']): ?><span class="degree-small"><?php echo htmlspecialchars($slider['title_small']); ?></span><?php endif; ?>
                            <?php if ($slider['title_large']): ?><span class="degree-large"><?php echo htmlspecialchars($slider['title_large']); ?></span><?php endif; ?>
                        </h1>
                        <?php if ($slider['description']): ?><p><?php echo nl2br(htmlspecialchars($slider['description'])); ?></p><?php endif; ?>
                        <div class="bca-cta-wrap">
                            <?php if ($slider['btn1_text']): ?><a href="<?php echo htmlspecialchars($slider['btn1_link'] ?? '#'); ?>" class="bca-btn primary"><?php echo htmlspecialchars($slider['btn1_text']); ?></a><?php endif; ?>
                            <?php if ($slider['btn2_text']): ?><a href="<?php echo htmlspecialchars($slider['btn2_link'] ?? '#'); ?>" class="bca-btn whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($slider['btn2_text']); ?></a><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="slide active no-zoom" style="background-color: #0f172a;">
                    <div class="bca-hero-content">
                        <h1><span class="degree-large">Welcome to <?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?></span></h1>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Navigation Arrows -->
        <button class="slider-arrow prev-arrow" aria-label="Previous slide">&lsaquo;</button>
        <button class="slider-arrow next-arrow" aria-label="Next slide">&rsaquo;</button>

        <!-- Slider Indicators/Dots -->
        <div class="slider-dots">
            <?php foreach ($sliders as $index => $slider): ?>
            <span class="dot <?php echo $index == 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></span>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<!-- =================  END: PREMIUM BCA HERO ================= -->

<!-- ================= START: TICKER BANNER ================= -->
<div class="ticker-wrap">
    <a href="<?php echo url('notices'); ?>" class="ticker-title" style="text-decoration: none;">
        <i class="fa-solid fa-bullhorn"></i> Latest Notice:
    </a>
    <div class="ticker-content-box">
        <div class="ticker-items">
            <?php for ($i = 0; $i < 2; $i++): ?>
                <?php if (!empty($notices)): ?>
                    <?php foreach ($notices as $notice): ?>
                        <?php $tickerLink = !empty($notice['link']) ? homeResolvedUrl($notice['link']) : url('notices'); ?>
                        <a href="<?php echo htmlspecialchars($tickerLink); ?>" <?php echo !empty($notice['link']) ? 'target="_blank" rel="noopener"' : ''; ?> class="ticker-item" style="text-decoration: none; color: #ffffff;"><i class="fa-solid fa-star"></i> <?php echo htmlspecialchars($notice['title']); ?></a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="<?php echo url('notices'); ?>" class="ticker-item" style="text-decoration: none; color: #ffffff;"><i class="fa-solid fa-star"></i> Welcome to <?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?>!</a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>
</div>
<!-- ================= END: TICKER BANNER ================= -->

<!-- =================  START: ABOUT & NEWS SECTION ================= -->
<section id="about" class="about-news-section">
    <div class="about-container">
        <!-- FIRST COLUMN -->
        <div class="first-column">
            <h2><?php echo htmlspecialchars(pageContent('home', 'about', 'title', 'Learning Begins With Us')); ?></h2>
            <p>
                <?php echo nl2br(htmlspecialchars(pageContent('home', 'about', 'content', 'We at ' . ($settings['college_name'] ?? 'Letscraft Future College') . ' offer supportive and inspirational environments for students passionate about building careers in computer-related fields. This degree, enriched with strong practical exposure, lays a solid foundation for careers in Computer Applications, Information Technology (IT), and IT-enabled services.'))); ?>
            </p>
            <p>
                <strong><?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> (<?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?> College Code: <?php echo htmlspecialchars($settings['college_code'] ?? '000'); ?>)</strong> is one of the best IT and Management colleges in <?php echo htmlspecialchars($settings['college_location'] ?? 'Bihar, India'); ?>, and the students who opt for our <strong>Professional courses</strong> at the undergraduate & postgraduate level open a lot of doors for their future. With top companies collaborating with our college, we ensure that every student gets the best placements and packages.
            </p>
        </div>
        <!-- SECOND COLUMN -->
        <div class="second-column">
            <div class="wp-news-card">
                <div class="wp-news-header">
                    <i class="fa-solid fa-bullhorn"></i> News & Events
                </div>
                <div class="wp-news-body">
                    <div class="news-ticker-container">
                        <div class="news-ticker-content">
                            <?php if (!empty($newsEvents)): ?>
                                <?php foreach ($newsEvents as $news): ?>
                                    <?php
                                    $newsLink = !empty($news['link']) ? homeResolvedUrl($news['link']) : '';
                                    $newsFileMeta = !empty($news['file_path']) ? homeFileMeta($news['file_path']) : null;
                                    ?>
                                    <div class="wp-news-item">
                                        <span class="wp-news-date"><?php echo date('d-M-Y', strtotime($news['date'])); ?></span>
                                        <?php if (!empty($news['category'])): ?>
                                            <span class="wp-news-type"><?php echo htmlspecialchars($news['category']); ?></span>
                                        <?php endif; ?>
                                        <p>
                                            <a href="<?php echo url('notices'); ?>" style="text-decoration:none; color:inherit;">
                                            <strong><?php echo htmlspecialchars($news['title']); ?></strong>
                                            <?php if ($news['description']): ?><br><?php echo htmlspecialchars($news['description']); ?><?php endif; ?>
                                            </a>
                                        </p>
                                        <?php if ($newsLink !== '' || !empty($news['file_path'])): ?>
                                            <div class="wp-news-actions">
                                                <?php if ($newsLink !== ''): ?>
                                                    <a href="<?php echo htmlspecialchars($newsLink); ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open Link</a>
                                                <?php endif; ?>
                                                <?php if (!empty($news['file_path'])): ?>
                                                    <a href="<?php echo asset($news['file_path']); ?>" target="_blank" rel="noopener"><i class="<?php echo htmlspecialchars($newsFileMeta['icon']); ?>"></i> <?php echo htmlspecialchars($newsFileMeta['label']); ?></a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="wp-news-item"><p>No recent news available.</p></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =================  END: ABOUT & NEWS SECTION ================= -->

<!-- =================  START: BCA COURSE 3 YEARS ================= -->
<section class="bca-courses-section">
    <?php
    // Determine homepage course display mode
    $homepageCoursesMode = $settings['homepage_courses_mode'] ?? 'BCA'; // all, BCA, BBA, MCA, MBA etc.
    $homepage_cards = [];
    $homepage_section_title = pageContent('home', 'courses_header', 'title', 'Premium IT & Management Programs');
    $homepage_section_subtitle = pageContent('home', 'courses_header', 'subtitle', 'Affiliated to ' . ($settings['university_name'] ?? 'Letscraft Future University') . ' • Approved by AICTE');
    $homepage_cta_text = 'Professional Degree Programs &bull; AICTE Approved';

    if ($homepageCoursesMode === 'all') {
        // Current behavior: Load general courses
        foreach ($courses as $index => $course) {
            $isFeatured = ($index % 3 == 1);
            $badgeClass = $isFeatured ? 'bca-core-badge' : ($index % 3 == 2 ? 'bca-final-badge' : 'bca-foundation-badge');
            $badgeIcon = $isFeatured ? 'fa-bolt' : ($index % 3 == 2 ? 'fa-briefcase' : 'fa-laptop-code');
            $price = '';
            if ($course['fee']) {
                $price = '&#8377;' . $course['fee'];
            } else {
                $price = 'Eligibility: ' . $course['eligibility'];
            }
            
            $homepage_cards[] = [
                'is_featured' => $isFeatured,
                'badge_class' => $badgeClass,
                'badge_icon' => $badgeIcon,
                'badge_text' => $course['top_badge_text'] ?? $course['name'],
                'image' => $course['image'] ? asset($course['image']) : asset('assets/images/bca'.(($index % 3)+1).'.webp'),
                'year_badge_text' => $course['duration'],
                'year_badge_icon' => $isFeatured ? 'fa-fire' : ($index % 3 == 2 ? 'fa-rocket' : 'fa-star'),
                'year_badge_class' => $isFeatured ? 'popular-badge' : ($index % 3 == 2 ? 'year3-badge' : ''),
                'price_float' => $course['code'],
                'tags' => [
                    ['icon' => 'fa-code', 'theme' => 'blue', 'text' => $course['tag1'] ?? 'Core'],
                    ['icon' => 'fa-database', 'theme' => 'purple', 'text' => $course['tag2'] ?? 'Practical'],
                    ['icon' => 'fa-network-wired', 'theme' => 'green', 'text' => $course['tag3'] ?? 'Industry']
                ],
                'title' => $course['name'],
                'desc' => $course['description'],
                'progress_label' => 'Course Duration',
                'progress_text' => $course['duration'],
                'progress_pct' => 100,
                'price_footer' => $price,
                'btn_text' => $course['btn_text'] ?? 'Explore',
                'btn_link' => $course['btn_link'] ? url($course['btn_link']) : url(strtolower($course['code']))
            ];
        }
    } else {
        // Load year cards for a specific course
        $code = strtoupper($homepageCoursesMode);
        
        // Query professional program details to get name & subtitle for the homepage header
        $stmt = $pdo->prepare("SELECT * FROM `professional_programs` WHERE UPPER(TRIM(`code`)) = ? LIMIT 1");
        $stmt->execute([$code]);
        $program_details = $stmt->fetch();
        
        if ($program_details) {
            $homepage_section_title = $program_details['name'] . " Program Curriculum";
            $homepage_section_subtitle = "Structure & Year-wise breakdown for " . $program_details['name'] . " (" . $code . ")";
            
            $is_pg = (strpos($program_details['duration'], '2') !== false); // Two-year program
            $homepage_cta_text = htmlspecialchars($program_details['duration']) . ' Program &bull; ' . ($is_pg ? '4 Semesters' : '6 Semesters') . ' &bull; AICTE Approved';

            $cards = getCourseCards($code, $pdo);
            foreach ($cards as $year => $card) {
                $isFeatured = ($year == 2);
                
                $homepage_cards[] = [
                    'is_featured' => $isFeatured,
                    'badge_class' => $card['badge_class'],
                    'badge_icon' => $card['badge_icon'],
                    'badge_text' => str_replace('&mdash;', '—', $card['badge']),
                    'image' => asset($card['image']),
                    'year_badge_text' => 'Year ' . $year,
                    'year_badge_icon' => $isFeatured ? 'fa-fire' : ($year == 3 ? 'fa-rocket' : 'fa-star'),
                    'year_badge_class' => $isFeatured ? 'popular-badge' : ($year == 3 ? 'year3-badge' : ''),
                    'price_float' => $card['price'],
                    'tags' => $card['tags'],
                    'title' => $card['title'],
                    'desc' => $card['desc'],
                    'progress_label' => 'Course Progress',
                    'progress_text' => $card['progress_text'],
                    'progress_pct' => $card['progress_pct'],
                    'price_footer' => $card['price'],
                    'btn_text' => 'Explore Program',
                    'btn_link' => url(strtolower($code))
                ];
            }
        }
    }
    ?>
    <!-- Section Header -->
    <div class="bca-courses-header">
        <span class="bca-courses-badge"><i class="fa-solid fa-graduation-cap"></i> Top Courses</span>
        <h2 class="bca-courses-title"><?php echo htmlspecialchars($homepage_section_title); ?></h2>
        <p class="bca-courses-subtitle"><i class="fa-solid fa-university" style="margin-right:6px; color:#f59e0b;"></i><?php echo htmlspecialchars($homepage_section_subtitle); ?></p>
    </div>

    <!-- Cards Grid -->
    <div class="bca-courses-grid">
        <?php foreach ($homepage_cards as $index => $card): ?>
        <div class="bca-course-card <?php echo $card['is_featured'] ? 'featured-card' : ''; ?>" data-year="<?php echo $index + 1; ?>">
            <div class="<?php echo $card['badge_class']; ?>">
                <i class="fa-solid <?php echo $card['badge_icon']; ?>"></i> <?php echo htmlspecialchars($card['badge_text']); ?>
            </div>
            <div class="bca-card-img-wrap">
                <img src="<?php echo $card['image']; ?>" alt="<?php echo htmlspecialchars($card['title']); ?>" class="bca-card-img">
                <div class="bca-card-overlay"></div>
                <div class="bca-year-badge <?php echo $card['year_badge_class']; ?>">
                    <i class="fa-solid <?php echo $card['year_badge_icon']; ?>"></i> <?php echo htmlspecialchars($card['year_badge_text']); ?>
                </div>
                <div class="bca-card-price-float"><?php echo $card['price_float']; ?></div>
            </div>
            <div class="bca-card-body">
                <div class="bca-card-tag-row">
                    <?php foreach ($card['tags'] as $tag): ?>
                        <span class="bca-tag tag-<?php echo $tag['theme'] ?? 'blue'; ?>"><i class="fa-solid <?php echo $tag['icon']; ?>"></i> <?php echo htmlspecialchars($tag['text']); ?></span>
                    <?php endforeach; ?>
                </div>
                <h3 class="bca-card-title"><?php echo htmlspecialchars($card['title']); ?></h3>
                <p class="bca-card-desc"><?php echo htmlspecialchars($card['desc']); ?></p>
                <div class="bca-progress-wrap">
                    <div class="bca-progress-label"><span><?php echo htmlspecialchars($card['progress_label']); ?></span><span><?php echo htmlspecialchars($card['progress_text']); ?></span></div>
                    <div class="bca-progress-bar">
                        <div class="bca-progress-fill <?php echo $card['is_featured'] ? 'featured-fill' : ($index == 2 ? 'year3-fill' : ''); ?>" style="width:<?php echo $card['progress_pct']; ?>%;"></div>
                    </div>
                </div>
                <div class="bca-card-footer">
                    <div class="bca-fee-info">
                        <span class="bca-fee-amount" style="font-weight: 700; color: #1e3a8a; font-size: 1.1rem;">
                            <?php echo $card['price_footer']; ?>
                        </span>
                    </div>
                    <a href="<?php echo $card['btn_link']; ?>" class="bca-card-btn <?php echo $card['is_featured'] ? 'featured-btn' : ''; ?>"><?php echo htmlspecialchars($card['btn_text']); ?> <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Bottom CTA Strip -->
    <div class="bca-courses-cta-strip">
        <div class="bca-cta-left">
            <i class="fa-solid fa-clock"></i>
            <span><?php echo $homepage_cta_text; ?></span>
        </div>
        <a href="<?php echo url($settings['global_apply_link'] ?? 'courses'); ?>" class="bca-strip-btn"><i class="fa-solid fa-paper-plane"></i> <?php echo htmlspecialchars($settings['global_apply_text'] ?? 'Apply Now'); ?></a>
    </div>
</section>
<!-- =================  END: BCA COURSE 3 YEARS ================= -->

<!-- =================  START: PYRAMID SECTION CAREER PATH ================= -->
<section class="it-pyramid-section">
    <div class="it-pyramid-container">
        <div class="it-pyramid-header">
            <span><?php echo htmlspecialchars(pageContent('home', 'roadmap', 'subtitle', 'Path to Excellence')); ?></span>
            <h2><?php echo htmlspecialchars(pageContent('home', 'roadmap', 'title', 'Student Journey Roadmap')); ?></h2>
        </div>
        <div class="it-pyramid-grid">
            <div class="pyramid">
                <div class="pyramid-level level-1">Foundation & Basics (Year 1)</div>
                <div class="pyramid-level level-2">Core Development Skills (Year 2)</div>
                <div class="pyramid-level level-3">Project & Internship (Year 3)</div>
                <div class="pyramid-level level-4">Career Launch</div>
            </div>
            <div class="it-pyramid-steps">
                <div class="step-box" data-step="1">
                    <div class="step-number">1</div>
                    <h4>Build strong fundamentals of computing</h4>
                    <p>Logic building, problem-solving, and core IT concepts.</p>
                </div>
                <div class="step-box" data-step="2">
                    <div class="step-number">2</div>
                    <h4>Learn software development and data management</h4>
                    <p>Efficient coding and real-world application development.</p>
                </div>
                <div class="step-box" data-step="3">
                    <div class="step-number">3</div>
                    <h4>Specialize in modern computing domains</h4>
                    <p>Industry-relevant skills and emerging technologies.</p>
                </div>
                <div class="step-box" data-step="4">
                    <div class="step-number">4</div>
                    <h4>Transform learning into a career</h4>
                    <p>Job readiness, confidence, and professional growth.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =================  END: PYRAMID SECTION CAREER PATH ================= -->

<!-- =================  START: WHY CHOOSE PSF ================= -->
<div class="psf-why">
    <h2><?php echo htmlspecialchars(pageContent('home', 'why_choose', 'title', 'Why Choose ' . ($settings['college_name'] ?? 'LETSCRAFT FUTURE COLLEGE'))); ?></h2>
    <div class="psf-grid">
        <a href="<?php echo url('about'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Team Icon">
            </div>
            <div>
                <h4>Our Team</h4>
                <p>Highly qualified & well experienced faculty members.</p>
            </div>
        </a>
        <a href="<?php echo url('about'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png" alt="Teaching Icon">
            </div>
            <div>
                <h4>Extraordinary Teaching-Learning</h4>
                <p>Creating an extraordinary learning environment.</p>
            </div>
        </a>
        <a href="<?php echo url('facilities'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/1157/1157000.png" alt="Infrastructure Icon">
            </div>
            <div>
                <h4>Infrastructural Facilities</h4>
                <p>State-of-the-art campus infrastructure.</p>
            </div>
        </a>
        <a href="<?php echo url('academic'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991108.png" alt="Academics Icon">
            </div>
            <div>
                <h4>Academic Environment</h4>
                <p>Highly practical & discipline-driven academics.</p>
            </div>
        </a>
        <a href="<?php echo url('courses'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Scholarship Icon">
            </div>
            <div>
                <h4>Merit Scholarship</h4>
                <p>Scholarships for deserving students.</p>
            </div>
        </a>
        <a href="<?php echo url('courses'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/2920/2920277.png" alt="Loan Icon">
            </div>
            <div>
                <h4>Education Loan</h4>
                <p>Loan support under DRCC & other schemes.</p>
            </div>
        </a>
        <a href="<?php echo url('about'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/942/942833.png" alt="Placements Icon">
            </div>
            <div>
                <h4>100% Placement Assistance</h4>
                <p>Placements with reputed organizations.</p>
            </div>
        </a>
        <a href="<?php echo url('about'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/1048/1048875.png" alt="Leading Icon">
            </div>
            <div>
                <h4>Leading Institute</h4>
                <p>Among the best institutes in Bihar & Jharkhand.</p>
            </div>
        </a>
        <a href="<?php echo url('contact'); ?>" class="psf-item">
            <div class="psf-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png" alt="Support Icon">
            </div>
            <div>
                <h4>Student Support</h4>
                <p>24x7 guidance, mentorship & career support for students.</p>
            </div>
        </a>
    </div>
</div>
<!-- =================  END: WHY CHOOSE PSF ================= -->

<!-- =================  START: LMS SECTION ================= -->
<div class="lms-outer">
  <div class="lms-wrapper">
    <div class="lms-grid">
      <!-- Left Content -->
      <div>
        <div class="lms-small">
          <?php echo htmlspecialchars(pageContent('home', 'lms', 'subtitle', "Here's why we're the best!")); ?><br>
          <i><?php echo htmlspecialchars(pageContent('home', 'lms', 'content', 'Quality education aur modern facilities ke saath ek unique BCA college.')); ?></i>
        </div>
        <div class="lms-title">
          <?php echo nl2br(htmlspecialchars(pageContent('home', 'lms', 'title', "Best BCA College\nin Begusarai, Bihar"))); ?>
        </div>
        <div class="lms-cta-group">
          <a href="<?php echo url('courses'); ?>" class="lms-cta">
            <i class="fa-solid fa-layer-group"></i>
            <?php echo htmlspecialchars(pageContent('home', 'lms', 'button_text', 'Explore Our Courses')); ?>
            <i class="fa-solid fa-arrow-right lms-arrow"></i>
          </a>
          <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['header_whatsapp'] ?? '919709059007'); ?>?text=<?php echo urlencode($settings['global_whatsapp_message'] ?? 'Hello, I want to know more about BCA courses.'); ?>" class="lms-wa-btn" target="_blank">
            <i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($settings['global_whatsapp_text'] ?? 'Enquire Now'); ?>
          </a>
        </div>
      </div>
      <!-- Right Features -->
      <div class="lms-features">
        <?php foreach ($facilities as $facility): ?>
        <div class="lms-item">
          <div class="lms-icon">
            <?php if (!empty($facility['image'])): ?>
                <?php
                $imgSrc = (strpos($facility['image'], 'http://') === 0 || strpos($facility['image'], 'https://') === 0) 
                          ? $facility['image'] 
                          : asset($facility['image']);
                ?>
                <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($facility['title']); ?>">
            <?php elseif (!empty($facility['icon'])): ?>
                <i class="<?php echo htmlspecialchars(homeFacilityIconClass($facility)); ?>"></i>
            <?php else: ?>
                <i class="fa-solid fa-check"></i>
            <?php endif; ?>
          </div>
          <p><?php echo nl2br(htmlspecialchars($facility['title'])); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<!-- =================  END: LMS SECTION ================= -->

<!-- =================  START: TESTIMONIAL SECTION ================= -->
<section class="testimonial-section">
  <h2><?php echo htmlspecialchars(pageContent('home', 'testimonial', 'title', 'What Our Students Say')); ?></h2>
  <p class="subtitle"><?php echo htmlspecialchars(pageContent('home', 'testimonial', 'subtitle', 'Insights from our students')); ?></p>
  <div class="testimonial-marquee-wrapper">
    <div class="testimonial-marquee-track">
      <?php for ($i=0; $i<2; $i++): ?>
        <?php if (!empty($testimonials)): ?>
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="testimonial-card">
              <p class="quote">&ldquo;<?php echo htmlspecialchars($testimonial['quote']); ?>&rdquo;</p>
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
            <p class="quote">&ldquo;Welcome to our college. Testimonials will appear here.&rdquo;</p>
            <div class="student">
              <div style="width:50px;height:50px;background:#e2e8f0;border-radius:50%;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-user text-slate-400"></i></div>
              <div>
                <h4>Admin</h4>
                <span>Letscraft Future</span>
              </div>
            </div>
          </div>
          <?php endif; ?>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
  </div>
  <div class="cta-box">
    <h3><?php echo htmlspecialchars(pageContent('home', 'admission_cta', 'title', 'Admissions Open 2026-29')); ?></h3>
    <p><?php echo htmlspecialchars(pageContent('home', 'admission_cta', 'content', 'Limited seats available for our first batch. Start your IT career today.')); ?></p>
    <div class="cta-buttons">
      <a href="<?php echo url($settings['global_apply_link'] ?? 'courses'); ?>" class="btn btn-primary"><?php echo htmlspecialchars($settings['global_apply_text'] ?? 'Apply Now'); ?></a>
      <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['header_whatsapp'] ?? '919709059007'); ?>?text=<?php echo urlencode($settings['global_whatsapp_message'] ?? 'Hello, I want to enquire about BCA Course. Please share details.'); ?>"
        class="btn btn-whatsapp">
        <i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($settings['global_whatsapp_text'] ?? 'WhatsApp Enquiry'); ?>
      </a>
    </div>
  </div>
</section>

<!-- HERO SLIDER SCRIPT -->
<?php
ob_start();
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector(".bca-hero-slider");
    if (!slider) return;

    const slides = slider.querySelectorAll(".slide");
    const dots = slider.querySelectorAll(".dot");
    const prevBtn = slider.querySelector(".prev-arrow");
    const nextBtn = slider.querySelector(".next-arrow");
    
    let currentSlide = 0;
    const slideCount = slides.length;
    const autoSlideEnabled = "<?php echo ($settings['slider_auto_slide'] ?? 'yes'); ?>" === "yes";
    let autoSlideInterval = null;

    function showSlide(index) {
        if (slideCount === 0) return;
        slides[currentSlide].classList.remove("active");
        if(dots[currentSlide]) dots[currentSlide].classList.remove("active");

        currentSlide = (index + slideCount) % slideCount;

        slides[currentSlide].classList.add("active");
        if(dots[currentSlide]) dots[currentSlide].classList.add("active");
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    function startAutoSlide() {
        if (autoSlideEnabled && slideCount > 1) {
            autoSlideInterval = setInterval(nextSlide, 5000); // Auto slide every 5 seconds
        }
    }

    function resetAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", function(e) {
            e.preventDefault();
            nextSlide();
            resetAutoSlide();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener("click", function(e) {
            e.preventDefault();
            prevSlide();
            resetAutoSlide();
        });
    }

    dots.forEach((dot, idx) => {
        dot.addEventListener("click", function(e) {
            e.preventDefault();
            showSlide(idx);
            resetAutoSlide();
        });
    });

    startAutoSlide();

    let touchStartX = 0;
    let touchEndX = 0;
    let isDragging = false;
    let dragStartX = 0;

    function handleSwipeGesture() {
        const threshold = 50;
        const diffX = touchEndX - touchStartX;

        if (Math.abs(diffX) > threshold) {
            if (diffX > 0) {
                prevSlide();
            } else {
                nextSlide();
            }
        }
    }

    slider.addEventListener("touchstart", function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    slider.addEventListener("touchend", function(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipeGesture();
    }, { passive: true });

    slider.style.cursor = "grab";

    slider.addEventListener("mousedown", function(e) {
        if (e.target.closest('a') || e.target.closest('button') || e.target.closest('.dot')) {
            return;
        }
        isDragging = true;
        dragStartX = e.screenX;
        slider.style.cursor = "grabbing";
    });

    window.addEventListener("mouseup", function(e) {
        if (!isDragging) return;
        isDragging = false;
        slider.style.cursor = "grab";
        touchStartX = dragStartX;
        touchEndX = e.screenX;
        handleSwipeGesture();
    });

    // Constellation Particle System
    const canvas = document.getElementById("slider-particles");
    if (canvas && window.innerWidth > 992) {
        const ctx = canvas.getContext("2d");
        let particlesArray = [];
        const numberOfParticles = 20;
        
        const mouse = {
            x: null,
            y: null,
            radius: 150
        };

        function resizeCanvas() {
            canvas.width = slider.offsetWidth;
            canvas.height = slider.offsetHeight;
        }
        resizeCanvas();
        window.addEventListener("resize", resizeCanvas);

        slider.addEventListener("mousemove", function (e) {
            const rect = slider.getBoundingClientRect();
            mouse.x = e.clientX - rect.left;
            mouse.y = e.clientY - rect.top;
        });

        slider.addEventListener("mouseleave", function () {
            mouse.x = null;
            mouse.y = null;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 1.2 + 0.6;
                this.speedX = (Math.random() - 0.5) * 0.8;
                this.speedY = (Math.random() - 0.5) * 0.8;
                this.baseAlpha = Math.random() * 0.35 + 0.2;
                this.alpha = this.baseAlpha;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                if (this.x < 0) this.x = canvas.width;
                if (this.x > canvas.width) this.x = 0;
                if (this.y < 0) this.y = canvas.height;
                if (this.y > canvas.height) this.y = 0;

                if (mouse.x !== null && mouse.y !== null) {
                    let dx = this.x - mouse.x;
                    let dy = this.y - mouse.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    const eraseRadius = 80;
                    const fadeRadius = 150;

                    if (distance < eraseRadius) {
                        this.alpha = 0;
                        let directionX = dx / (distance || 1);
                        let directionY = dy / (distance || 1);
                        this.x += directionX * 2.5;
                        this.y += directionY * 2.5;
                    } else if (distance < fadeRadius) {
                        let factor = (distance - eraseRadius) / (fadeRadius - eraseRadius);
                        this.alpha = this.baseAlpha * factor;
                    } else {
                        if (this.alpha < this.baseAlpha) {
                            this.alpha += 0.02;
                        } else {
                            this.alpha = this.baseAlpha;
                        }
                    }
                } else {
                    if (this.alpha < this.baseAlpha) {
                        this.alpha += 0.02;
                    } else {
                        this.alpha = this.baseAlpha;
                    }
                }
            }

            draw() {
                if (this.alpha <= 0.05) return;
                ctx.fillStyle = `rgba(255, 255, 255, ${this.alpha})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.closePath();
                ctx.fill();
            }
        }

        function init() {
            particlesArray = [];
            for (let i = 0; i < numberOfParticles; i++) {
                particlesArray.push(new Particle());
            }
        }
        init();

        function connect() {
            for (let a = 0; a < particlesArray.length; a++) {
                if (particlesArray[a].alpha <= 0.05) continue;

                for (let b = a + 1; b < particlesArray.length; b++) {
                    if (particlesArray[b].alpha <= 0.05) continue;

                    let dx = particlesArray[a].x - particlesArray[b].x;
                    let dy = particlesArray[a].y - particlesArray[b].y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    const maxDistance = 175;
                    
                    if (distance < maxDistance) {
                        let lineAlpha = (1 - (distance / maxDistance)) * 0.22;
                        let combinedAlpha = Math.min(lineAlpha, particlesArray[a].alpha, particlesArray[b].alpha);
                        
                        ctx.strokeStyle = `rgba(255, 255, 255, ${combinedAlpha})`;
                        ctx.lineWidth = 1.2;
                        ctx.beginPath();
                        ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                        ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                        ctx.stroke();
                    }
                }
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particlesArray.length; i++) {
                particlesArray[i].update();
                particlesArray[i].draw();
            }
            connect();
            requestAnimationFrame(animate);
        }
        animate();
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const hero = document.querySelector('.bca-hero-slider');
    const fullwidth = document.querySelector('.bca-fullwidth');
    const ticker = document.querySelector('.ticker-wrap');
    
    function adjustHeroSize() {
        if (hero && fullwidth && ticker) {
            const offsetTop = fullwidth.offsetTop;
            const tickerHeight = ticker.offsetHeight;
            const targetHeight = window.innerHeight - offsetTop - tickerHeight;
            
            hero.style.setProperty('height', targetHeight + 'px', 'important');
            hero.style.setProperty('min-height', targetHeight + 'px', 'important');
        }
    }
    
    window.addEventListener('load', adjustHeroSize);
    window.addEventListener('resize', adjustHeroSize);
    adjustHeroSize();
    
    setTimeout(adjustHeroSize, 150);
    setTimeout(adjustHeroSize, 400);
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
