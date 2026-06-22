<?php
// Global footer template
global $settings, $footer_links, $page_sections;
$global_settings = $settings;
$global_footer_links = $footer_links;

$footerEmail = trim($settings['email'] ?? '');
if ($footerEmail === '') {
    $footerEmail = trim($settings['header_email'] ?? '');
}
if ($footerEmail === '') {
    $footerEmail = trim($settings['smtp_from_address'] ?? '');
}
if ($footerEmail === '') {
    $footerEmail = 'letscraftfuture@gmail.com';
}

$footerWebsite = trim($settings['website_url'] ?? '');
if ($footerWebsite === '') {
    $footerWebsite = url('/');
}
$footerWebsiteHref = preg_match('#^https?://#i', $footerWebsite) ? $footerWebsite : 'https://' . ltrim($footerWebsite, '/');
$footerWebsiteLabel = preg_replace('#^https?://#i', '', rtrim($footerWebsiteHref, '/'));
if (!str_starts_with(strtolower($footerWebsiteLabel), 'www.')) {
    $footerWebsiteLabel = 'www.' . $footerWebsiteLabel;
}
?>
<!-- FOOTER SYSTEM -->
<div class="km-footer">
    <div class="km-footer-inner">
        <div class="km-footer-grid">
            <div class="footer-col-brand">
                <div class="km-logo">
                    <a href="<?php echo url('/'); ?>">
                        <img src="<?php echo isset($settings['footer_logo']) ? asset($settings['footer_logo']) : asset('assets/college-logo.png'); ?>" alt="<?php echo htmlspecialchars($settings['college_name'] ?? 'Letscraft Future College'); ?> Logo">
                    </a>
                </div>
                <div class="km-desc">
                    <?php echo htmlspecialchars($settings['footer_about'] ?? (($settings['college_name'] ?? 'Letscraft Future College') . ' (' . ($settings['college_short_name'] ?? 'LFU') . ' College Code : ' . ($settings['college_code'] ?? '000') . ') is one of the top BCA colleges in ' . ($settings['college_location'] ?? 'Bihar, India') . ', known for quality education, skill-based courses, & placement support.')); ?>
                </div>
                <div class="km-social">
                    <?php if (!empty($settings['facebook_url'])): ?> <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a> <?php endif; ?>
                    <?php if (!empty($settings['twitter_url'])): ?> <a href="<?php echo htmlspecialchars($settings['twitter_url']); ?>" target="_blank"><i class="fab fa-twitter"></i></a> <?php endif; ?>
                    <?php if (!empty($settings['instagram_url'])): ?> <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank"><i class="fab fa-instagram"></i></a> <?php endif; ?>
                    <?php if (!empty($settings['youtube_url'])): ?> <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" target="_blank"><i class="fab fa-youtube"></i></a> <?php endif; ?>
                </div>
            </div>
            <div class="footer-col-links">
                <div class="km-heading"><span>Important Links</span></div>
                <ul class="km-links">
                    <?php if (!empty($footer_links)): ?>
                        <?php foreach ($footer_links as $link): ?>
                            <li><a href="<?php echo (strpos($link['url'], 'http') === 0) ? htmlspecialchars($link['url']) : url($link['url']); ?>"><?php echo htmlspecialchars($link['title']); ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="<?php echo url('board#discrimination'); ?>">Anti Discrimination Cell</a></li>
                        <li><a href="<?php echo url('board#ragging'); ?>">Anti-Ragging Committee</a></li>
                        <li><a href="<?php echo url('board#gender'); ?>">Gender Sensitization Cell</a></li>
                        <li><a href="<?php echo url('grievance'); ?>">Student Grievance Form</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-col-contact">
                <div class="km-heading"><span>Contact Us</span></div>
                <ul class="km-contact">
                    <li>
                        <div class="icon-box"><i class="fas fa-phone-alt"></i></div>
                        <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? '+919709059007'); ?>"><?php echo htmlspecialchars($settings['phone'] ?? '+91 970 905 9007'); ?></a>
                    </li>
                    <li>
                        <div class="icon-box"><i class="fas fa-envelope"></i></div>
                        <a href="mailto:<?php echo htmlspecialchars($footerEmail); ?>"><?php echo htmlspecialchars($footerEmail); ?></a>
                    </li>
                    <li>
                        <div class="icon-box"><i class="fas fa-globe"></i></div>
                        <a href="<?php echo htmlspecialchars($footerWebsiteHref); ?>" target="_blank"><?php echo htmlspecialchars($footerWebsiteLabel); ?></a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="km-disclaimer">
            <span class="disclaimer-item"><span style="color: #ffd33d; font-weight: 700;"><?php echo htmlspecialchars($settings['footer_disclaimer_title_1'] ?? (($settings['college_short_name'] ?? 'LFU') . ' College Code:')); ?></span> <?php echo htmlspecialchars($settings['footer_disclaimer_code1'] ?? ($settings['college_code'] ?? '000')); ?></span>
            <span class="disclaimer-splitter">|</span> 
            <span class="disclaimer-item"><span style="color: #ffd33d; font-weight: 700;"><?php echo htmlspecialchars($settings['footer_disclaimer_title_2'] ?? 'AISHE CODE:'); ?></span> <?php echo htmlspecialchars($settings['footer_disclaimer_code2'] ?? ($settings['aishe_code'] ?? 'C-12345')); ?></span>
            <span class="disclaimer-splitter">|</span> 
            <span class="disclaimer-item"><span style="color: #ffd33d; font-weight: 700;"><?php echo htmlspecialchars($settings['footer_disclaimer_title_3'] ?? 'AICTE ID:'); ?></span> <?php echo htmlspecialchars($settings['footer_disclaimer_code3'] ?? ($settings['aicte_id'] ?? '1-11111111111')); ?></span>
        </div>
    </div>
    <div class="km-bottom-wrapper">
        <div class="km-bottom">
            <div class="bottom-left">
                © <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['footer_copyright_text'] ?? (($settings['college_name'] ?? 'Letscraft Future College') . ' ❤️')); ?>
            </div>
            <div class="bottom-center">
                <div class="indian-flag-wrapper" title="Made with ❤️ in India">
                    <div class="indian-flag">
                        <div class="stripe saffron"></div>
                        <div class="stripe white">
                            <div class="ashoka-chakra">
                                <svg viewBox="0 0 24 24" class="chakra-svg">
                                    <circle cx="12" cy="12" r="10.5" fill="none" stroke="#000080" stroke-width="1.2"/>
                                    <circle cx="12" cy="12" r="1.8" fill="#000080"/>
                                    <line x1="12" y1="1.5" x2="12" y2="22.5" stroke="#000080" stroke-width="0.8"/>
                                    <line x1="1.5" y1="12" x2="22.5" y2="12" stroke="#000080" stroke-width="0.8"/>
                                    <line x1="4.58" y1="4.58" x2="19.42" y2="19.42" stroke="#000080" stroke-width="0.8"/>
                                    <line x1="4.58" y1="19.42" x2="19.42" y2="4.58" stroke="#000080" stroke-width="0.8"/>
                                    <line x1="1.86" y1="9.28" x2="22.14" y2="14.72" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="1.86" y1="14.72" x2="22.14" y2="9.28" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="9.28" y1="1.86" x2="14.72" y2="22.14" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="9.28" y1="22.14" x2="14.72" y2="1.86" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="2.91" y1="6.75" x2="21.09" y2="17.25" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="2.91" y1="17.25" x2="21.09" y2="6.75" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="6.75" y1="2.91" x2="17.25" y2="21.09" stroke="#000080" stroke-width="0.6"/>
                                    <line x1="6.75" y1="21.09" x2="17.25" y2="2.91" stroke="#000080" stroke-width="0.6"/>
                                </svg>
                            </div>
                        </div>
                        <div class="stripe green"></div>
                    </div>
                </div>
            </div>
            <div class="bottom-right">
                Powered by <span><a href="<?php echo htmlspecialchars($settings['footer_powered_by_link'] ?? 'https://letscraftfuture.com'); ?>" target="_blank" style="text-decoration:none; color:inherit;"><?php echo htmlspecialchars($settings['footer_powered_by_text'] ?? 'Letscraft Future Private Limited'); ?></a></span>.
            </div>
        </div>
        <div class="km-scroll-top" id="scrollTopBtn" title="Scroll to Top">
            <i class="fas fa-arrow-up"></i>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/script.js'); ?>?v=<?php echo time(); ?>"></script>
<?php if (isset($page_scripts)) echo $page_scripts; ?>
</body>
</html>
