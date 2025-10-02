<?php
/**
 * Role Management Page
 */
$title = 'Role Management - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Check if user can manage roles (only super admin and director)
if (!canManageUsers($user)) {
    header('Location: dashboard.php');
    exit;
}

// Get all users with their roles
$users = \App\Models\User::with('department')->orderBy('id', 'asc')->get();

// Get all departments
$departments = \App\Models\Department::orderBy('id', 'asc')->get();

// Get all available roles
$availableRoles = \App\Models\User::getRoles();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Role Management</h1>
    <p class="text-gray-600">Manage user roles and permissions</p>
</div>

<!-- Role Assignment Form -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">Assign Role to User</h2>
    
    <form id="role-form" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                <select id="user-select" class="form-select w-full" required>
                    <option value="">Select a user</option>
                    <?php foreach($users as $usr): ?>
                    <option value="<?= $usr->id ?>"><?= $usr->name ?> (<?= $usr->email ?: $usr->phone ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Assign Role</label>
                <select id="role-select" class="form-select w-full" required>
                    <option value="">Select a role</option>
                    <?php foreach($availableRoles as $roleKey => $roleLabel): ?>
                    <option value="<?= $roleKey ?>"><?= $roleLabel ?> (<?= $roleKey ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div id="department-field" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-2">Assign Department</label>
            <select id="department-select" class="form-select w-full">
                <option value="">Select a department</option>
                <?php foreach($departments as $dept): ?>
                <option value="<?= $dept->id ?>"><?= $dept->getLocalizedName() ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="flex space-x-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-tag mr-2"></i>Assign Role
            </button>
            <button type="reset" class="btn btn-outline">
                <i class="fas fa-redo mr-2"></i>Reset
            </button>
        </div>
    </form>
</div>

<!-- Users with Roles Table -->
<div class="bg-white rounded-xl shadow-card p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Users and Their Roles</h2>
        <div class="flex space-x-2">
            <input type="text" id="search-users" placeholder="Search users..." class="form-input w-64">
            <select id="filter-role" class="form-select">
                <option value="">All Roles</option>
                <?php foreach($availableRoles as $roleKey => $roleLabel): ?>
                <option value="<?= $roleKey ?>"><?= $roleLabel ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="users-table-body">
                <?php foreach($users as $usr): ?>
                <tr data-user-id="<?= $usr->id ?>" data-role="<?= $usr->role ?>" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?= urlencode($usr->name) ?>&size=40&background=0D8ABC&color=fff" alt="">
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900"><?= $usr->name ?></div>
                                <div class="text-sm text-gray-500"><?= $usr->email ?: $usr->phone ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?= $availableRoles[$usr->role] ?? ucfirst($usr->role) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= $usr->department ? $usr->department->getLocalizedName() : 'N/A' ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            <?= $usr->status === 'active' ? 'bg-green-100 text-green-800' : 
                               ($usr->status === 'inactive' ? 'bg-yellow-100 text-yellow-800' : 
                                'bg-red-100 text-red-800') ?>">
                            <?= ucfirst($usr->status) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button onclick="editUserRole(<?= $usr->id ?>)" class="text-primary hover:text-primary-dark mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php if (canManageUsers($user) && $usr->role !== 'super_admin'): ?>
                        <button onclick="deleteUser(<?= $usr->id ?>)" class="text-danger hover:text-danger-dark">
                            <i class="fas fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Role Details Modal -->
<div id="role-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-card max-w-2xl w-full max-h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold">Edit User Role</h3>
                <button onclick="closeModal('role-modal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="role-modal-content">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide department field based on role selection
document.getElementById('role-select').addEventListener('change', function() {
    const departmentField = document.getElementById('department-field');
    const selectedRole = this.value;
    
    // Show department field for department-specific roles
    if (['department_editor', 'department_head'].includes(selectedRole)) {
        departmentField.classList.remove('hidden');
    } else {
        departmentField.classList.add('hidden');
        document.getElementById('department-select').value = '';
    }
});

// Handle form submission
document.getElementById('role-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const userId = document.getElementById('user-select').value;
    const role = document.getElementById('role-select').value;
    const departmentId = document.getElementById('department-select').value;
    
    if (!userId || !role) {
        alert('Please select both user and role');
        return;
    }
    
    // Send AJAX request to update user role
    fetch('ajax/users.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_user_role&id=${userId}&role=${role}&department_id=${departmentId || ''}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error: ' + data.error);
            return;
        }
        
        alert(data.message);
        location.reload();
    })
    .catch(error => {
        alert('Error updating role: ' + error);
    });
});

