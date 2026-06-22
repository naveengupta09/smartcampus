<?php
// Global Settings
$page_title = 'Global Settings';
require_once __DIR__ . '/auth.php';

$active_tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'profile';
$allowed_tabs = ['profile', 'contact', 'smtp', 'design', 'toggles', 'panel', 'crm'];
if (!in_array($active_tab, $allowed_tabs)) {
    $active_tab = 'profile';
}
$isSuperAdmin = adminIsSuperAdmin();
$superAdminOnlySettingKeys = ['footer_powered_by_text', 'footer_powered_by_link'];

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Prepare query
        $stmt = $pdo->prepare("INSERT INTO `settings` (`key`, `value`, `updated_at`) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE `value` = ?, `updated_at` = NOW()");
        
        // Loop through POST values (excluding files and submit action)
        foreach ($_POST as $key => $val) {
            if ($key === 'submit') continue;
            if ($key === 'remove_file') continue;
            if ($key === 'active_tab') continue;
            if (!$isSuperAdmin && in_array($key, $superAdminOnlySettingKeys, true)) continue;
            // Trim inputs
            $val = is_array($val) ? json_encode($val) : trim($val);
            $stmt->execute([$key, $val, $val]);
        }
        
        // Handle File Uploads (Logos)
        $file_fields = ['header_logo', 'footer_logo', 'college_square_logo', 'admin_login_background_image', 'seo_og_image'];
        $upload_dir = BASE_PATH . '/uploads/settings';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $removeFiles = isset($_POST['remove_file']) && is_array($_POST['remove_file']) ? $_POST['remove_file'] : [];
        foreach ($file_fields as $field) {
            $hasNewUpload = isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK;
            if (!$hasNewUpload && isset($removeFiles[$field]) && (string)$removeFiles[$field] === '1') {
                if (!empty($settings[$field]) && is_file(BASE_PATH . '/' . $settings[$field])) {
                    @unlink(BASE_PATH . '/' . $settings[$field]);
                }
                $stmt->execute([$field, '', '']);
                $settings[$field] = '';
            }
        }
        
        foreach ($file_fields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES[$field]['tmp_name'];
                $file_name = time() . '_' . $field . '_' . basename($_FILES[$field]['name']);
                $relative_path = 'uploads/settings/' . $file_name;
                $target_file = $upload_dir . '/' . $file_name;
                
                if (move_uploaded_file($file_tmp, $target_file)) {
                    // Delete old file if exists
                    if (!empty($settings[$field]) && is_file(BASE_PATH . '/' . $settings[$field])) {
                        @unlink(BASE_PATH . '/' . $settings[$field]);
                    }
                    // Save to DB
                    $stmt->execute([$field, $relative_path, $relative_path]);
                    // Update current in-memory settings variable
                    $settings[$field] = $relative_path;
                }
            }
        }
        
        $pdo->commit();
        
        // Reload settings into global $settings array
        $stmt_reload = $pdo->query("SELECT `key`, `value` FROM `settings`");
        while ($row = $stmt_reload->fetch()) {
            $settings[$row['key']] = $row['value'];
        }
        
        $_SESSION['success_message'] = "Global settings updated successfully!";
        
        // Redirect to prevent form resubmission
        $redirectTab = isset($_POST['active_tab']) && in_array($_POST['active_tab'], $allowed_tabs, true) ? $_POST['active_tab'] : $active_tab;
        header('Location: ' . url('admin/settings.php?tab=' . urlencode($redirectTab)));
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Failed to save settings: " . $e->getMessage();
    }
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6" x-data="{ tab: '<?php echo htmlspecialchars($active_tab); ?>' }">
    
    <!-- Header Page title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Global Website Settings</h2>
            <p class="text-sm text-slate-500 mt-1">Configure your institution's profile, SMTP mail server, logos, social networks, and navigation toggles.</p>
        </div>
    </div>

    <!-- Main settings area -->
    <div class="glass-panel overflow-hidden">
        <!-- Tabs Nav -->
        <div class="flex flex-wrap border-b border-slate-200 bg-slate-50/50">
            <button @click="tab = 'profile'" :class="tab === 'profile' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-graduation-cap mr-2"></i> Institution Profile
            </button>
            <button @click="tab = 'contact'" :class="tab === 'contact' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-address-book mr-2"></i> Contacts & Socials
            </button>
            <button @click="tab = 'smtp'" :class="tab === 'smtp' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-server mr-2"></i> SMTP Settings
            </button>
            <button @click="tab = 'design'" :class="tab === 'design' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-object-group mr-2"></i> Header & Footer
            </button>
            <button @click="tab = 'toggles'" :class="tab === 'toggles' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-toggle-on mr-2"></i> Frontend Toggles
            </button>
            <button @click="tab = 'panel'" :class="tab === 'panel' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-palette mr-2"></i> Panel Settings
            </button>
            <button @click="tab = 'crm'" :class="tab === 'crm' ? 'border-blue-600 text-blue-600 bg-white font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-100/50'" class="px-5 py-4 border-b-2 text-sm font-semibold transition-all focus:outline-none">
                <i class="fa-solid fa-satellite-dish mr-2"></i> CRM Sync Config
            </button>
        </div>

        <!-- Form container -->
        <form action="<?php echo url('admin/settings.php'); ?>" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            <input type="hidden" name="active_tab" :value="tab">
            
            <!-- 1. Institution Profile Tab -->
            <div x-show="tab === 'profile'" class="space-y-6">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">College Identity</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">College Full Name</label>
                        <input type="text" name="college_name" value="<?php echo htmlspecialchars($settings['college_name'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">College Short Name</label>
                        <input type="text" name="college_short_name" value="<?php echo htmlspecialchars($settings['college_short_name'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">College Code</label>
                        <input type="text" name="college_code" value="<?php echo htmlspecialchars($settings['college_code'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">AISHE Code</label>
                        <input type="text" name="aishe_code" value="<?php echo htmlspecialchars($settings['aishe_code'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">AICTE ID</label>
                        <input type="text" name="aicte_id" value="<?php echo htmlspecialchars($settings['aicte_id'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Year of Establishment</label>
                        <input type="number" name="year_of_establishment" value="<?php echo htmlspecialchars($settings['year_of_establishment'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Affiliation & Accreditation</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Affiliated University Name</label>
                        <input type="text" name="university_name" value="<?php echo htmlspecialchars($settings['university_name'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">University Short Name</label>
                        <input type="text" name="university_short_name" value="<?php echo htmlspecialchars($settings['university_short_name'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">University Location / City</label>
                        <input type="text" name="university_location" value="<?php echo htmlspecialchars($settings['university_location'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Office Timings</label>
                        <input type="text" name="office_timings" value="<?php echo htmlspecialchars($settings['office_timings'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Campus Metrics</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Faculty to Student Ratio</label>
                        <input type="text" name="faculty_to_student_ratio" value="<?php echo htmlspecialchars($settings['faculty_to_student_ratio'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Campus Area Size</label>
                        <input type="text" name="campus_area" value="<?php echo htmlspecialchars($settings['campus_area'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">College Location / Region</label>
                        <input type="text" name="college_location" value="<?php echo htmlspecialchars($settings['college_location'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">SEO & Browser Title Bar Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Browser Tab Title (Site Meta Title)</label>
                        <input type="text" name="site_meta_title" value="<?php echo htmlspecialchars($settings['site_meta_title'] ?? ''); ?>" placeholder="e.g. Best BCA, BBA, MCA & MBA College in Begusarai" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">This text appears in the browser tab title bar for the website homepage.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Site Meta Description</label>
                        <textarea name="site_meta_description" rows="2" placeholder="Enter SEO description..." class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['site_meta_description'] ?? ''); ?></textarea>
                        <p class="text-xs text-slate-400 mt-1">Search engines use this snippet for search result listings.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Social Share Image (OG Image)</label>
                        <input type="file" name="seo_og_image" accept="image/*" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">Recommended size: 1200 x 630 px. Used by WhatsApp, Facebook, LinkedIn and Twitter previews.</p>
                        <?php if (!empty($settings['seo_og_image'])): ?>
                            <div class="mt-3 flex items-center gap-3">
                                <img src="<?php echo asset($settings['seo_og_image']); ?>" alt="Current OG image" class="h-16 w-28 object-cover rounded-lg border border-slate-200">
                                <label class="inline-flex items-center gap-2 text-xs font-bold text-red-600">
                                    <input type="checkbox" name="remove_file[seo_og_image]" value="1" class="rounded border-slate-300">
                                    Remove image
                                </label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- 2. Contacts & Socials Tab -->
            <div x-show="tab === 'contact'" class="space-y-6" style="display: none;">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Primary Contact Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Official Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Official Phone 1</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Official Phone 2 (Optional)</label>
                        <input type="text" name="phone_2" value="<?php echo htmlspecialchars($settings['phone_2'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Website URL (Footer / Contact Page)</label>
                        <input type="url" name="website_url" value="<?php echo htmlspecialchars($settings['website_url'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Complete Postal Address</label>
                    <textarea name="address" rows="3" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Google Map Embed Link (URL Only)</label>
                    <input type="text" name="map_embed_link" value="<?php echo htmlspecialchars($settings['map_embed_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    <p class="text-xs text-slate-400 mt-1">Copy the 'src' attribute inside Google Maps iframe embed code.</p>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Social Media Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2"><i class="fa-brands fa-facebook text-blue-600 mr-1.5"></i> Facebook URL</label>
                        <input type="url" name="facebook_url" value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2"><i class="fa-brands fa-twitter text-blue-400 mr-1.5"></i> Twitter URL</label>
                        <input type="url" name="twitter_url" value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2"><i class="fa-brands fa-instagram text-pink-600 mr-1.5"></i> Instagram URL</label>
                        <input type="url" name="instagram_url" value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2"><i class="fa-brands fa-youtube text-red-600 mr-1.5"></i> YouTube URL</label>
                        <input type="url" name="youtube_url" value="<?php echo htmlspecialchars($settings['youtube_url'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Cloudflare Turnstile Captcha</h3>
                <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-xs flex gap-3 leading-relaxed">
                    <i class="fa-solid fa-shield-halved text-base mt-0.5"></i>
                    <div>
                        Create a Turnstile widget in Cloudflare, then paste the site key and secret key here. Captcha appears on Contact and Grievance forms only when enabled and both keys are saved.
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Enable Captcha</label>
                        <select name="turnstile_enabled" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            <option value="0" <?php echo ($settings['turnstile_enabled'] ?? '0') !== '1' ? 'selected' : ''; ?>>Disabled</option>
                            <option value="1" <?php echo ($settings['turnstile_enabled'] ?? '0') === '1' ? 'selected' : ''; ?>>Enabled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Turnstile Site Key</label>
                        <input type="text" name="turnstile_site_key" value="<?php echo htmlspecialchars($settings['turnstile_site_key'] ?? ''); ?>" placeholder="0x4AAAA..." class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Turnstile Secret Key</label>
                        <input type="password" name="turnstile_secret_key" value="<?php echo htmlspecialchars($settings['turnstile_secret_key'] ?? ''); ?>" placeholder="0x4AAAA..." class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>
            </div>

            <!-- 3. SMTP settings Tab -->
            <div x-show="tab === 'smtp'" class="space-y-6" style="display: none;">
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex gap-3 leading-relaxed">
                    <i class="fa-solid fa-circle-info text-base mt-0.5"></i>
                    <div>
                        <strong>How it works:</strong> The website utilizes dynamic SMTP to deliver contact form and grievance registration emails. If the SMTP fields are left empty, the server will fallback to PHP's native <code>mail()</code> utility.
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">SMTP Server Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SMTP Host</label>
                        <input type="text" name="smtp_host" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>" placeholder="e.g. smtp.gmail.com" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SMTP Port</label>
                        <input type="number" name="smtp_port" value="<?php echo htmlspecialchars($settings['smtp_port'] ?? ''); ?>" placeholder="e.g. 587" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SMTP Encryption</label>
                        <select name="smtp_encryption" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            <option value="" <?php echo ($settings['smtp_encryption'] ?? '') === '' ? 'selected' : ''; ?>>None (Plaintext)</option>
                            <option value="tls" <?php echo ($settings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                            <option value="ssl" <?php echo ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SMTP Username / Email</label>
                        <input type="text" name="smtp_username" value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">SMTP Password</label>
                        <input type="password" name="smtp_password" value="<?php echo htmlspecialchars($settings['smtp_password'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Sender Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">From Email Address</label>
                        <input type="email" name="smtp_from_address" value="<?php echo htmlspecialchars($settings['smtp_from_address'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">From Name</label>
                        <input type="text" name="smtp_from_name" value="<?php echo htmlspecialchars($settings['smtp_from_name'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>
            </div>

            <!-- 4. Header & Footer Settings Tab -->
            <div x-show="tab === 'design'" class="space-y-6" style="display: none;">
                
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Logos & Assets</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Header Logo -->
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 flex flex-col justify-between">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Brand Logo</label>
                            <input type="file" name="header_logo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <?php if(!empty($settings['header_logo'])): ?>
                            <div class="mt-4 p-2 bg-white rounded border border-slate-100 flex items-center gap-3">
                                <img src="<?php echo asset($settings['header_logo']); ?>" class="h-10 object-contain max-w-[120px]">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-[10px] text-slate-400 truncate">Current Logo</span>
                                    <label class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-red-600 cursor-pointer">
                                        <input type="checkbox" name="remove_file[header_logo]" value="1" class="rounded border-red-300">
                                        Remove uploaded file
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Footer Logo -->
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 flex flex-col justify-between">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer brand Logo</label>
                            <input type="file" name="footer_logo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <?php if(!empty($settings['footer_logo'])): ?>
                            <div class="mt-4 p-2 bg-white rounded border border-slate-100 flex items-center gap-3">
                                <img src="<?php echo asset($settings['footer_logo']); ?>" class="h-10 object-contain max-w-[120px]">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-[10px] text-slate-400 truncate">Current Logo</span>
                                    <label class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-red-600 cursor-pointer">
                                        <input type="checkbox" name="remove_file[footer_logo]" value="1" class="rounded border-red-300">
                                        Remove uploaded file
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Square Logo (Favicon/Admin) -->
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 flex flex-col justify-between">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Square Logo / Favicon</label>
                            <input type="file" name="college_square_logo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <?php if(!empty($settings['college_square_logo'])): ?>
                            <div class="mt-4 p-2 bg-white rounded border border-slate-100 flex items-center gap-3">
                                <img src="<?php echo asset($settings['college_square_logo']); ?>" class="h-10 w-10 object-contain">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-[10px] text-slate-400 truncate">Current Logo</span>
                                    <label class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-red-600 cursor-pointer">
                                        <input type="checkbox" name="remove_file[college_square_logo]" value="1" class="rounded border-red-300">
                                        Remove uploaded file
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Header Text & Navigation Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Ticker Announcement (Marquee)</label>
                        <textarea name="header_marquee_text" rows="2" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['header_marquee_text'] ?? ''); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Ticker Link</label>
                        <input type="text" name="header_marquee_link" value="<?php echo htmlspecialchars($settings['header_marquee_link'] ?? ''); ?>" placeholder="contact, notices, or https://..." class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-[11px] text-slate-400 mt-1">Only marquee announcement click link. Blank means Notices page.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Ticker Link Open</label>
                        <select name="header_marquee_target" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            <option value="same" <?php echo ($settings['header_marquee_target'] ?? 'same') === 'same' ? 'selected' : ''; ?>>Same Tab</option>
                            <option value="new" <?php echo ($settings['header_marquee_target'] ?? 'same') === 'new' ? 'selected' : ''; ?>>New Tab</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Marquee Animation Behavior</label>
                        <select name="header_marquee_behavior" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            <option value="scroll" <?php echo ($settings['header_marquee_behavior'] ?? '') === 'scroll' ? 'selected' : ''; ?>>Scroll (Continuous)</option>
                            <option value="alternate" <?php echo ($settings['header_marquee_behavior'] ?? '') === 'alternate' ? 'selected' : ''; ?>>Alternate (Bounce)</option>
                            <option value="slide" <?php echo ($settings['header_marquee_behavior'] ?? '') === 'slide' ? 'selected' : ''; ?>>Slide (Once)</option>
                            <option value="static" <?php echo ($settings['header_marquee_behavior'] ?? '') === 'static' ? 'selected' : ''; ?>>Static (Centered, No Scroll)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Quick ERP URL</label>
                        <input type="url" name="header_erp_link" value="<?php echo htmlspecialchars($settings['header_erp_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Apply link (slug or URL)</label>
                        <input type="text" name="header_apply_link" value="<?php echo htmlspecialchars($settings['header_apply_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header WhatsApp Mobile</label>
                        <input type="text" name="header_whatsapp" value="<?php echo htmlspecialchars($settings['header_whatsapp'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Contact Phone</label>
                        <input type="text" name="header_phone" value="<?php echo htmlspecialchars($settings['header_phone'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Header Contact Email</label>
                        <input type="email" name="header_email" value="<?php echo htmlspecialchars($settings['header_email'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Footer Configurations</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer About Us Column Text</label>
                        <textarea name="footer_about" rows="3" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['footer_about'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Title 1</label>
                            <input type="text" name="footer_disclaimer_title_1" value="<?php echo htmlspecialchars($settings['footer_disclaimer_title_1'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Title 2</label>
                            <input type="text" name="footer_disclaimer_title_2" value="<?php echo htmlspecialchars($settings['footer_disclaimer_title_2'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Title 3</label>
                            <input type="text" name="footer_disclaimer_title_3" value="<?php echo htmlspecialchars($settings['footer_disclaimer_title_3'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Value 1</label>
                            <input type="text" name="footer_disclaimer_code1" value="<?php echo htmlspecialchars($settings['footer_disclaimer_code1'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Value 2</label>
                            <input type="text" name="footer_disclaimer_code2" value="<?php echo htmlspecialchars($settings['footer_disclaimer_code2'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Code Value 3</label>
                            <input type="text" name="footer_disclaimer_code3" value="<?php echo htmlspecialchars($settings['footer_disclaimer_code3'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Footer Copyright Text</label>
                            <input type="text" name="footer_copyright_text" value="<?php echo htmlspecialchars($settings['footer_copyright_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Powered By Text</label>
                            <input type="text" name="footer_powered_by_text" value="<?php echo htmlspecialchars($settings['footer_powered_by_text'] ?? ''); ?>" <?php echo $isSuperAdmin ? '' : 'readonly'; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm <?php echo $isSuperAdmin ? '' : 'opacity-70 cursor-not-allowed'; ?>">
                            <?php if (!$isSuperAdmin): ?>
                                <p class="text-xs text-amber-600 mt-1 font-semibold">Only superadmin can change Powered By text.</p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Powered By URL Link</label>
                            <input type="url" name="footer_powered_by_link" value="<?php echo htmlspecialchars($settings['footer_powered_by_link'] ?? ''); ?>" <?php echo $isSuperAdmin ? '' : 'readonly'; ?> class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm <?php echo $isSuperAdmin ? '' : 'opacity-70 cursor-not-allowed'; ?>">
                            <?php if (!$isSuperAdmin): ?>
                                <p class="text-xs text-amber-600 mt-1 font-semibold">Only superadmin can change Powered By link.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 5. Frontend Toggles & Admission Settings Tab -->
            <div x-show="tab === 'toggles'" class="space-y-6" style="display: none;">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Top Header Visibility Toggles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center justify-between p-4 border border-slate-200 rounded-xl bg-slate-50">
                        <div>
                            <span class="block text-sm font-bold text-slate-850">Show Phone in Topbar</span>
                            <span class="text-xs text-slate-400 mt-1">If enabled, the top header displays your contact phone.</span>
                        </div>
                        <select name="topbar_phone_visible" class="bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-900 text-sm focus:outline-none">
                            <option value="1" <?php echo ($settings['topbar_phone_visible'] ?? '1') === '1' ? 'selected' : ''; ?>>Yes (Visible)</option>
                            <option value="0" <?php echo ($settings['topbar_phone_visible'] ?? '1') === '0' ? 'selected' : ''; ?>>No (Hidden)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between p-4 border border-slate-200 rounded-xl bg-slate-50">
                        <div>
                            <span class="block text-sm font-bold text-slate-850">Topbar Second Field Display</span>
                            <span class="text-xs text-slate-400 mt-1">Choose whether to display your email, secondary phone (Phone 2), or nothing in the topbar.</span>
                        </div>
                        <select name="topbar_second_field" class="bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-900 text-sm focus:outline-none">
                            <option value="email" <?php echo ($settings['topbar_second_field'] ?? 'email') === 'email' ? 'selected' : ''; ?>>Show Email</option>
                            <option value="secondary_phone" <?php echo ($settings['topbar_second_field'] ?? '') === 'secondary_phone' ? 'selected' : ''; ?>>Show Secondary Phone</option>
                            <option value="hidden" <?php echo ($settings['topbar_second_field'] ?? '') === 'hidden' ? 'selected' : ''; ?>>Hidden (Show Nothing)</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Homepage Hero Slider Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center justify-between p-4 border border-slate-200 rounded-xl bg-slate-50">
                        <div>
                            <span class="block text-sm font-bold text-slate-850">Hero Slider Auto Slide</span>
                            <span class="text-xs text-slate-400 mt-1">Enable or disable automatic slide transitions on the homepage.</span>
                        </div>
                        <select name="slider_auto_slide" class="bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-900 text-sm focus:outline-none">
                            <option value="yes" <?php echo ($settings['slider_auto_slide'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Enabled (Auto-Slide)</option>
                            <option value="no" <?php echo ($settings['slider_auto_slide'] ?? '') === 'no' ? 'selected' : ''; ?>>Disabled (Manual)</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Topbar Action Buttons</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 space-y-4">
                        <span class="block text-xs font-bold text-blue-600 uppercase">Button 1 (Left Action Button)</span>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Button Text</label>
                            <input type="text" name="topbar_btn1_text" value="<?php echo htmlspecialchars($settings['topbar_btn1_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Button URL Link</label>
                            <input type="text" name="topbar_btn1_link" value="<?php echo htmlspecialchars($settings['topbar_btn1_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                    </div>

                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 space-y-4">
                        <span class="block text-xs font-bold text-indigo-600 uppercase">Button 2 (Right Action Button)</span>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Button Text</label>
                            <input type="text" name="topbar_btn2_text" value="<?php echo htmlspecialchars($settings['topbar_btn2_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Button URL Link</label>
                            <input type="text" name="topbar_btn2_link" value="<?php echo htmlspecialchars($settings['topbar_btn2_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Global Call To Action (Apply / WhatsApp)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 space-y-4">
                        <span class="block text-xs font-bold text-green-600 uppercase">Global Apply Banner Link</span>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Apply Link Text</label>
                            <input type="text" name="global_apply_text" value="<?php echo htmlspecialchars($settings['global_apply_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Apply URL / Target</label>
                            <input type="text" name="global_apply_link" value="<?php echo htmlspecialchars($settings['global_apply_link'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                    </div>

                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-50 space-y-4">
                        <span class="block text-xs font-bold text-emerald-600 uppercase">Global WhatsApp Sticky Button</span>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">WhatsApp Label Text</label>
                            <input type="text" name="global_whatsapp_text" value="<?php echo htmlspecialchars($settings['global_whatsapp_text'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Auto-filled Message</label>
                            <input type="text" name="global_whatsapp_message" value="<?php echo htmlspecialchars($settings['global_whatsapp_message'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2 text-slate-900 focus:outline-none text-sm">
                        </div>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Course / Menu Toggles & Status</h3>
                <div class="p-6 border border-slate-200 rounded-xl bg-slate-50 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-6">
                        <!-- BCA Toggle -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Show BCA Course</label>
                            <select name="menu_show_bca" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="yes" <?php echo ($settings['menu_show_bca'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Yes (Show)</option>
                                <option value="no" <?php echo ($settings['menu_show_bca'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>No (Hide)</option>
                            </select>
                        </div>
                        <!-- BBA Toggle -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Show BBA Course</label>
                            <select name="menu_show_bba" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="yes" <?php echo ($settings['menu_show_bba'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Yes (Show)</option>
                                <option value="no" <?php echo ($settings['menu_show_bba'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>No (Hide)</option>
                            </select>
                        </div>
                        <!-- MCA Toggle -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Show MCA Course</label>
                            <select name="menu_show_mca" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="yes" <?php echo ($settings['menu_show_mca'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Yes (Show)</option>
                                <option value="no" <?php echo ($settings['menu_show_mca'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>No (Hide)</option>
                            </select>
                        </div>
                        <!-- MBA Toggle -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Show MBA Course</label>
                            <select name="menu_show_mba" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="yes" <?php echo ($settings['menu_show_mba'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Yes (Show)</option>
                                <option value="no" <?php echo ($settings['menu_show_mba'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>No (Hide)</option>
                            </select>
                        </div>
                        <!-- Notices Toggle -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">Show Notices Link</label>
                            <select name="menu_show_notices" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="yes" <?php echo ($settings['menu_show_notices'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>Yes (Show)</option>
                                <option value="no" <?php echo ($settings['menu_show_notices'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>No (Hide)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 pt-4 border-t border-slate-200">
                        <!-- BCA Status -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">BCA Admission Status</label>
                            <select name="status_bca" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="active" <?php echo ($settings['status_bca'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="upcoming" <?php echo ($settings['status_bca'] ?? 'active') === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="closed" <?php echo ($settings['status_bca'] ?? 'active') === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                        <!-- BBA Status -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">BBA Admission Status</label>
                            <select name="status_bba" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="active" <?php echo ($settings['status_bba'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="upcoming" <?php echo ($settings['status_bba'] ?? 'active') === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="closed" <?php echo ($settings['status_bba'] ?? 'active') === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                        <!-- MCA Status -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">MCA Admission Status</label>
                            <select name="status_mca" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="active" <?php echo ($settings['status_mca'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="upcoming" <?php echo ($settings['status_mca'] ?? 'active') === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="closed" <?php echo ($settings['status_mca'] ?? 'active') === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                        <!-- MBA Status -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">MBA Admission Status</label>
                            <select name="status_mba" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-900 text-sm focus:outline-none">
                                <option value="active" <?php echo ($settings['status_mba'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="upcoming" <?php echo ($settings['status_mba'] ?? 'active') === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="closed" <?php echo ($settings['status_mba'] ?? 'active') === 'closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Homepage Course Cards Display</h3>
                <div class="p-6 border border-slate-200 rounded-xl bg-slate-50 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Display Mode</label>
                            <select name="homepage_courses_mode" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 text-sm focus:outline-none">
                                <option value="all" <?php echo ($settings['homepage_courses_mode'] ?? 'all') === 'all' ? 'selected' : ''; ?>>All Courses (Show General Courses: BCA, MCA, MBA)</option>
                                <option value="BCA" <?php echo ($settings['homepage_courses_mode'] ?? 'all') === 'BCA' ? 'selected' : ''; ?>>BCA Course Years (Show BCA Year 1, 2, 3 Breakdown)</option>
                                <option value="BBA" <?php echo ($settings['homepage_courses_mode'] ?? 'all') === 'BBA' ? 'selected' : ''; ?>>BBA Course Years (Show BBA Year 1, 2, 3 Breakdown)</option>
                                <option value="MCA" <?php echo ($settings['homepage_courses_mode'] ?? 'all') === 'MCA' ? 'selected' : ''; ?>>MCA Course Years (Show MCA Year 1, 2 Breakdown)</option>
                                <option value="MBA" <?php echo ($settings['homepage_courses_mode'] ?? 'all') === 'MBA' ? 'selected' : ''; ?>>MBA Course Years (Show MBA Year 1, 2 Breakdown)</option>
                            </select>
                            <p class="text-xs text-slate-400 mt-1">Select whether to display all premium courses on the home page, or the year-wise coursework cards of a specific program.</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 6. Admin Panel Settings Tab -->
            <div x-show="tab === 'panel'" class="space-y-6" style="display: none;">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Portal Branding</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Admin Topbar Subtitle</label>
                        <input type="text" name="admin_topbar_subtitle" value="<?php echo htmlspecialchars($settings['admin_topbar_subtitle'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">This text appears below the college name in the admin header.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Admin Dashboard Title</label>
                        <input type="text" name="admin_dashboard_title" value="<?php echo htmlspecialchars($settings['admin_dashboard_title'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">Main tab title prefix for admin panel views.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Admin System Timezone</label>
                        <select name="admin_timezone" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                            <option value="Asia/Kolkata" <?php echo ($settings['admin_timezone'] ?? 'Asia/Kolkata') === 'Asia/Kolkata' ? 'selected' : ''; ?>>Asia/Kolkata (IST)</option>
                            <option value="UTC" <?php echo ($settings['admin_timezone'] ?? '') === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                            <option value="Europe/London" <?php echo ($settings['admin_timezone'] ?? '') === 'Europe/London' ? 'selected' : ''; ?>>Europe/London</option>
                            <option value="America/New_York" <?php echo ($settings['admin_timezone'] ?? '') === 'America/New_York' ? 'selected' : ''; ?>>America/New_York (EST)</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Login Screen Configurations</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Screen Kicker</label>
                        <input type="text" name="admin_login_kicker" value="<?php echo htmlspecialchars($settings['admin_login_kicker'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Screen Title</label>
                        <input type="text" name="admin_login_heading" value="<?php echo htmlspecialchars($settings['admin_login_heading'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Screen Description Copy</label>
                        <textarea name="admin_login_description" rows="3" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['admin_login_description'] ?? ''); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Page Background Image</label>
                        <input type="file" name="admin_login_background_image" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <?php if(!empty($settings['admin_login_background_image'])): ?>
                            <div class="mt-4 p-2 bg-slate-50 rounded border border-slate-200 flex items-center gap-3">
                                <img src="<?php echo asset($settings['admin_login_background_image']); ?>" class="h-20 object-contain max-w-[200px] rounded">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-[10px] text-slate-400">Current Login Background</span>
                                    <label class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-red-600 cursor-pointer">
                                        <input type="checkbox" name="remove_file[admin_login_background_image]" value="1" class="rounded border-red-300">
                                        Remove uploaded file
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Dashboard Admin Notices</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Notice Banner Badge/Label</label>
                        <input type="text" name="admin_dashboard_notice_label" value="<?php echo htmlspecialchars($settings['admin_dashboard_notice_label'] ?? ''); ?>" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Notice Banner Content Text</label>
                        <textarea name="admin_dashboard_notice_text" rows="2" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"><?php echo htmlspecialchars($settings['admin_dashboard_notice_text'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- 7. CRM Sync Config Tab -->
            <div x-show="tab === 'crm'" class="space-y-6" style="display: none;">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">College CRM REST API Sync Settings</h3>
                
                <div class="p-4 bg-violet-50 border-l-4 border-violet-600 text-violet-800 rounded-r-lg text-sm leading-relaxed">
                    <i class="fa-solid fa-circle-info mr-1"></i> These settings control the automatic real-time synchronization of student grievances from SmartCampus to your central College CRM. If CRM is down or credentials are incorrect, grievances will still save locally.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">College CRM API Endpoint</label>
                        <input type="text" name="crm_api_endpoint" value="<?php echo htmlspecialchars($settings['crm_api_endpoint'] ?? ''); ?>" placeholder="e.g. http://localhost/collegecrm/api/v1/submit_grievance.php" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">This is the target POST URL for your College CRM REST API.</p>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase">CRM API Authentication Token</label>
                            <button type="button" onclick="generateSecureToken()" class="text-[10px] text-blue-600 hover:text-blue-800 font-bold flex items-center gap-1 focus:outline-none">
                                <i class="fa-solid fa-key"></i> Auto-Generate
                            </button>
                        </div>
                        <input type="text" name="crm_api_token" id="crm_api_token" value="<?php echo htmlspecialchars($settings['crm_api_token'] ?? ''); ?>" placeholder="e.g. crm_sec_grievance_token_..." class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">The secure authorization token prefixed in the header (e.g. Authorization: Bearer [token]).</p>
                    </div>
                </div>

                <h3 class="text-base font-bold text-slate-800 pt-4 pb-3 border-b border-slate-100">Active Database Connections (Read-only from .env)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 bg-slate-50 p-5 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Database Connection</label>
                        <div class="text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($env['DB_CONNECTION'] ?? 'mysql'); ?></div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Database Host</label>
                        <div class="text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($env['DB_HOST'] ?? 'localhost'); ?></div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Database Name</label>
                        <div class="text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($env['DB_DATABASE'] ?? ''); ?></div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Database Username</label>
                        <div class="text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($env['DB_USERNAME'] ?? ''); ?></div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Database Password</label>
                        <div class="text-sm font-semibold text-slate-700">••••••••</div>
                    </div>
                </div>
            </div>

            <!-- Form Action Footer Button -->
            <div class="pt-6 border-t border-slate-200 flex justify-end gap-3 bg-slate-50/50 -mx-6 -mb-6 p-6 md:-mx-8 md:-mb-8 md:p-8">
                <button type="reset" class="px-5 py-2.5 border border-slate-300 text-slate-600 hover:bg-slate-100 rounded-xl font-bold text-sm transition-colors">
                    Reset Form
                </button>
                <button type="submit" name="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                    <i class="fa-solid fa-save mr-1.5"></i> Save All Settings
                </button>
            </div>

        </form>
    </div>
</div>

<script>
function generateSecureToken() {
    const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let token = 'crm_sec_grievance_token_';
    const array = new Uint32Array(24);
    window.crypto.getRandomValues(array);
    for (let i = 0; i < array.length; i++) {
        token += chars[array[i] % chars.length];
    }
    const tokenInput = document.getElementById('crm_api_token');
    if (tokenInput) {
        tokenInput.value = token;
    }
}
</script>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
