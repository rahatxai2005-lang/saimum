<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Department;
use App\Models\Workshop;
use App\Models\Application;
use App\Models\User;
use App\Models\Form;
use App\Services\NotificationService;

class HomeController extends Controller
{
    protected $notificationService;
    
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    
    public function index()
    {
        try {
            // Get active departments for the homepage with comprehensive null checking
            $departments = Department::active()->ordered()->take(6)->get();
            
            // Get ongoing workshops (with null check)
            $workshops = collect(); // Default to empty collection
            try {
                $workshops = Workshop::ongoing()->take(3)->get() ?? collect();
            } catch (\Exception $e) {
                // Handle case when workshops table might not exist or query fails
            }
            
            // Get recent applications count for stats (with null check)
            $recentApplications = 0;
            try {
                $recentApplications = Application::where('created_at', '>=', now()->subDays(30))->count();
            } catch (\Exception $e) {
                // Handle case when applications table might not exist or be empty
            }
            
            $departmentsData = [];
            if ($departments && $departments->count() > 0) {
                $departmentsData = $departments->map(function($dept) {
                    if (!$dept) return null;
                    
                    return [
                        'id' => $dept->id ?? 0,
                        'name' => method_exists($dept, 'getLocalizedName') ? $dept->getLocalizedName() : ($dept->name ?? 'Unknown'),
                        'description' => $dept->description ?? '',
                        'icon' => $this->getDepartmentIcon($dept->name_en ?? ''),
                        'color' => $this->getDepartmentColor($dept->name_en ?? '')
                    ];
                })->filter()->toArray(); // Remove null entries
            }
            
            $data = [
                'title' => 'সাইমুম শিল্পীগোষ্ঠী - বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন',
                'departments' => $departmentsData,
                'workshops' => $workshops,
                'statistics' => [
                    'established' => '১৯৭৮',
                    'albums' => '১০০+',
                    'directors' => '২৯',
                    'years' => '৪৭+',
                    'recent_applications' => $recentApplications
                ]
            ];

            return view('home', $data);
            
        } catch (\Exception $e) {
            // Log error and return a safe fallback
            Log::error('HomeController index error: ' . $e->getMessage());
            
            return view('home', [
                'title' => 'সাইমুম শিল্পীগোষ্ঠী - বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন',
                'departments' => [],
                'workshops' => collect(),
                'statistics' => [
                    'established' => '১৯৭৮',
                    'albums' => '১০০+',
                    'directors' => '২৯',
                    'years' => '৪১+',
                    'recent_applications' => 0
                ]
            ]);
        }
    }

    private function getDepartmentIcon($nameEn)
    {
        $icons = [
            'qirat' => 'fas fa-quran',
            'child' => 'fas fa-child',
            'youth' => 'fas fa-users',
            'music' => 'fas fa-music',
            'theatre' => 'fas fa-theater-masks',
            'recitation' => 'fas fa-microphone'
        ];

        return $icons[strtolower($nameEn)] ?? 'fas fa-star';
    }

    private function getDepartmentColor($nameEn)
    {
        $colors = [
            'qirat' => 'green',
            'child' => 'pink',
            'youth' => 'blue',
            'music' => 'purple',
            'theatre' => 'red',
            'recitation' => 'yellow'
        ];

        return $colors[strtolower($nameEn)] ?? 'gray';
    }

    public function about()
    {
        $data = [
            'title' => 'আমাদের সম্পর্কে - সাইমুম শিল্পীগোষ্ঠী',
            'history' => [
                'establishment' => '১৯েৈ৮ সালে সুরকার ও কবি মতিউর রহমান মল্লিক কর্তৃক প্রতিষ্ঠিত',
                'founder' => 'মতিউর রহমান মল্লিক',
                'current_director' => 'জাহিদুল ইসলাম',
                'mission' => 'ইসলামি মূল্যবোধের ভিত্তিতে সাংস্কৃতিক বিপ্লব সাধন'
            ]
        ];

        return view('about', $data);
    }