// Edit user role
function editUserRole(userId) {
    // Fetch user details via AJAX
    fetch('ajax/users.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_user&id=' + userId
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error: ' + data.error);
            return;
        }
        
        // Display user role details in modal
        const modalContent = document.getElementById('role-modal-content');
        modalContent.innerHTML = `
            <form id="edit-role-form" class="space-y-6">
                <input type="hidden" id="edit-user-id" value="${data.id}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=${encodeURIComponent(data.name)}&size=40&background=0D8ABC&color=fff" alt="">
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">${data.name}</div>
                                <div class="text-sm text-gray-500">${data.email || data.phone}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Role</label>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            ${data.role_label}
                        </span>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Assign New Role</label>
                    <select id="edit-role-select" class="form-select w-full" required>
                        <option value="">Select a role</option>
                        <?php foreach($availableRoles as $roleKey => $roleLabel): ?>
                        <option value="<?= $roleKey ?>"><?= $roleLabel ?> (<?= $roleKey ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="edit-department-field" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Assign Department</label>
                    <select id="edit-department-select" class="form-select w-full">
                        <option value="">Select a department</option>
                        <?php foreach($departments as $dept): ?>
                        <option value="<?= $dept->id ?>"><?= $dept->getLocalizedName() ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="flex space-x-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Update Role
                    </button>
                    <button type="button" onclick="closeModal('role-modal')" class="btn btn-outline">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>
        `;
        
        // Set initial values
        document.getElementById('edit-role-select').value = data.role;
        if (data.department_id) {
            document.getElementById('edit-department-select').value = data.department_id;
        }
        
        // Show/hide department field based on role
        const editRoleSelect = document.getElementById('edit-role-select');
        const editDepartmentField = document.getElementById('edit-department-field');
        
        if (['department_editor', 'department_head'].includes(editRoleSelect.value)) {
            editDepartmentField.classList.remove('hidden');
        }
        
        editRoleSelect.addEventListener('change', function() {
            if (['department_editor', 'department_head'].includes(this.value)) {
                editDepartmentField.classList.remove('hidden');
            } else {
                editDepartmentField.classList.add('hidden');
                document.getElementById('edit-department-select').value = '';
            }
        });
        
        // Handle form submission
        document.getElementById('edit-role-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('edit-user-id').value;
            const role = document.getElementById('edit-role-select').value;
            const departmentId = document.getElementById('edit-department-select').value;
            
            // Send AJAX request to update user role
            fetch('ajax/users.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update_user_role&id=${userId}&role=${role}&department_id=${departmentId || ''}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error: ' + data.error);
                    return;
                }
                
                alert(data.message);
                closeModal('role-modal');
                location.reload();
            })
            .catch(error => {
                alert('Error updating role: ' + error);
            });
        });
        
        // Show modal
        document.getElementById('role-modal').classList.remove('hidden');
        document.getElementById('role-modal').classList.add('flex');
    })
    .catch(error => {
        alert('Error fetching user details: ' + error);
    });
}

// Delete user
function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        // Send AJAX request to delete user
        fetch('ajax/users.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete_user&id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            alert(data.message);
            location.reload();
        })
        .catch(error => {
            alert('Error deleting user: ' + error);
        });
    }
}

// Close modal
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

// Search and filter functionality
document.getElementById('search-users').addEventListener('input', function() {
    filterUsers();
});

document.getElementById('filter-role').addEventListener('change', function() {
    filterUsers();
});

function filterUsers() {
    const searchTerm = document.getElementById('search-users').value.toLowerCase();
    const roleFilter = document.getElementById('filter-role').value;
    
    const rows = document.querySelectorAll('#users-table-body tr');
    rows.forEach(row => {
        const userName = row.querySelector('.text-sm.font-medium.text-gray-900').textContent.toLowerCase();
        const userEmail = row.querySelector('.text-sm.text-gray-500').textContent.toLowerCase();
        const userRole = row.getAttribute('data-role');
        
        const matchesSearch = searchTerm === '' || 
            userName.includes(searchTerm) || 
            userEmail.includes(searchTerm);
            
        const matchesRole = roleFilter === '' || userRole === roleFilter;
        
        if (matchesSearch && matchesRole) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>