<?php
// Admin Dashboard
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

// Fetch Metrics
$counts = [
    'programs' => 0,
    'courses' => 0,
    'notices' => 0,
    'news_events' => 0,
    'payment_options' => 0,
    'other_fees' => 0,
    'gallery' => 0,
    'facilities' => 0,
    'grievances_pending' => 0,
    'messages_unread' => 0,
];

try {
    $counts['programs'] = $pdo->query("SELECT COUNT(*) FROM `professional_programs`")->fetchColumn();
    $counts['courses'] = $pdo->query("SELECT COUNT(*) FROM `courses`")->fetchColumn();
    $counts['notices'] = $pdo->query("SELECT COUNT(*) FROM `notices`")->fetchColumn();
    $counts['news_events'] = $pdo->query("SELECT COUNT(*) FROM `news_events`")->fetchColumn();
    $counts['payment_options'] = $pdo->query("SELECT COUNT(*) FROM `payment_options`")->fetchColumn();
    $counts['other_fees'] = $pdo->query("SELECT COUNT(*) FROM `program_other_fees`")->fetchColumn();
    $counts['gallery'] = $pdo->query("SELECT COUNT(*) FROM `galleries`")->fetchColumn();
    $counts['facilities'] = $pdo->query("SELECT COUNT(*) FROM `facilities`")->fetchColumn();
    $counts['grievances_pending'] = $pdo->query("SELECT COUNT(*) FROM `grievances` WHERE `is_resolved` = 0")->fetchColumn();
    $counts['messages_unread'] = $pdo->query("SELECT COUNT(*) FROM `contact_messages` WHERE `is_read` = 0")->fetchColumn();
} catch (Exception $e) {
    error_log("Dashboard query error: " . $e->getMessage());
}

