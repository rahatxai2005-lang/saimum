@php($title = $form->title)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->title }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .form-input { @apply border border-gray-300 rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500; }
        .btn { @apply inline-flex items-center px-4 py-2 rounded-lg font-medium; }
        .btn-primary { @apply bg-blue-600 text-white hover:bg-blue-700; }
        .text-muted { @apply text-gray-500; }
    </style>
    <script>
        const FORM_SLUG = @json($form->slug);
        const IS_STUDENT_ADMISSION = (FORM_SLUG === 'admission-for-student');
        const IS_AUTH = @json(auth()->check());
        // Load full Bangladesh locations (Divisions, Districts, Upazilas) in Bangla
        // Try local JSON under /bd first; fallback to CDN if not available
        const BD_BN = { divisions: [], districts: [], upazilas: [] };
        function extractRows(json){
            if (Array.isArray(json)) {
                const table = json.find(x => x && typeof x === 'object' && x.type === 'table' && Array.isArray(x.data));
                if (table) return table.data;
            }
            if (json && typeof json === 'object' && Array.isArray(json.data)) return json.data;
            return json;
        }
        async function loadBDLocationsBN(){
            if (BD_BN.divisions.length) return BD_BN;
            const local = ['/bd/divisions.json','/bd/districts.json','/bd/upazilas.json'];
            const cdn = [
                'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/divisions/divisions.json',
                'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/districts/districts.json',
                'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/upazilas/upazilas.json'
            ];
            try {
                const [d1,d2,d3] = await Promise.all(local.map(u => fetch(u)));
                if (!d1.ok || !d2.ok || !d3.ok) throw new Error('Local BD JSON not found');
                const [divsJ, distsJ, upasJ] = await Promise.all([d1.json(), d2.json(), d3.json()]);
                const divs = extractRows(divsJ), dists = extractRows(distsJ), upas = extractRows(upasJ);
                BD_BN.divisions = divs; BD_BN.districts = dists; BD_BN.upazilas = upas; return BD_BN;
            } catch(e) {
                const [c1,c2,c3] = await Promise.all(cdn.map(u => fetch(u)));
                const [divsJ, distsJ, upasJ] = await Promise.all([c1.json(), c2.json(), c3.json()]);
                const divs = extractRows(divsJ), dists = extractRows(distsJ), upas = extractRows(upasJ);
                BD_BN.divisions = divs; BD_BN.districts = dists; BD_BN.upazilas = upas; return BD_BN;
            }
        }
        function clearAndPlaceholder(select, placeholder){
            select.innerHTML = '';
            const opt0 = document.createElement('option'); opt0.value=''; opt0.textContent = placeholder; select.appendChild(opt0);
        }
        function populateOptions(select, items, getValue, getLabel){
            items.forEach(item=>{
                const o=document.createElement('option');
                o.value = getValue(item);
                o.textContent = getLabel(item);
                select.appendChild(o);
            });
        }
        async function initBDAddress(name){
            const div = document.getElementById(name+'_division');
            const dist = document.getElementById(name+'_district');
            const upa = document.getElementById(name+'_upazila');
            if(!div || !dist || !upa) return;
            try {
                const data = await loadBDLocationsBN();
                clearAndPlaceholder(div, 'বিভাগ');
                clearAndPlaceholder(dist, 'জেলা');
                clearAndPlaceholder(upa, 'উপজেলা');
                populateOptions(div, data.divisions, d=>d.id, d=>d.bn_name || d.name);
                div.addEventListener('change', ()=>{
                    clearAndPlaceholder(dist, 'জেলা');
                    clearAndPlaceholder(upa, 'উপজেলা');
                    const ds = data.districts.filter(x=> String(x.division_id) === String(div.value));
                    populateOptions(dist, ds, d=>d.id, d=>d.bn_name || d.name);
                });
                dist.addEventListener('change', ()=>{
                    clearAndPlaceholder(upa, 'উপজেলা');
                    let ups = data.upazilas.filter(x=> String(x.district_id) === String(dist.value));
                    // Add Dhaka City Corporation thanas as additional options under Dhaka district (id=47)
                    if (String(dist.value) === '47') {
                        const dncc = [
                            { id: '47-DNCC-UTTARA-E', name: 'Uttara East', bn_name: 'উত্তরা পূর্ব' },
                            { id: '47-DNCC-UTTARA-W', name: 'Uttara West', bn_name: 'উত্তরা পশ্চিম' },
                            { id: '47-DNCC-UTTARKHAN', name: 'Uttarkhan', bn_name: 'উত্তরখান' },
                            { id: '47-DNCC-DAKSHINKHAN', name: 'Dakshinkhan', bn_name: 'দক্ষিণখান' },
                            { id: '47-DNCC-AIRPORT', name: 'Airport', bn_name: 'বিমানবন্দর' },
                            { id: '47-DNCC-CANTONMENT', name: 'Cantonment', bn_name: 'ক্যান্টনমেন্ট' },
                            { id: '47-DNCC-BANANI', name: 'Banani', bn_name: 'বনানী' },
                            { id: '47-DNCC-GULSHAN', name: 'Gulshan', bn_name: 'গুলশান' },
                            { id: '47-DNCC-BADDA', name: 'Badda', bn_name: 'বাড্ডা' },
                            { id: '47-DNCC-VATARA', name: 'Vatara', bn_name: 'ভাটারা' },
                            { id: '47-DNCC-KHILKHET', name: 'Khilkhet', bn_name: 'খিলক্ষেত' },
                            { id: '47-DNCC-TEJGAON', name: 'Tejgaon', bn_name: 'তেজগাঁও' },
                            { id: '47-DNCC-SBNAGAR', name: 'Sher-e-Bangla Nagar', bn_name: 'শেরেবাংলা নগর' },
                            { id: '47-DNCC-KAFRUL', name: 'Kafrul', bn_name: 'কাফরুল' },
                            { id: '47-DNCC-MIRPUR', name: 'Mirpur', bn_name: 'মিরপুর' },
                            { id: '47-DNCC-PALLABI', name: 'Pallabi', bn_name: 'পল্লবী' },
                            { id: '47-DNCC-SHAHALI', name: 'Shah Ali', bn_name: 'শাহআলী' },
                            { id: '47-DNCC-RUPNAGAR', name: 'Rupnagar', bn_name: 'রূপনগর' },
                            { id: '47-DNCC-DARUSSALAM', name: 'Darus Salam', bn_name: 'দারুস সালাম' },
                            { id: '47-DNCC-ADABOR', name: 'Adabor', bn_name: 'আদাবর' },
                            { id: '47-DNCC-MOHAMMADPUR', name: 'Mohammadpur', bn_name: 'মোহাম্মদপুর' },
                        ];
                        const dscc = [
                            { id: '47-DSCC-RAMNA', name: 'Ramna', bn_name: 'রমনা' },
                            { id: '47-DSCC-SHAHBAG', name: 'Shahbag', bn_name: 'শাহবাগ' },
                            { id: '47-DSCC-NEWMARKET', name: 'New Market', bn_name: 'নিউ মার্কেট' },
                            { id: '47-DSCC-DHANMONDI', name: 'Dhanmondi', bn_name: 'ধানমন্ডি' },
                            { id: '47-DSCC-KALABAGAN', name: 'Kalabagan', bn_name: 'কলাবাগান' },
                            { id: '47-DSCC-HAZARIBAGH', name: 'Hazaribagh', bn_name: 'হাজারীবাগ' },
                            { id: '47-DSCC-LALBAGH', name: 'Lalbagh', bn_name: 'লালবাগ' },
                            { id: '47-DSCC-KOTWALI', name: 'Kotwali', bn_name: 'কোতোয়ালি' },
                            { id: '47-DSCC-BANGSHAL', name: 'Bangshal', bn_name: 'বংশাল' },
                            { id: '47-DSCC-CHAWKBAZAR', name: 'Chawkbazar', bn_name: 'চকবাজার' },
                            { id: '47-DSCC-KAMRANGIRCHAR', name: 'Kamrangirchar', bn_name: 'কামরাঙ্গীরচর' },
                            { id: '47-DSCC-GENDARIA', name: 'Gendaria', bn_name: 'গেন্ডারিয়া' },
                            { id: '47-DSCC-SUTRAPUR', name: 'Sutrapur', bn_name: 'সূত্রাপুর' },
                            { id: '47-DSCC-WARI', name: 'Wari', bn_name: 'ওয়ারী' },
                            { id: '47-DSCC-PALTAN', name: 'Paltan', bn_name: 'পল্টন' },
                            { id: '47-DSCC-MOTIJHEEL', name: 'Motijheel', bn_name: 'মতিঝিল' },
                            { id: '47-DSCC-SABUJBAG', name: 'Sabujbag', bn_name: 'সবুজবাগ' },
                            { id: '47-DSCC-KHILGAON', name: 'Khilgaon', bn_name: 'খিলগাঁও' },
                            { id: '47-DSCC-MUGDA', name: 'Mugda', bn_name: 'মুগদা' },
                            { id: '47-DSCC-JATRABARI', name: 'Jatrabari', bn_name: 'যাত্রাবাড়ী' },
                            { id: '47-DSCC-DEMRA', name: 'Demra', bn_name: 'ডেমরা' },
                            { id: '47-DSCC-KADAMTALI', name: 'Kadamtali', bn_name: 'কদমতলী' },
                            { id: '47-DSCC-SHYAMPUR', name: 'Shyampur', bn_name: 'শ্যামপুর' },
                            { id: '47-DSCC-TEJGAON-IND', name: 'Tejgaon Industrial Area', bn_name: 'তেজগাঁও শিল্পাঞ্চল' },
                        ];
                        const existingIds = new Set(ups.map(u => String(u.id)));
                        // Add section labels and items
                        const labelled = [];
                        labelled.push({ id: 'lbl-dncc', label: true, bn_name: '— ঢাকা উত্তর সিটি কর্পোরেশন —' });
                        dncc.forEach(u => { if (!existingIds.has(String(u.id))) labelled.push(u); });
                        labelled.push({ id: 'lbl-dscc', label: true, bn_name: '— ঢাকা দক্ষিণ সিটি কর্পোরেশন —' });
                        dscc.forEach(u => { if (!existingIds.has(String(u.id))) labelled.push(u); });
                        // Render: first normal ups, then labelled blocks
                        populateOptions(upa, ups, u=>u.id, u=>u.bn_name || u.name);
                        labelled.forEach(item => {
                            if (item.label) {
                                const o = document.createElement('option'); o.disabled = true; o.textContent = item.bn_name; upa.appendChild(o);
                            } else {
                                const o = document.createElement('option'); o.value = item.id; o.textContent = item.bn_name || item.name; upa.appendChild(o);
                            }
                        });
                        return; // already populated
                    }
                    populateOptions(upa, ups, u=>u.id, u=>u.bn_name || u.name);
                });
            } catch(e){
                clearAndPlaceholder(div, 'বিভাগ (লোড ব্যর্থ)');
                clearAndPlaceholder(dist, 'জেলা');
                clearAndPlaceholder(upa, 'উপজেলা');
            }
        }
        async function prefillStudentFormIfNeeded(){
            if (!IS_STUDENT_ADMISSION || !IS_AUTH) return;
            try {
                const res = await fetch('/api/workshop/student/prefill', { headers: { 'Accept': 'application/json' } });
                if(!res.ok) return;
                const json = await res.json();
                const data = json.data || {};
                for (const [k,v] of Object.entries(data)){
                    const el = document.querySelector(`[name="${k}"]`);
                    if(!el) continue;
                    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT') {
                        el.value = v ?? '';
                        el.setAttribute('readonly','readonly');
                        el.setAttribute('disabled','disabled');
                        el.classList.add('bg-gray-100');
                    }
                }
            } catch(e){}
        }

        document.addEventListener('DOMContentLoaded', async ()=>{
            @foreach($fields as $f)
                @if($f->type === 'bd_address')
                    initBDAddress(@json($f->name));
                @endif
            @endforeach
            await prefillStudentFormIfNeeded();
        });
    </script>
    @vite([])
