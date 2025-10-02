<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Department;
use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\User;
use App\Models\WorkshopEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FormPublicController extends Controller
{
    // Show a published form by slug
    public function show(string $slug)
    {
    /** @var Form $form */
    $form = Form::published()->where('slug', $slug)->with('fields')->firstOrFail();
        // Access control: workshop target visible only to workshop students
    if (($form->target === 'workshop') && (!auth()->check() || auth()->user()->role !== User::ROLE_WORKSHOP_STUDENT)) {
            abort(403);
        }
        // Further restrict Student Admission form to only passed workshop students
        $prefill = [];
        $lockPrefilled = false;
        if ($slug === 'admission-for-student') {
            $user = auth()->user();
            if (!$user) abort(403);
            // Eligibility: must have a workshop enrollment with pass
            $enroll = WorkshopEnrollment::where('user_id', $user->id)->latest('id')->first();
            if (!$enroll || !$enroll->hasPassed()) {
                abort(403, 'আপনি এখনো এই ফর্মের জন্য উপযুক্ত নন (ওয়ার্কশপ ফলাফল উত্তীর্ণ হতে হবে)।');
            }
            // Prefill from legacy Application if available
            if ($user->application_number) {
                $app = Application::where('application_number', $user->application_number)->first();
                if ($app) {
                    // Build label->name map
                    $fields = $form->fields; $byId = [];
                    foreach ($fields as $f) { $byId[$f->id] = $f; }
                    $labelToName = [];
                    foreach ($fields as $f) {
                        if ($f->type === 'section') continue;
                        $label = trim((string)$f->label);
                        $labelToName[$label] = $f->name;
                    }
                    $set = function(string $label, $val) use (&$prefill, $labelToName){
                        if (!array_key_exists($label, $labelToName)) return;
                        $name = $labelToName[$label];
                        $prefill[$name] = $val;
                    };
                    // Map core fields
                    $set('শিক্ষার্থীর নাম (বাংলা)', $app->name);
                    $set('শিক্ষার্থীর নাম (English)', $app->name_en);
                    $set('পিতার নাম (বাংলা)', $app->father_name);
                    $set('মাতার নাম (বাংলা)', $app->mother_name);
                    $set('জন্ম তারিখ', optional($app->date_of_birth)->format('Y-m-d'));
                    $set('লিঙ্গ', $app->gender);
                    $set('ই-মেইল', $app->email);
                    $set('মোবাইল (অফলাইন)', $app->phone);
                    $set('শিক্ষা প্রতিষ্ঠান', $app->institution);
                    $set('শ্রেণি/বর্ষ', $app->educational_qualification);
                    $set('যে বিষয়ে ভর্তির আবেদন', $app->preferred_course);
                    // Lock all prefilled fields
                    $lockPrefilled = true;
                }
            }
        }
        if (!$form->isWithinWindow()) {
            abort(403, 'This form is not accepting responses at this time.');
        }
        return view('forms.show', [
            'form' => $form,
            'fields' => $form->fields,
            'prefill' => $prefill,
            'lockPrefilled' => $lockPrefilled,
        ]);
    }

    public function submit(Request $request, string $slug)
    {
    /** @var Form $form */
    $form = Form::published()->where('slug', $slug)->with('fields')->firstOrFail();
        // Access control: workshop target visible only to workshop students
    if (($form->target === 'workshop') && (!auth()->check() || auth()->user()->role !== User::ROLE_WORKSHOP_STUDENT)) {
            abort(403);
        }
        if (!$form->isWithinWindow()) {
            abort(403, 'This form is not accepting responses at this time.');
        }

        // Build validation rules dynamically
        $rules = [];
        foreach ($form->fields as $field) {
            if ($field->type === 'section') {
                continue; // structural only
            }
            $name = $field->name;
            $rule = [];
            if ($field->required) { $rule[] = 'required'; }
            switch ($field->type) {
                case 'email':
                    // optional => nullable
                    if (!$field->required) { $rule[] = 'nullable'; }
                    $rule[] = 'email';
                    $rule[] = 'max:255';
                    break;
                case 'textarea':
                case 'text':
                    if (!$field->required) { $rule[] = 'nullable'; }
                    $rule[] = 'string';
                    $rule[] = 'max:5000';
                    break;
                case 'select':
                case 'radio':
                    $opts = is_array($field->options) ? $field->options : [];
                    if (!empty($opts)) {
                        $rule[] = 'in:'.implode(',', array_map(fn($v)=>str_replace(',', '\\,', $v), $opts));
                    }
                    // allow empty when not chosen
                    $rule[] = 'nullable';
                    break;
                case 'checkbox':
                    // Expect array of values
                    $rules[$name] = ($field->required ? 'required|' : 'nullable|') . 'array';
                    $opts = is_array($field->options) ? $field->options : [];
                    if (!empty($opts)) {
                        $rules[$name.'.*'] = 'in:'.implode(',', array_map(fn($v)=>str_replace(',', '\\,', $v), $opts));
                    }
                    continue 2; // next field
                case 'date':
                    if (!$field->required) { $rule[] = 'nullable'; }
                    $rule[] = 'date';
                    break;
                case 'bd_address':
                    // Three parts: division/district/upazila
                    $rules[$name.'_division'] = $field->required ? 'required|string|max:100' : 'nullable|string|max:100';
                    $rules[$name.'_district'] = $field->required ? 'required|string|max:100' : 'nullable|string|max:100';
                    $rules[$name.'_upazila']  = $field->required ? 'required|string|max:100' : 'nullable|string|max:100';
                    continue 2; // next field
                default:
                    if (!$field->required) { $rule[] = 'nullable'; }
                    $rule[] = 'string';
            }
            $rules[$name] = implode('|', $rule);
        }

        // Build custom attribute names so validation errors show user-friendly labels
        $attributes = [];
        foreach ($form->fields as $field) {
            if ($field->type === 'section') { continue; }
            $name = $field->name;
            $label = $field->label ?: $name;
            switch ($field->type) {
                case 'bd_address':
                    $attributes[$name.'_division'] = $label.' - বিভাগ';
                    $attributes[$name.'_district'] = $label.' - জেলা';
                    $attributes[$name.'_upazila']  = $label.' - উপজেলা';
                    break;
                default:
                    $attributes[$name] = $label;
            }
        }

        $validated = $request->validate($rules, [], $attributes);

        // Normalize payload into key => value map
        $data = [];
        foreach ($form->fields as $field) {
            if ($field->type === 'section') { continue; }
            $name = $field->name;
            switch ($field->type) {
                case 'checkbox':
                    $data[$name] = $request->input($name, []);
                    break;
                case 'bd_address':
                    $data[$name] = [
                        'division' => $request->input($name.'_division'),
                        'district' => $request->input($name.'_district'),
                        'upazila'  => $request->input($name.'_upazila'),
                    ];
                    break;
                default:
                    $data[$name] = $request->input($name);
                    break;
            }
        }

        // Save submission (always)
        $submission = FormSubmission::create([
            'form_id' => $form->id,
            'user_id' => auth()->id(),
            'data' => $data,
            'ip' => $request->ip(),
        ]);

        // Best-effort sync to legacy Applications for student management when target is 'regular'
        $applicationNumber = null;
        try {
            $target = $form->target ?? null;
            if ($target === 'regular' || $target === null || $target === '') {
                Log::info('Attempting legacy sync for submission', ['form_id' => $form->id, 'slug' => $form->slug, 'target' => $target]);
                $applicationNumber = $this->syncToLegacyApplications($form, $request);
            } else {
                Log::info('Legacy sync skipped due to target', ['form_id' => $form->id, 'slug' => $form->slug, 'target' => $target]);
            }
        } catch (\Throwable $e) {
            // Never block user flow; just log for diagnosis
            Log::warning('FormPublicController sync to Applications failed', [
                'form_id' => $form->id,
                'slug' => $form->slug,
                'error' => $e->getMessage(),
            ]);
        }

        // Build and flash SRI: prefer legacy application number; fallback to submission-based SRI
        if ($applicationNumber) {
            $sri = $applicationNumber;
        } else {
            $prefix = config('sri.prefix', 'SRI-');
            $max = (int) config('sri.number_max', 9999);
            $width = max(4, strlen((string)$max));
            $sri = $prefix . str_pad((string)$submission->id, $width, '0', STR_PAD_LEFT);
        }
        session()->flash('sri', $sri);

        return redirect()->route('forms.success', ['slug' => $slug]);
    }

    public function success(string $slug)
    {
    /** @var Form $form */
    $form = Form::where('slug', $slug)->firstOrFail();
        $sri = session('sri');
        return view('forms.success', ['form' => $form, 'sri' => $sri]);
    }

    /**
    * Bridge dynamic form submission into legacy Applications table for admin student management.
    * - Maps field values by matching known labels from the Core Fields template
    * - Attempts to infer preferred_department_id from chosen subject; falls back to first active department
    * Returns the generated application_number (SRI) on success, or null when not created/skipped.
    */
    protected function syncToLegacyApplications(Form $form, Request $request): ?string
    {
        // Build maps for label->name and section+label->name
        $fields = $form->fields; // flat; includes sections and children
        $byId = [];
        foreach ($fields as $f) { $byId[$f->id] = $f; }
        $labelToName = [];
        $sectionLabelToName = [];
        foreach ($fields as $f) {
            if ($f->type === 'section') { continue; }
            $label = trim((string)$f->label);
            $labelToName[$label] = $f->name;
            if ($f->parent_id && isset($byId[$f->parent_id])) {
                $parentLabel = trim((string)$byId[$f->parent_id]->label);
                $sectionKey = $parentLabel . ' ' . $label; // e.g., "বর্তমান ঠিকানা গ্রাম"
                $sectionLabelToName[$sectionKey] = $f->name;
            }
        }

        $get = function (string $label, $default = null) use ($request, $labelToName) {
            $name = $labelToName[$label] ?? null;
            return $name ? $request->input($name, $default) : $default;
        };
        $getInSection = function (string $section, string $label, $default = null) use ($request, $sectionLabelToName) {
            $key = trim($section) . ' ' . trim($label);
            $name = $sectionLabelToName[$key] ?? null;
            return $name ? $request->input($name, $default) : $default;
        };
        $findByContains = function (array $needles) use ($labelToName, $request) {
            foreach ($labelToName as $label => $name) {
                $bn = mb_strtolower($label);
                foreach ($needles as $n) {
                    if (mb_strpos($bn, mb_strtolower($n)) !== false) {
                        return $request->input($name);
                    }
                }
            }
            return null;
        };

        // Core fields (labels must match builder template)
        $nameBn = (string) ($get('শিক্ষার্থীর নাম (বাংলা)', null)
            ?? $findByContains(['শিক্ষার্থীর নাম', 'নাম'])
            ?? '');
        $nameEn = (string) ($get('শিক্ষার্থীর নাম (English)', null) ?? '');
        $father = (string) $get('পিতার নাম (বাংলা)', null);
        $mother = (string) $get('মাতার নাম (বাংলা)', null);
        // Date of birth: support flexible labels
        $dob    = $get('জন্ম তারিখ', null);
        if (!$dob) {
            $dob = $findByContains(['জন্ম', 'date of birth', 'dob']) ?? null;
        }
        $genderBn = (string) ($get('লিঙ্গ', null) ?? $findByContains(['লিঙ্গ','gender']) ?? ''); // ছেলে/মেয়ে or Gender
        $gender = null;
        if ($genderBn) {
            $g = trim($genderBn);
            $gender = ($g === 'ছেলে' || strcasecmp($g,'male')===0) ? 'male' : (($g === 'মেয়ে' || strcasecmp($g,'female')===0) ? 'female' : null);
        }
        $phonePrimary = (string) ($get('মোবাইল (অফলাইন)', null) ?? $findByContains(['মোবাইল','ফোন','phone']) ?? '');
        $phoneAlt     = (string) ($get('মোবাইল (অনলাইন)', null) ?? '');
        $email = (string) $get('ই-মেইল', null);
        $nidOrBirth = (string) $get('জাতীয় পরিচয় পত্র / জন্ম নিবন্ধন নম্বর', null);

        // Present address parts (include bd_address dropdowns if present)
        $paVillage = (string) $getInSection('বর্তমান ঠিকানা', 'গ্রাম', '');
        $paHouse   = (string) $getInSection('বর্তমান ঠিকানা', 'বাড়ি নম্বর', '');
        $paRoad    = (string) $getInSection('বর্তমান ঠিকানা', 'সড়ক নম্বর', '');
        $paPost    = (string) $getInSection('বর্তমান ঠিকানা', 'ডাকঘর', '');
        // Detect a bd_address field under the section by type
        $presentBdName = null;
        foreach ($fields as $f) {
            if ($f->type === 'bd_address' && $f->parent_id && isset($byId[$f->parent_id])) {
                $parentLabel = trim((string)$byId[$f->parent_id]->label);
                if ($parentLabel === 'বর্তমান ঠিকানা') { $presentBdName = $f->name; break; }
            }
        }
        $paDiv = $presentBdName ? $request->input($presentBdName . '_division', '') : '';
        $paDist= $presentBdName ? $request->input($presentBdName . '_district', '') : '';
        $paUpa = $presentBdName ? $request->input($presentBdName . '_upazila', '') : '';
        // Fallback to text fields if dropdowns empty
        if (!$paUpa) { $paUpa = (string) $getInSection('বর্তমান ঠিকানা', 'উপজেলা', ''); }
        if (!$paDist){ $paDist= (string) $getInSection('বর্তমান ঠিকানা', 'জেলা', ''); }
        $presentAddress = trim(implode(', ', array_filter([$paHouse, $paRoad, $paVillage, $paPost, $paUpa, $paDist, $paDiv])));

        // Permanent address parts (include bd_address dropdowns if present)
        $permVillage = (string) $getInSection('স্থায়ী ঠিকানা', 'গ্রাম', '');
        $permRoad    = (string) $getInSection('স্থায়ী ঠিকানা', 'রাস্তা', '');
        $permPost    = (string) $getInSection('স্থায়ী ঠিকানা', 'ডাকঘর', '');
        $permBdName = null;
        foreach ($fields as $f) {
            if ($f->type === 'bd_address' && $f->parent_id && isset($byId[$f->parent_id])) {
                $parentLabel = trim((string)$byId[$f->parent_id]->label);
                if ($parentLabel === 'স্থায়ী ঠিকানা') { $permBdName = $f->name; break; }
            }
        }
        $permDiv = $permBdName ? $request->input($permBdName . '_division', '') : '';
        $permDist= $permBdName ? $request->input($permBdName . '_district', '') : '';
        $permUpa = $permBdName ? $request->input($permBdName . '_upazila', '') : '';
        if (!$permUpa){ $permUpa = (string) $getInSection('স্থায়ী ঠিকানা', 'উপজেলা', ''); }
        if (!$permDist){ $permDist= (string) $getInSection('স্থায়ী ঠিকানা', 'জেলা', ''); }
        $permanentAddress = trim(implode(', ', array_filter([$permRoad, $permVillage, $permPost, $permUpa, $permDist, $permDiv])));

        // Education
        $institution = (string) $get('শিক্ষা প্রতিষ্ঠান', null);
        $classYear   = (string) $get('শ্রেণি/বর্ষ', null);
        $eduQual     = $classYear ?: null;

        // Subject chosen (to infer department)
        // Allow multi-subject selection from checkbox/radio/select: if multiple present, store array
        $chosenSubjects = [];
        $single = $get('যে বিষয়ে ভর্তির আবেদন', '');
        if (is_array($single)) {
            $chosenSubjects = $single;
        } elseif (!empty($single)) {
            $chosenSubjects = [$single];
        }
        $chosenSubject = $chosenSubjects[0] ?? '';

        // Infer department id best-effort
        $deptId = null;
        try {
            if ($chosenSubject) {
                $dept = Department::query()
                    ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($chosenSubject).'%'])
                    ->orWhereRaw('LOWER(name_en) LIKE ?', ['%'.mb_strtolower($chosenSubject).'%'])
                    ->first();
                if ($dept) { $deptId = $dept->id; }
            }
            if (!$deptId) {
                $fallback = Department::query()->orderBy('id', 'asc')->first();
                if ($fallback) { $deptId = $fallback->id; }
            }
        } catch (\Throwable $e) {
            // If departments table not available or empty, skip mapping
        }

        // Minimal guard: require at least applicant name and primary phone
        if (!$nameBn || !$phonePrimary) {
            Log::warning('Legacy sync skipped: missing name or phone', [
                'have_name' => (bool)$nameBn,
                'have_phone' => (bool)$phonePrimary,
            ]);
            return null; // cannot create meaningful legacy application without name/phone
        }

        // DB constraints: if DOB/Gender missing, use safe defaults to ensure record creation
        if (!$dob) {
            $dob = '2000-01-01'; // fallback; admin can edit later
            Log::warning('Legacy sync: DOB missing, using fallback', []);
        }
        if (!$gender) {
            $gender = 'male'; // fallback default
            Log::warning('Legacy sync: Gender missing, using fallback', []);
        }

        $payload = [
            'name' => $nameBn,
            'name_en' => $nameEn ?: null,
            'father_name' => $father,
            'mother_name' => $mother,
            'date_of_birth' => $dob,
            'gender' => $gender,
            'email' => $email ?: null,
            'present_address' => $presentAddress,
            'permanent_address' => $permanentAddress ?: null,
            'educational_qualification' => $eduQual ?: 'N/A',
            'institution' => $institution ?: null,
            'preferred_department_id' => $deptId, // may be null
            'preferred_course' => $chosenSubject ?: null,
            'selected_subjects' => $chosenSubjects ?: null,
            'previous_experience' => null,
            'why_join' => null,
            'documents' => [],
            // prefer to put into birth_certificate_number if unsure
            'birth_certificate_number' => $nidOrBirth ?: null,
            'status' => Application::STATUS_PENDING,
        ];
        // Always create a new legacy application (phone is encrypted; cannot reliably upsert by phone)
        // Generate a unique application number with retries to avoid rare collisions
        $tries = 0; $created = null; $lastError = null;
        while ($tries < 3 && !$created) {
            try {
                $tries++;
                $applicationNumber = User::generateApplicationNumber();
                $payload['application_number'] = $applicationNumber;
                $payload['phone'] = $phonePrimary;
                $created = Application::create($payload);
            } catch (\Throwable $ex) {
                $lastError = $ex; // retry on collision/constraint
            }
        }
        if ($created) {
            Log::info('Legacy Application created from dynamic form', [
                'form_id' => $form->id,
                'slug' => $form->slug,
                'application_id' => $created->id,
                'application_number' => $created->application_number,
            ]);
            return $created->application_number;
        } elseif ($lastError) {
            Log::warning('Failed creating legacy Application from dynamic form', [
                'form_id' => $form->id,
                'slug' => $form->slug,
                'error' => $lastError->getMessage(),
            ]);
        }
        return null;
    }
}
