<?php

declare(strict_types=1);

namespace Modules\Fixcity\Actions\City;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\Fixcity\Enums\CityDomainIssueEnum;
use Modules\Fixcity\Models\City;
use Spatie\QueueableAction\QueueableAction;

use function Safe\parse_url;
use function Safe\preg_replace;

/**
 * Verifica dal vivo il sito istituzionale di un ente e ne registra l'esito sul record.
 *
 * Una GET in HTTPS (anche se la fonte dichiara http://): nome non risolto, certificato non valido, tempo scaduto,
 * status HTTP >= 400, redirect verso un altro dominio o di nuovo in chiaro diventano problemi del dominio. Sostituisce solo i problemi "live"
 * ({@see CityDomainIssueEnum::liveCases()}); quelli che vengono dalle fonti restano. Una sola richiesta, nessun
 * retry: l'esito e' una fotografia con data (domain_checked_at).
 *
 * @see ../../../docs/contracts/city-catalog.md
 */
class CheckCityDomainAction
{
    use QueueableAction;

    public const int TIMEOUT_SECONDS = 12;

    public const string USER_AGENT = 'FixCityDomainCheck/1.0 (+https://fixcity.eu)';

    public function execute(City $city): City
    {
        $kept = array_values(array_filter(
            $city->domainIssues(),
            static fn (CityDomainIssueEnum $issue): bool => ! \in_array($issue, CityDomainIssueEnum::liveCases(), true),
        ));
        [$status, $finalUrl, $live] = $this->probe($city);

        $city->forceFill([
            'domain_issues' => array_map(static fn (CityDomainIssueEnum $i): string => $i->value, [...$kept, ...$live]),
            'domain_http_status' => $status,
            'domain_final_url' => $finalUrl,
            'domain_checked_at' => now(),
        ])->save();

        return $city;
    }

    /**
     * @return array{0: int|null, 1: string|null, 2: list<CityDomainIssueEnum>}
     */
    private function probe(City $city): array
    {
        $url = $city->website_url ?? ($city->official_domain !== null ? 'https://'.$city->official_domain : null);
        $host = $url !== null ? parse_url($url, PHP_URL_HOST) : null;
        if (! \is_string($host) || $host === '') {
            return [null, null, []];
        }
        $url = (string) preg_replace('#^http://#i', 'https://', $url);

        try {
            $response = Http::withUserAgent(self::USER_AGENT)->timeout(self::TIMEOUT_SECONDS)->get($url);
        } catch (ConnectionException $exception) {
            return [null, null, [$this->classify($exception->getMessage())]];
        }

        $finalUrl = (string) ($response->effectiveUri() ?? $url);
        $issues = [];
        if ($response->status() >= 400) {
            $issues[] = CityDomainIssueEnum::HttpError;
        }
        $finalHost = parse_url($finalUrl, PHP_URL_HOST);
        if (\is_string($finalHost) && $this->bare($finalHost) !== $this->bare($host)) {
            $issues[] = CityDomainIssueEnum::RedirectsToOtherDomain;
        }
        if (Str::startsWith(Str::lower($finalUrl), 'http://')) {
            $issues[] = CityDomainIssueEnum::ServedOverHttp;
        }

        return [$response->status(), $finalUrl, $issues];
    }

    /**
     * cURL descrive l'errore solo nel messaggio: SSL, tempo scaduto e nome non risolto hanno firme stabili.
     */
    private function classify(string $message): CityDomainIssueEnum
    {
        $message = Str::lower($message);

        return match (true) {
            Str::contains($message, ['ssl', 'certificate', 'tls']) => CityDomainIssueEnum::TlsError,
            Str::contains($message, ['timed out', 'timeout']) => CityDomainIssueEnum::Timeout,
            Str::contains($message, ['could not resolve', 'name or service not known']) => CityDomainIssueEnum::DnsUnresolved,
            default => CityDomainIssueEnum::ConnectionError,
        };
    }

    private function bare(string $host): string
    {
        return (string) preg_replace('/^www\./', '', Str::lower($host));
    }
}
