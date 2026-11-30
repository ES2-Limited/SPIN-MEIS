<?php

namespace Database\Seeders;

use App\Models\Indicator;
use App\Models\IndicatorCategory;
use App\Models\IndicatorSubgroup;
use App\Models\IndicatorTarget;
use App\Models\IndicatorValue;
use Illuminate\Database\Seeder;

class ResultsFrameworkActualsAndPbcSeeder extends Seeder
{
    public function run(): void
    {
        $rfCategory = IndicatorCategory::where('slug', 'results-framework')->first();
        if (! $rfCategory) {
            return;
        }

        // 1. Seed Performance Based Conditions (PBC 1 & PBC 2) subgroup & indicators
        $pbcSubgroup = IndicatorSubgroup::updateOrCreate(
            [
                'category_id' => $rfCategory->id,
                'slug' => 'performance-based-conditions',
            ],
            [
                'name' => 'Performance Based Conditions (PBC)',
                'sort_order' => 3,
            ]
        );

        $pbcs = [
            [
                'code' => 'PBC-1',
                'name' => 'PBC 1: Safer operation of dams by dam owners and operators by practicing Dam Safety Guidelines approved and adopted by Project Steering Committee',
                'unit' => 'USD',
                'targets' => [2025 => 30000000, 2026 => 0, 2027 => 10000000, 2028 => 0, 2029 => 10000000],
            ],
            [
                'code' => 'PBC-2',
                'name' => 'PBC 2: Improved businesses and sector practices of FMP to plan for hydropower development, project modelling and financing strategies',
                'unit' => 'USD',
                'targets' => [2025 => 0, 2026 => 5000000, 2027 => 0, 2028 => 5000000, 2029 => 0],
            ],
        ];

        foreach ($pbcs as $pbc) {
            $indicator = Indicator::updateOrCreate(
                ['code' => $pbc['code']],
                [
                    'category_id' => $rfCategory->id,
                    'subgroup_id' => $pbcSubgroup->id,
                    'name' => $pbc['name'],
                    'unit' => $pbc['unit'],
                    'polarity' => 'higher_is_better',
                    'frequency' => 'Annual',
                ]
            );

            foreach ($pbc['targets'] as $year => $targetValue) {
                IndicatorTarget::updateOrCreate(
                    [
                        'indicator_id' => $indicator->id,
                        'year' => $year,
                    ],
                    ['target_value' => $targetValue]
                );
            }
        }

        // 2. Seed End Target across 2025-2029 from SPIN Updated Results Framework (15 Nov 2026)
        $endTargets = [
            'PDO-1' => 150000,
            'PDO-2' => 60,
            'PDO-3' => 1,
            'PDO-4' => 40000,
            'PDO-5' => 150000,
            'IR-1.1' => 1,
            'IR-1.2' => 15,
            'IR-1.3' => 8,
            'IR-2.1' => 60,
            'IR-2.2' => 50000,
            'IR-2.3' => 20,
            'IR-2.4' => 950000,
            'IR-2.4-F' => 475000,
            'IR-2.4-Y' => 270000,
            'IR-2.5' => 180,
            'IR-3.1' => 15,
            'IR-3.3' => 150000,
            'IR-3.3-F' => 75000,
            'IR-3.3-Y' => 45000,
            'IR-4.1' => 90,
            'IR-4.2' => 40,
        ];

        foreach ($endTargets as $code => $targetValue) {
            $indicator = Indicator::where('code', $code)->first();
            if (! $indicator) {
                continue;
            }
            foreach ([2025, 2026, 2027, 2028, 2029] as $year) {
                IndicatorTarget::updateOrCreate(
                    ['indicator_id' => $indicator->id, 'year' => $year],
                    ['target_value' => $targetValue]
                );
            }
        }

        // 3. Seed 2025 & 2026 Actuals from SPIN Updated Results Framework (15 Nov 2026)
        $actuals = [
            'PDO-1' => [2025 => 0, 2026 => 0],
            'PDO-2' => [2025 => 0, 2026 => 0],
            'PDO-3' => [2025 => 0, 2026 => 0],
            'PDO-4' => [2025 => 0, 2026 => 0],
            'PDO-5' => [2025 => 0, 2026 => 0],
            'IR-1.1' => [2025 => 0, 2026 => 0],
            'IR-1.2' => [2025 => 0, 2026 => 6],
            'IR-1.3' => [2025 => 0, 2026 => 0],
            'IR-2.1' => [2026 => 0],
            'IR-2.2' => [2026 => 0],
            'IR-2.3' => [2026 => 0],
            'IR-2.4' => [2025 => 0, 2026 => 0],
            'IR-2.4-F' => [2026 => 0],
            'IR-2.4-Y' => [2026 => 0],
            'IR-2.5' => [2025 => 0, 2026 => 0],
            'IR-3.1' => [2025 => 0, 2026 => 0],
            'IR-3.2' => [2026 => 36],
            'IR-3.3' => [2026 => 0],
            'IR-3.3-F' => [2026 => 0],
            'IR-3.3-Y' => [2026 => 0],
            'IR-4.1' => [2026 => 0],
            'IR-4.2' => [2026 => 0],
            'PBC-1' => [2025 => 0],
            'PBC-2' => [2025 => 0, 2026 => 0],
        ];

        foreach ($actuals as $code => $years) {
            $indicator = Indicator::where('code', $code)->first();
            if (! $indicator) {
                continue;
            }

            foreach ($years as $year => $value) {
                IndicatorValue::updateOrCreate(
                    [
                        'indicator_id' => $indicator->id,
                        'scheme_id' => null,
                        'owner_type' => 'national',
                        'owner_id' => null,
                        'year' => $year,
                        'quarter' => 4,
                    ],
                    [
                        'value' => $value,
                        'channel' => 'manual',
                        'source' => 'results_framework_nov_2026',
                        'status' => 'approved',
                    ]
                );
            }
        }
    }
}
