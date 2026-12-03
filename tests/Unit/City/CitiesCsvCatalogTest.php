<?php

declare(strict_types=1);

use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Il CSV versionato e' il catalogo di produzione: completo, senza duplicati, con codici validi e solo problemi di
 * dominio che l'enum conosce. Si legge senza database.
 */

uses(TestCase::class);

/**
 * @return list<array<string, string>>
 */
function fixcityCatalogRows(): array
{
    static $rows = null;
    if ($rows !== null) {
        return $rows;
    }
    $file = new SplFileObject(dirname(__DIR__, 3).'/database/data/cities/cities.csv');
    $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::READ_AHEAD | SplFileObject::DROP_NEW_LINE);
    $file->setCsvControl(',', '"', '');
    $header = null;
    $rows = [];
    foreach ($file as $line) {
        if (! is_array($line)) {
            continue;
        }
        $cells = array_map(static fn (mixed $cell): string => is_string($cell) ? $cell : '', $line);
        if ($header === null) {
            $header = $cells;

            continue;
        }
        $rows[] = array_combine($header, $cells);
    }

    return $rows;
}

it('contains every Italian municipality once, with a 6 digit ISTAT code', function (): void {
    $italian = array_filter(fixcityCatalogRows(), static fn (array $r): bool => $r['country_code'] === 'IT');
    $codes = array_column($italian, 'official_code');

    Assert::assertGreaterThan(7800, count($codes), 'ISTAT elenca circa 7.900 Comuni');
    Assert::assertCount(count($codes), array_unique($codes));
    foreach ($codes as $code) {
        Assert::assertMatchesRegularExpression('/^\d{6}$/', $code);
    }
});

it('contains the 68 Maltese local councils MT-01..MT-68', function (): void {
    $codes = array_column(array_filter(fixcityCatalogRows(), static fn (array $r): bool => $r['country_code'] === 'MT'), 'official_code');
    sort($codes);

    Assert::assertSame(array_map(static fn (int $n): string => sprintf('MT-%02d', $n), range(1, 68)), $codes);
});

it('has unique slugs prefixed by the country', function (): void {
    $slugs = array_column(fixcityCatalogRows(), 'slug');

    Assert::assertCount(count($slugs), array_unique($slugs));
    foreach (fixcityCatalogRows() as $row) {
        Assert::assertStringStartsWith(strtolower($row['country_code']).'-', $row['slug']);
    }
});

it('only uses domain issue codes the application knows', function (): void {
    $known = array_map(static fn (CityDomainIssueEnum $c): string => $c->value, CityDomainIssueEnum::cases());
    foreach (fixcityCatalogRows() as $row) {
        foreach (array_filter(explode('|', $row['domain_issues'])) as $code) {
            Assert::assertContains($code, $known, "{$row['official_code']}: codice sconosciuto {$code}");
        }
    }
});

it('never invents a domain: a row without website has no official domain and is marked missing or not in IPA', function (): void {
    foreach (fixcityCatalogRows() as $row) {
        if ($row['website_url'] === '') {
            Assert::assertSame('', $row['official_domain'], $row['official_code']);
            Assert::assertMatchesRegularExpression('/(^|\|)(missing|not_in_ipa)(\||$)/', $row['domain_issues'], $row['official_code']);
        }
    }
});
