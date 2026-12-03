<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Fixcity\Models\City;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda ente in sola lettura: chi e', come contattarlo, stato del dominio ufficiale, fonti.
 *
 * @see ../../../../../docs/contracts/city-catalog.md
 */
class CityInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'identity' => Section::make('identity')->columns(4)->schema([
                ImageEntry::make('logo_url')->imageHeight(96)->checkFileExistence(false),
                TextEntry::make('name'),
                TextEntry::make('name_local')->placeholder('-'),
                TextEntry::make('country_code')->badge(),
                TextEntry::make('official_code'),
                TextEntry::make('region')->placeholder('-'),
                TextEntry::make('province')->placeholder('-'),
                TextEntry::make('cadastral_code')->placeholder('-'),
                TextEntry::make('ipa_code')->placeholder('-'),
                TextEntry::make('tax_code')->placeholder('-'),
                TextEntry::make('population')->numeric()->placeholder('-'),
            ]),
            'contacts' => Section::make('contacts')->columns(3)->schema([
                TextEntry::make('head_name')->placeholder('-')
                    ->helperText(static fn (City $record): ?string => $record->head_title),
                TextEntry::make('address')->placeholder('-')
                    ->helperText(static fn (City $record): ?string => $record->postal_code),
                TextEntry::make('email')->copyable()->placeholder('-'),
                TextEntry::make('pec')->copyable()->placeholder('-'),
                TextEntry::make('phone')->placeholder('-'),
            ]),
            'domain' => Section::make('domain')->columns(3)->schema([
                TextEntry::make('official_domain')->placeholder('-')
                    ->url(static fn (City $record): ?string => $record->website_url, shouldOpenInNewTab: true),
                TextEntry::make('domain_issues')->badge()
                    ->state(static fn (City $record): array => $record->domainIssues())
                    ->placeholder('-'),
                TextEntry::make('domain_http_status')->placeholder('-'),
                TextEntry::make('domain_final_url')->placeholder('-'),
                TextEntry::make('domain_checked_at')->dateTime()->placeholder('-'),
            ]),
            'tenant' => Section::make('tenant')->columns(4)->schema([
                IconEntry::make('is_active_tenant')->boolean(),
                TextEntry::make('default_locale')->placeholder('-'),
                TextEntry::make('timezone')->placeholder('-'),
                TextEntry::make('source')->placeholder('-')
                    ->helperText(static fn (City $record): ?string => $record->source_date?->toDateString()),
            ]),
        ];
    }
}
