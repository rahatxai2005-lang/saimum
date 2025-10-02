<?php
/**
 * Academy Management Page (dynamic)
 */
$title = 'Student Management - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Prepare dynamic data only when running inside Laravel
$hasLaravel = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;

// Defaults
$programId = isset($_GET['program']) ? (int) $_GET['program'] : null;
$workshops = [];
$stats = [
    'total_programs' => 0,
    'active_students' => 0,
    'upcoming_classes' => 0,
];
$allStudents = [];
$workshopStudents = [];
$regularStudents = [];
$applications = [];

if ($hasLaravel) {
    try {
        // Load workshops for filter dropdown
        $workshops = \App\Models\Workshop::orderBy('title')->get();

        // Stats
        $stats['total_programs'] = \App\Models\Workshop::count();

        // Active students: enrollments where related workshop is ongoing (optionally filter by program)
        $activeQuery = \App\Models\WorkshopEnrollment::query()
            ->whereHas('workshop', function ($q) use ($programId) {
                $q->where('status', \App\Models\Workshop::STATUS_ONGOING);
                if ($programId) {
                    $q->where('id', $programId);
                }
            });
        $stats['active_students'] = $activeQuery->count();

        // Upcoming classes: batches with upcoming or start_date in future
        $batchQuery = \App\Models\WorkshopBatch::query();
        if ($programId) {
            $batchQuery->where('workshop_id', $programId);
        }
        $stats['upcoming_classes'] = $batchQuery
            ->where(function ($q) {
                $q->where('status', \App\Models\WorkshopBatch::STATUS_UPCOMING)
                  ->orWhereDate('start_date', '>=', now()->toDateString());
            })
            ->count();

        // All students: recent workshop enrollments (optionally filtered)
        $allQuery = \App\Models\WorkshopEnrollment::with(['user', 'workshop.batches'])
            ->latest('enrollment_date');
        if ($programId) {
            $allQuery->where('workshop_id', $programId);
        }
        $allStudents = $allQuery->limit(10)->get();

        // Workshop students: same as all students (explicit)
        $workshopStudents = $allStudents;

        // Regular students: users with role 'student'
        $regularStudents = \App\Models\User::where('role', \App\Models\User::ROLE_STUDENT)
            ->with(['department','application'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Note: Applications tab removed; skipping recent applications and active batches queries
    } catch (\Throwable $e) {
        // Fail softly; keep page rendering even if queries fail
        // You can log the error in Laravel logs if needed
    }
}

// Helper for status badge based on enrollment/workshop state
function render_status_badge($enrollment) {
    try {
        $workshop = $enrollment->workshop ?? null;
        $status = 'Pending';
        $class = 'badge-warning';
        if ($workshop && method_exists($workshop, 'isOngoing') && $workshop->isOngoing()) {
            $status = 'Active';
            $class = 'badge-success';
            if ($enrollment->payment_status === \App\Models\WorkshopEnrollment::PAYMENT_OVERDUE) {
                $status = 'On Hold';
                $class = 'badge-warning';
            }
        } elseif ($workshop && method_exists($workshop, 'isCompleted') && $workshop->isCompleted()) {
            $status = 'Inactive';
            $class = 'badge-danger';
        }
        return sprintf('<span class="badge %s">%s</span>', $class, htmlspecialchars($status));
    } catch (\Throwable $e) {
        return '<span class="badge badge-warning">Pending</span>';
    }
}

// Compute health badge HTML based on attendance percentage and exam score
function render_health_badge($attendancePct = null, $examScore = null) {
    // If no metrics, return dash
    if ($attendancePct === null && $examScore === null) {
        return '<span class="text-gray-400">-</span>';
    }
    // Normalize values
    $a = is_numeric($attendancePct) ? max(0, min(100, (float)$attendancePct)) : null;
    $e = is_numeric($examScore) ? max(0, min(100, (float)$examScore)) : null;

    // Combine: attendance weighted 60%, exam 40% (fallbacks if one missing)
    if ($a !== null && $e !== null) {
        $score = round($a * 0.6 + $e * 0.4);
    } elseif ($a !== null) {
        $score = round($a);
    } elseif ($e !== null) {
        $score = round($e);
    } else {
        return '<span class="text-gray-400">-</span>';
    }

    if ($score >= 85) {
        $label = 'Excellent'; $cls = 'badge-success';
    } elseif ($score >= 70) {
        $label = 'Good'; $cls = 'badge-success';
    } elseif ($score >= 50) {
        $label = 'Fair'; $cls = 'badge-warning';
    } else {
        $label = 'Poor'; $cls = 'badge-danger';
    }
    return sprintf('<span class="badge %s">%s (%d%%)</span>', $cls, $label, $score);
}
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Student Management</h1>
    <p class="text-gray-600">Manage students, attendance, exam marks, class routines, and exams</p>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Programs</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?php echo $hasLaravel ? number_format($stats['total_programs']) : '0'; ?>
                </p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-graduation-cap text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Students</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?php echo $hasLaravel ? number_format($stats['active_students']) : '0'; ?>
                </p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-user-graduate text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Upcoming Classes</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?php echo $hasLaravel ? number_format($stats['upcoming_classes']) : '0'; ?>
                </p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-calendar-alt text-warning text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Student Tabs -->
<div class="mb-8">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8" aria-label="Tabs">
            <a href="#all-students" class="tab-link border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm active group">
                <i class="fas fa-users mr-2"></i>All Students
            </a>
            <a href="#workshop-students" class="tab-link text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm group">
                <i class="fas fa-hammer mr-2"></i>Workshop Students
            </a>
            <a href="#regular-students" class="tab-link text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm group">
                <i class="fas fa-book-reader mr-2"></i>Regular Students
            </a>
            
        </nav>
    </div>
</div>

<!-- Tab Content -->
<div id="tab-content">
    <!-- All Students Tab -->
    <div class="tab-pane active" id="all-students">
        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-card p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">All Students</h2>
                        <div class="flex space-x-2">
                            <form method="get" action="" class="flex space-x-2">
                                <select name="program" class="form-select form-select-sm">
                                    <option value="">All Programs</option>
                                    <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                        <option value="<?php echo (int) $w->id; ?>" <?php echo ($programId === (int) $w->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($w->title); ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search mr-2"></i>Filter
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if ($hasLaravel && count($allStudents) > 0): foreach ($allStudents as $en): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($en->user->name ?? 'Unknown'); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($en->user->email ?? ''); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($en->workshop->title ?? ''); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $en->enrollment_date ? $en->enrollment_date->format('M d, Y') : ''; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo render_status_badge($en); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-primary hover:text-primary-dark mr-3">View</a>
                                            <a href="#" class="text-danger hover:text-danger-dark">Deactivate</a>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No students found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-gray-700">Recent 10 enrollments<?php echo $programId ? ' for selected program' : ''; ?>.</div>
                        <div class="flex space-x-2"></div>
                    </div>
                </div>
            </div>
            
            <div>
                <div class="bg-white rounded-xl shadow-card p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Statistics</h3>
                    <div class="space-y-4">
                        <?php if ($hasLaravel):
                            // Compute simple percentages based on enrollment statuses within the recent set
                            $total = max(count($allStudents), 1);
                            $activeCount = 0; $holdCount = 0; $inactiveCount = 0;
                            foreach ($allStudents as $en) {
                                $ws = $en->workshop;
                                if ($ws && $ws->status === \App\Models\Workshop::STATUS_ONGOING) {
                                    if ($en->payment_status === \App\Models\WorkshopEnrollment::PAYMENT_OVERDUE) $holdCount++; else $activeCount++;
                                } elseif ($ws && $ws->status === \App\Models\Workshop::STATUS_COMPLETED) {
                                    $inactiveCount++;
                                }
                            }
                            $activePct = round($activeCount * 100 / $total);
                            $holdPct = round($holdCount * 100 / $total);
                            $inactivePct = round($inactiveCount * 100 / $total);
                        ?>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">Active Students</span>
                                <span class="text-sm font-medium text-gray-700"><?php echo $activePct; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-success h-2 rounded-full" style="width: <?php echo $activePct; ?>%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">On Hold</span>
                                <span class="text-sm font-medium text-gray-700"><?php echo $holdPct; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-warning h-2 rounded-full" style="width: <?php echo $holdPct; ?>%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">Inactive</span>
                                <span class="text-sm font-medium text-gray-700"><?php echo $inactivePct; ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-danger h-2 rounded-full" style="width: <?php echo $inactivePct; ?>%"></div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="text-sm text-gray-500">Statistics will appear when data is available.</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-card p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                    <div class="space-y-3">
                        <?php if ($hasLaravel && count($allStudents) > 0): foreach ($allStudents as $en): ?>
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-plus text-blue-600"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($en->user->name ?? 'Unknown'); ?></p>
                                    <p class="text-xs text-gray-500">Enrolled in <?php echo htmlspecialchars($en->workshop->title ?? ''); ?> • <?php echo $en->enrollment_date ? $en->enrollment_date->diffForHumans() : ''; ?></p>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <div class="text-sm text-gray-500">No recent activity.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance Tab -->
    <div class="tab-pane hidden" id="attendance">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Attendance</h2>
                <div class="text-sm text-gray-500">Mark and review attendance</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Present</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Exam Marks Tab -->
    <div class="tab-pane hidden" id="exam-marks">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Exam Marks</h2>
                <div class="text-sm text-gray-500">Record and track exam scores</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Average Score</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Class Routine Tab -->
    <div class="tab-pane hidden" id="class-routine">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Class Routine</h2>
                <div class="text-sm text-gray-500">Manage schedules and classes</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instructor</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Exam Management Tab -->
    <div class="tab-pane hidden" id="exam-management">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Exam Management</h2>
                <div class="text-sm text-gray-500">Create and manage exams</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    
    <!-- Workshop Students Tab -->
    <div class="tab-pane hidden" id="workshop-students">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Workshop Students</h2>
                <div class="flex space-x-2">
                    <form method="get" action="#workshop-students" class="flex space-x-2">
                        <select name="program" class="form-select form-select-sm">
                            <option value="">All Workshops</option>
                            <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                <option value="<?php echo (int) $w->id; ?>" <?php echo ($programId === (int) $w->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($w->title); ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Depertment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Helth</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel && count($workshopStudents) > 0): foreach ($workshopStudents as $en): ?>
                            <?php
                                $attendancePct = $en->getAttendancePercentage();
                                $examScore = $en->final_exam_score ?: null;
                                $batchLabel = '-';
                                if ($en->workshop) {
                                    $batch = $en->workshop->batches()->active()->orderBy('start_date')->first();
                                    if ($batch) { $batchLabel = ($batch->workshop->title ?? 'Workshop') . ' - ' . ($batch->name ?? 'Batch'); }
                                }
                                $subjectLabel = $en->workshop->title ?? '';
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($en->id); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($en->user->name ?? 'Unknown'); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($en->user->email ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($batchLabel); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($subjectLabel); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($en->user->phone ?? ''); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?php echo render_health_badge($attendancePct, $examScore); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <a href="#" class="btn btn-outline btn-sm">View</a>
                                    <a href="#" class="btn btn-secondary btn-sm">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No workshop students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">Recent 10 workshop enrollments.</div>
                <div class="flex space-x-2"></div>
            </div>
        </div>
    </div>
    
    <!-- Regular Students Tab -->
    <div class="tab-pane hidden" id="regular-students">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Regular Students</h2>
                <div class="flex space-x-2">
                    <div class="text-sm text-gray-500">Latest 10 regular students</div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Health</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel && count($regularStudents) > 0): foreach ($regularStudents as $stu): ?>
                            <?php
                                // Health from current workshop enrollment metrics if available
                                $attendancePct = null; $examScore = null;
                                try {
                                    $currentEn = method_exists($stu, 'currentWorkshop') ? $stu->currentWorkshop() : null;
                                    if ($currentEn) {
                                        if (method_exists($currentEn, 'getAttendancePercentage')) {
                                            $attendancePct = $currentEn->getAttendancePercentage();
                                        }
                                        $examScore = $currentEn->final_exam_score ?: null;
                                    }
                                } catch (\Throwable $e) { /* ignore */ }

                                // Department label
                                $deptLabel = '-';
                                if ($stu->department) {
                                    $deptLabel = method_exists($stu->department, 'getLocalizedName')
                                        ? $stu->department->getLocalizedName()
                                        : ($stu->department->name ?? '-');
                                }

                                // Subject from user's application preferred course, fallback to department
                                $subjectLabel = '-';
                                if ($stu->application && !empty($stu->application->preferred_course)) {
                                    $subjectLabel = $stu->application->preferred_course;
                                } elseif ($deptLabel !== '-') {
                                    $subjectLabel = $deptLabel;
                                }
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo (int)$stu->id; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($stu->name ?? 'Unknown'); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($stu->email ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($deptLabel); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($subjectLabel); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($stu->phone ?? ''); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?php echo render_health_badge($attendancePct, $examScore); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <a href="#" class="btn btn-outline btn-sm">View</a>
                                    <a href="#" class="btn btn-secondary btn-sm">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No regular students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">Latest entries shown.</div>
                <div class="flex space-x-2"></div>
            </div>
        </div>
    </div>
</div>

<style>
.tab-link {
    transition: all 0.3s ease;
    position: relative;
}

.tab-link:not(.active):hover {
    color: #4f46e5 !important;
}

.tab-link.active {
    color: #4f46e5;
}

.tab-link:not(.active)::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background-color: #4f46e5;
    transition: width 0.3s ease;
}

.tab-link:not(.active):hover::after {
    width: 100%;
}

.tab-link i {
    transition: transform 0.2s ease;
}

.tab-link:hover i {
    transform: scale(1.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links and panes
            tabLinks.forEach(tabLink => {
                tabLink.classList.remove('active', 'text-primary', 'border-primary');
                tabLink.classList.add('text-gray-500');
            });
            tabPanes.forEach(pane => pane.classList.add('hidden'));
            
            // Add active class to clicked link
            this.classList.remove('text-gray-500');
            this.classList.add('active', 'text-primary', 'border-primary');
            
            // Show corresponding pane
            const targetId = this.getAttribute('href').substring(1);
            const targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.remove('hidden');
            }
        });
    });
    
    // Applications tab actions
    window.rejectApplicationWithReason = async function(appId) {
        const reason = await (window.openPrompt ? openPrompt('Enter rejection reason:') : Promise.resolve(prompt('Enter rejection reason:')));
        if (!reason) { window.showToast && showToast('Rejection cancelled','info'); return; }
        fetch('ajax/applications.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=reject_application&id=${encodeURIComponent(appId)}&reason=${encodeURIComponent(reason)}`
        }).then(r => r.json()).then(data => {
            if (data && data.success) {
                if(window.showToast) { showToast('Application rejected','success'); setTimeout(()=>location.reload(), 500); } else { location.reload(); }
            } else {
                if(window.showToast) showToast(data.error || 'Failed to reject application','error'); else alert(data.error || 'Failed to reject application');
            }
        }).catch(() => { if(window.showToast) showToast('Network error','error'); else alert('Network error'); });
    }

    window.acceptApplicationWithBatch = async function(appId, selectId) {
        const sel = document.getElementById(selectId);
        const batchId = sel ? sel.value : '';
        if (!batchId) { if(window.showToast) showToast('Please select a batch','error'); else alert('Please select a batch'); return; }
        const proceed = window.openConfirm ? await openConfirm('Accept this application and assign batch?') : confirm('Accept this application and assign batch?');
        if(!proceed) { window.showToast && showToast('Action cancelled','info'); return; }
        // First accept application
        fetch('ajax/applications.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=accept_application&id=${encodeURIComponent(appId)}`
        }).then(r => r.json()).then(data => {
            if (data && data.success) {
                // Optionally, enroll or link batch via a future endpoint
                // For now, just reload
                if(window.showToast) { showToast('Application accepted','success'); setTimeout(()=>location.reload(), 500); } else { location.reload(); }
            } else {
                if(window.showToast) showToast(data.error || 'Failed to accept application','error'); else alert(data.error || 'Failed to accept application');
            }
        }).catch(() => { if(window.showToast) showToast('Network error','error'); else alert('Network error'); });
    }
});
</script>

<?php include 'includes/footer.php'; ?>