<?php

declare(strict_types=1);

/**
 * Traduzioni di CityDomainIssueEnum: values.{codice}.{label,color,icon}.
 */
return [
    'values' => [
        'missing' => [
            'label' => 'Sitio ausente',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
        ],
        'not_in_ipa' => [
            'label' => 'No encontrado en IndicePA',
            'color' => 'warning',
            'icon' => 'heroicon-o-question-mark-circle',
        ],
        'invalid_format' => [
            'label' => 'Dirección mal formada',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'uppercase' => [
            'label' => 'Mayúsculas en el dominio',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'declared_http' => [
            'label' => 'Declarado como http://',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
        'has_path' => [
            'label' => 'Página interna, no un dominio',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'non_it_tld' => [
            'label' => 'Dominio no .it',
            'color' => 'warning',
            'icon' => 'heroicon-o-globe-europe-africa',
        ],
        'non_standard_name' => [
            'label' => 'Fuera del estándar AgID',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'non_gov_mt' => [
            'label' => 'Dominio no .gov.mt',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'portal_page' => [
            'label' => 'Página de portal, no sitio propio',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'name_not_in_domain' => [
            'label' => 'El nombre no aparece en el dominio',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'shared_domain' => [
            'label' => 'Dominio compartido con otra entidad',
            'color' => 'warning',
            'icon' => 'heroicon-o-square-2-stack',
        ],
        'wikidata_mismatch' => [
            'label' => 'Wikidata indica otro sitio',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'dns_unresolved' => [
            'label' => 'El dominio no resuelve (DNS)',
            'color' => 'danger',
            'icon' => 'heroicon-o-signal-slash',
        ],
        'tls_error' => [
            'label' => 'Certificado HTTPS no válido',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
        'timeout' => [
            'label' => 'El sitio no responde',
            'color' => 'danger',
            'icon' => 'heroicon-o-clock',
        ],
        'connection_error' => [
            'label' => 'Conexión rechazada',
            'color' => 'danger',
            'icon' => 'heroicon-o-bolt-slash',
        ],
        'http_error' => [
            'label' => 'El sitio responde con un error',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-circle',
        ],
        'redirects_to_other_domain' => [
            'label' => 'Redirige a otro dominio',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-right',
        ],
        'served_over_http' => [
            'label' => 'Servido sin HTTPS',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
    ],
];
