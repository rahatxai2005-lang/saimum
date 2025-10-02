<?php
/**
 * Form Management Page (system forms only)
 */
$title = 'Form Management - Saimum Shilpigosthi Admin';
include 'includes/header.php';

// Detect Laravel
$hasLaravel = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Form Management</h1>
    <p class="text-gray-700 text-sm">Only the two system forms can be managed/edited here: “Admission for Workshop” and “Admission for Student”. Creating or importing new forms is disabled.</p>
</div>

<!-- Sticky Builder Header -->
<div class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-gray-200 mb-6">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class="fas fa-wpforms text-primary"></i>
            <div>
                <div id="builder-header-title" class="text-base font-semibold text-gray-900">Form Management</div>
                <div class="text-xs text-gray-600">Step 1: Select form → Step 2: Info/Window → Step 3: Sections/Fields → Step 4: Save/Publish</div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <div class="text-xs text-gray-600 mr-2">Step 1</div>
            <select id="select-form" class="form-input text-sm" title="Select a form">
                <option value="">Select a form to edit…</option>
            </select>
            <button id="btn-export-top" class="btn btn-outline" title="Export current form as JSON">
                <i class="fas fa-download mr-2"></i>Export
            </button>
            <!-- Import disabled in management-only mode -->
        </div>
    </div>
  </div>

<!-- Current Form Summary -->
<div id="current-form-summary" class="mb-6 hidden">
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between">
        <div class="space-y-0.5">
            <div class="text-sm text-gray-600">Selected Form</div>
            <div class="text-lg font-semibold text-gray-900" id="cfs-title">—</div>
            <div class="text-sm text-gray-600" id="cfs-desc">—</div>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span id="cfs-status" class="badge">—</span>
            <span id="cfs-target" class="badge">—</span>
            <span id="cfs-window" class="badge">—</span>
        </div>
    </div>
    <div class="mt-2 text-xs text-gray-600">Tip: After loading a form, set the time window from the "Active Window" card on the right.
    </div>
</div>

<!-- Form Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Forms</p>
                <p id="stat-total" class="text-2xl font-bold text-gray-900">—</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-wpforms text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Forms</p>
                <p id="stat-active" class="text-2xl font-bold text-gray-900">—</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-check-circle text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Submissions</p>
                <p id="stat-submissions" class="text-2xl font-bold text-gray-900">—</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-inbox text-warning text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Form Management Interface -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="mb-2">
                <h2 class="text-xl font-semibold text-gray-900">Edit Selected Form</h2>
            </div>
            <div class="mb-4 p-3 bg-blue-50 border border-blue-100 rounded-lg text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                Only the two system forms (Admission for Workshop, Admission for Student) can be managed and edited. Creating new forms is disabled.
            </div>
            
            <div class="mb-6">
                <div class="text-sm font-semibold text-gray-800 mb-2">Step 2: Form Info</div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Form Title</label>
                <input id="form-title" type="text" class="form-input" placeholder="Enter form title">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Form Description</label>
                <textarea id="form-description" class="form-input" rows="3" placeholder="Short description of the form"></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Target</label>
                <select id="form-target" class="form-input">
                    <option value="workshop">Workshop (students only)</option>
                    <option value="regular" selected>Regular (public)</option>
                </select>
                <p class="text-xs text-gray-600 mt-1">This determines where submissions will be processed.</p>
            </div>

            <!-- Active window moved to right sidebar -->
            
            <div class="border border-gray-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Step 3: Sections and fields</h3>
                    <div class="space-x-2">
                        <button id="btn-add-section" class="btn btn-outline btn-sm" title="New section"><i class="fas fa-layer-group mr-1"></i>Add section</button>
                        <button id="btn-add-field" class="btn btn-outline btn-sm" title="Add new field"><i class="fas fa-plus mr-1"></i>Add field</button>
                    </div>
                </div>
                <div id="fields-empty" class="text-sm text-gray-600 mb-3">No sections/fields yet. Click "Add section" to start.</div>
                <div id="fields-list" class="space-y-4"></div>
            </div>
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-xl shadow-card p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-1">Quick add</h3>
            <p class="text-xs text-gray-600 mb-4">Add common fields with one click.</p>
            <div class="grid grid-cols-2 gap-3">
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50" id="el-workshop-core">
                    <i class="fas fa-user-graduate text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Core Fields</div>
                </button>
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-font text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Text</div>
                </button>
                
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-envelope text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Email</div>
                </button>
                
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-list text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Dropdown</div>
                </button>
                
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-check-square text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Checkbox</div>
                </button>
                
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-dot-circle text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Radio</div>
                </button>
                
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50">
                    <i class="fas fa-calendar text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Date</div>
                </button>
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50" id="el-bd-address">
                    <i class="fas fa-map-marker-alt text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">BD Address</div>
                </button>
                <button class="p-3 border border-gray-200 rounded-lg text-center hover:bg-gray-50" id="el-section">
                    <i class="fas fa-layer-group text-gray-400 text-lg mb-1"></i>
                    <div class="text-xs text-gray-700">Section</div>
                </button>
            </div>
        </div>
        
        <!-- Recent Forms removed in management-only mode -->

        <!-- Right panel with tabs -->
        <div class="bg-white rounded-xl shadow-card p-0 mt-6">
            <div class="border-b px-6">
                <nav class="-mb-px flex space-x-6" id="right-tabs">
                    <a href="#tab-window" class="tab-r-link border-b-2 border-primary text-primary py-4 text-sm font-medium">Active Window</a>
                    <a href="#tab-sri" class="tab-r-link border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-4 text-sm font-medium">SRI Settings</a>
                    <a href="#tab-preview" class="tab-r-link border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-4 text-sm font-medium">Live Preview</a>
                    <a href="#tab-tips" class="tab-r-link border-b-2 border-transparent text-gray-500 hover:text-gray-700 py-4 text-sm font-medium">Quick Tips</a>
                </nav>
            </div>
            <div class="p-6">
                <div id="tab-window" class="tab-r-pane">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Step 2.1: Active Window</h3>
                    <p class="text-xs text-gray-600 mb-4">Set how long the form will remain open.</p>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Active From</label>
                            <input id="form-starts-at" type="datetime-local" class="form-input" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Active Until</label>
                            <input id="form-ends-at" type="datetime-local" class="form-input" />
                        </div>
                        <p class="text-xs text-gray-500">The form will accept responses only within this time window. Leave empty to keep it always open.</p>
                    </div>
                </div>
                <div id="tab-sri" class="tab-r-pane hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">SRI Settings</h3>
                    <p class="text-xs text-gray-600 mb-4">Control the Student Registration Identifier format and range used for application numbers.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prefix</label>
                            <input id="sri-prefix" type="text" class="form-input" placeholder="e.g. SRI-" maxlength="16" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Number min</label>
                            <input id="sri-min" type="number" class="form-input" min="0" placeholder="e.g. 100000" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Number max</label>
                            <input id="sri-max" type="number" class="form-input" min="0" placeholder="e.g. 999999" />
                        </div>
                    </div>
                    <div class="flex justify-end mt-4">
                        <button id="btn-save-sri" class="btn btn-outline"><i class="fas fa-save mr-2"></i>Save SRI Settings</button>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">These settings apply immediately after saving. Fallback SRI shown on success pages will use this format.</p>
                </div>
                <div id="tab-preview" class="tab-r-pane hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Live Preview</h3>
                    <p class="text-xs text-gray-600 mb-4">As you add fields, see a live preview below.</p>
                    <div id="builder-preview" class="space-y-4 text-sm text-gray-800">
                        <div class="text-gray-600">No fields added yet.</div>
                    </div>
                </div>
                <div id="tab-tips" class="tab-r-pane hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Quick Tips</h3>
                    <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
                        <li>Click “Core Fields” to add the essential sections/fields together.</li>
                        <li>If the Active Window is empty, the form will stay open indefinitely.</li>
                        <li>Save a draft before you publish.</li>
                    </ul>
                </div>
            </div>
            <div class="border-t p-4 flex items-center justify-end">
                <div class="flex items-center space-x-2">
                    <button id="btn-save-draft-top" class="btn btn-outline">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button id="btn-publish-top" class="btn btn-primary" disabled>
                        <i class="fas fa-paper-plane mr-2"></i>Publish
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sections & Fields are now inside the main card above -->

