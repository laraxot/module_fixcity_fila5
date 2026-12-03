<?php

declare(strict_types=1);

/**
 * Traduzioni di CityDomainIssueEnum: values.{codice}.{label,color,icon}.
 */
return [
    'values' => [
        'missing' => [
            'label' => 'Sito mancante',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
        ],
        'not_in_ipa' => [
            'label' => 'Ente non trovato in IndicePA',
            'color' => 'warning',
            'icon' => 'heroicon-o-question-mark-circle',
        ],
        'invalid_format' => [
            'label' => 'Indirizzo malformato',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'uppercase' => [
            'label' => 'Maiuscole nel dominio',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'declared_http' => [
            'label' => 'Dichiarato in http://',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
        'has_path' => [
            'label' => 'Pagina interna, non un dominio',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'non_it_tld' => [
            'label' => 'Dominio non .it',
            'color' => 'warning',
            'icon' => 'heroicon-o-globe-europe-africa',
        ],
        'non_standard_name' => [
            'label' => 'Nome non nello standard AgID',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'non_gov_mt' => [
            'label' => 'Dominio non .gov.mt',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'portal_page' => [
            'label' => 'Pagina di un portale, non un sito proprio',
            'color' => 'warning',
            'icon' => 'heroicon-o-link',
        ],
        'name_not_in_domain' => [
            'label' => 'Il nome dell\'ente non compare nel dominio',
            'color' => 'gray',
            'icon' => 'heroicon-o-information-circle',
        ],
        'shared_domain' => [
            'label' => 'Dominio condiviso con un altro ente',
            'color' => 'warning',
            'icon' => 'heroicon-o-square-2-stack',
        ],
        'wikidata_mismatch' => [
            'label' => 'Wikidata indica un altro sito',
            'color' => 'gray',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
        'dns_unresolved' => [
            'label' => 'Il dominio non esiste (DNS)',
            'color' => 'danger',
            'icon' => 'heroicon-o-signal-slash',
        ],
        'tls_error' => [
            'label' => 'Certificato HTTPS non valido',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
        'timeout' => [
            'label' => 'Il sito non risponde',
            'color' => 'danger',
            'icon' => 'heroicon-o-clock',
        ],
        'connection_error' => [
            'label' => 'Connessione rifiutata',
            'color' => 'danger',
            'icon' => 'heroicon-o-bolt-slash',
        ],
        'http_error' => [
            'label' => 'Il sito risponde con un errore',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-circle',
        ],
        'redirects_to_other_domain' => [
            'label' => 'Rimanda a un altro dominio',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-right',
        ],
        'served_over_http' => [
            'label' => 'Servito senza HTTPS',
            'color' => 'warning',
            'icon' => 'heroicon-o-lock-open',
        ],
    ],
];
