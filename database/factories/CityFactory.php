<?php

declare(strict_types=1);

namespace Modules\Fixcity\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Models\City;

/**
 * Comuni e Local Councils plausibili per i test, senza leggere il CSV completo e senza rete.
 *
 * Codici e domini seguono le forme reali (ISTAT a 6 cifre, codice catastale, `comune.<nome>.<sigla>.it`,
 * ISO 3166-2:MT); i nomi sono inventati per non confondere un dato di test con un ente vero.
 *
 * @see ../../docs/contracts/city-catalog.md
 *
 * @extends Factory<City>
 */
class CityFactory extends Factory
{
    protected $model = City::class;

    /** @var list<array{region: string, province: string, province_code: string}> */
    private const array ITALIAN_PROVINCES = [
        ['region' => 'Veneto', 'province' => 'Treviso', 'province_code' => 'TV'],
        ['region' => 'Lombardia', 'province' => 'Bergamo', 'province_code' => 'BG'],
        ['region' => 'Toscana', 'province' => 'Siena', 'province_code' => 'SI'],
        ['region' => 'Campania', 'province' => 'Salerno', 'province_code' => 'SA'],
        ['region' => 'Sicilia', 'province' => 'Catania', 'province_code' => 'CT'],
    ];

    /**
     * Un Comune italiano non ancora cliente, con i contatti dell'IndicePA.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $place = self::ITALIAN_PROVINCES[random_int(0, \count(self::ITALIAN_PROVINCES) - 1)];
        $name = 'Borgo '.Str::title($this->faker->unique()->lexify('????????'));
        $compact = Str::of($name)->ascii()->lower()->replaceMatches('/[^a-z0-9]/', '')->toString();
        $domain = 'comune.'.$compact.'.'.strtolower($place['province_code']).'.it';

        return [
            'country_code' => City::COUNTRY_ITALY,
            'official_code' => $this->faker->unique()->numerify('9#####'),
            'slug' => 'it-'.Str::slug($name),
            'name' => $name,
            'region' => $place['region'],
            'province' => $place['province'],
            'province_code' => $place['province_code'],
            'cadastral_code' => $this->faker->unique()->bothify('Z###'),
            'is_capital' => false,
            'latitude' => $this->faker->latitude(37.0, 46.5),
            'longitude' => $this->faker->longitude(7.0, 18.0),
            'ipa_code' => 'c_'.$this->faker->unique()->bothify('z###'),
            'tax_code' => $this->faker->numerify('00#########'),
            'head_title' => 'Sindaco',
            'address' => 'Piazza Municipio '.$this->faker->numberBetween(1, 20),
            'postal_code' => $this->faker->numerify('#####'),
            'email' => 'protocollo@'.$domain,
            'pec' => 'protocollo.'.$compact.'@pec.it',
            'website_url' => 'https://www.'.$domain,
            'official_domain' => $domain,
            'domain_issues' => [],
            'default_locale' => 'it',
            'timezone' => 'Europe/Rome',
            'is_active_tenant' => false,
            'source' => 'factory',
            'source_date' => now()->toDateString(),
        ];
    }

    /**
     * Un Local Council maltese: codice ISO 3166-2:MT, nome inglese e maltese, sito .gov.mt.
     */
    public function malta(): static
    {
        return $this->state(function (): array {
            $name = 'Ħal '.Str::title($this->faker->unique()->lexify('??????'));
            $english = Str::of($name)->after(' ')->toString();
            $domain = Str::lower(Str::ascii($english)).'lc.gov.mt';

            return [
                'country_code' => City::COUNTRY_MALTA,
                'official_code' => 'MT-'.$this->faker->unique()->numberBetween(70, 99),
                'slug' => 'mt-'.Str::slug($english),
                'name' => $english,
                'name_local' => $name,
                'name_en' => $english,
                'region' => 'Northern',
                'province' => 'Malta',
                'province_code' => null,
                'cadastral_code' => null,
                'ipa_code' => null,
                'tax_code' => null,
                'head_title' => null,
                'pec' => null,
                'postal_code' => null,
                'email' => 'info@'.$domain,
                'website_url' => 'https://'.$domain,
                'official_domain' => $domain,
                'default_locale' => 'mt',
                'timezone' => 'Europe/Malta',
            ];
        });
    }

    /**
     * Ente che ha completato l'onboarding ed e' tenant attivo.
     */
    public function activeTenant(): static
    {
        return $this->state(['is_active_tenant' => true]);
    }

    /**
     * Ente con problemi sul dominio ufficiale (di default: dominio che non risolve e nome non standard).
     *
     * @param  list<CityDomainIssueEnum>  $issues
     */
    public function withDomainIssues(array $issues = [CityDomainIssueEnum::DnsUnresolved, CityDomainIssueEnum::NonStandardName]): static
    {
        return $this->state([
            'domain_issues' => array_map(static fn (CityDomainIssueEnum $issue): string => $issue->value, $issues),
        ]);
    }
}
