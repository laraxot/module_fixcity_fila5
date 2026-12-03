<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Modules\Fixcity\Actions\City\CheckCityDomainAction;
use Modules\Fixcity\Database\Factories\CityFactory;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Contratto di CheckCityDomainAction: una richiesta, nessuna rete vera nei test (Http::fake), sostituisce solo i
 * problemi "live" e lascia quelli delle fonti; registra status, URL finale e data.
 */

uses(TestCase::class);

it('records a healthy domain and keeps the issues that come from the sources', function (): void {
    Http::fake(['*' => Http::response('ok', 200)]);
    $city = CityFactory::new()->withDomainIssues([CityDomainIssueEnum::WikidataMismatch, CityDomainIssueEnum::Timeout])->createOne();

    app(CheckCityDomainAction::class)->execute($city);

    $city->refresh();
    Assert::assertSame([CityDomainIssueEnum::WikidataMismatch], $city->domainIssues());
    Assert::assertSame(200, $city->domain_http_status);
    Assert::assertNotNull($city->domain_checked_at);
    Http::assertSentCount(1);
});

it('marks an HTTP error answer as a blocking issue', function (): void {
    Http::fake(['*' => Http::response('not found', 404)]);
    $city = CityFactory::new()->createOne();

    app(CheckCityDomainAction::class)->execute($city);

    Assert::assertSame([CityDomainIssueEnum::HttpError], $city->refresh()->domainIssues());
    Assert::assertTrue($city->hasBlockingDomainIssue());
});

it('classifies network failures from the cURL message', function (string $message, CityDomainIssueEnum $expected): void {
    Http::fake(static fn () => throw new ConnectionException($message));
    $city = CityFactory::new()->createOne();

    app(CheckCityDomainAction::class)->execute($city);

    Assert::assertSame([$expected], $city->refresh()->domainIssues());
    Assert::assertNull($city->domain_http_status);
})->with([
    'dns' => ['cURL error 6: Could not resolve host: comune.inesistente.it', CityDomainIssueEnum::DnsUnresolved],
    'tls' => ['cURL error 60: SSL certificate problem: certificate has expired', CityDomainIssueEnum::TlsError],
    'timeout' => ['cURL error 28: Operation timed out after 12001 milliseconds', CityDomainIssueEnum::Timeout],
    'refused' => ['cURL error 7: Failed to connect to host port 443: Connection refused', CityDomainIssueEnum::ConnectionError],
]);

it('checks over HTTPS even when the source declares http://', function (): void {
    Http::fake(['*' => Http::response('ok', 200)]);
    $city = CityFactory::new()->createOne(['website_url' => 'http://www.comune.esempio.tv.it']);

    app(CheckCityDomainAction::class)->execute($city);

    Http::assertSent(static fn (Request $request): bool => str_starts_with($request->url(), 'https://www.comune.esempio.tv.it'));
});

it('does nothing on the network when the authority has no website', function (): void {
    Http::fake();
    $city = CityFactory::new()->withDomainIssues([CityDomainIssueEnum::Missing])->createOne(['website_url' => null, 'official_domain' => null]);

    app(CheckCityDomainAction::class)->execute($city);

    Http::assertNothingSent();
    Assert::assertSame([CityDomainIssueEnum::Missing], $city->refresh()->domainIssues());
});
