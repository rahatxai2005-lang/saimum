<?php
// Include Laravel bootstrap to access models
require_once __DIR__ . '/../../bootstrap/app.php';
require_once __DIR__ . '/../includes/security.php';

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
if (!checkRateLimit('ajax_applications_' . ($user->id ?? 'guest'), 20, 60)) {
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

function validateDate($date) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        throw new Exception("Invalid date format. Expected YYYY-MM-DD");
    }
}

function validateId($id) {
    if (!is_numeric($id) || $id <= 0) {
        throw new Exception("Invalid ID");
    }
}

try {
    switch ($action) {
        case 'get_application':
            $applicationId = $_POST['id'] ?? $_GET['id'] ?? 0;
            validateId($applicationId);
            
            $application = \App\Models\Application::with('department')->find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }
            
            // Format the response
            $response = [
                'id' => $application->id,
                'application_number' => $application->application_number,
                'name' => $application->name,
                'name_en' => $application->name_en,
                'father_name' => $application->father_name,
                'mother_name' => $application->mother_name,
                'phone' => $application->phone,
                'email' => $application->email,
                'date_of_birth' => $application->date_of_birth ? $application->date_of_birth->format('Y-m-d') : null,
                'gender' => $application->gender,
                'present_address' => $application->present_address,
                'permanent_address' => $application->permanent_address,
                'nid_number' => $application->nid_number,
                'birth_certificate_number' => $application->birth_certificate_number,
                'educational_qualification' => $application->educational_qualification,
                'institution' => $application->institution,
                'preferred_department' => $application->department ? $application->department->getLocalizedName() : 'N/A',
                'preferred_course' => $application->preferred_course,
                'previous_experience' => $application->previous_experience,
                'why_join' => $application->why_join,
                'status' => $application->status,
                'status_label' => \App\Models\Application::getStatuses()[$application->status] ?? ucfirst($application->status),
                'interview_date' => $application->interview_date ? $application->interview_date->format('Y-m-d') : null,
                'interview_venue' => $application->interview_venue,
                'interview_notes' => $application->interview_notes,
                'interview_score' => $application->interview_score,
                'rejection_reason' => $application->rejection_reason,
                'created_at' => $application->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $application->updated_at->format('Y-m-d H:i:s'),
            ];
            
            echo json_encode($response);
            break;
            
        case 'schedule_interview':
            $applicationId = $_POST['id'] ?? 0;
            $interviewDate = sanitizeInput($_POST['interview_date'] ?? '');
            $interviewTime = sanitizeInput($_POST['interview_time'] ?? '');
            $interviewVenue = sanitizeInput($_POST['interview_venue'] ?? '');
            
            validateId($applicationId);
            validateRequired($interviewDate, 'Interview date');
            validateRequired($interviewVenue, 'Interview venue');
            validateDate($interviewDate);
            
            $application = \App\Models\Application::find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }
            
            // Update application
            $application->interview_date = $interviewDate;
            $application->interview_time = $interviewTime;
            $application->interview_venue = trim($interviewVenue);
            $application->status = \App\Models\Application::STATUS_INTERVIEW_SCHEDULED;
            $application->reviewed_by = $user->id;
            $application->reviewed_at = now();
            $application->save();
            
            // Log the action
            logSecurityEvent('Interview Scheduled', "Interview scheduled for Application ID: {$applicationId} by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Interview scheduled successfully',
                'application' => $application
            ]);
            break;
            
        case 'accept_application':
            $applicationId = $_POST['id'] ?? 0;
            validateId($applicationId);
            
            $application = \App\Models\Application::find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }
            
            // Update application
            $application->status = \App\Models\Application::STATUS_ACCEPTED;
            $application->reviewed_by = $user->id;
            $application->reviewed_at = now();
            $application->save();
            
            // Log the action
            logSecurityEvent('Application Accepted', "Application ID: {$applicationId} accepted by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Application accepted successfully',
                'application' => $application
            ]);
            break;
            
        case 'reject_application':
            $applicationId = $_POST['id'] ?? 0;
            $rejectionReason = sanitizeInput($_POST['reason'] ?? '');
            
            validateId($applicationId);
            validateRequired($rejectionReason, 'Rejection reason');
            
            $application = \App\Models\Application::find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }
            
            // Update application
            $application->status = \App\Models\Application::STATUS_REJECTED;
            $application->rejection_reason = trim($rejectionReason);
            $application->reviewed_by = $user->id;
            $application->reviewed_at = now();
            $application->save();
            
            // Log the action
            logSecurityEvent('Application Rejected', "Application ID: {$applicationId} rejected by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Application rejected successfully',
                'application' => $application
            ]);
            break;
            
        case 'enroll_application':
            $applicationId = $_POST['id'] ?? 0;
            validateId($applicationId);
            
            $application = \App\Models\Application::find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }
            
            // Update application
            $application->status = \App\Models\Application::STATUS_ENROLLED;
            $application->enrolled_at = now();
            $application->save();
            
            // Create user account if not exists
            $userExists = \App\Models\User::where('application_number', $application->application_number)->exists();
            if (!$userExists) {
                \App\Models\User::create([
                    'name' => $application->name,
                    'email' => $application->email,
                    'phone' => $application->phone,
                    'password' => bcrypt(Str::random(16)), // Generate random password
                    'role' => 'student',
                    'application_number' => $application->application_number,
                    'status' => 'active',
                    'department_id' => $application->preferred_department_id,
                ]);
            }
            
            // Log the action
            logSecurityEvent('Application Enrolled', "Application ID: {$applicationId} enrolled by admin ID: {$user->id}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Application enrolled successfully',
                'application' => $application
            ]);
            break;
        
        case 'delete_application':
            $applicationId = $_POST['id'] ?? 0;
            validateId($applicationId);

            // Do NOT eager load 'workshopEnrollment' because DB may not have application_number column
            $application = \App\Models\Application::with(['user','department'])->find($applicationId);
            if (!$application) {
                http_response_code(404);
                echo json_encode(['error' => 'Application not found']);
                exit;
            }

            // Guard: do not allow deletion for accepted or enrolled applications
            $status = $application->status;
            $protectedStatuses = [
                \App\Models\Application::STATUS_ACCEPTED,
                \App\Models\Application::STATUS_ENROLLED,
                \App\Models\Application::STATUS_ENROLLED_WORKSHOP,
                \App\Models\Application::STATUS_SELECTED,
            ];
            if (in_array($status, $protectedStatuses, true)) {
                http_response_code(422);
                echo json_encode(['error' => 'Cannot delete an accepted or enrolled application']);
                exit;
            }

            // Guard: if linked user/workshop records exist, prevent deletion to avoid orphaned links
            $hasLinkedUser = \App\Models\User::where('application_number', $application->application_number)->exists();
            if ($hasLinkedUser) {
                http_response_code(422);
                echo json_encode(['error' => 'Cannot delete: a linked user account exists for this application']);
                exit;
            }
            // Check for workshop enrollments via the user relation to avoid relying on a missing application_number column
            $hasWorkshop = class_exists(\App\Models\WorkshopEnrollment::class)
                && \App\Models\WorkshopEnrollment::whereHas('user', function($q) use ($application) {
                    $q->where('application_number', $application->application_number);
                })->exists();
            if ($hasWorkshop) {
                http_response_code(422);
                echo json_encode(['error' => 'Cannot delete: workshop enrollment exists for this application']);
                exit;
            }

            // Perform deletion
            $appNo = $application->application_number;
            $application->delete();

            // Log the action
            logSecurityEvent('Application Deleted', "Application ID: {$applicationId} ({$appNo}) deleted by admin ID: {$user->id}");

            echo json_encode([
                'success' => true,
                'message' => 'Application deleted successfully',
                'id' => (int)$applicationId,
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