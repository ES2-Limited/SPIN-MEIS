<?php

namespace Database\Seeders;

use App\Models\Indicator;
use App\Models\IndicatorCategory;
use Illuminate\Database\Seeder;

class ImpactIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        $category = IndicatorCategory::updateOrCreate(
            ['slug' => 'impact-indicators'],
            [
                'name' => 'Impact Indicators',
                'description' => '13 proposed SPIN impact evaluation indicators across baseline (2025), midline (2027), and endline (2029).',
                'sort_order' => 6,
                'is_active' => true,
            ]
        );

        $indicators = [
            ['code' => 'IMP-01a', 'name' => 'Farmer net benefit per hectare cultivated (Rice)', 'unit' => 'Naira/Ha', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-01b', 'name' => 'Farmer net benefit per hectare cultivated (Maize)', 'unit' => 'Naira/Ha', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-01c', 'name' => 'Farmer net benefit per hectare cultivated (Tomato)', 'unit' => 'Naira/Ha', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-01d', 'name' => 'Farmer net benefit per hectare cultivated (Onion)', 'unit' => 'Naira/Ha', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-02', 'name' => 'Scheme Financial Self-sufficiency (%): Revenue from irrigation service fee / Total O&M expenditure', 'unit' => '%', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-03', 'name' => 'Total household expenditure (NGN)', 'unit' => 'Naira', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-04', 'name' => 'Ratio of healthcare expenditures to total household expenditure (%)', 'unit' => '%', 'direction' => 'lower_is_better'],
            ['code' => 'IMP-05', 'name' => 'Ratio of education expenditures to total household expenditure (%)', 'unit' => '%', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-06', 'name' => 'Ratio of food expenditures to total household expenditures (%)', 'unit' => '%', 'direction' => 'lower_is_better'],
            ['code' => 'IMP-07', 'name' => 'Farm assets (equipment) in nature and in value (NGN)', 'unit' => 'Naira', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-08', 'name' => 'Household assets (roofing, floor, etc.) in nature and in value (NGN)', 'unit' => 'Naira', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-09', 'name' => 'Ranking of key farmer/household priorities', 'unit' => 'Rank', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-10', 'name' => 'Attitudes of farmers (especially youths) towards irrigation farming relative to migration', 'unit' => 'Score', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-11', 'name' => 'Satisfaction of farmers regarding the results of the project on their living standard', 'unit' => 'Score', 'direction' => 'higher_is_better'],
            ['code' => 'IMP-12', 'name' => "Farmers' Debt service", 'unit' => '%', 'direction' => 'lower_is_better'],
            ['code' => 'IMP-13', 'name' => 'Non-farm source of Income (NGN)', 'unit' => 'Naira', 'direction' => 'higher_is_better'],
        ];

        foreach ($indicators as $i => $row) {
            Indicator::updateOrCreate(
                ['code' => $row['code']],
                [
                    'category_id' => $category->id,
                    'name' => $row['name'],
                    'unit' => $row['unit'],
                    'polarity' => $row['direction'],
                    'frequency' => 'Baseline / Midline / Endline',
                ]
            );
        }
    }
}
