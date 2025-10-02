<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            'তেলাওয়াত',
            'গান',
            'অভিনয়',
            'আবৃত্তি ও উপস্থাপনা',
        ];

        foreach ($subjects as $name) {
            Subject::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => null, 'is_active' => true]
            );
        }
    }
}
