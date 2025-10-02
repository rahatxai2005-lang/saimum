<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Application;

$apps = Application::with('department')->orderBy('id','desc')->limit(10)->get();
foreach ($apps as $a) {
    echo sprintf("%d | %s | %s | dept:%s | %s\n",
        $a->id,
        $a->application_number ?? '#'.$a->id,
        $a->status,
        $a->preferred_department_id ?? '-',
        $a->created_at ? $a->created_at->toDateTimeString() : '-'
    );
}
