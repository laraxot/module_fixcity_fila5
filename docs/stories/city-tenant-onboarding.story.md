---
title: "Da City attivata a istanza FixCity: onboarding del tenant di un ente"
type: story
tags: [fixcity, tenant, city, onboarding, ente]
created: 2026-12-03
updated: 2026-12-03
qmd: "city tenant onboarding ente.php istanza comune provisioning"
issues:
  - "https://github.com/laraxot/module_fixcity_fila5/issues/86"
  - "https://github.com/laraxot/module_fixcity_fila5/issues/278"
discussions:
  - "https://github.com/laraxot/module_fixcity_fila5/discussions/279"
status: in-progress
---

# Da City attivata a istanza FixCity

- BMAD: Quick Flow. Owner: `Modules/Fixcity` (catalogo) con `Modules/Tenant` (risoluzione host → config).
- Segue [cities-as-tenants](cities-as-tenants.story.md): il catalogo c'e', manca il passaggio da «ente nel catalogo» a
  «ente che usa FixCity».

## Come funziona oggi (verificato nel codice il 2026-12-03)

- Il tenant e' una cartella di config ricavata dall'host invertito (`Tenant\GetTenantNameAction`,
  [ADR Tenant 0003](../../../Tenant/docs/adr/0003-tenant-name-from-reversed-host.md)): `segnalazioni.comune.roma.it`
  → `config/it/roma/comune/segnalazioni` (o il percorso senza l'ultima parte), con il suo `database.php`.
- I dati dell'ente titolare stanno in `ente.php` del tenant, letti da `Tenant\GetEnteDataAction`; oggi
  `config/local/fixcity/ente.php` ha tutte le chiavi vuote.
- I ticket non hanno colonne ente/comune: un database = un ente.

## Fatto in questa story

- `Actions\City\BuildEnteConfigFromCityAction`: dal record City a `ente.php` (nome «Comune di …» o «… Local Council»,
  regione, indirizzo con CAP e sigla, email, PEC, telefono, codice fiscale, social); orari, numero verde, DPO, URL
  della regione e casella segnalazioni restano vuoti perche' li decide l'ente.
- `php artisan fixcity:city-ente-config IT 058091` stampa il file da mettere nella cartella del tenant; non scrive file
  e non attiva nulla.
- Test: `tests/Feature/City/BuildEnteConfigFromCityActionTest.php` (stesse chiavi di `config/local/fixcity/ente.php`).

## Da decidere ([#278](https://github.com/laraxot/module_fixcity_fila5/issues/278), `[ATTESA-UMANO]`)

Come un ente attivato diventa un'istanza: (A) una cartella di config e un database per ente, come oggi; (B) un solo
database con `city_id` su ticket, utenti e categorie; (C) cartella per ente con database condiviso. Opzioni, pro e
contro nella issue.
