<?php
/**
 * Admin Dashboard - Main Overview
 */
$title = 'Dashboard - Saimum Shilpigosthi Admin Panel';

// Detect if we're running inside a Laravel request context
$isLaravelContext = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;

// Include Laravel bootstrap to access models only when NOT already inside Laravel
if (!$isLaravelContext) {
    require_once __DIR__ . '/../bootstrap/app.php';
}

require_once __DIR__ . '/includes/permissions.php';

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
if (!$isLaravelRoute && !$loggedIn) {
    // If not logged in and not on login page, redirect to login
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header('Location: login.php');
        exit;
    }
}

// Unified dashboard: do not redirect/include role-specific dashboards

// Set the correct include path for when this file is included through Laravel
$basePath = dirname(__FILE__);
include $basePath . '/includes/header.php';

// Get real data from the database
$totalStudents = \App\Models\User::where('role', 'student')->count();
// Active batches = upcoming or ongoing batches
$activeBatches = \App\Models\WorkshopBatch::whereIn('status', [
    \App\Models\WorkshopBatch::STATUS_UPCOMING,
    \App\Models\WorkshopBatch::STATUS_ONGOING
])->count();
$totalIncome = 0; // This would need to be calculated from payment records
$pendingApplications = \App\Models\Application::where('status', 'pending')->count();

// Get department data
$departments = \App\Models\Department::withCount('students', 'applications')->get();

// Get recent applications
$recentApplications = \App\Models\Application::with('department')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

// Get applications by month for the last 6 months
$applicationStats = [];
for ($i = 5; $i >= 0; $i--) {
    $month = now()->subMonths($i);
    $count = \App\Models\Application::whereYear('created_at', $month->year)
        ->whereMonth('created_at', $month->month)
        ->count();
    $applicationStats[] = [
        'month' => $month->format('M'),
        'count' => $count
    ];
}

// Get user registration stats
$userStats = [];
for ($i = 5; $i >= 0; $i--) {
    $month = now()->subMonths($i);
    $count = \App\Models\User::whereYear('created_at', $month->year)
        ->whereMonth('created_at', $month->month)
        ->count();
    $userStats[] = [
        'month' => $month->format('M'),
        'count' => $count
    ];
}

// Prepare data for charts
$applicationMonths = array_column($applicationStats, 'month');
$applicationCounts = array_column($applicationStats, 'count');

$userMonths = array_column($userStats, 'month');
$userCounts = array_column($userStats, 'count');
?>

<!-- Dashboard Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2" data-admin-lang-key="dashboard">Dashboard</h1>
    <p class="text-gray-600">Saimum Shilpigosthi Admin Panel Overview</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Students -->
    <div class="bg-white rounded-xl shadow-card card-hover p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Students</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($totalStudents) ?></p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-user-graduate text-primary text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-success text-sm font-medium">+8.5%</span>
            <span class="text-gray-500 text-sm ml-2">from last month</span>
        </div>
    </div>

    <!-- Active Batches -->
    <div class="bg-white rounded-xl shadow-card card-hover p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Batches</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($activeBatches) ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-layer-group text-success text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-success text-sm font-medium">+3 new</span>
            <span class="text-gray-500 text-sm ml-2">this month</span>
        </div>
    </div>

    <!-- Monthly Income -->
    <div class="bg-white rounded-xl shadow-card card-hover p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Monthly Income</p>
                <p class="text-2xl font-bold text-gray-900">৳<?= number_format($totalIncome) ?></p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-coins text-warning text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-success text-sm font-medium">+12.3%</span>
            <span class="text-gray-500 text-sm ml-2">from last month</span>
        </div>
    </div>

    <!-- Pending Applications -->
    <div class="bg-white rounded-xl shadow-card card-hover p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Applications</p>
                <p class="text-2xl font-bold text-gray-900"><?= $pendingApplications ?></p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-hourglass-half text-danger text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-danger text-sm font-medium">+5 new</span>
            <span class="text-gray-500 text-sm ml-2">today</span>
        </div>
    </div>
</div>

<!-- Charts and Analytics Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Monthly Statistics Chart -->
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Monthly Statistics</h3>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">View report</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export data</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Share</a>
                </div>
            </div>
        </div>
        <div class="h-64">
            <canvas id="monthlyStatsChart"></canvas>
        </div>
    </div>

    <!-- Department Performance -->
    <div class="bg-white rounded-xl shadow-card p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Department Performance</h3>
        <div class="space-y-4">
            <?php foreach($departments as $index => $dept): ?>
            <?php 
                $totalApps = $dept->applications_count;
                $acceptedApps = \App\Models\Application::where('preferred_department_id', $dept->id)
                    ->where('status', 'accepted')
                    ->count();
                $percentage = $totalApps > 0 ? round(($acceptedApps / $totalApps) * 100) : 0;
                
                // Determine color based on percentage
                $colorClass = '';
                if ($percentage >= 90) {
                    $colorClass = 'bg-success';
                } elseif ($percentage >= 80) {
                    $colorClass = 'bg-primary';
                } elseif ($percentage >= 70) {
                    $colorClass = 'bg-warning';
                } else {
                    $colorClass = 'bg-danger';
                }
            ?>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 <?= $colorClass ?> rounded-full"></div>
                    <span class="font-medium"><?= $dept->getLocalizedName() ?></span>
                </div>
                <span class="text-sm text-gray-600"><?= $percentage ?>% active</span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Recent Activities and Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Activities -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Recent Applications</h3>
            <a href="applications.php" class="text-sm text-primary hover:underline">View all</a>
        </div>
        <div class="space-y-4">
            <?php foreach($recentApplications as $application): ?>
            <div class="flex items-start space-x-4 p-3 border-l-4 border-primary bg-blue-50 rounded-lg">
                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-file-alt text-white"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-900"><?= $application->name ?></p>
                    <p class="text-sm text-gray-600">Applied to <?= $application->department->getLocalizedName() ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?= $application->created_at->diffForHumans() ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if($recentApplications->count() == 0): ?>
            <div class="text-center py-8">
                <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">No recent applications</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-card p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Quick Actions</h3>
        <div class="space-y-4">
            <a href="applications.php" class="w-full flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:shadow-card-hover transition-all duration-200">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-alt text-blue-600"></i>
                </div>
                <span class="ml-3 font-medium text-gray-900">Manage Applications</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            
            <a href="users.php" class="w-full flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:shadow-card-hover transition-all duration-200">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-green-600"></i>
                </div>
                <span class="ml-3 font-medium text-gray-900">Manage Users</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            
            <a href="departments.php" class="w-full flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:shadow-card-hover transition-all duration-200">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sitemap text-yellow-600"></i>
                </div>
                <span class="ml-3 font-medium text-gray-900">Manage Departments</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            
            <a href="reports.php" class="w-full flex items-center p-4 bg-white rounded-lg border border-gray-200 hover:shadow-card-hover transition-all duration-200">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-bar text-purple-600"></i>
                </div>
                <span class="ml-3 font-medium text-gray-900">View Reports</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
        </div>
        
        <div class="mt-8">
            <h4 class="font-medium text-gray-900 mb-4">System Status</h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Database</span>
                    <span class="badge badge-success">Operational</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Storage</span>
                    <span class="badge badge-warning">85% Full</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Backup</span>
                    <span class="badge badge-success">Up to date</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Sample data for the chart
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('monthlyStatsChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($applicationMonths) ?>,
            datasets: [{
                label: 'Applications',
                data: <?= json_encode($applicationCounts) ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Enrollments',
                data: <?= json_encode($userCounts) ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>