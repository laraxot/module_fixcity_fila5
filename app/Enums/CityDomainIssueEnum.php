<?php

declare(strict_types=1);

namespace Modules\Fixcity\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

use function Safe\preg_match;

/**
 * Problemi del dominio ufficiale di un ente (Comune o Local Council).
 *
 * I codici statici nascono dal confronto delle fonti in database/data/cities/build_cities.py; quelli "live" dalla
 * verifica dal vivo di CheckCityDomainAction, che li sostituisce a ogni controllo. Etichette, colori e icone in
 * lang/<locale>/city_domain_issue_enum.php.
 *
 * @see ../../docs/adr/0006-cities-catalog-and-tenant.md
 */
enum CityDomainIssueEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Missing = 'missing';
    case NotInIpa = 'not_in_ipa';
    case InvalidFormat = 'invalid_format';
    case Uppercase = 'uppercase';
    case DeclaredHttp = 'declared_http';
    case HasPath = 'has_path';
    case NonItTld = 'non_it_tld';
    case NonStandardName = 'non_standard_name';
    case NonGovMt = 'non_gov_mt';
    case PortalPage = 'portal_page';
    case NameNotInDomain = 'name_not_in_domain';
    case SharedDomain = 'shared_domain';
    case WikidataMismatch = 'wikidata_mismatch';
    case DnsUnresolved = 'dns_unresolved';
    case TlsError = 'tls_error';
    case Timeout = 'timeout';
    case ConnectionError = 'connection_error';
    case HttpError = 'http_error';
    case RedirectsToOtherDomain = 'redirects_to_other_domain';
    case ServedOverHttp = 'served_over_http';

    /**
     * Problemi che la verifica dal vivo ricalcola: quelli delle fonti restano.
     *
     * @return list<self>
     */
    public static function liveCases(): array
    {
        return [
            self::DnsUnresolved,
            self::TlsError,
            self::Timeout,
            self::ConnectionError,
            self::HttpError,
            self::RedirectsToOtherDomain,
            self::ServedOverHttp,
        ];
    }

    /**
     * Un errore impedisce di usare il dominio cosi' com'e'; gli altri sono avvisi da verificare.
     */
    public function isBlocking(): bool
    {
        return \in_array($this, [
            self::Missing,
            self::InvalidFormat,
            self::DnsUnresolved,
            self::TlsError,
            self::Timeout,
            self::ConnectionError,
            self::HttpError,
        ], true);
    }

    /**
     * Codici sconosciuti (per esempio da un file importato a mano) vengono scartati, non indovinati.
     *
     * @param  iterable<mixed>  $codes
     * @return list<self>
     */
    public static function fromCodes(iterable $codes): array
    {
        $cases = [];
        foreach ($codes as $code) {
            if (! \is_string($code)) {
                continue;
            }
            $normalized = preg_match('/^http_\d{3}$/', $code) === 1 ? self::HttpError->value : trim($code);
            $case = self::tryFrom($normalized);
            if ($case !== null && ! \in_array($case, $cases, true)) {
                $cases[] = $case;
            }
        }

        return $cases;
    }
}
