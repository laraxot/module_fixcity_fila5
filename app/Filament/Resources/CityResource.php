<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources;

use Modules\Fixcity\Filament\Resources\CityResource\Pages\CreateCity;
use Modules\Fixcity\Filament\Resources\CityResource\Pages\EditCity;
use Modules\Fixcity\Filament\Resources\CityResource\Pages\ListCities;
use Modules\Fixcity\Filament\Resources\CityResource\Pages\ViewCity;
use Modules\Fixcity\Models\City;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Catalogo degli enti (Comuni IT, Local Councils MT) che possono diventare tenant: import da CSV/Excel,
 * verifica del dominio ufficiale, onboarding.
 *
 * @see ../../../docs/adr/0006-cities-catalog-and-tenant.md
 */
class CityResource extends XotBaseResource
{
    protected static ?string $model = City::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getPages(): array
    {
        return [
            'index' => ListCities::route('/'),
            'create' => CreateCity::route('/create'),
            'view' => ViewCity::route('/{record}'),
            'edit' => EditCity::route('/{record}/edit'),
        ];
    }

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'name_local', 'official_code', 'official_domain', 'ipa_code'];
    }
}
