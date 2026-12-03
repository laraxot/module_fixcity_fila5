<?php

declare(strict_types=1);

namespace Modules\Fixcity\Actions\City;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Modules\Fixcity\Datas\CityImportResult;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Models\City;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;
use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Importa il catalogo dei Comuni e dei Local Councils da CSV, XLSX, ODS o XLS. Idempotente.
 *
 * - Chiave: (country_code, official_code). Due import dello stesso file non creano duplicati.
 * - Aggiorna solo i campi del catalogo; non tocca mai l'onboarding del tenant (is_active_tenant, logo, meta) e
 *   imposta default_locale e timezone solo alla creazione.
 * - Una riga senza paese ammesso, codice ufficiale valido o nome viene scartata e annotata, non indovinata.
 * - Excel toglie gli zeri iniziali: un codice ISTAT numerico viene riportato a 6 cifre.
 *
 * Usata da CitiesFromCsvSeeder (file versionato) e dall'azione "Importa" della CityResource.
 *
 * @see ../../../docs/contracts/city-catalog.md
 * @see ../../../docs/adr/0006-cities-catalog-and-tenant.md
 */
class ImportCitiesFromFileAction
{
    use QueueableAction;

    public const int CHUNK = 500;

    /** Campi del catalogo che l'import scrive (gli unici aggiornati su una riga esistente). */
    public const array CATALOG_FIELDS = [
        'slug', 'name', 'name_local', 'name_en', 'region', 'province', 'province_code', 'cadastral_code', 'nuts3_code',
        'is_capital', 'population', 'area_km2', 'latitude', 'longitude', 'ipa_code', 'tax_code', 'head_title', 'head_name',
        'address', 'postal_code', 'email', 'pec', 'phone', 'website_url', 'official_domain', 'domain_issues',
        'domain_http_status', 'domain_final_url', 'domain_checked_at', 'coat_of_arms_url', 'flag_url', 'social_links',
        'wikidata_id', 'wikipedia_url', 'source', 'source_date',
    ];

    /** Intestazioni alternative comuni nei file preparati a mano o esportati dalle fonti. */
    private const array HEADER_ALIASES = [
        'paese' => 'country_code', 'country' => 'country_code',
        'codice_istat' => 'official_code', 'istat' => 'official_code', 'codice' => 'official_code', 'iso_code' => 'official_code',
        'comune' => 'name', 'denominazione' => 'name', 'nome' => 'name',
        'regione' => 'region', 'provincia' => 'province', 'sigla' => 'province_code', 'sigla_provincia' => 'province_code',
        'codice_catastale' => 'cadastral_code', 'codice_ipa' => 'ipa_code', 'codice_fiscale' => 'tax_code',
        'indirizzo' => 'address', 'cap' => 'postal_code', 'telefono' => 'phone', 'sito' => 'website_url',
        'sito_istituzionale' => 'website_url', 'dominio' => 'official_domain', 'stemma' => 'coat_of_arms_url',
        'popolazione' => 'population',
    ];

    private const array SOCIAL_COLUMNS = ['facebook_url', 'twitter_url', 'youtube_url', 'linkedin_url'];

    public function execute(string $path, ?string $extension = null): CityImportResult
    {
        $created = $updated = $skipped = 0;
        /** @var list<string> $errors */
        $errors = [];
        /** @var array<string, array<string, string|int|float|bool|null>> $batch */
        $batch = [];
        /** @var array<string, true> $slugsInFile */
        $slugsInFile = [];

        foreach (app(ReadCityRowsFromFileAction::class)->execute($path, $extension) as $line => $raw) {
            $row = $this->mapRow($raw);
            $error = $this->validate($row);
            if ($error !== null) {
                $skipped++;
                $errors[] = "riga {$line}: {$error}";

                continue;
            }
            $key = $row['country_code'].'|'.$row['official_code'];
            if (isset($slugsInFile[(string) $row['slug']]) && ! isset($batch[$key])) {
                $row['slug'] .= '-'.Str::lower((string) $row['official_code']);
            }
            $slugsInFile[(string) $row['slug']] = true;
            $batch[$key] = $row;

            if (\count($batch) >= self::CHUNK) {
                [$c, $u] = $this->flush($batch);
                $created += $c;
                $updated += $u;
                $batch = [];
            }
        }
        if ($batch !== []) {
            [$c, $u] = $this->flush($batch);
            $created += $c;
            $updated += $u;
        }

        return new CityImportResult($created, $updated, $skipped, $errors);
    }

