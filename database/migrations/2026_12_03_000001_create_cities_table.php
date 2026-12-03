<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Fixcity\Models\City;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Owner Fixcity — catalogo dei Comuni italiani e dei Local Councils maltesi, cioe' gli enti che possono diventare
 * tenant (clienti). Il catalogo arriva da database/data/cities/cities.csv (CitiesFromCsvSeeder) o dall'import
 * del backoffice; i dati di onboarding (is_active_tenant, logo, default_locale, meta) li scrive solo il backoffice.
 *
 * @see ../../docs/adr/0006-cities-catalog-and-tenant.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = City::class;

    public function up(): void
    {
        $this->tableCreate(
            static function (Blueprint $table): void {
                $table->id();
                $table->char('country_code', 2);
                $table->string('official_code', 16);
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('name_local')->nullable();
                $table->string('name_en')->nullable();
                $table->string('region')->nullable();
                $table->string('province')->nullable();
                $table->string('province_code', 4)->nullable();
                $table->string('cadastral_code', 8)->nullable();
                $table->string('nuts3_code', 8)->nullable();
                $table->boolean('is_capital')->default(false);
                $table->unsignedInteger('population')->nullable();
                $table->decimal('area_km2', 10, 2)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('ipa_code', 32)->nullable();
                $table->string('tax_code', 16)->nullable();
                $table->string('head_title')->nullable();
                $table->string('head_name')->nullable();
                $table->string('address')->nullable();
                $table->string('postal_code', 10)->nullable();
                $table->string('email')->nullable();
                $table->string('pec')->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('website_url', 500)->nullable();
                $table->string('official_domain')->nullable();
                $table->json('domain_issues')->nullable();
                $table->unsignedSmallInteger('domain_http_status')->nullable();
                $table->string('domain_final_url', 500)->nullable();
                $table->timestamp('domain_checked_at')->nullable();
                $table->string('coat_of_arms_url', 500)->nullable();
                $table->string('flag_url', 500)->nullable();
                $table->string('logo')->nullable();
                $table->json('social_links')->nullable();
                $table->string('wikidata_id', 16)->nullable();
                $table->string('wikipedia_url', 500)->nullable();
                $table->string('default_locale', 8)->nullable();
                $table->string('timezone', 40)->nullable();
                $table->boolean('is_active_tenant')->default(false);
                $table->string('source', 64)->nullable();
                $table->date('source_date')->nullable();
                $table->json('meta')->nullable();
            }
        );

        $this->tableUpdate(
            function (Blueprint $table): void {
                if (! $this->hasIndex('cities_country_official_code_unique')) {
                    $table->unique(['country_code', 'official_code'], 'cities_country_official_code_unique');
                }
                if (! $this->hasIndex('cities_official_domain_idx')) {
                    $table->index('official_domain', 'cities_official_domain_idx');
                }
                if (! $this->hasIndex('cities_tenant_idx')) {
                    $table->index(['is_active_tenant', 'country_code'], 'cities_tenant_idx');
                }

                $this->updateTimestamps(table: $table, hasSoftDeletes: true);
            }
        );
    }
};