// Fetch 5 Recent Contact Messages
$recent_messages = [];
try {
    $recent_messages = $pdo->query("SELECT * FROM `contact_messages` ORDER BY `created_at` DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {}

// Fetch 5 Recent Grievances
$recent_grievances = [];
try {
    $recent_grievances = $pdo->query("SELECT * FROM `grievances` ORDER BY `created_at` DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {}

// Fetch monthly counts for chart (last 6 months)
$chart_months = [];
$chart_messages = [];
$chart_grievances = [];

try {
    // Generate past 6 months dynamic labels
    for ($i = 5; $i >= 0; $i--) {
        $month_start = date('Y-m-01 00:00:00', strtotime("-$i months"));
        $month_end = date('Y-m-t 23:59:59', strtotime("-$i months"));
        $month_name = date('M Y', strtotime("-$i months"));
        
        $chart_months[] = $month_name;
        
        // Count messages
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `contact_messages` WHERE `created_at` >= ? AND `created_at` <= ?");
        $stmt->execute([$month_start, $month_end]);
        $chart_messages[] = (int)$stmt->fetchColumn();
        
        // Count grievances
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM `grievances` WHERE `created_at` >= ? AND `created_at` <= ?");
        $stmt->execute([$month_start, $month_end]);
        $chart_grievances[] = (int)$stmt->fetchColumn();
    }
} catch (Exception $e) {
    // Fallback data if queries fail
    $chart_months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $chart_messages = [0, 0, 0, 0, 0, 0];
    $chart_grievances = [0, 0, 0, 0, 0, 0];
}
// Calculate time-based greeting
$hour = (int)date('G');
if ($hour >= 5 && $hour < 12) {
    $greeting = "🌅 Good Morning";
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "☀️ Good Afternoon";
} else {
    $greeting = "🌙 Good Evening";
}
?>

<div class="space-y-8">
    <!-- Top Greeting Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 to-indigo-800 p-6 md:p-8 shadow-md">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white/10 blur-xl"></div>
        <div class="absolute -left-10 -bottom-10 w-40 h-40 rounded-full bg-white/10 blur-xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-white"><?php echo $greeting; ?>, <?php echo htmlspecialchars($adminName); ?>!</h1>
                <p class="text-blue-100 text-sm md:text-base mt-2 max-w-2xl">
                    Manage your college website updates, admissions resources, student inquiries, academic programs, and settings panel efficiently.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-3">
                <a href="<?php echo url('admin/settings.php'); ?>" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold text-sm transition-all border border-white/20 flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-xs"></i> Settings
                </a>
                <a href="<?php echo url('/'); ?>" target="_blank" class="px-5 py-2.5 bg-white text-blue-700 hover:bg-blue-50 rounded-xl font-bold text-sm transition-all shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-globe text-xs"></i> Visit Website
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <?php
    $dashboardCards = [
        ['label' => 'Home Courses', 'hint' => 'Homepage cards', 'count' => $counts['courses'], 'url' => 'admin/crud.php?type=courses', 'icon' => 'fa-solid fa-book-open', 'accent' => 'indigo'],
        ['label' => 'News & Events', 'hint' => 'Public notice page', 'count' => $counts['news_events'], 'url' => 'admin/crud.php?type=news_events', 'icon' => 'fa-solid fa-calendar-check', 'accent' => 'cyan'],
        ['label' => 'Notices', 'hint' => 'Ticker notices', 'count' => $counts['notices'], 'url' => 'admin/crud.php?type=notices', 'icon' => 'fa-solid fa-bullhorn', 'accent' => 'teal'],
        ['label' => 'Gallery Photos', 'hint' => 'Campus media', 'count' => $counts['gallery'], 'url' => 'admin/crud.php?type=galleries', 'icon' => 'fa-solid fa-images', 'accent' => 'fuchsia'],
        ['label' => 'Facilities', 'hint' => 'Infrastructure', 'count' => $counts['facilities'], 'url' => 'admin/crud.php?type=facilities', 'icon' => 'fa-solid fa-building-columns', 'accent' => 'sky'],
        ['label' => 'Programs', 'hint' => 'Academic setup', 'count' => $counts['programs'], 'url' => 'admin/crud.php?type=professional_programs', 'icon' => 'fa-solid fa-graduation-cap', 'accent' => 'blue'],
        ['label' => 'Payment Options', 'hint' => 'Fee payment plans', 'count' => $counts['payment_options'], 'url' => 'admin/crud.php?type=payment_options', 'icon' => 'fa-solid fa-credit-card', 'accent' => 'violet'],
        ['label' => 'Other Fees', 'hint' => 'Extra charges', 'count' => $counts['other_fees'], 'url' => 'admin/crud.php?type=program_other_fees', 'icon' => 'fa-solid fa-receipt', 'accent' => 'emerald'],
        ['label' => 'Backups', 'hint' => 'Site safety restore', 'count' => count(glob(BASE_PATH . '/backups/*.{zip,sql}', GLOB_BRACE) ?: []), 'url' => 'admin/backup-restore.php', 'icon' => 'fa-solid fa-database', 'accent' => 'slate'],
        ['label' => 'Unread Enq.', 'hint' => 'Student messages', 'count' => $counts['messages_unread'], 'url' => 'admin/messages.php', 'icon' => 'fa-solid fa-envelope', 'accent' => 'amber', 'alert' => $counts['messages_unread'] > 0],
        ['label' => 'Pending Griev.', 'hint' => 'Needs attention', 'count' => $counts['grievances_pending'], 'url' => 'admin/grievances.php', 'icon' => 'fa-solid fa-circle-exclamation', 'accent' => 'red', 'alert' => $counts['grievances_pending'] > 0],
    ];

    $accentClasses = [
        'blue' => ['bar' => 'bg-blue-600', 'icon' => 'bg-blue-50 text-blue-600', 'hover' => 'group-hover:text-blue-600', 'soft' => 'bg-blue-50 text-blue-700'],
        'indigo' => ['bar' => 'bg-indigo-600', 'icon' => 'bg-indigo-50 text-indigo-600', 'hover' => 'group-hover:text-indigo-600', 'soft' => 'bg-indigo-50 text-indigo-700'],
        'teal' => ['bar' => 'bg-teal-600', 'icon' => 'bg-teal-50 text-teal-600', 'hover' => 'group-hover:text-teal-600', 'soft' => 'bg-teal-50 text-teal-700'],
        'cyan' => ['bar' => 'bg-cyan-600', 'icon' => 'bg-cyan-50 text-cyan-600', 'hover' => 'group-hover:text-cyan-600', 'soft' => 'bg-cyan-50 text-cyan-700'],
        'violet' => ['bar' => 'bg-violet-600', 'icon' => 'bg-violet-50 text-violet-600', 'hover' => 'group-hover:text-violet-600', 'soft' => 'bg-violet-50 text-violet-700'],
        'emerald' => ['bar' => 'bg-emerald-600', 'icon' => 'bg-emerald-50 text-emerald-600', 'hover' => 'group-hover:text-emerald-600', 'soft' => 'bg-emerald-50 text-emerald-700'],
        'fuchsia' => ['bar' => 'bg-fuchsia-600', 'icon' => 'bg-fuchsia-50 text-fuchsia-600', 'hover' => 'group-hover:text-fuchsia-600', 'soft' => 'bg-fuchsia-50 text-fuchsia-700'],
        'sky' => ['bar' => 'bg-sky-600', 'icon' => 'bg-sky-50 text-sky-600', 'hover' => 'group-hover:text-sky-600', 'soft' => 'bg-sky-50 text-sky-700'],
        'red' => ['bar' => 'bg-red-600', 'icon' => 'bg-red-50 text-red-600', 'hover' => 'group-hover:text-red-600', 'soft' => 'bg-red-50 text-red-700'],
        'amber' => ['bar' => 'bg-amber-500', 'icon' => 'bg-amber-50 text-amber-600', 'hover' => 'group-hover:text-amber-600', 'soft' => 'bg-amber-50 text-amber-700'],
        'slate' => ['bar' => 'bg-slate-700', 'icon' => 'bg-slate-100 text-slate-700', 'hover' => 'group-hover:text-slate-700', 'soft' => 'bg-slate-100 text-slate-700'],
    ];
    ?>
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
        <div>
            <h2 class="text-lg font-extrabold text-slate-800">Website Editing Shortcuts</h2>
            <p class="text-xs text-slate-400 mt-1">Most-used website update sections are arranged first for faster editing.</p>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($dashboardCards as $card): ?>
            <?php
            $classes = $accentClasses[$card['accent']] ?? $accentClasses['blue'];
            $alertClass = !empty($card['alert']) ? 'ring-2 ring-' . $card['accent'] . '-500/20' : '';
            ?>
            <a href="<?php echo url($card['url']); ?>" class="glass-panel relative overflow-hidden p-5 min-h-[150px] flex flex-col justify-between transition-all hover:-translate-y-1 hover:shadow-xl no-underline group <?php echo $alertClass; ?>">
                <span class="absolute inset-x-0 top-0 h-1 <?php echo $classes['bar']; ?>"></span>
                <div class="flex items-start justify-between gap-4">
                    <div class="w-12 h-12 rounded-2xl <?php echo $classes['icon']; ?> flex items-center justify-center text-xl shadow-inner font-bold <?php echo !empty($card['alert']) ? 'animate-pulse' : ''; ?>">
                        <i class="<?php echo htmlspecialchars($card['icon']); ?>"></i>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold <?php echo $classes['soft']; ?>">
                        Manage <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </span>
                </div>
                <div class="mt-5">
                    <div class="flex items-end justify-between gap-3">
                        <span class="text-3xl font-black text-slate-850 leading-none"><?php echo (int)$card['count']; ?></span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-slate-250 <?php echo $classes['hover']; ?> transition-colors"></i>
                    </div>
                    <span class="block text-sm font-extrabold text-slate-750 mt-3 leading-tight"><?php echo htmlspecialchars($card['label']); ?></span>
                    <span class="block text-xs font-semibold text-slate-400 mt-1"><?php echo htmlspecialchars($card['hint']); ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Chart Panel -->
    <div class="glass-panel p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Traffic & Communications</h3>
                <p class="text-xs text-slate-400 mt-1">Comparison of student inquiries and grievances registered over the last 6 months</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <span class="flex items-center gap-1.5 text-blue-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Inquiries
                </span>
                <span class="flex items-center gap-1.5 text-red-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Grievances
                </span>
            </div>
        </div>
        
        <div id="chart-area" class="w-full h-80"></div>
    </div>

    <!-- Recent Enquiries & Grievances Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Recent Messages (Enquiries) -->
        <div class="glass-panel p-6 flex flex-col">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4 shrink-0">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-envelope-open-text text-blue-600 text-lg"></i>
                    <h3 class="font-bold text-slate-800 text-base">Recent Enquiries</h3>
                </div>
                <a href="<?php echo url('admin/messages.php'); ?>" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors">View All</a>
            </div>
            <div class="flex-1 overflow-x-auto">
                <?php if (empty($recent_messages)): ?>
                    <div class="py-8 text-center text-slate-400 text-sm">
                        <i class="fa-solid fa-inbox text-3xl mb-3 block opacity-40"></i>
                        No enquiries received yet.
                    </div>
                <?php else: ?>
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="text-slate-400 font-bold text-xs uppercase border-b border-slate-100">
                                <th class="py-2.5">Sender</th>
                                <th class="py-2.5">Subject</th>
                                <th class="py-2.5">Date</th>
                                <th class="py-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php foreach ($recent_messages as $msg): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-3 font-semibold text-slate-700">
                                        <div class="max-w-[150px] truncate" title="<?php echo htmlspecialchars($msg['name']); ?>"><?php echo htmlspecialchars($msg['name']); ?></div>
                                        <span class="text-xs font-normal text-slate-400"><?php echo htmlspecialchars($msg['phone']); ?></span>
                                    </td>
                                    <td class="py-3 text-slate-500 max-w-[200px] truncate" title="<?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?>">
                                        <?php echo htmlspecialchars($msg['subject'] ?: '(No Subject)'); ?>
                                    </td>
                                    <td class="py-3 text-slate-400 text-xs">
                                        <?php echo date('d M Y', strtotime($msg['created_at'])); ?>
                                    </td>
                                    <td class="py-3 text-right">
                                        <?php if ($msg['is_read']): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Read</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">New</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Grievances -->
        <div class="glass-panel p-6 flex flex-col">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4 shrink-0">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                    <h3 class="font-bold text-slate-800 text-base">Recent Grievances</h3>
                </div>
                <a href="<?php echo url('admin/grievances.php'); ?>" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors">View All</a>
            </div>
            <div class="flex-1 overflow-x-auto">
                <?php if (empty($recent_grievances)): ?>
                    <div class="py-8 text-center text-slate-400 text-sm">
                        <i class="fa-solid fa-shield text-3xl mb-3 block opacity-40"></i>
                        No complaints registered.
                    </div>
                <?php else: ?>
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="text-slate-400 font-bold text-xs uppercase border-b border-slate-100">
                                <th class="py-2.5">Ref Code</th>
                                <th class="py-2.5">Student</th>
                                <th class="py-2.5">Category</th>
                                <th class="py-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php foreach ($recent_grievances as $grv): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-3 font-mono font-bold text-indigo-600 text-xs">
                                        <?php echo htmlspecialchars($grv['ref_code']); ?>
                                    </td>
                                    <td class="py-3 font-semibold text-slate-700">
                                        <div class="max-w-[140px] truncate" title="<?php echo htmlspecialchars($grv['name']); ?>"><?php echo htmlspecialchars($grv['name']); ?></div>
                                        <span class="text-xs font-normal text-slate-400"><?php echo htmlspecialchars($grv['role']); ?></span>
                                    </td>
                                    <td class="py-3 text-slate-500 text-xs max-w-[150px] truncate" title="<?php echo htmlspecialchars($grv['category']); ?>">
                                        <?php echo htmlspecialchars($grv['category']); ?>
                                    </td>
                                    <td class="py-3 text-right">
                                        <?php if ($grv['is_resolved']): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">Resolved</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 animate-pulse">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Import ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var options = {
            series: [{
                name: 'Inquiries',
                data: <?php echo json_encode($chart_messages); ?>
            }, {
                name: 'Grievances',
                data: <?php echo json_encode($chart_grievances); ?>
            }],
            chart: {
                height: 320,
                type: 'area',
                toolbar: {
                    show: false
                },
                fontFamily: 'Inter, sans-serif'
            },
            colors: ['#2563eb', '#ef4444'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.35,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 4,
                padding: {
                    left: 10,
                    right: 10,
                    top: 0,
                    bottom: 0
                }
            },
            xaxis: {
                categories: <?php echo json_encode($chart_months); ?>,
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                },
                labels: {
                    style: {
                        colors: '#94a3b8',
                        fontWeight: 600
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#94a3b8',
                        fontWeight: 600
                    }
                }
            },
            tooltip: {
                x: {
                    format: 'dd/MM/yy HH:mm'
                },
            },
        };

        var chart = new ApexCharts(document.querySelector("#chart-area"), options);
        chart.render();
    });
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
