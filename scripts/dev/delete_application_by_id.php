<?php
// Usage: php scripts/dev/delete_application_by_id.php <id>
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
// Bootstrap the application so Eloquent has a connection
$kernel->bootstrap();

$id = (int) ($argv[1] ?? 0);
if ($id <= 0) {
    fwrite(STDERR, "Provide a valid numeric ID.\n");
    exit(1);
}

use App\Models\Application;
use App\Models\User;

$application = Application::with(['user'])->find($id);
if (!$application) {
    fwrite(STDERR, "Application not found: {$id}\n");
    exit(1);
}

$protectedStatuses = [
    Application::STATUS_ACCEPTED,
    Application::STATUS_ENROLLED,
    Application::STATUS_ENROLLED_WORKSHOP,
    Application::STATUS_SELECTED,
];
if (in_array($application->status, $protectedStatuses, true)) {
    fwrite(STDERR, "Refusing to delete accepted/enrolled application (status={$application->status}).\n");
    exit(2);
}

$hasLinkedUser = User::where('application_number', $application->application_number)->exists();
if ($hasLinkedUser) {
    fwrite(STDERR, "Refusing to delete: linked user exists.\n");
    exit(3);
}

$applicationNumber = $application->application_number;
$application->delete();

echo "Deleted Application ID {$id} ({$applicationNumber})\n";
