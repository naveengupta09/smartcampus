<?php
// Board page
require_once __DIR__ . '/config/config.php';

$page_title = "Committees";

try {
    $adc_members = $pdo->query("SELECT * FROM `board_members` WHERE `type` = 'adc' ORDER BY `order` ASC")->fetchAll();
    $arc_members = $pdo->query("SELECT * FROM `board_members` WHERE `type` = 'arc' ORDER BY `order` ASC")->fetchAll();
    $gsc_members = $pdo->query("SELECT * FROM `board_members` WHERE `type` = 'gsc' ORDER BY `order` ASC")->fetchAll();
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: BOARD HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('board', 'hero', 'subtitle', 'GOVERNING & WELFARE BODIES')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('board', 'hero', 'title', 'Institutional Boards')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('board', 'hero', 'content', 'Ensuring a secure, progressive, and completely equitable academic campus environment.')); ?></p>
        <div class="iiqa-links btoggle-wrapper">
            <a href="#discrimination" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-scale-balanced"></i>
                Anti-Discrimination Cell
            </a>
            <a href="#ragging" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-shield-halved"></i>
                Anti Ragging Committee
            </a>
            <a href="#gender" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-venus-mars"></i>
                Gender Sensitization Cell
            </a>
        </div>
    </div>
</div>
<!-- ================= END: BOARD HERO SECTION ================= -->

<div class="board-page-wrapper">

