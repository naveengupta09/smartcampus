<?php
// IIQA page
require_once __DIR__ . '/config/config.php';

$page_title = "Compliance (IIQA)";
$page_styles = <<<HTML
<style>
    #documents .iiqa-docs-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 24px !important;
        max-width: 1100px !important;
        width: 100% !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    #documents .iiqa-doc-category {
        width: 100% !important;
        max-width: 100% !important;
        grid-column: 1 / -1 !important;
    }

    #documents .iiqa-doc-list {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(260px, 320px)) !important;
        justify-content: start !important;
        align-items: stretch !important;
        gap: 15px !important;
    }

    @media (max-width: 768px) {
        #documents .iiqa-doc-list {
            grid-template-columns: 1fr !important;
        }
    }
</style>
HTML;

try {
    $documents = $pdo->query("SELECT * FROM `documents` WHERE `is_active` = 1 ORDER BY `order` ASC")->fetchAll();
    $groupedDocuments = [];
    foreach ($documents as $doc) {
        $groupedDocuments[$doc['category']][] = $doc;
    }

    $documentCategories = [];
    try {
        $categoryRows = $pdo->query("SELECT * FROM `document_categories` WHERE `is_active` = 1 ORDER BY `order` ASC, `name` ASC")->fetchAll();
        foreach ($categoryRows as $categoryRow) {
            $categoryName = trim((string)$categoryRow['name']);
            if ($categoryName !== '') {
                $documentCategories[$categoryName] = $categoryRow;
            }
        }
    } catch (Exception $e) {
        $documentCategories = [];
    }

    $orderedGroupedDocuments = [];
    foreach ($documentCategories as $categoryName => $categoryMeta) {
        if (!empty($groupedDocuments[$categoryName])) {
            $orderedGroupedDocuments[$categoryName] = [
                'meta' => $categoryMeta,
                'docs' => $groupedDocuments[$categoryName],
            ];
            unset($groupedDocuments[$categoryName]);
        }
    }
    foreach ($groupedDocuments as $categoryName => $docs) {
        $orderedGroupedDocuments[$categoryName] = [
            'meta' => ['icon' => 'fa-solid fa-folder'],
            'docs' => $docs,
        ];
    }
    
    $iqacMembers = $pdo->query("SELECT * FROM `board_members` WHERE `type` = 'iqac' ORDER BY `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: IIQA HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('iiqa', 'hero', 'subtitle', 'BSSC & NAAC COMPLIANCE')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('iiqa', 'hero', 'title', 'Quality Disclosures (IIQA)')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('iiqa', 'hero', 'content', 'Statutory approvals, university affiliation details, and institutional quality assurance frameworks.')); ?></p>
        <div class="iiqa-links">
            <a href="#overview" class="iiqa-link-btn"><i class="fa-solid fa-circle-info"></i> Overview</a>
            <a href="#metrics" class="iiqa-link-btn"><i class="fa-solid fa-chart-simple"></i> Key Metrics</a>
            <a href="#documents" class="iiqa-link-btn"><i class="fa-solid fa-file-arrow-down"></i> Documents</a>
            <a href="#iqac" class="iiqa-link-btn"><i class="fa-solid fa-users-gear"></i> IQAC Cell</a>
        </div>
    </div>
</div>
<!-- ================= END: IIQA HERO SECTION ================= -->

<!-- ================= START: OVERVIEW SECTION ================= -->
<section id="overview" class="iiqa-section-content">
    <div class="iiqa-container-box">
        <div class="iiqa-overview-grid">
            <div class="iiqa-overview-text">
                <span class="iiqa-small-tag"><?php echo htmlspecialchars(pageContent('iiqa', 'about', 'subtitle', 'ABOUT IIQA')); ?></span>
                <h2><?php echo htmlspecialchars(pageContent('iiqa', 'about', 'title', 'What is IIQA?')); ?></h2>
                <p><?php echo nl2br(htmlspecialchars(pageContent('iiqa', 'about', 'content', 'Institutional Information for Quality Assessment (IIQA) is a key prerequisite process for higher education institutions seeking NAAC accreditation. It certifies that the institution complies with regulatory norms, maintains affiliated university status, and is prepared for comprehensive quality assessment and grading.'))); ?></p>
                <p><?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> (PNS) College (<?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?> College Code: <?php echo htmlspecialchars($settings['college_code'] ?? '000'); ?> | AISHE CODE: <?php echo htmlspecialchars($settings['aishe_code'] ?? 'C-12345'); ?> | AICTE ID: <?php echo htmlspecialchars($settings['aicte_id'] ?? '1-11111111111'); ?>) stands committed to rigorous academic evaluation and continuous internal improvement, aligning our infrastructure, syllabus, and pedagogies with national quality benchmarks.</p>
            </div>
            <div class="iiqa-overview-card">
                <div class="quality-badge-icon"><i class="fa-solid fa-award"></i></div>
                <h3>Quality Assurance</h3>
                <p>We actively monitor educational standards, laboratory resources, student outcomes, and placement training to maintain a 100% compliant campus environment.</p>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: OVERVIEW SECTION ================= -->

<!-- ================= START: METRICS SECTION ================= -->
<section id="metrics" class="iiqa-section-content alt-bg">
    <div class="iiqa-container-box">
        <h2 class="iiqa-section-title"><?php echo htmlspecialchars(pageContent('iiqa', 'metrics', 'title', 'Key Institutional Metrics')); ?></h2>
        <p class="iiqa-section-subtitle"><?php echo htmlspecialchars(pageContent('iiqa', 'metrics', 'subtitle', 'Official demographic and operational metrics compiled for institutional compliance.')); ?></p>
        
        <div class="iiqa-metrics-grid">
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="metric-number"><?php echo htmlspecialchars($settings['year_of_establishment'] ?? '2025'); ?></div>
                <div class="metric-label">Year of Establishment</div>
            </div>
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-building-columns"></i></div>
                <div class="metric-number">AICTE</div>
                <div class="metric-label">Approved Regulatory Body<br><small style="font-size: 11.5px; color: #64748b; font-weight: 550; display: block; margin-top: 3px;">ID: <?php echo htmlspecialchars($settings['aicte_id'] ?? '1-11111111111'); ?></small></div>
            </div>
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="metric-number"><?php echo htmlspecialchars($settings['college_short_name'] ?? 'LFU'); ?></div>
                <div class="metric-label">Affiliated University<br><small style="font-size: 11.5px; color: #64748b; font-weight: 550; display: block; margin-top: 3px;">College Code: <?php echo htmlspecialchars($settings['college_code'] ?? '289'); ?></small></div>
            </div>
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-address-card"></i></div>
                <div class="metric-number" style="font-size: 24px; padding: 4px 0;"><?php echo htmlspecialchars($settings['aishe_code'] ?? 'C-12345'); ?></div>
                <div class="metric-label">AISHE Code</div>
            </div>
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-user-tie"></i></div>
                <div class="metric-number"><?php echo htmlspecialchars($settings['faculty_to_student_ratio'] ?? '1:15'); ?></div>
                <div class="metric-label">Faculty-to-Student Ratio</div>
            </div>
            <div class="iiqa-metric-card">
                <div class="metric-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                <div class="metric-number"><?php echo htmlspecialchars($settings['campus_area'] ?? '2+ Acres'); ?></div>
                <div class="metric-label">Campus Area</div>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: METRICS SECTION ================= -->

<!-- ================= START: DOCUMENTS SECTION ================= -->
<section id="documents" class="iiqa-section-content">
    <div class="iiqa-container-box">
        <h2 class="iiqa-section-title"><?php echo htmlspecialchars(pageContent('iiqa', 'downloads', 'title', 'Statutory Disclosures & Downloads')); ?></h2>
        <p class="iiqa-section-subtitle"><?php echo htmlspecialchars(pageContent('iiqa', 'downloads', 'subtitle', 'Click below to view or download official copies of approvals, affiliation certificates, and forms.')); ?></p>
        
        <div class="iiqa-docs-grid">
            <?php if (!empty($orderedGroupedDocuments)): ?>
                <?php foreach ($orderedGroupedDocuments as $category => $categoryGroup): ?>
                <?php $docs = $categoryGroup['docs'] ?? []; ?>
                <div class="iiqa-doc-category">
                    <h3>
                        <i class="<?php echo htmlspecialchars($categoryGroup['meta']['icon'] ?? 'fa-solid fa-folder'); ?>"></i>
                        <?php echo htmlspecialchars($category); ?>
                    </h3>
                    <div class="iiqa-doc-list">
                        <?php foreach ($docs as $doc): ?>
                        <div class="iiqa-doc-item">
                            <span class="doc-icon"><?php echo $doc['icon']; ?></span>
                            <div class="doc-details">
                                <h4><?php echo htmlspecialchars($doc['title']); ?></h4>
                                <p><?php echo htmlspecialchars($doc['description'] ?? ''); ?></p>
                            </div>
                            <a href="<?php echo asset($doc['file_path']); ?>" class="doc-dl-btn" target="_blank"><i class="fa-solid fa-download"></i></a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">No compliance documents available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- ================= END: DOCUMENTS SECTION ================= -->

<!-- ================= START: IQAC SECTION ================= -->
<section id="iqac" class="iiqa-section-content alt-bg">
    <div class="iiqa-container-box">
        <h2 class="iiqa-section-title"><?php echo htmlspecialchars(pageContent('iiqa', 'iqac', 'title', 'IQAC Committee')); ?></h2>
        <p class="iiqa-section-subtitle"><?php echo htmlspecialchars(pageContent('iiqa', 'iqac', 'subtitle', 'Internal Quality Assurance Cell monitoring institutional progress and standards.')); ?></p>
        
        <table class="bca-faculty-table" id="facultyTable" style="max-width: 900px; margin: 0 auto;">
            <thead>
                <tr>
                    <th style="width: 40%;">Member Name</th>
                    <th>Designation in IQAC</th>
                    <th>Institutional Role</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($iqacMembers)): ?>
                    <?php foreach ($iqacMembers as $member): ?>
                    <tr>
                        <td data-label="Member Name"><?php echo htmlspecialchars(strtoupper($member['name'])); ?></td>
                        <td data-label="Designation in IQAC"><?php echo htmlspecialchars($member['designation']); ?></td>
                        <td data-label="Institutional Role"><?php echo htmlspecialchars($member['institutional_role'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 20px;">No members added yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<!-- ================= END: IQAC SECTION ================= -->

<?php
require_once __DIR__ . '/includes/footer.php';
?>
