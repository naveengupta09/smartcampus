<?php
// Student Grievance page
require_once __DIR__ . '/config/config.php';

$page_title = "Grievance Redressal";

$success_msg = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['success'], $_SESSION['errors'], $_SESSION['old']);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= START: GRIEVANCE HERO SECTION ================= -->
<div class="iiqa-hero-section">
    <div class="iiqa-hero-content">
        <span class="iiqa-tagline"><?php echo htmlspecialchars(pageContent('grievance', 'hero', 'subtitle', 'GRIEVANCE REDRESSAL')); ?></span>
        <h1><?php echo htmlspecialchars(pageContent('grievance', 'hero', 'title', 'Support & Assistance')); ?></h1>
        <p class="iiqa-subtext"><?php echo htmlspecialchars(pageContent('grievance', 'hero', 'content', 'Submit your concerns confidentially through our Grievance Redressal Mechanism.')); ?></p>
        <div class="iiqa-links btoggle-wrapper" style="justify-content: center; gap: 15px;">
            <a href="#grievanceSection" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-pen-to-square"></i> File a Grievance
            </a>
            <button onclick="openStatusModal()" class="iiqa-link-btn btoggle-btn">
                <i class="fa-solid fa-magnifying-glass"></i> Check Status
            </button>
        </div>
    </div>
</div>
<!-- ================= END: GRIEVANCE HERO SECTION ================= -->

