<?php

declare(strict_types=1);

namespace Modules\Fixcity\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Fixcity\Actions\City\ImportCitiesFromFileAction;

/**
 * Catalogo completo degli enti che possono diventare tenant: tutti i Comuni italiani (ISTAT + IndicePA) e i 68
 * Local Councils maltesi, dal CSV versionato database/data/cities/cities.csv. Dati reali, quindi gira anche in
 * produzione; idempotente (upsert su paese + codice ufficiale) e non attiva nessun tenant.
 *
 * `php artisan db:seed --class='Modules\Fixcity\Database\Seeders\CitiesFromCsvSeeder'`
 *
 * @see ../data/cities/README.md
 * @see ../../docs/adr/0006-cities-catalog-and-tenant.md
 */
class CitiesFromCsvSeeder extends Seeder
{
    public const string CSV_PATH = 'database/data/cities/cities.csv';

    public function run(?string $path = null): void
    {
        $result = app(ImportCitiesFromFileAction::class)->execute($path ?? module_path('Fixcity', self::CSV_PATH));

        $this->command?->info("Cities: {$result->created} nuove, {$result->updated} aggiornate, {$result->skipped} scartate.");
        foreach (\array_slice($result->errors, 0, 20) as $error) {
            $this->command?->warn($error);
        }
    }
}
