<?php
// Contact Messages Management
$page_title = 'Inquiries';
require_once __DIR__ . '/auth.php';

// Handle Action Updates (Read / Unread / Delete)
$action = $_GET['action'] ?? '';
$msg_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($msg_id > 0 && !empty($action)) {
    try {
        if ($action === 'read') {
            $stmt = $pdo->prepare("UPDATE `contact_messages` SET `is_read` = 1, `updated_at` = NOW() WHERE `id` = ?");
            $stmt->execute([$msg_id]);
            $_SESSION['success_message'] = "Message marked as read.";
        } elseif ($action === 'unread') {
            $stmt = $pdo->prepare("UPDATE `contact_messages` SET `is_read` = 0, `updated_at` = NOW() WHERE `id` = ?");
            $stmt->execute([$msg_id]);
            $_SESSION['success_message'] = "Message marked as unread.";
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM `contact_messages` WHERE `id` = ?");
            $stmt->execute([$msg_id]);
            $_SESSION['success_message'] = "Message deleted successfully.";
        }
        // Redirect to clean URL
        header('Location: ' . url('admin/messages.php'));
        exit;
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Action failed: " . $e->getMessage();
    }
}

// Pagination & Search
$search = trim($_GET['search'] ?? '');
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 15;
$offset = ($page - 1) * $limit;