    /**
     * @param  array<string, string>  $raw
     * @return array<string, string|int|float|bool|null>
     */
    private function mapRow(array $raw): array
    {
        $in = [];
        foreach ($raw as $header => $value) {
            $in[self::HEADER_ALIASES[$header] ?? $header] = $value;
        }
        $value = static fn (string $key): ?string => isset($in[$key]) && $in[$key] !== '' ? $in[$key] : null;

        $country = strtoupper((string) $value('country_code'));
        $country = ['ITALIA' => City::COUNTRY_ITALY, 'ITALY' => City::COUNTRY_ITALY, 'MALTA' => City::COUNTRY_MALTA][$country] ?? $country;
        $code = strtoupper((string) $value('official_code'));
        if ($country === City::COUNTRY_ITALY && ctype_digit($code)) {
            $code = str_pad($code, 6, '0', STR_PAD_LEFT);
        }
        $name = (string) $value('name');
        $website = $value('website_url');
        $domain = $value('official_domain') ?? $this->hostOf($website);

        $socials = [];
        foreach (self::SOCIAL_COLUMNS as $column) {
            if ($value($column) !== null) {
                $socials[Str::before($column, '_url')] = $value($column);
            }
        }
        $issues = CityDomainIssueEnum::fromCodes(explode('|', (string) $value('domain_issues')));
        if ($website === null && $domain === null && ! \in_array(CityDomainIssueEnum::Missing, $issues, true)) {
            $issues[] = CityDomainIssueEnum::Missing;
        }

        return [
            'country_code' => $country,
            'official_code' => $code,
            'slug' => $value('slug') ?? Str::lower($country).'-'.Str::slug($name),
            'name' => $name,
            'name_local' => $value('name_local'),
            'name_en' => $value('name_en'),
            'region' => $value('region'),
            'province' => $value('province'),
            'province_code' => $value('province_code') !== null ? strtoupper((string) $value('province_code')) : null,
            'cadastral_code' => $value('cadastral_code') !== null ? strtoupper((string) $value('cadastral_code')) : null,
            'nuts3_code' => $value('nuts3_code'),
            'is_capital' => \in_array(strtolower((string) $value('is_capital')), ['1', 'true', 'si', 'sì', 'yes'], true),
            'population' => is_numeric($value('population')) ? (int) $value('population') : null,
            'area_km2' => is_numeric($value('area_km2')) ? (float) $value('area_km2') : null,
            'latitude' => is_numeric($value('latitude')) ? (float) $value('latitude') : null,
            'longitude' => is_numeric($value('longitude')) ? (float) $value('longitude') : null,
            'ipa_code' => $value('ipa_code'),
            'tax_code' => $value('tax_code'),
            'head_title' => $value('head_title'),
            'head_name' => $value('head_name'),
            'address' => $value('address'),
            'postal_code' => $value('postal_code'),
            'email' => $this->email($value('email')),
            'pec' => $this->email($value('pec')),
            'phone' => $value('phone'),
            'website_url' => $website,
            'official_domain' => $domain !== null ? Str::lower($domain) : null,
            'domain_issues' => json_encode(array_map(static fn (CityDomainIssueEnum $i): string => $i->value, $issues)),
            'domain_http_status' => is_numeric($value('domain_http_status')) ? (int) $value('domain_http_status') : null,
            'domain_final_url' => $value('domain_final_url'),
            'domain_checked_at' => $this->date($value('domain_checked_at'), 'Y-m-d H:i:s'),
            'coat_of_arms_url' => $value('coat_of_arms_url'),
            'flag_url' => $value('flag_url'),
            'social_links' => $socials === [] ? null : json_encode($socials),
            'wikidata_id' => $value('wikidata_id'),
            'wikipedia_url' => $value('wikipedia_url'),
            'source' => $value('source') ?? 'import',
            'source_date' => $this->date($value('source_date'), 'Y-m-d'),
        ];
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $row
     */
    private function validate(array $row): ?string
    {
        $country = (string) $row['country_code'];
        $code = (string) $row['official_code'];

        return match (true) {
            ! \in_array($country, City::COUNTRIES, true) => "paese '{$country}' non ammesso (IT o MT)",
            $country === City::COUNTRY_ITALY && preg_match('/^\d{6}$/', $code) !== 1 => "codice ISTAT '{$code}' non valido (6 cifre)",
            $country === City::COUNTRY_MALTA && preg_match('/^MT-\d{2}$/', $code) !== 1 => "codice ISO '{$code}' non valido (MT-nn)",
            $row['name'] === '' => 'nome mancante',
            default => null,
        };
    }

    /**
     * Scrive un blocco con upsert e restituisce [creati, aggiornati].
     *
     * @param  array<string, array<string, string|int|float|bool|null>>  $batch
     * @return array{0: int, 1: int}
     */
    private function flush(array $batch): array
    {
        $existing = City::withTrashed()
            ->whereIn('official_code', array_column($batch, 'official_code'))
            ->get(['country_code', 'official_code'])
            ->mapWithKeys(static fn (City $city): array => [$city->country_code.'|'.$city->official_code => true])
            ->intersectByKeys($batch)
            ->all();

        $takenSlugs = City::withTrashed()
            ->whereIn('slug', array_column($batch, 'slug'))
            ->get(['slug', 'country_code', 'official_code'])
            ->mapWithKeys(static fn (City $city): array => [$city->slug => $city->country_code.'|'.$city->official_code])
            ->all();

        $now = now()->toDateTimeString();
        $records = [];
        foreach ($batch as $key => $row) {
            if (isset($takenSlugs[(string) $row['slug']]) && $takenSlugs[(string) $row['slug']] !== $key) {
                $row['slug'] .= '-'.Str::lower((string) $row['official_code']);
            }
            $records[] = $row + [
                'default_locale' => $row['country_code'] === City::COUNTRY_MALTA ? 'en' : 'it',
                'timezone' => $row['country_code'] === City::COUNTRY_MALTA ? 'Europe/Malta' : 'Europe/Rome',
                'is_active_tenant' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        City::query()->upsert($records, ['country_code', 'official_code'], [...self::CATALOG_FIELDS, 'updated_at']);

        return [\count($batch) - \count($existing), \count($existing)];
    }

    private function hostOf(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }
        $host = parse_url(str_contains($url, '://') ? $url : 'https://'.$url, PHP_URL_HOST);

        return \is_string($host) && $host !== '' ? (string) preg_replace('/^www\./', '', Str::lower($host)) : null;
    }

    private function email(?string $value): ?string
    {
        return $value !== null && filter_var($value, FILTER_VALIDATE_EMAIL) !== false ? Str::lower($value) : null;
    }

    private function date(?string $value, string $format): ?string
    {
        if ($value === null) {
            return null;
        }
        try {
            return Carbon::parse($value)->utc()->format($format);
        } catch (\Throwable) {
            return null;
        }
    }
}
