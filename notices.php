<?php
// Notice Board page
require_once __DIR__ . '/config/config.php';

$page_title = "Notice Board";

try {
    $notices = $pdo->query("SELECT * FROM `news_events` ORDER BY `date` DESC, `id` DESC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

$noticeCategoryMap = [];
$noticeCategories = [];
$defaultCategoryThemes = [
    'general' => 'blue',
    'academic' => 'green',
    'exam' => 'purple',
    'admission' => 'blue',
    'placement' => 'rose',
    'event' => 'amber',
];

foreach ($notices as $notice) {
    $categoryName = trim($notice['category'] ?? 'General');
    if ($categoryName === '') {
        $categoryName = 'General';
    }
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $categoryName));
    $slug = trim($slug, '-') ?: 'general';
    if (!isset($noticeCategoryMap[$slug])) {
        $noticeCategory = [
            'name' => $categoryName,
            'slug' => $slug,
            'color_theme' => $defaultCategoryThemes[$slug] ?? 'blue'
        ];
        $noticeCategories[] = $noticeCategory;
        $noticeCategoryMap[$slug] = $noticeCategory;
    }
}

if (empty($noticeCategories)) {
    $noticeCategories = [
        ['name' => 'General', 'slug' => 'general', 'color_theme' => 'blue'],
    ];
    $noticeCategoryMap['general'] = $noticeCategories[0];
}

function noticeCategorySlug($categoryName) {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim((string)$categoryName)));
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : 'general';
}

function noticeFileMeta($path) {
    $extension = strtolower(pathinfo((string)$path, PATHINFO_EXTENSION));
    if ($extension === 'pdf') {
        return ['icon' => 'fa-solid fa-file-pdf', 'label' => 'View PDF'];
    }
    if (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
        return ['icon' => 'fa-solid fa-file-image', 'label' => 'View Image'];
    }
    return ['icon' => 'fa-solid fa-file-lines', 'label' => 'View File'];
}

function noticeResolvedUrl($link) {
    $link = trim((string)$link);
    if ($link === '') {
        return '';
    }
    return preg_match('/^https?:\/\//i', $link) ? $link : url($link);
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: NOTICES HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('notices', 'hero', 'subtitle', 'OFFICIAL ANNOUNCEMENTS')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('notices', 'hero', 'title', 'Notice Board')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('notices', 'hero', 'content', 'Keep track of daily updates, academic schedules, exam timetables, and sports events.')); ?></p>
        <div class="iiqa-links btoggle-wrapper" style="justify-content: center;">
            <a href="#notices-archive" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-list-ul"></i> Archive Updates
            </a>
        </div>
    </div>
</div>
<!-- ================= END: NOTICES HERO SECTION ================= -->