    public function notice()
    {
        $data = [
            'title' => 'নোটিস বোর্ড - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('notice', $data);
    }

    public function application()
    {
        $departments = Department::active()->ordered()->get();
        // Load currently published PUBLIC form within active window
        // Public forms are those with target = null/''/regular. We must exclude workshop-only forms from the public page.
        $workshopForm = null; $workshopFields = collect();
        try {
            $candidate = Form::published()
                ->where(function ($q) {
                    $q->whereNull('target')
                      ->orWhere('target', '')
                      ->orWhere('target', 'regular');
                })
                ->with('fields')
                ->latest('updated_at')
                ->first();
            if ($candidate && $candidate->isWithinWindow()) {
                $workshopForm = $candidate;
                $workshopFields = $candidate->fields;
            }
        } catch (\Throwable $e) {
            // silently ignore if forms not set up
        }
        
        $data = [
            'title' => 'আবেদন ফর্ম - সাইমুম শিল্পীগোষ্ঠী',
            'departments' => $departments,
            'workshopForm' => $workshopForm,
            'workshopFields' => $workshopFields,
        ];

        return view('application', $data);
    }

    public function status()
    {
        $data = [
            'title' => 'স্ট্যাটাস চেক - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('status', $data);
    }
    
    public function checkStatus(Request $request)
    {
        // Handle status check
        return back();
    }
    
    public function applicantDashboard()
    {
        $user = auth()->user();
        
        // Get applications for this user
        $applications = Application::where('phone', $user->phone)->get();
        
        $data = [
            'title' => 'আবেদনকারী ড্যাশবোর্ড - সাইমুম শিল্পীগোষ্ঠী',
            'applications' => $applications
        ];

        return view('applicant.dashboard', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'যোগাযোগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('contact', $data);
    }

    public function notices()
    {
        $data = [
            'title' => 'নোটিশ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('notices', $data);
    }

    public function departments()
    {
        $departments = Department::active()->ordered()->get();
        
        $data = [
            'title' => 'বিভাগসমূহ - সাইমুম শিল্পীগোষ্ঠী',
            'departments' => $departments
        ];

        return view('departments', $data);
    }

    public function department($id)
    {
        $department = Department::findOrFail($id);
        
        $data = [
            'title' => $department->getLocalizedName() . ' - সাইমুম শিল্পীগোষ্ঠী',
            'department' => $department
        ];

        return view('department', $data);
    }

    public function workshops()
    {
        $workshops = Workshop::with('department')->get();
        
        $data = [
            'title' => 'কর্মশালা - সাইমুম শিল্পীগোষ্ঠী',
            'workshops' => $workshops
        ];

        return view('workshops', $data);
    }

    public function workshop($id)
    {
        $workshop = Workshop::with('department')->findOrFail($id);
        
        $data = [
            'title' => $workshop->title . ' - সাইমুম শিল্পীগোষ্ঠী',
            'workshop' => $workshop
        ];

        return view('workshop', $data);
    }

    public function applicationStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'phone' => 'required|string|max:20|unique:applications,phone',
            'email' => 'nullable|email|max:255',
            'present_address' => 'required|string',
            'permanent_address' => 'nullable|string',
            'educational_qualification' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'previous_experience' => 'nullable|string',
            'preferred_department_id' => 'required|exists:departments,id',
            'why_join' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'signature' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nid_birth_certificate' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'educational_certificate' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'terms' => 'required|accepted',
        ]);

        try {
            // Generate unique application number
            $applicationNumber = User::generateApplicationNumber();
            
            // Handle file uploads
            $documents = [];
            
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('documents', 'public');
                $documents['photo'] = $path;
            }
            
            if ($request->hasFile('signature')) {
                $path = $request->file('signature')->store('documents', 'public');
                $documents['signature'] = $path;
            }
            
            if ($request->hasFile('nid_birth_certificate')) {
                $path = $request->file('nid_birth_certificate')->store('documents', 'public');
                $documents['nid_birth_certificate'] = $path;
            }
            
            if ($request->hasFile('educational_certificate')) {
                $path = $request->file('educational_certificate')->store('documents', 'public');
                $documents['educational_certificate'] = $path;
            }
            
            // Create the application record
            $application = Application::create([
                'application_number' => $applicationNumber,
                'name' => $validatedData['name'],
                'name_en' => $validatedData['name_en'] ?? null,
                'father_name' => $validatedData['father_name'],
                'mother_name' => $validatedData['mother_name'],
                'phone' => $validatedData['phone'],
                'email' => $validatedData['email'] ?? null,
                'date_of_birth' => $validatedData['date_of_birth'],
                'gender' => $validatedData['gender'],
                'present_address' => $validatedData['present_address'],
                'permanent_address' => $validatedData['permanent_address'] ?? null,
                'educational_qualification' => $validatedData['educational_qualification'],
                'institution' => $validatedData['institution'] ?? null,
                'preferred_department_id' => $validatedData['preferred_department_id'],
                'previous_experience' => $validatedData['previous_experience'] ?? null,
                'why_join' => $validatedData['why_join'],
                'documents' => $documents,
                'status' => Application::STATUS_PENDING,
            ]);
            
            // Send notification about application submission
            $this->notificationService->sendApplicationSubmittedNotification($application);
            
            // Redirect to success page
            return redirect()->route('application.success');
            
        } catch (\Exception $e) {
            // Log the error and return back with error message
            Log::error('Application submission error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'আবেদন জমা দেওয়ার সময় একটি ত্রুটি ঘটেছে। অনুগ্রহ করে আবার চেষ্টা করুন।']);
        }
    }

    public function applicationSuccess()
    {
        $data = [
            'title' => 'আবেদন সফল - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('application-success', $data);
    }

    // Department methods
    public function qirat()
    {
        $data = [
            'title' => 'কিরাত বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.qirat', $data);
    }

    public function child()
    {
        $data = [
            'title' => 'শিশু বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.child', $data);
    }

    public function youth()
    {
        $data = [
            'title' => 'কিশোর বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.youth', $data);
    }

    public function music()
    {
        $data = [
            'title' => 'সংগীত বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.music', $data);
    }

    public function theatre()
    {
        $data = [
            'title' => 'থিয়েটার বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.theatre', $data);
    }

    public function recitation()
    {
        $data = [
            'title' => 'আবৃত্তি ও উপস্থাপনা বিভাগ - সাইমুম শিল্পীগোষ্ঠী'
        ];

        return view('departments.recitation', $data);
    }
}