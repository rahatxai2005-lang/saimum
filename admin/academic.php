<?php
/**
 * Academy Page (functional)
 */
$title = 'Academy - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Laravel context detection
$hasLaravel = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;

// Filters
$filterWorkshopId = isset($_GET['workshop']) ? (int) $_GET['workshop'] : null;

// Defaults
$workshops = [];
$attendanceEnrollments = [];
$examEnrollments = [];
$upcomingBatches = [];
$examSummary = [];

if ($hasLaravel) {
    try {
        // Workshops for filter dropdown
        $workshops = \App\Models\Workshop::orderBy('title')->get();

        // Attendance: recent enrollments, optionally filtered by workshop
        $attQuery = \App\Models\WorkshopEnrollment::with(['user','workshop'])
            ->latest('updated_at');
        if ($filterWorkshopId) {
            $attQuery->where('workshop_id', $filterWorkshopId);
        }
        $attendanceEnrollments = $attQuery->limit(20)->get();

        // Exam marks: enrollments having a final exam score
        $examQuery = \App\Models\WorkshopEnrollment::with(['user','workshop'])
            ->whereNotNull('final_exam_score')
            ->latest('updated_at');
        if ($filterWorkshopId) {
            $examQuery->where('workshop_id', $filterWorkshopId);
        }
        $examEnrollments = $examQuery->limit(100)->get();

        // Class routine: upcoming/ongoing batches
        $batchQuery = \App\Models\WorkshopBatch::with('workshop')->active()->orderBy('start_date');
        if ($filterWorkshopId) {
            $batchQuery->where('workshop_id', $filterWorkshopId);
        }
        $upcomingBatches = $batchQuery->limit(20)->get();

        // Exam management summary per workshop
        $byWorkshop = [];
        foreach (\App\Models\WorkshopEnrollment::with('workshop')->get() as $en) {
            $wid = $en->workshop_id;
            if ($filterWorkshopId && $wid !== $filterWorkshopId) continue;
            if (!isset($byWorkshop[$wid])) {
                $byWorkshop[$wid] = [
                    'workshop' => $en->workshop,
                    'total' => 0,
                    'scored' => 0,
                    'passed' => 0,
                    'failed' => 0,
                ];
            }
            $byWorkshop[$wid]['total']++;
            if ($en->final_exam_score !== null) {
                $byWorkshop[$wid]['scored']++;
            }
            if ($en->final_result === \App\Models\WorkshopEnrollment::RESULT_PASS) {
                $byWorkshop[$wid]['passed']++;
            } elseif ($en->final_result === \App\Models\WorkshopEnrollment::RESULT_FAIL) {
                $byWorkshop[$wid]['failed']++;
            }
        }
        $examSummary = $byWorkshop;
    } catch (\Throwable $e) {
        // Fail softly
    }
}
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Academy</h1>
    <p class="text-gray-600">Manage attendance, exam marks, class routines, and exams</p>
</div>

<div class="mb-8">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8" aria-label="Tabs">
            <a href="#attendance" class="tab-link border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm active group">
                <i class="fas fa-check-square mr-2"></i>Attendance
            </a>
            <a href="#exam-marks" class="tab-link text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm group">
                <i class="fas fa-chart-line mr-2"></i>Exam Marks
            </a>
            <a href="#class-routine" class="tab-link text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm group">
                <i class="fas fa-calendar-day mr-2"></i>Class Routine
            </a>
            <a href="#exam-management" class="tab-link text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm group">
                <i class="fas fa-clipboard-list mr-2"></i>Exam Management
            </a>
        </nav>
    </div>
</div>

