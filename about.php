<?php
// About page
require_once __DIR__ . '/config/config.php';

$page_title = "About Us";

try {
    $teamMembers = $pdo->query("SELECT * FROM `team_members` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>
    
<!-- ================= START: ABOUT HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('about', 'hero', 'subtitle', 'WHO WE ARE')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('about', 'hero', 'title', 'About Us')); ?></h1>
        <?php if (!empty($teamMembers)): ?>
        <div class="atoggle-wrapper">
            <?php foreach ($teamMembers as $index => $member): ?>
                <?php
                    $designationParts = preg_split('/\s*\|\s*/', $member['designation'], 2);
                    $displayDesignation = trim($designationParts[0] ?? $member['designation']);
                    $anchorKey = strtolower($displayDesignation);
                    $memberAnchor = str_contains($anchorKey, 'chairman') || str_contains($anchorKey, 'director')
                        ? 'chairman'
                        : (str_contains($anchorKey, 'principal') ? 'principal' : 'member-' . $member['id']);
                ?>
                <a href="#<?php echo $memberAnchor; ?>" class="atoggle-btn <?php echo $index == 0 ? 'director' : 'principal'; ?>">
                    <?php echo htmlspecialchars($displayDesignation); ?>
                </a>
                <?php if ($index < count($teamMembers) - 1): ?>
                <div class="atoggle-circle"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- ================= END: ABOUT HERO SECTION ================= -->

<!-- ================= START: WELCOME SECTION ================= -->
<section class="psf-section">
    <div class="psf-container">
        <!-- Left Content -->
        <div class="psf-content">
            <h2><?php echo htmlspecialchars(pageContent('about', 'intro', 'title', ($settings['college_name'] ?? 'Letscraft Future College') . ' (College Code: ' . ($settings['college_code'] ?? '289') . ')')); ?></h2>
            <p>
                <?php echo nl2br(htmlspecialchars(pageContent('about', 'intro', 'content', 'We at ' . ($settings['college_name'] ?? 'Letscraft Future College') . ' offer supportive and inspirational environments for students passionate about building careers in computer-related fields. This degree, enriched with strong practical exposure, lays a solid foundation for careers in Computer Applications, Information Technology (IT), and IT-enabled services.'))); ?>
            </p>
            <p>
                <strong><?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> (<?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?> College Code: <?php echo htmlspecialchars($settings['college_code'] ?? '000'); ?> | AISHE CODE: <?php echo htmlspecialchars($settings['aishe_code'] ?? 'C-12345'); ?> | AICTE ID: <?php echo htmlspecialchars($settings['aicte_id'] ?? '1-11111111111'); ?>)</strong> is one of the
                <strong>best BCA colleges in <?php echo htmlspecialchars($settings['college_location'] ?? 'Bihar, India'); ?></strong>, and the students who opt
                for the <strong>BCA course</strong> at the undergraduate level open a lot of doors
                for their future. With top companies collaborating with our college,
                we ensure that every student gets the best placements and packages.
            </p>
        </div>
        <!-- Right Image -->
        <div class="psf-image">
            <img src="<?php echo pageImage('about', 'intro', 'assets/images/course_1-circle.webp'); ?>" alt="Computer Education Illustration">
        </div>
    </div>
</section>
<!-- ================= END: WELCOME SECTION ================= -->

<!-- ================= START: LEADERSHIP WRAPPER ================= -->
<div class="leadership-wrapper">

<?php if (!empty($teamMembers)): ?>
    <?php foreach ($teamMembers as $member): ?>
    <?php
        $designationParts = preg_split('/\s*\|\s*/', $member['designation'], 2);
        $displayDesignation = trim($designationParts[0] ?? $member['designation']);
        $qualification = trim($designationParts[1] ?? '');
        $anchorKey = strtolower($displayDesignation);
        $memberAnchor = str_contains($anchorKey, 'chairman') || str_contains($anchorKey, 'director')
            ? 'chairman'
            : (str_contains($anchorKey, 'principal') ? 'principal' : 'member-' . $member['id']);
    ?>
    <!-- ================= START: TEAM MEMBER SECTION ================= -->
    <section id="<?php echo $memberAnchor; ?>" class="principal-section">
        <div class="principal-container reveal">
            <!-- Image -->
            <div class="principal-image">
                <img src="<?php echo $member['image'] ? asset($member['image']) : asset('assets/images/user-placeholder.png'); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
            </div>
            <!-- Content -->
            <div class="principal-content">
                <h2><?php echo htmlspecialchars($member['name']); ?></h2>
                <h4><?php echo htmlspecialchars($displayDesignation); ?></h4>
                <?php if ($qualification): ?>
                    <span class="qualification"><?php echo htmlspecialchars($qualification); ?></span>
                <?php endif; ?>
                <?php if ($member['message']): ?>
                <p><?php echo htmlspecialchars($member['message']); ?></p>
                <?php endif; ?>
                <div class="social-icons">
                    <?php if ($member['facebook_url']): ?><a href="<?php echo htmlspecialchars($member['facebook_url']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                    <?php if ($member['twitter_url']): ?><a href="<?php echo htmlspecialchars($member['twitter_url']); ?>" target="_blank"><i class="fab fa-twitter"></i></a><?php endif; ?>
                    <?php if ($member['linkedin_url']): ?><a href="<?php echo htmlspecialchars($member['linkedin_url']); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= END: TEAM MEMBER SECTION ================= -->
    <?php endforeach; ?>
<?php endif; ?>

</div>
<!-- ================= END: LEADERSHIP WRAPPER ================= -->

<?php
ob_start();
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    function reveal() {
        var reveals = document.querySelectorAll(".reveal");
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var elementTop = reveals[i].getBoundingClientRect().top;
            var elementVisible = 100;
            
            if (elementTop < windowHeight - elementVisible) {
                reveals[i].classList.add("active");
            }
        }
    }
    
    window.addEventListener("scroll", reveal);
    reveal(); // Trigger on load
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
