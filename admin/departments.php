<?php
/**
 * Department Management Page
 */
$title = 'Department Management - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Get all departments with their heads
$departments = \App\Models\Department::with('head')->orderBy('id', 'asc')->get();
$users = \App\Models\User::where('role', 'department_head')->orWhere('role', 'department_editor')->get();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Department Management</h1>
    <p class="text-gray-600">Manage departments, admins, and departmental resources</p>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Departments</p>
                <p class="text-2xl font-bold text-gray-900"><?= $departments->count() ?></p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-sitemap text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Admins</p>
                <p class="text-2xl font-bold text-gray-900"><?= $users->count() ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-chalkboard-teacher text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Batches</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo \App\Models\WorkshopBatch::count(); ?></p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-book-open text-warning text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Student Capacity</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?= $departments->sum(function($dept) {
                        return $dept->students()->count();
                    }) ?>
                </p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-users text-danger text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Departments Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <?php foreach($departments as $dept): ?>
    <div class="bg-white rounded-xl shadow-card card-hover">
        <div class="p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 <?= str_replace('text', 'bg', $dept->color_code) ?> rounded-lg flex items-center justify-center">
                        <i class="<?= $dept->icon ?> <?= $dept->color_code ?> text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900"><?= $dept->getLocalizedName() ?></h3>
                        <p class="text-sm text-gray-500"><?= $dept->description ?? 'No description' ?></p>
                    </div>
                </div>
                <span class="badge <?= $dept->is_active ? 'badge-success' : 'badge-danger' ?>">
                    <?= $dept->is_active ? 'Active' : 'Inactive' ?>
                </span>
            </div>
            
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-gray-900"><?= $dept->applications()->count() ?></p>
                    <p class="text-sm text-gray-500">Applications</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-gray-900"><?= $dept->students()->count() ?></p>
                    <p class="text-sm text-gray-500">Students</p>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-3">
                <button class="btn btn-primary flex-1" onclick="viewDepartment(<?= $dept->id ?>)">
                    <i class="fas fa-eye mr-2"></i>View
                </button>
                <button class="btn btn-outline" onclick="editDepartment(<?= $dept->id ?>)">
                    <i class="fas fa-edit"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Admins Management -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Admin Members</h2>
        <button class="btn btn-primary" onclick="addAdmin()">
            <i class="fas fa-plus mr-2"></i>Add Admin
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Experience</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($users as $faculty): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($faculty->name) ?>&size=40&background=0D8ABC&color=fff" alt="">
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900"><?= $faculty->name ?></div>
                                <div class="text-sm text-gray-500"><?= $faculty->email ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= $faculty->department ? $faculty->department->getLocalizedName() : 'Unassigned' ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= \App\Models\User::getRoles()[$faculty->role] ?? ucfirst($faculty->role) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= $faculty->created_at ? $faculty->created_at->diffInYears(now()) . ' years' : 'N/A' ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="#" class="text-primary hover:text-primary-dark mr-3" onclick="editAdmin(<?= $faculty->id ?>)">Edit</a>
                        <a href="#" class="text-danger hover:text-danger-dark" onclick="deleteAdmin(<?= $faculty->id ?>)">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Department Details Modal -->
<div id="department-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-card max-w-4xl w-full max-h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Department Details</h3>
                <button onclick="closeModal('department-modal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="department-details-content">
                <!-- Department details will be loaded here via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function viewDepartment(departmentId) {
    // Fetch department details via AJAX
    fetch('ajax/departments.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_department&id=' + departmentId
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error: ' + data.error);
            return;
        }
        
        // Display department details in modal
        const modalContent = document.getElementById('department-details-content');
        modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold mb-4">Department Information</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name (Bangla)</label>
                            <p class="text-gray-900">${data.name}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name (English)</label>
                            <p class="text-gray-900">${data.name_en}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Description</label>
                            <p class="text-gray-900">${data.description || 'N/A'}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    ${data.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                    ${data.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Department Head</label>
                            <p class="text-gray-900">${data.head_name}</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Statistics</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Students</label>
                            <p class="text-2xl font-bold text-gray-900">${data.students_count}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Applications</label>
                            <p class="text-2xl font-bold text-gray-900">${data.applications_count}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Created</label>
                            <p class="text-gray-900">${data.created_at}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="text-gray-900">${data.updated_at}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex space-x-3">
                <button class="btn btn-primary" onclick="editDepartment(${data.id})">
                    <i class="fas fa-edit mr-2"></i>Edit Department
                </button>
                <button class="btn btn-danger" onclick="deleteDepartment(${data.id})">
                    <i class="fas fa-trash mr-2"></i>Delete Department
                </button>
            </div>
        `;
        
        // Show modal
        document.getElementById('department-modal').classList.remove('hidden');
        document.getElementById('department-modal').classList.add('flex');
    })
    .catch(error => {
        alert('Error fetching department details: ' + error);
    });
}

function editDepartment(departmentId) {
    // In a real implementation, this would open a modal to edit department details
    alert('Edit department functionality would be implemented here for ID: ' + departmentId);
}

function addAdmin() {
    // In a real implementation, this would open a modal to add a new faculty member
    alert('Add admin functionality would be implemented here');
}

function editAdmin(facultyId) {
    // In a real implementation, this would open a modal to edit faculty details
    alert('Edit admin functionality would be implemented here for ID: ' + facultyId);
}

function deleteAdmin(facultyId) {
    if(confirm('Are you sure you want to delete this admin?')) {
        // In a real implementation, this would send an AJAX request to delete the faculty
        alert('Delete admin functionality would be implemented here for ID: ' + facultyId);
    }
}

function deleteDepartment(departmentId) {
    if(confirm('Are you sure you want to delete this department? This action cannot be undone.')) {
        // Send AJAX request
        fetch('ajax/departments.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete_department&id=${departmentId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            alert(data.message);
            // Reload page to reflect changes
            location.reload();
        })
        .catch(error => {
            alert('Error deleting department: ' + error);
        });
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}
</script>

<?php include 'includes/footer.php'; ?>