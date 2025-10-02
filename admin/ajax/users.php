<?php
// Include Laravel bootstrap to access models
require_once __DIR__ . '/../../bootstrap/app.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/permissions.php';

use Illuminate\Support\Str;

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and has admin access
$user = null;
try {
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        $user = \App\Models\User::find($_SESSION['user_id']);
        if (!$user || !$user->canAccessAdmin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized access']);
            exit;
        }
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Authentication error']);
    exit;
}

// Get the action from the request
$action = $_POST['action'] ?? $_GET['action'] ?? '';

header('Content-Type: application/json');

// Check rate limiting
if (!checkRateLimit('ajax_users_' . ($user->id ?? 'guest'), 20, 60)) {
    http_response_code(429);
    echo json_encode(['error' => 'Too many requests. Please try again later.']);
    exit;
}

// Input validation functions
function validateRequired($value, $fieldName) {
    if (empty($value)) {
        throw new Exception("{$fieldName} is required");
    }
}

function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format");
    }
}

function validatePhone($phone) {
    // Remove any non-digit characters
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($cleanPhone) < 10 || strlen($cleanPhone) > 15) {
        throw new Exception("Invalid phone number format");
    }
}

function validateId($id) {
    if (!is_numeric($id) || $id <= 0) {
        throw new Exception("Invalid ID");
    }
}

try {
    switch ($action) {
        case 'get_user':
            $userId = $_POST['id'] ?? $_GET['id'] ?? 0;
            validateId($userId);
            
            $userData = \App\Models\User::with('department')->find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Format the response
            $response = [
                'id' => $userData->id,
                'name' => $userData->name,
                'email' => $userData->email,
                'phone' => $userData->phone,
                'role' => $userData->role,
                'role_label' => \App\Models\User::getRoles()[$userData->role] ?? ucfirst($userData->role),
                'application_number' => $userData->application_number,
                'status' => $userData->status,
                'department_id' => $userData->department_id,
                'department' => $userData->department ? $userData->department->getLocalizedName() : 'N/A',
                'last_login_at' => $userData->last_login_at ? $userData->last_login_at->format('Y-m-d H:i:s') : 'Never',
                'created_at' => $userData->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $userData->updated_at->format('Y-m-d H:i:s'),
            ];
            
            echo json_encode($response);
            break;
            
        case 'update_user':
            $userId = $_POST['id'] ?? 0;
            $name = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $role = $_POST['role'] ?? '';
            $status = $_POST['status'] ?? '';
            $departmentId = $_POST['department_id'] ?? null;
            
            validateId($userId);
            validateRequired($name, 'Name');
            validateRequired($phone, 'Phone');
            validatePhone($phone);
            
            if ($email) {
                validateEmail($email);
            }
            
            $userData = \App\Models\User::find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Check if email is already used by another user
            if ($email && $email !== $userData->email) {
                if (\App\Models\User::where('email', $email)->where('id', '!=', $userId)->exists()) {
                    http_response_code(400);
                    echo json_encode(['error' => 'A user with this email already exists']);
                    exit;
                }
            }
            
            // Check if phone is already used by another user
            if ($phone && $phone !== $userData->phone) {
                if (\App\Models\User::where('phone', $phone)->where('id', '!=', $userId)->exists()) {
                    http_response_code(400);
                    echo json_encode(['error' => 'A user with this phone number already exists']);
                    exit;
                }
            }
            
            // Update user
            $userData->name = $name;
            $userData->email = $email;
            $userData->phone = $phone;
            $userData->role = $role;
            $userData->status = $status;
            $userData->department_id = $departmentId ? $departmentId : null;
            $userData->save();
            
            // Log the action
            logSecurityEvent('User Updated', "User ID: {$userId} updated by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User updated successfully',
                'user' => $userData
            ]);
            break;
            
        case 'update_user_role':
            // Check if user can manage roles
            if (!canManageUsers($user)) {
                http_response_code(403);
                echo json_encode(['error' => 'Insufficient permissions to manage roles']);
                exit;
            }
            
            $userId = $_POST['id'] ?? 0;
            $role = $_POST['role'] ?? '';
            $departmentId = $_POST['department_id'] ?? null;
            
            validateId($userId);
            validateRequired($role, 'Role');
            
            $userData = \App\Models\User::find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Validate role
            $availableRoles = array_keys(\App\Models\User::getRoles());
            if (!in_array($role, $availableRoles)) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid role']);
                exit;
            }
            
            // Validate department for department-specific roles
            if (in_array($role, ['department_editor', 'department_head'])) {
                if (!$departmentId) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Department is required for this role']);
                    exit;
                }
                
                $department = \App\Models\Department::find($departmentId);
                if (!$department) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Invalid department']);
                    exit;
                }
            }
            
            // Update user role
            $userData->role = $role;
            $userData->department_id = $departmentId ? $departmentId : null;
            $userData->save();
            
            // Log the action
            logSecurityEvent('User Role Updated', "User ID: {$userId} role updated to {$role} by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User role updated successfully',
                'user' => $userData
            ]);
            break;
            
        case 'create_user':
            $name = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $role = $_POST['role'] ?? '';
            $status = $_POST['status'] ?? 'active';
            $departmentId = $_POST['department_id'] ?? null;
            
            validateRequired($name, 'Name');
            validateRequired($phone, 'Phone');
            validatePhone($phone);
            
            if ($email) {
                validateEmail($email);
            }
            
            // Check if user already exists
            if ($email && \App\Models\User::where('email', $email)->exists()) {
                http_response_code(400);
                echo json_encode(['error' => 'A user with this email already exists']);
                exit;
            }
            
            if (\App\Models\User::where('phone', $phone)->exists()) {
                http_response_code(400);
                echo json_encode(['error' => 'A user with this phone number already exists']);
                exit;
            }
            
            // Create user
            $userData = \App\Models\User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => bcrypt(Str::random(16)), // Generate random password
                'role' => $role,
                'status' => $status,
                'department_id' => $departmentId ? $departmentId : null,
            ]);
            
            // Log the action
            logSecurityEvent('User Created', "User ID: {$userData->id} created by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User created successfully',
                'user' => $userData
            ]);
            break;
            
        case 'suspend_user':
            $userId = $_POST['id'] ?? 0;
            validateId($userId);
            
            $userData = \App\Models\User::find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Update user status
            $userData->status = 'inactive';
            $userData->save();
            
            // Log the action
            logSecurityEvent('User Suspended', "User ID: {$userId} suspended by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User suspended successfully',
                'user' => $userData
            ]);
            break;
            
        case 'activate_user':
            $userId = $_POST['id'] ?? 0;
            validateId($userId);
            
            $userData = \App\Models\User::find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Update user status
            $userData->status = 'active';
            $userData->save();
            
            // Log the action
            logSecurityEvent('User Activated', "User ID: {$userId} activated by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User activated successfully',
                'user' => $userData
            ]);
            break;
            
        case 'delete_user':
            $userId = $_POST['id'] ?? 0;
            validateId($userId);
            
            $userData = \App\Models\User::find($userId);
            if (!$userData) {
                http_response_code(404);
                echo json_encode(['error' => 'User not found']);
                exit;
            }
            
            // Prevent deleting oneself
            if ($userId == $user->id) {
                http_response_code(400);
                echo json_encode(['error' => 'You cannot delete yourself']);
                exit;
            }
            
            // Delete user
            $userData->delete();
            
            // Log the action
            logSecurityEvent('User Deleted', "User ID: {$userId} deleted by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}

?>