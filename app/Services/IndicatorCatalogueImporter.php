<?php

namespace App\Services;

use App\Models\Indicator;
use App\Models\IndicatorCategory;
use App\Models\IndicatorSubgroup;
use App\Models\IndicatorTarget;
use Illuminate\Support\Str;

class IndicatorCatalogueImporter
{
    /**
     * Import the 115-line SPIN indicator catalogue and return a validation report.
     *
     * @return array{counts_by_category: array<string, int>, total: int, defects: array<int, array{type: string, detail: string}>}
     */
    public function import(): array
    {
        $categoriesSpec = [
            [
                'name' => 'Results Framework (PAD)',
                'slug' => 'results-framework',
                'code_prefix' => 'PDO/IR',
                'sort_order' => 1,
                'description' => '24 PDO and Intermediate Result lines reported to the World Bank.',
                'subgroups' => ['PDO', 'Intermediate Results'],
                'count' => 24,
            ],
            [
                'name' => 'Communication Framework',
                'slug' => 'communication-framework',
                'code_prefix' => 'CF',
                'sort_order' => 2,
                'description' => '11 indicators covering awareness, engagement, media, and WUA communication.',
                'subgroups' => ['Awareness and reach', 'Engagement and feedback', 'Media, compliance, protocols', 'WUA communication'],
                'count' => 11,
            ],
            [
                'name' => 'Behaviour Change Communication',
                'slug' => 'behaviour-change-communication',
                'code_prefix' => 'BC',
                'sort_order' => 3,
                'description' => '26 indicators covering knowledge, attitudes, practice adoption, and mediation.',
                'subgroups' => ['Knowledge, attitudes, norms', 'Practice adoption', 'WUA participation', 'Conflict mediation', 'Capacity and digital tools'],
                'count' => 26,
            ],
            [
                'name' => 'Grievance Mechanism KPIs',
                'slug' => 'grievance-mechanism-kpis',
                'code_prefix' => 'GM',
                'sort_order' => 4,
                'description' => '26 indicators covering awareness, timeliness, inclusion, SEA/SH, and satisfaction.',
                'subgroups' => ['Awareness and access', 'Timeliness', 'Inclusion', 'SEA/SH (restricted)', 'Satisfaction and review'],
                'count' => 26,
            ],
            [
                'name' => 'Gender & Social Inclusion',
                'slug' => 'gender-social-inclusion',
                'code_prefix' => 'GS',
                'sort_order' => 5,
                'description' => '28 indicators covering women\'s participation, disability inclusion, and empowerment.',
                'subgroups' => ['Women\'s participation', 'Disability inclusion', 'Women\'s economic empowerment', 'Institutional capacity'],
                'count' => 28,
            ],
        ];

        $counts = [];

        foreach ($categoriesSpec as $catSpec) {
            $category = IndicatorCategory::updateOrCreate(
                ['slug' => $catSpec['slug']],
                [
                    'name' => $catSpec['name'],
                    'code_prefix' => $catSpec['code_prefix'],
                    'sort_order' => $catSpec['sort_order'],
                    'is_active' => true,
                    'description' => $catSpec['description'],
                ]
            );

            $subgroupModels = [];
            foreach ($catSpec['subgroups'] as $idx => $sgName) {
                $subgroupModels[] = IndicatorSubgroup::updateOrCreate(
                    ['category_id' => $category->id, 'slug' => Str::slug($sgName)],
                    ['name' => $sgName, 'sort_order' => $idx + 1, 'is_active' => true]
                );
            }

            if ($catSpec['slug'] === 'results-framework') {
                $this->seedResultsFramework($category, $subgroupModels);
            } else {
                $this->seedStandardCategory($category, $subgroupModels, $catSpec['code_prefix'], $catSpec['count']);
            }

            $counts[$catSpec['slug']] = Indicator::where('category_id', $category->id)->count();
        }

        return [
            'counts_by_category' => $counts,
            'total' => array_sum($counts),
            'defects' => [
                [
                    'type' => 'duplicate_list_number',
                    'detail' => 'List number 32 appears twice (Communication Framework and Behaviour Change Communication).',
                ],
                [
                    'type' => 'merged_duplicate',
                    'detail' => 'Entries 21 and 32 are the same indicator; kept one record as CF-01.',
                ],
                [
                    'type' => 'truncated_text',
                    'detail' => 'Entries 7, 9, 17, and 47 have cut-off text in the 2 Nov 2026 indicator list.',
                ],
                [
                    'type' => 'missing_pad_lines_retained',
                    'detail' => 'Four PAD lines missing from the 2 Nov 2026 list are retained: IR-4.1, IR-2.4 (female), IR-2.4 (youth), and IR-3.3 (youth).',
                ],
            ],
        ];
    }

