---
title: "Cities as tenants: catalogo Comuni IT e Local Councils MT, import CSV/Excel, verifica dominio"
type: story
tags: [fixcity, tenant, city, import, istat, indicepa, malta]
created: 2026-12-03
updated: 2026-12-03
qmd: "city tenant comuni local councils import csv xlsx dominio ufficiale"
issues:
  - "https://github.com/laraxot/module_fixcity_fila5/issues/86"
  - "https://github.com/laraxot/module_fixcity_fila5/issues/89"
  - "https://github.com/laraxot/module_fixcity_fila5/issues/94"
discussions: []
status: review
---

# Cities as tenants

- BMAD: Quick Flow (dev story). Owner: `Modules/Fixcity`. Milestone: F1 · Dati.
- Richiesta di Marco (2026-12-03): usare le city come tenant del cliente; seeder e factory del modello City; nella
  Filament resource un import XLS/CSV con tutti i Comuni d'Italia e di Malta e tutte le informazioni utili (logo,
  dominio ufficiale, contatti, errori nel dominio ufficiale).

## Decisioni

- Ownership e alternative: [ADR 0006](../adr/0006-cities-catalog-and-tenant.md) (chiude la domanda di #89).
- Contratto e invarianti `CITY-INV-1…7`: [city-catalog](../contracts/city-catalog.md).
- Dati e fonti: [database/data/cities/README.md](../../database/data/cities/README.md).

## Fatto

- Migrazione `cities`, modello `City`, `CityDomainIssueEnum` (20 codici, statici e live), `CityPolicy`.
- `CityFactory` con stati `malta()`, `activeTenant()`, `withDomainIssues()`; nessun accesso al CSV o alla rete.
- `ImportCitiesFromFileAction` + `ReadCityRowsFromFileAction` (CSV `,`/`;`, XLSX, ODS, XLS); `CitiesFromCsvSeeder`
  chiamato da `FixcityDatabaseSeeder` in ogni ambiente (dati reali, idempotente).
- `CheckCityDomainAction` (una GET HTTPS, classifica DNS/TLS/timeout/HTTP/redirect).
- `CityResource`: elenco con stemma, problemi del dominio, filtri per paese, regione, tipo di problema, tenant;
  azioni importa, verifica dominio (riga e massa, in coda oltre 10), scheda e form con onboarding.
- Traduzioni it, en, de, es (`city.php`, `city_domain_issue_enum.php`).
- `cities.csv`: 7.896 Comuni ISTAT + 68 Local Councils, costruito da `build_cities.py` il 2026-12-03 con verifica
  dal vivo dei domini. Esito: 61 domini che non esistono (DNS, confermato con DNS-over-HTTPS), 109 certificati HTTPS
  non validi, 99 siti che rispondono con un errore HTTP, 123 che rimandano a un altro dominio, 21 Comuni senza sito,
  539 nomi fuori dallo standard AgID. I ~1.000 «connection reset» misurati da fuori Italia sono esclusi (geoblocco).

## Verifica (2026-12-03, PHP 8.4.27, MariaDB 10.11 usa-e-getta)

- `vendor/bin/pest Modules/Fixcity/tests/Feature/City Modules/Fixcity/tests/Unit/City Modules/Fixcity/tests/Feature/Filament/CityResourceTest.php`
- `vendor/bin/phpstan analyse` sui file nuovi: 0 errori.

## Aperto

- Telefoni dei Comuni italiani: non presenti nelle fonti aperte usate.
- Contatti dei Local Councils: il portale governativo maltese blocca le richieste automatiche; da completare in
  onboarding o con un dataset ufficiale scaricato a mano.
- Collegamento `City` → tenant tecnico (`config/local/<tenant>`) quando si attiva il primo ente: decisione da prendere.
- Fusioni ISTAT in corso (Castegnero + Nanto): ricostruire il CSV quando ISTAT pubblica il nuovo elenco.
