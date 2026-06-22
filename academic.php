<?php
// Academic page
require_once __DIR__ . '/config/config.php';

$page_title = "Academics";

try {
    $syllabi = $pdo->query("SELECT * FROM `academic_contents` WHERE `type` = 'syllabus' ORDER BY `order` ASC")->fetchAll();
    $methodologies = $pdo->query("SELECT * FROM `academic_contents` WHERE `type` = 'methodology' ORDER BY `order` ASC")->fetchAll();
    $policies = $pdo->query("SELECT * FROM `academic_contents` WHERE `type` = 'policy' ORDER BY `order` ASC")->fetchAll();
    $downloads = $pdo->query("SELECT * FROM `academic_contents` WHERE `type` = 'download' ORDER BY `order` ASC")->fetchAll();
    
    $faculties = $pdo->query("SELECT * FROM `faculties` ORDER BY 
        CASE
            WHEN designation = 'Principal' THEN 1
            WHEN designation = 'Principal/HOD' THEN 2
            WHEN designation = 'Assistant Professor' THEN 3
            WHEN designation = 'Associate Professor' THEN 4
            ELSE 5
        END ASC, `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: ACADEMIC HERO SECTION ================= -->
<div class="academic-hero-section">
    <div class="academic-hero-content">
        <span class="academic-tagline"><?php echo htmlspecialchars(pageContent('academic', 'hero', 'subtitle', 'PSF ACADEMIC PORTAL')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('academic', 'hero', 'title', 'Academic Excellence')); ?></h1>
        <p class="academic-subtext"><?php echo htmlspecialchars(pageContent('academic', 'hero', 'content', 'Comprehensive curriculum, modern methodologies, and experienced faculty designed to shape future IT professionals.')); ?></p>
        <div class="academic-links">
            <a href="#syllabus" class="academic-link-btn"><i class="fa-solid fa-book"></i> Syllabus</a>
            <a href="#methodology" class="academic-link-btn"><i class="fa-solid fa-chalkboard-user"></i> Methodology</a>
            <a href="#faculty" class="academic-link-btn"><i class="fa-solid fa-users"></i> Faculty</a>
            <a href="#policies" class="academic-link-btn"><i class="fa-solid fa-circle-info"></i> Policies</a>
        </div>
    </div>
</div>
<!-- ================= END: ACADEMIC HERO SECTION ================= -->

<!-- ================= START: SYLLABUS SECTION ================= -->
<section id="syllabus" class="academic-section-content">
    <div class="academic-container-box">
        <h2 class="academic-section-title"><?php echo htmlspecialchars(pageContent('academic', 'curriculum', 'title', 'Core Curriculum')); ?></h2>
        <p class="academic-section-subtitle"><?php echo htmlspecialchars(pageContent('academic', 'curriculum', 'subtitle', 'A state-of-the-art syllabus affiliated with ' . ($settings['university_short_name'] ?? 'LFU') . ', ' . ($settings['university_location'] ?? 'Patna') . ', blending core academic theories with advanced applications across IT & Management.')); ?></p>
        
        <div class="syllabus-grid">
            <?php foreach ($syllabi as $item): ?>
            <div class="syllabus-card">
                <div class="syllabus-icon"><i class="<?php echo htmlspecialchars($item['icon'] ?? 'fa-solid fa-book'); ?>"></i></div>
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- ================= END: SYLLABUS SECTION ================= -->

<!-- ================= START: METHODOLOGY SECTION ================= -->
<section id="methodology" class="academic-section-content alt-bg">
    <div class="academic-container-box">
        <h2 class="academic-section-title"><?php echo htmlspecialchars(pageContent('academic', 'methodology', 'title', 'Teaching Methodology')); ?></h2>
        <p class="academic-section-subtitle"><?php echo htmlspecialchars(pageContent('academic', 'methodology', 'subtitle', 'How we transform students into industry-ready software engineers through holistic education.')); ?></p>
        
        <div class="methodology-grid">
            <?php foreach ($methodologies as $item): ?>
            <div class="methodology-card">
                <div class="method-badge"><?php echo htmlspecialchars($item['icon'] ?? ''); ?></div>
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- ================= END: METHODOLOGY SECTION ================= -->

<!-- ================= START: FACULTY SECTION ================= -->
<section id="faculty" class="bca-faculty-section">
    <div class="bca-faculty-container">
        <h2 class="bca-faculty-title" style="margin-bottom: 5px;"><?php echo htmlspecialchars(pageContent('academic', 'faculty', 'title', 'Our Faculty Directory')); ?></h2>
        <p class="academic-section-subtitle" style="margin-bottom: 25px;"><?php echo htmlspecialchars(pageContent('academic', 'faculty', 'subtitle', 'Meet our qualified, passionate teachers committed to guiding you at every step of your BCA journey.')); ?></p>

        <!-- SEARCH -->
        <div class="bca-search-box">
            <input type="text" id="facultySearch" placeholder="Search Faculty...">
        </div>

        <!-- TABLE -->
        <table class="bca-faculty-table" id="facultyTable">
            <thead>
                <tr>
                    <th>Faculty Name</th>
                    <th>Designation</th>
                    <th>Programme</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($faculties as $faculty): ?>
                    <tr>
                        <td data-label="Faculty Name"><?php echo htmlspecialchars($faculty['name']); ?></td>
                        <td data-label="Designation"><?php echo htmlspecialchars($faculty['designation']); ?></td>
                        <td data-label="Programme"><?php echo htmlspecialchars($faculty['department']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<!-- ================= END: FACULTY SECTION ================= -->

<!-- ================= START: POLICIES SECTION ================= -->
<section id="policies" class="academic-section-content alt-bg">
    <div class="academic-container-box">
        <h2 class="academic-section-title"><?php echo htmlspecialchars(pageContent('academic', 'policies', 'title', 'Academic Policies & Rules')); ?></h2>
        <p class="academic-section-subtitle"><?php echo htmlspecialchars(pageContent('academic', 'policies', 'subtitle', 'Essential rules and guidelines that govern academic life and evaluation at ' . ($settings['college_name'] ?? 'Letscraft Future College') . '.')); ?></p>
        
        <div class="policies-grid">
            <?php foreach ($policies as $item): ?>
            <div class="policy-card">
                <div class="policy-header">
                    <span class="policy-icon"><i class="<?php echo htmlspecialchars($item['icon'] ?? 'fa-solid fa-circle-info'); ?>"></i></span>
                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                </div>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Quick Downloads -->
        <div class="academic-downloads">
            <h3>Academic Resources Download Center</h3>
            <div class="download-buttons">
                <?php foreach ($downloads as $item): ?>
                <a href="<?php echo $item['file_path'] ? asset($item['file_path']) : '#'; ?>" <?php echo $item['file_path'] ? 'target="_blank"' : ''; ?> class="download-btn"><i class="<?php echo htmlspecialchars($item['icon'] ?? 'fa-solid fa-file-pdf'); ?>"></i> <?php echo htmlspecialchars($item['title']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: POLICIES SECTION ================= -->

<?php
ob_start();
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("facultySearch");
    const table = document.getElementById("facultyTable");
    
    if (searchInput && table) {
        const rows = table.querySelectorAll("tbody tr");
        
        searchInput.addEventListener("input", function() {
            const query = searchInput.value.toLowerCase().trim();
            
            rows.forEach(row => {
                const name = row.cells[0].textContent.toLowerCase();
                const designation = row.cells[1].textContent.toLowerCase();
                const department = row.cells[2].textContent.toLowerCase();
                
                if (name.includes(query) || designation.includes(query) || department.includes(query)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
