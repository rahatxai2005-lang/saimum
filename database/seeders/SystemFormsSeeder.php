<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Form;

class SystemFormsSeeder extends Seeder
{
    public function run(): void
    {
        // Admission for Workshop (public)
        Form::firstOrCreate(
            ['slug' => 'admission-for-workshop'],
            [
                'title' => 'Admission for Workshop',
                'description' => 'ওয়ার্কশপে ভর্তির আবেদন ফর্ম',
                'status' => 'published',
                'target' => 'regular', // public access
                'is_system' => true,
                'settings' => [
                    'deletable' => false,
                ],
            ]
        );

        // Admission for Student (workshop students only)
        Form::firstOrCreate(
            ['slug' => 'admission-for-student'],
            [
                'title' => 'Admission for Student',
                'description' => 'শিক্ষার্থী ভর্তির আবেদন (শুধু ওয়ার্কশপ শিক্ষার্থীদের জন্য)',
                'status' => 'published',
                'target' => 'workshop', // access restricted
                'is_system' => true,
                'settings' => [
                    'deletable' => false,
                ],
            ]
        );
    }
}
