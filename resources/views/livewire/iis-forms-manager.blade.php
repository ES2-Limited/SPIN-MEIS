<div class="space-y-6">
    <div class="rounded-2xl p-6 text-white bg-gradient-to-r from-teal-950 via-teal-800 to-slate-900 border border-teal-800 shadow-md">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-black/25 border border-teal-300/40 text-teal-200">◎ Structured IIS Capture</span>
        <h1 class="text-2xl font-bold tracking-tight mt-2">IIS Field Forms (02, 04, 09, 10, 13)</h1>
        <p class="text-xs text-teal-100/90 mt-1 max-w-2xl">Capture scheme-level source forms; MEIS automatically computes the indicator and rolls it up as a Draft for verification.</p>
    </div>

    @if(session('status'))
        <div class="rounded-xl bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 text-sm font-medium">{{ session('status') }}</div>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach(['iis_02' => 'IIS 02 · WUA Functionality', 'iis_04' => 'IIS 04 · Irrigated Area', 'iis_09' => 'IIS 09 · Fee Recovery', 'iis_10' => 'IIS 10 · O&M Contributions', 'iis_13' => 'IIS 13 · Cropping Intensity'] as $key => $label)
            <button type="button" wire:click="selectForm('{{ $key }}')" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $activeForm === $key ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                {{ $label }}
            </button>
        @endforeach
        @foreach($categories as $cat)
            @php $catKey = 'cat_' . $cat->slug; @endphp
            <button type="button" wire:click="selectForm('{{ $catKey }}')" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $activeForm === $catKey ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Irrigation Scheme</label>
                <select wire:model="schemeId" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    @foreach($schemes as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ strtoupper($s->delivery_model) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Reporting Year</label>
                <select wire:model="year" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    @foreach([2025, 2026, 2027, 2028, 2029] as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if($activeForm === 'iis_02')
            <form wire:submit="saveIis02" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>IIS 02 — Form 10 (WUA Functionality Assessment):</strong> Captures the 9 PAD/IIS criteria (CAC registration, MOM devolution, ≥20% women on executive, ≥2 trainings ≥5 days, ≥50% literate, 3-signatory bank account, GA minutes, GA attendance &gt;80% Intake / &gt;70% Apex, and Apex audit). Auto-calculates functionality and rolls up to <strong>PDO-2</strong>.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">WUA Name</label>
                        <input wire:model="wuaName" type="text" placeholder="e.g. Jakara Intake WUA 1" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">WUA Level</label>
                        <select wire:model="wuaLevel" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            <option value="Intake">Intake / Sector WUA (8 criteria)</option>
                            <option value="Apex">Apex WUA (9 criteria incl. Audit)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c1_cac"> C1: CAC Registered</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c2_mom"> C2: MOM Devolution Signed</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c6_bank"> C6: Bank Account (3 sign.)</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c7_ga_minutes"> C7: GA Minutes (last 12m)</label>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Exec Total</label>
                        <input wire:model="execTotal" type="number" placeholder="e.g. 9" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Exec Women (≥20%)</label>
                        <input wire:model="execWomen" type="number" placeholder="e.g. 2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Exec Literate (≥50%)</label>
                        <input wire:model="execLiterate" type="number" placeholder="e.g. 6" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Trainings (≥5d, ≥2)</label>
                        <input wire:model="qualifyingTrainings" type="number" placeholder="e.g. 2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">GA Attendance %</label>
                        <input wire:model="gaAttendancePct" type="number" step="0.1" placeholder=">80% / >70%" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Form 10 &amp; Rollup PDO-2</button>
            </form>
        @elseif($activeForm === 'iis_04')
            <form wire:submit="saveIis04" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>IIS 04 — Table 22 (Irrigated &amp; Drainage Area):</strong> Captures net hectares of new/converted and rehabilitated irrigation/drainage services per sector/intake. Only handed-over hectares count toward <strong>PDO-3</strong>.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sector / Intake</label>
                        <input wire:model="sectorName" type="text" placeholder="e.g. Sector 1" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">New / Converted (Ha)</label>
                        <input wire:model="newHa" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rehabilitated (Ha)</label>
                        <input wire:model="rehabHa" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs"><input type="checkbox" wire:model="handedOver"> Handed over to farmers (FMWRS approved — counts toward PDO-3)</label>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 22 &amp; Rollup PDO-3</button>
            </form>
        @elseif($activeForm === 'iis_09')
            <form wire:submit="saveIis09" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>IIS 09 — Table 28 (Irrigation Fee Recovery):</strong> Captures total amount billed and collected (NGN) per Unit WUA on a fiscal-year cash basis. Auto-calculates recovery rate % and rolls up to <strong>IR-2.1</strong>.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Unit WUA Name</label>
                        <input wire:model="unitWuaName" type="text" placeholder="e.g. Jakara U-14" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Amount Billed (NGN)</label>
                        <input wire:model="billedNgn" type="number" step="0.01" placeholder="e.g. 1840000" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Amount Collected (NGN)</label>
                        <input wire:model="collectedNgn" type="number" step="0.01" placeholder="e.g. 1512000" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 28 &amp; Rollup IR-2.1</button>
            </form>
        @elseif($activeForm === 'iis_10')
            <form wire:submit="saveIis10" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>IIS 10 — Table 10.1 (WUA/Farmer O&amp;M Contributions):</strong> Captures monetary O&amp;M contributions in NGN and converts to USD using the CBN official rate on the transaction date. Rolls up to <strong>IR-2.2</strong>.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">O&amp;M Contribution (NGN)</label>
                        <input wire:model="contributionNgn" type="number" step="0.01" placeholder="e.g. 1904500" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CBN FX Rate (NGN per USD)</label>
                        <input wire:model="fxRate" type="number" step="0.01" placeholder="e.g. 1500" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 10.1 &amp; Rollup IR-2.2</button>
            </form>
        @elseif($activeForm === 'iis_13')
            <form wire:submit="saveIis13" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>IIS 13 — Table 26 (Cropping Intensity):</strong> Captures harvested area across all cropping seasons (1st Dry, 2nd Dry, Wet) and physical irrigated area. Computes <code>(A+B+C)/D × 100</code> and rolls up to <strong>IR-2.5</strong>.
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">1st Dry Harvested (Ha)</label>
                        <input wire:model="dry1Ha" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">2nd Dry Harvested (Ha)</label>
                        <input wire:model="dry2Ha" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Wet Season Harvested (Ha)</label>
                        <input wire:model="wetHa" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Physical Irrigated Area (Ha)</label>
                        <input wire:model="irrigatedHa" type="number" step="0.01" placeholder="> 0" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 26 &amp; Rollup IR-2.5</button>
            </form>
        @elseif(str_starts_with($activeForm, 'cat_'))
            <form wire:submit="saveOtherPad" class="space-y-4 border-t border-slate-100 pt-4">
                <div class="rounded-lg bg-teal-50 border border-teal-100 p-3 text-xs text-teal-900">
                    <strong>{{ $activeCategory?->name ?? 'Category' }} Indicators:</strong> Capture scheme-level values for indicators in this category.
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Indicator</label>
                        <select wire:model="otherIndicatorId" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="">Select indicator...</option>
                            @foreach($indicators as $ind)
                                <option value="{{ $ind->id }}">{{ $ind->code }} — {{ \Illuminate\Support\Str::limit($ind->name, 70) }} ({{ $ind->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Quarter</label>
                        <select wire:model="otherQuarter" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="1">Q1</option>
                            <option value="2">Q2</option>
                            <option value="3">Q3</option>
                            <option value="4">Q4</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Reported Value</label>
                        <input wire:model="otherValue" type="number" step="0.01" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Notes / Source Reference (Optional)</label>
                    <input wire:model="otherNotes" type="text" placeholder="e.g. Q4 M&E field verification report" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Indicator Entry</button>
            </form>
        @endif
    </div>
</div>
