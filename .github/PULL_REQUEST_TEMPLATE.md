## Scopo
Issue collegata: Closes #...

## Ownership e confini
- [ ] La logica dei ticket resta nel modulo Fixcity
- [ ] Geo possiede le anagrafiche territoriali; Tenant l'attivazione e l'isolamento
- [ ] Civic possiede la presentazione pubblica, non le Action di dominio
- [ ] Italia e Malta gestite senza dati di ente hardcoded

## Modifiche
Descrivi schema, Action, test e compatibilità. Indica ADR/storia BMAD e aggiornamento Second Brain.

## Verifiche realmente eseguite
- [ ] PHPStan secondo la configurazione del progetto
- [ ] Pest Unit / Feature / Arch su database isolato
- [ ] Lint e formattazione
- [ ] Seeder idempotente e fixture CSV (se impatta i dati)
- [ ] Browser test e screenshot reali (se impatta la UI)
- [ ] Privacy, permessi e isolamento tenant

## Migrazione e rollback
Nessuna operazione distruttiva; indicare eventuali migrazioni e piano di rollback.
Non eseguire migrate:fresh o alterare dati reali.

## Policy branch
Lo sviluppo avviene su dev. Aprire una PR soltanto quando esiste un ramo sorgente già autorizzato con modifiche reali; non crearne uno per riempire la lista delle PR.