try {
    $where = '';
    $params = [];
    if (!empty($search)) {
        $where = "WHERE `name` LIKE ? OR `email` LIKE ? OR `phone` LIKE ? OR `subject` LIKE ? OR `message` LIKE ?";
        $search_param = '%' . $search . '%';
        $params = [$search_param, $search_param, $search_param, $search_param, $search_param];
    }
    
    // Count Total
    $count_sql = "SELECT COUNT(*) FROM `contact_messages` $where";
    $stmt_count = $pdo->prepare($count_sql);
    $stmt_count->execute($params);
    $total_records = $stmt_count->fetchColumn();
    $total_pages = ceil($total_records / $limit);
    if ($total_pages < 1) $total_pages = 1;
    
    // Fetch Results
    $sql = "SELECT * FROM `contact_messages` $where ORDER BY `created_at` DESC LIMIT $limit OFFSET $offset";
    $stmt_data = $pdo->prepare($sql);
    $stmt_data->execute($params);
    $messages = $stmt_data->fetchAll();
} catch (Exception $e) {
    die("Database Query failed: " . $e->getMessage());
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="space-y-6" x-data="{ 
    selectedMessage: null,
    viewMessage(msg) {
        this.selectedMessage = msg;
        if (msg.is_read == 0) {
            // Silently mark as read in background or reload to update unread badge
            window.location.href = '<?php echo url('admin/messages.php'); ?>?id=' + msg.id + '&action=read';
        }
    }
}">
    <!-- Title Area -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Contact Enquiries</h2>
            <p class="text-sm text-slate-500 mt-1">Review and manage communications sent by visitors and prospective students via the contact form.</p>
        </div>
        <!-- Search bar -->
        <form action="<?php echo url('admin/messages.php'); ?>" method="GET" class="flex gap-2">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name, phone, subject..." class="bg-white border border-slate-350 rounded-xl px-4 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-500 w-64 shadow-sm">
            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors">
                <i class="fa-solid fa-search"></i> Search
            </button>
            <?php if(!empty($search)): ?>
                <a href="<?php echo url('admin/messages.php'); ?>" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-bold text-sm transition-colors">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Data Panel -->
    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-500 font-bold uppercase text-xs">
                        <th class="py-4 px-6">Sender Details</th>
                        <th class="py-4 px-6">Subject</th>
                        <th class="py-4 px-6">Message Snippet</th>
                        <th class="py-4 px-6">Date Received</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if(empty($messages)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-envelope-open text-4xl mb-3 block opacity-30"></i>
                                No contact enquiries found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($messages as $msg): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors <?php echo !$msg['is_read'] ? 'bg-blue-50/20 font-semibold' : ''; ?>">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900"><?php echo htmlspecialchars($msg['name']); ?></div>
                                    <div class="text-xs text-slate-400 font-normal mt-0.5"><?php echo htmlspecialchars($msg['email']); ?></div>
                                    <div class="text-xs text-slate-400 font-normal"><?php echo htmlspecialchars($msg['phone']); ?></div>
                                </td>
                                <td class="py-4 px-6 max-w-[200px] truncate" title="<?php echo htmlspecialchars($msg['subject']); ?>">
                                    <?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?>
                                </td>
                                <td class="py-4 px-6 max-w-[280px] truncate text-slate-500">
                                    <?php echo htmlspecialchars($msg['message']); ?>
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-400">
                                    <?php echo date('d M Y h:i A', strtotime($msg['created_at'])); ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php if($msg['is_read']): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Read</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 animate-pulse">New</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click='viewMessage(<?php echo json_encode($msg); ?>)' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Read message">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </button>
                                        <?php if($msg['is_read']): ?>
                                            <a href="<?php echo url('admin/messages.php?id=' . $msg['id'] . '&action=unread'); ?>" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition-colors" title="Mark as unread">
                                                <i class="fa-solid fa-envelope text-xs"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?php echo url('admin/messages.php?id=' . $msg['id'] . '&action=delete'); ?>" onclick="return confirm('Are you sure you want to delete this enquiry permanently?')" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Delete">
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
                <span>Showing page <?php echo $page; ?> of <?php echo $total_pages; ?> (Total: <?php echo $total_records; ?> enquiries)</span>
                <div class="flex gap-1.5">
                    <?php if($page > 1): ?>
                        <a href="<?php echo url('admin/messages.php?page=' . ($page-1) . '&search=' . urlencode($search)); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">&laquo; Prev</a>
                    <?php endif; ?>
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="<?php echo url('admin/messages.php?page=' . $i . '&search=' . urlencode($search)); ?>" class="px-3 py-1.5 border rounded-lg transition-colors <?php echo $i === $page ? 'bg-blue-600 border-blue-600 text-white shadow-sm' : 'border-slate-350 hover:bg-white bg-white'; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if($page < $total_pages): ?>
                        <a href="<?php echo url('admin/messages.php?page=' . ($page+1) . '&search=' . urlencode($search)); ?>" class="px-3 py-1.5 border border-slate-350 rounded-lg hover:bg-white transition-colors bg-white shadow-sm">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Message Detail Modal (AlpineJS) -->
    <div x-show="selectedMessage" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden border border-slate-100 flex flex-col max-h-[85vh]" @click.outside="selectedMessage = null">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-slate-800 text-base flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-blue-600"></i> Enquiry Details
                </h3>
                <button @click="selectedMessage = null" class="w-8 h-8 rounded-full hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 overflow-y-auto space-y-6 flex-1 text-sm">
                <!-- Metadata -->
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sender Name</span>
                        <span class="font-bold text-slate-800" x-text="selectedMessage ? selectedMessage.name : ''"></span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Date Received</span>
                        <span class="font-semibold text-slate-700" x-text="selectedMessage ? new Date(selectedMessage.created_at).toLocaleString() : ''"></span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Address</span>
                        <a :href="'mailto:' + (selectedMessage ? selectedMessage.email : '')" class="text-blue-600 hover:underline font-semibold" x-text="selectedMessage ? selectedMessage.email : ''"></a>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Phone Number</span>
                        <span class="font-semibold text-slate-700" x-text="selectedMessage ? selectedMessage.phone : ''"></span>
                    </div>
                </div>

                <!-- Subject -->
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Subject</span>
                    <h4 class="text-base font-extrabold text-slate-800" x-text="selectedMessage ? (selectedMessage.subject || '(No Subject)') : ''"></h4>
                </div>

                <!-- Message body -->
                <div class="space-y-1.5">
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Message Description</span>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-slate-650 leading-relaxed whitespace-pre-wrap select-text font-medium" x-text="selectedMessage ? selectedMessage.message : ''"></div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-between items-center shrink-0">
                <a :href="'mailto:' + (selectedMessage ? selectedMessage.email : '')" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-sm shadow-md transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-reply text-xs"></i> Reply by Email
                </a>
                <button @click="selectedMessage = null" class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-xl font-bold text-sm shadow-sm transition-colors">
                    Close Window
                </button>
            </div>

        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
