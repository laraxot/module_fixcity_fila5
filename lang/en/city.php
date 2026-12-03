<?php

declare(strict_types=1);

/**
 * Etichette della CityResource (catalogo enti / tenant).
 *
 * @see ../../docs/contracts/city-catalog.md
 */
return [
    'navigation' => [
        'label' => 'Authorities (municipalities)',
        'group' => '',
        'icon' => 'heroicon-o-building-library',
        'sort' => 88,
    ],
    'label' => 'Authorities (municipalities)',
    'fields' => [
        'logo_url' => [
            'label' => 'Coat of arms',
        ],
        'name' => [
            'label' => 'Authority',
        ],
        'name_local' => [
            'label' => 'Local name',
        ],
        'name_en' => [
            'label' => 'English name',
        ],
        'country_code' => [
            'label' => 'Country',
        ],
        'official_code' => [
            'label' => 'Official code (ISTAT / ISO)',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'region' => [
            'label' => 'Region',
        ],
        'province' => [
            'label' => 'Province / island',
        ],
        'province_code' => [
            'label' => 'Province code',
        ],
        'cadastral_code' => [
            'label' => 'Cadastral code',
        ],
        'ipa_code' => [
            'label' => 'IPA code',
        ],
        'tax_code' => [
            'label' => 'Tax code',
        ],
        'population' => [
            'label' => 'Population',
        ],
        'latitude' => [
            'label' => 'Latitude',
        ],
        'longitude' => [
            'label' => 'Longitude',
        ],
        'head_title' => [
            'label' => 'Head role',
        ],
        'head_name' => [
            'label' => 'Head',
        ],
        'address' => [
            'label' => 'Address',
        ],
        'postal_code' => [
            'label' => 'Postal code',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'pec' => [
            'label' => 'Certified email (PEC)',
        ],
        'phone' => [
            'label' => 'Phone',
        ],
        'website_url' => [
            'label' => 'Official website',
        ],
        'official_domain' => [
            'label' => 'Official domain',
        ],
        'domain_issues' => [
            'label' => 'Domain issues',
        ],
        'domain_http_status' => [
            'label' => 'HTTP response',
        ],
        'domain_final_url' => [
            'label' => 'Final URL',
        ],
        'domain_checked_at' => [
            'label' => 'Domain checked',
        ],
        'coat_of_arms_url' => [
            'label' => 'Coat of arms (URL)',
        ],
        'flag_url' => [
            'label' => 'Flag (URL)',
        ],
        'logo' => [
            'label' => 'Tenant logo',
        ],
        'social_links' => [
            'label' => 'Social profiles',
        ],
        'wikipedia_url' => [
            'label' => 'Wikipedia',
        ],
        'is_active_tenant' => [
            'label' => 'Active tenant',
        ],
        'default_locale' => [
            'label' => 'Default language',
        ],
        'timezone' => [
            'label' => 'Time zone',
        ],
        'source' => [
            'label' => 'Source',
        ],
        'has_domain_issues' => [
            'label' => 'With domain issues',
        ],
        'domain_issue' => [
            'label' => 'Domain issue',
        ],
        'file' => [
            'label' => 'File (CSV, XLSX, ODS, XLS)',
        ],
    ],
    'sections' => [
        'identity' => [
            'heading' => 'Identity',
        ],
        'contacts' => [
            'heading' => 'Contacts',
        ],
        'domain' => [
            'heading' => 'Official domain',
        ],
        'branding' => [
            'heading' => 'Images and profiles',
        ],
        'tenant' => [
            'heading' => 'Tenant onboarding',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import CSV / Excel',
            'icon' => 'heroicon-o-arrow-up-tray',
            'tooltip' => 'Import CSV / Excel',
            'done' => 'Import completed',
            'failed' => 'Import failed',
            'summary' => ':created created, :updated updated, :skipped skipped.',
            'invalid_format' => 'Unsupported format. Allowed: :formats.',
        ],
        'check_domain' => [
            'label' => 'Check domain',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Check domain',
            'done' => 'Domain checked',
        ],
        'check_domains' => [
            'label' => 'Check domains',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Check domains',
            'queued' => 'Check of :count domains queued.',
        ],
    ],
];
