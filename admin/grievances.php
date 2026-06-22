<?php
// Grievances Management
$page_title = 'Grievances';
require_once __DIR__ . '/auth.php';

// Handle updates (Remarks & Status toggle)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_grievance') {
    $grv_id = (int)($_POST['id'] ?? 0);
    $admin_remark = trim($_POST['admin_remark'] ?? '');
    $is_resolved = isset($_POST['is_resolved']) ? 1 : 0;
    
    if ($grv_id > 0) {
        try {
            // Fetch current details to check if email needs to be sent
            $stmt = $pdo->prepare("SELECT * FROM `grievances` WHERE `id` = ? LIMIT 1");
            $stmt->execute([$grv_id]);
            $grievance = $stmt->fetch();
            
            if ($grievance) {
                // Update
                $stmt_upd = $pdo->prepare("UPDATE `grievances` SET `admin_remark` = ?, `is_resolved` = ?, `updated_at` = NOW() WHERE `id` = ?");
                $stmt_upd->execute([$admin_remark, $is_resolved, $grv_id]);
                
                // Email Notification to Student
                $statusText = $is_resolved ? "RESOLVED" : "PENDING REVIEW";
                $emailBody = "<h3>Grievance Update Notification</h3>
                              <p>Dear {$grievance['name']},</p>
                              <p>Your registered grievance has been updated by the administration cell.</p>
                              <div style='background:#f8fafc; padding:15px; border:1px solid #e2e8f0; border-radius:8px; margin: 15px 0;'>
                                  <p><strong>Reference Code:</strong> {$grievance['ref_code']}</p>
                                  <p><strong>Category:</strong> {$grievance['category']}</p>
                                  <p><strong>Updated Status:</strong> <span style='color: " . ($is_resolved ? "#15803d" : "#b91c1c") . "; font-weight: bold;'>$statusText</span></p>
                                  <p><strong>Administrative Remarks:</strong><br>" . (!empty($admin_remark) ? nl2br(htmlspecialchars($admin_remark)) : "<em>No remarks provided yet.</em>") . "</p>
                              </div>
                              <p>You can check the live status of your grievance at any time on our website using your reference code.</p>
                              <p>Best regards,<br>" . ($settings['college_name'] ?? 'BCA College') . " Administration</p>";
                              
                sendEmail($grievance['email'], "Grievance Update: " . $grievance['ref_code'], $emailBody);
                
                $_SESSION['success_message'] = "Grievance status and remarks updated successfully!";
            } else {
                $_SESSION['error_message'] = "Grievance record not found.";
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Failed to update grievance: " . $e->getMessage();
        }
    }
    header('Location: ' . url('admin/grievances.php'));
    exit;
}

// Handle Delete Action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $grv_id = (int)$_GET['id'];
    if ($grv_id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM `grievances` WHERE `id` = ?");
            $stmt->execute([$grv_id]);
            $_SESSION['success_message'] = "Grievance deleted successfully.";
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Failed to delete: " . $e->getMessage();
        }
    }
    header('Location: ' . url('admin/grievances.php'));
    exit;
}

