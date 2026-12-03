<?php

declare(strict_types=1);

namespace Modules\Fixcity\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Modules\Fixcity\Actions\City\ImportCitiesFromFileAction;
use Modules\Fixcity\Database\Factories\CityFactory;
use Modules\Fixcity\Enums\CityDomainIssueEnum;

/**
 * Ente territoriale che puo' diventare cliente (tenant) di FixCity: un Comune italiano o un Local Council maltese.
 *
 * Il catalogo (codici, nomi, contatti, dominio, stemma) arriva dalle fonti ufficiali tramite
 * {@see ImportCitiesFromFileAction}; l'onboarding (is_active_tenant, logo,
 * default_locale, timezone, meta) lo decide il backoffice e l'import non lo tocca.
 *
 * @see ../../docs/adr/0006-cities-catalog-and-tenant.md
 * @see ../../docs/contracts/city-catalog.md
 *
 * @property int $id
 * @property string $country_code
 * @property string $official_code
 * @property string $slug
 * @property string $name
 * @property string|null $name_local
 * @property string|null $name_en
 * @property string|null $region
 * @property string|null $province
 * @property string|null $province_code
 * @property string|null $cadastral_code
 * @property string|null $nuts3_code
 * @property bool $is_capital
 * @property int|null $population
 * @property string|null $area_km2
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $ipa_code
 * @property string|null $tax_code
 * @property string|null $head_title
 * @property string|null $head_name
 * @property string|null $address
 * @property string|null $postal_code
 * @property string|null $email
 * @property string|null $pec
 * @property string|null $phone
 * @property string|null $website_url
 * @property string|null $official_domain
 * @property list<string>|null $domain_issues
 * @property int|null $domain_http_status
 * @property string|null $domain_final_url
 * @property Carbon|null $domain_checked_at
 * @property string|null $coat_of_arms_url
 * @property string|null $flag_url
 * @property string|null $logo
 * @property array<string, string>|null $social_links
 * @property string|null $wikidata_id
 * @property string|null $wikipedia_url
 * @property string|null $default_locale
 * @property string|null $timezone
 * @property bool $is_active_tenant
 * @property string|null $source
 * @property Carbon|null $source_date
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read string|null $logo_url
 *
 * @method static CityFactory factory($count = null, $state = [])
 * @method static Builder<static>|City activeTenants()
 * @method static Builder<static>|City withDomainIssues()
 */
class City extends BaseModel
{
    use SoftDeletes;

    public const string COUNTRY_ITALY = 'IT';

    public const string COUNTRY_MALTA = 'MT';

    /** @var list<string> */
    public const array COUNTRIES = [self::COUNTRY_ITALY, self::COUNTRY_MALTA];

    protected $table = 'cities';

    /** @var list<string> */
    protected $fillable = [
        'country_code', 'official_code', 'slug', 'name', 'name_local', 'name_en',
        'region', 'province', 'province_code', 'cadastral_code', 'nuts3_code', 'is_capital',
        'population', 'area_km2', 'latitude', 'longitude',
        'ipa_code', 'tax_code', 'head_title', 'head_name',
        'address', 'postal_code', 'email', 'pec', 'phone',
        'website_url', 'official_domain', 'domain_issues', 'domain_http_status', 'domain_final_url', 'domain_checked_at',
        'coat_of_arms_url', 'flag_url', 'logo', 'social_links', 'wikidata_id', 'wikipedia_url',
        'default_locale', 'timezone', 'is_active_tenant', 'source', 'source_date', 'meta',
    ];

    /**
     * Problemi del dominio come enum: i codici sconosciuti non arrivano mai alla UI.
     *
     * @return list<CityDomainIssueEnum>
     */
    public function domainIssues(): array
    {
        return CityDomainIssueEnum::fromCodes($this->domain_issues ?? []);
    }

    public function hasBlockingDomainIssue(): bool
    {
        foreach ($this->domainIssues() as $issue) {
            if ($issue->isBlocking()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Builder<City>  $query
     * @return Builder<City>
     */
    public function scopeActiveTenants(Builder $query): Builder
    {
        return $query->where('is_active_tenant', true);
    }

    /**
     * @param  Builder<City>  $query
     * @return Builder<City>
     */
    public function scopeWithDomainIssues(Builder $query): Builder
    {
        return $query->whereNotNull('domain_issues')->where('domain_issues', '!=', '[]');
    }

    /**
     * Logo del tenant: quello caricato in onboarding, altrimenti lo stemma ufficiale.
     *
     * @return Attribute<string|null, never>
     */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo !== null && $this->logo !== '' ? $this->logo : $this->coat_of_arms_url);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'is_capital' => 'boolean',
            'is_active_tenant' => 'boolean',
            'population' => 'integer',
            'domain_http_status' => 'integer',
            'domain_issues' => 'array',
            'social_links' => 'array',
            'meta' => 'array',
            'domain_checked_at' => 'datetime',
            'source_date' => 'date',
        ]);
    }
}
