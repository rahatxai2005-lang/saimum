<?php
// Include Laravel bootstrap to access models
require_once __DIR__ . '/../../bootstrap/app.php';
require_once __DIR__ . '/../includes/security.php';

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
if (!checkRateLimit('ajax_departments_' . ($user->id ?? 'guest'), 20, 60)) {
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

function validateId($id) {
    if (!is_numeric($id) || $id <= 0) {
        throw new Exception("Invalid ID");
    }
}

try {
    switch ($action) {
        case 'get_departments':
            $departments = \App\Models\Department::with('head')->orderBy('id', 'asc')->get();
            
            $response = [];
            foreach ($departments as $dept) {
                $response[] = [
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'name_en' => $dept->name_en,
                    'slug' => $dept->slug,
                    'description' => $dept->description,
                    'color_code' => $dept->color_code,
                    'icon' => $dept->icon,
                    'head_name' => $dept->head ? $dept->head->name : 'Not assigned',
                    'is_active' => $dept->is_active,
                    'programs_count' => 0, // Would need to calculate from related models
                    'students_count' => $dept->students()->count(),
                    'created_at' => $dept->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $dept->updated_at->format('Y-m-d H:i:s'),
                ];
            }
            
            echo json_encode($response);
            break;
            
        case 'get_department':
            $departmentId = $_POST['id'] ?? $_GET['id'] ?? 0;
            validateId($departmentId);
            
            $department = \App\Models\Department::with('head')->find($departmentId);
            if (!$department) {
                http_response_code(404);
                echo json_encode(['error' => 'Department not found']);
                exit;
            }
            
            // Format the response
            $response = [
                'id' => $department->id,
                'name' => $department->name,
                'name_en' => $department->name_en,
                'slug' => $department->slug,
                'description' => $department->description,
                'color_code' => $department->color_code,
                'icon' => $department->icon,
                'head_id' => $department->head_id,
                'head_name' => $department->head ? $department->head->name : 'Not assigned',
                'is_active' => $department->is_active,
                'students_count' => $department->students()->count(),
                'applications_count' => $department->applications()->count(),
                'created_at' => $department->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $department->updated_at->format('Y-m-d H:i:s'),
            ];
            
            echo json_encode($response);
            break;
            
        case 'update_department':
            $departmentId = $_POST['id'] ?? 0;
            $name = sanitizeInput($_POST['name'] ?? '');
            $name_en = sanitizeInput($_POST['name_en'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $color_code = $_POST['color_code'] ?? '';
            $icon = $_POST['icon'] ?? '';
            $head_id = $_POST['head_id'] ?? null;
            $is_active = $_POST['is_active'] ?? '1';
            
            validateId($departmentId);
            validateRequired($name, 'Department name');
            validateRequired($name_en, 'Department name (English)');
            
            $department = \App\Models\Department::find($departmentId);
            if (!$department) {
                http_response_code(404);
                echo json_encode(['error' => 'Department not found']);
                exit;
            }
            
            // Update department
            $department->name = $name;
            $department->name_en = $name_en;
            $department->description = $description;
            $department->color_code = $color_code;
            $department->icon = $icon;
            $department->head_id = $head_id ? $head_id : null;
            $department->is_active = $is_active === '1' ? true : false;
            $department->save();
            
            // Log the action
            logSecurityEvent('Department Updated', "Department ID: {$departmentId} updated by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Department updated successfully',
                'department' => $department
            ]);
            break;
            
        case 'create_department':
            $name = sanitizeInput($_POST['name'] ?? '');
            $name_en = sanitizeInput($_POST['name_en'] ?? '');
            $description = sanitizeInput($_POST['description'] ?? '');
            $color_code = $_POST['color_code'] ?? '';
            $icon = $_POST['icon'] ?? 'fas fa-users';
            $head_id = $_POST['head_id'] ?? null;
            $is_active = $_POST['is_active'] ?? '1';
            
            validateRequired($name, 'Department name');
            validateRequired($name_en, 'Department name (English)');
            
            // Create department
            $department = \App\Models\Department::create([
                'name' => $name,
                'name_en' => $name_en,
                'slug' => \Illuminate\Support\Str::slug($name_en),
                'description' => $description,
                'color_code' => $color_code,
                'icon' => $icon,
                'head_id' => $head_id ? $head_id : null,
                'is_active' => $is_active === '1' ? true : false,
            ]);
            
            // Log the action
            logSecurityEvent('Department Created', "Department ID: {$department->id} created by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Department created successfully',
                'department' => $department
            ]);
            break;
            
        case 'delete_department':
            $departmentId = $_POST['id'] ?? 0;
            validateId($departmentId);
            
            $department = \App\Models\Department::find($departmentId);
            if (!$department) {
                http_response_code(404);
                echo json_encode(['error' => 'Department not found']);
                exit;
            }
            
            // Check if department has users or applications
            if ($department->users()->count() > 0 || $department->applications()->count() > 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Cannot delete department with existing users or applications']);
                exit;
            }
            
            // Delete department
            $department->delete();
            
            // Log the action
            logSecurityEvent('Department Deleted', "Department ID: {$departmentId} deleted by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Department deleted successfully'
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