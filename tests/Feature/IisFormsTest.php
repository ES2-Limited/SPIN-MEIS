<?php

use App\Livewire\IisFormsManager;
use App\Models\Indicator;
use App\Models\IndicatorValue;
use App\Models\Scheme;
use App\Services\IndicatorCatalogueImporter;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(IndicatorCatalogueImporter::class)->import();
    $this->seed(MasterDataSeeder::class);
});

test('iis forms page renders and rolls up iis 13 cropping intensity to IR-2.5', function () {
    $this->get('/iis-forms')->assertOk()->assertSee('IIS Field Forms');

    $scheme = Scheme::firstOrFail();

    Livewire::test(IisFormsManager::class)
        ->set('schemeId', $scheme->id)
        ->set('year', 2025)
        ->set('dry1Ha', 100)
        ->set('dry2Ha', 50)
        ->set('wetHa', 100)
        ->set('irrigatedHa', 200)
        ->call('saveIis13');

    $ir25 = Indicator::where('code', 'IR-2.5')->firstOrFail();
    $val = IndicatorValue::withoutGlobalScopes()
        ->where('indicator_id', $ir25->id)
        ->where('scheme_id', $scheme->id)
        ->first();

    expect($val)->not->toBeNull();
    expect((float) $val->value)->toBe(125.0);
});
