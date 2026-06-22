<?php
// Page Sections Management
$page_title = 'Page Sections';
require_once __DIR__ . '/auth.php';

// Define the static list of sections per page with label and list of fields to expose
$pages_config = [
    'home' => [
        'title' => 'Home Page',
        'sections' => [
            'about' => [
                'label' => 'About Us Section',
                'fields' => ['title', 'content', 'image', 'button_text', 'button_link'],
                'defaults' => [
                    'title' => 'Learning Begins With Us',
                    'content' => 'We offer supportive and inspirational environments for students passionate about building careers in computer-related fields.',
                    'button_text' => 'Know More',
                    'button_link' => '#about'
                ]
            ],
            'courses_header' => [
                'label' => 'Courses Header Banner',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Premium IT & Management Programs',
                    'subtitle' => 'Affiliated to Aryabhatta Knowledge University | Approved by AICTE'
                ]
            ],
            'roadmap' => [
                'label' => 'Student Journey Roadmap Header',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Student Journey Roadmap',
                    'subtitle' => 'Path to Excellence'
                ]
            ],
            'why_choose' => [
                'label' => 'Why Choose Us Header',
                'fields' => ['title'],
                'defaults' => [
                    'title' => 'Why Choose Letscraft Future College'
                ]
            ],
            'lms' => [
                'label' => 'LMS Features Section',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Top IT & Management College in Begusarai, Bihar',
                    'subtitle' => 'Here is why we are the best!',
                    'content' => 'Quality education aur modern facilities ke saath ek unique institute.'
                ]
            ]
        ]
    ],
    'about' => [
        'title' => 'About Us Page',
        'sections' => [
            'hero' => [
                'label' => 'About Hero Banner',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'About Us',
                    'subtitle' => 'WHO WE ARE'
                ]
            ],
            'intro' => [
                'label' => 'History Intro Paragraph',
                'fields' => ['title', 'content'],
                'defaults' => [
                    'title' => 'Letscraft Future College (College Code: 289)',
                    'content' => 'We offer supportive and inspirational environments for students passionate about building careers in computer-related fields. This degree, enriched with strong practical exposure, lays a solid foundation for careers in Computer Applications, Information Technology (IT), and IT-enabled services.'
                ]
            ]
        ]
    ],
    'academic' => [
        'title' => 'Academics Page',
        'sections' => [
            'hero' => [
                'label' => 'Academics Hero Banner',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Academic Excellence',
                    'subtitle' => 'PSF ACADEMIC PORTAL',
                    'content' => 'Comprehensive curriculum, modern methodologies, and experienced faculty designed to shape future IT professionals.'
                ]
            ],
            'curriculum' => [
                'label' => 'Curriculum Overview Header',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Core Curriculum (BCA)',
                    'subtitle' => 'A state-of-the-art syllabus blending core computer theories with advanced applications.'
                ]
            ],
            'methodology' => [
                'label' => 'Teaching Methodology Header',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Teaching Methodology',
                    'subtitle' => 'How we transform students into industry-ready software engineers through holistic education.'
                ]
            ],
            'faculty' => [
                'label' => 'Faculty Directory Header',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Our Faculty Directory',
                    'subtitle' => 'Meet our qualified, passionate teachers committed to guiding you at every step of your BCA journey.'
                ]
            ],
            'policies' => [
                'label' => 'Academic Policies Header',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Academic Policies & Rules',
                    'subtitle' => 'Essential rules and guidelines that govern academic life and evaluation.'
                ]
            ]
        ]
    ],
    'bca' => [
        'title' => 'BCA Program Page',
        'sections' => [
            'hero' => [
                'label' => 'BCA Hero Banner',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Bachelor of Computer Applications',
                    'subtitle' => 'OUR COURSES > BCA',
                    'content' => 'Best BCA Computer Course with Practical Coding Labs & Industry Internships.'
                ]
            ],
            'intro' => [
                'label' => 'BCA Overview Info',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Best BCA College in Bihar',
                    'subtitle' => 'BCA Admission active for new batch.'
                ]
            ]
        ]
    ],
    'bba' => [
        'title' => 'BBA Program Page',
        'sections' => [
            'hero' => [
                'label' => 'BBA Hero Banner',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Bachelor of Business Administration',
                    'subtitle' => 'OUR COURSES > BBA',
                    'content' => 'Best BBA Management Course with Corporate Exposure & Placement Drives.'
                ]
            ],
            'intro' => [
                'label' => 'BBA Overview Info',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Best BBA College inBegusarai',
                    'subtitle' => 'BBA Admission open for new batch.'
                ]
            ]
        ]
    ],
    'mca' => [
        'title' => 'MCA Program Page',
        'sections' => [
            'hero' => [
                'label' => 'MCA Hero Banner',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Master of Computer Applications',
                    'subtitle' => 'OUR COURSES > MCA',
                    'content' => 'Advanced Post Graduate Professional Degree for Future Tech Leaders.'
                ]
            ],
            'intro' => [
                'label' => 'MCA Overview Info',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Top PG MCA College in Region',
                    'subtitle' => 'Advance your career with PG Computer Applications.'
                ]
            ]
        ]
    ],
    'mba' => [
        'title' => 'MBA Program Page',
        'sections' => [
            'hero' => [
                'label' => 'MBA Hero Banner',
                'fields' => ['title', 'subtitle', 'content'],
                'defaults' => [
                    'title' => 'Master of Business Administration',
                    'subtitle' => 'OUR COURSES > MBA',
                    'content' => 'Premium Post Graduate Management Degree to Accelerate Corporate Growth.'
                ]
            ],
            'intro' => [
                'label' => 'MBA Overview Info',
                'fields' => ['title', 'subtitle'],
                'defaults' => [
                    'title' => 'Top PG MBA College in Begusarai',
                    'subtitle' => 'Accelerate your professional growth.'
                ]
            ]
        ]
    ]
];

