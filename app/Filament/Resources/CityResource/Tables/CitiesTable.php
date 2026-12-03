<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Modules\Fixcity\Actions\City\CheckCityDomainAction;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Filament\Resources\CityResource;
use Modules\Fixcity\Models\City;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Elenco enti: stemma, nome, provincia, dominio ufficiale con i problemi rilevati, stato tenant.
 *
 * Etichette in lang/<locale>/city.php (LangServiceProvider, mai ->label() qui).
 *
 * @see ../../../../../docs/contracts/city-catalog.md
 */
class CitiesTable extends XotBaseResourceTable
{
    /** Oltre questa soglia la verifica dei domini va in coda invece che nella richiesta. */
    public const int SYNC_CHECK_LIMIT = 10;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'logo_url' => ImageColumn::make('logo_url')->imageHeight(32)->checkFileExistence(false),
            'name' => TextColumn::make('name')
                ->searchable(['name', 'name_local', 'official_code', 'ipa_code'])
                ->sortable()
                ->description(static fn (City $record): ?string => $record->name_local),
            'country_code' => TextColumn::make('country_code')->badge()->sortable(),
            'province_code' => TextColumn::make('province_code')->sortable()->placeholder('-'),
            'region' => TextColumn::make('region')->sortable()->toggleable(),
            'official_code' => TextColumn::make('official_code')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'official_domain' => TextColumn::make('official_domain')
                ->searchable()
                ->placeholder('-')
                ->url(static fn (City $record): ?string => $record->website_url, shouldOpenInNewTab: true),
            'domain_issues' => TextColumn::make('domain_issues')
                ->badge()
                ->state(static fn (City $record): array => $record->domainIssues())
                ->separator(','),
            'domain_checked_at' => TextColumn::make('domain_checked_at')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'pec' => TextColumn::make('pec')->copyable()->toggleable(isToggledHiddenByDefault: true),
            'is_active_tenant' => IconColumn::make('is_active_tenant')->boolean()->sortable(),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'country_code' => SelectFilter::make('country_code')
                ->options(array_combine(City::COUNTRIES, City::COUNTRIES)),
            'region' => SelectFilter::make('region')
                ->options(static fn (): array => City::query()->whereNotNull('region')->distinct()->orderBy('region')->pluck('region', 'region')->all())
                ->searchable(),
            'is_active_tenant' => TernaryFilter::make('is_active_tenant'),
            'has_domain_issues' => TernaryFilter::make('has_domain_issues')
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('domain_issues')->where('domain_issues', '!=', '[]'),
                    false: static fn (Builder $query): Builder => $query->where(static fn (Builder $q): Builder => $q->whereNull('domain_issues')->orWhere('domain_issues', '[]')),
                ),
            'domain_issue' => SelectFilter::make('domain_issue')
                ->options(CityDomainIssueEnum::class)
                ->query(static fn (Builder $query, array $data): Builder => \is_string($data['value'] ?? null) && $data['value'] !== ''
                    ? $query->whereJsonContains('domain_issues', $data['value'])
                    : $query),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'check_domain' => Action::make('check_domain')
                ->icon('heroicon-o-globe-alt')
                ->iconButton()
                ->authorize('update')
                ->action(static function (City $record): void {
                    app(CheckCityDomainAction::class)->execute($record);
                    Notification::make()->success()->title(__('fixcity::city.actions.check_domain.done'))->send();
                }),
            ...parent::getTableActions(),
        ];
    }

    /**
     * @return array<int|string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'check_domains' => BulkAction::make('check_domains')
                ->icon('heroicon-o-globe-alt')
                ->authorize(static fn (): bool => CityResource::canCreate())
                ->deselectRecordsAfterCompletion()
                ->action(static function (Collection $records): void {
                    $queued = $records->count() > self::SYNC_CHECK_LIMIT;
                    foreach ($records as $city) {
                        if (! $city instanceof City) {
                            continue;
                        }
                        $queued
                            ? app(CheckCityDomainAction::class)->onQueue()->execute($city)
                            : app(CheckCityDomainAction::class)->execute($city);
                    }
                    Notification::make()->success()
                        ->title(__($queued ? 'fixcity::city.actions.check_domains.queued' : 'fixcity::city.actions.check_domain.done', ['count' => $records->count()]))
                        ->send();
                }),
            'delete' => DeleteBulkAction::make()->requiresConfirmation(),
        ];
    }
}
