<?php
// Admin Profile Settings
$page_title = 'My Profile';
require_once __DIR__ . '/auth.php';

$admin_id = $_SESSION['admin_id'];

// Fetch current user details
try {
    $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `id` = ? LIMIT 1");
    $stmt->execute([$admin_id]);
    $admin = $stmt->fetch();
    if (!$admin) {
        throw new Exception("Administrator user record not found.");
    }
} catch (Exception $e) {
    die("Error fetching profile: " . $e->getMessage());
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';
    $pin = trim($_POST['pin'] ?? '');
    $pin_confirmation = trim($_POST['pin_confirmation'] ?? '');
    
    // Validations
    if (empty($name)) {
        $errors[] = "Name cannot be empty.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    }
    
    // Check password confirmation
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "New Password must be at least 6 characters long.";
        }
        if ($password !== $password_confirmation) {
            $errors[] = "New Password confirmation does not match.";
        }
    }
    
    // Check PIN validation & confirmation
    if (!empty($pin)) {
        if (!preg_match('/^\d{6}$/', $pin)) {
            $errors[] = "PIN must be exactly 6 digits.";
        }
        if ($pin !== $pin_confirmation) {
            $errors[] = "PIN confirmation does not match.";
        }
    }
    
    // Check uniqueness of email
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = ? AND `id` != ?");
            $stmt->execute([$email, $admin_id]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = "The email is already registered by another admin.";
            }
            
            // Check uniqueness of mobile
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `mobile` = ? AND `id` != ?");
            $stmt->execute([$mobile, $admin_id]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = "The mobile number is already registered by another admin.";
            }
        } catch (Exception $e) {
            $errors[] = "Database validation failed: " . $e->getMessage();
        }
    }
    
    // Process update
    if (empty($errors)) {
        try {
            $sql = "UPDATE `users` SET `name` = ?, `email` = ?, `mobile` = ?, `updated_at` = NOW()";
            $params = [$name, $email, $mobile];
            
            if (!empty($password)) {
                $sql .= ", `password` = ?";
                $params[] = password_hash($password, PASSWORD_BCRYPT);
            }
            
            if (!empty($pin)) {
                $sql .= ", `admin_pin` = ?";
                $params[] = password_hash($pin, PASSWORD_BCRYPT);
            }
            
            $sql .= " WHERE `id` = ?";
            $params[] = $admin_id;
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            // Update session values
            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_email'] = $email;
            
            // Refresh local details
            $stmt_refresh = $pdo->prepare("SELECT * FROM `users` WHERE `id` = ? LIMIT 1");
            $stmt_refresh->execute([$admin_id]);
            $admin = $stmt_refresh->fetch();
            
            $_SESSION['success_message'] = "Profile details updated successfully!";
            header('Location: ' . url('admin/profile.php'));
            exit;
            
        } catch (Exception $e) {
            $errors[] = "Failed to update profile: " . $e->getMessage();
        }
    }
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Admin Profile settings</h2>
        <p class="text-sm text-slate-500 mt-1">Manage your administrator details, email, contact number, panel password, and secure 6-digit verification PIN.</p>
    </div>

    <!-- Error/Success Notices -->
    <?php if(!empty($errors)): ?>
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 space-y-1 shadow-sm">
            <div class="font-bold flex items-center gap-2 mb-1">
                <i class="fa-solid fa-circle-exclamation text-lg"></i> Check the following errors:
            </div>
            <ul class="list-disc pl-5 text-sm">
                <?php foreach($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Side Profile Summary Card -->
        <div class="glass-panel p-6 flex flex-col items-center justify-center text-center space-y-4">
            <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-700 border-4 border-white shadow-md flex items-center justify-center font-extrabold text-4xl">
                <?php echo strtoupper(substr($admin['name'], 0, 1)); ?>
            </div>
            <div>
                <h3 class="text-xl font-bold text-slate-855 leading-snug"><?php echo htmlspecialchars($admin['name']); ?></h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 mt-1.5">Super Admin</span>
            </div>
            <div class="w-full border-t border-slate-100 pt-4 space-y-2 text-left text-xs font-semibold text-slate-500">
                <div class="flex justify-between">
                    <span>Email:</span>
                    <span class="text-slate-800 font-bold"><?php echo htmlspecialchars($admin['email']); ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Mobile No:</span>
                    <span class="text-slate-800 font-bold"><?php echo htmlspecialchars($admin['mobile'] ?? 'N/A'); ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Account Created:</span>
                    <span class="text-slate-800 font-bold"><?php echo date('d M Y', strtotime($admin['created_at'])); ?></span>
                </div>
            </div>
        </div>

        <!-- Form fields (Middle + Right) -->
        <div class="lg:col-span-2 glass-panel p-6 md:p-8">
            <form action="<?php echo url('admin/profile.php'); ?>" method="POST" class="space-y-6">
                
                <!-- Account details section -->
                <div class="space-y-6">
                    <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Display Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Login Mobile Number</label>
                            <input type="text" name="mobile" value="<?php echo htmlspecialchars($admin['mobile'] ?? ''); ?>" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Password and PIN updates -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4 border-t border-slate-100">
                    
                    <!-- Change Password -->
                    <div class="space-y-4">
                        <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-lock text-slate-400"></i> Change Password
                        </h4>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">New Password</label>
                            <input type="password" name="password" placeholder="Leave blank to keep current" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Confirm New Password</label>
                            <input type="password" name="password_confirmation" placeholder="Leave blank to keep current" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                    </div>

                    <!-- Change PIN -->
                    <div class="space-y-4">
                        <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-key text-slate-400"></i> Secure Login PIN
                        </h4>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">New 6-Digit PIN</label>
                            <input type="password" name="pin" maxlength="6" placeholder="Leave blank to keep current" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">Confirm New PIN</label>
                            <input type="password" name="pin_confirmation" maxlength="6" placeholder="Leave blank to keep current" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-slate-900 focus:outline-none focus:border-blue-500 text-sm">
                        </div>
                    </div>

                </div>

                <!-- Footer button action -->
                <div class="pt-6 border-t border-slate-200 flex justify-end gap-3 bg-slate-50/50 -mx-6 -mb-6 p-6 md:-mx-8 md:-mb-8 md:p-8">
                    <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                        <i class="fa-solid fa-save mr-1.5"></i> Update Account Details
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
