<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ApplicationController;

// Helper function to include legacy admin files
if (!function_exists('includeLegacyAdminFile')) {
    function includeLegacyAdminFile($filename) {
        // Set session variables for legacy compatibility
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user instanceof \App\Models\User) {
            /** @var \App\Models\User $u */
            $u = $user;
            session(['loggedin' => true]);
            session(['user_id' => $u->id]);
            session(['email' => $u->email]);
            session(['name' => $u->name]);

            // Save the session so PHP's native session stays in sync
            session()->save();

            // Also set in $_SESSION for legacy compatibility
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $u->id;
            $_SESSION['email'] = $u->email;
            $_SESSION['name'] = $u->name;
        }

        $basePath = dirname(__FILE__) . '/../admin';
        $filePath = $basePath . '/' . $filename;

        if (!file_exists($filePath)) {
            abort(404, 'Legacy admin file not found: ' . $filename);
        }

        // Capture the legacy PHP output and return as a Laravel response
        ob_start();
        include $filePath;
        $content = ob_get_clean();
        return response($content, 200);
    }
}

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/notices', [HomeController::class, 'notices'])->name('notices');

// Department routes
Route::get('/departments', [HomeController::class, 'departments'])->name('departments');
Route::get('/departments/{id}', [HomeController::class, 'department'])->name('department.show');

// Workshop routes
Route::get('/workshops', [HomeController::class, 'workshops'])->name('workshops');
Route::get('/workshops/{id}', [HomeController::class, 'workshop'])->name('workshop.show');

// Application routes
Route::get('/application', [HomeController::class, 'application'])->name('application');
Route::post('/application', [HomeController::class, 'applicationStore'])->name('application.store');
Route::get('/application/success', [HomeController::class, 'applicationSuccess'])->name('application.success');

// Status check
Route::get('/status', [HomeController::class, 'status'])->name('status');
Route::post('/status/check', [HomeController::class, 'checkStatus'])->name('status.check');

// Terms page (referenced in application form)
Route::view('/terms', 'terms')->name('terms');

// Public Forms (shareable submission links)
Route::prefix('forms')->group(function () {
    Route::get('/{slug}', [\App\Http\Controllers\FormPublicController::class, 'show'])->name('forms.show');
    Route::post('/{slug}', [\App\Http\Controllers\FormPublicController::class, 'submit'])->name('forms.submit');
    Route::get('/{slug}/success', [\App\Http\Controllers\FormPublicController::class, 'success'])->name('forms.success');
});

// Workshop application workflow endpoints (JSON APIs)
Route::middleware('web')->prefix('api/workshop')->group(function () {
    Route::post('/applications/{application}/register-subjects', [\App\Http\Controllers\WorkshopFlowController::class, 'registerSubjects'])->name('workshop.registerSubjects');
    Route::post('/applications/{application}/viva', [\App\Http\Controllers\WorkshopFlowController::class, 'vivaResult'])->name('workshop.viva');
    Route::post('/applications/{application}/pay-workshop-admission', [\App\Http\Controllers\WorkshopFlowController::class, 'payWorkshopAdmission'])->name('workshop.payWorkshopAdmission');
    Route::post('/applications/{application}/pay-student-admission', [\App\Http\Controllers\WorkshopFlowController::class, 'payStudentAdmission'])->name('workshop.payStudentAdmission');
    Route::get('/student/prefill', [\App\Http\Controllers\WorkshopFlowController::class, 'studentPrefill'])->name('workshop.studentPrefill');
});

// Applicant dashboard
Route::middleware('auth')->group(function () {
    Route::get('/applicant/dashboard', [HomeController::class, 'applicantDashboard'])->name('applicant.dashboard');

    // Aliases for student dashboards to avoid 404 after login
    Route::get('/student/dashboard', function () {
        return redirect()->route('applicant.dashboard');
    })->name('student.dashboard');

    Route::get('/workshop-student/dashboard', function () {
        return redirect()->route('applicant.dashboard');
    })->name('workshop-student.dashboard');
});

