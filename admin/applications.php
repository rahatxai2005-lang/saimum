<?php
        // Applications Management Page (legacy UI inside Laravel)
        $title = 'Applications - Saimum Shilpigosthi Admin';
        include 'includes/header.php';

        $hasLaravel = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;

        // Defaults and filters
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
        $departmentFilter = isset($_GET['department']) ? (int) $_GET['department'] : 0;

        $applications = [];
        $departments = [];
        $statuses = [];
        $counts = [
            'total' => 0,
            'pending' => 0,
            'interview' => 0,
            'accepted' => 0,
            'rejected' => 0,
        ];

        if ($hasLaravel) {
            try {
                $statuses = \App\Models\Application::getStatuses();
                $departments = \App\Models\Department::orderBy('name_en')->get();

                // Query for table list
                $listQ = \App\Models\Application::with('department')->latest();
                if ($departmentFilter) {
                    $listQ->where('preferred_department_id', $departmentFilter);
                }
                if ($statusFilter && isset($statuses[$statusFilter])) {
                    $listQ->where('status', $statusFilter);
                }
                if ($q !== '') {
                    $listQ->where(function ($qq) use ($q) {
                        $qq->where('name', 'like', "%".$q."%")
                           ->orWhere('phone', 'like', "%".$q."%")
                           ->orWhere('email', 'like', "%".$q."%")
                           ->orWhere('application_number', 'like', "%".$q."%");
                    });
                }
                // Fetch list (limit for performance)
                $applications = $listQ->limit(50)->get();

                // Stats counts (independent of current status filter; respect department/search)
                $countBase = \App\Models\Application::query();
                if ($departmentFilter) {
                    $countBase->where('preferred_department_id', $departmentFilter);
                }
                if ($q !== '') {
                    $countBase->where(function ($qq) use ($q) {
                        $qq->where('name', 'like', "%".$q."%")
                           ->orWhere('phone', 'like', "%".$q."%")
                           ->orWhere('email', 'like', "%".$q."%")
                           ->orWhere('application_number', 'like', "%".$q."%");
                    });
                }
                $counts['total'] = (clone $countBase)->count();
                $counts['pending'] = (clone $countBase)->where('status', 'pending')->count();
                $counts['accepted'] = (clone $countBase)->where('status', 'accepted')->count();
                $counts['rejected'] = (clone $countBase)->where('status', 'rejected')->count();
                $counts['interview'] = (clone $countBase)->whereIn('status', ['under_review','interview_scheduled','interview_completed'])->count();
            } catch (\Throwable $e) {
                // Fail softly; keep page rendering
            }
        }

        // Helper for status badge classes
        function app_status_badge_class($status) {
            switch ($status) {
                case 'pending': return 'bg-yellow-100 text-yellow-800';
                case 'under_review': return 'bg-blue-100 text-blue-800';
                case 'interview_scheduled': return 'bg-purple-100 text-purple-800';
                case 'interview_completed': return 'bg-indigo-100 text-indigo-800';
                case 'accepted': return 'bg-green-100 text-green-800';
                case 'rejected': return 'bg-red-100 text-red-800';
                case 'enrolled': return 'bg-emerald-100 text-emerald-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }
    ?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Applications</h1>
            <p class="text-gray-600">Review, schedule interviews, accept or reject applications</p>
            <div class="mt-2 text-sm text-gray-500">Showing latest 50 results<?php echo $departmentFilter ? ' • Filtered by department' : ''; ?><?php echo $statusFilter ? ' • Status: '.htmlspecialchars($statuses[$statusFilter] ?? $statusFilter) : ''; ?><?php echo $q ? ' • Search: '.htmlspecialchars($q) : ''; ?>.</div>
            <div class="mt-3">
                <a href="<?php echo route('admin.applications.index'); ?>" class="text-primary text-sm"><i class="fas fa-rotate mr-1"></i>Reset filters</a>
            </div>
    
        </div>

        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $hasLaravel ? number_format($counts['total']) : '0'; ?></p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full"><i class="fas fa-file-alt text-primary text-xl"></i></div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pending</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $hasLaravel ? number_format($counts['pending']) : '0'; ?></p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-full"><i class="fas fa-hourglass-half text-warning text-xl"></i></div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Interviews</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $hasLaravel ? number_format($counts['interview']) : '0'; ?></p>
                    </div>
                    <div class="p-3 bg-indigo-100 rounded-full"><i class="fas fa-microphone-alt text-indigo-600 text-xl"></i></div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Accepted</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $hasLaravel ? number_format($counts['accepted']) : '0'; ?></p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full"><i class="fas fa-check text-success text-xl"></i></div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-card p-6 mb-6">
            <form id="filter-form" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select id="department-filter" name="department" class="form-input">
                        <option value="0">All Departments</option>
                        <?php if ($hasLaravel): foreach ($departments as $d): ?>
                            <option value="<?php echo (int)$d->id; ?>" <?php echo $departmentFilter === (int)$d->id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(method_exists($d,'getLocalizedName') ? $d->getLocalizedName() : ($d->name_en ?? $d->name)); ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select id="status-filter" name="status" class="form-input">
                        <option value="">All Statuses</option>
                        <?php if ($hasLaravel): foreach ($statuses as $key => $label): ?>
                            <option value="<?php echo htmlspecialchars($key); ?>" <?php echo $statusFilter === $key ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Name, phone, email, app no" class="form-input" />
                </div>
                <div class="flex items-end space-x-2">
                    <button id="filter-btn" type="submit" class="btn btn-primary w-full"><i class="fas fa-filter mr-2"></i>Filter</button>
                </div>
            </form>
        </div>

        <!-- Applications table -->
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Applications</h2>
                <div class="text-sm text-gray-500"><?php echo $hasLaravel ? count($applications) : 0; ?> results</div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">App No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($hasLaravel && count($applications) > 0): foreach ($applications as $app): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($app->application_number ?? ('#'.$app->id)); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($app->name ?? ''); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($app->email ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($app->department ? (method_exists($app->department,'getLocalizedName') ? $app->department->getLocalizedName() : ($app->department->name ?? '')) : '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo htmlspecialchars($app->phone ?? ''); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php $cls = app_status_badge_class($app->status ?? ''); $label = $statuses[$app->status] ?? ucfirst($app->status ?? '-'); ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $cls; ?>"><?php echo htmlspecialchars($label); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo $app->created_at ? $app->created_at->format('M d, Y') : ''; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <button class="btn btn-outline btn-sm" onclick="viewApplication(<?php echo (int)$app->id; ?>)"><i class="fas fa-eye mr-1"></i>View</button>
                                    <button class="btn btn-secondary btn-sm" onclick="scheduleInterview(<?php echo (int)$app->id; ?>)"><i class="fas fa-calendar-check mr-1"></i>Interview</button>
                                    <button class="btn btn-success btn-sm" onclick="selectApplication(<?php echo (int)$app->id; ?>)"><i class="fas fa-check mr-1"></i>Accept</button>
                                    <button class="btn btn-danger btn-sm" onclick="rejectApplication(<?php echo (int)$app->id; ?>)"><i class="fas fa-times mr-1"></i>Reject</button>
                                    <?php if (method_exists($app, 'isEnrolled') && method_exists($app, 'isAccepted') && ($app->isEnrolled() || $app->isAccepted())): ?>
                                        <span class="inline-flex items-center text-xs text-gray-400" title="Cannot delete accepted/enrolled application">
                                            <i class="fas fa-lock mr-1"></i>Locked
                                        </span>
                                    <?php else: ?>
                                        <button class="btn btn-danger btn-sm" onclick="deleteApplication(<?php echo (int)$app->id; ?>)"><i class="fas fa-trash mr-1"></i>Delete</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No applications found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Application Details Modal -->
        <div id="application-modal" class="fixed inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-black bg-opacity-40" onclick="closeModal()"></div>
            <div class="absolute inset-0 flex items-center justify-center p-4">
                <div class="bg-white rounded-xl shadow-card w-full max-w-5xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Application Details</h3>
                        <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()"><i class="fas fa-times"></i></button>
                    </div>
                    <div id="application-details-content" class="text-sm text-gray-700">
                        <div class="text-center py-8 text-gray-400"><i class="fas fa-spinner fa-spin mr-2"></i>Loading...</div>
                    </div>
                    <div class="mt-6 text-right">
                        <button class="btn btn-outline" onclick="closeModal()">Close</button>
                    </div>
                </div>
            </div>
    
        </div>

    <script>
    // Laravel CSRF token for AJAX (when running inside Laravel)
     const LARAVEL_CSRF = (function(){ try { return <?php echo $hasLaravel ? ('"'.(function_exists('csrf_token')?csrf_token():'').'"') : '""'; ?>; } catch(e){ return ''; } })();
     const AJAX_URL = <?php echo $hasLaravel ? ('"'.route('admin.ajax.applications').'"') : '"/admin/ajax/applications.php"'; ?>;
        async function parseJsonOrText(res){
            const ct = (res.headers && res.headers.get && res.headers.get('content-type')) || '';
            const text = await res.text();
            if (!res.ok) {
                throw new Error(text.substring(0, 300));
            }
            try {
                if (ct.includes('application/json')) return JSON.parse(text);
                // Attempt JSON anyway, else throw text
                return JSON.parse(text);
            } catch(_) {
                throw new Error(text.substring(0, 300));
            }
        }

        function viewApplication(applicationId) {
            // Fetch application details via AJAX
            fetch(AJAX_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': LARAVEL_CSRF,
                },
                body: `_token=${encodeURIComponent(LARAVEL_CSRF)}&action=get_application&id=${encodeURIComponent(applicationId)}`
            })
            .then(parseJsonOrText)
            .then(data => {
                if (data.error) {
                    window.showToast ? showToast('Error: ' + data.error, 'error') : alert('Error: ' + data.error);
                    return;
                }
        
                // Display application details in modal
                const modalContent = document.getElementById('application-details-content');
                modalContent.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Personal Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Application Number</label>
                                    <p class="text-gray-900">${data.application_number}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Name</label>
                                    <p class="text-gray-900">${data.name}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Father's Name</label>
                                    <p class="text-gray-900">${data.father_name}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Mother's Name</label>
                                    <p class="text-gray-900">${data.mother_name}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Phone</label>
                                    <p class="text-gray-900">${data.phone}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Email</label>
                                    <p class="text-gray-900">${data.email || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Date of Birth</label>
                                    <p class="text-gray-900">${data.date_of_birth || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Gender</label>
                                    <p class="text-gray-900">${data.gender}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Address & Education</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Present Address</label>
                                    <p class="text-gray-900">${data.present_address}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Permanent Address</label>
                                    <p class="text-gray-900">${data.permanent_address || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">NID Number</label>
                                    <p class="text-gray-900">${data.nid_number || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Birth Certificate Number</label>
                                    <p class="text-gray-900">${data.birth_certificate_number || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Educational Qualification</label>
                                    <p class="text-gray-900">${data.educational_qualification}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Institution</label>
                                    <p class="text-gray-900">${data.institution || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Preferences</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Preferred Department</label>
                                    <p class="text-gray-900">${data.preferred_department}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Preferred Course</label>
                                    <p class="text-gray-900">${data.preferred_course || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Previous Experience</label>
                                    <p class="text-gray-900">${data.previous_experience || 'N/A'}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Why Join</label>
                                    <p class="text-gray-900">${data.why_join || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Application Status</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Status</label>
                                    <p class="text-gray-900">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            ${data.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                              data.status === 'under_review' ? 'bg-blue-100 text-blue-800' : 
                                              data.status === 'interview_scheduled' ? 'bg-purple-100 text-purple-800' : 
                                              data.status === 'interview_completed' ? 'bg-indigo-100 text-indigo-800' : 
                                              data.status === 'accepted' ? 'bg-green-100 text-green-800' : 
                                              data.status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                              data.status === 'enrolled' ? 'bg-emerald-100 text-emerald-800' :
                                              'bg-gray-100 text-gray-800'}">
                                            ${data.status_label}
                                        </span>
                                    </p>
                                </div>
                                ${data.interview_date ? `
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Interview Date</label>
                                    <p class="text-gray-900">${data.interview_date}</p>
                                </div>
                                ` : ''}
                                ${data.interview_venue ? `
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Interview Venue</label>
                                    <p class="text-gray-900">${data.interview_venue}</p>
                                </div>
                                ` : ''}
                                ${data.interview_notes ? `
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Interview Notes</label>
                                    <p class="text-gray-900">${data.interview_notes}</p>
                                </div>
                                ` : ''}
                                ${data.interview_score ? `
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Interview Score</label>
                                    <p class="text-gray-900">${data.interview_score}</p>
                                </div>
                                ` : ''}
                                ${data.rejection_reason ? `
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Rejection Reason</label>
                                    <p class="text-gray-900">${data.rejection_reason}</p>
                                </div>
                                ` : ''}
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Applied Date</label>
                                    <p class="text-gray-900">${data.created_at}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
        
                // Show modal
                document.getElementById('application-modal').classList.remove('hidden');
                document.getElementById('application-modal').classList.add('flex');
            })
            .catch(error => {
                window.showToast ? showToast('Error fetching application details: ' + error,'error') : alert('Error fetching application details: ' + error);
            });
        }

        async function scheduleInterview(applicationId) {
            const date = window.openPrompt ? await openPrompt('Enter interview date (YYYY-MM-DD):','YYYY-MM-DD') : prompt('Enter interview date (YYYY-MM-DD):');
            if (!date) return;
            const time = window.openPrompt ? await openPrompt('Enter interview time (HH:MM):','HH:MM') : prompt('Enter interview time (HH:MM):');
            if (!time) return;
            const venue = window.openPrompt ? await openPrompt('Enter interview venue:','Office / Online') : prompt('Enter interview venue:');
            if (!venue) return;
    
            return fetch(AJAX_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': LARAVEL_CSRF,
                },
                body: `_token=${encodeURIComponent(LARAVEL_CSRF)}&action=schedule_interview&id=${encodeURIComponent(applicationId)}&interview_date=${encodeURIComponent(date)}&interview_time=${encodeURIComponent(time)}&interview_venue=${encodeURIComponent(venue)}`
            }).then(parseJsonOrText)
            .then(data => {
                if (data.error) { window.showToast ? showToast('Error: ' + data.error,'error') : alert('Error: ' + data.error); return; }
                window.showToast ? showToast(data.message,'success') : alert(data.message);
                location.reload();
            })
            .catch(err => { window.showToast ? showToast('Error scheduling interview: ' + err,'error') : alert('Error scheduling interview: ' + err); });
        }

        async function selectApplication(applicationId) {
            const ok = window.openConfirm ? await openConfirm('Accept this application?') : confirm('Accept this application?');
            if(!ok) return;
            fetch(AJAX_URL, {
                method: 'POST', headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': LARAVEL_CSRF,
                },
                body: `_token=${encodeURIComponent(LARAVEL_CSRF)}&action=accept_application&id=${encodeURIComponent(applicationId)}`
            }).then(parseJsonOrText).then(data => {
                if (data.error) { window.showToast ? showToast('Error: ' + data.error,'error') : alert('Error: ' + data.error); return; }
                window.showToast ? showToast(data.message,'success') : alert(data.message);
                location.reload();
            }).catch(err => { window.showToast ? showToast('Error accepting application: ' + err,'error') : alert('Error accepting application: ' + err); });
        }

        async function rejectApplication(applicationId) {
            const reason = window.openPrompt ? await openPrompt('Enter rejection reason:') : prompt('Enter rejection reason:');
            if (!reason) return;
            const ok = window.openConfirm ? await openConfirm('Reject this application?') : confirm('Reject this application?');
            if(!ok) return;
            fetch(AJAX_URL, {
                method: 'POST', headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': LARAVEL_CSRF,
                },
                body: `_token=${encodeURIComponent(LARAVEL_CSRF)}&action=reject_application&id=${encodeURIComponent(applicationId)}&reason=${encodeURIComponent(reason)}`
            }).then(parseJsonOrText).then(data => {
                if (data.error) { window.showToast ? showToast('Error: ' + data.error,'error') : alert('Error: ' + data.error); return; }
                window.showToast ? showToast(data.message,'success') : alert(data.message);
                location.reload();
            }).catch(err => { window.showToast ? showToast('Error rejecting application: ' + err,'error') : alert('Error rejecting application: ' + err); });
        }

        async function deleteApplication(applicationId) {
            const ok = window.openConfirm ? await openConfirm('Permanently delete this application? This cannot be undone.') : confirm('Permanently delete this application? This cannot be undone.');
            if(!ok) return;
            fetch(AJAX_URL, {
                method: 'POST', headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': LARAVEL_CSRF,
                },
                body: `_token=${encodeURIComponent(LARAVEL_CSRF)}&action=delete_application&id=${encodeURIComponent(applicationId)}`
            }).then(parseJsonOrText).then(data => {
                if (data.error) { window.showToast ? showToast('Error: ' + data.error,'error') : alert('Error: ' + data.error); return; }
                window.showToast ? showToast(data.message || 'Application deleted','success') : alert(data.message || 'Application deleted');
                location.reload();
            }).catch(err => { window.showToast ? showToast('Error deleting application: ' + err,'error') : alert('Error deleting application: ' + err); });
        }

        function closeModal() {
            const m = document.getElementById('application-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        // Submit filter form if JS hooked
        document.addEventListener('DOMContentLoaded', function(){
            var fb = document.getElementById('filter-btn');
            if (fb) {
                fb.addEventListener('click', function(){
                    // Let the form submit naturally
                });
            }
        });
        </script>

        <?php include 'includes/footer.php'; ?>