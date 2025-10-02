# Saimum Admission System - Implementation Plan

This plan maps your 7-step flow to concrete backend, frontend, and data tasks. The DB schema pieces are ready (see ER diagram). Below are the actionable items to make the system work end-to-end.

## 1) Application Form Submission
- Backend
  - Controller: `ApplicationController@store` to create application + `application_subjects` rows (fee per subject).
  - Service: `SRIService` to generate unique SRI (application_number) within configured range.
  - Validation rules for applicant info and subject selections.
- Frontend (Blade or SPA)
  - Form to collect personal info, department preference, subject multi-select with fee preview.
  - Success page shows SRI and payment instruction.
- Payments tie-in
  - Do not create payment immediately; create per-subject payments on-demand when user proceeds to pay.

## 2) Registration Fee Payment
- Backend
  - Route to list pending subjects (application_subjects where status=pending) with fee amounts.
  - Payment initiation endpoint: creates `payments` rows with `type=registration` and `application_subject_id` linking.
  - Payment gateway callback/webhook to mark `payments.status=paid`, set `application_subjects.status=paid`, `paid_at`, update `applications.registration_fee_total` (optional sum) and `registration_fee_due_at` logic.
- Frontend
  - Payment instruction + Pay button per subject; show deadline (`applications.registration_fee_due_at`).

## 3) Viva (Interview)
- Backend
  - Admin UI for reviewers to set `interview_date`, `venue`, `notes`, `score`, and update `applications.status`.
- Frontend
  - Applicant can see status and viva details.

## 4) Workshop Admission
- Backend
  - Admin UI: create `workshop_batches`, assign passed applicants to `workshop_enrollments` with `batch_id`.
  - Payment route for `type=workshop_admission` linked to `workshop_enrollment_id`.
- Frontend
  - Applicant sees batch assignment and can pay workshop admission fee; on paid, mark enrolled.

## 5) Workshop Student Dashboard
- Backend
  - Middleware/Policy for workshop student role or enrollment-based access.
  - Endpoints to show schedule, payments, attendance, notices.
- Frontend
  - Dashboard cards: enrollment status, next class, dues, attendance summary.

## 6) Workshop Completion
- Backend
  - Admin UI to record attendance (`attendance_count`, `total_classes`), `final_score`, `final_result`.
  - If passed, set `eligible_for_main_admission=true`.

## 7) Regular Student Admission
- Backend
  - Form builder: configure a Form (`forms`, `form_fields`) for regular admission.
  - Submissions go to `form_submissions`; payment `type=student_admission` when needed; set `applications.student_admission_paid_at`.

## Cross-cutting concerns
- Auth & Roles
  - Use `users.role` and `users.permissions` to gate features (applicant, workshop_student, department_editor, department_head, central_editor, director).
- Notifications
  - Email/SMS for payment status, interview schedule, results, batch allocation.
- Reporting
  - Queries using existing indexes for performance (applications filters, pending payments, upcoming deadlines).
- Settings
  - Use `settings` table for fee config per subject/department, deadlines, etc.

## Minimal endpoints (suggested)
- Public: `POST /apply`, `GET /apply/success/{application_number}`
- Applicant: `GET /me/applications`, `GET /me/payments`, `POST /me/payments/{application_subject_id}`
- Admin: `GET/POST /admin/interviews`, `POST /admin/applications/{id}/status`, `POST /admin/batches`, `POST /admin/enrollments`, `POST /admin/payments/workshop/{enrollment}`

## Acceptance criteria (high level)
- Applicants can apply for multiple subjects and pay each subject’s fee separately.
- Deadlines and interview info are visible and enforceable.
- Passed candidates can be batched and pay workshop admission; enrollment is visible.
- Completion metrics recorded; eligibility for regular admission set.
- Regular admission form configured and payments tracked.
