@extends('admin.layout')

@section('title', 'Applications Management')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Applications Management</h1>
    <p class="text-gray-600">Manage student applications and admissions</p>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Applications</p>
                <p class="text-2xl font-bold text-gray-900">{{ $applications->count() }}</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-file-alt text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Review</p>
                <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'pending')->count() }}</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-clock text-warning text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Selected</p>
                <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'selected')->count() }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-check-circle text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Rejected</p>
                <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'rejected')->count() }}</p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-times-circle text-danger text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Applications Table -->
<div class="bg-white rounded-xl shadow-card p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-900">All Applications</h2>
        <div class="flex space-x-2">
            <select id="department-filter" class="form-select form-select-sm">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->getLocalizedName() }}</option>
                @endforeach
            </select>
            <select id="status-filter" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="under_review">Under Review</option>
                <option value="interview_selected">Interview Selected</option>
                <option value="interview_completed">Interview Completed</option>
                <option value="selected">Selected</option>
                <option value="rejected">Rejected</option>
            </select>
            <button id="filter-btn" class="btn btn-primary btn-sm">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Application ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($applications as $application)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $application->application_number }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $application->name }}</div>
                        <div class="text-sm text-gray-500">{{ $application->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $application->department->getLocalizedName() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $application->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($application->status === 'under_review') bg-blue-100 text-blue-800
                            @elseif($application->status === 'interview_selected') bg-purple-100 text-purple-800
                            @elseif($application->status === 'interview_completed') bg-indigo-100 text-indigo-800
                            @elseif($application->status === 'selected') bg-green-100 text-green-800
                            @elseif($application->status === 'rejected') bg-red-100 text-red-800
                            @endif">
                            {{ \App\Models\Application::getStatuses()[$application->status] ?? ucfirst($application->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <?php $appId = $application->id; ?>
                        <a href="javascript:void(0)" class="text-primary hover:text-primary-dark mr-3" onclick="viewApplication(<?php echo $appId; ?>)">
                            <i class="fas fa-eye"></i> View
                        </a>
                        @if($application->status === 'pending' || $application->status === 'under_review')
                        <a href="javascript:void(0)" class="text-success hover:text-success-dark mr-3" onclick="scheduleInterview(<?php echo $appId; ?>)">
                            <i class="fas fa-calendar-check"></i> Interview
                        </a>
                        @endif
                        @if($application->status === 'interview_completed')
                        <a href="javascript:void(0)" class="text-success hover:text-success-dark mr-3" onclick="selectApplication(<?php echo $appId; ?>)">
                            <i class="fas fa-check"></i> Select
                        </a>
                        @endif
                        @if($application->status !== 'rejected')
                        <a href="javascript:void(0)" class="text-danger hover:text-danger-dark" onclick="rejectApplication(<?php echo $appId; ?>)">
                            <i class="fas fa-times"></i> Reject
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if($applications->count() == 0)
    <div class="text-center py-12">
        <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No applications found</h3>
        <p class="text-gray-500">There are currently no applications in the system.</p>
    </div>
    @endif
</div>

<!-- Application Details Modal -->
<div id="application-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-card max-w-4xl w-full max-h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Application Details</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="application-details-content">
                <!-- Application details will be loaded here via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function viewApplication(applicationId) {
    fetch(`/admin/applications/${applicationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const app = data.data;
                document.getElementById('application-details-content').innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Personal Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Name</p>
                                    <p class="font-medium">${app.name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Father's Name</p>
                                    <p class="font-medium">${app.father_name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Mother's Name</p>
                                    <p class="font-medium">${app.mother_name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Date of Birth</p>
                                    <p class="font-medium">${app.date_of_birth}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Gender</p>
                                    <p class="font-medium">${app.gender}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Contact Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Phone</p>
                                    <p class="font-medium">${app.phone}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Email</p>
                                    <p class="font-medium">${app.email || 'N/A'}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Present Address</p>
                                    <p class="font-medium">${app.present_address}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Permanent Address</p>
                                    <p class="font-medium">${app.permanent_address || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Educational Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Educational Qualification</p>
                                    <p class="font-medium">${app.educational_qualification}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Institution</p>
                                    <p class="font-medium">${app.institution || 'N/A'}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Previous Experience</p>
                                    <p class="font-medium">${app.previous_experience || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg mb-4">Application Details</h4>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Department</p>
                                    <p class="font-medium">${app.department.name}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Why Join</p>
                                    <p class="font-medium">${app.why_join}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Status</p>
                                    <p class="font-medium">${app.status}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Applied Date</p>
                                    <p class="font-medium">${new Date(app.created_at).toLocaleDateString()}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('application-modal').classList.remove('hidden');
                document.getElementById('application-modal').classList.add('flex');
            }
        });
}

async function scheduleInterview(applicationId) {
    const date = window.openPrompt ? await openPrompt('Enter interview date (YYYY-MM-DD):','YYYY-MM-DD') : prompt('Enter interview date (YYYY-MM-DD):');
    const time = window.openPrompt ? await openPrompt('Enter interview time (HH:MM):','HH:MM') : prompt('Enter interview time (HH:MM):');
    const venue = window.openPrompt ? await openPrompt('Enter interview venue:','Office / Online') : prompt('Enter interview venue:');
    
    if (date && time && venue) {
        fetch(`/admin/applications/${applicationId}/interview`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                date: date,
                time: time,
                venue: venue
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.showToast ? showToast('Interview scheduled successfully!','success') : alert('Interview scheduled successfully!');
                location.reload();
            } else {
                window.showToast ? showToast('Failed to schedule interview.','error') : alert('Failed to schedule interview.');
            }
        });
    }
}

async function selectApplication(applicationId) {
    if(window.openConfirm ? await openConfirm('Are you sure you want to select this applicant?') : confirm('Are you sure you want to select this applicant?')) {
        updateApplicationStatus(applicationId, 'selected');
    }
}

async function rejectApplication(applicationId) {
    const reason = window.openPrompt ? await openPrompt('Enter rejection reason:') : prompt('Enter rejection reason:');
    if (reason !== null) {
        updateApplicationStatus(applicationId, 'rejected', reason);
    }
}

function updateApplicationStatus(applicationId, status, reason = null) {
    fetch(`/admin/applications/${applicationId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            status: status,
            reason: reason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.showToast ? showToast('Application status updated successfully!','success') : alert('Application status updated successfully!');
            location.reload();
        } else {
            window.showToast ? showToast('Failed to update application status.','error') : alert('Failed to update application status.');
        }
    });
}

function closeModal() {
    document.getElementById('application-modal').classList.add('hidden');
    document.getElementById('application-modal').classList.remove('flex');
}

// Filter functionality
document.getElementById('filter-btn').addEventListener('click', function() {
    const department = document.getElementById('department-filter').value;
    const status = document.getElementById('status-filter').value;
    
    let url = '/admin/applications/filter?';
    if (department) url += `department_id=${department}&`;
    if (status) url += `status=${status}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // In a real implementation, this would update the table with filtered results
                window.showToast ? showToast(`Found ${data.data.length} applications matching your criteria.`,'info') : alert(`Found ${data.data.length} applications matching your criteria.`);
            }
        });
});
</script>
@endsection