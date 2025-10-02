<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\WorkshopEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkshopFlowController extends Controller
{
    /**
     * Attach selected subjects and registration fees to an application.
     * Expected: subjects[] (strings), fee_per_subject (number)
     */
    public function registerSubjects(Request $request, Application $application)
    {
        $data = $request->validate([
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'required|string|max:255',
            'fee_per_subject' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:50',
        ]);

        $subjects = array_values(array_unique(array_filter($data['subjects'])));
        $total = round($data['fee_per_subject'] * count($subjects), 2);

        DB::transaction(function () use ($application, $subjects, $total, $data) {
            $application->update([
                'selected_subjects' => $subjects,
                'registration_fee_total' => $total,
            ]);

            Payment::create([
                'user_id' => optional($application->user)->id,
                'application_id' => $application->id,
                'type' => Payment::TYPE_REGISTRATION,
                'amount' => $total,
                'status' => Payment::STATUS_PAID, // mark paid immediately for offline flow; integrate gateway as needed
                'method' => $data['method'] ?? 'manual',
                'transaction_id' => null,
                'meta' => [ 'subjects' => $subjects ],
            ]);
        });

        return response()->json(['ok' => true, 'total' => $total]);
    }

    /**
     * Record viva/interview result.
     * Expected: result in [selected, not_selected], notes optional.
     */
    public function vivaResult(Request $request, Application $application)
    {
        $data = $request->validate([
            'result' => 'required|in:selected,not_selected',
            'notes' => 'nullable|string',
        ]);

        if ($data['result'] === 'selected') {
            $application->markSelected($data['notes'] ?? null);
        } else {
            $application->markNotSelected($data['notes'] ?? null);
        }
        return response()->json(['ok' => true, 'status' => $application->status]);
    }

    /**
     * Pay workshop admission fee; marks application as workshop and ensures enrollment row exists.
     * Expected: amount, method
     */
    public function payWorkshopAdmission(Request $request, Application $application)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($application, $data) {
            Payment::create([
                'user_id' => optional($application->user)->id,
                'application_id' => $application->id,
                'type' => Payment::TYPE_WORKSHOP_ADMISSION,
                'amount' => $data['amount'],
                'status' => Payment::STATUS_PAID,
                'method' => $data['method'] ?? 'manual',
            ]);
            $application->markWorkshopAdmissionPaid();

            // Ensure user exists with workshop_student role
            $user = $application->user;
            if (!$user) {
                $user = User::create([
                    'name' => $application->name,
                    'email' => $application->email,
                    'phone' => $application->phone,
                    'role' => User::ROLE_WORKSHOP_STUDENT,
                    'application_number' => $application->application_number,
                    'password' => bcrypt(str()->random(12)),
                ]);
            } else {
                if ($user->role !== User::ROLE_WORKSHOP_STUDENT) {
                    $user->update(['role' => User::ROLE_WORKSHOP_STUDENT]);
                }
            }

            // Create a workshop enrollment shell if none
            if (class_exists(WorkshopEnrollment::class)) {
                $exists = WorkshopEnrollment::where('application_number', $application->application_number)->first();
                if (!$exists) {
                    WorkshopEnrollment::create([
                        'user_id' => $user->id,
                        'workshop_id' => null,
                        'application_number' => $application->application_number,
                        'enrollment_date' => now(),
                        'payment_status' => WorkshopEnrollment::PAYMENT_PAID,
                    ]);
                }
            }
        });

        return response()->json(['ok' => true, 'status' => $application->fresh()->status]);
    }

    /**
     * Pay student admission fee; when paid, convert workshop_student to student role.
     */
    public function payStudentAdmission(Request $request, Application $application)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($application, $data) {
            Payment::create([
                'user_id' => optional($application->user)->id,
                'application_id' => $application->id,
                'type' => Payment::TYPE_STUDENT_ADMISSION,
                'amount' => $data['amount'],
                'status' => Payment::STATUS_PAID,
                'method' => $data['method'] ?? 'manual',
            ]);
            $application->update(['student_admission_paid_at' => now()]);

            $user = $application->user;
            if ($user && $user->role !== User::ROLE_STUDENT) {
                $user->update(['role' => User::ROLE_STUDENT]);
            }
        });

        return response()->json(['ok' => true]);
    }

    /**
     * Prefill data for Student Admission form for a workshop student; values are read-only.
     */
    public function studentPrefill(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== User::ROLE_WORKSHOP_STUDENT) {
            abort(403);
        }
        $app = null;
        if ($user->application_number) {
            $app = Application::where('application_number', $user->application_number)->first();
        }
        if (!$app) {
            return response()->json(['data' => []]);
        }
        return response()->json([
            'data' => [
                'name' => $app->name,
                'name_en' => $app->name_en,
                'father_name' => $app->father_name,
                'mother_name' => $app->mother_name,
                'date_of_birth' => optional($app->date_of_birth)->format('Y-m-d'),
                'gender' => $app->gender,
                'email' => $app->email,
                'phone' => $app->phone,
                'present_address' => $app->present_address,
                'permanent_address' => $app->permanent_address,
                'institution' => $app->institution,
                'educational_qualification' => $app->educational_qualification,
                'preferred_course' => $app->preferred_course,
                'selected_subjects' => $app->selected_subjects,
            ]
        ]);
    }
}
