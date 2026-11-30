# Fixcity — agent instructions

## Scope

This repository is the standalone Laraxot **Fixcity** module (tickets, citizen reporting and related domain actions). It is not the host FixCity application, the Geo geographic registry, the Tenant ownership layer or the Civic public theme.

## Branch and data safety

- Work on the **existing dev branch**. Do not create branches unless the repository owner explicitly authorizes one.
- Never run destructive migrations, `migrate:fresh`, `migrate:refresh` or data-clearing seeders against a real database.
- Use isolated databases and synthetic tenants for tests. Keep user/tenant data and existing uncommitted work intact.
- Do not invent official domains, contact information, compliance status, audit findings or commercial opportunities for municipalities.
- Never post credentials, personal data or sensitive screenshots in public issues or Discussions.

## BMAD + Second Brain workflow

1. **Understand:** read the root README, `docs/README.md`, active ADRs in `docs/adr/`, contracts in `docs/contracts/` and relevant stories. Use archived docs as historical evidence, not unverified current truth.
2. **Trace:** reference a concrete GitHub issue; record actors, expected behavior, acceptance criteria, dependencies and module ownership.
3. **Decide:** write/update an ADR before cross-module architectural decisions; capture rejected alternatives and rollback.
4. **Implement:** use Laravel 13/PHP 8.4 conventions of the host, Filament 5, Folio/Volt and Queueable Actions. Avoid duplicating domain code in a theme.
5. **Verify:** PHPStan and formatting according to the host configuration; Pest Unit/Feature/Arch on an isolated database; browser checks and **real screenshots** for UI changes. Never claim a test passed if not run.
6. **Remember:** update the canonical contract/story/decision and Second Brain reference after every material discovery, with issue and source links.

Keep active documentation concise and non-duplicated. Historical analyses belong to the existing `archive/docs-legacy/` area; do not delete archival data merely to satisfy a file-count target.

## Cities / Italy and Malta

Follow [issue #86](https://github.com/laraxot/module_fixcity_fila5/issues/86) before changing the city registry.

- Required coverage: **all active Italian Comuni** from the current official ISTAT CSV and **all 68 Maltese Local Councils**, not only sample cities.
- Keep a versioned, auditable CSV input and idempotent import, with stable official identifiers, unique country-aware slugs and reproducible tests.
- Importing a city does **not** activate a tenant automatically.
- The Geo module already has a read-only `Comune` model backed by JSON/Sushi. Decide ownership of a persisted `City` registry and its Tenant relationship through an ADR; do not introduce a competing table in Fixcity by assumption.
- Domain/site/compliance/proposed services may be added only from verified sources and dated audits; unknown values remain null/unknown.

## GitHub workflow

- [Issues](https://github.com/laraxot/module_fixcity_fila5/issues) for actionable work with acceptance criteria.
- [Discussions](https://github.com/laraxot/module_fixcity_fila5/discussions) for RFCs, ideas and questions.
- [Milestones](https://github.com/laraxot/module_fixcity_fila5/milestones) for dependency gates; do not invent dates.
- [Pull requests](https://github.com/laraxot/module_fixcity_fila5/pulls) only for real changes when an authorized source branch exists. Do not manufacture PRs.
- [Actions](https://github.com/laraxot/module_fixcity_fila5/actions) for test/quality evidence.
