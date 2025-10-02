<?php
// Detect if we're running inside a Laravel request context
$isLaravelContext = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;

// Start native PHP session only when NOT running inside Laravel
if (!$isLaravelContext && session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include Laravel bootstrap only when not already in Laravel context (direct access to legacy files)
if (!$isLaravelContext) {
    require_once __DIR__ . '/../../bootstrap/app.php';
}

// Include lightweight Laravel helper shims for non-Laravel contexts
require_once __DIR__ . '/laravel_compat.php';

require_once __DIR__ . '/permissions.php';

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check if we're being called through Laravel
$isLaravelRoute = $isLaravelContext || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/admin/') !== false);

// Check if we're logged in through Laravel auth or session
$loggedIn = false;
$user = null;

try {
    // Check Laravel auth first
    if (class_exists('Illuminate\Support\Facades\Auth')) {
        $laravelUser = \Illuminate\Support\Facades\Auth::user();
        if ($laravelUser) {
            // Check if user can access admin using a more compatible approach
            $adminRoles = ['department_editor', 'department_head', 'central_editor', 'director', 'super_admin'];
            if (in_array($laravelUser->role, $adminRoles)) {
                $loggedIn = true;
                $user = $laravelUser;
            }
        }
    }
    
    // If not logged in through Laravel, check session
    if (!$loggedIn && isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        $user = \App\Models\User::find($_SESSION['user_id']);
        if ($user) {
            // Check if user can access admin using a more compatible approach
            $adminRoles = ['department_editor', 'department_head', 'central_editor', 'director', 'super_admin'];
            if (in_array($user->role, $adminRoles)) {
                $loggedIn = true;
            } else {
                // Invalid user or insufficient permissions, destroy session
                session_destroy();
                $loggedIn = false;
            }
        }
    }
} catch (Exception $e) {
    $loggedIn = false;
}

// Only redirect if we're not being called through Laravel and not logged in
// Skip redirect if we're already in a redirect scenario (to avoid "headers already sent" error)
$skipRedirect = isset($skipHeaderRedirect) && $skipHeaderRedirect;

if (!$isLaravelRoute && !$loggedIn && !$skipRedirect) {
    // If not logged in and not on login page, redirect to login
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header('Location: login.php');
        exit;
    }
}

