<?php
/**
 * Test script for role-based permissions
 */
include 'includes/header.php';

// Test data
$testUsers = [
    [
        'name' => 'Super Admin User',
        'role' => 'super_admin',
        'department_id' => null
    ],
    [
        'name' => 'Director User',
        'role' => 'director',
        'department_id' => null
    ],
    [
        'name' => 'Central Editor User',
        'role' => 'central_editor',
        'department_id' => null
    ],
    [
        'name' => 'Department Head User',
        'role' => 'department_head',
        'department_id' => 1
    ],
    [
        'name' => 'Department Editor User',
        'role' => 'department_editor',
        'department_id' => 1
    ]
];

// Create mock user objects for testing
class MockUser {
    public $role;
    public $department_id;
    
    public function __construct($role, $department_id) {
        $this->role = $role;
        $this->department_id = $department_id;
    }
}

echo "<div class='bg-white rounded-xl shadow-card p-6'>";
echo "<h1 class='text-2xl font-bold mb-6'>Role-Based Permissions Test</h1>";

foreach ($testUsers as $testUser) {
    $user = new MockUser($testUser['role'], $testUser['department_id']);
    
    echo "<div class='mb-8'>";
    echo "<h2 class='text-xl font-semibold mb-4'>Testing: " . $testUser['name'] . " (" . $testUser['role'] . ")</h2>";
    
    // Test menu permissions
    echo "<h3 class='text-lg font-medium mb-2'>Menu Permissions:</h3>";
    $menus = ['dashboard', 'academy', 'departments', 'applications', 'students', 'finance', 'accounting', 'reports', 'website', 'form-builder', 'settings', 'help', 'users'];
    
    echo "<div class='grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2'>";
    foreach ($menus as $menu) {
        $hasPermission = hasMenuPermission($user, $menu);
        $class = $hasPermission ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
        echo "<span class='px-2 py-1 text-xs font-semibold rounded-full {$class}'>{$menu}</span>";
    }
    echo "</div>";
    
    // Test other permissions
    echo "<h3 class='text-lg font-medium mt-4 mb-2'>Other Permissions:</h3>";
    echo "<div class='space-y-2'>";
    echo "<div>Can Edit Content: " . (canEditContent($user) ? '<span class="text-green-600">Yes</span>' : '<span class="text-red-600">No</span>') . "</div>";
    echo "<div>Can Manage Users: " . (canManageUsers($user) ? '<span class="text-green-600">Yes</span>' : '<span class="text-red-600">No</span>') . "</div>";
    echo "<div>Can Access Financial: " . (canAccessFinancial($user) ? '<span class="text-green-600">Yes</span>' : '<span class="text-red-600">No</span>') . "</div>";
    echo "<div>Can Approve Content: " . (canApproveContent($user) ? '<span class="text-green-600">Yes</span>' : '<span class="text-red-600">No</span>') . "</div>";
    echo "</div>";
    
    echo "</div>";
    echo "<hr class='my-6'>";
}

echo "</div>";

include 'includes/footer.php';
?>