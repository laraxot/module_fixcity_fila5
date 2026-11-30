# Fixcity

<p align="center">
  <strong>Laravel module</strong><br>
  <a href="https://github.com/laraxot/module_fixcity_fila5"><code>laraxot/module_fixcity_fila5</code></a>
</p>

[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.4-777BB4?logo=php&logoColor=white)](https://www.php.net/)<br>
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)<br>
[![License](https://img.shields.io/badge/license-MIT-yellow.svg)](https://opensource.org/licenses/MIT)<br>
[![PRs welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](https://github.com/laraxot/module_fixcity_fila5/pulls)

> Reusable Fixcity capabilities for Laravel applications in the Laraxot ecosystem.

Fixcity è un pacchetto indipendente e riusabile: non contiene assunzioni su un singolo prodotto, ente o progetto. Il progetto ospitante fornisce configurazione, branding, contenuti e integrazioni specifiche.

## Per iniziare

- [README del repository](https://github.com/laraxot/module_fixcity_fila5)
- [Documentazione](https://github.com/laraxot/module_fixcity_fila5/tree/dev/docs)
- [ADR](https://github.com/laraxot/module_fixcity_fila5/tree/dev/docs/adr) · [Contratti](https://github.com/laraxot/module_fixcity_fila5/tree/dev/docs/contracts)
- [Issue](https://github.com/laraxot/module_fixcity_fila5/issues) · [Discussions](https://github.com/laraxot/module_fixcity_fila5/discussions)

## Manuali

- [Hub della documentazione](https://github.com/laraxot/module_fixcity_fila5/tree/dev/docs)

## Collaborare

Sviluppo sul branch `dev`; apri una issue riproducibile o una proposta, collega la pull request all'issue e mantieni la documentazione vicino al codice owner. Prima di inviare una modifica esegui i test del progetto ospitante, PHPStan/Pint quando disponibili e il controllo dei link/documenti.

- [Actions](https://github.com/laraxot/module_fixcity_fila5/actions) · [Milestones](https://github.com/laraxot/module_fixcity_fila5/milestones) · [Labels](https://github.com/laraxot/module_fixcity_fila5/labels)
- [Security](https://github.com/laraxot/module_fixcity_fila5/security) per segnalazioni private
- [Wiki](https://github.com/laraxot/module_fixcity_fila5/wiki)

> Le guide descrivono capacità riusabili; URL, ruoli e flussi effettivi possono essere ridefiniti dall'applicazione che installa il pacchetto.

## Governance GitHub — superfici e responsabilità

| Sezione | Uso previsto | Fonte di lavoro |
| --- | --- | --- |
| [Issues](https://github.com/laraxot/module_fixcity_fila5/issues) | Bug, feature, debito tecnico, criteri di accettazione | Template in `.github/ISSUE_TEMPLATE/` |
| [Views](https://github.com/laraxot/module_fixcity_fila5/issues/views) | Viste condivise P0, Italia/Malta, ticket, media, sicurezza | Etichette `area:*`, `priority:*`; triage [#87](https://github.com/laraxot/module_fixcity_fila5/issues/87) |
| [Projects](https://github.com/laraxot/module_fixcity_fila5/projects) | Board per pianificazione, stato, dipendenze e responsabili | Milestone e issue (non duplicare i ticket) |
| [Milestones](https://github.com/laraxot/module_fixcity_fila5/milestones) | Gate con criteri verificabili, senza date arbitrarie | [Cities IT/MT #86](https://github.com/laraxot/module_fixcity_fila5/issues/86) e backlog |
| [Labels](https://github.com/laraxot/module_fixcity_fila5/labels) | Classificazione multi-area e priorità | [Triage #87](https://github.com/laraxot/module_fixcity_fila5/issues/87) |
| [Pull requests](https://github.com/laraxot/module_fixcity_fila5/pulls) | Revisionare modifiche reali e testate | `.github/PULL_REQUEST_TEMPLATE.md`; non creare branch senza autorizzazione |
| [Discussions](https://github.com/laraxot/module_fixcity_fila5/discussions) | Idee, RFC BMAD, domande e decisioni aperte | Template in `.github/DISCUSSION_TEMPLATE/` |
| [Actions](https://github.com/laraxot/module_fixcity_fila5/actions) | Evidenze CI, PHPStan, Pint, Pest e sicurezza | Controllare i log: i workflow presenti non attestano automaticamente una CI verde |
| [Agents](https://github.com/laraxot/module_fixcity_fila5/agents?author=marco76tv) | Sessioni degli agenti GitHub | Le convenzioni di codice risiedono in [AGENTS.md](../AGENTS.md); non confondere le due superfici |
| [Wiki](https://github.com/laraxot/module_fixcity_fila5/wiki) | Conoscenza consultabile | Documentazione canonica in `docs/`, ADR e contratti; evitare copie divergenti |
| [Security](https://github.com/laraxot/module_fixcity_fila5/security) | Vulnerabilità e segnalazioni riservate | [SECURITY.md](./SECURITY.md), verifiche e audit documentati |
| [Settings](https://github.com/laraxot/module_fixcity_fila5/settings) | Configurazione protetta del repository | Verificare permessi, branch protections e impostazioni prima di ogni modifica amministrativa |

### BMAD + Second Brain

Ogni issue implementativa deve collegare una story/decisione, il modulo owner, criteri di accettazione, dipendenze e prove di verifica. Il catalogo geografico Italia/Malta va progettato considerando Geo, Tenant e Fixcity; il dataset non deve attivare automaticamente i tenant.

Per attività automatiche e collaborazione tra agenti seguire il [contratto AGENTS.md](../AGENTS.md). Per decisioni architetturali utilizzare `docs/adr/` e `docs/contracts/`; gli audit storici restano in `archive/docs-legacy/`.

### Filtri immediati per il backlog

Questi sono **link a ricerche condivisibili**, non Views salvate nella UI GitHub:

| Vista | Link |
| --- | --- |
| P0 bloccanti | [Issue aperte P0](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Apriority%3AP0) |
| Comuni Italia/Malta e tenant | [Tenant](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Atenant) |
| Ticket e workflow | [Ticket](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Atickets) |
| Foto e allegati | [Media](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Amedia) |
| Qualità API | [API](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Aapi) |
| Sicurezza | [Security](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Asecurity) |
| Prestazioni | [Performance](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Aperformance) |
| Documentazione | [Docs](https://github.com/laraxot/module_fixcity_fila5/issues?q=is%3Aissue%20is%3Aopen%20label%3Aarea%3Adocs) |

Per creare le Views persistenti e il Project usare la [roadmap di governance #88](https://github.com/laraxot/module_fixcity_fila5/issues/88).
