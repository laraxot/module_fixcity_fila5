<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Models\City;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Form dell'ente: identita' (codici ufficiali), contatti, dominio, immagini, onboarding del tenant.
 *
 * Etichette in lang/<locale>/city.php.
 *
 * @see ../../../../../docs/contracts/city-catalog.md
 */
class CityForm extends XotBaseResourceForm
{
    /**
     * @return array<string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'identity' => Section::make('identity')->columns(3)->schema([
                Select::make('country_code')->options(array_combine(City::COUNTRIES, City::COUNTRIES))->required(),
                TextInput::make('official_code')->required()->maxLength(16),
                TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord: true),
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('name_local')->maxLength(255),
                TextInput::make('name_en')->maxLength(255),
                TextInput::make('region')->maxLength(255),
                TextInput::make('province')->maxLength(255),
                TextInput::make('province_code')->maxLength(4),
                TextInput::make('cadastral_code')->maxLength(8),
                TextInput::make('ipa_code')->maxLength(32),
                TextInput::make('tax_code')->maxLength(16),
                TextInput::make('population')->numeric()->minValue(0),
                TextInput::make('latitude')->numeric()->minValue(-90)->maxValue(90),
                TextInput::make('longitude')->numeric()->minValue(-180)->maxValue(180),
            ]),
            'contacts' => Section::make('contacts')->columns(3)->schema([
                TextInput::make('head_title')->maxLength(255),
                TextInput::make('head_name')->maxLength(255),
                TextInput::make('address')->maxLength(255),
                TextInput::make('postal_code')->maxLength(10),
                TextInput::make('email')->email()->maxLength(255),
                TextInput::make('pec')->email()->maxLength(255),
                TextInput::make('phone')->tel()->maxLength(40),
            ]),
            'domain' => Section::make('domain')->columns(2)->schema([
                TextInput::make('website_url')->url()->maxLength(500),
                TextInput::make('official_domain')->maxLength(255),
                CheckboxList::make('domain_issues')->options(CityDomainIssueEnum::class)->columns(3)->columnSpanFull(),
            ]),
            'branding' => Section::make('branding')->columns(2)->schema([
                FileUpload::make('logo')->image()->disk('public')->directory('cities/logos'),
                TextInput::make('coat_of_arms_url')->url()->maxLength(500),
                TextInput::make('flag_url')->url()->maxLength(500),
                TextInput::make('wikipedia_url')->url()->maxLength(500),
                KeyValue::make('social_links')->columnSpanFull(),
            ]),
            'tenant' => Section::make('tenant')->columns(3)->schema([
                Toggle::make('is_active_tenant'),
                Select::make('default_locale')->options(['it' => 'it', 'en' => 'en', 'mt' => 'mt', 'de' => 'de', 'es' => 'es']),
                Select::make('timezone')->options(['Europe/Rome' => 'Europe/Rome', 'Europe/Malta' => 'Europe/Malta']),
            ]),
        ];
    }
}