<!-- Form list (optional) -->
<details class="bg-white rounded-xl shadow-card p-6" open>
    <summary class="cursor-pointer text-lg font-semibold text-gray-900 mb-4">Form list (optional)</summary>
    <p class="text-sm text-gray-600 mb-4">Only the system forms are listed below. Click “Edit” to load a form above.</p>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200" id="forms-table">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Form</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submissions</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Active Window</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Public Link</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Submission</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="forms-tbody" class="bg-white divide-y divide-gray-200">
                <tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">Loading...</td></tr>
            </tbody>
        </table>
    </div>
</details>

<!-- Field Editor Modal -->
<div id="field-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-card w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 id="field-modal-title" class="text-lg font-semibold text-gray-900">Add Field</h3>
                <button id="field-modal-close" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Label</label>
                    <input id="fm-label" type="text" class="form-input" placeholder="e.g. Full Name">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select id="fm-type" class="form-input">
                        <option value="text">Text</option>
                        <option value="email">Email</option>
                        <option value="textarea">Textarea</option>
                        <option value="select">Dropdown</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="radio">Radio</option>
                        <option value="date">Date</option>
                        <option value="bd_address">Bangladesh Address</option>
                        <option value="section">Section</option>
                    </select>
                </div>
                <div class="flex items-center">
                    <input id="fm-required" type="checkbox" class="form-checkbox">
                    <label for="fm-required" class="ml-2 text-sm text-gray-700">Required</label>
                </div>
                <div id="fm-options-wrap" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Options (one per line)</label>
                    <textarea id="fm-options" class="form-input" rows="4" placeholder="Option 1&#10;Option 2"></textarea>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end space-x-2">
                <button id="field-modal-cancel" class="btn btn-outline">Cancel</button>
                <button id="field-modal-save" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
    <input type="hidden" id="fm-index" value="">
    <input type="hidden" id="fm-mode" value="add">
</div>

<!-- Core Fields Preview Modal -->
<div id="core-fields-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-card w-full max-w-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Core Fields</h3>
                <button id="core-modal-close" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <p class="text-sm text-gray-600 mb-4">This will insert the following sections and fields into your form.</p>
            <div id="core-fields-list" class="space-y-4 max-h-96 overflow-auto"></div>
            <div class="mt-6 flex items-center justify-end space-x-2">
                <button id="core-modal-cancel" class="btn btn-outline">Cancel</button>
                <button id="core-modal-add" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Add All</button>
            </div>
        </div>
    </div>
</div>

<!-- Uses global confirm/prompt/toasts from footer -->

