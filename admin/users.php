<script>
// Handle form submission
document.getElementById('user-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'update_user');
    
    // If it's a new user, change action
    if (!document.getElementById('user-id').value) {
        formData.set('action', 'create_user');
    }
    
    // Convert FormData to URL encoded string
    const params = new URLSearchParams();
    for (const pair of formData) {
        params.append(pair[0], pair[1]);
    }
    
    fetch('ajax/users.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: params
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error: ' + data.error);
            return;
        }
        
        alert(data.message);
        closeModal('user-form-modal');
        // Reload page to reflect changes
        location.reload();
    })
    .catch(error => {
        alert('Error saving user: ' + error);
    });
});

function addUser() {
    // Reset form
    document.getElementById('user-form').reset();
    document.getElementById('user-id').value = '';
    document.getElementById('user-form-title').textContent = 'Add New User';
    
    // Show modal
    document.getElementById('user-form-modal').classList.remove('hidden');
    document.getElementById('user-form-modal').classList.add('flex');
}

function viewUser(userId) {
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
        
        // Display user details in modal
        const modalContent = document.getElementById('user-details-content');
        modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold mb-4">Personal Information</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">User ID</label>
                            <p class="text-gray-900">#${data.id}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name</label>
                            <p class="text-gray-900">${data.name}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="text-gray-900">${data.email || 'N/A'}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone</label>
                            <p class="text-gray-900">${data.phone}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Application Number</label>
                            <p class="text-gray-900">${data.application_number || 'N/A'}</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Account Information</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Role</label>
                            <p class="text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    ${data.role_label}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Department</label>
                            <p class="text-gray-900">${data.department}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="text-gray-900">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    ${data.status === 'active' ? 'bg-green-100 text-green-800' : 
                                      data.status === 'inactive' ? 'bg-yellow-100 text-yellow-800' : 
                                      'bg-red-100 text-red-800'}">
                                    ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Last Login</label>
                            <p class="text-gray-900">${data.last_login_at}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Member Since</label>
                            <p class="text-gray-900">${data.created_at}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex space-x-3">
                <button class="btn btn-primary" onclick="editUser(${data.id})">
                    <i class="fas fa-edit mr-2"></i>Edit User
                </button>
                <button class="btn btn-danger" onclick="resetPassword(${data.id})">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </button>
            </div>
        `;
        
        // Show modal
        document.getElementById('user-modal').classList.remove('hidden');
        document.getElementById('user-modal').classList.add('flex');
    })
    .catch(error => {
        alert('Error fetching user details: ' + error);
    });
}

function editUser(userId) {
    // Fetch user details via AJAX for editing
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
        
        // Populate form with user data
        document.getElementById('user-id').value = data.id;
        document.getElementById('user-name').value = data.name;
        document.getElementById('user-email').value = data.email || '';
        document.getElementById('user-phone').value = data.phone;
        document.getElementById('user-role').value = data.role;
        document.getElementById('user-department').value = data.department_id || '';
        document.getElementById('user-status').value = data.status;
        document.getElementById('user-form-title').textContent = 'Edit User';
        
        // Show modal
        document.getElementById('user-form-modal').classList.remove('hidden');
        document.getElementById('user-form-modal').classList.add('flex');
    })
    .catch(error => {
        alert('Error fetching user details: ' + error);
    });
}

function suspendUser(userId) {
    if(confirm('Are you sure you want to suspend this user?')) {
        // Send AJAX request
        fetch('ajax/users.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=suspend_user&id=${userId}`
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
            alert('Error suspending user: ' + error);
        });
    }
}

function activateUser(userId) {
    if(confirm('Are you sure you want to activate this user?')) {
        // Send AJAX request
        fetch('ajax/users.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=activate_user&id=${userId}`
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
            alert('Error activating user: ' + error);
        });
    }
}

function resetPassword(userId) {
    if(confirm('Are you sure you want to reset this user\'s password?')) {
        // Send AJAX request
        fetch('ajax/users.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=reset_password&id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            
            alert(data.message);
        })
        .catch(error => {
            alert('Error resetting password: ' + error);
        });
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

// Filter functionality
document.getElementById('filter-btn').addEventListener('click', function() {
    const department = document.getElementById('department-filter').value;
    const role = document.getElementById('role-filter').value;
    const status = document.getElementById('status-filter').value;
    
    // In a real implementation, this would filter the table based on the selected values
    alert('Filtering by Department: ' + department + ', Role: ' + role + ', Status: ' + status);
});
</script>