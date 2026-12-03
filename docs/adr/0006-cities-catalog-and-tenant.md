---
title: "Il catalogo degli enti (City) e' di Fixcity, alimentato da un CSV versionato costruito dalle fonti ufficiali"
type: decision
status: accepted
created: 2026-12-03
updated: 2026-12-03
module: Fixcity
decision-makers: [Marco Sottana]
issues:
  - "https://github.com/laraxot/module_fixcity_fila5/issues/86"
  - "https://github.com/laraxot/module_fixcity_fila5/issues/89"
  - "https://github.com/laraxot/module_fixcity_fila5/issues/94"
---

# Il catalogo degli enti (City) e' di Fixcity, alimentato da un CSV versionato

## Contesto

- I clienti di FixCity sono enti locali: i Comuni italiani e i Local Councils maltesi. Marco (2026-12-03): «dobbiamo
  utilizzare come tenant del cliente le cities», con seeder, factory e una Filament resource che importi da CSV o
  Excel tutti i Comuni d'Italia e di Malta con logo, dominio ufficiale, contatti ed errori del dominio.
- `Modules\Geo\Models\Comune` esiste gia': e' un modello Sushi su JSON, condiviso da tutti i progetti, con codici,
  CAP e coordinate. Non ha contatti, PEC, sito, stemma, stato del tenant, e non deve averli: Geo resta agnostico.
- `Modules\Tenant` gestisce il tenant tecnico (config per host in `config/local/<tenant>`), non l'anagrafica di chi
  compra il servizio.
- Le fonti ufficiali coprono campi diversi: ISTAT (codici, nomi bilingui, regione, provincia, catastale, NUTS),
  IndicePA (codice IPA, codice fiscale, sito istituzionale, PEC, email, indirizzo, responsabile, social), Wikidata
  (stemma, coordinate, Wikipedia, sito alternativo), ISO 3166-2:MT e Wikipedia per i 68 Local Councils.

Domanda: chi possiede l'anagrafica degli enti-cliente e come si mantiene allineata alle fonti senza inventare dati?

## Driver della decisione

- Un solo catalogo degli enti-cliente; i moduli condivisi (Geo, Tenant) restano agnostici.
- Nessun dato inventato: un campo che la fonte non ha resta vuoto; i problemi del dominio sono codici verificabili.
- Riproducibilita': chiunque rigenera il catalogo dalle stesse fonti con un comando.
- L'import non deve mai disattivare o sporcare un tenant gia' in onboarding.
- Import da CSV e da Excel nel backoffice, anche di file preparati a mano.

## Alternative scartate

- **Estendere `Geo\Comune`** con contatti e stato tenant: porta dati commerciali di FixCity in un modulo condiviso
  da tutti i progetti e in un modello Sushi in sola lettura.
- **Usare `Tenant\Tenant`** come anagrafica: e' il tenant tecnico (database, dominio dell'istanza), con id UUID e
  una tabella del modulo User; mescolerebbe 7.964 enti potenziali con le istanze reali.
- **Seed da un array PHP o da API a runtime**: un array di 8.000 righe non e' rivedibile, e un seed che chiama
  IndicePA o Wikidata fallisce senza rete e cambia a ogni esecuzione.
- **`ImportAction` nativo di Filament**: legge solo CSV e richiede le tabelle `imports`, `failed_import_rows`,
  `job_batches` e un worker di coda, assenti nel progetto. Un'Action con OpenSpout (gia' dipendenza degli export
  Filament) legge CSV, XLSX e ODS in streaming; PhpSpreadsheet copre il vecchio XLS.

## Decisione

- Modello `Modules\Fixcity\Models\City` (tabella `cities`, connessione `fixcity`), chiave naturale
  `(country_code, official_code)`: codice ISTAT a 6 cifre per l'Italia, ISO 3166-2 `MT-nn` per Malta; `slug` con
  prefisso del paese (`it-roma`, `mt-valletta`).
- Catalogo versionato in `database/data/cities/cities.csv`, generato da `database/data/cities/build_cities.py`
  dalle fonti elencate nel README della cartella, con data della fonte in `source_date`.
- Import unico: `Actions\City\ImportCitiesFromFileAction` (upsert a blocchi, idempotente) usato dal seeder
  `CitiesFromCsvSeeder` e dall'azione «Importa» di `CityResource`. Aggiorna solo i campi del catalogo
  (`CATALOG_FIELDS`); `is_active_tenant`, `logo`, `meta` li scrive solo il backoffice.
- Problemi del dominio: `Enums\CityDomainIssueEnum`. I codici statici vengono dal builder (confronto fra le fonti);
  quelli live da `Actions\City\CheckCityDomainAction`, che li sostituisce a ogni verifica.
- Logo del tenant: `logo` caricato in onboarding, altrimenti lo stemma ufficiale (`logo_url`).
- Accesso: `CityPolicy`, solo amministratore o permessi `city.*`.

## Conseguenze

- Buone: un catalogo completo (7.896 Comuni ISTAT + 68 Local Councils) con provenance, rigenerabile; l'onboarding
  sopravvive agli aggiornamenti; i domini problematici sono filtrabili per tipo.
- Cattive: il CSV (circa 3,5 MB) va rigenerato a ogni variazione ISTAT (fusioni, nuovi Comuni); il builder e' in
  Python (strumento dati, non codice dell'applicazione). La verifica dal vivo dei domini e' una fotografia datata.
- Debito: i telefoni dei Comuni italiani non sono nelle fonti aperte usate (IndicePA non li pubblica); le fusioni
  ancora in corso (Castegnero + Nanto → Castegnero Nanto) compaiono come `not_in_ipa` finche' ISTAT non aggiorna
  l'elenco. Il collegamento City → tenant tecnico (`config/local/<tenant>`) e' da decidere quando si attiva il
  primo ente.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Fixcity/tests/Unit/City Modules/Fixcity/tests/Feature/City Modules/Fixcity/tests/Feature/Filament/CityResourceTest.php`
  (il seed completo ha il gruppo `slow`).
- Contratto: [city-catalog](../contracts/city-catalog.md).