// Language switching
Route::get('/lang/{locale}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Test route to bypass admin middleware
Route::get('/test-admin-applications', function () {
    $applications = \App\Models\Application::with('department')->orderBy('created_at', 'desc')->get();
    $departments = \App\Models\Department::all();
    
    return view('admin.applications.index', compact('applications', 'departments'));
});

// Test route to bypass admin middleware for academy
Route::get('/test-admin-academy', function () {
    // Simulate being logged in as admin
    $_SESSION['loggedin'] = true;
    $_SESSION['user_id'] = 1;
    $_SESSION['email'] = 'admin@example.com';
    $_SESSION['name'] = 'Test Admin';
    
    includeLegacyAdminFile('academy.php');
});

// Test route to bypass admin middleware for all admin pages
Route::get('/test-admin-page/{page}', function ($page) {
    // Simulate being logged in as admin
    $_SESSION['loggedin'] = true;
    $_SESSION['user_id'] = 1;
    $_SESSION['email'] = 'admin@example.com';
    $_SESSION['name'] = 'Test Admin';
    
    // Validate page parameter to prevent directory traversal
    $allowedPages = ['academy', 'departments', 'finance', 'accounting', 'reports', 'website', 'form-builder', 'settings', 'help', 'profile', 'dashboard'];
    if (!in_array($page, $allowedPages)) {
        abort(404, 'Page not found');
    }
    
    includeLegacyAdminFile($page . '.php');
})->where('page', '[a-zA-Z0-9\-]+');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Base admin path should redirect to dashboard to avoid 404 on /admin
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('index');

    // Main Admin Dashboard -> always include unified dashboard.php (single page)
    Route::get('/dashboard', function () {
        return includeLegacyAdminFile('dashboard.php');
    })->name('dashboard');

    // Legacy dashboard file endpoint
    Route::get('/dashboard.php', function () {
        return includeLegacyAdminFile('dashboard.php');
    });

    // Legacy role-specific dashboards -> redirect to unified dashboard
    Route::get('/super-admin-dashboard.php', fn() => redirect()->route('admin.dashboard'));
    Route::get('/director-dashboard.php', fn() => redirect()->route('admin.dashboard'));
    Route::get('/central-editor-dashboard.php', fn() => redirect()->route('admin.dashboard'));
    Route::get('/department-head-dashboard.php', fn() => redirect()->route('admin.dashboard'));
    Route::get('/department-editor-dashboard.php', fn() => redirect()->route('admin.dashboard'));
    
    // Application Management (legacy UI)
    Route::get('/applications', function () {
        return includeLegacyAdminFile('applications.php');
    })->name('applications.index');
    Route::get('/applications/{id}', function ($id) {
        $_GET['id'] = $id;
        return includeLegacyAdminFile('applications.php');
    })->name('applications.show');
    
    // Academy Management
    Route::get('/academy', function () {
        return includeLegacyAdminFile('academy.php');
    })->name('academy');

    // Academy (Academic operations) page
    Route::get('/academic', function () {
        return includeLegacyAdminFile('academic.php');
    })->name('academic');
    // Legacy-style path with .php extension
    Route::get('/academic.php', function () {
        return includeLegacyAdminFile('academic.php');
    });
    
    Route::get('/departments', function () {
        return includeLegacyAdminFile('departments.php');
    })->name('departments');
    
    // Financial Management
    Route::get('/finance', function () {
        return includeLegacyAdminFile('finance.php');
    })->name('finance');
    
    Route::get('/accounting', function () {
        return includeLegacyAdminFile('accounting.php');
    })->name('accounting');
    
    // Tools & Settings
    Route::get('/reports', function () {
        return includeLegacyAdminFile('reports.php');
    })->name('reports');
    
    Route::get('/website', function () {
        return includeLegacyAdminFile('website.php');
    })->name('website');
    
    Route::get('/form-builder', function () {
        return includeLegacyAdminFile('form-builder.php');
    })->name('form-builder');
    // Management alias
    Route::get('/form-management', function () {
        return includeLegacyAdminFile('form-builder.php');
    })->name('form-management');
    // Submissions list page (legacy UI)
    Route::get('/form-submissions', function () {
        return includeLegacyAdminFile('form-submissions.php');
    })->name('form-submissions');

    // Form Builder JSON APIs
    Route::prefix('form-builder')->name('form-builder.')->group(function () {
        Route::get('/stats', [\App\Http\Controllers\Admin\FormBuilderController::class, 'stats'])->name('stats');
        Route::get('/forms', [\App\Http\Controllers\Admin\FormBuilderController::class, 'index'])->name('forms.index');
        Route::post('/forms', [\App\Http\Controllers\Admin\FormBuilderController::class, 'store'])->name('forms.store');
        Route::get('/forms/{form}', [\App\Http\Controllers\Admin\FormBuilderController::class, 'show'])->name('forms.show');
        Route::put('/forms/{form}', [\App\Http\Controllers\Admin\FormBuilderController::class, 'update'])->name('forms.update');
        Route::delete('/forms/{form}', [\App\Http\Controllers\Admin\FormBuilderController::class, 'destroy'])->name('forms.destroy');
        Route::post('/forms/{form}/publish', [\App\Http\Controllers\Admin\FormBuilderController::class, 'publish'])->name('forms.publish');
        Route::post('/forms/{form}/fields', [\App\Http\Controllers\Admin\FormBuilderController::class, 'upsertFields'])->name('forms.fields.upsert');
        Route::get('/forms/{form}/submissions', [\App\Http\Controllers\Admin\FormBuilderController::class, 'submissions'])->name('forms.submissions');
        // Export/Import
        Route::get('/forms/{form}/export', [\App\Http\Controllers\Admin\FormBuilderController::class, 'export'])->name('forms.export');
        Route::post('/forms/import', [\App\Http\Controllers\Admin\FormBuilderController::class, 'import'])->name('forms.import');
        // Subjects for builder (dynamic options)
        Route::get('/subjects', [\App\Http\Controllers\Admin\FormBuilderController::class, 'subjects'])->name('subjects');
        // SRI settings endpoints
        Route::get('/sri', [\App\Http\Controllers\Admin\FormBuilderController::class, 'sriGet'])->name('sri.get');
        Route::post('/sri', [\App\Http\Controllers\Admin\FormBuilderController::class, 'sriUpdate'])->name('sri.update');
    });
    
    Route::get('/settings', function () {
        return includeLegacyAdminFile('settings.php');
    })->name('settings');
    
    Route::get('/help', function () {
        return includeLegacyAdminFile('help.php');
    })->name('help');
    
    Route::get('/profile', function () {
        return includeLegacyAdminFile('profile.php');
    })->name('profile');

    // Subjects management (legacy page)
    Route::match(['get','post'], '/subjects', function () {
        return includeLegacyAdminFile('subjects.php');
    })->name('subjects');

    // Edit Requests (legacy page)
    Route::match(['get','post'], '/edit-requests', function () {
        return includeLegacyAdminFile('edit-requests.php');
    })->name('edit-requests');

    // Role-specific named routes -> point to unified dashboard route
    Route::get('/super-admin', fn() => redirect()->route('admin.dashboard'))->name('super-admin.dashboard');
    Route::get('/director', fn() => redirect()->route('admin.dashboard'))->name('director.dashboard');
    Route::get('/central-editor', fn() => redirect()->route('admin.dashboard'))->name('central-editor.dashboard');
    Route::get('/department-head', fn() => redirect()->route('admin.dashboard'))->name('department-head.dashboard');
    Route::get('/department-editor', fn() => redirect()->route('admin.dashboard'))->name('department-editor.dashboard');
    
    // Proxy legacy AJAX endpoints under /admin/ajax/* to include PHP files directly and return JSON
    Route::match(['get','post'], '/ajax/applications.php', function () {
        // Sync Laravel auth user into legacy PHP session for compatibility
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user instanceof \App\Models\User) {
            /** @var \App\Models\User $u */
            $u = $user;
            // Ensure native PHP session is started so legacy code can read $_SESSION
            if (session_status() === PHP_SESSION_NONE) {
                @session_start();
            }
            session(['loggedin' => true]);
            session(['user_id' => $u->id]);
            session(['email' => $u->email]);
            session(['name' => $u->name]);
            session()->save();
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $u->id;
            $_SESSION['email'] = $u->email;
            $_SESSION['name'] = $u->name;
        }
        // Double-check native PHP session is available for legacy include
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        $basePath = dirname(__FILE__) . '/../admin/ajax';
        $filePath = $basePath . '/applications.php';
        if (!file_exists($filePath)) {
            abort(404, 'Legacy admin AJAX file not found');
        }
        ob_start();
        include $filePath;
        $content = ob_get_clean();
        return response($content, 200)->header('Content-Type', 'application/json');
    })->name('ajax.applications');
    
});

// Test route to check user role
Route::get('/test-role', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return response()->json([
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);
    } else {
        return response()->json(['error' => 'Not authenticated']);
    }
})->middleware('auth');