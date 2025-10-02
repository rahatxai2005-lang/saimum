<?php
/**
 * Role-based permissions system for the admin panel
 */

/**
 * Check if user has permission to access a specific menu item
 */
function hasMenuPermission($user, $menu) {
    // Define menu permissions based on user roles
    $menuPermissions = [
        // Super Admin - Full access to everything
        'super_admin' => [
            'dashboard', 'academy', 'departments', 'applications', 'students',
            'finance', 'accounting', 'reports', 'website', 'form-builder',
            'settings', 'help', 'users'
        ],
        
        // Director - Access to most features with some restrictions
        'director' => [
            'dashboard', 'academy', 'departments', 'applications', 'students',
            'finance', 'accounting', 'reports', 'website', 'form-builder',
            'settings', 'help', 'users'
        ],
        
        // Central Editor - Access to general content management
        'central_editor' => [
            'dashboard', 'academy', 'applications', 'students',
            'reports', 'website', 'form-builder', 'help'
        ],
        
        // Department Head - Access to their department only
        'department_head' => [
            'dashboard', 'academy', 'applications', 'students', 'reports', 'help'
        ],
        
        // Department Editor - Limited access to their department only
        'department_editor' => [
            'dashboard', 'academy', 'applications', 'students', 'help'
        ]
    ];
    
    // Get user role
    $role = $user->role ?? 'applicant';
    
    // Check if role exists in permissions
    if (!isset($menuPermissions[$role])) {
        return false;
    }
    
    // Check if menu is in allowed list
    return in_array($menu, $menuPermissions[$role]);
}

/**
 * Check if user can edit content
 */
function canEditContent($user) {
    $editableRoles = ['super_admin', 'director', 'central_editor', 'department_head', 'department_editor'];
    return in_array($user->role ?? 'applicant', $editableRoles);
}

/**
 * Check if user can manage users
 */
function canManageUsers($user) {
    $manageUserRoles = ['super_admin', 'director'];
    return in_array($user->role ?? 'applicant', $manageUserRoles);
}

/**
 * Check if user can access financial features
 */
function canAccessFinancial($user) {
    $financialRoles = ['super_admin', 'director', 'central_editor'];
    return in_array($user->role ?? 'applicant', $financialRoles);
}

/**
 * Check if user can access department-specific features
 */
function canAccessDepartmentFeatures($user, $departmentId = null) {
    // Super admin and director can access all departments
    if (in_array($user->role ?? 'applicant', ['super_admin', 'director'])) {
        return true;
    }
    
    // Department head and editor can only access their own department
    if (in_array($user->role ?? 'applicant', ['department_head', 'department_editor'])) {
        if ($departmentId && $user->department_id) {
            return $user->department_id == $departmentId;
        }
        return true; // If no specific department, allow general access
    }
    
    return false;
}

/**
 * Check if user can approve content changes
 */
function canApproveContent($user) {
    $approveRoles = ['super_admin', 'director'];
    return in_array($user->role ?? 'applicant', $approveRoles);
}

/**
 * Get user role label in Bangla
 */
function getUserRoleLabel($role) {
    $roles = \App\Models\User::getRoles();
    return $roles[$role] ?? ucfirst($role);
}

/**
 * Get user permissions summary
 */
function getUserPermissionsSummary($user) {
    $permissions = [
        'can_edit_content' => canEditContent($user),
        'can_manage_users' => canManageUsers($user),
        'can_access_financial' => canAccessFinancial($user),
        'can_approve_content' => canApproveContent($user),
        'department_access' => $user->department_id ?? null
    ];
    
    return $permissions;
}