<!-- ================= START: ANTI DISCRIMINATION CELL SECTION ================= -->
<section id="discrimination" class="board-card">
    <div class="board-card-header">
        <div class="b-icon-box"><i class="fa-solid fa-scale-balanced"></i></div>
        <h2><?php echo htmlspecialchars(pageContent('board', 'adc', 'title', 'Anti-Discrimination Cell (ADC)')); ?></h2>
    </div>
    
    <div class="board-card-body">
        <h3 class="b-sub-title">About the Cell</h3>
        <p class="b-text">
            <?php echo nl2br(htmlspecialchars(pageContent('board', 'adc', 'content', 'The Anti-Discrimination Cell (ADC) of ' . ($settings['college_name'] ?? 'Letscraft Future College') . ' is established in accordance with UGC and NAAC guidelines to ensure a discrimination-free academic environment.'))); ?>
        </p>

        <div class="b-grid-container">
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-bullseye"></i> Objectives</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> To prevent discrimination in any form within the campus</li>
                    <li><i class="fa-solid fa-check"></i> To promote equality, diversity, and inclusiveness</li>
                    <li><i class="fa-solid fa-check"></i> To create awareness about constitutional rights</li>
                    <li><i class="fa-solid fa-check"></i> To address discrimination-related grievances</li>
                </ul>
            </div>
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-gears"></i> Functions</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> Monitoring discriminatory practices</li>
                    <li><i class="fa-solid fa-check"></i> Conducting awareness programmes</li>
                    <li><i class="fa-solid fa-check"></i> Encouraging reporting without fear</li>
                    <li><i class="fa-solid fa-check"></i> Recommending corrective measures</li>
                </ul>
            </div>
        </div>

        <h3 class="b-sub-title">Committee Members</h3>
        <div class="board-table-wrapper">
            <div style="overflow-x: auto;">
                <table class="bca-faculty-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Mobile No</th>
                            <th>Email ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($adc_members)): ?>
                            <?php foreach ($adc_members as $index => $member): ?>
                            <tr>
                                <td data-label="S.No"><?php echo $index + 1; ?></td>
                                <td data-label="Name"><?php echo htmlspecialchars($member['name']); ?></td>
                                <td data-label="Designation"><?php echo htmlspecialchars($member['designation']); ?></td>
                                <td data-label="Mobile No"><?php echo htmlspecialchars($member['mobile_no'] ?? '-'); ?></td>
                                <td data-label="Email ID"><?php echo htmlspecialchars($member['email_id'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">No members listed yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="b-contact-box">
            <div class="b-contact-info">
                <h4><i class="fa-solid fa-headset"></i> Complaint & Contact</h4>
                <p>Any student or staff member experiencing discrimination may report the issue to the Anti-Discrimination Cell.</p>
                <div class="b-contact-details">
                    <span><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($settings['email'] ?? 'letscraftfuture@gmail.com'); ?></span>
                    <span><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($settings['phone'] ?? '+91-9709059007'); ?></span>
                </div>
            </div>
            <div class="b-contact-action">
                <a href="<?php echo url('grievance'); ?>" class="b-action-btn">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: ANTI DISCRIMINATION CELL SECTION ================= -->

<!-- ================= START: ANTI RAGGING COMMITTEE SECTION ================= -->
<section id="ragging" class="board-card">
    <div class="board-card-header">
        <div class="b-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
        <h2><?php echo htmlspecialchars(pageContent('board', 'arc', 'title', 'Anti-Ragging Committee (ARC)')); ?></h2>
    </div>
    
    <div class="board-card-body">
        <h3 class="b-sub-title">About the Committee</h3>
        <p class="b-text">
            <?php echo nl2br(htmlspecialchars(pageContent('board', 'arc', 'content', 'The Anti-Ragging Committee of ' . ($settings['college_name'] ?? 'Letscraft Future College') . ' is constituted in accordance with the guidelines of the University Grants Commission (UGC) to prevent, prohibit, and eliminate the menace of ragging in all its forms.'))); ?>
        </p>

        <div class="b-grid-container">
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-bullseye"></i> Objectives</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> To prevent ragging in any form within the campus</li>
                    <li><i class="fa-solid fa-check"></i> To create awareness about the consequences of ragging</li>
                    <li><i class="fa-solid fa-check"></i> To ensure a safe and fear-free learning environment</li>
                    <li><i class="fa-solid fa-check"></i> To address complaints promptly and impartially</li>
                </ul>
            </div>
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-gears"></i> Functions</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> Monitoring and supervising anti-ragging measures on campus</li>
                    <li><i class="fa-solid fa-check"></i> Conducting awareness programmes and orientation sessions</li>
                    <li><i class="fa-solid fa-check"></i> Displaying anti-ragging notices and helpline information</li>
                    <li><i class="fa-solid fa-check"></i> Taking strict action against offenders as per UGC norms</li>
                </ul>
            </div>
        </div>

        <h3 class="b-sub-title">Committee Members</h3>
        <div class="board-table-wrapper">
            <div style="overflow-x: auto;">
                <table class="bca-faculty-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Mobile No</th>
                            <th>Email ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($arc_members)): ?>
                            <?php foreach ($arc_members as $index => $member): ?>
                            <tr>
                                <td data-label="S.No"><?php echo $index + 1; ?></td>
                                <td data-label="Name"><?php echo htmlspecialchars($member['name']); ?></td>
                                <td data-label="Designation"><?php echo htmlspecialchars($member['designation']); ?></td>
                                <td data-label="Mobile No"><?php echo htmlspecialchars($member['mobile_no'] ?? '-'); ?></td>
                                <td data-label="Email ID"><?php echo htmlspecialchars($member['email_id'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">No members listed yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="b-contact-box" style="border-left-color: #ef4444; background: #fef2f2;">
            <div class="b-contact-info">
                <h4 style="color: #991b1b;"><i class="fa-solid fa-headset"></i> Complaint & Helpline</h4>
                <p>Students facing any form of ragging are encouraged to report immediately. All complaints will be addressed confidentially.</p>
                <div class="b-contact-details">
                    <span style="color: #ef4444;"><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($settings['email'] ?? 'letscraftfuture@gmail.com'); ?></span>
                    <span style="color: #ef4444;"><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($settings['phone'] ?? '+91-9709059007'); ?></span>
                    <span style="color: #ef4444;"><i class="fa-solid fa-phone-volume"></i> UGC Helpline: 1800-180-5522</span>
                </div>
            </div>
            <div class="b-contact-action">
                <a href="<?php echo url('grievance'); ?>" class="b-action-btn" style="background: #ef4444; box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: ANTI RAGGING COMMITTEE SECTION ================= -->

<!-- ================= START: GENDER SENSITIZATION CELL SECTION ================= -->
<section id="gender" class="board-card">
    <div class="board-card-header">
        <div class="b-icon-box"><i class="fa-solid fa-venus-mars"></i></div>
        <h2><?php echo htmlspecialchars(pageContent('board', 'gsc', 'title', 'Gender Sensitization Cell (GSC)')); ?></h2>
    </div>
    
    <div class="board-card-body">
        <h3 class="b-sub-title">About the Cell</h3>
        <p class="b-text">
            <?php echo nl2br(htmlspecialchars(pageContent('board', 'gsc', 'content', 'The Gender Sensitization Cell (GSC) of ' . ($settings['college_name'] ?? 'Letscraft Future College') . ' is constituted in accordance with UGC and NAAC guidelines to promote gender equity and ensure a safe, inclusive, and discrimination-free academic environment.'))); ?>
        </p>

        <div class="b-grid-container">
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-bullseye"></i> Objectives</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> To promote gender equality and inclusive practices</li>
                    <li><i class="fa-solid fa-check"></i> To create awareness about gender sensitivity and legal provisions</li>
                    <li><i class="fa-solid fa-check"></i> To prevent gender-based discrimination and harassment</li>
                    <li><i class="fa-solid fa-check"></i> To ensure a safe and supportive campus environment</li>
                </ul>
            </div>
            <div class="b-grid-box">
                <h4 class="b-box-title"><i class="fa-solid fa-gears"></i> Functions</h4>
                <ul class="b-list">
                    <li><i class="fa-solid fa-check"></i> Organizing seminars, workshops, and awareness programmes</li>
                    <li><i class="fa-solid fa-check"></i> Conducting sensitization sessions for students and staff</li>
                    <li><i class="fa-solid fa-check"></i> Observing days related to gender equality and women empowerment</li>
                    <li><i class="fa-solid fa-check"></i> Supporting institutional mechanisms related to gender justice</li>
                </ul>
            </div>
        </div>

        <h3 class="b-sub-title">Committee Members</h3>
        <div class="board-table-wrapper">
            <div style="overflow-x: auto;">
                <table class="bca-faculty-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Mobile No</th>
                            <th>Email ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($gsc_members)): ?>
                            <?php foreach ($gsc_members as $index => $member): ?>
                            <tr>
                                <td data-label="S.No"><?php echo $index + 1; ?></td>
                                <td data-label="Name"><?php echo htmlspecialchars($member['name']); ?></td>
                                <td data-label="Designation"><?php echo htmlspecialchars($member['designation']); ?></td>
                                <td data-label="Mobile No"><?php echo htmlspecialchars($member['mobile_no'] ?? '-'); ?></td>
                                <td data-label="Email ID"><?php echo htmlspecialchars($member['email_id'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">No members listed yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="b-contact-box" style="border-left-color: #8b5cf6; background: #f5f3ff;">
            <div class="b-contact-info">
                <h4 style="color: #5b21b6;"><i class="fa-solid fa-headset"></i> Complaint & Contact</h4>
                <p>Any student or staff member facing gender-related issues may approach the Gender Sensitization Cell. Complaints will be handled with strict confidentiality.</p>
                <div class="b-contact-details">
                    <span style="color: #8b5cf6;"><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($settings['email'] ?? 'letscraftfuture@gmail.com'); ?></span>
                    <span style="color: #8b5cf6;"><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($settings['phone'] ?? '+91-9709059007'); ?></span>
                </div>
            </div>
            <div class="b-contact-action">
                <a href="<?php echo url('grievance'); ?>" class="b-action-btn" style="background: #8b5cf6; box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- ================= END: GENDER SENSITIZATION CELL SECTION ================= -->

</div> <!-- End of board-page-wrapper -->

<?php
ob_start();
?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tableObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    entry.target.classList.add('show');
                }
            });
        });
        document.querySelectorAll('.bca-faculty-table tbody tr').forEach(tr => tableObserver.observe(tr));

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    entry.target.classList.add('active');
                }
            });
        });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Committees Interactive Tab Toggling & Smooth Scrolling logic
        const tabs = document.querySelectorAll(".btoggle-btn");
        const sections = document.querySelectorAll(".board-card");

        function showTab(tabId) {
            tabs.forEach(tab => {
                if (tab.getAttribute("href") === tabId) {
                    tab.classList.add("active");
                } else {
                    tab.classList.remove("active");
                }
            });

            sections.forEach(section => {
                const id = "#" + section.getAttribute("id");
                if (id === tabId) {
                    section.style.display = "block";
                    section.offsetHeight; // trigger reflow
                    section.classList.add("fade-in");
                } else {
                    section.style.display = "none";
                    section.classList.remove("fade-in");
                }
            });
        }

        function scrollToSection(selector) {
            const element = document.querySelector(selector);
            if (!element) return;

            element.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }

        // Intercept all links targeting the committee hashes on the current page
        document.querySelectorAll('a[href*="#discrimination"], a[href*="#ragging"], a[href*="#gender"]').forEach(link => {
            link.addEventListener("click", function(e) {
                const href = this.getAttribute("href");
                const hashIndex = href.indexOf("#");
                if (hashIndex !== -1) {
                    const tabId = href.substring(hashIndex);
                    if (document.querySelector(tabId)) {
                        e.preventDefault();
                        showTab(tabId);
                        history.pushState(null, null, tabId);
                        
                        // Wait a tiny bit for display logic to complete, then scroll
                        setTimeout(() => {
                            scrollToSection(tabId);
                        }, 50);
                    }
                }
            });
        });

        // Handle browser hashchange navigation (back/forward history or hash updates)
        window.addEventListener("hashchange", function() {
            const currentHash = window.location.hash;
            if (currentHash && document.querySelector(currentHash)) {
                showTab(currentHash);
                scrollToSection(currentHash);
            }
        });

        // Initialize view based on URL hash or default to Anti-Discrimination Cell
        let initialTab = window.location.hash;
        if (initialTab && document.querySelector(initialTab)) {
            showTab(initialTab);
            // Smooth scroll to the target section after a small timeout to let page render
            setTimeout(() => {
                scrollToSection(initialTab);
            }, 350);
        } else {
            showTab("#discrimination");
        }
    });
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
