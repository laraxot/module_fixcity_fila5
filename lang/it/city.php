<?php

declare(strict_types=1);

/**
 * Etichette della CityResource (catalogo enti / tenant).
 *
 * @see ../../docs/contracts/city-catalog.md
 */
return [
    'navigation' => [
        'label' => 'Enti (Comuni)',
        'group' => '',
        'icon' => 'heroicon-o-building-library',
        'sort' => 88,
    ],
    'label' => 'Enti (Comuni)',
    'fields' => [
        'logo_url' => [
            'label' => 'Stemma',
        ],
        'name' => [
            'label' => 'Ente',
        ],
        'name_local' => [
            'label' => 'Nome locale',
        ],
        'name_en' => [
            'label' => 'Nome inglese',
        ],
        'country_code' => [
            'label' => 'Paese',
        ],
        'official_code' => [
            'label' => 'Codice ufficiale (ISTAT / ISO)',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'region' => [
            'label' => 'Regione',
        ],
        'province' => [
            'label' => 'Provincia / isola',
        ],
        'province_code' => [
            'label' => 'Sigla',
        ],
        'cadastral_code' => [
            'label' => 'Codice catastale',
        ],
        'ipa_code' => [
            'label' => 'Codice IPA',
        ],
        'tax_code' => [
            'label' => 'Codice fiscale',
        ],
        'population' => [
            'label' => 'Popolazione',
        ],
        'latitude' => [
            'label' => 'Latitudine',
        ],
        'longitude' => [
            'label' => 'Longitudine',
        ],
        'head_title' => [
            'label' => 'Carica del responsabile',
        ],
        'head_name' => [
            'label' => 'Responsabile',
        ],
        'address' => [
            'label' => 'Indirizzo',
        ],
        'postal_code' => [
            'label' => 'CAP',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'pec' => [
            'label' => 'PEC',
        ],
        'phone' => [
            'label' => 'Telefono',
        ],
        'website_url' => [
            'label' => 'Sito istituzionale',
        ],
        'official_domain' => [
            'label' => 'Dominio ufficiale',
        ],
        'domain_issues' => [
            'label' => 'Problemi del dominio',
        ],
        'domain_http_status' => [
            'label' => 'Risposta HTTP',
        ],
        'domain_final_url' => [
            'label' => 'Indirizzo finale',
        ],
        'domain_checked_at' => [
            'label' => 'Dominio verificato',
        ],
        'coat_of_arms_url' => [
            'label' => 'Stemma (URL)',
        ],
        'flag_url' => [
            'label' => 'Bandiera (URL)',
        ],
        'logo' => [
            'label' => 'Logo del tenant',
        ],
        'social_links' => [
            'label' => 'Profili social',
        ],
        'wikipedia_url' => [
            'label' => 'Wikipedia',
        ],
        'is_active_tenant' => [
            'label' => 'Tenant attivo',
        ],
        'default_locale' => [
            'label' => 'Lingua predefinita',
        ],
        'timezone' => [
            'label' => 'Fuso orario',
        ],
        'source' => [
            'label' => 'Fonte',
        ],
        'has_domain_issues' => [
            'label' => 'Con problemi di dominio',
        ],
        'domain_issue' => [
            'label' => 'Problema di dominio',
        ],
        'file' => [
            'label' => 'File (CSV, XLSX, ODS, XLS)',
        ],
    ],
    'sections' => [
        'identity' => [
            'heading' => 'Identità',
        ],
        'contacts' => [
            'heading' => 'Contatti',
        ],
        'domain' => [
            'heading' => 'Dominio ufficiale',
        ],
        'branding' => [
            'heading' => 'Immagini e profili',
        ],
        'tenant' => [
            'heading' => 'Onboarding tenant',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Importa CSV / Excel',
            'icon' => 'heroicon-o-arrow-up-tray',
            'tooltip' => 'Importa CSV / Excel',
            'done' => 'Import completato',
            'failed' => 'Import non riuscito',
            'summary' => ':created nuovi, :updated aggiornati, :skipped scartati.',
            'invalid_format' => 'Formato non supportato. Ammessi: :formats.',
        ],
        'check_domain' => [
            'label' => 'Verifica dominio',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Verifica dominio',
            'done' => 'Dominio verificato',
        ],
        'check_domains' => [
            'label' => 'Verifica domini',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Verifica domini',
            'queued' => 'Verifica di :count domini messa in coda.',
        ],
    ],
];
