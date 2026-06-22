<?php
// Facilities page
require_once __DIR__ . '/config/config.php';

$page_title = "Campus Facilities";

$mainFacilities = [];
$amenities = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM `facilities` WHERE `is_active` = 1 AND `type` = :type ORDER BY `order` ASC");
    
    $stmt->execute(['type' => 'main']);
    $mainFacilities = $stmt->fetchAll();
    
    $stmt->execute(['type' => 'amenity']);
    $amenities = $stmt->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: FACILITIES HERO SECTION ================= -->
<div class="iiqa-hero-section facilities-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('facilities', 'hero', 'subtitle', 'WORLD-CLASS INFRASTRUCTURE')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('facilities', 'hero', 'title', 'College Facilities')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('facilities', 'hero', 'content', 'Experience state-of-the-art computer labs, rich libraries, and modern smart classrooms designed to foster innovation and learning.')); ?></p>
        <div class="iiqa-links ftoggle-wrapper">
            <?php foreach($mainFacilities as $index => $facility): ?>
                <?php
                    $facilityLabel = str_ireplace(
                        ['Advanced ', 'Rich Learning ', 'Smart ', ' Hall & Auditorium'],
                        ['', '', '', ' Hall'],
                        $facility['title']
                    );
                ?>
                <a href="#facility-<?php echo $facility['id']; ?>" class="iiqa-link-btn ftoggle-btn <?php echo $index == 0 ? 'active' : ''; ?>">
                    <?php if($facility['icon']): echo $facility['icon']; endif; ?> <?php echo htmlspecialchars($facilityLabel); ?>
                </a>
            <?php endforeach; ?>
            <?php if(count($amenities) > 0): ?>
                <a href="#amenities" class="iiqa-link-btn ftoggle-btn"><i class="fa-solid fa-shield-halved"></i> Amenities</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- ================= END: FACILITIES HERO SECTION ================= -->

<!-- ================= START: FACILITIES WRAPPER ================= -->
<div class="facilities-wrapper">

<?php foreach($mainFacilities as $index => $facility): ?>
<!-- ================= START: FACILITY SECTION ================= -->
<section id="facility-<?php echo $facility['id']; ?>" class="facility-section <?php echo $index % 2 != 0 ? 'row-reverse' : ''; ?>">
    <div class="principal-container facility-container reveal">
        <div class="principal-content facility-content">
            <?php if(!empty($facility['badge'])): ?>
            <div class="facility-badge"><?php echo $facility['badge']; ?></div>
            <?php endif; ?>
            <h2><?php echo htmlspecialchars($facility['title']); ?></h2>
            <div class="facility-description">
                <?php
                $paragraphs = preg_split('/\R{2,}/', trim($facility['description'] ?? ''));
                foreach($paragraphs as $paragraph) {
                    if(trim($paragraph) !== '') {
                        echo '<p>' . nl2br(htmlspecialchars(trim($paragraph))) . '</p>';
                    }
                }
                ?>
            </div>
        </div>
        <div class="principal-image facility-image">
            <?php if(!empty($facility['image'])): ?>
            <img src="<?php echo asset($facility['image']); ?>" alt="<?php echo htmlspecialchars($facility['title']); ?>">
            <?php else: ?>
            <div style="width: 100%; height: 400px; background: #e2e8f0; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 5rem; color: #94a3b8;">
                <?php echo $facility['icon']; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- ================= END: FACILITY SECTION ================= -->
<?php endforeach; ?>

</div>
<!-- ================= END: FACILITIES WRAPPER ================= -->

<!-- ================= START: AMENITIES SECTION ================= -->
<?php if(count($amenities) > 0): ?>
<section id="amenities" class="facility-amenities-section">
    <div class="amenities-container">
        <div class="section-header-center">
            <span class="amenities-tagline"><?php echo htmlspecialchars(pageContent('facilities', 'amenities', 'subtitle', 'CONVENIENCE & SECURITY')); ?></span>
            <h2><?php echo htmlspecialchars(pageContent('facilities', 'amenities', 'title', 'Additional Campus Amenities')); ?></h2>
            <p><?php echo htmlspecialchars(pageContent('facilities', 'amenities', 'content', 'Supporting student welfare, security, and learning comfort with modern on-campus amenities.')); ?></p>
        </div>
        
        <div class="amenities-grid">
            <?php foreach($amenities as $amenity): ?>
            <div class="amenity-card">
                <div class="amenity-icon">
                    <?php if($amenity['icon']): ?>
                        <?php echo $amenity['icon']; ?>
                    <?php elseif($amenity['image']): ?>
                        <?php
                        $imgSrc = (strpos($amenity['image'], 'http://') === 0 || strpos($amenity['image'], 'https://') === 0) 
                                  ? $amenity['image'] 
                                  : asset($amenity['image']);
                        ?>
                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($amenity['title']); ?>" style="width: 40px; height: 40px; object-fit: contain;">
                    <?php else: ?>
                        <i class="fa-solid fa-check"></i>
                    <?php endif; ?>
                </div>
                <h3><?php echo htmlspecialchars($amenity['title']); ?></h3>
                <p><?php echo htmlspecialchars($amenity['description'] ?? ''); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<!-- ================= END: AMENITIES SECTION ================= -->

<?php
ob_start();
?>
<script>
// Simple JS to highlight active toggle pill based on viewport scroll or click
document.addEventListener("DOMContentLoaded", function() {
    function reveal() {
        var reveals = document.querySelectorAll(".facility-container.reveal");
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
    reveal();
    const toggleBtns = document.querySelectorAll('.ftoggle-btn');
    
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            toggleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Highlight active section on scroll
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
        let scrollY = window.pageYOffset;
        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 120;
            const sectionId = current.getAttribute('id');
            
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                const activeBtn = document.querySelector(`.ftoggle-wrapper a[href*=${sectionId}]`);
                if (activeBtn) {
                    toggleBtns.forEach(b => b.classList.remove('active'));
                    activeBtn.classList.add('active');
                }
            }
        });
    });
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
