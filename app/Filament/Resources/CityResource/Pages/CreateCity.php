<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Pages;

use Modules\Fixcity\Filament\Resources\CityResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

class CreateCity extends XotBaseCreateRecord
{
    protected static string $resource = CityResource::class;
}