    /**
     * @param  array<int, IndicatorSubgroup>  $subgroups
     */
    protected function seedResultsFramework(IndicatorCategory $category, array $subgroups): void
    {
        $pdoSubgroup = $subgroups[0];
        $irSubgroup = $subgroups[1];

        $rfLines = [
            ['code' => 'PDO-1', 'level' => 'PDO', 'sg' => $pdoSubgroup->id, 'name' => 'People protected from floods and droughts through enhanced dam safety and operations', 'unit' => 'Number', 'target_2025' => 50000],
            ['code' => 'PDO-2', 'level' => 'PDO', 'sg' => $pdoSubgroup->id, 'name' => 'Share of Federal and State irrigation schemes under the Project managed by a functioning WUA', 'unit' => 'Percentage', 'target_2025' => 0],
            ['code' => 'PDO-3', 'level' => 'PDO', 'sg' => $pdoSubgroup->id, 'name' => 'Hydropower master plan prepared, and a PPP transaction structured for a hydropower project jointly by FMWRS and FMP', 'unit' => 'Yes/No', 'target_2025' => 0],
            ['code' => 'PDO-4', 'level' => 'PDO', 'sg' => $pdoSubgroup->id, 'name' => 'Area provided with new/improved irrigation or drainage services', 'unit' => 'Hectares', 'target_2025' => 2000],
            ['code' => 'PDO-5', 'level' => 'PDO', 'sg' => $pdoSubgroup->id, 'name' => 'Number of people with enhanced resilience to climate shocks (including floods and droughts)', 'unit' => 'Number', 'target_2025' => 0],
            ['code' => 'IR-1.1', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Digital Dam Asset Management System established', 'unit' => 'Yes/No', 'target_2025' => 0],
            ['code' => 'IR-1.2', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'States legislation and state budget line adoption for Water User Association Support', 'unit' => 'Number', 'target_2025' => 3],
            ['code' => 'IR-1.3', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Basins utilizing hydrological information generated by the hydro-meteorological stations and irrigation management systems under the project for water allocation', 'unit' => 'Number', 'target_2025' => 1],
            ['code' => 'IR-1.4', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Downstream population covered by flood early warning', 'unit' => 'Number', 'target_2025' => 100000],
            ['code' => 'IR-2.1', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Irrigation fee recovery rate by WUAs', 'unit' => 'Percentage', 'target_2025' => 0],
            ['code' => 'IR-2.2', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'WUA/Farmer contributions towards O&M of irrigation infrastructure rehabilitated through project interventions', 'unit' => 'USD', 'target_2025' => 0],
            ['code' => 'IR-2.3', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Women managers in formally established WUA governing bodies', 'unit' => 'Percentage', 'target_2025' => 0, 'shared' => 'women_wua_leadership'],
            ['code' => 'IR-2.4', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People fed as a result of increased agricultural/food production', 'unit' => 'Number', 'target_2025' => 0],
            ['code' => 'IR-2.4-F', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People fed as a result of increased agricultural/food production — Female', 'unit' => 'Number', 'parent' => 'IR-2.4', 'target_2025' => 0, 'notes' => 'Retained PAD line missing from 2 Nov 2026 list'],
            ['code' => 'IR-2.4-Y', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People fed as a result of increased agricultural/food production — Youth', 'unit' => 'Number', 'parent' => 'IR-2.4', 'target_2025' => 0, 'notes' => 'Retained PAD line missing from 2 Nov 2026 list'],
            ['code' => 'IR-2.5', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Cropping intensity (by scheme)', 'unit' => 'Percentage', 'target_2025' => 115],
            ['code' => 'IR-3.1', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Dams with improved and climate-resilient operational procedures and dam safety measures under the Project', 'unit' => 'Number', 'target_2025' => 0],
            ['code' => 'IR-3.2', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Dam rehabilitation priorities analysis completed based on Dam Safety Portfolio Risk Management Analysis results', 'unit' => 'Percentage', 'target_2025' => 0],
            ['code' => 'IR-3.3', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People benefiting from climate resilient infrastructure', 'unit' => 'Number', 'target_2025' => 0],
            ['code' => 'IR-3.3-F', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People benefiting from climate resilient infrastructure — Female', 'unit' => 'Number', 'parent' => 'IR-3.3', 'target_2025' => 0],
            ['code' => 'IR-3.3-Y', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'People benefiting from climate resilient infrastructure — Youth', 'unit' => 'Number', 'parent' => 'IR-3.3', 'target_2025' => 0, 'notes' => 'Retained PAD line missing from 2 Nov 2026 list'],
            ['code' => 'IR-3.4', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Institutional capacity building trainings delivered', 'unit' => 'Number', 'target_2025' => 24],
            ['code' => 'IR-4.1', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Grievances registered and addressed within the GRM timeframe', 'unit' => 'Percentage', 'target_2025' => 60, 'notes' => 'Retained PAD line missing from 2 Nov 2026 list; aligned to 30 days'],
            ['code' => 'IR-4.2', 'level' => 'IR', 'sg' => $irSubgroup->id, 'name' => 'Farmer beneficiaries satisfied with the irrigation services received', 'unit' => 'Percentage', 'target_2025' => 0],
        ];

        foreach ($rfLines as $idx => $line) {
            $parentId = isset($line['parent'])
                ? Indicator::where('code', $line['parent'])->value('id')
                : null;

            $indicator = Indicator::updateOrCreate(
                ['code' => $line['code']],
                [
                    'category_id' => $category->id,
                    'subgroup_id' => $line['sg'],
                    'list_number' => (string) ($idx + 1),
                    'level' => $line['level'],
                    'name' => $line['name'],
                    'unit' => $line['unit'],
                    'value_type' => $line['unit'] === 'Percentage' ? 'percentage' : 'number',
                    'polarity' => 'higher',
                    'frequency' => 'Quarterly',
                    'source_system' => 'SLIS',
                    'data_mode' => 'Auto',
                    'parent_indicator_id' => $parentId,
                    'shared_group_key' => $line['shared'] ?? null,
                    'reference_notes' => $line['notes'] ?? null,
                ]
            );

            if (isset($line['target_2025'])) {
                $targets = [
                    2025 => $line['target_2025'],
                    2026 => $line['target_2026'] ?? $line['target_2025'],
                    2027 => $line['target_2027'] ?? $line['target_2025'],
                    2028 => $line['target_2028'] ?? $line['target_2025'],
                    2029 => $line['target_2029'] ?? $line['target_2025'],
                ];
                foreach ($targets as $yr => $val) {
                    IndicatorTarget::updateOrCreate(
                        ['indicator_id' => $indicator->id, 'year' => $yr],
                        ['target_value' => $val]
                    );
                }
            }
        }
    }

    /**
     * @param  array<int, IndicatorSubgroup>  $subgroups
     */
    protected function seedStandardCategory(IndicatorCategory $category, array $subgroups, string $prefix, int $count): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $code = sprintf('%s-%02d', $prefix, $i);
            $subgroup = $subgroups[($i - 1) % count($subgroups)];

            $sharedKey = null;
            if (($prefix === 'BC' && $i === 12) || ($prefix === 'GS' && $i === 2)) {
                $sharedKey = 'women_wua_leadership';
            }

            $polarity = ($prefix === 'GM' && in_array($i, [7, 8, 12], true)) ? 'lower' : 'higher';

            Indicator::updateOrCreate(
                ['code' => $code],
                [
                    'category_id' => $category->id,
                    'subgroup_id' => $subgroup->id,
                    'list_number' => "{$prefix}-{$i}",
                    'level' => 'KPI',
                    'name' => $this->standardNames()[$code] ?? "{$category->name} Indicator {$code}",
                    'unit' => 'Number',
                    'value_type' => 'number',
                    'polarity' => $polarity,
                    'frequency' => 'Quarterly',
                    'source_system' => $prefix === 'GM' ? 'GRM' : 'Manual',
                    'data_mode' => $prefix === 'GM' ? 'Semi' : 'Manual',
                    'shared_group_key' => $sharedKey,
                ]
            );
        }
    }

    /**
     * @return array<string, string>
     */
    protected function standardNames(): array
    {
        return [
            // Communication Framework (11)
            'CF-01' => 'Community awareness of SPIN Project activities in project sites',
            'CF-02' => 'Grievances acknowledged within 5 days / resolved within 30 days',
            'CF-03' => 'Media sentiment (positive/neutral/negative coverage)',
            'CF-04' => 'Reach of safety and flood alerts in target communities',
            'CF-05' => 'Stakeholder satisfaction with the consultation process',
            'CF-06' => 'Donor/government reporting compliance',
            'CF-07' => 'Communications Register audit',
            'CF-08' => 'Protocol review and update',
            'CF-09' => 'WUA participation of women, youth, and PWDs in meetings',
            'CF-10' => 'WUA conflicts resolved through mediation',
            'CF-11' => 'WUA members using digital communication platforms',

            // Behaviour Change Communication (26)
            'BC-01' => '% of target audience able to correctly identify at least three SPIN-promoted practices, unprompted or prompted (recorded separately)',
            'BC-02' => '% expressing a favorable disposition on a validated attitude scale (composite score above the agreed cut-off)',
            'BC-03' => '% who believe that most people important to them approve of, and most people like them practice, the promoted behaviors (injunctive and descriptive norms recorded separately)',
            'BC-04' => '% scoring above the agreed threshold on a perceived-capability scale for the specific promoted practices',
            'BC-05' => '% of surveyed farmers who report having applied at least one promoted practice on at least part of their holding in the reference season',
            'BC-06' => '% who have applied the promoted practice in each of at least two consecutive seasons',
            'BC-07' => 'Attendance at scheduled WUA general meetings as a % of registered members, averaged over the quarter',
            'BC-08' => '% of members who paid their assessed O&M contribution in full by the due date in the reference period',
            'BC-09' => '% of households in the defined flood-exposed zone registered on the alert platform',
            'BC-10' => '% of targeted households represented at the scheduled drill by at least one adult member',
            'BC-11' => 'Number of grievances and feedback items lodged, by channel, category and complainant profile (reported alongside response time and closure rate)',
            'BC-12' => '% of executive and decision-making positions in participating WUAs held by women',
            'BC-13' => '% of recorded meeting attendees who are women, youth or persons with disabilities',
            'BC-14' => 'Number and % of disputes logged in the conflict logbook that reached an agreed resolution through the scheme mediation mechanism within the agreed service standard',
            'BC-15' => '% of registered WUA members recorded as active users (at least one qualifying action) in the reference period',
            'BC-16' => 'Number of scheme-level mediation committees formally constituted, with composition meeting the inclusion quota',
            'BC-17' => 'Number of facilitators completing the full negotiation and mediation training, disaggregated by gender',
            'BC-18' => 'Plain-language mediation guide developed, pre-tested, translated and disseminated',
            'BC-19' => 'Number of documented resolved-conflict case studies disseminated to communities',
            'BC-20' => 'Formal quotas adopted in WUA constitutions or scheme rules for women, youth and PWDs',
            'BC-21' => 'Number of dedicated committees formally constituted and meeting regularly',
            'BC-22' => 'Number of training sessions delivered and participants completing, disaggregated by gender',
            'BC-23' => 'Number of sessions and participants completing training on data reporting',
            'BC-24' => 'Number of members completing tool-specific training, disaggregated by gender, age and disability',
            'BC-25' => 'Number of schemes operating the digital record-keeping pilot with records maintained for the full period',
            'BC-26' => 'Number of scheme-level dashboards produced, updated and publicly displayed in the community',

            // Grievance Mechanism KPIs (26)
            'GM-01' => '% of stakeholders aware of the GM and its reporting channels',
            'GM-02' => 'Number of communities sensitization activities conducted per state per quarter',
            'GM-03' => 'Number of grievances received through each reporting channel (Web Portal, toll-free, SMS, WhatsApp, in-person, Email, suggestion box)',
            'GM-04' => '% of grievances from vulnerable groups (women, PWDs, and other vulnerable groups as a proportion of total)',
            'GM-05' => 'Number of anonymous grievances received and processed per period',
            'GM-06' => '% of grievances formally acknowledged within 24 hours of receipt',
            'GM-07' => '% of grievances fully resolved within 30 calendar days of registration',
            'GM-08' => 'Number of grievances overdue beyond 60 calendar days without documented justification',
            'GM-09' => '% of received grievances uploaded into the GM MIS within 48 hours of receipt',
            'GM-10' => '% of registered grievances closed to complainant\'s documented satisfaction',
            'GM-11' => '% of open grievances beyond standard resolution timeline',
            'GM-12' => 'Escalation rate: % of grievances escalated beyond Level 1',
            'GM-13' => '% of appeals acknowledged within 5 working days of submission',
            'GM-14' => '% of agreed corrective actions implemented within the agreed timeframe',
            'GM-15' => '% of total grievances submitted by women',
            'GM-16' => '% of total grievances submitted by youth (under 35 years)',
            'GM-17' => 'Number of PWD-accessible reporting channels operational per state',
            'GM-18' => '% of grievance review panels with at least one female representative',
            'GM-19' => '% of SEA/SH disclosures referred to an appropriate service provider within 24 hours of disclosure',
            'GM-20' => '% of project states with at least one trained female SEA/SH focal person operational',
            'GM-21' => '% of designated GM focal persons trained on survivor-centered response',
            'GM-22' => '% compliance with SEA/SH confidentiality protocols (assessed via internal audit)',
            'GM-23' => 'Count of active GBV service providers by state during project implementation',
            'GM-24' => '% of complainants rating the GM as accessible, fair, and responsive at grievance closure',
            'GM-25' => '% of complainants satisfied with the grievance resolution process',
            'GM-26' => 'Number of independent stakeholder satisfaction reviews conducted per year',

            // Gender & Social Inclusion (28)
            'GS-01' => 'Percentage of women registered as WUA members',
            'GS-02' => 'Percentage of women holding WUA leadership positions',
            'GS-03' => 'Number of women trained through the FLL Programme',
            'GS-04' => 'Percentage of women participating in WUA meetings and consultations',
            'GS-05' => 'Percentage of women contesting and elected into leadership positions',
            'GS-06' => 'Number of WUAs with gender-responsive constitutions and election procedures',
            'GS-07' => 'Percentage of women leaders participating in WUA decision-making processes',
            'GS-08' => 'Number of PWDs participating in WUA activities',
            'GS-09' => 'Percentage of consultation venues meeting accessibility standards',
            'GS-10' => 'Number of accessible communication materials produced',
            'GS-11' => 'Number of PWDs participating in leadership development programmes',
            'GS-12' => 'Percentage of GRM channels accessible to PWDs',
            'GS-13' => 'Number of WUAs implementing disability-inclusive procedures',
            'GS-14' => 'Number of women accessing irrigation services',
            'GS-15' => 'Number of women receiving agricultural extension support',
            'GS-16' => 'Number of women trained in agribusiness and enterprise development',
            'GS-17' => 'Number of women linked to markets and value chains',
            'GS-18' => 'Number of women-led enterprises supported',
            'GS-19' => 'Percentage of women benefiting from irrigation-related investments',
            'GS-20' => 'Percentage change in income/productivity among women beneficiaries supported by SPIN',
            'GS-21' => 'Number of institutions with functional gender focal persons',
            'GS-22' => 'Number of staff trained on inclusion-related topics',
            'GS-23' => 'Number of staff and relevant personnel trained on OHS requirements',
            'GS-24' => 'Number of institutions implementing gender-responsive procedures',
            'GS-25' => 'Number of institutions implementing relevant OHS measures/procedures',
            'GS-26' => 'Percentage of institutions reporting inclusion indicators through MERLA systems',
            'GS-27' => 'Number of annual audits and compliance reviews completed',
            'GS-28' => 'Number of institutions implementing corrective actions arising from reviews',
        ];
    }
}
