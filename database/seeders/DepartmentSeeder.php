<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
// use Illuminate\Support\Str; // Using fully-qualified name inline

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            ['name' => 'কিরাত বিভাগ', 'name_en' => 'Qirat Department'],
            ['name' => 'কিশোর বিভাগ', 'name_en' => 'Teen Department'],
            ['name' => 'সঙ্গীত বিভাগ', 'name_en' => 'Music Department'],
            ['name' => 'থিয়েটার বিভাগ', 'name_en' => 'Theatre Department'],
            ['name' => 'আবৃত্তি ও উপস্থাপনা বিভাগ', 'name_en' => 'Recitation & Presentation Department'],
        ];

        foreach ($names as $d) {
            // Use English name to derive a reliable ASCII slug
            $slug = \Illuminate\Support\Str::slug($d['name_en']);

            Department::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $d['name'],
                    'name_en' => $d['name_en'],
                    'description' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