<!-- ================= START: NOTICES ARCHIVE SECTION ================= -->
<section id="notices-archive" class="iiqa-section-content" style="padding-top: 50px;">
    <div class="iiqa-container-box">
        
        <!-- Filter Panel -->
        <div class="notices-filter-panel">
            <div class="notices-filter-grid">
                
                <!-- Search & Category (Left) -->
                <div class="search-category-wrapper">
                    <!-- Search Input -->
                    <div class="search-input-wrapper">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="noticeSearch" placeholder="Search notices by keyword or subject...">
                    </div>
                    
                    <!-- Category Pills -->
                    <div class="filter-pills-wrapper">
                        <div class="filter-pills-label">Category Filter</div>
                        <div class="filter-pills-list">
                            <button type="button" class="filter-pill active" data-category="all">All Updates</button>
                            <?php foreach ($noticeCategories as $noticeCategory): ?>
                                <?php $categorySlug = noticeCategorySlug($noticeCategory['slug'] ?? $noticeCategory['name'] ?? 'general'); ?>
                                <button type="button" class="filter-pill" data-category="<?php echo htmlspecialchars($categorySlug); ?>">
                                    <?php echo htmlspecialchars($noticeCategory['name'] ?? ucfirst($categorySlug)); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Date Filters (Right) -->
                <div class="date-filters-wrapper">
                    <div class="filter-pills-label">Date Filter</div>
                    <div class="date-inputs-row">
                        <div class="date-input-group">
                            <label for="dateFrom">From Date</label>
                            <input type="date" id="dateFrom">
                        </div>
                        <div class="date-input-group">
                            <label for="dateTo">To Date</label>
                            <input type="date" id="dateTo">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Archive Notices List -->
        <div class="notices-archive-list" id="noticesList">
            <?php if (!empty($notices)): ?>
                <?php foreach ($notices as $notice): ?>
                <?php
                    $noticeDate = strtotime($notice['date']);
                    $day = date('d', $noticeDate);
                    $monthYear = date('M Y', $noticeDate);
                    $categoryName = trim($notice['category'] ?? 'General');
                    $category = noticeCategorySlug($categoryName);
                    $categoryTheme = $noticeCategoryMap[$category]['color_theme'] ?? 'blue';
                    $fileMeta = !empty($notice['file_path']) ? noticeFileMeta($notice['file_path']) : null;
                    $noticeLink = !empty($notice['link']) ? noticeResolvedUrl($notice['link']) : '';
                ?>
                <div class="notice-archive-card" 
                     data-search="<?php echo htmlspecialchars(strtolower($notice['title'] . ' ' . ($notice['description'] ?? ''))); ?>"
                     data-cat="<?php echo htmlspecialchars($category); ?>"
                     data-timestamp="<?php echo $noticeDate; ?>">
                    
                    <!-- Date Column -->
                    <div class="notice-card-date-col">
                        <span class="notice-date-day"><?php echo $day; ?></span>
                        <span class="notice-date-month"><?php echo $monthYear; ?></span>
                    </div>
                    
                    <!-- Body Column -->
                    <div class="notice-card-body-col">
                        <div class="notice-body-header">
                            <h3 class="notice-card-title"><?php echo htmlspecialchars($notice['title']); ?></h3>
                            <span class="notice-category-badge theme-<?php echo htmlspecialchars($categoryTheme); ?> <?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($categoryName !== '' ? $categoryName : ucfirst($category)); ?></span>
                        </div>
                        <?php if (!empty($notice['description'])): ?>
                            <p class="notice-card-desc"><?php echo nl2br(htmlspecialchars($notice['description'])); ?></p>
                        <?php endif; ?>
                        
                        <!-- Actions -->
                        <?php if (!empty($notice['file_path']) || $noticeLink !== ''): ?>
                            <div class="notice-card-actions">
                                <?php if (!empty($notice['file_path'])): ?>
                                    <a href="<?php echo asset($notice['file_path']); ?>" target="_blank" class="notice-action-btn download-btn">
                                        <i class="<?php echo htmlspecialchars($fileMeta['icon']); ?>"></i> <?php echo htmlspecialchars($fileMeta['label']); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if ($noticeLink !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($noticeLink); ?>" target="_blank" rel="noopener" class="notice-action-btn link-btn">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Link
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-notices-placeholder" id="dbEmptyNotice">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h3>No Announcements Yet</h3>
                    <p>Check back later for updates and official notices from LFU campus.</p>
                </div>
            <?php endif; ?>
            
            <!-- JavaScript Empty State (Hidden by default) -->
            <div class="no-notices-placeholder" id="noResultsNotice" style="display: none;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>No Matching Announcements</h3>
                <p>Try adjusting your search filters, keyword, or date range.</p>
            </div>
        </div>
        
    </div>
</section>
<!-- ================= END: NOTICES ARCHIVE SECTION ================= -->

<?php
ob_start();
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("noticeSearch");
    const categoryButtons = document.querySelectorAll(".filter-pill");
    const dateFromInput = document.getElementById("dateFrom");
    const dateToInput = document.getElementById("dateTo");
    const noticesList = document.getElementById("noticesList");
    const noResultsNotice = document.getElementById("noResultsNotice");
    
    let activeCategory = "all";
    
    if (noticesList) {
        const cards = noticesList.querySelectorAll(".notice-archive-card");
        const dbEmptyNotice = document.getElementById("dbEmptyNotice");
        
        function filterNotices() {
            const query = searchInput.value.toLowerCase().trim();
            const fromDateVal = dateFromInput.value ? new Date(dateFromInput.value + "T00:00:00") : null;
            const toDateVal = dateToInput.value ? new Date(dateToInput.value + "T23:59:59") : null;
            
            let visibleCount = 0;
            
            cards.forEach(card => {
                const searchText = card.getAttribute("data-search");
                const cardCat = card.getAttribute("data-cat");
                const cardTimestamp = parseInt(card.getAttribute("data-timestamp")) * 1000;
                const cardDateObj = new Date(cardTimestamp);
                
                // 1. Search Query Match
                const matchesSearch = query === "" || searchText.includes(query);
                
                // 2. Category Match
                const matchesCategory = activeCategory === "all" || cardCat === activeCategory;
                
                // 3. Date Range Match
                let matchesDate = true;
                if (fromDateVal && cardDateObj < fromDateVal) {
                    matchesDate = false;
                }
                if (toDateVal && cardDateObj > toDateVal) {
                    matchesDate = false;
                }
                
                if (matchesSearch && matchesCategory && matchesDate) {
                    card.style.display = "flex";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });
            
            // Show empty state if no matches found
            if (cards.length > 0) {
                if (visibleCount === 0) {
                    noResultsNotice.style.display = "block";
                } else {
                    noResultsNotice.style.display = "none";
                }
            } else {
                if (dbEmptyNotice) {
                    dbEmptyNotice.style.display = "block";
                }
            }
        }
        
        // Listeners for Inputs
        searchInput.addEventListener("input", filterNotices);
        dateFromInput.addEventListener("change", filterNotices);
        dateToInput.addEventListener("change", filterNotices);
        
        // Listeners for Category Pills
        categoryButtons.forEach(btn => {
            btn.addEventListener("click", function() {
                // Toggle active class
                categoryButtons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                
                activeCategory = btn.getAttribute("data-category");
                filterNotices();
            });
        });
    }
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