// Filtering & Search
$search = trim($_GET['search'] ?? '');
$filter_status = $_GET['status'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 15;
$offset = ($page - 1) * $limit;

try {
    $where = [];
    $params = [];
    
    if (!empty($search)) {
        $where[] = "(`ref_code` LIKE ? OR `name` LIKE ? OR `email` LIKE ? OR `student_id` LIKE ? OR `phone` LIKE ? OR `message` LIKE ?)";
        $search_param = '%' . $search . '%';
        array_push($params, $search_param, $search_param, $search_param, $search_param, $search_param, $search_param);
    }
    
    if ($filter_status !== '') {
        $where[] = "`is_resolved` = ?";
        $params[] = (int)$filter_status;
    }
    
    $where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    
    // Count Total
    $count_sql = "SELECT COUNT(*) FROM `grievances` $where_sql";
    $stmt_count = $pdo->prepare($count_sql);
    $stmt_count->execute($params);
    $total_records = $stmt_count->fetchColumn();
    $total_pages = ceil($total_records / $limit);
    if ($total_pages < 1) $total_pages = 1;
    
    // Fetch Data
    $sql = "SELECT * FROM `grievances` $where_sql ORDER BY `created_at` DESC LIMIT $limit OFFSET $offset";
    $stmt_data = $pdo->prepare($sql);
    $stmt_data->execute($params);
    $grievances = $stmt_data->fetchAll();
} catch (Exception $e) {
    die("Database Query failed: " . $e->getMessage());
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6" x-data="{ 
    selectedGrievance: null,
    adminRemark: '',
    isResolved: false,
    openGrievance(grv) {
        this.selectedGrievance = grv;
        this.adminRemark = grv.admin_remark || '';
        this.isResolved = grv.is_resolved == 1;
    }
}">
    <!-- Header Page Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Student Grievances</h2>
            <p class="text-sm text-slate-500 mt-1">Review student issues, write administrative updates, resolve complaints, and notify stakeholders.</p>
        </div>
        <!-- Filtering & Search Form -->
        <form action="<?php echo url('admin/grievances.php'); ?>" method="GET" class="flex flex-wrap gap-2 items-center">
            <select name="status" class="bg-white border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 focus:outline-none">
                <option value="">All Statuses</option>
                <option value="0" <?php echo $filter_status === '0' ? 'selected' : ''; ?>>Pending</option>
                <option value="1" <?php echo $filter_status === '1' ? 'selected' : ''; ?>>Resolved</option>
            </select>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Ref Code, Student ID, Message..." class="bg-white border border-slate-350 rounded-xl px-4 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-500 w-60 shadow-sm">
            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                <i class="fa-solid fa-filter"></i> Apply
            </button>
            <?php if(!empty($search) || $filter_status !== ''): ?>
                <a href="<?php echo url('admin/grievances.php'); ?>" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-bold text-sm transition-colors">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Listings Panel -->
    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-500 font-bold uppercase text-xs">
                        <th class="py-4 px-6">Ref Code</th>
                        <th class="py-4 px-6">Student Information</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Complaint Description</th>
                        <th class="py-4 px-6">Submission Date</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if(empty($grievances)): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-shield-heart text-4xl mb-3 block opacity-30"></i>
                                No grievances registered.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($grievances as $grv): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors <?php echo !$grv['is_resolved'] ? 'bg-red-50/10 font-semibold' : ''; ?>">
                                <td class="py-4 px-6 font-mono font-bold text-xs text-indigo-700">
                                    <?php echo htmlspecialchars($grv['ref_code']); ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900"><?php echo htmlspecialchars($grv['name']); ?></div>
                                    <div class="text-xs text-slate-400 font-normal mt-0.5"><?php echo htmlspecialchars($grv['role']); ?> <?php echo !empty($grv['student_id']) ? '(ID: ' . htmlspecialchars($grv['student_id']) . ')' : ''; ?></div>
                                    <div class="text-[11px] text-slate-400 font-normal"><?php echo htmlspecialchars($grv['email']); ?> | <?php echo htmlspecialchars($grv['phone']); ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-block px-2.5 py-1 rounded bg-slate-100 text-slate-600 text-xs font-semibold"><?php echo htmlspecialchars($grv['category']); ?></span>
                                </td>
                                <td class="py-4 px-6 max-w-[240px] truncate text-slate-500">
                                    <?php echo htmlspecialchars($grv['message']); ?>
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-400">
                                    <?php echo date('d M Y h:i A', strtotime($grv['created_at'])); ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php if($grv['is_resolved']): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">Resolved</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 animate-pulse">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click='openGrievance(<?php echo json_encode($grv); ?>)' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Manage grievance">
                                            <i class="fa-solid fa-edit text-xs"></i>
                                        </button>
                                        <a href="<?php echo url('admin/grievances.php?action=delete&id=' . $grv['id']); ?>" onclick="return confirm('Are you sure you want to delete this grievance permanently?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Delete">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <?php if($total_pages > 1): ?>
            <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center text-xs font-semibold text-slate-500">
                <span>Showing page <?php echo $page; ?> of <?php echo $total_pages; ?> (Total: <?php echo $total_records; ?> complaints)</span>
                <div class="flex gap-1.5">
                    <?php if($page > 1): ?>
                        <a href="<?php echo url('admin/grievances.php?page=' . ($page-1) . '&search=' . urlencode($search) . '&status=' . $filter_status); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">&laquo; Prev</a>
                    <?php endif; ?>
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="<?php echo url('admin/grievances.php?page=' . $i . '&search=' . urlencode($search) . '&status=' . $filter_status); ?>" class="px-3 py-1.5 border rounded-lg transition-colors <?php echo $i === $page ? 'bg-blue-600 border-blue-600 text-white shadow-sm' : 'border-slate-350 hover:bg-white bg-white'; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if($page < $total_pages): ?>
                        <a href="<?php echo url('admin/grievances.php?page=' . ($page+1) . '&search=' . urlencode($search) . '&status=' . $filter_status); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Grievance Management Modal (AlpineJS) -->
    <div x-show="selectedGrievance" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden border border-slate-100 flex flex-col max-h-[90vh]" @click.outside="selectedGrievance = null">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-slate-800 text-base flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-indigo-650"></i> Review Grievance
                </h3>
                <button @click="selectedGrievance = null" class="w-8 h-8 rounded-full hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Content (Form) -->
            <form action="<?php echo url('admin/grievances.php'); ?>" method="POST" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" name="action" value="update_grievance">
                <input type="hidden" name="id" :value="selectedGrievance ? selectedGrievance.id : ''">

                <!-- Modal Body (Scrollable) -->
                <div class="p-6 overflow-y-auto space-y-6 flex-1 text-sm">
                    <!-- Metadata table -->
                    <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ref Code</span>
                            <span class="font-mono font-bold text-indigo-700" x-text="selectedGrievance ? selectedGrievance.ref_code : ''"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Category</span>
                            <span class="font-bold text-slate-850" x-text="selectedGrievance ? selectedGrievance.category : ''"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Student Name</span>
                            <span class="font-bold text-slate-800" x-text="selectedGrievance ? selectedGrievance.name : ''"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Role & ID</span>
                            <span class="font-semibold text-slate-700" x-text="selectedGrievance ? (selectedGrievance.role + ' ' + (selectedGrievance.student_id ? '[ID: ' + selectedGrievance.student_id + ']' : '')) : ''"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Address</span>
                            <span class="font-semibold text-slate-700" x-text="selectedGrievance ? selectedGrievance.email : ''"></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Phone / Contact</span>
                            <span class="font-semibold text-slate-700" x-text="selectedGrievance ? selectedGrievance.phone : ''"></span>
                        </div>
                    </div>

                    <!-- Message text -->
                    <div class="space-y-1.5">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Complaint Message Description</span>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-slate-650 leading-relaxed whitespace-pre-wrap select-text font-medium" x-text="selectedGrievance ? selectedGrievance.message : ''"></div>
                    </div>

                    <!-- Action Fields (Remarks + status) -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <h4 class="font-bold text-slate-800 text-sm">Administrative Action</h4>
                        
                        <!-- Toggle Resolution Status -->
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_resolved" x-model="isResolved" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:height-5 after:width-5 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            <span class="text-sm font-bold text-slate-800" :class="isResolved ? 'text-green-700' : 'text-slate-500'">Mark as Resolved</span>
                        </div>

                        <!-- Remarks Text Area -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700">Official Administrative Remark</label>
                            <textarea name="admin_remark" x-model="adminRemark" rows="4" placeholder="Enter resolution explanation or communication log..." class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-blue-500 text-sm"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3 shrink-0">
                    <button type="button" @click="selectedGrievance = null" class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-xl font-bold text-sm shadow-sm transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                        <i class="fa-solid fa-check-circle mr-1"></i> Save Resolution
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
