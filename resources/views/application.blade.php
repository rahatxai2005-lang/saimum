@extends('layout')

@section('title', __('application.heading'))

@section('content')
<div class="bg-gradient-to-r from-saimum-orange/10 via-saimum-dark/5 to-transparent">
    <div class="container mx-auto px-4 py-10">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-3 text-saimum-dark">{{ __('application.heading') }}</h1>
            <p class="text-gray-600">{{ __('application.subheading') }}</p>
            <div class="mt-5 flex items-center justify-center gap-3 flex-wrap">
                @if(!empty($workshopForm))
                    @php($open = $workshopForm->isWithinWindow())
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm {{ $open ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas {{ $open ? 'fa-check-circle' : 'fa-clock' }}"></i>
                        {{ $open ? 'Open now' : 'Closed/Upcoming' }}
                    </span>
                    @if($workshopForm->starts_at || $workshopForm->ends_at)
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $workshopForm->starts_at ? $workshopForm->starts_at->format('M j, Y g:i A') : '—' }} → {{ $workshopForm->ends_at ? $workshopForm->ends_at->format('M j, Y g:i A') : '—' }}
                        </span>
                    @endif
                @else
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm bg-amber-100 text-amber-800">
                        <i class="fas fa-info-circle"></i>
                        {{ __('application.coming') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
    </div>

<div class="container mx-auto px-4 pb-10 -mt-6">
    <div class="max-w-4xl mx-auto">

        @if(!empty($workshopForm))
        <!-- Workshop Application (Dynamic Form) -->
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 mb-10 border border-gray-100">
            <div class="mb-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-900">{{ $workshopForm->title }}</h2>
                        @if($workshopForm->description)
                            <p class="text-gray-600 mt-1">{{ $workshopForm->description }}</p>
                        @endif
                    </div>
                    @php($open = $workshopForm->isWithinWindow())
                    <span class="mt-1 inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm {{ $open ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas {{ $open ? 'fa-check-circle' : 'fa-clock' }}"></i>
                        {{ $open ? 'Open now' : 'Closed/Upcoming' }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('forms.submit', ['slug' => $workshopForm->slug]) }}" class="space-y-5">
                @csrf
                @foreach($workshopFields as $field)
                    @if($field->type === 'section')
                        <div class="pt-6 border-t mt-6">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $field->label }}</h3>
                        </div>
                        @continue
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $field->label }} @if($field->required)<span class="text-red-500">*</span>@endif</label>
                        @if($field->type === 'text')
                            <input type="text" name="{{ $field->name }}" value="{{ old($field->name) }}" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2" />
                        @elseif($field->type === 'email')
                            <input type="email" name="{{ $field->name }}" value="{{ old($field->name) }}" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2" />
                        @elseif($field->type === 'textarea')
                            <textarea name="{{ $field->name }}" rows="4" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2">{{ old($field->name) }}</textarea>
                        @elseif($field->type === 'date')
                            <input type="date" name="{{ $field->name }}" value="{{ old($field->name) }}" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2" />
                        @elseif($field->type === 'select')
                            <select name="{{ $field->name }}" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2">
                                <option value="">Select</option>
                                @foreach(($field->options ?? []) as $opt)
                                    <option value="{{ $opt }}" @selected(old($field->name) == $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        @elseif($field->type === 'radio')
                            <div class="space-y-1">
                                @foreach(($field->options ?? []) as $opt)
                                    <label class="inline-flex items-center space-x-2">
                                        <input type="radio" name="{{ $field->name }}" value="{{ $opt }}" @checked(old($field->name) == $opt) />
                                        <span>{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($field->type === 'checkbox')
                            <div class="space-y-1">
                                @foreach(($field->options ?? []) as $opt)
                                    <label class="inline-flex items-center space-x-2">
                                        <input type="checkbox" name="{{ $field->name }}[]" value="{{ $opt }}" @checked(collect(old($field->name))->contains($opt)) />
                                        <span>{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($field->type === 'bd_address')
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <select id="{{ $field->name }}_division" name="{{ $field->name }}_division" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">Division</option>
                                </select>
                                <select id="{{ $field->name }}_district" name="{{ $field->name }}_district" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">District</option>
                                </select>
                                <select id="{{ $field->name }}_upazila" name="{{ $field->name }}_upazila" class="form-input w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">Upazila</option>
                                </select>
                            </div>
                        @endif
                        @error($field->name)
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        @if($field->type === 'bd_address')
                            @error($field->name.'_division')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            @error($field->name.'_district')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            @error($field->name.'_upazila')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        @endif
                    </div>
                @endforeach

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="btn btn-primary bg-saimum-orange text-white hover:opacity-90 px-6 py-2.5 rounded-lg shadow-sm">
                        <i class="fas fa-paper-plane mr-2"></i>{{ __('application.submit_application') }}
                    </button>
                </div>
            </form>
        </div>

        @else
        <!-- No Workshop Form available -->
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 mb-10 border border-gray-100">
            <div class="flex items-start gap-4">
                <div class="shrink-0 mt-1 w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center">
                    <i class="fas fa-info"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('application.heading') }}</h3>
                    <p class="text-gray-600 mt-1">{{ __('application.coming') }}</p>
                </div>
            </div>
        </div>

        @endif

        <script>
            // Load full Bangladesh locations in Bangla for dynamic Workshop form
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
                items.forEach(item=>{ const o=document.createElement('option'); o.value=getValue(item); o.textContent=getLabel(item); select.appendChild(o); });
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
                            const labelled = [];
                            labelled.push({ id: 'lbl-dncc', label: true, bn_name: '— ঢাকা উত্তর সিটি কর্পোরেশন —' });
                            dncc.forEach(u => { if (!existingIds.has(String(u.id))) labelled.push(u); });
                            labelled.push({ id: 'lbl-dscc', label: true, bn_name: '— ঢাকা দক্ষিণ সিটি কর্পোরেশন —' });
                            dscc.forEach(u => { if (!existingIds.has(String(u.id))) labelled.push(u); });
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
            document.addEventListener('DOMContentLoaded', ()=>{
                @php($bdAddressFieldNames = collect($workshopFields ?? [])->filter(function($it){ return isset($it->type) && $it->type === 'bd_address'; })->pluck('name')->values())
                const bdFields = @json($bdAddressFieldNames);
                bdFields.forEach(n => initBDAddress(n));
            });
        </script>

        
    </div>
</div>
@endsection