// Active page tab selection
$active_page = $_GET['page_tab'] ?? 'home';
if (!isset($pages_config[$active_page])) {
    $active_page = 'home';
}

$page_def = $pages_config[$active_page];

// Handle Section updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['section_key'])) {
    $section_key = $_POST['section_key'];
    
    if (isset($page_def['sections'][$section_key])) {
        $sec_config = $page_def['sections'][$section_key];
        
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $button_text = trim($_POST['button_text'] ?? '');
        $button_link = trim($_POST['button_link'] ?? '');
        
        try {
            // Find existing row
            $stmt = $pdo->prepare("SELECT * FROM `page_sections` WHERE `page` = ? AND `section_key` = ? LIMIT 1");
            $stmt->execute([$active_page, $section_key]);
            $existing = $stmt->fetch();
            
            $image_path = $existing['image'] ?? '';

            if (isset($_POST['remove_image']) && $_POST['remove_image'] === '1' && !(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK)) {
                if (!empty($image_path) && is_file(BASE_PATH . '/' . $image_path)) {
                    @unlink(BASE_PATH . '/' . $image_path);
                }
                $image_path = '';
            }
            
            // File Upload handler
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = BASE_PATH . '/uploads/sections';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_tmp = $_FILES['image']['tmp_name'];
                $file_name = time() . '_' . $active_page . '_' . $section_key . '_' . basename($_FILES['image']['name']);
                $target_file = $upload_dir . '/' . $file_name;
                $relative_path = 'uploads/sections/' . $file_name;
                
                if (move_uploaded_file($file_tmp, $target_file)) {
                    // Delete old file
                    if (!empty($image_path) && is_file(BASE_PATH . '/' . $image_path)) {
                        @unlink(BASE_PATH . '/' . $image_path);
                    }
                    $image_path = $relative_path;
                }
            }
            
            if ($existing) {
                // Update
                $stmt_upd = $pdo->prepare("UPDATE `page_sections` SET `title` = ?, `subtitle` = ?, `content` = ?, `button_text` = ?, `button_link` = ?, `image` = ?, `updated_at` = NOW() WHERE `id` = ?");
                $stmt_upd->execute([$title, $subtitle, $content, $button_text, $button_link, $image_path, $existing['id']]);
            } else {
                // Insert
                $stmt_ins = $pdo->prepare("INSERT INTO `page_sections` (`page`, `section_key`, `label`, `title`, `subtitle`, `content`, `button_text`, `button_link`, `image`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
                $stmt_ins->execute([$active_page, $section_key, $sec_config['label'], $title, $subtitle, $content, $button_text, $button_link, $image_path]);
            }
            
            $_SESSION['success_message'] = "Section '{$sec_config['label']}' updated successfully!";
            header("Location: " . url("admin/page-sections.php?page_tab=$active_page"));
            exit;
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Failed to save section data: " . $e->getMessage();
        }
    }
}

