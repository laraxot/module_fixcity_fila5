<?php

declare(strict_types=1);

namespace Modules\Fixcity\Actions\City;

use Modules\Fixcity\Models\City;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Precompila la config `ente.php` di un tenant con i dati ufficiali dell'ente dal catalogo City.
 *
 * Stessa forma e stesse regole di `config/local/fixcity/ente.php` (letta da Tenant\GetEnteDataAction): cio' che il
 * catalogo non ha resta vuoto e lo compila l'ente (orari, numero verde, DPO, URL della regione, casella dedicata alle
 * segnalazioni). Nessun valore inventato: e' un punto di partenza per l'onboarding, non una sorgente viva.
 *
 * @see ../../../docs/stories/city-tenant-onboarding.story.md
 * @see ../../../docs/contracts/city-catalog.md
 *
 * @phpstan-type EnteSocial array{network: string, url: string}
 * @phpstan-type EnteConfig array{name: string, region_name: string, region_url: string, address: string, hours: string, phone: string, email: string, pec: string, ticket_reports_email: string, tax_code: string, vat: string, toll_free: string, dpo_name: string, dpo_email: string, social: list<EnteSocial>}
 */
class BuildEnteConfigFromCityAction
{
    use QueueableAction;

    /** Reti dei profili del catalogo che GetEnteDataAction accetta (facebook, twitter, youtube, linkedin). */
    private const array SOCIAL_NETWORKS = ['facebook', 'twitter', 'youtube', 'linkedin'];

    /**
     * @return EnteConfig
     */
    public function execute(City $city): array
    {
        return [
            'name' => $this->displayName($city),
            'region_name' => $this->regionName($city),
            'region_url' => '',
            'address' => $this->address($city),
            'hours' => '',
            'phone' => (string) $city->phone,
            'email' => (string) $city->email,
            'pec' => (string) $city->pec,
            'ticket_reports_email' => '',
            'tax_code' => (string) $city->tax_code,
            'vat' => '',
            'toll_free' => '',
            'dpo_name' => '',
            'dpo_email' => '',
            'social' => $this->social($city),
        ];
    }

    /**
     * "Comune di Roma" per l'Italia; per Malta il nome inglese con "Local Council" e il nome maltese per la lingua mt.
     */
    private function displayName(City $city): string
    {
        if ($city->country_code === City::COUNTRY_MALTA) {
            return ($city->name_en ?? $city->name).' Local Council';
        }

        return 'Comune di '.$city->name;
    }

    private function regionName(City $city): string
    {
        if ($city->country_code !== City::COUNTRY_ITALY || $city->region === null || $city->region === '') {
            return '';
        }

        return 'Regione '.$city->region;
    }

    private function address(City $city): string
    {
        $locality = trim(implode(' ', array_filter([
            $city->postal_code,
            $city->name,
            $city->province_code !== null && $city->province_code !== '' ? '('.$city->province_code.')' : null,
        ])));

        return $city->address !== null && $city->address !== '' ? $city->address."\n".$locality : '';
    }

    /**
     * @return list<array{network: string, url: string}>
     */
    private function social(City $city): array
    {
        $social = [];
        foreach (self::SOCIAL_NETWORKS as $network) {
            $url = $city->social_links[$network] ?? null;
            if (\is_string($url) && preg_match('#^www\.#i', $url) === 1) {
                $url = 'https://'.$url;
            }
            if (\is_string($url) && preg_match('#^https?://#i', $url) === 1) {
                $social[] = ['network' => $network, 'url' => $url];
            }
        }

        return $social;
    }
}