<script>
(async function(){
    const isLaravel = <?php echo $hasLaravel ? 'true' : 'false'; ?>;
    const token = '<?php echo csrf_token(); ?>';
    const base = '<?php echo route('admin.form-builder.forms.index'); ?>';
    const routeExport = (id)=> `/admin/form-builder/forms/${id}/export`;
    // Import is disabled in management-only mode
    const routeImport = null;
    const statsUrl = '<?php echo route('admin.form-builder.stats'); ?>';
    const subjectsUrl = '<?php echo route('admin.form-builder.subjects'); ?>';
    const sriUrl = '<?php echo route('admin.form-builder.sri.get'); ?>';
    const sriUpdateUrl = '<?php echo route('admin.form-builder.sri.update'); ?>';
    const loginUrl = '<?php echo route('login'); ?>';

    const $ = (sel) => document.querySelector(sel);
    // const recentList = $('#recent-forms');
    const tbody = $('#forms-tbody');
            const statTotal = $('#stat-total');
            const statActive = $('#stat-active');
            const statSub = $('#stat-submissions');
            const cfsWrap = document.getElementById('current-form-summary');
            const cfsTitle = document.getElementById('cfs-title');
            const cfsDesc  = document.getElementById('cfs-desc');
            const cfsStatus= document.getElementById('cfs-status');
            const cfsTarget= document.getElementById('cfs-target');
            const cfsWindow= document.getElementById('cfs-window');
    let lastCreatedFormId = null;
    const headerTitle = document.getElementById('builder-header-title');

    async function fetchJSON(url, opt = {}){
        const res = await fetch(url, Object.assign({
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' }
        }, opt));
        if(!res.ok) {
            if(res.status === 401 || res.status === 419){
                if(window.showToast) showToast('Session expired. Please log in again.','error');
                setTimeout(()=>{ window.location.href = loginUrl; }, 800);
                const err = new Error('Unauthorized'); err.status = res.status; throw err;
            }
            let msg = 'Request failed';
            try { const j = await res.json(); if(j && j.message) msg = j.message; } catch(e){}
            const err = new Error(msg); err.status = res.status; throw err;
        }
        return res.json();
    }

    // Helpers for datetime-local formatting
    const pad2 = (n)=> String(n).padStart(2,'0');
    const fmtLocal = (d)=> d ? `${d.getFullYear()}-${pad2(d.getMonth()+1)}-${pad2(d.getDate())}T${pad2(d.getHours())}:${pad2(d.getMinutes())}` : '';

    // Prefill a 7-day default Active window if both inputs are empty
    function setDefaultActiveWindowIfBlank(){
        const sEl = document.getElementById('form-starts-at');
        const eEl = document.getElementById('form-ends-at');
        if(!sEl || !eEl) return;
        const sVal = (sEl.value||'').trim();
        const eVal = (eEl.value||'').trim();
        if(!sVal && !eVal){
            const now = new Date();
            const end = new Date(now.getTime() + 7*24*60*60*1000);
            sEl.value = fmtLocal(now);
            eEl.value = fmtLocal(end);
        }
    }

    // Right tabs behavior
    function initRightTabs(){
        const nav = document.getElementById('right-tabs'); if(!nav) return;
        const links = Array.from(nav.querySelectorAll('.tab-r-link'));
        const panes = Array.from(document.querySelectorAll('.tab-r-pane'));
        function activate(hash){
            links.forEach(a=>{
                const active = a.getAttribute('href')===hash;
                a.classList.toggle('text-primary', active);
                a.classList.toggle('border-primary', active);
                a.classList.toggle('text-gray-500', !active);
                a.classList.toggle('border-transparent', !active);
            });
            panes.forEach(p=> p.classList.toggle('hidden', '#'+p.id !== hash));
        }
        links.forEach(a=> a.addEventListener('click', (e)=>{ e.preventDefault(); activate(a.getAttribute('href')); }));
        activate('#tab-window');
    }

    async function loadStats(){
        if(!isLaravel) return;
        try {
            const s = await fetchJSON(statsUrl);
            statTotal.textContent = s.total;
            statActive.textContent = s.active;
            statSub.textContent = s.submissions;
        } catch(e){ /*noop*/ }
    }

    async function loadSri(){
        if(!isLaravel) return;
        try {
            const s = await fetchJSON(sriUrl);
            const p = document.getElementById('sri-prefix');
            const nmin = document.getElementById('sri-min');
            const nmax = document.getElementById('sri-max');
            if(p) p.value = s.prefix || 'SRI-';
            if(nmin) nmin.value = s.number_min != null ? s.number_min : '';
            if(nmax) nmax.value = s.number_max != null ? s.number_max : '';
        } catch(e){ /* noop */ }
    }

    function statusBadge(status){
        if(status==='published') return '<span class="badge badge-success">Published</span>';
        if(status==='draft') return '<span class="badge badge-warning">Draft</span>';
        return '<span class="badge">'+(status||'-')+'</span>';
    }

    function setCfsBadge(el, text, cls){ if(!el) return; el.className = 'badge ' + (cls||''); el.textContent = text || '—'; }
    function updateCurrentFormSummary(form){
        if(!cfsWrap) return;
        if(!form){ cfsWrap.classList.add('hidden'); return; }
        cfsWrap.classList.remove('hidden');
        cfsTitle.textContent = form.title || '—';
        cfsDesc.textContent = form.description || '';
        // Status
        setCfsBadge(cfsStatus, (form.status||'draft').toString().toUpperCase(), (form.status==='published'?'badge-success':(form.status==='draft'?'badge-warning':'')));
        // Target
        const t = (form.target||'regular');
        setCfsBadge(cfsTarget, t==='workshop'?'Workshop':'Regular', '');
        // Window
        try{
            const s = form.starts_at ? new Date(form.starts_at).toLocaleString() : '—';
            const e = form.ends_at ? new Date(form.ends_at).toLocaleString() : '—';
            setCfsBadge(cfsWindow, `${s} → ${e}`, '');
        } catch(_){ setCfsBadge(cfsWindow, '—', ''); }
    }

        function renderRow(form){
        const last = form.submissions_count ? '—' : '—';
        return `
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${form.title}</div>
                    <div class="text-sm text-gray-500">${form.description||''}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">${statusBadge(form.status)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${(form.target||'-').toString().charAt(0).toUpperCase() + (form.target||'-').toString().slice(1)}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${form.submissions_count||0}</td>
                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">${(form.starts_at?new Date(form.starts_at).toLocaleString(): '—')} → ${(form.ends_at?new Date(form.ends_at).toLocaleString(): '—')}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${form.status==='published' && form.slug ? `
                        <div class="flex items-center space-x-2">
                            <a href="/forms/${form.slug}" target="_blank" class="text-blue-600 hover:underline">/forms/${form.slug}</a>
                            <button class="text-xs text-gray-500 hover:text-gray-700 lnk-copy" data-url="/forms/${form.slug}" title="Copy link">Copy</button>
                        </div>
                    ` : '<span class="text-gray-400">—</span>'}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${last}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" data-id="${form.id}" class="lnk-edit text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" data-id="${form.id}" class="lnk-publish text-primary hover:text-primary-dark mr-3">Publish</a>
                                <a href="/admin/form-submissions?form_id=${form.id}" class="text-primary hover:text-primary-dark mr-3">View Submissions</a>
                    ${form.is_system ? '<span class="text-gray-400" title="Protected form cannot be deleted">Locked</span>' : `<a href="#" data-id="${form.id}" class="lnk-delete text-danger hover:text-danger-dark">Delete</a>`}
                </td>
            </tr>`;
    }

    async function loadForms(){
        if(!isLaravel) return;
        try{
            const data = await fetchJSON(base);
            let items = data.data || data; // paginator or array
            // Management-only: show only system forms (2টি ফর্ম)
            items = (items || []).filter(f => !!f.is_system);
            tbody.innerHTML = items.length ? items.map(renderRow).join('') : '<tr><td colspan="5" class="px-6 py-6 text-center text-sm text-gray-600">No forms found.</td></tr>';
            // Populate selector
            const sel = document.getElementById('select-form');
            if (sel) {
                const current = sel.value;
                sel.innerHTML = '<option value="">Select a form to edit…</option>' + items.map(f=>`<option value="${f.id}">${f.title}</option>`).join('');
                if (current && items.some(f=> String(f.id)===String(current))) sel.value = current;
            }
        } catch(e) {
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-6 text-center text-sm text-red-500">Failed to load forms.</td></tr>';
        }
    }

    function collectFields(){
            // Build payload from hierarchical in-memory state into a flat array
            const out = [];
            const isOpts = (t) => ['select','checkbox','radio'].includes(t);
            // map parent top-level index -> flat index in out
            const parentFlatIndex = new Map();

            fields.forEach((f, topIdx) => {
                const entry = {
                    label: f.label,
                    name: f.name,
                    type: f.type,
                    required: !!f.required,
                    options: isOpts(f.type) ? (f.options || []) : []
                };
                out.push(entry);
                parentFlatIndex.set(topIdx, out.length - 1);

                if (f.type === 'section' && Array.isArray(f.children)) {
                    f.children.forEach((c) => {
                        const child = {
                            label: c.label,
                            name: c.name,
                            type: c.type,
                            required: !!c.required,
                            options: isOpts(c.type) ? (c.options || []) : [],
                            parent_id: parentFlatIndex.get(topIdx)
                        };
                        out.push(child);
                    });
                }
            });
            // assign sequential positions
            out.forEach((o, i) => o.position = i);
            // Ensure each field has a unique, non-empty name (DB unique constraint per form)
            const used = new Set();
            const makeUnique = (base)=>{
                let b = (base||'').trim();
                if(!b) b = 'field';
                b = slugify(b);
                let n = b; let k = 2;
                while(used.has(n)) { n = `${b}_${k++}`; }
                used.add(n); return n;
            };
            out.forEach(o => { o.name = makeUnique(o.name || o.label || ''); });
            return out;
    }

            // In-memory state for builder
    let currentFormId = null;
        // In-memory hierarchical fields; each top-level may have children:[] (for sections)
        let fields = [];
            let pendingConfirm = null;

        function slugify(str){
            return (str||'').toString().trim().toLowerCase()
                .replace(/[^a-z0-9]+/g,'_')
                .replace(/^_+|_+$/g,'')
                .substring(0,48) || 'field_'+(Date.now()%100000);
        }

        function renderFields(){
            const list = document.getElementById('fields-list');
            const empty = document.getElementById('fields-empty');
            if(!fields.length){ empty.style.display='block'; list.innerHTML=''; return; }
            empty.style.display='none';
            list.innerHTML = fields.map((f, idx) => {
                const meta = (()=>{
                    const t = (f.type||'').toString();
                    if(t==='bd_address') return `Bangladesh Address • Division > District > Upazila${f.required?' • required':''}`;
                    if(t==='section') return `Section${f.required?' • required':''}`;
                    const label = t.charAt(0).toUpperCase()+t.slice(1);
                    const opts = (f.options&&f.options.length)?` • options: ${f.options.join(', ')}`:'';
                    return `${label}${f.required?' • required':''}${opts}`;
                })();
                const childrenHtml = (f.type==='section' && Array.isArray(f.children) && f.children.length)
                    ? (
                        '<div class="mt-3 pl-4 border-l"><div class="space-y-3">' +
                        f.children.map((c, ci) => `
                            <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg" data-parent-index="${idx}" data-child-index="${ci}">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">${c.label}</div>
                                        <div class="text-xs text-gray-500">${(function(){
                                            const t = (c.type||'').toString();
                                            if(t==='bd_address') return `Bangladesh Address${c.required?' • required':''}`;
                                            const label = t.charAt(0).toUpperCase()+t.slice(1);
                                            const opts = (c.options&&c.options.length)?` • options: ${c.options.join(', ')}`:'';
                                            return `${label}${c.required?' • required':''}${opts}`;
                                        })()}</div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="btn-child-up text-gray-500 hover:text-gray-700" title="Move up"><i class="fas fa-arrow-up"></i></button>
                                        <button class="btn-child-down text-gray-500 hover:text-gray-700" title="Move down"><i class="fas fa-arrow-down"></i></button>
                                        <button class="btn-child-edit text-gray-500 hover:text-gray-700" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-child-delete text-gray-500 hover:text-gray-700" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        `).join('') +
                        '</div></div>'
                    ) : '<div class="mt-2 text-xs text-gray-400">No fields in this section yet.</div>';

                const addInSectionBtn = f.type==='section' ? `<button class="btn-add-child mt-3 btn btn-outline btn-sm" data-parent-index="${idx}"><i class="fas fa-plus mr-1"></i>Add Field in Section</button>` : '';

                return `
                <div class="p-4 border border-gray-200 rounded-lg" data-index="${idx}">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">${f.label}</h4>
                            <p class="text-sm text-gray-500">${meta}</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="btn-field-up text-gray-500 hover:text-gray-700" title="Move up"><i class="fas fa-arrow-up"></i></button>
                            <button class="btn-field-down text-gray-500 hover:text-gray-700" title="Move down"><i class="fas fa-arrow-down"></i></button>
                            <button class="btn-field-edit text-gray-500 hover:text-gray-700" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-field-delete text-gray-500 hover:text-gray-700" title="Delete"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    ${f.type==='section' ? childrenHtml + addInSectionBtn : ''}
                </div>`;
            }).join('');
            renderPreview();
        }

            // Field modal controls
            const fieldModal = document.getElementById('field-modal');
            const fmTitle = document.getElementById('field-modal-title');
            const fmClose = document.getElementById('field-modal-close');
            const fmCancel = document.getElementById('field-modal-cancel');
            const fmSave = document.getElementById('field-modal-save');
            const fmLabel = document.getElementById('fm-label');
            const fmType = document.getElementById('fm-type');
            const fmReq = document.getElementById('fm-required');
            const fmOptWrap = document.getElementById('fm-options-wrap');
            const fmOpts = document.getElementById('fm-options');
            const fmIndex = document.getElementById('fm-index');
            const fmMode = document.getElementById('fm-mode');

            // Additional hidden inputs for nested context
            const fmParentIndex = document.createElement('input');
            fmParentIndex.type = 'hidden'; fmParentIndex.id = 'fm-parent-index'; fmParentIndex.value = '';
            const fmChildIndex = document.createElement('input');
            fmChildIndex.type = 'hidden'; fmChildIndex.id = 'fm-child-index'; fmChildIndex.value = '';
            fieldModal.appendChild(fmParentIndex);
            fieldModal.appendChild(fmChildIndex);

            function openFieldModal(mode='add', idx='', parentIdx='', childIdx=''){
                fmMode.value = mode;
                fmIndex.value = idx;
                document.getElementById('fm-parent-index').value = parentIdx === '' ? '' : String(parentIdx);
                document.getElementById('fm-child-index').value = childIdx === '' ? '' : String(childIdx);
                fmTitle.textContent = mode==='edit' ? 'Edit Field' : 'Add Field';
                if(mode==='edit' && (idx!=='' || parentIdx!=='')){
                    let f;
                    if(parentIdx!=='' && document.getElementById('fm-child-index').value!==''){
                        const p = parseInt(parentIdx,10); const c = parseInt(childIdx,10);
                        f = (fields[p] && Array.isArray(fields[p].children)) ? fields[p].children[c] : null;
                    } else {
                        f = fields[idx];
                    }
                    fmLabel.value = f.label || '';
                    fmType.value = f.type || 'text';
                    fmReq.checked = !!f.required;
                    fmOpts.value = (f.options||[]).join('\n');
                } else {
                    fmLabel.value = '';
                    fmType.value = 'text';
                    fmReq.checked = false;
                    fmOpts.value = '';
                }
                fmOptWrap.classList.toggle('hidden', !['select','checkbox','radio'].includes(fmType.value));
                fieldModal.classList.remove('hidden');
            }
            function closeFieldModal(){ fieldModal.classList.add('hidden'); }
            fmType.addEventListener('change', ()=>{ fmOptWrap.classList.toggle('hidden', !['select','checkbox','radio'].includes(fmType.value)); });
            fmClose.addEventListener('click', closeFieldModal);
            fmCancel.addEventListener('click', closeFieldModal);
            fmSave.addEventListener('click', ()=>{
                const label = fmLabel.value.trim(); if(!label){ showToast('Please enter a field label','error'); return; }
                const type = fmType.value;
                const required = fmReq.checked;
                const options = ['select','checkbox','radio'].includes(type) ? fmOpts.value.split(/\r?\n/).map(s=>s.trim()).filter(Boolean) : [];
                const name = slugify(label);
                const mode = fmMode.value;
                const idx = fmIndex.value === '' ? null : parseInt(fmIndex.value, 10);
                const pStr = document.getElementById('fm-parent-index').value;
                const cStr = document.getElementById('fm-child-index').value;
                const pIdx = pStr==='' ? null : parseInt(pStr,10);
                const cIdx = cStr==='' ? null : parseInt(cStr,10);

                if(mode==='edit'){
                    if(pIdx!==null && cIdx!==null && fields[pIdx] && Array.isArray(fields[pIdx].children) && fields[pIdx].children[cIdx]){
                        fields[pIdx].children[cIdx] = { label, type, required, options, name };
                    } else if(idx!==null && fields[idx]){
                        const existing = fields[idx];
                        const updated = { label, type, required, options, name };
                        if(existing.type==='section' && Array.isArray(existing.children)){
                            // preserve children when editing a section
                            updated.children = existing.children;
                        } else if(type==='section' && !updated.children){
                            updated.children = [];
                        }
                        fields[idx] = updated;
                    }
                } else {
                    const node = { label, type, required, options, name };
                    if(type==='section') node.children = [];
                    if(pIdx!==null && fields[pIdx]){
                        if(!Array.isArray(fields[pIdx].children)) fields[pIdx].children = [];
                        fields[pIdx].children.push(node);
                    } else {
                        fields.push(node);
                    }
                }
                renderFields();
                closeFieldModal();
            });

                // Use global confirm helper
                async function askConfirm(message){
                    if(window.openConfirm){ return await openConfirm(message); }
                    return confirm(message);
                }

        // Management-only: do not create forms. Require selection.
        async function requireSelectedForm(){
            if (!currentFormId) throw new Error('Please select a form to edit first');
            return currentFormId;
        }

        async function saveFields(){
            const id = await requireSelectedForm();
            const fieldsUrl = base + '/' + id + '/fields';
            await fetchJSON(fieldsUrl, { method: 'POST', body: JSON.stringify({ fields: collectFields() }) });
        }

                // createForm disabled in management-only mode

    async function publishForm(id){
        const url = base + '/' + id + '/publish';
        await fetchJSON(url, { method: 'POST', body: JSON.stringify({}) });
        await loadStats();
        await loadForms();
    }

    async function deleteForm(id){
        const url = base + '/' + id;
        try {
            await fetchJSON(url, { method: 'DELETE' });
            await loadStats();
            await loadForms();
        } catch(err){
            // Show backend message if available
            showToast && showToast(err.message || 'Failed to delete form','error');
            throw err;
        }
    }

            document.addEventListener('click', async (e) => {
                if(e.target.matches('.lnk-publish')){ e.preventDefault(); const id = e.target.dataset.id; try { await saveFields(); await publishForm(id); showToast('Form published','success'); } catch(err){ showToast(err.message||'Failed to publish','error'); } }
                if(e.target.matches('.lnk-delete')){ e.preventDefault(); const id = e.target.dataset.id; const ok = await askConfirm('Delete this form?'); if(ok){ await deleteForm(id); if(currentFormId==id){ currentFormId=null; fields=[]; renderFields(); } showToast('Form deleted','success'); } }
                if(e.target.matches('.lnk-edit')){ e.preventDefault(); const id = e.target.dataset.id; try { await loadFormIntoBuilder(id); window.scrollTo({top:0, behavior:'smooth'}); showToast('Form loaded','success'); } catch(err){ showToast(err.message||'Failed to load form','error'); } }
            if(e.target.closest('.btn-field-up')){ const card = e.target.closest('[data-index]'); const i = parseInt(card.dataset.index,10); if(i>0){ const tmp = fields[i-1]; fields[i-1]=fields[i]; fields[i]=tmp; renderFields(); } }
            if(e.target.closest('.btn-field-down')){ const card = e.target.closest('[data-index]'); const i = parseInt(card.dataset.index,10); if(i<fields.length-1){ const tmp = fields[i+1]; fields[i+1]=fields[i]; fields[i]=tmp; renderFields(); } }
        if(e.target.closest('.btn-field-delete')){ const card = e.target.closest('[data-index]'); const i = parseInt(card.dataset.index,10); const ok = await askConfirm('Delete this field?'); if(ok){ fields.splice(i,1); renderFields(); } }
                if(e.target.closest('.btn-field-edit')){ const card = e.target.closest('[data-index]'); const i = parseInt(card.dataset.index,10); openFieldModal('edit', i); }
                // Add field inside a section
                if(e.target.closest('.btn-add-child')){ const btn = e.target.closest('.btn-add-child'); const p = parseInt(btn.getAttribute('data-parent-index'),10); openFieldModal('add','',p,''); }
                // Child actions
                if(e.target.closest('.btn-child-edit')){ const card = e.target.closest('[data-parent-index][data-child-index]'); const p = parseInt(card.dataset.parentIndex,10); const c = parseInt(card.dataset.childIndex,10); openFieldModal('edit','',p,c); }
        if(e.target.closest('.btn-child-delete')){ const card = e.target.closest('[data-parent-index][data-child-index]'); const p = parseInt(card.dataset.parentIndex,10); const c = parseInt(card.dataset.childIndex,10); const ok = await askConfirm('Delete this field from the section?'); if(ok && fields[p] && fields[p].children){ fields[p].children.splice(c,1); renderFields(); } }
                if(e.target.closest('.btn-child-up')){ const card = e.target.closest('[data-parent-index][data-child-index]'); const p = parseInt(card.dataset.parentIndex,10); const c = parseInt(card.dataset.childIndex,10); if(fields[p] && fields[p].children && c>0){ const arr = fields[p].children; const tmp = arr[c-1]; arr[c-1]=arr[c]; arr[c]=tmp; renderFields(); } }
                if(e.target.closest('.btn-child-down')){ const card = e.target.closest('[data-parent-index][data-child-index]'); const p = parseInt(card.dataset.parentIndex,10); const c = parseInt(card.dataset.childIndex,10); const arr = (fields[p] && fields[p].children) ? fields[p].children : null; if(arr && c < arr.length-1){ const tmp = arr[c+1]; arr[c+1]=arr[c]; arr[c]=tmp; renderFields(); } }
        });

            // Save SRI settings
            const btnSaveSri = document.getElementById('btn-save-sri');
            if (btnSaveSri) {
                btnSaveSri.addEventListener('click', async ()=>{
                    const p = document.getElementById('sri-prefix').value.trim();
                    const nmin = parseInt(document.getElementById('sri-min').value, 10);
                    const nmax = parseInt(document.getElementById('sri-max').value, 10);
                    if(!p){ showToast && showToast('Enter a prefix','error'); return; }
                    if(Number.isNaN(nmin) || Number.isNaN(nmax)){ showToast && showToast('Enter numeric min/max','error'); return; }
                    if(nmin < 0 || nmax < 0){ showToast && showToast('Min/Max cannot be negative','error'); return; }
                    if(nmax < nmin){ showToast && showToast('Max must be greater than or equal to Min','error'); return; }
                    try{
                        await fetchJSON(sriUpdateUrl, { method: 'POST', body: JSON.stringify({ prefix: p, number_min: nmin, number_max: nmax }) });
                        showToast && showToast('SRI settings saved','success');
                    } catch(err){ showToast && showToast(err.message || 'Failed to save SRI settings','error'); }
                });
            }

            // Remove create form actions in management-only mode
            // Create Section from header button
            const btnAddSection = document.getElementById('btn-add-section');
            if(btnAddSection){
                btnAddSection.addEventListener('click', (e)=>{
                    e.preventDefault();
                    openFieldModal('add');
                    fmLabel.value = 'Section';
                    fmType.value = 'section';
                    fmReq.checked = false;
                    fmOptWrap.classList.add('hidden');
                });
            }
            // Top header Publish (mirrors old button)
            document.getElementById('btn-publish-top').addEventListener('click', async () => {
                try { const id = await requireSelectedForm(); await saveFields(); await publishForm(id); showToast('Form published','success'); } catch(e) { showToast(e.message || 'Failed to publish','error'); }
    });
            // Top header Save Draft
            document.getElementById('btn-save-draft-top').addEventListener('click', async () => {
                try {
                    const id = await requireSelectedForm();
                    // Update form meta too
                    const title = document.getElementById('form-title').value.trim();
                    const description = document.getElementById('form-description').value.trim();
                    const target = document.getElementById('form-target').value;
                    const startsAt = document.getElementById('form-starts-at').value;
                    const endsAt = document.getElementById('form-ends-at').value;
                    await fetchJSON(base + '/' + id, { method: 'PUT', body: JSON.stringify({ title, description, target, status: 'draft', starts_at: startsAt||null, ends_at: endsAt||null }) });
                    await saveFields();
                    await loadForms();
                    showToast('Draft saved','success');
                } catch(e) { showToast(e.message || 'Save failed','error'); }
            });
            // Sync header title with the title input
            const titleInput = document.getElementById('form-title');
            if(titleInput){
                const sync = ()=>{ headerTitle && (headerTitle.textContent = (titleInput.value.trim()||'Untitled Form')); };
                titleInput.addEventListener('input', sync);
                sync();
            }
            document.getElementById('btn-add-field').addEventListener('click', ()=>openFieldModal('add'));

            // Export current form (top)
            const btnExportTop = document.getElementById('btn-export-top');
            if(btnExportTop){
                btnExportTop.addEventListener('click', async (e)=>{
                    e.preventDefault();
                    if(!currentFormId){ showToast && showToast('Load a form first','error'); return; }
                    try {
                        const res = await fetch(routeExport(currentFormId));
                        if(!res.ok) throw new Error('Export failed');
                        const json = await res.json();
                        const blob = new Blob([JSON.stringify(json, null, 2)], { type: 'application/json' });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url; a.download = (json.form?.title ? json.form.title.replace(/\s+/g,'-') : 'form') + '.json';
                        document.body.appendChild(a); a.click(); document.body.removeChild(a); URL.revokeObjectURL(url);
                        showToast && showToast('Exported JSON downloaded','success');
                    } catch(err){ showToast && showToast(err.message||'Export failed','error'); }
                });
            }

            // Import JSON (top)
            // Import disabled in management-only mode

            // Quick add BD Address from palette
            const bdBtn = document.getElementById('el-bd-address');
            if(bdBtn){
                bdBtn.addEventListener('click', (e)=>{
                    e.preventDefault();
                    openFieldModal('add');
                    fmLabel.value = 'Address (Bangladesh)';
                    fmType.value = 'bd_address';
                    fmReq.checked = true;
                    fmOptWrap.classList.add('hidden');
                });
            }

            // Quick add Section from palette
            const secBtn = document.getElementById('el-section');
            if(secBtn){
                secBtn.addEventListener('click', (e)=>{
                    e.preventDefault();
                    openFieldModal('add');
                    fmLabel.value = 'Section';
                    fmType.value = 'section';
                    fmReq.checked = false;
                    fmOptWrap.classList.add('hidden');
                });
            }

            // Inject Core Fields template
            const workshopBtn = document.getElementById('el-workshop-core');
            if(workshopBtn){
                workshopBtn.addEventListener('click', (e)=>{
                    e.preventDefault();
                    openCoreFieldsModal();
                });
            }

            // Cache for dynamic subjects
            let cachedSubjects = null;

            async function getSubjects(){
                if(cachedSubjects) return cachedSubjects;
                if(!isLaravel) return [];
                try {
                    const res = await fetchJSON(subjectsUrl);
                    const opts = Array.isArray(res.options) ? res.options.filter(Boolean) : [];
                    cachedSubjects = opts;
                    return opts;
                } catch(e){
                    // Fallback to static list on error
                    const fallback = ['সঙ্গীত','আবৃত্তি','অভিনয়','চিত্রাঙ্কন','ফটোগ্রাফি','হস্তশিল্প','অন্যান্য'];
                    cachedSubjects = fallback;
                    return fallback;
                }
            }

            async function buildWorkshopCoreTemplate(){
                const subjects = await getSubjects();
                const subjectOptions = (subjects && subjects.length) ? subjects : ['সঙ্গীত','আবৃত্তি','অভিনয়','চিত্রাঙ্কন','ফটোগ্রাফি','হস্তশিল্প','অন্যান্য'];

                // ব্যক্তিগত তথ্য
                const sPersonal = { label: 'ব্যক্তিগত তথ্য', type: 'section', required: false, options: [], name: slugify('ব্যক্তিগত তথ্য'), children: [] };
                sPersonal.children.push({ label: 'শিক্ষার্থীর নাম (বাংলা)', type: 'text', required: true, options: [], name: slugify('শিক্ষার্থীর নাম বাংলা') });
                sPersonal.children.push({ label: 'শিক্ষার্থীর নাম (English)', type: 'text', required: true, options: [], name: slugify('Student Name English') });
                sPersonal.children.push({ label: 'জাতীয় পরিচয় পত্র / জন্ম নিবন্ধন নম্বর', type: 'text', required: true, options: [], name: slugify('জাতীয় পরিচয় জন্ম নিবন্ধন নম্বর') });
                sPersonal.children.push({ label: 'জন্ম তারিখ', type: 'date', required: true, options: [], name: slugify('জন্ম তারিখ') });
                sPersonal.children.push({ label: 'ধর্ম', type: 'text', required: false, options: [], name: slugify('ধর্ম') });
                sPersonal.children.push({ label: 'লিঙ্গ', type: 'radio', required: true, options: ['ছেলে','মেয়ে'], name: slugify('লিঙ্গ') });
                sPersonal.children.push({ label: 'জাতীয়তা', type: 'text', required: true, options: [], name: slugify('জাতীয়তা') });
                sPersonal.children.push({ label: 'রক্তের গ্রুপ', type: 'text', required: false, options: [], name: slugify('রক্তের গ্রুপ') });

                // পিতামাতা তথ্য
                const sParents = { label: 'পিতামাতা তথ্য', type: 'section', required: false, options: [], name: slugify('পিতামাতা তথ্য'), children: [] };
                sParents.children.push({ label: 'পিতার নাম (বাংলা)', type: 'text', required: true, options: [], name: slugify('পিতার নাম বাংলা') });
                sParents.children.push({ label: 'পিতার নাম (English)', type: 'text', required: true, options: [], name: slugify('Father Name English') });
                sParents.children.push({ label: 'পিতার পেশা', type: 'text', required: false, options: [], name: slugify('পিতার পেশা') });
                sParents.children.push({ label: 'পিতার মোবাইল নম্বর', type: 'text', required: false, options: [], name: slugify('পিতার মোবাইল নম্বর') });
                sParents.children.push({ label: 'মাতার নাম (বাংলা)', type: 'text', required: true, options: [], name: slugify('মাতার নাম বাংলা') });
                sParents.children.push({ label: 'মাতার নাম (English)', type: 'text', required: true, options: [], name: slugify('Mother Name English') });
                sParents.children.push({ label: 'মাতার পেশা', type: 'text', required: false, options: [], name: slugify('মাতার পেশা') });
                sParents.children.push({ label: 'মাতার মোবাইল নম্বর', type: 'text', required: false, options: [], name: slugify('মাতার মোবাইল নম্বর') });

                // কর্মশালা তথ্য
                const sWorkshop = { label: 'কর্মশালা তথ্য', type: 'section', required: false, options: [], name: slugify('কর্মশালা তথ্য'), children: [] };
                sWorkshop.children.push({ label: 'কর্মশালায় উত্তীর্ণের তারিখ', type: 'date', required: false, options: [], name: slugify('কর্মশালায় উত্তীর্ণের তারিখ') });
                sWorkshop.children.push({ label: 'কর্মশালায় উত্তীর্ণের বিষয়', type: 'select', required: false, options: subjectOptions, name: slugify('কর্মশালায় উত্তীর্ণের বিষয়') });
                sWorkshop.children.push({ label: 'কর্মশালার রেজিস্ট্রেশন নম্বর', type: 'text', required: false, options: [], name: slugify('কর্মশালার রেজিস্ট্রেশন নম্বর') });

                // আবেদন তথ্য
                const sApplication = { label: 'আবেদন তথ্য', type: 'section', required: false, options: [], name: slugify('আবেদন তথ্য'), children: [] };
                sApplication.children.push({ label: 'যে বিষয়ে ভর্তির আবেদন', type: 'select', required: true, options: subjectOptions, name: slugify('যে বিষয়ে ভর্তির আবেদন') });

                // বর্তমান ঠিকানা
                const sPresentAddr = { label: 'বর্তমান ঠিকানা', type: 'section', required: false, options: [], name: slugify('বর্তমান ঠিকানা'), children: [] };
                // Use JSON-driven dropdowns for Division > District > Upazila
                sPresentAddr.children.push({ label: 'Bangladesh Address', type: 'bd_address', required: false, options: [], name: slugify('বর্তমান ঠিকানা বাংলাদেশ ঠিকানা') });
                // Additional free-text address lines
                sPresentAddr.children.push({ label: 'গ্রাম', type: 'text', required: false, options: [], name: slugify('বর্তমান ঠিকানা গ্রাম') });
                sPresentAddr.children.push({ label: 'বাড়ি নম্বর', type: 'text', required: false, options: [], name: slugify('বর্তমান ঠিকানা বাড়ি নম্বর') });
                sPresentAddr.children.push({ label: 'সড়ক নম্বর', type: 'text', required: false, options: [], name: slugify('বর্তমান ঠিকানা সড়ক নম্বর') });
                sPresentAddr.children.push({ label: 'ডাকঘর', type: 'text', required: false, options: [], name: slugify('বর্তমান ঠিকানা ডাকঘর') });

                // স্থায়ী ঠিকানা
                const sPermanentAddr = { label: 'স্থায়ী ঠিকানা', type: 'section', required: false, options: [], name: slugify('স্থায়ী ঠিকানা'), children: [] };
                // Use JSON-driven dropdowns for Division > District > Upazila
                sPermanentAddr.children.push({ label: 'Bangladesh Address', type: 'bd_address', required: false, options: [], name: slugify('স্থায়ী ঠিকানা বাংলাদেশ ঠিকানা') });
                // Additional free-text address lines
                sPermanentAddr.children.push({ label: 'গ্রাম', type: 'text', required: false, options: [], name: slugify('স্থায়ী ঠিকানা গ্রাম') });
                sPermanentAddr.children.push({ label: 'রাস্তা', type: 'text', required: false, options: [], name: slugify('স্থায়ী ঠিকানা রাস্তা') });
                sPermanentAddr.children.push({ label: 'ডাকঘর', type: 'text', required: false, options: [], name: slugify('স্থায়ী ঠিকানা ডাকঘর') });

                // শিক্ষা তথ্য
                const sEducation = { label: 'শিক্ষা তথ্য', type: 'section', required: false, options: [], name: slugify('শিক্ষা তথ্য'), children: [] };
                sEducation.children.push({ label: 'শিক্ষা প্রতিষ্ঠান', type: 'text', required: false, options: [], name: slugify('শিক্ষা প্রতিষ্ঠান') });
                sEducation.children.push({ label: 'শ্রেণি/বর্ষ', type: 'text', required: false, options: [], name: slugify('শ্রেণি বর্ষ') });
                sEducation.children.push({ label: 'রোল', type: 'text', required: false, options: [], name: slugify('রোল') });
                sEducation.children.push({ label: 'বিভাগ/বিষয়', type: 'text', required: false, options: [], name: slugify('বিভাগ বিষয়') });

                // যোগাযোগ
                const sContact = { label: 'যোগাযোগ', type: 'section', required: false, options: [], name: slugify('যোগাযোগ'), children: [] };
                sContact.children.push({ label: 'মোবাইল (অফলাইন)', type: 'text', required: true, options: [], name: slugify('মোবাইল অফলাইন') });
                sContact.children.push({ label: 'মোবাইল (অনলাইন)', type: 'text', required: false, options: [], name: slugify('মোবাইল অনলাইন') });
                sContact.children.push({ label: 'ই-মেইল', type: 'email', required: false, options: [], name: slugify('ই মেইল') });
                sContact.children.push({ label: 'ফেসবুক আইডি', type: 'text', required: false, options: [], name: slugify('ফেসবুক আইডি') });

                return [
                    sPersonal,
                    sParents,
                    sWorkshop,
                    sApplication,
                    sPresentAddr,
                    sPermanentAddr,
                    sEducation,
                    sContact,
                ];
            }

            // Core fields modal logic
            async function openCoreFieldsModal(){
                const modal = document.getElementById('core-fields-modal');
                const list = document.getElementById('core-fields-list');
                const tpl = await buildWorkshopCoreTemplate();
                list.innerHTML = tpl.map(sec => `
                    <div class="border border-gray-200 rounded-lg">
                        <div class="px-4 py-2 bg-gray-50 font-medium text-gray-900">${sec.label}</div>
                        <div class="p-4 space-y-2">
                            ${(sec.children||[]).map(ch => `
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-900">${ch.label}</div>
                                        <div class="text-xs text-gray-500">${ch.type}${ch.required?' • required':''}</div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `).join('');
                modal.classList.remove('hidden');
                // Wire buttons
                const close = ()=> modal.classList.add('hidden');
                document.getElementById('core-modal-close').onclick = close;
                document.getElementById('core-modal-cancel').onclick = close;
                document.getElementById('core-modal-add').onclick = ()=>{
                    tpl.forEach(node => fields.push(node));
                    renderFields();
                    close();
                    showToast && showToast('Core fields added','success');
                };
            }

            // Live preview renderer
            function renderPreview(){
                const container = document.getElementById('builder-preview');
                if(!container) return;
                if(!fields.length){ container.innerHTML = '<div class="text-gray-500">No fields to preview yet.</div>'; return; }
                const renderField = (f)=>{
                    const req = f.required ? '<span class="text-red-500">*</span>' : '';
                    const label = `<label class="block text-sm font-medium text-gray-700 mb-1">${f.label} ${req}</label>`;
                    switch(f.type){
                        case 'text':
                        case 'email':
                        case 'date':
                            return `${label}<input type="${f.type==='text'?'text':(f.type==='email'?'email':'date')}" class="form-input" disabled placeholder="${f.type==='date'?'':f.label}">`;
                        case 'textarea':
                            return `${label}<textarea class="form-input" rows="3" disabled placeholder="${f.label}"></textarea>`;
                        case 'select':
                            return `${label}<select class="form-input" disabled>${(f.options||[]).map(o=>`<option>${o}</option>`).join('')}</select>`;
                        case 'checkbox':
                            return `${label}<div class="space-y-1">${(f.options||[]).map(o=>`<label class=\"inline-flex items-center space-x-2\"><input type=\"checkbox\" disabled><span>${o}</span></label>`).join('')}</div>`;
                        case 'radio':
                            return `${label}<div class="space-y-1">${(f.options||[]).map(o=>`<label class=\"inline-flex items-center space-x-2\"><input type=\"radio\" disabled name=\"${f.name}\"><span>${o}</span></label>`).join('')}</div>`;
                        case 'bd_address':
                            return `${label}<div class="grid grid-cols-1 md:grid-cols-3 gap-2"><input class=\"form-input\" placeholder=\"Division\" disabled><input class=\"form-input\" placeholder=\"District\" disabled><input class=\"form-input\" placeholder=\"Upazila/Thana\" disabled></div>`;
                        case 'section':
                            return '';
                        default:
                            return `${label}<input type="text" class="form-input" disabled>`;
                    }
                };
                const html = fields.map(sec => {
                    if(sec.type === 'section'){
                        const children = (sec.children||[]).map(c=>`<div class=\"mb-3\">${renderField(c)}</div>`).join('') || '<div class=\"text-xs text-gray-400\">No fields in this section yet.</div>';
                        return `<div class=\"mb-5\"><div class=\"text-base font-semibold text-gray-900 mb-2\">${sec.label}</div>${children}</div>`;
                    }
                    return `<div class=\"mb-4\">${renderField(sec)}</div>`;
                }).join('');
                container.innerHTML = html;
            }

            async function loadFormIntoBuilder(id){
                const form = await fetchJSON(base + '/' + id);
                currentFormId = form.id; lastCreatedFormId = form.id;
                document.getElementById('form-title').value = form.title || '';
                document.getElementById('form-description').value = form.description || '';
                document.getElementById('form-target').value = (form.target || 'regular');
                updateCurrentFormSummary(form);
                try {
                    // Populate datetime-local fields
                    const s = form.starts_at ? new Date(form.starts_at) : null;
                    const e = form.ends_at ? new Date(form.ends_at) : null;
                    document.getElementById('form-starts-at').value = s ? fmtLocal(s) : '';
                    document.getElementById('form-ends-at').value = e ? fmtLocal(e) : '';
                } catch(_) {}
                document.getElementById('btn-publish-top').disabled = false;
                // Load fields with hierarchy: top-level first, attach children by parent_id
                const raw = Array.isArray(form.fields) ? form.fields.slice() : [];
                raw.sort((a,b)=> (a.position??0) - (b.position??0));
                const byId = new Map();
                raw.forEach(f=>{
                    byId.set(f.id, {
                        label: f.label,
                        name: f.name,
                        type: f.type,
                        required: !!f.required,
                        options: Array.isArray(f.options) ? f.options : [],
                        children: []
                    });
                });
                const top = [];
                raw.forEach(f=>{
                    const node = byId.get(f.id);
                    if(f.parent_id){
                        const parent = byId.get(f.parent_id);
                        if(parent){ parent.children.push(node); }
                    } else {
                        // ensure non-section nodes don't carry unused children
                        if(node.type!=='section') delete node.children;
                        else if(!Array.isArray(node.children)) node.children = [];
                        top.push(node);
                    }
                });
                fields = top;
                renderFields();
                renderPreview();
            }

            // Delegate copy link clicks
            document.addEventListener('click', async (e)=>{
                const btn = e.target.closest('.lnk-copy');
                if(btn){
                    e.preventDefault();
                    const rel = btn.getAttribute('data-url') || '';
                    const abs = window.location.origin + rel;
                    try { await navigator.clipboard.writeText(abs); showToast && showToast('Link copied','success'); } catch(err){ showToast && showToast('Copy failed','error'); }
                }
            });

            // Form selector change
            const formSelector = document.getElementById('select-form');
            if (formSelector) {
                formSelector.addEventListener('change', async (e) => {
                    const val = e.target.value;
                    if (val) {
                        try { await loadFormIntoBuilder(val); showToast && showToast('Form loaded','success'); document.getElementById('btn-publish-top').disabled = false; } catch(err){ showToast && showToast(err.message||'Failed to load form','error'); }
                    }
                });
            }

    loadStats();
    await loadSri();
    await loadForms();
    // Auto-select first system form if available
    const selFirst = document.getElementById('select-form');
    if (selFirst && selFirst.options.length > 1) {
        selFirst.selectedIndex = 1; // first after placeholder
    try { await loadFormIntoBuilder(selFirst.value); document.getElementById('btn-publish-top').disabled = false; } catch(_) {}
    }
        renderFields();
        // Set default 7-day window on first load if both empty
        setDefaultActiveWindowIfBlank();

        // Auto-adjust end when start changes: keep at least 7 days if unset or before start
        const sEl = document.getElementById('form-starts-at');
        const eEl = document.getElementById('form-ends-at');
        if(sEl && eEl){
            sEl.addEventListener('change', ()=>{
                const sVal = sEl.value;
                if(!sVal) return;
                const sDate = new Date(sVal);
                if(isNaN(sDate.getTime())) return;
                const eVal = eEl.value ? new Date(eEl.value) : null;
                if(!eVal || isNaN(eVal.getTime()) || eVal < sDate){
                    const end = new Date(sDate.getTime() + 7*24*60*60*1000);
                    eEl.value = fmtLocal(end);
                }
            });
        }

        // Initialize right-side tabs (Active Window / SRI / Preview / Tips)
        initRightTabs();
})();
</script>

<?php include 'includes/footer.php'; ?>