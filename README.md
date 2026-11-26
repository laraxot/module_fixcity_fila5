---
title: "Fixcity"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [fixcity, tickets, civic, segnalazioni, laravel-module]
---

<div align="center">

# Fixcity

**Segnalazioni dei cittadini: ticket tracciabili per applicazioni civiche Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.1-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FFAB00.svg)](https://filamentphp.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](composer.json)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

<img src="https://raw.githubusercontent.com/laraxot/module_fixcity_fila5/dev/docs/manuale/img/cittadini-01-pagina-iniziale.png" alt="Pagina iniziale del front office Fixcity" width="880">

</div>

Modulo Laravel del **dominio Fixcity**: trasforma la segnalazione del cittadino in ticket tracciabili, gestibili dagli operatori tramite wizard multi-step e pannello Filament.

È un package standalone: l'applicazione ospite decide branding, tema, ruoli, mappe e configurazione. Il modulo possiede le segnalazioni (ticket); mappe e picker coordinate restano al modulo Geo, il layout e i blocchi al tema, le pagine dinamiche al modulo Cms.

## Cosa fa

- **Wizard di creazione segnalazione** multi-step (privacy → dati → riepilogo) in Filament
- **Stati, priorità e tipologie** del ticket con enum dedicati
- **Area personale** e pagine di tracciamento segnalazione
- **Logica di dominio in Queueable Actions** (`app/Actions/`), nessun Controller MVC
- **Pannello admin** ticket su `/fixcity/admin/tickets`
- **Manuale d'uso** per cittadini, operatori, supervisori e amministratori in `docs/manuale/` (Markdown + PDF)

## Documentazione

| Risorsa | Link |
|---|---|
| Mappa operativa | [docs/00-INDEX.md](docs/00-INDEX.md) |
| Panoramica del modulo | [docs/README.md](docs/README.md) |
| Manuale d'uso | [docs/manuale/](docs/manuale/README.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti | [docs/contracts/](docs/contracts/) |
| Story di sviluppo | [docs/stories/](docs/stories/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP, Laravel 13, Filament 5, Livewire/Folio per il front office
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_fixcity_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti in `docs/contracts/`

---

**Modulo** `fixcity` · **Laraxot ecosystem** · MIT
