<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Models\Form;

$form = Form::published()
    ->where(function($q){ $q->whereNull('target')->orWhere('target','')->orWhere('target','regular'); })
    ->with('fields')
    ->latest('updated_at')
    ->first();
if(!$form){ fwrite(STDERR, "No published regular form found.\n"); exit(2);}    

// Build label->name map
$fields = $form->fields;
$labelToName = [];
$byId = [];
foreach($fields as $f){ $byId[$f->id] = $f; }
foreach($fields as $f){ if($f->type==='section') continue; $labelToName[trim((string)$f->label)] = $f->name; }

$input = [];
$setByLabel = function($label, $value) use (&$input, $labelToName){ if(isset($labelToName[$label])){ $input[$labelToName[$label]] = $value; } };
$setByLabel('শিক্ষার্থীর নাম (বাংলা)', 'Dev Test');
$setByLabel('শিক্ষার্থীর নাম (English)', 'Dev Test');
$setByLabel('জন্ম তারিখ', '2001-01-01');
$setByLabel('লিঙ্গ', 'male');
$setByLabel('ই-মেইল', 'devtest@example.com');
$setByLabel('মোবাইল (অফলাইন)', '01700000002');
$setByLabel('যে বিষয়ে ভর্তির আবেদন', 'সঙ্গীত');

$request = new Request($input);

$controller = new class extends \App\Http\Controllers\FormPublicController {
    public function callSync($form, $request){
        $ref = new ReflectionClass($this);
        $m = $ref->getMethod('syncToLegacyApplications');
        $m->setAccessible(true);
        return $m->invoke($this, $form, $request);
    }
};

$appNumber = $controller->callSync($form, $request);
if($appNumber){ echo "Created app: $appNumber\n"; } else { echo "Sync returned null (likely missing required labels).\n"; }
