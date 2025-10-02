<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Models\Application;
use App\Models\Workshop;
use App\Models\WorkshopEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->canAccessAdmin()) {
                abort(403, 'Unauthorized access');
            }
            return $next($request);
        });
    }

    public function director()
    {
        $this->authorize('access-director');
        
        $stats = [
            'total_applications' => Application::count(),
            'total_workshops' => Workshop::count(),
            'pending_applications' => Application::pending()->count(),
            'ongoing_workshops' => Workshop::ongoing()->count(),
        ];

        $recentApplications = Application::with('department')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboards.director', compact('stats', 'recentApplications'));
    }

    public function centralEditor()
    {
        $this->authorize('access-central-editor');
        
        $stats = [
            'total_applications' => Application::count(),
            'pending_applications' => Application::pending()->count(),
            'reviewed_applications' => Application::where('status', Application::STATUS_REVIEWED)->count(),
        ];

        $pendingApplications = Application::pending()
            ->with('department')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboards.central-editor', compact('stats', 'pendingApplications'));
    }

    public function departmentHead()
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department || $department->head_id !== $user->id) {
            abort(403, 'You are not authorized to access this department.');
        }

        $stats = [
            'department_applications' => Application::byDepartment($department->id)->count(),
            'pending_applications' => Application::byDepartment($department->id)->pending()->count(),
            'department_workshops' => Workshop::byDepartment($department->id)->count(),
            'department_students' => $department->students()->count(),
        ];

        $recentApplications = Application::byDepartment($department->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $departmentWorkshops = Workshop::byDepartment($department->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboards.department-head', compact('stats', 'recentApplications', 'departmentWorkshops', 'department'));
    }

    public function departmentEditor()
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department) {
            abort(403, 'You are not assigned to any department.');
        }

        $stats = [
            'department_applications' => Application::byDepartment($department->id)->count(),
            'pending_applications' => Application::byDepartment($department->id)->pending()->count(),
        ];

        $assignedApplications = Application::byDepartment($department->id)
            ->pending()
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        return view('admin.dashboards.department-editor', compact('stats', 'assignedApplications', 'department'));
    }
}