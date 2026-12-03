---
type: contract
status: accepted
action: Modules\Fixcity\Actions\City\ImportCitiesFromFileAction, Modules\Fixcity\Actions\City\CheckCityDomainAction
created: 2026-12-03
updated: 2026-12-03
---

# Catalogo enti (City) — contratto comportamentale

Superfici: `ImportCitiesFromFileAction`, `ReadCityRowsFromFileAction`, `CheckCityDomainAction`, `CitiesFromCsvSeeder`,
`CityResource` (azioni `import`, `check_domain`, `check_domains`), `CityPolicy`. Perche': [ADR 0006](../adr/0006-cities-catalog-and-tenant.md).

## Input

- **Import**: un file CSV (separatore `,` o `;`, UTF-8), XLSX, ODS o XLS; prima riga = intestazioni. Colonne come
  `database/data/cities/cities.csv`; accettati anche alias italiani (`Codice ISTAT`, `Comune`, `Sigla`, `PEC`,
  `Sito istituzionale`, …). Obbligatori: `country_code` (IT/MT, anche `Italia`/`Malta`), `official_code`, `name`.
- **Verifica dominio**: un `City` con `website_url` o `official_domain`.

## Output

- Import: `CityImportResult` con `created`, `updated`, `skipped` e `errors` (`riga N: motivo`).
- Verifica: il `City` aggiornato con `domain_http_status`, `domain_final_url`, `domain_checked_at`, `domain_issues`.

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `CITY-INV-1` | Due import dello stesso file non creano duplicati: la chiave e' `(country_code, official_code)`. | `tests/Feature/City/ImportCitiesFromFileActionTest.php` («is idempotent…») |
| `CITY-INV-2` | L'import non modifica mai `is_active_tenant`, `logo`, `meta`; `default_locale` e `timezone` solo alla creazione. | idem |
| `CITY-INV-3` | Una riga con paese non ammesso, codice non valido (ISTAT 6 cifre, `MT-nn`) o senza nome e' scartata e riportata, mai indovinata. | «skips rows without…» |
| `CITY-INV-4` | Il seed non attiva nessun tenant. | «seeds the whole versioned catalogue…» (gruppo `slow`) |
| `CITY-INV-5` | La verifica del dominio sostituisce solo i problemi live e conserva quelli delle fonti; fa al massimo una richiesta HTTP. | `tests/Feature/City/CheckCityDomainActionTest.php` |
| `CITY-INV-6` | Il CSV versionato ha tutti i codici ISTAT una sola volta, MT-01…MT-68, slug unici e solo codici di problema noti all'enum; senza sito non c'e' dominio. | `tests/Unit/City/CitiesCsvCatalogTest.php` |
| `CITY-INV-7` | Il catalogo lo vede e lo modifica solo l'amministratore o chi ha `city.*`. | `tests/Feature/Filament/CityResourceTest.php` |

## Effetti collaterali

- Import: scritture su `cities` (upsert a blocchi di 500). Il file caricato dal backoffice viene cancellato dal disco
  `local` dopo l'import, anche se fallisce.
- Verifica: una GET HTTPS verso il sito dell'ente (timeout 12 s, user agent `FixCityDomainCheck/1.0`), scrittura sul
  record. Oltre 10 enti selezionati la verifica di massa va in coda (`onQueue()`).
