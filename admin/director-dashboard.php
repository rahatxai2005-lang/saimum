<?php
/**
 * Director Dashboard
 */
$title = 'Director Dashboard - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Check if user is director
if (!isset($user) || $user->role !== 'director') {
    header('Location: dashboard.php');
    exit;
}

// Get statistics
$totalUsers = \App\Models\User::count();
$totalDepartments = \App\Models\Department::count();
$totalApplications = \App\Models\Application::count();
$pendingApplications = \App\Models\Application::where('status', 'pending')->count();

// Subjects and Admins
$totalSubjects = \App\Models\Subject::count();
$adminRoles = [\App\Models\User::ROLE_DIRECTOR, \App\Models\User::ROLE_CENTRAL_EDITOR, \App\Models\User::ROLE_DEPARTMENT_HEAD, \App\Models\User::ROLE_DEPARTMENT_EDITOR];
$totalAdmins = \App\Models\User::whereIn('role', $adminRoles)->count();

// Workshops and Batches
$totalBatches = \App\Models\WorkshopBatch::count();
$totalWorkshops = \App\Models\Workshop::count();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Director Dashboard</h1>
    <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($user->name); ?>. Here's what's happening today.</p>
</div>

<!-- Metrics: Admins vs Subjects, Total Batches vs Total Workshops -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-indigo-100 text-indigo-600">
                    <i class="fas fa-chalkboard-teacher text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Admins</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $totalAdmins; ?></p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm font-medium text-gray-500">Total Subjects</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalSubjects; ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-rose-100 text-rose-600">
                    <i class="fas fa-book-open text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Batches</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $totalBatches; ?></p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm font-medium text-gray-500">Total Workshops</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalWorkshops; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-100 text-blue-600">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Users</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalUsers; ?></p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-100 text-green-600">
                <i class="fas fa-sitemap text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Departments</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalDepartments; ?></p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-yellow-100 text-yellow-600">
                <i class="fas fa-file-alt text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Applications</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $totalApplications; ?></p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-red-100 text-red-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Pending Applications</p>
                <p class="text-2xl font-semibold text-gray-900"><?php echo $pendingApplications; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-card p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Pending Applications</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php 
                    $pendingApps = \App\Models\Application::with(['user', 'preferredDepartment'])->where('status', 'pending')->orderBy('created_at', 'desc')->limit(5)->get();
                    foreach($pendingApps as $app): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?php echo urlencode($app->user->name); ?>&size=40&background=0D8ABC&color=fff" alt="">
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($app->user->name); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($app->user->email ?: $app->user->phone); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                <?php echo htmlspecialchars($app->preferredDepartment->getLocalizedName()); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo $app->created_at->format('M d, Y'); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Department Overview</h2>
        <div class="space-y-4">
            <?php 
            $departments = \App\Models\Department::withCount('applications')->orderBy('applications_count', 'desc')->limit(5)->get();
            foreach($departments as $dept): ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="p-2 rounded-lg bg-green-100 text-green-600">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($dept->getLocalizedName()); ?></p>
                        <p class="text-xs text-gray-500"><?php echo $dept->applications_count; ?> applications</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    <?php echo $dept->applications_count; ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>