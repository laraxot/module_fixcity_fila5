<?php

declare(strict_types=1);

/**
 * Traduzioni di CityDomainIssueEnum: values.{codice}.{label,color,icon}.
 */
return [
    'values' => [
        'missing' => [
            'label' => 'Website missing',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
        ],
        'not_in_ipa' => [
            'label' => 'Not found in IndicePA',
            'color' => 'warning',
            'icon' => 'heroicon-o-question-mark-circle',
        ],
        'invalid_format' => [
            'label' => 'Malformed address',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'uppercase' => [
            'label' => 'Uppercase in domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'declared_http' => [
            'label' => 'Declared as http://',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
        'has_path' => [
            'label' => 'Inner page, not a domain',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'non_it_tld' => [
            'label' => 'Not a .it domain',
            'color' => 'warning',
            'icon' => 'heroicon-o-globe-europe-africa',
        ],
        'non_standard_name' => [
            'label' => 'Not in AgID naming standard',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'non_gov_mt' => [
            'label' => 'Not a .gov.mt domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'portal_page' => [
            'label' => 'Portal page, not its own site',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'name_not_in_domain' => [
            'label' => 'Authority name not in domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'shared_domain' => [
            'label' => 'Domain shared with another authority',
            'color' => 'warning',
            'icon' => 'heroicon-o-square-2-stack',
        ],
        'wikidata_mismatch' => [
            'label' => 'Wikidata lists another site',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'dns_unresolved' => [
            'label' => 'Domain does not resolve (DNS)',
            'color' => 'danger',
            'icon' => 'heroicon-o-signal-slash',
        ],
        'tls_error' => [
            'label' => 'Invalid HTTPS certificate',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
        'timeout' => [
            'label' => 'Site does not respond',
            'color' => 'danger',
            'icon' => 'heroicon-o-clock',
        ],
        'connection_error' => [
            'label' => 'Connection refused',
            'color' => 'danger',
            'icon' => 'heroicon-o-bolt-slash',
        ],
        'http_error' => [
            'label' => 'Site answers with an error',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-circle',
        ],
        'redirects_to_other_domain' => [
            'label' => 'Redirects to another domain',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-right',
        ],
        'served_over_http' => [
            'label' => 'Served without HTTPS',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
    ],
];
