<?php
// Photo Gallery page
require_once __DIR__ . '/config/config.php';

$page_title = "Photo Gallery";

$galleries = [];
$categories = [];
try {
    $stmt = $pdo->query("SELECT * FROM `galleries` ORDER BY `created_at` DESC");
    $galleries = $stmt->fetchAll();
    
    $cats = [];
    foreach ($galleries as $g) {
        if (!empty($g['category'])) {
            $cats[] = trim($g['category']);
        }
    }
    $uniqueCategories = array_values(array_unique(array_filter($cats)));
    $defaultCategoryOrder = ['Campus', 'Library', 'Labs', 'Reception'];
    $categories = [];

    foreach ($defaultCategoryOrder as $defaultCategory) {
        foreach ($uniqueCategories as $category) {
            if (strcasecmp($category, $defaultCategory) === 0) {
                $categories[] = $category;
                break;
            }
        }
    }

    foreach ($uniqueCategories as $category) {
        $alreadyAdded = false;
        foreach ($categories as $addedCategory) {
            if (strcasecmp($addedCategory, $category) === 0) {
                $alreadyAdded = true;
                break;
            }
        }
        if (!$alreadyAdded) {
            $categories[] = $category;
        }
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

function slugify($text) {
    // Replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Trim
    $text = trim($text, '-');
    // Remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // Lowercase
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: GALLERY HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('gallery', 'hero', 'subtitle', 'OUR CAMPUS')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('gallery', 'hero', 'title', 'Image Gallery')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('gallery', 'hero', 'content', 'Explore Our Campus, Labs, Events and Student Activities.')); ?></p>
        <div class="iiqa-links btoggle-wrapper" style="justify-content: center;">
            <a href="#gallery" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-images"></i> View Gallery
            </a>
        </div>
    </div>
</div>
<!-- ================= END: GALLERY HERO SECTION ================= -->

<!-- ================= START: IMAGE GALLERY SECTION ================= -->
<section class="gallery-section" id="gallery" style="padding-top: 40px;">

<div class="gallery-filter">
    <button class="filter-btn active" data-filter="all">All</button>
    <?php foreach($categories as $category): ?>
    <button class="filter-btn" data-filter="<?php echo htmlspecialchars(slugify($category)); ?>"><?php echo htmlspecialchars($category); ?></button>
    <?php endforeach; ?>
</div>

<div class="gallery-grid">
    <?php if(!empty($galleries)): ?>
        <?php foreach($galleries as $gallery): ?>
        <div class="gallery-item <?php echo htmlspecialchars(slugify($gallery['category'] ?? 'uncategorized')); ?>">
            <img src="<?php echo asset($gallery['image_path']); ?>" alt="<?php echo htmlspecialchars($gallery['title'] ?? ''); ?>">
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748b;">
            <i class="fa-solid fa-images text-4xl mb-3 opacity-50"></i>
            <p>No images have been added to the gallery yet.</p>
        </div>
    <?php endif; ?>
</div>

</section>

<!-- ================= START: LIGHTBOX ================= -->
<div class="lightbox" id="lightbox">
    <span class="close">&times;</span>
    <span class="nav prev">&#10094;</span>
    <img id="lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="Gallery preview">
    <span class="nav next">&#10095;</span>
</div>
<!-- ================= END: LIGHTBOX ================= -->

<?php
ob_start();
?>
<script src="<?php echo asset('js/gallery.js'); ?>?v=<?php echo time(); ?>"></script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
