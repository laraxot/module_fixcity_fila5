<?php

declare(strict_types=1);

/**
 * Traduzioni di CityDomainIssueEnum: values.{codice}.{label,color,icon}.
 */
return [
    'values' => [
        'missing' => [
            'label' => 'Website fehlt',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
        ],
        'not_in_ipa' => [
            'label' => 'Nicht in IndicePA gefunden',
            'color' => 'warning',
            'icon' => 'heroicon-o-question-mark-circle',
        ],
        'invalid_format' => [
            'label' => 'Fehlerhafte Adresse',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'uppercase' => [
            'label' => 'Großbuchstaben in der Domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'declared_http' => [
            'label' => 'Als http:// angegeben',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
        'has_path' => [
            'label' => 'Unterseite statt Domain',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'non_it_tld' => [
            'label' => 'Keine .it-Domain',
            'color' => 'warning',
            'icon' => 'heroicon-o-globe-europe-africa',
        ],
        'non_standard_name' => [
            'label' => 'Nicht nach AgID-Namensstandard',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'non_gov_mt' => [
            'label' => 'Keine .gov.mt-Domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'portal_page' => [
            'label' => 'Portalseite statt eigener Website',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'name_not_in_domain' => [
            'label' => 'Name nicht in der Domain',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'shared_domain' => [
            'label' => 'Domain mit anderer Körperschaft geteilt',
            'color' => 'warning',
            'icon' => 'heroicon-o-square-2-stack',
        ],
        'wikidata_mismatch' => [
            'label' => 'Wikidata nennt eine andere Website',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'dns_unresolved' => [
            'label' => 'Domain wird nicht aufgelöst (DNS)',
            'color' => 'danger',
            'icon' => 'heroicon-o-signal-slash',
        ],
        'tls_error' => [
            'label' => 'Ungültiges HTTPS-Zertifikat',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
        'timeout' => [
            'label' => 'Website antwortet nicht',
            'color' => 'danger',
            'icon' => 'heroicon-o-clock',
        ],
        'connection_error' => [
            'label' => 'Verbindung abgelehnt',
            'color' => 'danger',
            'icon' => 'heroicon-o-bolt-slash',
        ],
        'http_error' => [
            'label' => 'Website antwortet mit Fehler',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-circle',
        ],
        'redirects_to_other_domain' => [
            'label' => 'Leitet auf andere Domain um',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-right',
        ],
        'served_over_http' => [
            'label' => 'Ohne HTTPS ausgeliefert',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
    ],
];