// Load all existing sections of this page from DB
$db_sections = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM `page_sections` WHERE `page` = ?");
    $stmt->execute([$active_page]);
    while ($row = $stmt->fetch()) {
        $db_sections[$row['section_key']] = $row;
    }
} catch (Exception $e) {}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Page Sections</h2>
        <p class="text-sm text-slate-500 mt-1">Modify promotional banners, headlines, paragraph details, and CTA links of pages dynamically.</p>
    </div>

    <!-- Page Selection Tabs -->
    <div class="flex flex-wrap border-b border-slate-200 bg-slate-50/50 rounded-xl overflow-hidden shadow-sm">
        <?php foreach ($pages_config as $tab_key => $tab_def): ?>
            <a href="<?php echo url("admin/page-sections.php?page_tab=$tab_key"); ?>" class="px-5 py-4 text-sm font-semibold transition-all border-b-2 <?php echo $active_page === $tab_key ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'; ?>">
                <?php echo htmlspecialchars($tab_def['title']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Display Form Sections -->
    <div class="space-y-8">
        <?php foreach ($page_def['sections'] as $sec_key => $sec_def): ?>
            <?php 
            $vals = $db_sections[$sec_key] ?? [];
            $defaults = $sec_def['defaults'] ?? [];
            ?>
            <div class="glass-panel p-6 md:p-8 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="font-bold text-slate-800 text-base flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <?php echo htmlspecialchars($sec_def['label']); ?>
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400 font-mono uppercase bg-slate-100 px-2 py-0.5 rounded"><?php echo $active_page; ?>.<?php echo $sec_key; ?></span>
                </div>

                <form action="<?php echo url("admin/page-sections.php?page_tab=$active_page"); ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <input type="hidden" name="section_key" value="<?php echo $sec_key; ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Title Field -->
                        <?php if (in_array('title', $sec_def['fields'])): ?>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Headline Title</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($vals['title'] ?? $defaults['title'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                        <?php endif; ?>

                        <!-- Subtitle Field -->
                        <?php if (in_array('subtitle', $sec_def['fields'])): ?>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Subtitle / Tagline</label>
                                <input type="text" name="subtitle" value="<?php echo htmlspecialchars($vals['subtitle'] ?? $defaults['subtitle'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                        <?php endif; ?>

                        <!-- Content Description Field -->
                        <?php if (in_array('content', $sec_def['fields'])): ?>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Paragraph Content Description</label>
                                <textarea name="content" rows="4" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($vals['content'] ?? $defaults['content'] ?? ''); ?></textarea>
                            </div>
                        <?php endif; ?>

                        <!-- Button Text -->
                        <?php if (in_array('button_text', $sec_def['fields'])): ?>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Button Action Text</label>
                                <input type="text" name="button_text" value="<?php echo htmlspecialchars($vals['button_text'] ?? $defaults['button_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                        <?php endif; ?>

                        <!-- Button Link -->
                        <?php if (in_array('button_link', $sec_def['fields'])): ?>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Button Link URL / Slug</label>
                                <input type="text" name="button_link" value="<?php echo htmlspecialchars($vals['button_link'] ?? $defaults['button_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                        <?php endif; ?>

                        <!-- Image File Upload -->
                        <?php if (in_array('image', $sec_def['fields'])): ?>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Section Picture / Banner</label>
                                <input type="file" name="image" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                
                                <?php if (!empty($vals['image'])): ?>
                                    <div class="mt-4 p-2 bg-slate-50 rounded border border-slate-200 flex items-center gap-3 w-fit">
                                        <img src="<?php echo asset($vals['image']); ?>" class="h-16 object-contain rounded">
                                        <div>
                                            <span class="block text-[10px] text-slate-400">Current Section Image</span>
                                            <label class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-red-600 cursor-pointer">
                                                <input type="checkbox" name="remove_image" value="1" class="rounded border-red-300">
                                                Remove uploaded file
                                            </label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex justify-end pt-3">
                        <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                            <i class="fa-solid fa-save mr-1.5"></i> Update Section '<?php echo htmlspecialchars($sec_def['label']); ?>'
                        </button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
