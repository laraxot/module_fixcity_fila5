<?php

declare(strict_types=1);

/**
 * Etichette della CityResource (catalogo enti / tenant).
 *
 * @see ../../docs/contracts/city-catalog.md
 */
return [
    'navigation' => [
        'label' => 'Körperschaften (Gemeinden)',
        'group' => '',
        'icon' => 'heroicon-o-building-library',
        'sort' => 88,
    ],
    'label' => 'Körperschaften (Gemeinden)',
    'fields' => [
        'logo_url' => [
            'label' => 'Wappen',
        ],
        'name' => [
            'label' => 'Körperschaft',
        ],
        'name_local' => [
            'label' => 'Lokaler Name',
        ],
        'name_en' => [
            'label' => 'Englischer Name',
        ],
        'country_code' => [
            'label' => 'Land',
        ],
        'official_code' => [
            'label' => 'Amtlicher Code (ISTAT / ISO)',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'region' => [
            'label' => 'Region',
        ],
        'province' => [
            'label' => 'Provinz / Insel',
        ],
        'province_code' => [
            'label' => 'Provinzkürzel',
        ],
        'cadastral_code' => [
            'label' => 'Katastercode',
        ],
        'ipa_code' => [
            'label' => 'IPA-Code',
        ],
        'tax_code' => [
            'label' => 'Steuernummer',
        ],
        'population' => [
            'label' => 'Einwohner',
        ],
        'latitude' => [
            'label' => 'Breitengrad',
        ],
        'longitude' => [
            'label' => 'Längengrad',
        ],
        'head_title' => [
            'label' => 'Funktion der verantwortlichen Person',
        ],
        'head_name' => [
            'label' => 'Verantwortliche Person',
        ],
        'address' => [
            'label' => 'Adresse',
        ],
        'postal_code' => [
            'label' => 'PLZ',
        ],
        'email' => [
            'label' => 'E-Mail',
        ],
        'pec' => [
            'label' => 'Zertifizierte E-Mail (PEC)',
        ],
        'phone' => [
            'label' => 'Telefon',
        ],
        'website_url' => [
            'label' => 'Offizielle Website',
        ],
        'official_domain' => [
            'label' => 'Offizielle Domain',
        ],
        'domain_issues' => [
            'label' => 'Domainprobleme',
        ],
        'domain_http_status' => [
            'label' => 'HTTP-Antwort',
        ],
        'domain_final_url' => [
            'label' => 'Endgültige URL',
        ],
        'domain_checked_at' => [
            'label' => 'Domain geprüft',
        ],
        'coat_of_arms_url' => [
            'label' => 'Wappen (URL)',
        ],
        'flag_url' => [
            'label' => 'Flagge (URL)',
        ],
        'logo' => [
            'label' => 'Logo des Mandanten',
        ],
        'social_links' => [
            'label' => 'Soziale Profile',
        ],
        'wikipedia_url' => [
            'label' => 'Wikipedia',
        ],
        'is_active_tenant' => [
            'label' => 'Aktiver Mandant',
        ],
        'default_locale' => [
            'label' => 'Standardsprache',
        ],
        'timezone' => [
            'label' => 'Zeitzone',
        ],
        'source' => [
            'label' => 'Quelle',
        ],
        'has_domain_issues' => [
            'label' => 'Mit Domainproblemen',
        ],
        'domain_issue' => [
            'label' => 'Domainproblem',
        ],
        'file' => [
            'label' => 'Datei (CSV, XLSX, ODS, XLS)',
        ],
    ],
    'sections' => [
        'identity' => [
            'heading' => 'Identität',
        ],
        'contacts' => [
            'heading' => 'Kontakte',
        ],
        'domain' => [
            'heading' => 'Offizielle Domain',
        ],
        'branding' => [
            'heading' => 'Bilder und Profile',
        ],
        'tenant' => [
            'heading' => 'Mandanten-Onboarding',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'CSV / Excel importieren',
            'icon' => 'heroicon-o-arrow-up-tray',
            'tooltip' => 'CSV / Excel importieren',
            'done' => 'Import abgeschlossen',
            'failed' => 'Import fehlgeschlagen',
            'summary' => ':created neu, :updated aktualisiert, :skipped verworfen.',
            'invalid_format' => 'Nicht unterstütztes Format. Erlaubt: :formats.',
        ],
        'check_domain' => [
            'label' => 'Domain prüfen',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Domain prüfen',
            'done' => 'Domain geprüft',
        ],
        'check_domains' => [
            'label' => 'Domains prüfen',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Domains prüfen',
            'queued' => 'Prüfung von :count Domains eingereiht.',
        ],
    ],
];