<!-- ================= START: GRIEVANCE FORM SECTION ================= -->
<section class="grievance-section" id="grievanceSection">
    <div class="g-form-card">
        <div class="g-form-header">
            <h2><i class="fa-solid fa-file-signature"></i> <?php echo htmlspecialchars(pageContent('grievance', 'form', 'title', 'Grievance Redressal Form')); ?></h2>
            <p><?php echo htmlspecialchars(pageContent('grievance', 'form', 'subtitle', 'Please fill out the form below. Your information will be kept strictly confidential.')); ?></p>
        </div>

        <form id="grievanceForm" method="POST" action="<?php echo url('grievance-submit.php'); ?>">
            <?php if(!empty($errors)): ?>
                <div class="g-error-alert" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #f87171; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if(!empty($success_msg)): ?>
                <div class="g-success-alert" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #34d399; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_msg); ?>
                </div>
            <?php endif; ?>

            <div class="g-grid">
                <!-- Name -->
                <div class="g-input-group">
                    <label>Full Name</label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="g-input-group">
                    <label>Email Address</label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Phone -->
                <div class="g-input-group">
                    <label>Mobile Number</label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-phone"></i>
                        <input type="tel" name="phone" placeholder="Enter your mobile number" value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Role -->
                <div class="g-input-group">
                    <label>Role / Affiliation</label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-users"></i>
                        <select name="role" required>
                            <option value="">Select your role</option>
                            <option value="Student" <?php echo ($old['role'] ?? '') == 'Student' ? 'selected' : ''; ?>>Student</option>
                            <option value="Parent" <?php echo ($old['role'] ?? '') == 'Parent' ? 'selected' : ''; ?>>Parent/Guardian</option>
                            <option value="Faculty" <?php echo ($old['role'] ?? '') == 'Faculty' ? 'selected' : ''; ?>>Faculty</option>
                            <option value="Staff" <?php echo ($old['role'] ?? '') == 'Staff' ? 'selected' : ''; ?>>Staff</option>
                            <option value="Other" <?php echo ($old['role'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>

                <!-- Student ID -->
                <div class="g-input-group">
                    <label>Student ID / Roll No <span>(Optional)</span></label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-id-badge"></i>
                        <input type="text" name="student_id" placeholder="If applicable" value="<?php echo htmlspecialchars($old['student_id'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Category -->
                <div class="g-input-group">
                    <label>Grievance Category</label>
                    <div class="g-input-wrapper">
                        <i class="fa-solid fa-layer-group"></i>
                        <select name="category" required>
                            <option value="">Select category</option>
                            <option value="Academic" <?php echo ($old['category'] ?? '') == 'Academic' ? 'selected' : ''; ?>>Academic Issue</option>
                            <option value="Administration" <?php echo ($old['category'] ?? '') == 'Administration' ? 'selected' : ''; ?>>Administration</option>
                            <option value="Facilities" <?php echo ($old['category'] ?? '') == 'Facilities' ? 'selected' : ''; ?>>Facilities</option>
                            <option value="Harassment" <?php echo ($old['category'] ?? '') == 'Harassment' ? 'selected' : ''; ?>>Harassment</option>
                            <option value="Other" <?php echo ($old['category'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Message (Full Width) -->
            <div class="g-input-group full-width">
                <label>Grievance Description</label>
                <div class="g-input-wrapper textarea-wrapper">
                    <i class="fa-solid fa-message"></i>
                    <textarea name="message" placeholder="Please describe your grievance in detail..." required><?php echo htmlspecialchars($old['message'] ?? ''); ?></textarea>
                </div>
            </div>

            <?php echo turnstileWidgetHtml(); ?>

            <!-- Submit Button -->
            <div class="g-submit-wrapper">
                <button type="submit" class="g-submit-btn">
                    Submit Grievance <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>

        </form>
    </div>
</section>
<!-- ================= END: GRIEVANCE FORM SECTION ================= -->

<!-- ================= START: STATUS MODAL ================= -->
<div id="statusModal" class="g-modal-backdrop" onclick="if(event.target === this) closeStatusModal()" style="display: none; position: fixed; inset: 0; background: rgba(10, 15, 30, 0.85); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); opacity: 0; transition: opacity 0.3s ease;">
    <div class="g-modal-content" style="background: linear-gradient(145deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; width: 90%; max-width: 440px; padding: 40px 32px; position: relative; box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255,255,255,0.1); transform: scale(0.95) translateY(20px); opacity: 0; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <!-- Background Glow -->
        <div style="position: absolute; top: -50px; left: 50%; transform: translateX(-50%); width: 200px; height: 100px; background: rgba(59, 130, 246, 0.3); filter: blur(60px); z-index: 0; border-radius: 50%; pointer-events: none;"></div>

        <button onclick="closeStatusModal()" style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 50%; width: 36px; height: 36px; padding: 0; box-sizing: border-box; line-height: 1; color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; z-index: 10;" onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.color='#fff';" onmouseout="this.style.background='rgba(255,255,255,0.03)'; this.style.color='var(--text-secondary)';">
            <i class="fa-solid fa-xmark"></i>
        </button>
        
        <div style="text-align: center; margin-bottom: 28px; position: relative; z-index: 1;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, rgba(59,130,246,0.15) 0%, rgba(37,99,235,0.05) 100%); color: #60a5fa; font-size: 1.8rem; margin-bottom: 20px; border: 1px solid rgba(59,130,246,0.2); box-shadow: 0 10px 25px -5px rgba(59,130,246,0.2);">
                <i class="fa-solid fa-satellite-dish"></i>
            </div>
            <h3 style="color: #fff; font-size: 1.5rem; font-weight: 700; margin: 0; letter-spacing: -0.5px;"><?php echo htmlspecialchars(pageContent('grievance', 'track', 'title', 'Track Grievance')); ?></h3>
            <p style="color: #94a3b8; font-size: 0.95rem; margin-top: 8px; line-height: 1.5;"><?php echo htmlspecialchars(pageContent('grievance', 'track', 'subtitle', 'Enter your reference code to view live updates')); ?></p>
        </div>
        
        <div id="statusFormBox" style="position: relative; z-index: 1;">
            <div class="g-input-group" style="margin-bottom: 24px;">
                <div style="position: relative;">
                    <i class="fa-solid fa-hashtag" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem;"></i>
                    <input type="text" id="statusRefCode" placeholder="Enter Ref Code (e.g. G-12345)" style="width: 100%; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 16px 14px 44px; color: #fff; outline: none; font-size: 1.05rem; font-weight: 500; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.2), inset 0 2px 4px rgba(0,0,0,0.2)';" onblur="this.style.borderColor='rgba(255,255,255,0.1)'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.2)';">
                </div>
            </div>
            <button onclick="checkStatus()" id="statusBtn" style="width: 100%; padding: 14px; border-radius: 12px; font-size: 1.05rem; font-weight: 600; background: linear-gradient(to right, #2563eb, #3b82f6); display: flex; justify-content: center; align-items: center; gap: 10px; border: none; cursor: pointer; color: white; transition: all 0.3s ease; box-shadow: 0 10px 20px -5px rgba(37,99,235,0.4);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 15px 25px -5px rgba(37,99,235,0.5)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 20px -5px rgba(37,99,235,0.4)';">
                <span>Check Status</span> <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <div id="statusResultBox" style="display: none; text-align: center; position: relative; z-index: 1;">
            <div id="statusIcon" style="font-size: 4.5rem; margin-bottom: 20px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));"></div>
            <h4 id="statusTitle" style="color: #fff; font-size: 1.4rem; font-weight: 700; margin-bottom: 12px; letter-spacing: -0.5px;"></h4>
            <p id="statusMsg" style="color: #cbd5e1; font-size: 1rem; margin-bottom: 28px; line-height: 1.6;"></p>
            
            <div id="adminRemarkBox" style="display: none; background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 14px; padding: 20px; text-align: left; margin-bottom: 28px; position: relative; box-shadow: inset 0 2px 10px rgba(0,0,0,0.2);">
                <div style="position: absolute; top: -11px; left: 20px; background: linear-gradient(145deg, #1e293b, #0f172a); padding: 2px 10px; color: #60a5fa; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 6px;">Official Response</div>
                <p id="adminRemarkText" style="color: #f8fafc; font-size: 0.95rem; margin: 0; line-height: 1.6; font-style: italic;"></p>
            </div>

            <button onclick="resetStatusModal()" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; padding: 12px 24px; border-radius: 10px; cursor: pointer; font-size: 0.95rem; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(255,255,255,0.1)';" onmouseout="this.style.background='rgba(255,255,255,0.05)';">Check Another Query</button>
        </div>

    </div>
</div>
<!-- ================= END: STATUS MODAL ================= -->

<?php
ob_start();
?>
<?php echo turnstileScriptHtml(); ?>
<script>
    function openStatusModal() {
        const modal = document.getElementById('statusModal');
        const content = modal.querySelector('.g-modal-content');
        modal.style.display = 'flex';
        // Trigger reflow
        void modal.offsetWidth;
        modal.style.opacity = '1';
        content.style.opacity = '1';
        content.style.transform = 'scale(1) translateY(0)';
        resetStatusModal();
    }
    
    function closeStatusModal() {
        const modal = document.getElementById('statusModal');
        const content = modal.querySelector('.g-modal-content');
        modal.style.opacity = '0';
        content.style.opacity = '0';
        content.style.transform = 'scale(0.95) translateY(20px)';
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    function resetStatusModal() {
        document.getElementById('statusFormBox').style.display = 'block';
        document.getElementById('statusResultBox').style.display = 'none';
        document.getElementById('statusRefCode').value = '';
    }

    function checkStatus() {
        const refCode = document.getElementById('statusRefCode').value.trim();
        if(!refCode) {
            alert('Please enter a reference code');
            return;
        }

        const btn = document.querySelector('#statusFormBox button');
        const originalText = btn.innerHTML;
        btn.innerText = 'Checking...';
        btn.disabled = true;

        fetch(`<?php echo url('grievance-status.php'); ?>?ref_code=${encodeURIComponent(refCode)}`)
            .then(res => res.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;

                document.getElementById('statusFormBox').style.display = 'none';
                document.getElementById('statusResultBox').style.display = 'block';

                const iconEl = document.getElementById('statusIcon');
                const titleEl = document.getElementById('statusTitle');
                const msgEl = document.getElementById('statusMsg');
                const remarkBox = document.getElementById('adminRemarkBox');
                const remarkText = document.getElementById('adminRemarkText');

                if(data.found) {
                    if(data.is_resolved) {
                        iconEl.innerHTML = '<i class="fa-solid fa-circle-check" style="color: #10b981;"></i>';
                        titleEl.innerText = 'Grievance Resolved';
                        msgEl.innerText = 'Your grievance has been reviewed and resolved by the administration.';
                    } else {
                        iconEl.innerHTML = '<i class="fa-solid fa-clock" style="color: #f59e0b;"></i>';
                        titleEl.innerText = 'Status: Pending';
                        msgEl.innerText = 'Your grievance is currently under review. Please check back later.';
                    }

                    if(data.admin_remark) {
                        remarkBox.style.display = 'block';
                        remarkText.innerText = data.admin_remark;
                    } else {
                        remarkBox.style.display = 'none';
                    }
                } else {
                    iconEl.innerHTML = '<i class="fa-solid fa-circle-xmark" style="color: #ef4444;"></i>';
                    titleEl.innerText = 'Not Found';
                    msgEl.innerText = 'No grievance found with this reference code. Please check and try again.';
                    remarkBox.style.display = 'none';
                }
            })
            .catch(err => {
                alert('Something went wrong. Please try again.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    }

    document.getElementById('grievanceForm')?.addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Submitting Grievance... <i class="fa-solid fa-spinner fa-spin ml-2"></i>';
        }
    });
</script>
<?php
$page_scripts = ob_get_clean();
require_once __DIR__ . '/includes/footer.php';
?>
