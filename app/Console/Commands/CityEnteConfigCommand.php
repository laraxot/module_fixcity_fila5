<?php

declare(strict_types=1);

namespace Modules\Fixcity\Console\Commands;

use Illuminate\Console\Command;
use Modules\Fixcity\Actions\City\BuildEnteConfigFromCityAction;
use Modules\Fixcity\Models\City;

/**
 * Stampa `ente.php` precompilato dal catalogo per un ente, da salvare nella cartella del suo tenant.
 *
 *     php artisan fixcity:city-ente-config IT 058091 > config/<tenant>/ente.php
 *
 * Non scrive file e non attiva il tenant: l'onboarding resta una scelta esplicita.
 *
 * @see ../../../docs/stories/city-tenant-onboarding.story.md
 */
class CityEnteConfigCommand extends Command
{
    protected $signature = 'fixcity:city-ente-config
        {country : IT o MT}
        {code : codice ISTAT (6 cifre) o ISO MT-nn}';

    protected $description = 'Stampa ente.php precompilato dal catalogo City per il tenant di un ente';

    public function handle(BuildEnteConfigFromCityAction $build): int
    {
        $city = City::query()
            ->where('country_code', strtoupper((string) $this->argument('country')))
            ->where('official_code', strtoupper((string) $this->argument('code')))
            ->first();

        if (! $city instanceof City) {
            $this->error('Ente non trovato nel catalogo: esegui prima CitiesFromCsvSeeder o importa il file.');

            return self::FAILURE;
        }

        $this->line("<?php\n\ndeclare(strict_types=1);\n");
        $this->line("// Precompilato dal catalogo City ({$city->country_code} {$city->official_code}, fonte {$city->source} del {$city->source_date?->toDateString()}).");
        $this->line('// Le chiavi vuote le compila l\'ente: regole in config/local/fixcity/ente.php.');
        $this->line('return '.var_export($build->execute($city), true).';');

        return self::SUCCESS;
    }
}
