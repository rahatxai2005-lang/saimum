<?php
/**
 * Reports Page
 */
$title = 'Reports - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Get report data
$departments = \App\Models\Department::withCount('students', 'applications')->get();
$totalStudents = \App\Models\User::where('role', 'student')->count();
$totalApplications = \App\Models\Application::count();
$pendingApplications = \App\Models\Application::where('status', 'pending')->count();
$acceptedApplications = \App\Models\Application::where('status', 'accepted')->count();
$rejectedApplications = \App\Models\Application::where('status', 'rejected')->count();

// Get applications by month for the last 12 months
$applicationStats = [];
for ($i = 11; $i >= 0; $i--) {
    $month = now()->subMonths($i);
    $count = \App\Models\Application::whereYear('created_at', $month->year)
        ->whereMonth('created_at', $month->month)
        ->count();
    $applicationStats[] = [
        'month' => $month->format('M Y'),
        'count' => $count
    ];
}

// Get user registration stats
$userStats = [];
for ($i = 11; $i >= 0; $i--) {
    $month = now()->subMonths($i);
    $count = \App\Models\User::whereYear('created_at', $month->year)
        ->whereMonth('created_at', $month->month)
        ->count();
    $userStats[] = [
        'month' => $month->format('M Y'),
        'count' => $count
    ];
}

// Prepare data for charts
$applicationMonths = array_column($applicationStats, 'month');
$applicationCounts = array_column($applicationStats, 'count');

$userMonths = array_column($userStats, 'month');
$userCounts = array_column($userStats, 'count');

// Department data for charts
$departmentNames = $departments->map(function($dept) {
    return $dept->getLocalizedName();
})->toArray();

$departmentStudents = $departments->map(function($dept) {
    return $dept->students_count;
})->toArray();

$departmentApplications = $departments->map(function($dept) {
    return $dept->applications_count;
})->toArray();

// Application status data
$statusLabels = array_values(\App\Models\Application::getStatuses());
$statusData = [
    $pendingApplications,
    $acceptedApplications,
    $rejectedApplications,
    \App\Models\Application::where('status', 'interview_scheduled')->count(),
    \App\Models\Application::where('status', 'reviewed')->count(),
    \App\Models\Application::where('status', 'enrolled')->count()
];
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Reports & Analytics</h1>
    <p class="text-gray-600">Comprehensive reports and data analytics</p>
</div>

<!-- Report Filters -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <div class="flex flex-wrap items-center gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
            <select class="form-select">
                <option>Applications Overview</option>
                <option>User Registration</option>
                <option>Department Performance</option>
                <option>Financial Summary</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Time Period</label>
            <select class="form-select">
                <option>Last 7 Days</option>
                <option selected>Last 30 Days</option>
                <option>Last 90 Days</option>
                <option>Last Year</option>
                <option>Custom Range</option>
            </select>
        </div>
        <div class="flex items-end">
            <button class="btn btn-primary">
                <i class="fas fa-filter mr-2"></i>Generate Report
            </button>
        </div>
        <div class="flex items-end ml-auto">
            <button class="btn btn-outline">
                <i class="fas fa-download mr-2"></i>Export CSV
            </button>
        </div>
    </div>
</div>

<!-- Key Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Applications</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($totalApplications) ?></p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-file-alt text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Students</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($totalStudents) ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-user-graduate text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Applications</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($pendingApplications) ?></p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-clock text-warning text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Rejected Applications</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($rejectedApplications) ?></p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-times text-danger text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Application Overview -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">Applications Overview</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Applications by Month</h3>
                <div class="flex items-center space-x-2">
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>
            <div>
                <canvas id="applicationChart" height="300"></canvas>
            </div>
        </div>
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Applications by Status</h3>
                <div class="flex items-center space-x-2">
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>
            <div>
                <canvas id="statusChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- User Registration -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">User Registration</h2>
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Registrations by Month</h3>
        <div class="flex items-center space-x-2">
            <button class="btn btn-outline btn-sm">
                <i class="fas fa-sync-alt"></i>
            </button>
            <button class="btn btn-outline btn-sm">
                <i class="fas fa-download"></i>
            </button>
        </div>
    </div>
    <div>
        <canvas id="userChart" height="300"></canvas>
    </div>
</div>

<!-- Department Performance -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">Department Performance</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Students by Department</h3>
                <div class="flex items-center space-x-2">
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>
            <div>
                <canvas id="departmentStudentsChart" height="300"></canvas>
            </div>
        </div>
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Applications by Department</h3>
                <div class="flex items-center space-x-2">
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="btn btn-outline btn-sm">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>
            <div>
                <canvas id="departmentApplicationsChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Application Chart
    var applicationCtx = document.getElementById('applicationChart').getContext('2d');
    var applicationChart = new Chart(applicationCtx, {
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

    // Status Chart
    var statusCtx = document.getElementById('statusChart').getContext('2d');
    var statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($statusLabels) ?>,
            datasets: [{
                data: <?= json_encode($statusData) ?>,
                backgroundColor: [
                    '#f59e0b',
                    '#10b981',
                    '#ef4444',
                    '#8b5cf6',
                    '#3b82f6',
                    '#06b6d4'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });

    // User Chart
    var userCtx = document.getElementById('userChart').getContext('2d');
    var userChart = new Chart(userCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($userMonths) ?>,
            datasets: [{
                label: 'User Registrations',
                data: <?= json_encode($userCounts) ?>,
                backgroundColor: '#10b981',
                borderColor: '#059669',
                borderWidth: 1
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

    // Department Students Chart
    var deptStudentsCtx = document.getElementById('departmentStudentsChart').getContext('2d');
    var deptStudentsChart = new Chart(deptStudentsCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($departmentNames) ?>,
            datasets: [{
                label: 'Students',
                data: <?= json_encode($departmentStudents) ?>,
                backgroundColor: '#8b5cf6',
                borderColor: '#7c3aed',
                borderWidth: 1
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

    // Department Applications Chart
    var deptAppsCtx = document.getElementById('departmentApplicationsChart').getContext('2d');
    var deptAppsChart = new Chart(deptAppsCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($departmentNames) ?>,
            datasets: [{
                label: 'Applications',
                data: <?= json_encode($departmentApplications) ?>,
                backgroundColor: '#f59e0b',
                borderColor: '#d97706',
                borderWidth: 1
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