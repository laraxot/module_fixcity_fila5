<?php

declare(strict_types=1);

/**
 * Etichette della CityResource (catalogo enti / tenant).
 *
 * @see ../../docs/contracts/city-catalog.md
 */
return [
    'navigation' => [
        'label' => 'Entidades (municipios)',
        'group' => '',
        'icon' => 'heroicon-o-building-library',
        'sort' => 88,
    ],
    'label' => 'Entidades (municipios)',
    'fields' => [
        'logo_url' => [
            'label' => 'Escudo',
        ],
        'name' => [
            'label' => 'Entidad',
        ],
        'name_local' => [
            'label' => 'Nombre local',
        ],
        'name_en' => [
            'label' => 'Nombre en inglés',
        ],
        'country_code' => [
            'label' => 'País',
        ],
        'official_code' => [
            'label' => 'Código oficial (ISTAT / ISO)',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'region' => [
            'label' => 'Región',
        ],
        'province' => [
            'label' => 'Provincia / isla',
        ],
        'province_code' => [
            'label' => 'Sigla de provincia',
        ],
        'cadastral_code' => [
            'label' => 'Código catastral',
        ],
        'ipa_code' => [
            'label' => 'Código IPA',
        ],
        'tax_code' => [
            'label' => 'Código fiscal',
        ],
        'population' => [
            'label' => 'Población',
        ],
        'latitude' => [
            'label' => 'Latitud',
        ],
        'longitude' => [
            'label' => 'Longitud',
        ],
        'head_title' => [
            'label' => 'Cargo del responsable',
        ],
        'head_name' => [
            'label' => 'Responsable',
        ],
        'address' => [
            'label' => 'Dirección',
        ],
        'postal_code' => [
            'label' => 'Código postal',
        ],
        'email' => [
            'label' => 'Correo electrónico',
        ],
        'pec' => [
            'label' => 'Correo certificado (PEC)',
        ],
        'phone' => [
            'label' => 'Teléfono',
        ],
        'website_url' => [
            'label' => 'Sitio oficial',
        ],
        'official_domain' => [
            'label' => 'Dominio oficial',
        ],
        'domain_issues' => [
            'label' => 'Problemas del dominio',
        ],
        'domain_http_status' => [
            'label' => 'Respuesta HTTP',
        ],
        'domain_final_url' => [
            'label' => 'URL final',
        ],
        'domain_checked_at' => [
            'label' => 'Dominio verificado',
        ],
        'coat_of_arms_url' => [
            'label' => 'Escudo (URL)',
        ],
        'flag_url' => [
            'label' => 'Bandera (URL)',
        ],
        'logo' => [
            'label' => 'Logo del tenant',
        ],
        'social_links' => [
            'label' => 'Perfiles sociales',
        ],
        'wikipedia_url' => [
            'label' => 'Wikipedia',
        ],
        'is_active_tenant' => [
            'label' => 'Tenant activo',
        ],
        'default_locale' => [
            'label' => 'Idioma predeterminado',
        ],
        'timezone' => [
            'label' => 'Zona horaria',
        ],
        'source' => [
            'label' => 'Fuente',
        ],
        'has_domain_issues' => [
            'label' => 'Con problemas de dominio',
        ],
        'domain_issue' => [
            'label' => 'Problema de dominio',
        ],
        'file' => [
            'label' => 'Archivo (CSV, XLSX, ODS, XLS)',
        ],
    ],
    'sections' => [
        'identity' => [
            'heading' => 'Identidad',
        ],
        'contacts' => [
            'heading' => 'Contactos',
        ],
        'domain' => [
            'heading' => 'Dominio oficial',
        ],
        'branding' => [
            'heading' => 'Imágenes y perfiles',
        ],
        'tenant' => [
            'heading' => 'Alta del tenant',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Importar CSV / Excel',
            'icon' => 'heroicon-o-arrow-up-tray',
            'tooltip' => 'Importar CSV / Excel',
            'done' => 'Importación completada',
            'failed' => 'Importación fallida',
            'summary' => ':created nuevos, :updated actualizados, :skipped descartados.',
            'invalid_format' => 'Formato no admitido. Permitidos: :formats.',
        ],
        'check_domain' => [
            'label' => 'Verificar dominio',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Verificar dominio',
            'done' => 'Dominio verificado',
        ],
        'check_domains' => [
            'label' => 'Verificar dominios',
            'icon' => 'heroicon-o-globe-alt',
            'tooltip' => 'Verificar dominios',
            'queued' => 'Verificación de :count dominios en cola.',
        ],
    ],
];
