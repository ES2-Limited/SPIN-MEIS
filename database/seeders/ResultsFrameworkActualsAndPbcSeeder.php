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

        // 2. Seed exact 2025-2029 Plan targets from SPIN Updated Results Framework (15 Nov 2026)
        $planTargets = [
            'PDO-1' => [2025 => 0, 2026 => 2000, 2027 => 50000, 2028 => 100000, 2029 => 150000],
            'PDO-2' => [2025 => 0, 2026 => 10, 2027 => 20, 2028 => 40, 2029 => 60],
            'PDO-3' => [2025 => 0, 2026 => 0, 2027 => 0, 2028 => 0, 2029 => 1],
            'PDO-4' => [2025 => 2000, 2026 => 5000, 2027 => 10000, 2028 => 20000, 2029 => 40000],
            'PDO-5' => [2025 => 0, 2026 => 20000, 2027 => 50000, 2028 => 100000, 2029 => 150000],
            'IR-1.1' => [2025 => 0, 2026 => 1, 2027 => 1, 2028 => 1, 2029 => 1],
            'IR-1.2' => [2025 => 3, 2026 => 7, 2027 => 10, 2028 => 12, 2029 => 15],
            'IR-1.3' => [2025 => 1, 2026 => 3, 2027 => 5, 2028 => 7, 2029 => 8],
            'IR-2.1' => [2025 => 0, 2026 => 10, 2027 => 20, 2028 => 40, 2029 => 60],
            'IR-2.2' => [2025 => 0, 2026 => 10000, 2027 => 30000, 2028 => 40000, 2029 => 50000],
            'IR-2.3' => [2025 => 0, 2026 => 5, 2027 => 10, 2028 => 15, 2029 => 20],
            'IR-2.4' => [2025 => 0, 2026 => 200000, 2027 => 500000, 2028 => 700000, 2029 => 950000],
            'IR-2.4-F' => [2025 => 0, 2026 => 100000, 2027 => 250000, 2028 => 350000, 2029 => 475000],
            'IR-2.4-Y' => [2025 => 0, 2026 => 60000, 2027 => 150000, 2028 => 210000, 2029 => 270000],
            'IR-2.5' => [2025 => 115, 2026 => 130, 2027 => 150, 2028 => 170, 2029 => 180],
            'IR-3.1' => [2025 => 0, 2026 => 2, 2027 => 5, 2028 => 10, 2029 => 15],
            'IR-3.3' => [2025 => 0, 2026 => 20000, 2027 => 50000, 2028 => 100000, 2029 => 150000],
            'IR-3.3-F' => [2025 => 0, 2026 => 10000, 2027 => 25000, 2028 => 50000, 2029 => 75000],
            'IR-3.3-Y' => [2025 => 0, 2026 => 6000, 2027 => 15000, 2028 => 30000, 2029 => 45000],
            'IR-4.1' => [2025 => 60, 2026 => 70, 2027 => 80, 2028 => 90, 2029 => 90],
            'IR-4.2' => [2025 => 0, 2026 => 10, 2027 => 20, 2028 => 30, 2029 => 40],
        ];

        foreach ($planTargets as $code => $years) {
            $indicator = Indicator::where('code', $code)->first();
            if (! $indicator) {
                continue;
            }
            foreach ($years as $year => $targetValue) {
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
