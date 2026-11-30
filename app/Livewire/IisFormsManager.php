<?php

namespace App\Livewire;

use App\Models\Indicator;
use App\Models\IndicatorCategory;
use App\Models\IndicatorValue;
use App\Models\RegisterEntry;
use App\Models\Scheme;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class IisFormsManager extends Component
{
    #[Url]
    public string $activeForm = 'iis_02';

    public ?int $schemeId = null;

    public int $year = 2025;

    // IIS 02 (Form 10)
    public string $wuaName = '';

    public string $wuaLevel = 'Intake';

    public bool $c1_cac = false;

    public bool $c2_mom = false;

    public int $execTotal = 0;

    public int $execWomen = 0;

    public int $execLiterate = 0;

    public int $qualifyingTrainings = 0;

    public bool $c6_bank = false;

    public bool $c7_ga_minutes = false;

    public float $gaAttendancePct = 0;

    public bool $c9_audit = false;

    // IIS 04 (Table 22)
    public string $sectorName = '';

    public float $newHa = 0;

    public float $rehabHa = 0;

    public bool $handedOver = false;

    // IIS 09 (Table 28)
    public string $unitWuaName = '';

    public float $billedNgn = 0;

    public float $collectedNgn = 0;

    // IIS 10 (Table 10.1)
    public float $contributionNgn = 0;

    // Other PAD Indicators
    public ?int $otherIndicatorId = null;

    public float $otherValue = 0;

    public int $otherQuarter = 4;

    public string $otherNotes = '';

    public float $fxRate = 1500;

    // IIS 13 (Table 26)
    public float $dry1Ha = 0;

    public float $dry2Ha = 0;

    public float $wetHa = 0;

    public float $irrigatedHa = 0;

    // Other PAD Indicators (Pattern A-D)
    public string $otherIndicatorCode = 'PDO-1';

    public function mount(): void
    {
        $this->schemeId = Scheme::query()->value('id');
    }

    public function selectForm(string $form): void
    {
        $this->activeForm = $form;
    }

    public function saveIis02(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'year' => ['required', 'integer', 'min:2025', 'max:2035'],
            'wuaName' => ['required', 'string', 'max:255'],
        ]);

        $womenPct = $this->execTotal > 0 ? ($this->execWomen / $this->execTotal) * 100 : 0;
        $litPct = $this->execTotal > 0 ? ($this->execLiterate / $this->execTotal) * 100 : 0;
        $gaThreshold = $this->wuaLevel === 'Apex' ? 70 : 80;

        $criteria = [
            $this->c1_cac,
            $this->c2_mom,
            $womenPct >= 20,
            $this->qualifyingTrainings >= 2,
            $litPct >= 50,
            $this->c6_bank,
            $this->c7_ga_minutes,
            $this->gaAttendancePct > $gaThreshold,
        ];
        if ($this->wuaLevel === 'Apex') {
            $criteria[] = $this->c9_audit;
        }

        $met = count(array_filter($criteria));
        $functional = $met === count($criteria);

        $this->storeAndRollup('iis_02', 'PDO-2', $this->wuaName, [
            'wua_level' => $this->wuaLevel,
            'criteria_met' => $met,
            'criteria_total' => count($criteria),
            'functional' => $functional,
        ], $functional ? 100.0 : 0.0);

        $this->reset(['wuaName']);
        session()->flash('status', "Saved IIS 02 (Form 10): {$met}/".count($criteria).' criteria met.');
    }

    public function saveIis04(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'sectorName' => ['required', 'string', 'max:255'],
        ]);

        $totalHa = $this->newHa + $this->rehabHa;
        $this->storeAndRollup('iis_04', 'PDO-3', $this->sectorName, [
            'new_ha' => $this->newHa,
            'rehab_ha' => $this->rehabHa,
            'total_ha' => $totalHa,
            'handed_over' => $this->handedOver,
        ], $this->handedOver ? $totalHa : 0.0);

        $this->reset(['sectorName', 'newHa', 'rehabHa', 'handedOver']);
        session()->flash('status', "Saved IIS 04 (Table 22): {$totalHa} ha.");
    }

    public function saveIis09(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'unitWuaName' => ['required', 'string', 'max:255'],
            'billedNgn' => ['required', 'numeric', 'min:0'],
            'collectedNgn' => ['required', 'numeric', 'min:0'],
        ]);

        $rate = $this->billedNgn > 0 ? round(($this->collectedNgn / $this->billedNgn) * 100, 1) : 0.0;
        $this->storeAndRollup('iis_09', 'IR-2.1', $this->unitWuaName, [
            'billed_ngn' => $this->billedNgn,
            'collected_ngn' => $this->collectedNgn,
            'recovery_rate_pct' => $rate,
        ], $rate);

        $this->reset(['unitWuaName', 'billedNgn', 'collectedNgn']);
        session()->flash('status', "Saved IIS 09 (Table 28): {$rate}% recovery rate.");
    }

    public function saveIis10(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'contributionNgn' => ['required', 'numeric', 'min:0'],
            'fxRate' => ['required', 'numeric', 'gt:0'],
        ]);

        $usd = round($this->contributionNgn / $this->fxRate, 2);
        $this->storeAndRollup('iis_10', 'IR-2.2', "O&M Contribution ({$this->year})", [
            'amount_ngn' => $this->contributionNgn,
            'fx_rate' => $this->fxRate,
            'amount_usd' => $usd,
        ], $usd);

        $this->reset(['contributionNgn']);
        session()->flash('status', "Saved IIS 10 (Table 10.1): \${$usd} USD.");
    }

    public function saveIis13(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'irrigatedHa' => ['required', 'numeric', 'gt:0'],
        ]);

        $harvested = $this->dry1Ha + $this->dry2Ha + $this->wetHa;
        $ci = round(($harvested / $this->irrigatedHa) * 100, 1);

        $this->storeAndRollup('iis_13', 'IR-2.5', "Cropping Intensity ({$this->year})", [
            'dry_1_ha' => $this->dry1Ha,
            'dry_2_ha' => $this->dry2Ha,
            'wet_ha' => $this->wetHa,
            'irrigated_ha' => $this->irrigatedHa,
            'cropping_intensity_pct' => $ci,
        ], $ci);

        $this->reset(['dry1Ha', 'dry2Ha', 'wetHa', 'irrigatedHa']);
        session()->flash('status', "Saved IIS 13 (Table 26): {$ci}% cropping intensity.");
    }

    public function saveOtherPad(): void
    {
        $this->validate([
            'schemeId' => ['required', 'exists:schemes,id'],
            'year' => ['required', 'integer', 'min:2024', 'max:2031'],
            'otherIndicatorId' => ['required', 'exists:indicators,id'],
            'otherValue' => ['required', 'numeric', 'min:0'],
            'otherQuarter' => ['required', 'integer', 'min:1', 'max:4'],
        ]);

        $indicator = Indicator::findOrFail($this->otherIndicatorId);

        $this->storeAndRollup(
            'other_pad',
            $indicator->code,
            "{$indicator->code}: {$this->otherValue} {$indicator->unit}",
            [
                'indicator_code' => $indicator->code,
                'indicator_name' => $indicator->name,
                'quarter' => $this->otherQuarter,
                'value' => $this->otherValue,
                'notes' => $this->otherNotes,
            ],
            $this->otherValue,
        );

        $this->reset(['otherValue', 'otherNotes']);
        session()->flash('status', "Saved {$indicator->code} ({$this->year} Q{$this->otherQuarter}).");
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function storeAndRollup(string $registerType, string $indicatorCode, string $title, array $payload, float $rollupValue): void
    {
        $scheme = Scheme::findOrFail($this->schemeId);
        $user = Auth::user();

        RegisterEntry::create([
            'register_type' => $registerType,
            'owner_type' => $scheme->owner_type,
            'owner_id' => $scheme->owner_id,
            'activity_date' => now()->toDateString(),
            'title' => "{$scheme->name} — {$title}",
            'payload' => ['scheme_id' => $scheme->id, 'year' => $this->year, ...$payload],
            'status' => 'draft',
            'created_by' => $user?->id,
        ]);

        $indicator = Indicator::where('code', $indicatorCode)->first();
        if ($indicator) {
            IndicatorValue::updateOrCreate(
                [
                    'indicator_id' => $indicator->id,
                    'scheme_id' => $scheme->id,
                    'owner_type' => $scheme->owner_type,
                    'owner_id' => $scheme->owner_id,
                    'year' => $this->year,
                    'quarter' => 4,
                ],
                [
                    'value' => $rollupValue,
                    'channel' => 'manual',
                    'source' => $registerType,
                    'status' => 'draft',
                ]
            );
        }
    }

    public function render(): View
    {
        $categories = IndicatorCategory::orderBy('sort_order')->get();
        $activeCategorySlug = str_starts_with($this->activeForm, 'cat_') ? substr($this->activeForm, 4) : null;
        $indicatorsQuery = Indicator::orderBy('code');
        if ($activeCategorySlug) {
            $indicatorsQuery->whereHas('category', fn ($q) => $q->where('slug', $activeCategorySlug));
        }

        return view('livewire.iis-forms-manager', [
            'schemes' => Scheme::orderBy('name')->get(),
            'categories' => $categories,
            'activeCategory' => $activeCategorySlug ? $categories->firstWhere('slug', $activeCategorySlug) : null,
            'indicators' => $indicatorsQuery->get(),
            'entries' => RegisterEntry::where('register_type', $this->activeForm)->latest('id')->limit(20)->get(),
        ])->layout('components.layouts.app', ['title' => 'IIS Field Forms']);
    }
}