<div id="tab-content">
    <!-- Attendance Tab -->
    <div class="tab-pane active" id="attendance">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Attendance</h2>
                <div class="flex items-center space-x-2">
                    <form method="get" action="#attendance" class="flex space-x-2">
                        <select name="workshop" class="form-select form-select-sm">
                            <option value="">All Workshops</option>
                            <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                <option value="<?php echo (int)$w->id; ?>" <?php echo $filterWorkshopId===(int)$w->id?'selected':'';?>><?php echo htmlspecialchars($w->title); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-2"></i>Filter</button>
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workshop</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Updated</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel && count($attendanceEnrollments) > 0): foreach ($attendanceEnrollments as $en): ?>
                        <?php $pct = method_exists($en,'getAttendancePercentage') ? $en->getAttendancePercentage() : null; ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="font-medium"><?php echo htmlspecialchars($en->user->name ?? 'Unknown'); ?></div>
                                <div class="text-xs text-gray-500"><?php echo htmlspecialchars($en->user->email ?? ''); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($en->workshop->title ?? ''); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="badge <?php echo ($pct!==null && $pct>=75)?'badge-success':(($pct!==null && $pct>=50)?'badge-warning':'badge-danger'); ?>"><?php echo $pct!==null?($pct.'%'):'-'; ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $en->updated_at ? $en->updated_at->diffForHumans() : '-'; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No records found.</td></tr>
                        <?php endif; ?>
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
                <div class="flex items-center space-x-2">
                    <form method="get" action="#exam-marks" class="flex space-x-2">
                        <select name="workshop" class="form-select form-select-sm">
                            <option value="">All Workshops</option>
                            <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                <option value="<?php echo (int)$w->id; ?>" <?php echo $filterWorkshopId===(int)$w->id?'selected':'';?>><?php echo htmlspecialchars($w->title); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-2"></i>Filter</button>
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workshop</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Students (Scored)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Average Score</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel):
                            // Aggregate by workshop
                            $agg = [];
                            foreach ($examEnrollments as $en) {
                                $wid = $en->workshop_id;
                                if (!isset($agg[$wid])) { $agg[$wid] = ['title' => $en->workshop->title ?? 'Workshop', 'sum' => 0, 'cnt' => 0]; }
                                if ($en->final_exam_score !== null) { $agg[$wid]['sum'] += (float)$en->final_exam_score; $agg[$wid]['cnt']++; }
                            }
                            if (count($agg) > 0): foreach ($agg as $wid => $row): $avg = $row['cnt'] ? round($row['sum'] / $row['cnt'], 2) : 0; ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $row['cnt']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $avg; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <button class="btn btn-outline btn-sm" disabled>View</button>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="4" class="px-6 py-6 text-center text-sm text-gray-500">No exam scores found.</td></tr>
                        <?php endif; else: ?>
                            <tr><td colspan="4" class="px-6 py-6 text-center text-sm text-gray-500">No data available.</td></tr>
                        <?php endif; ?>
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
                <div class="flex items-center space-x-2">
                    <form method="get" action="#class-routine" class="flex space-x-2">
                        <select name="workshop" class="form-select form-select-sm">
                            <option value="">All Workshops</option>
                            <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                <option value="<?php echo (int)$w->id; ?>" <?php echo $filterWorkshopId===(int)$w->id?'selected':'';?>><?php echo htmlspecialchars($w->title); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-2"></i>Filter</button>
                    </form>
                </div>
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
                        <?php if ($hasLaravel && count($upcomingBatches) > 0): foreach ($upcomingBatches as $b): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php
                                if ($b->start_date) {
                                    if (is_object($b->start_date) && method_exists($b->start_date, 'format')) {
                                        echo $b->start_date->format('l, M d');
                                    } else {
                                        $ts = strtotime((string)$b->start_date);
                                        echo $ts ? date('l, M d', $ts) : '-';
                                    }
                                } else {
                                    echo '-';
                                }
                            ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($b->workshop->title ?? ''); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">-</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No upcoming classes found.</td></tr>
                        <?php endif; ?>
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
                <div class="flex items-center space-x-2">
                    <form method="get" action="#exam-management" class="flex space-x-2">
                        <select name="workshop" class="form-select form-select-sm">
                            <option value="">All Workshops</option>
                            <?php if ($hasLaravel): foreach ($workshops as $w): ?>
                                <option value="<?php echo (int)$w->id; ?>" <?php echo $filterWorkshopId===(int)$w->id?'selected':'';?>><?php echo htmlspecialchars($w->title); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter mr-2"></i>Filter</button>
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workshop</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Students (Scored)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Passed / Failed</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pass Rate</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel && count($examSummary) > 0): foreach ($examSummary as $wsId => $row): 
                            $scored = $row['scored']; $passed = $row['passed']; $failed = $row['failed'];
                            $rate = $scored ? round(($passed * 100) / $scored, 1) : 0;
                        ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($row['workshop']->title ?? ''); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $scored; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $passed; ?> / <?php echo $failed; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="badge <?php echo ($rate>=60)?'badge-success':(($rate>=40)?'badge-warning':'badge-danger'); ?>"><?php echo $rate; ?>%</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button class="btn btn-outline btn-sm" disabled>View</button>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No exam data found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.tab-link { transition: all 0.3s ease; position: relative; }
.tab-link:not(.active):hover { color: #4f46e5 !important; }
.tab-link.active { color: #4f46e5; }
.tab-link:not(.active)::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background-color: #4f46e5; transition: width 0.3s ease; }
.tab-link:not(.active):hover::after { width: 100%; }
.tab-link i { transition: transform 0.2s ease; }
.tab-link:hover i { transform: scale(1.1); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabLinks = document.querySelectorAll('.tab-link');
  const tabPanes = document.querySelectorAll('.tab-pane');
  tabLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      tabLinks.forEach(tabLink => { tabLink.classList.remove('active','text-primary','border-primary'); tabLink.classList.add('text-gray-500'); });
      tabPanes.forEach(pane => pane.classList.add('hidden')); 
      this.classList.remove('text-gray-500');
      this.classList.add('active','text-primary','border-primary');
      const targetId = this.getAttribute('href').substring(1);
      const targetPane = document.getElementById(targetId);
      if (targetPane) { targetPane.classList.remove('hidden'); targetPane.classList.add('block'); }
    });
  });
});
</script>

<?php include 'includes/footer.php'; ?>
