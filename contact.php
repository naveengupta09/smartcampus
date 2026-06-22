<?php
// Contact page
require_once __DIR__ . '/config/config.php';

$page_title = "Contact Us";

// Handle old inputs and errors
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);

require_once __DIR__ . '/includes/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- ================= START: CONTACT HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('contact', 'hero', 'subtitle', 'GET IN TOUCH')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('contact', 'hero', 'title', 'Contact Us')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('contact', 'hero', 'content', 'Reach Our Admissions & Support Desk for any inquiries or assistance.')); ?></p>
        <div class="iiqa-links btoggle-wrapper" style="justify-content: center;">
            <a href="#contact-main" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-envelope-open-text"></i> <?php echo htmlspecialchars(pageContent('contact', 'hero', 'button_text', 'Connect With Us')); ?>
            </a>
        </div>
    </div>
</div>
<!-- ================= END: CONTACT HERO SECTION ================= -->

<!-- ================= START: CONTACT MAIN SECTION ================= -->
<section class="contact-main" id="contact-main">
    <div class="contact-grid">
        
        <!-- ================= LEFT: CONTACT INFO CARD ================= -->
        <div class="premium-campus">
            <div class="campus-card">
                <div class="campus-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h2><?php echo htmlspecialchars(pageContent('contact', 'campus', 'title', 'College Campus')); ?></h2>
                <div class="divider"></div>
                
                <p class="campus-address">
                    <?php echo nl2br(htmlspecialchars($settings['address'] ?? ('Daniyalpur, Teghra, Begusarai, ' . ($settings['college_location'] ?? 'Bihar, India') . ' - 851133'))); ?>
                </p>
                
                <div class="divider"></div>
                
                <!-- PHONE -->
                <div class="contact-row">
                    <span class="contact-icon"><i class="fa-solid fa-headset"></i></span>
                    <div class="contact-text" style="display: flex; flex-direction: column; gap: 4px;">
                        <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? '+919709059007'); ?>"><?php echo htmlspecialchars($settings['phone'] ?? '+91-970-905-9007'); ?></a>
                        <a href="tel:<?php echo htmlspecialchars(!empty($settings['phone_2']) ? $settings['phone_2'] : '+919333001800'); ?>"><?php echo htmlspecialchars(!empty($settings['phone_2']) ? $settings['phone_2'] : '+91-933-300-1800'); ?></a>
                    </div>
                </div>
                
                <div class="divider"></div>
                
                <!-- EMAIL -->
                <div class="contact-row">
                    <span class="contact-icon"><i class="fa-solid fa-envelope-open-text"></i></span>
                    <div class="contact-text">
                        <a href="mailto:<?php echo htmlspecialchars($settings['email'] ?? 'letscraftfuture@gmail.com'); ?>"><?php echo htmlspecialchars($settings['email'] ?? 'letscraftfuture@gmail.com'); ?></a>
                        <?php
                            $rawUrl = $settings['website_url'] ?? 'https://www.letscraftfuture.com';
                            $displayUrl = preg_replace('#^https?://#', '', rtrim($rawUrl, '/'));
                            if (!str_starts_with($displayUrl, 'www.')) {
                                $displayUrl = 'www.' . $displayUrl;
                            }
                        ?>
                        <a href="<?php echo htmlspecialchars($rawUrl); ?>" target="_blank"><?php echo htmlspecialchars($displayUrl); ?></a>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- OFFICE TIMINGS -->
                <div class="contact-row">
                    <span class="contact-icon"><i class="fa-solid fa-clock"></i></span>
                    <div class="contact-text">
                        <strong>Office Timings</strong>
                        <span style="display: block; color: #64748b; font-size: 14px; margin-top: 4px;"><?php echo htmlspecialchars($settings['office_timings'] ?? 'Mon - Sat: 9:00 AM - 5:00 PM'); ?></span>
                    </div>
                </div>
                
                <div class="divider"></div>
                
                <div class="campus-buttons">
                    <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? '+919709059007'); ?>" class="call-btn">
                        <i class="fa-solid fa-phone"></i> Call Now
                    </a>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['header_whatsapp'] ?? '919709059007'); ?>?text=<?php echo urlencode($settings['global_whatsapp_message'] ?? 'Hello, I want to know more about admission.'); ?>" target="_blank" class="whatsapp-btn">
                        <i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($settings['global_whatsapp_text'] ?? 'WhatsApp Enquiry'); ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT: CONTACT FORM ================= -->
        <div class="contact-form-wrapper">
            <div class="g-form-card" style="box-shadow: none; border: 1px solid #e2e8f0; margin: 0; max-width: 100%;">
                <div class="g-form-header" style="margin-bottom: 30px;">
                    <h2><i class="fa-solid fa-paper-plane"></i> <?php echo htmlspecialchars(pageContent('contact', 'form', 'title', 'Send Us a Message')); ?></h2>
                    <p><?php echo htmlspecialchars(pageContent('contact', 'form', 'subtitle', 'Have a question? Fill out the form below and we will get back to you.')); ?></p>
                </div>

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>
                    <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:20px;">
                        <ul style="margin:0; padding-left:20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="contact-form" method="POST" action="<?php echo url('contact-submit.php'); ?>">
                    <div class="g-grid" style="gap: 20px;">
                        <!-- Name -->
                        <div class="g-input-group">
                            <label>Full Name</label>
                            <div class="g-input-wrapper">
                                <i class="fa-solid fa-user"></i>
                                <input type="text" name="name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="g-input-group">
                            <label>Phone Number</label>
                            <div class="g-input-wrapper">
                                <i class="fa-solid fa-phone"></i>
                                <input type="tel" name="phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="g-input-group" style="grid-column: 1 / -1;">
                            <label>Email Address</label>
                            <div class="g-input-wrapper">
                                <i class="fa-solid fa-envelope"></i>
                                <input type="email" name="email" placeholder="Enter your email address" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="g-input-group full-width" style="margin-top: 20px;">
                        <label>Subject</label>
                        <div class="g-input-wrapper">
                            <i class="fa-solid fa-heading"></i>
                            <input type="text" name="subject" placeholder="Enter subject of inquiry" value="<?php echo htmlspecialchars($old['subject'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="g-input-group full-width" style="margin-top: 20px;">
                        <label>Your Message</label>
                        <div class="g-input-wrapper textarea-wrapper">
                            <i class="fa-solid fa-message"></i>
                            <textarea name="message" placeholder="How can we help you?" required><?php echo htmlspecialchars($old['message'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="g-input-group full-width">
                        <?php echo turnstileWidgetHtml(); ?>
                    </div>

                    <!-- Submit Button -->
                    <div class="g-submit-wrapper" style="margin-top: 30px; text-align: left;">
                        <button type="submit" class="g-submit-btn" style="width: 100%; justify-content: center;">
                            Send Message <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>

                    <div id="formMsg" style="margin-top: 20px;">
                        <?php if ($success): ?>
                            <div class="g-success-alert">
                                <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

    </div> <!-- End contact-grid -->

    <!-- ================= MAP SECTION ================= -->
    <div class="map-card-container">
        <div class="map-header">
            <h3><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars(pageContent('contact', 'map', 'title', 'Find Us on Google Maps')); ?></h3>
        </div>
        <div class="map-iframe-wrapper">
            <iframe src="<?php echo htmlspecialchars($settings['map_embed_link'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3601.3610179618804!2d85.94049437451581!3d25.493003677521727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f20de6ad66cd69%3A0x1feeae817d0dc303!2sLetscraft%20Future%20Private%20Limited!5e0!3m2!1sen!2sin!4v1779530485939!5m2!1sen!2sin'); ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

</section>
<!-- ================= END: CONTACT MAIN SECTION ================= -->

<?php
ob_start();
echo turnstileScriptHtml();
?>
<script>
document.getElementById('contact-form')?.addEventListener('submit', function() {
    const btn = this.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Sending Message... <i class="fa-solid fa-spinner fa-spin ml-2"></i>';
    }
});
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
