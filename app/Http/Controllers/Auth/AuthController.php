<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->last_login_at = now();
            $user->save();

            // Debug: Log the redirect URL
            $redirectUrl = $this->getRedirectUrl($user);
            Log::info('User login redirect URL: ' . $redirectUrl);
            
            // Redirect based on user role
            return redirect()->intended($redirectUrl);
        }

        return back()->withErrors([
            'email' => 'প্রদত্ত তথ্য সঠিক নয়।',
        ])->onlyInput('email');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'application_number' => 'nullable|string|exists:applications,application_number',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $applicationNumber = $request->application_number;
        $role = User::ROLE_APPLICANT;

        // Check if user is registering with an accepted application
        if ($applicationNumber) {
            $application = Application::where('application_number', $applicationNumber)
                ->where('status', Application::STATUS_ACCEPTED)
                ->first();

            if ($application) {
                $role = User::ROLE_WORKSHOP_STUDENT;
                $application->enroll();
            }
        } else {
            // Generate new application number for direct registration
            $applicationNumber = User::generateApplicationNumber();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $role,
            'application_number' => $applicationNumber,
            'status' => 'active',
        ]);

        Auth::login($user);

        return redirect($this->getRedirectUrl($user));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function getRedirectUrl($user)
    {
        // If user can access admin panel, redirect to the main admin dashboard
        if ($user->canAccessAdmin()) {
            // For admin users, redirect to the Laravel admin dashboard route
            // which will then redirect to the legacy dashboard
            return '/admin/dashboard';
        }

        // For non-admin users, redirect to their specific dashboard
        switch ($user->role) {
            case User::ROLE_WORKSHOP_STUDENT:
                return route('workshop-student.dashboard');
            case User::ROLE_STUDENT:
                return route('student.dashboard');
            default:
                return route('home');
        }
    }
}