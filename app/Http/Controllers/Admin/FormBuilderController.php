<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Form;
use App\Models\FormField;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class FormBuilderController extends Controller
{
    /** Build a nested tree of fields from a flat list using parent_id */
    protected function buildFieldTree($flat)
    {
        $byId = [];
        foreach ($flat as $f) {
            $byId[$f->id] = [
                'label' => $f->label,
                'name' => $f->name,
                'type' => $f->type,
                'required' => (bool)$f->required,
                'options' => $f->options,
                'validation' => $f->validation,
                'position' => $f->position,
                'children' => [],
                '_id' => $f->id,
                '_parent_id' => $f->parent_id,
            ];
        }
        $roots = [];
        foreach ($byId as $id => &$node) {
            if ($node['_parent_id']) {
                if (isset($byId[$node['_parent_id']])) {
                    $byId[$node['_parent_id']]['children'][] = &$node;
                } else {
                    $roots[] = &$node; // orphan safety
                }
            } else {
                $roots[] = &$node;
            }
        }
        // Clean helper keys and sort by position recursively
        $clean = function (&$nodes) use (&$clean) {
            usort($nodes, function ($a, $b) { return ($a['position'] ?? 0) <=> ($b['position'] ?? 0); });
            foreach ($nodes as &$n) {
                unset($n['_id'], $n['_parent_id']);
                if (!empty($n['children'])) {
                    $clean($n['children']);
                } else {
                    unset($n['children']);
                }
            }
        };
        $clean($roots);
        return $roots;
    }

    /** Flatten nested fields so children reference parent by index in top-level-then-children order */
    protected function flattenFieldsForUpsert(array $nested)
    {
        $flat = [];
        // First, push all top-level nodes
        foreach ($nested as $i => $node) {
            $flat[] = [
                'label' => $node['label'] ?? '',
                'name' => $node['name'] ?? null,
                'type' => $node['type'] ?? 'text',
                'required' => (bool)($node['required'] ?? false),
                'position' => $i,
                'options' => $node['options'] ?? null,
                'validation' => $node['validation'] ?? null,
            ];
        }
        // Then, push one-level children referencing parent index
        foreach ($nested as $i => $node) {
            $children = $node['children'] ?? [];
            foreach ($children as $j => $child) {
                $flat[] = [
                    'label' => $child['label'] ?? '',
                    'name' => $child['name'] ?? null,
                    'type' => $child['type'] ?? 'text',
                    'required' => (bool)($child['required'] ?? false),
                    'position' => $j,
                    'options' => $child['options'] ?? null,
                    'validation' => $child['validation'] ?? null,
                    'parent_id' => $i, // index of parent in the first block
                ];
            }
        }
        return $flat;
    }
    public function index()
    {
        try {
            $forms = Form::withCount('submissions')
                ->where('is_system', true)
                ->orderBy('created_at','desc')->paginate(20);
            return response()->json($forms);
        } catch (\Throwable $e) {
            // Likely tables not migrated yet; return empty paginator-like payload
            return response()->json([
                'data' => [],
                'total' => 0,
                'per_page' => 20,
                'current_page' => 1,
                'last_page' => 1,
            ]);
        }
    }

    public function stats()
    {
        try {
            return response()->json([
                'ok' => true,
                'total' => Form::count(),
                'active' => Form::where('status','published')->count(),
                'submissions' => FormSubmission::count(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'total' => 0,
                'active' => 0,
                'submissions' => 0,
                'message' => 'Forms storage not initialized. Please run migrations.'
            ]);
        }
    }

    public function show(Form $form)
    {
        try {
            $form->load('fields');
            return response()->json($form);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to load form'], 500);
        }
    }

    // Export a form with nested fields as JSON
    public function export(Form $form)
    {
        try {
            $form->load('fields');
            $tree = $this->buildFieldTree($form->fields);
            $payload = [
                'version' => 1,
                'exported_at' => now()->toISOString(),
                'form' => [
                    'title' => $form->title,
                    'description' => $form->description,
                    'target' => $form->target,
                    'status' => $form->status,
                    'starts_at' => optional($form->starts_at)->toISOString(),
                    'ends_at' => optional($form->ends_at)->toISOString(),
                    'slug' => $form->slug,
                ],
                'fields' => $tree,
            ];
            return response()->json($payload);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to export form'], 500);
        }
    }

    // Import a form from JSON (creates a new draft form with provided meta)
    public function import(Request $request)
    {
        return response()->json(['message' => 'Form import is disabled.'], 403);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Form creation is disabled.'], 403);
    }

    public function update(Request $request, Form $form)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:draft,published,archived',
            'target' => 'nullable|in:workshop,regular',
            'settings' => 'nullable|array',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);
        if (isset($data['title']) && empty($form->slug)) {
            $form->slug = Str::slug($data['title']).'-'.Str::random(6);
        }
        try {
            $form->update($data);
            return response()->json($form);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to update form'], 500);
        }
    }

    public function destroy(Form $form)
    {
        try {
            // Prevent deleting system-protected forms
            if ($form->is_system) {
                return response()->json(['message' => 'This form is protected and cannot be deleted.'], 403);
            }
            $form->delete();
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to delete form'], 500);
        }
    }

    public function publish(Form $form)
    {
        try {
            // Enforce one published per target at a time
            if ($form->target) {
                Form::where('target', $form->target)
                    ->where('status', 'published')
                    ->where('id', '!=', $form->id)
                    ->update(['status' => 'draft']);
            }
            $form->update(['status' => 'published']);
            return response()->json($form);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to publish form'], 500);
        }
    }

    // Fields
    public function upsertFields(Request $request, Form $form)
    {
        $payload = $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'nullable|integer|exists:form_fields,id',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.name' => 'nullable|string|max:255',
            'fields.*.type' => 'required|string|in:text,email,select,checkbox,radio,date,textarea,bd_address,section',
            'fields.*.required' => 'nullable|boolean',
            'fields.*.position' => 'nullable|integer',
            'fields.*.options' => 'nullable|array',
            'fields.*.validation' => 'nullable|array',
            'fields.*.parent_id' => 'nullable|integer',
        ]);

        try {
            // Replace current set atomically, preserving hierarchy
            $form->fields()->delete();
            // Ensure unique, non-empty names server-side (DB unique per form)
            $usedNames = [];
            $makeUnique = function (?string $name, string $label) use (&$usedNames) {
                $base = trim($name ?? '') ?: Str::slug($label) ?: 'field';
                $base = substr($base, 0, 200); // leave room for suffix
                $candidate = $base; $i = 2;
                while (in_array($candidate, $usedNames, true)) {
                    $candidate = substr($base, 0, 200) . '_' . $i++;
                }
                $usedNames[] = $candidate;
                return $candidate;
            };
            // Robust boolean caster so 'false' string doesn't turn true
            $toBool = function ($v): bool {
                if (is_bool($v)) return $v;
                if (is_null($v)) return false;
                if (is_int($v) || is_float($v)) return ((int)$v) === 1;
                if (is_string($v)) {
                    $s = strtolower(trim($v));
                    return in_array($s, ['1','true','yes','on'], true);
                }
                return false;
            };
            $idMap = [];
            // First pass: create all section and top-level fields
            foreach ($payload['fields'] as $i => $f) {
                $f['position'] = $f['position'] ?? $i;
                $f['required'] = $toBool($f['required'] ?? false);
                // Top-level nodes: parent_id not provided at all
                if (!array_key_exists('parent_id', $f) || $f['parent_id'] === null) {
                    $f['name'] = $makeUnique($f['name'] ?? null, $f['label']);
                    $created = $form->fields()->create($f);
                    $idMap[$i] = $created->id;
                }
            }
            // Second pass: create children with parent_id mapping by original index
            foreach ($payload['fields'] as $i => $f) {
                if (array_key_exists('parent_id', $f) && $f['parent_id'] !== null) {
                    $f['position'] = $f['position'] ?? $i;
                    $f['required'] = $toBool($f['required'] ?? false);
                    $f['name'] = $makeUnique($f['name'] ?? null, $f['label']);
                    // parent_id comes as index reference; resolve to actual id if numeric and not an existing id
                    $parentIndex = $f['parent_id'];
                    if (isset($idMap[$parentIndex])) {
                        $f['parent_id'] = $idMap[$parentIndex];
                    } else {
                        // If mapping not found, avoid inserting an invalid foreign key
                        unset($f['parent_id']);
                    }
                    $form->fields()->create($f);
                }
            }
            $form->load('fields');
            return response()->json($form);
        } catch (\Throwable $e) {
            Log::error('FormBuilder upsertFields failed', [
                'form_id' => $form->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Failed to save fields'], 500);
        }
    }

    // Submissions
    public function submissions(Form $form)
    {
        try {
            $subs = $form->submissions()->latest()->paginate(20);
            return response()->json($subs);
        } catch (\Throwable $e) {
            return response()->json(['data' => [], 'total' => 0, 'per_page' => 20, 'current_page' => 1, 'last_page' => 1]);
        }
    }

    /**
     * Provide active subjects for dynamic dropdowns in builder core template.
     */
    public function subjects()
    {
        try {
            $subjects = Subject::query();
            if (method_exists(Subject::class, 'scopeActive')) {
                $subjects = $subjects->active();
            }
            $items = $subjects->orderBy('name')->get(['id','name','slug']);
            return response()->json([
                'options' => $items->pluck('name')->values(),
            ]);
        } catch (\Throwable $e) {
            // On failure, return an empty list and let frontend fallback
            return response()->json(['options' => []]);
        }
    }

    /**
     * Get current SRI settings (prefix and range) from config/DB.
     */
    public function sriGet()
    {
        return response()->json([
            'prefix' => config('sri.prefix', 'SRI-'),
            'number_min' => (int) config('sri.number_min', 1000),
            'number_max' => (int) config('sri.number_max', 9999),
        ]);
    }

    /**
     * Update SRI settings via DB-backed settings store and refresh runtime config.
     */
    public function sriUpdate(Request $request)
    {
        $data = $request->validate([
            'prefix' => 'required|string|max:16',
            'number_min' => 'required|integer|min:0',
            'number_max' => 'required|integer|min:0',
        ]);
        if ($data['number_max'] < $data['number_min']) {
            return response()->json(['message' => 'number_max must be greater than or equal to number_min'], 422);
        }
        try {
            foreach ([
                'sri.prefix' => $data['prefix'],
                'sri.number_min' => (int) $data['number_min'],
                'sri.number_max' => (int) $data['number_max'],
            ] as $key => $val) {
                \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $val]);
                config([$key => $val]);
            }
            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to update SRI settings'], 500);
        }
    }
}
