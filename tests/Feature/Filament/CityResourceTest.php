<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Modules\Fixcity\Database\Factories\CityFactory;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Filament\Resources\CityResource;
use Modules\Fixcity\Filament\Resources\CityResource\Pages\ListCities;
use Modules\Fixcity\Filament\Resources\CityResource\Pages\ViewCity;
use Modules\Fixcity\Models\City;
use Modules\Fixcity\Tests\TestCase;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

/*
 * CityResource: catalogo enti visibile solo all'amministratore, import CSV/Excel dal backoffice, verifica dominio.
 */

uses(TestCase::class);

function fixcityCityAdmin(string $role = 'admin'): User
{
    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Filament::setCurrentPanel('fixcity::admin');
    Auth::login($user);

    return $user;
}

afterEach(function (): void {
    City::withTrashed()->where('official_code', '999101')->forceDelete();
});

it('lets the administrator list the catalogue with the domain issues', function (): void {
    fixcityCityAdmin();
    $city = CityFactory::new()->withDomainIssues([CityDomainIssueEnum::TlsError])->createOne();

    Livewire::test(ListCities::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$city]);
});

it('keeps the catalogue away from PA operators of a single authority', function (): void {
    fixcityCityAdmin('operator');

    Assert::assertFalse(CityResource::canViewAny());
});

it('imports a CSV uploaded from the list page', function (): void {
    fixcityCityAdmin();
    $file = UploadedFile::fake()->createWithContent('comuni.csv', "country_code,official_code,name,province_code\nIT,999101,Borgo Caricato,TV\n");

    Livewire::test(ListCities::class)
        ->callAction('import', ['file' => $file])
        ->assertHasNoActionErrors();

    Assert::assertSame('Borgo Caricato', City::query()->where('official_code', '999101')->value('name'));
});

it('checks the official domain from the authority page', function (): void {
    fixcityCityAdmin();
    Http::fake(['*' => Http::response('down', 503)]);
    $city = CityFactory::new()->createOne();

    Livewire::test(ViewCity::class, ['record' => $city->getKey()])
        ->callAction('check_domain');

    Assert::assertSame(503, $city->refresh()->domain_http_status);
    Assert::assertSame([CityDomainIssueEnum::HttpError], $city->domainIssues());
});
