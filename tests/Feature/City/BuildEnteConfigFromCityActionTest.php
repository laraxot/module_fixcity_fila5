<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Fixcity\Actions\City\BuildEnteConfigFromCityAction;
use Modules\Fixcity\Database\Factories\CityFactory;
use Modules\Fixcity\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_put_contents;
use function Safe\tempnam;

/*
 * ente.php precompilato dal catalogo: stessa forma della config del tenant, nessun valore inventato.
 */

uses(TestCase::class);

it('maps an Italian municipality onto the tenant ente config', function (): void {
    $city = CityFactory::new()->makeOne([
        'name' => 'Borgo Prova',
        'region' => 'Veneto',
        'province_code' => 'TV',
        'address' => 'Piazza Municipio 1',
        'postal_code' => '31100',
        'pec' => 'protocollo@pec.borgoprova.it',
        'tax_code' => '00123456789',
        'social_links' => ['facebook' => 'www.facebook.com/borgoprova', 'twitter' => 'non-un-url'],
    ]);

    $ente = app(BuildEnteConfigFromCityAction::class)->execute($city);

    $template = require base_path('config/local/fixcity/ente.php');
    Assert::assertIsArray($template);
    Assert::assertSame(array_keys($template), array_keys($ente));
    Assert::assertSame('Comune di Borgo Prova', $ente['name']);
    Assert::assertSame('Regione Veneto', $ente['region_name']);
    Assert::assertSame("Piazza Municipio 1\n31100 Borgo Prova (TV)", $ente['address']);
    Assert::assertSame('protocollo@pec.borgoprova.it', $ente['pec']);
    Assert::assertSame([['network' => 'facebook', 'url' => 'https://www.facebook.com/borgoprova']], $ente['social']);
    foreach (['region_url', 'hours', 'toll_free', 'dpo_name', 'dpo_email', 'ticket_reports_email', 'vat'] as $owned) {
        Assert::assertSame('', $ente[$owned], "{$owned} lo compila l'ente");
    }
});

it('names a Maltese local council in English and leaves the Italian region empty', function (): void {
    $council = CityFactory::new()->malta()->makeOne(['name_en' => 'Valletta', 'address' => null]);

    $ente = app(BuildEnteConfigFromCityAction::class)->execute($council);

    Assert::assertSame('Valletta Local Council', $ente['name']);
    Assert::assertSame('', $ente['region_name']);
    Assert::assertSame('', $ente['address']);
});

it('prints a valid ente.php from the console', function (): void {
    $city = CityFactory::new()->createOne(['name' => 'Borgo Console']);

    $exit = Artisan::call('fixcity:city-ente-config', ['country' => 'it', 'code' => $city->official_code]);
    $php = Artisan::output();

    Assert::assertSame(0, $exit);
    $path = tempnam(sys_get_temp_dir(), 'ente').'.php';
    file_put_contents($path, $php);
    $config = require $path;
    Assert::assertIsArray($config);
    Assert::assertSame('Comune di Borgo Console', $config['name']);
});

it('fails clearly when the authority is not in the catalogue', function (): void {
    Assert::assertSame(1, Artisan::call('fixcity:city-ente-config', ['country' => 'IT', 'code' => '000000']));
});
