<?php

declare(strict_types=1);

use Modules\Fixcity\Database\Factories\CityFactory;
use Modules\Fixcity\Models\City;
use Modules\Fixcity\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('builds Italian municipalities with real-shaped codes and an inactive tenant', function (): void {
    foreach (range(1, 3) as $_) {
        $city = CityFactory::new()->createOne();
        Assert::assertMatchesRegularExpression('/^\d{6}$/', $city->official_code);
        Assert::assertMatchesRegularExpression('/^comune\.[a-z0-9]+\.[a-z]{2}\.it$/', (string) $city->official_domain);
        Assert::assertStringStartsWith('it-', $city->slug);
        Assert::assertFalse($city->is_active_tenant);
        Assert::assertSame([], $city->domainIssues());
    }
});

it('builds Maltese local councils and active tenants on demand', function (): void {
    $council = CityFactory::new()->malta()->activeTenant()->createOne();

    Assert::assertSame(City::COUNTRY_MALTA, $council->country_code);
    Assert::assertMatchesRegularExpression('/^MT-\d{2}$/', $council->official_code);
    Assert::assertStringEndsWith('.gov.mt', (string) $council->official_domain);
    Assert::assertTrue($council->is_active_tenant);
    Assert::assertSame(1, City::query()->activeTenants()->whereKey($council->getKey())->count());
});
