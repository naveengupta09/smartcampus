<?php
// Admin Header Layout
require_once dirname(__DIR__) . '/auth.php';

$layoutUnreadMessagesCount = 0;
$layoutPendingGrievancesCount = 0;
try {
    $layoutUnreadMessagesCount = $pdo->query("SELECT COUNT(*) FROM `contact_messages` WHERE `is_read` = 0")->fetchColumn();
    $layoutPendingGrievancesCount = $pdo->query("SELECT COUNT(*) FROM `grievances` WHERE `is_resolved` = 0")->fetchColumn();
} catch (Exception $e) {}

$global_settings = $settings;
$collegeName = $settings['college_name'] ?? 'COLLEGE NAME';
$collegeShortName = $settings['college_short_name'] ?? 'College';
$brandLogo = isset($settings['header_logo']) && !empty($settings['header_logo'])
    ? asset($settings['header_logo'])
    : (isset($settings['footer_logo']) && !empty($settings['footer_logo'])
        ? asset($settings['footer_logo'])
        : asset('assets/college-logo.png'));
$logo = isset($settings['college_square_logo']) && !empty($settings['college_square_logo'])
    ? asset($settings['college_square_logo'])
    : (isset($settings['header_logo']) && !empty($settings['header_logo'])
        ? asset($settings['header_logo'])
        : asset('assets/images/rightimage-logo.webp'));

$adminName = $_SESSION['admin_name'] ?? 'Admin';