// If we have a user, set session variables for compatibility
if ($user) {
    $_SESSION['loggedin'] = true;
    $_SESSION['user_id'] = $user->id;
    $_SESSION['email'] = $user->email;
    $_SESSION['name'] = $user->name;
    $_SESSION['role'] = $user->role;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Saimum Shilpigosthi Admin'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        'primary-dark': '#1d4ed8',
                        secondary: '#64748b',
                        success: '#10b981',
                        'success-light': '#d1fae5',
                        warning: '#f59e0b',
                        'warning-light': '#fef3c7',
                        danger: '#ef4444',
                        'danger-light': '#fee2e2',
                        'admin-dark': '#1e293b',
                        'admin-light': '#f8fafc'
                    },
                    fontFamily: {
                        sans: ['Inter', 'Poppins', 'sans-serif']
                    },
                    borderRadius: {
                        'xl': '0.75rem',
                        '2xl': '1rem'
                    },
                    boxShadow: {
                        'navbar': '0 1px 3px rgba(0, 0, 0, 0.1)',
                        'card': '0 4px 6px rgba(0, 0, 0, 0.05)',
                        'card-hover': '0 10px 15px rgba(0, 0, 0, 0.08)'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', 'Poppins', 'sans-serif';
            background-color: #f8fafc;
        }
        .sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 260px;
            transform: translateX(0);
        }
        .sidebar-collapsed {
            width: 80px;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .sidebar-section {
            display: none;
        }
        .sidebar-collapsed .sidebar-item-tooltip {
            display: block;
        }
        .sidebar-text {
            transition: opacity 0.2s ease;
        }
        .sidebar-section {
            transition: opacity 0.2s ease;
        }
        .sidebar-item-tooltip {
            position: absolute;
            left: 80px;
            top: 0;
            background-color: #1e293b;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            white-space: nowrap;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .sidebar-item:hover .sidebar-item-tooltip {
            display: block;
        }
        .main-content {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-left: 260px;
        }
        .main-content-collapsed {
            margin-left: 80px;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.08);
        }
        .form-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary {
            background-color: #2563eb;
            color: white;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-secondary {
            background-color: #64748b;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #475569;
        }
        .btn-success {
            background-color: #10b981;
            color: white;
        }
        .btn-success:hover {
            background-color: #059669;
        }
        .btn-danger {
            background-color: #ef4444;
            color: white;
        }
        .btn-danger:hover {
            background-color: #dc2626;
        }
        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }
        .btn-warning:hover {
            background-color: #d97706;
        }
        .btn-outline {
            background-color: transparent;
            border: 1px solid #d1d5db;
            color: #374151;
        }
        .btn-outline:hover {
            background-color: #f9fafb;
            border-color: #9ca3af;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #047857;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .form-checkbox {
            border-radius: 0.25rem;
        }
        .form-radio {
            border-radius: 9999px;
        }
        .form-checkbox, .form-radio {
            width: 1rem;
            height: 1rem;
            border: 1px solid #d1d5db;
            color: #2563eb;
        }
        .form-checkbox:focus, .form-radio:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .rotate-180 {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="bg-admin-light">
    <!-- Navbar -->
    <nav class="bg-white shadow-navbar fixed top-0 left-0 right-0 z-50 h-16">
        <div class="flex items-center justify-between h-full px-4">
            <div class="flex items-center">
                <button id="sidebar-toggle" class="text-gray-500 hover:text-gray-700 mr-4 focus:outline-none">
                    <i class="fas fa-bars text-xl transition-transform duration-300"></i>
                </button>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <h1 class="ml-3 text-xl font-bold text-gray-900 hidden md:block">Saimum<span class="text-primary">Admin</span></h1>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <div class="hidden md:block relative">
                    <input type="text" placeholder="Search..." class="form-input pl-10 pr-4 py-2 w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                
                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-gray-500 hover:text-gray-700 relative">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-danger text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-card z-50">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold text-gray-900">Notifications</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <a href="#" class="block p-4 hover:bg-gray-50 border-b">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-plus text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">New student registration</p>
                                        <p class="text-xs text-gray-500">Qirat Department • 2 min ago</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block p-4 hover:bg-gray-50 border-b">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-file-invoice-dollar text-green-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Payment received</p>
                                        <p class="text-xs text-gray-500">Tuition fee • 1 hour ago</p>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="block p-4 hover:bg-gray-50">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">System maintenance scheduled</p>
                                        <p class="text-xs text-gray-500">Tonight at 12:00 AM • 3 hours ago</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="p-4 border-t text-center">
                            <a href="#" class="text-primary text-sm font-medium">View all notifications</a>
                        </div>
                    </div>
                </div>
                
                <!-- User Profile -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="https://ui-avatars.com/api/?name=Admin+User&size=32&background=0D8ABC&color=fff" alt="User" class="w-8 h-8 rounded-full">
                        <span class="hidden md:block text-sm font-medium text-gray-700"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin User'; ?></span>
                        <i class="fas fa-chevron-down text-xs text-gray-500 hidden md:block"></i>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-card z-50">
                        <div class="p-4 border-b">
                            <div class="flex items-center space-x-3">
                                <img src="https://ui-avatars.com/api/?name=Admin+User&size=40&background=0D8ABC&color=fff" alt="User" class="w-10 h-10 rounded-full">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin User'; ?></p>
                                    <p class="text-sm text-gray-500">
                                        <?php 
                                        if (isset($_SESSION['role'])) {
                                            echo getUserRoleLabel($_SESSION['role']);
                                        } else {
                                            echo 'Admin User';
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="py-2">
                            <a href="<?php echo route('admin.profile'); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-3"></i>My Profile
                            </a>
                            <?php if (hasMenuPermission($user, 'settings')): ?>
                            <a href="<?php echo route('admin.settings'); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-3"></i>Settings
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo route('admin.help'); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-question-circle mr-3"></i>Help & Support
                            </a>
                        </div>
                        <div class="border-t">
                            <a href="<?php echo route('logout'); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt mr-3"></i>Sign Out
                            </a>
                            <form id="logout-form" action="<?php echo route('logout'); ?>" method="POST" style="display: none;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar sidebar-expanded bg-gray-900 text-white fixed left-0 top-16 bottom-0 z-40 overflow-y-auto">
        <nav class="py-4">
            <?php if (hasMenuPermission($user, 'dashboard')): ?>
            <a href="<?php echo route('admin.dashboard'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-home text-lg"></i>
                <span class="ml-4 sidebar-text">Dashboard</span>
                <span class="sidebar-item-tooltip">Dashboard</span>
            </a>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'academy')): ?>
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider sidebar-section">Student & Academic</div>

            <!-- Student Management -->
            <a href="<?php echo route('admin.academy'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'academy.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-user-graduate text-lg"></i>
                <span class="ml-4 sidebar-text">Student Management</span>
                <span class="sidebar-item-tooltip">Student Management</span>
            </a>

            <!-- Applications -->
            <?php if (hasMenuPermission($user, 'applications')): ?>
            <a href="<?php echo route('admin.applications.index'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/admin/applications') !== false) ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-file-alt text-lg"></i>
                <span class="ml-4 sidebar-text">Applications</span>
                <span class="sidebar-item-tooltip">Applications</span>
            </a>
            <?php endif; ?>

            <!-- Academy -->
            <a href="<?php echo route('admin.academic'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'academic.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-school text-lg"></i>
                <span class="ml-4 sidebar-text">Academy</span>
                <span class="sidebar-item-tooltip">Academy</span>
            </a>

            <!-- Form Management moved under Student & Academic -->
            <?php if (hasMenuPermission($user, 'form-builder')): ?>
            <a href="<?php echo route('admin.form-builder'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'form-builder.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-wpforms text-lg"></i>
                <span class="ml-4 sidebar-text">Form Management</span>
                <span class="sidebar-item-tooltip">Form Management</span>
            </a>
            <?php endif; ?>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'departments')): ?>
            <a href="<?php echo route('admin.departments'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'departments.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-sitemap text-lg"></i>
                <span class="ml-4 sidebar-text">Departments</span>
                <span class="sidebar-item-tooltip">Departments</span>
            </a>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'finance') || hasMenuPermission($user, 'accounting')): ?>
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider sidebar-section">Financial Management</div>
            
            <?php if (hasMenuPermission($user, 'finance')): ?>
            <a href="<?php echo route('admin.finance'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'finance.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-chart-line text-lg"></i>
                <span class="ml-4 sidebar-text">Finance Overview</span>
                <span class="sidebar-item-tooltip">Finance Overview</span>
            </a>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'accounting')): ?>
            <a href="<?php echo route('admin.accounting'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'accounting.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-file-invoice-dollar text-lg"></i>
                <span class="ml-4 sidebar-text">Accounting</span>
                <span class="sidebar-item-tooltip">Accounting</span>
            </a>
            <?php endif; ?>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'reports') || hasMenuPermission($user, 'website') || hasMenuPermission($user, 'settings')): ?>
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider sidebar-section">Tools & Settings</div>
            
            <?php if (hasMenuPermission($user, 'reports')): ?>
            <a href="<?php echo route('admin.reports'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-chart-bar text-lg"></i>
                <span class="ml-4 sidebar-text">Reports</span>
                <span class="sidebar-item-tooltip">Reports</span>
            </a>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'website')): ?>
            <a href="<?php echo route('admin.website'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'website.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-globe text-lg"></i>
                <span class="ml-4 sidebar-text">Website Management</span>
                <span class="sidebar-item-tooltip">Website Management</span>
            </a>
            <?php endif; ?>
            
            
            
            <?php if (hasMenuPermission($user, 'settings')): ?>
            <a href="<?php echo route('admin.settings'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-cog text-lg"></i>
                <span class="ml-4 sidebar-text">Settings</span>
                <span class="sidebar-item-tooltip">Settings</span>
            </a>
            <?php endif; ?>
            <?php if (in_array($user->role ?? 'applicant', ['super_admin','director','central_editor'])): ?>
            <a href="<?php echo url('/admin/subjects'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'subjects.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-book-open text-lg"></i>
                <span class="ml-4 sidebar-text">Subjects</span>
                <span class="sidebar-item-tooltip">Subjects</span>
            </a>
            <?php endif; ?>
            <?php if (in_array($user->role ?? 'applicant', ['super_admin','director'])): ?>
            <a href="<?php echo url('/admin/edit-requests'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'edit-requests.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-edit text-lg"></i>
                <span class="ml-4 sidebar-text">Edit Requests</span>
                <span class="sidebar-item-tooltip">Edit Requests</span>
            </a>
            <?php endif; ?>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'help')): ?>
            <a href="<?php echo route('admin.help'); ?>" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'help.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-question-circle text-lg"></i>
                <span class="ml-4 sidebar-text">Help & Support</span>
                <span class="sidebar-item-tooltip">Help & Support</span>
            </a>
            <?php endif; ?>
            
            <?php if (hasMenuPermission($user, 'users') && canManageUsers($user)): ?>
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider sidebar-section">User Management</div>
            
            <a href="users.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-gray-800 border-l-4 border-primary' : ''; ?> relative group">
                <i class="fas fa-users-cog text-lg"></i>
                <span class="ml-4 sidebar-text">Manage Users</span>
                <span class="sidebar-item-tooltip">Manage Users</span>
            </a>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main Content -->
    <main id="main-content" class="main-content p-6 pt-24">