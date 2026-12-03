<?php

declare(strict_types=1);

use Modules\Fixcity\Actions\City\ImportCitiesFromFileAction;
use Modules\Fixcity\Database\Seeders\CitiesFromCsvSeeder;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Models\City;
use Modules\Fixcity\Tests\TestCase;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use PHPUnit\Framework\Assert;

use function Safe\fclose;
use function Safe\fopen;
use function Safe\fputcsv;
use function Safe\tempnam;

/*
 * Contratto di ImportCitiesFromFileAction (docs/contracts/city-catalog.md): idempotente su paese + codice,
 * non tocca l'onboarding, scarta le righe senza codice valido, accetta CSV con ',' o ';' e XLSX.
 */

uses(TestCase::class);

/**
 * @param  list<list<string>>  $rows
 */
function fixcityCityCsv(array $rows, string $delimiter = ','): string
{
    $path = tempnam(sys_get_temp_dir(), 'cities').'.csv';
    $handle = fopen($path, 'wb');
    foreach ($rows as $row) {
        fputcsv($handle, $row, $delimiter, '"', '');
    }
    fclose($handle);

    return $path;
}

/** @return list<list<string>> */
function fixcityCityCsvRows(): array
{
    return [
        ['country_code', 'official_code', 'name', 'name_local', 'region', 'province', 'province_code', 'website_url', 'pec', 'domain_issues', 'coat_of_arms_url'],
        ['IT', '999001', 'Borgo Prova', '', 'Veneto', 'Treviso', 'TV', 'https://www.comune.borgoprova.tv.it', 'protocollo@pec.borgoprova.it', 'wikidata_mismatch', 'https://commons.wikimedia.org/wiki/Special:FilePath/Prova.svg'],
        ['MT', 'MT-99', 'Test Council', 'Ħal Test', 'Northern', 'Malta', '', '', '', '', ''],
    ];
}

afterEach(function (): void {
    City::withTrashed()->whereIn('official_code', ['999001', '999002', '009999', 'MT-99'])->forceDelete();
});

it('imports Italian and Maltese rows and maps the catalogue fields', function (): void {
    $result = app(ImportCitiesFromFileAction::class)->execute(fixcityCityCsv(fixcityCityCsvRows()));

    Assert::assertSame(2, $result->created);
    Assert::assertSame(0, $result->skipped);

    $comune = City::query()->where('official_code', '999001')->firstOrFail();
    Assert::assertSame('it-borgo-prova', $comune->slug);
    Assert::assertSame('comune.borgoprova.tv.it', $comune->official_domain);
    Assert::assertSame([CityDomainIssueEnum::WikidataMismatch], $comune->domainIssues());
    Assert::assertSame('https://commons.wikimedia.org/wiki/Special:FilePath/Prova.svg', $comune->logo_url);
    Assert::assertSame('it', $comune->default_locale);
    Assert::assertFalse($comune->is_active_tenant);

    $council = City::query()->where('official_code', 'MT-99')->firstOrFail();
    Assert::assertSame('Ħal Test', $council->name_local);
    Assert::assertSame('Europe/Malta', $council->timezone);
    Assert::assertSame([CityDomainIssueEnum::Missing], $council->domainIssues());
});

it('is idempotent and never overwrites the tenant onboarding', function (): void {
    $path = fixcityCityCsv(fixcityCityCsvRows());
    app(ImportCitiesFromFileAction::class)->execute($path);
    City::query()->where('official_code', '999001')->update([
        'is_active_tenant' => true,
        'logo' => 'cities/logos/borgo.png',
        'default_locale' => 'en',
        'name' => 'Nome cambiato a mano',
    ]);

    $second = app(ImportCitiesFromFileAction::class)->execute($path);

    Assert::assertSame(0, $second->created);
    Assert::assertSame(2, $second->updated);
    Assert::assertSame(1, City::query()->where('official_code', '999001')->count());
    $comune = City::query()->where('official_code', '999001')->firstOrFail();
    Assert::assertTrue($comune->is_active_tenant);
    Assert::assertSame('cities/logos/borgo.png', $comune->logo_url);
    Assert::assertSame('en', $comune->default_locale);
    Assert::assertSame('Borgo Prova', $comune->name, 'il nome e\' un dato del catalogo: torna quello della fonte');
});

it('skips rows without an accepted country, a valid code or a name, and reports them', function (): void {
    $result = app(ImportCitiesFromFileAction::class)->execute(fixcityCityCsv([
        ['country_code', 'official_code', 'name'],
        ['FR', '75056', 'Paris'],
        ['IT', 'ABC', 'Senza codice'],
        ['MT', 'MT-1', 'Codice corto'],
        ['IT', '999002', ''],
    ]));

    Assert::assertSame(0, $result->total());
    Assert::assertSame(4, $result->skipped);
    Assert::assertStringContainsString('riga 2', $result->errors[0]);
});

it('restores the leading zeros Excel removes and reads semicolon separated files with Italian headers', function (): void {
    $result = app(ImportCitiesFromFileAction::class)->execute(fixcityCityCsv([
        ['Paese', 'Codice ISTAT', 'Comune', 'Sigla', 'Sito istituzionale'],
        ['IT', '9999', 'Paese Zeri', 'to', 'comune.paesezeri.to.it'],
    ], ';'));

    Assert::assertSame(1, $result->created);
    $comune = City::query()->where('official_code', '009999')->firstOrFail();
    Assert::assertSame('TO', $comune->province_code);
    Assert::assertSame('comune.paesezeri.to.it', $comune->official_domain);
});

it('imports an XLSX file with the same columns', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'cities').'.xlsx';
    $writer = new Writer;
    $writer->openToFile($path);
    foreach (fixcityCityCsvRows() as $row) {
        $writer->addRow(Row::fromValues($row));
    }
    $writer->close();

    $result = app(ImportCitiesFromFileAction::class)->execute($path);

    Assert::assertSame(2, $result->created);
    Assert::assertSame('Borgo Prova', City::query()->where('official_code', '999001')->value('name'));
});

it('seeds the whole versioned catalogue: every ISTAT municipality and the 68 Maltese local councils', function (): void {
    (new CitiesFromCsvSeeder)->run();

    $expected = ['IT' => 0, 'MT' => 0];
    $csv = new SplFileObject(module_path('Fixcity', CitiesFromCsvSeeder::CSV_PATH));
    $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::READ_AHEAD);
    foreach ($csv as $index => $row) {
        $country = \is_array($row) && \is_string($row[0] ?? null) ? $row[0] : '';
        if ($index > 0 && isset($expected[$country])) {
            $expected[$country]++;
        }
    }

    Assert::assertSame($expected['IT'], City::query()->where('country_code', City::COUNTRY_ITALY)->count());
    Assert::assertSame(68, City::query()->where('country_code', City::COUNTRY_MALTA)->count());
    Assert::assertSame(0, City::query()->activeTenants()->count(), 'il seed non attiva nessun tenant');
    Assert::assertSame('comune.roma.it', City::query()->where('official_code', '058091')->value('official_domain'));
})->group('slow');