function isMenuTabActive($pages, $types = []) {
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    $currentType = $_GET['type'] ?? '';
    
    if (!is_array($pages)) {
        $pages = [$pages];
    }
    
    if (in_array($currentScript, $pages)) {
        if (empty($types)) {
            return true;
        }
        if (in_array($currentType, $types)) {
            return true;
        }
    }
    return false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        $adminDashboardTitle = trim($settings['admin_dashboard_title'] ?? '');
        echo ($adminDashboardTitle !== '') ? htmlspecialchars($adminDashboardTitle) . ' | ' : '';
        echo isset($page_title) ? htmlspecialchars($page_title) : 'Admin Dashboard'; 
    ?> - <?php echo htmlspecialchars($collegeShortName); ?></title>
    <!-- Favicon -->
    <link rel="icon" href="<?php echo isset($settings['college_square_logo']) && !empty($settings['college_square_logo']) ? asset($settings['college_square_logo']) : asset('favicon.ico'); ?>">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1d4ed8', // blue-700
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f1f5f9; color: #1e293b; }
        
        /* Sidebar styling */
        .sidebar {
            background: linear-gradient(180deg, #eaf3ff 0%, #dfeaf7 100%);
            box-shadow: inset -1px 0 0 rgba(148, 163, 184, 0.28), 10px 0 28px -26px rgba(15, 23, 42, 0.45);
        }
        .sidebar-link {
            transition: all 0.2s ease;
            border-radius: 9999px; /* Pill shape */
            margin: 0.28rem 0.95rem;
            padding: 0.72rem 1rem;
            color: #64748b;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.68);
            color: #1d4ed8;
        }
        .sidebar-link.active {
            background-color: #2863aa;
            color: #ffffff;
            font-weight: 800;
            box-shadow: 0 10px 22px -14px rgba(30, 64, 175, 0.85);
        }
        .sidebar-link.active i {
            color: #facc15;
        }
        
        /* Sub links */
        .sub-link {
            color: #6b7280;
            border-radius: 9999px;
            margin: 0.12rem 1rem 0.12rem 2rem;
            padding: 0.58rem 0.85rem;
            font-size: 0.875rem;
            font-weight: 700;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .sub-link:hover {
            background-color: rgba(255, 255, 255, 0.62);
            color: #1d4ed8;
        }
        .sub-link.active {
            color: #2563eb;
            font-weight: 800;
            background-color: rgba(255, 255, 255, 0.72);
        }

        /* Glass panels for cards */
        .glass-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03);
        }

        /* Custom scrollbar for sidebar */
        .sidebar-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .sidebar-scroll::-webkit-scrollbar { width: 0; display: none; }
        
        /* Collapsed Sidebar adjustments */
        .sidebar-collapsed .sidebar-link {
            margin: 0.35rem auto;
            width: 3rem;
            height: 3rem;
            min-width: 3rem;
            min-height: 3rem;
            padding: 0;
            justify-content: center;
            border-radius: 9999px;
        }
        .sidebar-collapsed .sidebar-link.active {
            width: 3rem;
            height: 3rem;
            min-width: 3rem;
            min-height: 3rem;
            border-radius: 9999px;
            background-color: #2863aa;
            box-shadow: 0 10px 22px -12px rgba(30, 64, 175, 0.9);
        }
        .sidebar-collapsed .sidebar-link.active i {
            color: #ffffff;
        }
        .admin-topbar {
            background: linear-gradient(180deg, #f8fbff 0%, #eef5ff 100%);
        }
    </style>
</head>
<body x-data="{ sidebarCollapsed: localStorage.getItem('adminSidebarCollapsed') === null ? true : localStorage.getItem('adminSidebarCollapsed') === 'true' }" x-init="$watch('sidebarCollapsed', value => localStorage.setItem('adminSidebarCollapsed', value ? 'true' : 'false'))" @resize.window="if (window.innerWidth < 768) { sidebarCollapsed = true; }" class="flex flex-col min-h-screen bg-[#f1f5f9]" :class="sidebarCollapsed ? 'sidebar-collapsed' : ''">

    <!-- Header Topbar (Sticky & Full Width) -->
    <header class="admin-topbar sticky top-0 h-[86px] flex items-center justify-between px-4 md:px-7 border-b border-slate-200 shrink-0 z-50 shadow-sm w-full">
        <div class="flex items-center gap-4 min-w-0">
             <div class="w-14 h-14 rounded-xl border border-slate-200 flex items-center justify-center bg-white overflow-hidden shadow-sm shrink-0 ring-4 ring-white/70">
                 <img src="<?php echo $logo; ?>" alt="Logo" class="w-11 h-11 object-contain" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode(substr($collegeShortName, 0, 1)); ?>&background=1d4ed8&color=fff'">
             </div>
             <div class="hidden sm:block min-w-0 max-w-[220px] md:max-w-[520px]">
                 <h1 class="text-[18px] md:text-[26px] font-extrabold text-[#173f63] tracking-wide uppercase leading-tight truncate" title="<?php echo htmlspecialchars($collegeName); ?>"><?php echo htmlspecialchars($collegeName); ?></h1>
                 <p class="group text-[12px] md:text-[13px] text-slate-500 font-medium truncate flex items-center gap-1.5 mt-0.5">
                     <span><?php echo htmlspecialchars($settings['admin_topbar_subtitle'] ?? ('Code: ' . ($settings['college_code'] ?? '000'))); ?></span>
                     <a href="<?php echo url('admin/settings.php?tab=panel'); ?>" title="Edit admin topbar text" class="text-blue-500 hover:text-blue-700 transition-colors opacity-70 group-hover:opacity-100">
                         <i class="fa-solid fa-pen-to-square text-[9px]"></i>
                     </a>
                 </p>
             </div>
        </div>
        
        <!-- Right Side Nav -->
        <div class="flex items-center gap-2 md:gap-3 shrink-0">
            <?php if(!empty($settings['header_erp_link'])): ?>
            <a href="<?php echo htmlspecialchars($settings['header_erp_link']); ?>" class="hidden md:flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 text-indigo-600 hover:text-white hover:bg-indigo-600 rounded-full transition-colors shadow-sm font-semibold text-sm">
                <i class="fa-solid fa-right-to-bracket text-xs"></i> ERP Login
            </a>
            <?php endif; ?>



            <!-- Live Contact Inquiries Notification Link -->
            <div class="relative">
                <a href="<?php echo url('admin/messages.php'); ?>" title="Unread Inquiries" class="w-10 h-10 md:w-11 md:h-11 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors shadow-sm bg-white">
                    <i class="fa-solid fa-envelope"></i>
                </a>
                <?php if($layoutUnreadMessagesCount > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white shadow-sm"><?php echo $layoutUnreadMessagesCount; ?></span>
                <?php endif; ?>
            </div>

            <!-- Live Grievances Notification Link -->
            <div class="relative">
                <a href="<?php echo url('admin/grievances.php'); ?>" title="Pending Grievances" class="w-10 h-10 md:w-11 md:h-11 rounded-full border border-slate-200 flex items-center justify-center text-orange-400 hover:bg-orange-50 transition-colors shadow-sm bg-white">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </a>
                <?php if($layoutPendingGrievancesCount > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white shadow-sm"><?php echo $layoutPendingGrievancesCount; ?></span>
                <?php endif; ?>
            </div>

            <!-- Global Settings Link -->
            <a href="<?php echo url('admin/settings.php'); ?>" title="Global Settings" class="w-10 h-10 md:w-11 md:h-11 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors shadow-sm bg-white">
                <i class="fa-solid fa-cog"></i>
            </a>
            
            <div class="flex items-center gap-3 border-l border-slate-200 pl-4 ml-1">
                <a href="<?php echo url('admin/profile.php'); ?>" class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm md:text-lg hover:ring-2 hover:ring-blue-300 transition-all">
                    <?php echo strtoupper(substr($adminName, 0, 1)); ?>
                </a>
                <div class="hidden md:flex flex-col justify-center">
                    <span class="text-[13px] font-bold text-slate-800 leading-tight"><?php echo htmlspecialchars($adminName); ?></span>
                    <span class="text-[11px] font-medium text-slate-500 leading-tight">Super Admin</span>
                    <span class="text-[10px] font-medium text-slate-400 leading-tight">Version 1.0.1</span>
                </div>
            </div>

            <!-- Vertical Divider & Logout Button -->
            <div class="h-6 w-px bg-slate-200 mx-1"></div>
            <a href="<?php echo url('admin/logout.php'); ?>" class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 hover:border-red-200 transition-colors shadow-sm bg-white" title="Logout">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </header>

    <!-- Bottom Container (Sidebar + Content) -->
    <div class="flex-1 flex min-w-0 relative">

        <!-- Mobile Backdrop Overlay -->
        <div 
            x-show="!sidebarCollapsed" 
            @click="sidebarCollapsed = true" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed top-[86px] inset-0 bg-slate-900/50 backdrop-blur-sm z-35 md:hidden"
            style="display: none;">
        </div>

        <!-- Sidebar -->
        <aside 
            :class="sidebarCollapsed ? '-translate-x-full md:translate-x-0 w-[280px] md:w-20' : 'translate-x-0 w-[280px] md:w-[280px]'"
            class="sidebar flex flex-col shrink-0 z-40 fixed top-[86px] bottom-0 left-0 md:sticky md:top-[86px] h-[calc(100vh-86px)] transition-all duration-300 ease-in-out">
            
            <!-- Floating Collapse/Expand Button (Desktop only) -->
            <button 
                @click="sidebarCollapsed = !sidebarCollapsed" 
                class="hidden md:flex w-8 h-8 rounded-full bg-[#2863aa] hover:bg-blue-700 text-white items-center justify-center shadow-lg absolute top-64 -right-4 z-50 border-4 border-[#dfeaf7] cursor-pointer transition-transform duration-300"
                :class="sidebarCollapsed ? 'rotate-180' : ''">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
            </button>

            <!-- Last Login Block -->
            <div class="px-4 pt-4 pb-2 shrink-0">
                <div class="flex items-center gap-3" :class="sidebarCollapsed ? 'justify-center' : ''">
                     <div class="w-9 h-9 text-[#2863aa] flex items-center justify-center shrink-0">
                         <i class="fa-solid fa-check-to-slot text-3xl leading-none"></i>
                     </div>
                     <div x-show="!sidebarCollapsed" class="min-w-0 whitespace-nowrap">
                         <span class="text-[12px] font-black text-slate-900 uppercase tracking-tight">Last Login Time</span>
                         <span class="text-[12px] font-black text-[#2863aa] ml-1"><?php echo date('h:i A'); ?></span>
                     </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 sidebar-scroll overflow-y-auto pt-1 pb-4 flex flex-col gap-1">
                
                <a href="<?php echo url('admin/dashboard.php'); ?>" class="sidebar-link <?php echo isMenuTabActive('dashboard.php') ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Dashboard' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-house text-lg w-6 text-center"></i> 
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Dashboard</span>
                    </div>
                </a>

                <!-- Academic Management -->
                <?php
                $isAcademicsActive = isMenuTabActive('crud.php', ['professional_programs', 'curriculums', 'program_fees', 'program_other_fees', 'payment_options', 'course_year_cards']);
                ?>
                <div x-data="{ open: <?php echo $isAcademicsActive ? 'true' : 'false'; ?> }">
                    <button @click="if(sidebarCollapsed) { open = true; sidebarCollapsed = false; } else { open = !open; }" class="w-full sidebar-link <?php echo $isAcademicsActive ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Academics' : ''">
                        <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <i class="fa-solid fa-graduation-cap text-lg w-6 text-center"></i> 
                            <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Academics</span>
                        </div>
                    </button>
                    <div x-show="open && !sidebarCollapsed" x-collapse class="py-1 flex flex-col gap-0.5" style="display: none;">
                        <a href="<?php echo url('admin/crud.php?type=professional_programs'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['professional_programs']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-graduation-cap text-xs w-4 text-center"></i>
                            <span>Programs</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=curriculums'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['curriculums']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-scroll text-xs w-4 text-center"></i>
                            <span>Curriculum</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=program_fees'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['program_fees']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-indian-rupee-sign text-xs w-4 text-center"></i>
                            <span>Fees</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=program_other_fees'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['program_other_fees']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-receipt text-xs w-4 text-center"></i>
                            <span>Other Fees</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=payment_options'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['payment_options']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-credit-card text-xs w-4 text-center"></i>
                            <span>Payment Options</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=course_year_cards'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['course_year_cards']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-id-card text-xs w-4 text-center"></i>
                            <span>Course Year Cards</span>
                        </a>
                    </div>
                </div>

                <!-- Website Content -->
                <?php
                $isWebContentActive = isMenuTabActive('crud.php', ['sliders', 'courses', 'facilities', 'galleries', 'recruiters', 'testimonials', 'faqs', 'team_members', 'academic_contents', 'faculties', 'documents', 'document_categories']);
                ?>
                <div x-data="{ open: <?php echo $isWebContentActive ? 'true' : 'false'; ?> }">
                    <button @click="if(sidebarCollapsed) { open = true; sidebarCollapsed = false; } else { open = !open; }" class="w-full sidebar-link <?php echo $isWebContentActive ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Web Content' : ''">
                        <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <i class="fa-solid fa-laptop-code text-lg w-6 text-center"></i> 
                            <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Web Content</span>
                        </div>
                    </button>
                    <div x-show="open && !sidebarCollapsed" x-collapse class="py-1 flex flex-col gap-0.5" style="display: none;">
                        <a href="<?php echo url('admin/crud.php?type=sliders'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['sliders']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-images text-xs w-4 text-center"></i>
                            <span>Hero Sliders</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=courses'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['courses']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-book-open text-xs w-4 text-center"></i>
                            <span>Home Courses</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=facilities'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['facilities']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-building-columns text-xs w-4 text-center"></i>
                            <span>Facilities</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=galleries'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['galleries']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-images text-xs w-4 text-center"></i>
                            <span>Gallery</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=recruiters'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['recruiters']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-handshake text-xs w-4 text-center"></i>
                            <span>Recruiters</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=testimonials'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['testimonials']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-comment-dots text-xs w-4 text-center"></i>
                            <span>Testimonials</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=faqs'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['faqs']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-circle-question text-xs w-4 text-center"></i>
                            <span>Manage FAQs</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=team_members'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['team_members']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-user-shield text-xs w-4 text-center"></i>
                            <span>Leadership</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=academic_contents'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['academic_contents']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-file-lines text-xs w-4 text-center"></i>
                            <span>Academics Text</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=faculties'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['faculties']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-users text-xs w-4 text-center"></i>
                            <span>Faculty</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=documents'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['documents']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-file-pdf text-xs w-4 text-center"></i>
                            <span>Documents</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=document_categories'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['document_categories']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-folder-tree text-xs w-4 text-center"></i>
                            <span>Document Categories</span>
                        </a>
                    </div>
                </div>

                <!-- Structure Setup -->
                <?php
                $isStructureActive = isMenuTabActive('crud.php', ['footer_links', 'board_members']);
                ?>
                <div x-data="{ open: <?php echo $isStructureActive ? 'true' : 'false'; ?> }">
                    <button @click="if(sidebarCollapsed) { open = true; sidebarCollapsed = false; } else { open = !open; }" class="w-full sidebar-link <?php echo $isStructureActive ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Structure' : ''">
                        <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <i class="fa-solid fa-layer-group text-lg w-6 text-center"></i> 
                            <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Structure</span>
                        </div>
                    </button>
                    <div x-show="open && !sidebarCollapsed" x-collapse class="py-1 flex flex-col gap-0.5" style="display: none;">
                        <a href="<?php echo url('admin/crud.php?type=footer_links'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['footer_links']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-link text-xs w-4 text-center"></i>
                            <span>Quick Links</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=board_members'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['board_members']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-chalkboard-user text-xs w-4 text-center"></i>
                            <span>Boards / Committees</span>
                        </a>
                    </div>
                </div>

                <!-- Communications -->
                <?php
                $isCommActive = isMenuTabActive(['messages.php', 'grievances.php']) || isMenuTabActive('crud.php', ['notices', 'notice_categories', 'news_events']);
                ?>
                <div x-data="{ open: <?php echo $isCommActive ? 'true' : 'false'; ?> }">
                    <button @click="if(sidebarCollapsed) { open = true; sidebarCollapsed = false; } else { open = !open; }" class="w-full sidebar-link <?php echo $isCommActive ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Communications' : ''">
                        <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <i class="fa-solid fa-bullhorn text-lg w-6 text-center"></i> 
                            <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Updates & Comm.</span>
                        </div>
                    </button>
                    <div x-show="open && !sidebarCollapsed" x-collapse class="py-1 flex flex-col gap-0.5" style="display: none;">
                        <a href="<?php echo url('admin/crud.php?type=notices'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['notices']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-bullhorn text-xs w-4 text-center"></i>
                            <span>Notices</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=notice_categories'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['notice_categories']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-tags text-xs w-4 text-center"></i>
                            <span>Notice Categories</span>
                        </a>
                        <a href="<?php echo url('admin/crud.php?type=news_events'); ?>" class="sub-link <?php echo isMenuTabActive('crud.php', ['news_events']) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-calendar-check text-xs w-4 text-center"></i>
                            <span>News / Events</span>
                        </a>
                        <a href="<?php echo url('admin/messages.php'); ?>" class="sub-link <?php echo isMenuTabActive('messages.php') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-envelope-open-text text-xs w-4 text-center"></i>
                            <span>Contact Msgs</span>
                        </a>
                        <a href="<?php echo url('admin/grievances.php'); ?>" class="sub-link <?php echo isMenuTabActive('grievances.php') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-circle-exclamation text-xs w-4 text-center"></i>
                            <span>Grievances</span>
                        </a>
                    </div>
                </div>

                <a href="<?php echo url('admin/settings.php'); ?>" class="sidebar-link <?php echo (basename($_SERVER['SCRIPT_NAME']) === 'settings.php' && ($_GET['tab'] ?? '') !== 'panel') ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Global Settings' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-cog text-lg w-6 text-center"></i> 
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Global Settings</span>
                    </div>
                </a>

                <a href="<?php echo url('admin/settings.php?tab=panel'); ?>" class="sidebar-link <?php echo (basename($_SERVER['SCRIPT_NAME']) === 'settings.php' && ($_GET['tab'] ?? '') === 'panel') ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Admin Panel Settings' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-palette text-lg w-6 text-center"></i>
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Panel Settings</span>
                    </div>
                </a>

                <a href="<?php echo url('admin/backup-restore.php'); ?>" class="sidebar-link <?php echo isMenuTabActive('backup-restore.php') ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Backup & Restore' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-database text-lg w-6 text-center"></i>
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Backup & Restore</span>
                    </div>
                </a>

                <a href="<?php echo url('admin/page-sections.php'); ?>" class="sidebar-link <?php echo isMenuTabActive('page-sections.php') ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Page Sections' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-pen-ruler text-lg w-6 text-center"></i>
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Page Sections</span>
                    </div>
                </a>

                <a href="<?php echo url('admin/crud.php?type=users'); ?>" class="sidebar-link <?php echo isMenuTabActive('crud.php', ['users']) ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Admin Users' : ''">
                    <div class="flex items-center w-full" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <i class="fa-solid fa-user-gear text-lg w-6 text-center"></i>
                        <span x-show="!sidebarCollapsed" class="ml-3 text-sm">Admin Users</span>
                    </div>
                </a>

            </nav>
        </aside>

        <!-- Main Body Content Area -->
        <main class="flex-1 p-4 md:p-8 relative min-w-0 max-w-[1600px] mx-auto w-full">
            <div class="mb-6 flex justify-between items-center md:hidden">
                <h2 class="text-xl font-bold text-slate-800"><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?></h2>
                <a href="<?php echo url('/'); ?>" target="_blank" class="text-xs px-3 py-1.5 bg-white border border-slate-300 text-slate-600 rounded-lg hover:bg-slate-50 transition-colors shadow-sm font-semibold">
                    <i class="fa-solid fa-external-link-alt mr-1"></i> Site
                </a>
            </div>

            <?php if(isset($_SESSION['success_message'])): ?>
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-check-circle text-xl"></i> 
                    <span class="font-medium"><?php echo htmlspecialchars($_SESSION['success_message']); ?></span>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if(isset($_SESSION['error_message'])): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-xl"></i> 
                    <span class="font-medium"><?php echo htmlspecialchars($_SESSION['error_message']); ?></span>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