</head>
<body class="bg-gray-50">
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold mb-2">{{ $form->title }}</h1>
        @if($form->description)
            <p class="text-muted mb-4">{{ $form->description }}</p>
        @endif

        <form method="POST" action="{{ route('forms.submit', ['slug' => $form->slug]) }}" class="space-y-5">
            @csrf
            @foreach($fields as $field)
                @if($field->type === 'section')
                    <div class="pt-6 border-t mt-6">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $field->label }}</h2>
                    </div>
                    @continue
                @endif
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $field->label }} @if($field->required)<span class="text-red-500">*</span>@endif</label>
                    @php($prefVal = isset($prefill[$field->name]) ? $prefill[$field->name] : old($field->name))
                    @if($field->type === 'text')
                        <input type="text" name="{{ $field->name }}" value="{{ $prefVal }}" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name])) readonly disabled @endif />
                    @elseif($field->type === 'email')
                        <input type="email" name="{{ $field->name }}" value="{{ $prefVal }}" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name])) readonly disabled @endif />
                    @elseif($field->type === 'textarea')
                        <textarea name="{{ $field->name }}" rows="4" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name])) readonly disabled @endif>{{ $prefVal }}</textarea>
                    @elseif($field->type === 'date')
                        <input type="date" name="{{ $field->name }}" value="{{ $prefVal }}" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name])) readonly disabled @endif />
                    @elseif($field->type === 'select')
                        <select name="{{ $field->name }}" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name])) disabled @endif>
                            <option value="">Select</option>
                            @foreach(($field->options ?? []) as $opt)
                                <option value="{{ $opt }}" @selected($prefVal == $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    @elseif($field->type === 'radio')
                        <div class="space-y-1">
                            @foreach(($field->options ?? []) as $opt)
                                <label class="inline-flex items-center space-x-2">
                                    <input type="radio" name="{{ $field->name }}" value="{{ $opt }}" @checked($prefVal == $opt) @if(!empty($lockPrefilled) && isset($prefill[$field->name])) disabled @endif />
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'checkbox')
                        <div class="space-y-1">
                            @foreach(($field->options ?? []) as $opt)
                                <label class="inline-flex items-center space-x-2">
                                    <input type="checkbox" name="{{ $field->name }}[]" value="{{ $opt }}" @checked(collect((array) $prefVal)->contains($opt)) @if(!empty($lockPrefilled) && isset($prefill[$field->name])) disabled @endif />
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'bd_address')
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <select id="{{ $field->name }}_division" name="{{ $field->name }}_division" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name.'_division'])) disabled @endif>
                                <option value="">Division</option>
                            </select>
                            <select id="{{ $field->name }}_district" name="{{ $field->name }}_district" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name.'_district'])) disabled @endif>
                                <option value="">District</option>
                            </select>
                            <select id="{{ $field->name }}_upazila" name="{{ $field->name }}_upazila" class="form-input" @if(!empty($lockPrefilled) && isset($prefill[$field->name+'_upazila'])) disabled @endif>
                                <option value="">Upazila</option>
                            </select>
                        </div>
                    @endif
                    @error($field->name)
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    @if($field->type === 'bd_address')
                        @error($field->name.'_division')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        @error($field->name+'_district')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        @error($field->name+'_upazila')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    @endif
                </div>
            @endforeach

            <div class="pt-4">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
