<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Department;
use App\Services\NotificationService;

class ApplicationController extends Controller
{
    protected $notificationService;
    
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of applications
     */
    public function index()
    {
        $applications = Application::with('department')->orderBy('created_at', 'desc')->get();
        $departments = Department::all();
        
        return view('admin.applications.index', compact('applications', 'departments'));
    }
    
    /**
     * Get application details for modal display
     */
    public function show($id)
    {
        $application = Application::with('department')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }
    
    /**
     * Update application status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,interview_selected,interview_completed,selected,rejected',
            'reason' => 'nullable|string|max:500'
        ]);
        
        $application = Application::findOrFail($id);
        
        // Store previous status for comparison
        $previousStatus = $application->status;
        
        // Update status
        $application->status = $request->status;
        
        // If rejecting, add reason
        if ($request->status === 'rejected' && $request->reason) {
            $application->rejection_reason = $request->reason;
        }
        
        // If selecting, set enrolled flag
        if ($request->status === 'selected') {
            $application->enrolled = true;
            $application->enrolled_at = now();
        }
        
        $application->save();
        
        // Send notification if status changed
        if ($previousStatus !== $application->status) {
            $this->notificationService->sendApplicationStatusUpdateNotification($application);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Application status updated successfully',
            'data' => $application
        ]);
    }
    
    /**
     * Schedule an interview for an application
     */
    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'venue' => 'required|string|max:255'
        ]);
        
        $application = Application::findOrFail($id);
        
        $application->interview_date = $request->date;
        $application->interview_time = $request->date . ' ' . $request->time;
        $application->interview_venue = $request->venue;
        $application->status = 'interview_selected';
        $application->save();
        
        // Send interview scheduled notification
        $this->notificationService->sendInterviewScheduledNotification($application);
        
        return response()->json([
            'success' => true,
            'message' => 'Interview scheduled successfully',
            'data' => $application
        ]);
    }
    
    /**
     * Get applications by department and status filters
     */
    public function filter(Request $request)
    {
        $query = Application::with('department');
        
        if ($request->department_id) {
            $query->where('preferred_department_id', $request->department_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $applications = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }
}