<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FormSubmission;
use App\Models\Form;
use App\Http\Controllers\FormPublicController;
use Illuminate\Http\Request;

$submissions = FormSubmission::orderBy('id','asc')->get();
$controller = new class extends FormPublicController {
    public function callSync($form, $request){
        $ref = new ReflectionClass($this);
        $m = $ref->getMethod('syncToLegacyApplications');
        $m->setAccessible(true);
        return $m->invoke($this, $form, $request);
    }
};

$count = 0; $created = 0; $skipped = 0;
foreach ($submissions as $s) {
    $count++;
    $form = Form::with('fields')->find($s->form_id);
    if (!$form) { $skipped++; echo "submission {$s->id}: form missing\n"; continue; }
    // Only sync regular target
    $target = $form->target ?? null;
    if (!($target === 'regular' || $target === null || $target === '')) { $skipped++; echo "submission {$s->id}: target {$target} skip\n"; continue; }
    // Build Request with stored data
    $request = new Request($s->data ?? []);
    $appNo = $controller->callSync($form, $request);
    if ($appNo) { $created++; echo "submission {$s->id}: created {$appNo}\n"; } else { $skipped++; echo "submission {$s->id}: no create\n"; }
}

echo "Processed: {$count}, Created: {$created}, Skipped: {$skipped}\n";
