<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Modules\Fixcity\Actions\City\CheckCityDomainAction;
use Modules\Fixcity\Filament\Resources\CityResource;
use Modules\Fixcity\Models\City;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Webmozart\Assert\Assert;

/**
 * Scheda ente: dati del catalogo, contatti, dominio ufficiale con i suoi problemi, onboarding.
 */
class ViewCity extends XotBaseViewRecord
{
    protected static string $resource = CityResource::class;

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            'check_domain' => Action::make('check_domain')
                ->icon('heroicon-o-globe-alt')
                ->color('gray')
                ->authorize('update')
                ->action(function (): void {
                    $city = $this->getRecord();
                    Assert::isInstanceOf($city, City::class);
                    app(CheckCityDomainAction::class)->execute($city);
                    Notification::make()->success()->title(__('fixcity::city.actions.check_domain.done'))->send();
                }),
            'edit' => EditAction::make(),
        ];
    }
}
