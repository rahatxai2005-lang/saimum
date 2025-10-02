<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Inter', 'Noto Sans Bengali', sans-serif; 
            background-color: #f8fafc;
        }
        .sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 260px;
            background: linear-gradient(135deg, #6C2BD7 0%, #4F46E5 100%);
            color: #fff;
            min-height: 100vh;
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
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar flex flex-col">
            <div class="p-4 border-b border-purple-500">
                <h1 class="text-xl font-bold">Admin Panel</h1>
            </div>
            <nav class="flex-1 py-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-home mr-3"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                
                <!-- Student & Academic Section -->
                <div class="px-6 py-2 text-xs font-semibold text-purple-300 uppercase tracking-wider sidebar-section">
                    Student & Academic
                </div>
                
                <a href="{{ route('admin.academy') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-graduation-cap mr-3"></i>
                    <span class="sidebar-text">Academy</span>
                </a>
                <a href="{{ route('admin.departments') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-sitemap mr-3"></i>
                    <span class="sidebar-text">Departments</span>
                </a>
                <a href="{{ route('admin.form-builder') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-wpforms mr-3"></i>
                    <span class="sidebar-text">Form Management</span>
                </a>
                
                <!-- Financial Management Section -->
                <div class="px-6 py-2 text-xs font-semibold text-purple-300 uppercase tracking-wider sidebar-section">
                    Financial Management
                </div>
                
                <a href="{{ route('admin.finance') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-chart-line mr-3"></i>
                    <span class="sidebar-text">Finance</span>
                </a>
                <a href="{{ route('admin.accounting') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-file-invoice-dollar mr-3"></i>
                    <span class="sidebar-text">Accounting</span>
                </a>
                
                <!-- Tools & Settings Section -->
                <div class="px-6 py-2 text-xs font-semibold text-purple-300 uppercase tracking-wider sidebar-section">
                    Tools & Settings
                </div>
                
                <a href="{{ route('admin.reports') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-chart-bar mr-3"></i>
                    <span class="sidebar-text">Reports</span>
                </a>
                <a href="{{ route('admin.website') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-globe mr-3"></i>
                    <span class="sidebar-text">Website Management</span>
                </a>
                
                <a href="{{ route('admin.settings') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-cog mr-3"></i>
                    <span class="sidebar-text">Settings</span>
                </a>
                <a href="{{ route('admin.help') }}" class="flex items-center px-6 py-3 text-white hover:bg-purple-700">
                    <i class="fas fa-question-circle mr-3"></i>
                    <span class="sidebar-text">Help & Support</span>
                </a>
            </nav>
            <div class="p-4 border-t border-purple-500">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2 text-white hover:bg-red-600 rounded">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        <span class="sidebar-text">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-1 p-6">
            @yield('content')
        </main>
    </div>

    <script>
        // Simple sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            
            // Check for saved preference
            if (localStorage.getItem('sidebarCollapsed') === 'true') {
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.add('main-content-collapsed');
            }
            
            // Toggle sidebar
            window.toggleSidebar = function() {
                sidebar.classList.toggle('sidebar-collapsed');
                mainContent.classList.toggle('main-content-collapsed');
                
                // Save preference
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('sidebar-collapsed'));
            };
        });
    </script>
</body>
</html>