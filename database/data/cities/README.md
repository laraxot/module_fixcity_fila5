---
title: "Catalogo enti: cities.csv"
type: data
created: 2026-12-03
updated: 2026-12-03
module: Fixcity
---

# cities.csv — Comuni italiani e Local Councils maltesi

Catalogo degli enti che possono diventare tenant di FixCity. Lo carica `CitiesFromCsvSeeder` (anche in produzione,
idempotente); lo stesso formato si importa dal backoffice (Enti → «Importa CSV / Excel»). Perche':
[ADR 0006](../../../docs/adr/0006-cities-catalog-and-tenant.md); regole: [contratto](../../../docs/contracts/city-catalog.md).

## Fonti

| File grezzo | Fonte | Cosa dà |
|---|---|---|
| `istat.csv` | [ISTAT, Elenco comuni italiani](https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.csv) | codice ISTAT, nome (anche nella seconda lingua), regione, provincia/UTS, sigla, catastale, NUTS3, capoluogo |
| `enti.xlsx` | [IndicePA, dataset «enti»](https://indicepa.gov.it/ipa-dati/dataset/enti) (categoria L6) | codice IPA, codice fiscale, sito istituzionale, PEC, email, indirizzo, CAP, responsabile, social |
| `wd_it.csv` | Wikidata SPARQL, Comuni per P635 | stemma (P94), sito (P856), coordinate (P625), it.wikipedia |
| `iso_mt.html` | [ISO 3166-2:MT](https://en.wikipedia.org/wiki/ISO_3166-2:MT) | codici MT-01…MT-68, nome maltese ufficiale, nome inglese |
| `lc_mt.html` | [Local councils of Malta](https://en.wikipedia.org/wiki/Local_councils_of_Malta) | isola, regione, superficie, popolazione 2021 |
| `wd_mt.csv` | Wikidata SPARQL, per P300 `MT-` | stemma, bandiera, sito, email, telefono, coordinate |

Il portale governativo maltese (`portal.data.gov.mt`, `divizjonitalgvernlokali.gov.mt`) risponde 403 alle richieste
automatiche: per Malta i contatti vanno completati in onboarding.

## Rigenerare

```bash
RAW=$(mktemp -d)
curl -sL -o $RAW/istat.csv https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.csv
curl -sL -o $RAW/enti.xlsx "$(curl -s 'https://indicepa.gov.it/ipa-dati/api/3/action/package_show?id=enti' | python3 -c 'import json,sys;print([r["url"] for r in json.load(sys.stdin)["result"]["resources"] if r["format"]=="XLSX"][0])')"
curl -sL -A 'FixCityDataBuilder/1.0' -o $RAW/iso_mt.html https://en.wikipedia.org/wiki/ISO_3166-2:MT
curl -sL -A 'FixCityDataBuilder/1.0' -o $RAW/lc_mt.html https://en.wikipedia.org/wiki/Local_councils_of_Malta
# wd_it.csv e wd_mt.csv: le due query SPARQL sono in testa a build_cities.py (vedi docstring)
python3 -I build_cities.py --raw $RAW --check-domains   # pip install openpyxl pandas lxml
```

Poi `php artisan db:seed --class='Modules\Fixcity\Database\Seeders\CitiesFromCsvSeeder'` e i test
`Modules/Fixcity/tests/Unit/City/CitiesCsvCatalogTest.php`.

## Colonne

`country_code`, `official_code` (ISTAT a 6 cifre / `MT-nn`), `slug`, `name`, `name_local` (seconda lingua o nome
maltese), `name_en`, `region`, `province`, `province_code`, `cadastral_code`, `nuts3_code`, `is_capital`,
`population`, `area_km2`, `latitude`, `longitude`, `ipa_code`, `tax_code`, `head_title`, `head_name`, `address`,
`postal_code`, `email`, `pec`, `phone`, `website_url`, `official_domain`, `domain_issues` (codici separati da `|`),
`domain_http_status`, `domain_final_url`, `domain_checked_at`, `coat_of_arms_url`, `flag_url`, `facebook_url`,
`twitter_url`, `youtube_url`, `linkedin_url`, `wikidata_id`, `wikipedia_url`, `source`, `source_date`.

## Problemi del dominio (`domain_issues`)

Etichette in `lang/*/city_domain_issue_enum.php`; bloccanti in grassetto.

| Codice | Origine | Significato |
|---|---|---|
| **`missing`** | fonti | nessun sito istituzionale dichiarato |
| `not_in_ipa` | fonti | l'ente non e' (ancora) in IndicePA |
| **`invalid_format`** | fonti | indirizzo con spazi, separatori o host non valido |
| `uppercase` | fonti | maiuscole nell'host |
| `declared_http` | fonti | la fonte dichiara `http://` |
| `has_path` | fonti | il «sito» e' una pagina interna, non un dominio |
| `non_it_tld` | fonti | Comune italiano su dominio non `.it` |
| `non_standard_name` | fonti | non `comune.<nome>.<sigla>.it`, `comune.<nome>.it` o `*.gov.it` |
| `non_gov_mt` | fonti | Local Council non su `.gov.mt` |
| `portal_page` | fonti | pagina del portale nazionale invece di un sito proprio |
| `name_not_in_domain` | fonti | il nome dell'ente non compare nel dominio |
| `shared_domain` | fonti | lo stesso dominio e' dichiarato da piu' enti |
| `wikidata_mismatch` | fonti | Wikidata indica un altro sito (spesso Wikidata e' indietro: IndicePA fa fede) |
| **`dns_unresolved`** | verifica | il nome non risolve |
| **`tls_error`** | verifica | certificato HTTPS non valido |
| **`timeout`** | verifica | nessuna risposta entro 12 s |
| **`connection_error`** | verifica | connessione rifiutata o interrotta |
| **`http_error`** | verifica | risposta HTTP ≥ 400 (status in `domain_http_status`) |
| `redirects_to_other_domain` | verifica | il sito rimanda a un altro dominio |
| `served_over_http` | verifica | la pagina finale e' in chiaro |

Nel CSV del 2026-12-03 non ci sono `connection_error` ne' `timeout`: misurati da un server fuori Italia, circa
1.000 siti di Comuni chiudevano la connessione (geoblocco degli hosting), un falso errore per chi li visita dall'Italia.
Restano gli esiti indipendenti dal punto di misura (DNS confermato con DNS-over-HTTPS, certificato, status HTTP,
redirect). Il controllo completo lo fa `CheckCityDomainAction` dal backoffice, cioe' dal server di produzione;
`--keep-network-errors` li conserva quando il builder gira dall'Italia.

La verifica del builder usa al massimo 8 connessioni parallele e riprova una volta gli errori di rete: con 64
connessioni molti hosting chiudevano la connessione e circa 1.500 Comuni risultavano falsamente irraggiungibili.
