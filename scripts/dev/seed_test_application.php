<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Application;
use App\Models\Department;
use App\Models\User;

$dept = Department::orderBy('id')->first();
if (!$dept) { fwrite(STDERR, "No departments found.\n"); exit(1); }

$applicationNumber = User::generateApplicationNumber();
$appRow = Application::create([
    'application_number' => $applicationNumber,
    'name' => 'Test Applicant',
    'name_en' => 'Test Applicant',
    'father_name' => 'Test Father',
    'mother_name' => 'Test Mother',
    'phone' => '01700000001',
    'email' => 'test@example.com',
    'date_of_birth' => '2000-01-01',
    'gender' => 'male',
    'present_address' => 'Test Present Address',
    'permanent_address' => 'Test Permanent Address',
    'educational_qualification' => 'HSC',
    'institution' => 'Test College',
    'preferred_department_id' => $dept->id,
    'preferred_course' => 'সঙ্গীত',
    'previous_experience' => null,
    'why_join' => 'Test reason',
    'documents' => [],
    'status' => Application::STATUS_PENDING,
]);

echo "Created Application ID: {$appRow->id}, Number: {$appRow->application_number}\n";