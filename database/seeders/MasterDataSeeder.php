<?php

namespace Database\Seeders;

use App\Models\Rbda;
use App\Models\Scheme;
use App\Models\State;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $rbdas = [
            'UBRBDA' => 'Upper Benue RBDA',
            'LBRBDA' => 'Lower Benue RBDA',
            'CBDA' => 'Chad Basin Development Authority',
            'AIRBDA' => 'Anambra-Imo RBDA',
            'BORBDA' => 'Benin-Owena RBDA',
            'LNRBDA' => 'Lower Niger RBDA',
            'UNRBDA' => 'Upper Niger RBDA',
            'CRBDA' => 'Cross River Basin Development Authority',
            'HJRBDA' => 'Hadejia-Jama\'are RBDA',
            'SRRBDA' => 'Sokoto-Rima RBDA',
        ];

        $rbdaIds = [];
        foreach ($rbdas as $code => $name) {
            $rbdaIds[$code] = Rbda::firstOrCreate(['code' => $code], ['name' => $name])->id;
        }

        $schemes = [
            // Model 1 Schemes (11)
            ['code' => 'M1-GERIO', 'name' => 'Gerio Irrigation Scheme', 'state' => 'Adamawa', 'state_code' => 'AD', 'rbda' => 'UBRBDA', 'model' => 'model_1'],
            ['code' => 'M1-GALALA', 'name' => 'Galala Irrigation Scheme', 'state' => 'Bauchi', 'state_code' => 'BA', 'rbda' => 'UBRBDA', 'model' => 'model_1'],
            ['code' => 'M1-KATSINA-ALA', 'name' => 'Katsina-Ala Irrigation Scheme', 'state' => 'Benue', 'state_code' => 'BE', 'rbda' => 'LBRBDA', 'model' => 'model_1'],
            ['code' => 'M1-ALAU', 'name' => 'Alau Irrigation Scheme', 'state' => 'Borno', 'state_code' => 'BO', 'rbda' => 'CBDA', 'model' => 'model_1'],
            ['code' => 'M1-NDIEZE', 'name' => 'Ndieze Irrigation Scheme', 'state' => 'Ebonyi', 'state_code' => 'EB', 'rbda' => 'AIRBDA', 'model' => 'model_1'],
            ['code' => 'M1-OGBESE', 'name' => 'Ogbese Irrigation Scheme', 'state' => 'Ekiti', 'state_code' => 'EK', 'rbda' => 'BORBDA', 'model' => 'model_1'],
            ['code' => 'M1-ADA-RICE', 'name' => 'Ada Rice Irrigation Scheme', 'state' => 'Enugu', 'state_code' => 'EN', 'rbda' => 'AIRBDA', 'model' => 'model_1'],
            ['code' => 'M1-KAMPE-OMI', 'name' => 'Kampe-Omi Irrigation Scheme', 'state' => 'Kogi', 'state_code' => 'KO', 'rbda' => 'LNRBDA', 'model' => 'model_1'],
            ['code' => 'M1-DUKU-LADE', 'name' => 'Duku Lade Irrigation Scheme', 'state' => 'Kwara', 'state_code' => 'KW', 'rbda' => 'LNRBDA', 'model' => 'model_1'],
            ['code' => 'M1-DOMA', 'name' => 'Doma Irrigation Scheme', 'state' => 'Nasarawa', 'state_code' => 'NA', 'rbda' => 'LBRBDA', 'model' => 'model_1'],
            ['code' => 'M1-LONGKAT', 'name' => 'Longkat Irrigation Scheme', 'state' => 'Plateau', 'state_code' => 'PL', 'rbda' => 'LBRBDA', 'model' => 'model_1'],

            // Model 2 Schemes (12)
            ['code' => 'M2-BANSARA', 'name' => 'Bansara Irrigation Scheme', 'state' => 'Cross River', 'state_code' => 'CR', 'rbda' => 'CRBDA', 'model' => 'model_2'],
            ['code' => 'M2-BALANGA', 'name' => 'Balanga Irrigation Scheme', 'state' => 'Gombe', 'state_code' => 'GO', 'rbda' => 'UBRBDA', 'model' => 'model_2'],
            ['code' => 'M2-WARWADE', 'name' => 'Warwade Irrigation Scheme', 'state' => 'Jigawa', 'state_code' => 'JI', 'rbda' => 'HJRBDA', 'model' => 'model_2'],
            ['code' => 'M2-KANGIMI', 'name' => 'Kangimi Irrigation Scheme', 'state' => 'Kaduna', 'state_code' => 'KD', 'rbda' => 'UNRBDA', 'model' => 'model_2'],
            ['code' => 'M2-JAKARA', 'name' => 'Jakara Irrigation Scheme', 'state' => 'Kano', 'state_code' => 'KN', 'rbda' => 'HJRBDA', 'model' => 'model_2'],
            ['code' => 'M2-DANJA', 'name' => 'Danja Irrigation Scheme', 'state' => 'Kebbi', 'state_code' => 'KE', 'rbda' => 'SRRBDA', 'model' => 'model_2'],
            ['code' => 'M2-BKEBBI', 'name' => 'B/Kebbi Irrigation Scheme', 'state' => 'Kebbi', 'state_code' => 'KE', 'rbda' => 'SRRBDA', 'model' => 'model_2'],
            ['code' => 'M2-RABBAH', 'name' => 'Rabbah Irrigation Scheme', 'state' => 'Niger', 'state_code' => 'NI', 'rbda' => 'UNRBDA', 'model' => 'model_2'],
            ['code' => 'M2-KWARE', 'name' => 'Kware Irrigation Scheme', 'state' => 'Sokoto', 'state_code' => 'SO', 'rbda' => 'SRRBDA', 'model' => 'model_2'],
            ['code' => 'M2-LAU', 'name' => 'Lau Irrigation Scheme', 'state' => 'Taraba', 'state_code' => 'TA', 'rbda' => 'UBRBDA', 'model' => 'model_2'],
            ['code' => 'M2-NGURU', 'name' => 'Nguru Irrigation Scheme', 'state' => 'Yobe', 'state_code' => 'YO', 'rbda' => 'CBDA', 'model' => 'model_2'],
            ['code' => 'M2-NATU', 'name' => 'Natu Irrigation Scheme', 'state' => 'Zamfara', 'state_code' => 'ZA', 'rbda' => 'SRRBDA', 'model' => 'model_2'],
        ];

        foreach ($schemes as $s) {
            $state = State::firstOrCreate(['code' => $s['state_code']], ['name' => $s['state']]);

            Scheme::updateOrCreate(
                ['code' => $s['code']],
                [
                    'name' => $s['name'],
                    'state_id' => $state->id,
                    'rbda_id' => $rbdaIds[$s['rbda']],
                    'delivery_model' => $s['model'],
                ]
            );
        }
    }
}
