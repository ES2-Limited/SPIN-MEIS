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
            <form wire:submit="saveIis02" class="space-y-3 border-t border-slate-100 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input wire:model="wuaName" type="text" placeholder="WUA Name (e.g. Jakara Intake WUA 1)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <select wire:model="wuaLevel" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        <option value="Intake">Intake / Sector WUA</option>
                        <option value="Apex">Apex WUA</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c1_cac"> C1 CAC Registered</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c2_mom"> C2 MOM Signed</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c6_bank"> C6 Bank (3 sign.)</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="c7_ga_minutes"> C7 GA Minutes</label>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <input wire:model="execTotal" type="number" placeholder="Exec Total" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="execWomen" type="number" placeholder="Exec Women" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="execLiterate" type="number" placeholder="Exec Literate" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="qualifyingTrainings" type="number" placeholder="Trainings (>=5d)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="gaAttendancePct" type="number" step="0.1" placeholder="GA Attend %" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Form 10 &amp; Rollup PDO-2</button>
            </form>
        @elseif($activeForm === 'iis_04')
            <form wire:submit="saveIis04" class="space-y-3 border-t border-slate-100 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input wire:model="sectorName" type="text" placeholder="Sector / Intake" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="newHa" type="number" step="0.01" placeholder="New (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="rehabHa" type="number" step="0.01" placeholder="Rehabilitated (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <label class="flex items-center gap-2 text-xs"><input type="checkbox" wire:model="handedOver"> Handed over to farmers (counts toward PDO-3)</label>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 22 &amp; Rollup PDO-3</button>
            </form>
        @elseif($activeForm === 'iis_09')
            <form wire:submit="saveIis09" class="space-y-3 border-t border-slate-100 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input wire:model="unitWuaName" type="text" placeholder="Unit WUA Name" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="billedNgn" type="number" step="0.01" placeholder="Amount Billed (NGN)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="collectedNgn" type="number" step="0.01" placeholder="Amount Collected (NGN)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 28 &amp; Rollup IR-2.1</button>
            </form>
        @elseif($activeForm === 'iis_10')
            <form wire:submit="saveIis10" class="space-y-3 border-t border-slate-100 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input wire:model="contributionNgn" type="number" step="0.01" placeholder="O&M Contribution (NGN)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="fxRate" type="number" step="0.01" placeholder="CBN FX Rate (NGN/USD)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 10.1 &amp; Rollup IR-2.2</button>
            </form>
        @elseif($activeForm === 'iis_13')
            <form wire:submit="saveIis13" class="space-y-3 border-t border-slate-100 pt-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <input wire:model="dry1Ha" type="number" step="0.01" placeholder="1st Dry (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="dry2Ha" type="number" step="0.01" placeholder="2nd Dry (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="wetHa" type="number" step="0.01" placeholder="Wet Season (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    <input wire:model="irrigatedHa" type="number" step="0.01" placeholder="Irrigated Area (Ha)" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Save Table 26 &amp; Rollup IR-2.5</button>
            </form>
        @endif
    </div>
</div>
