# Procès-verbal de Sprint Review 0

## 1. Identification et statut

- **Sprint évalué :** Sprint 0 — préparation et cadrage du Blog des Lauréats.
- **État documentaire relevé le :** 17/12/2026.
- **Product Owner désigné dans la feuille Sprint 0 :** ES-SARRAJ Fouad.
- **Scrum Master et développeur désignés :** El faquihi Ayoub.
- **Séance avec le Product Owner :** aucune séance ni remarque du Product Owner n'est attestée dans les fichiers du projet. Ce document est un état de préparation, pas un compte rendu d'une réunion tenue.

## 2. Livrables examinés dans le dépôt

- **Cadrage et stack :** [note-cadrage.md](../docs/cadrage/note-cadrage.md) et [stack-technique.md](../docs/cadrage/stack-technique.md) sont présents.
- **Analyse et vision :** [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md) et [vision-produit.md](../docs/produit/vision-produit.md) sont présents.
- **Product Backlog :** [product-backlog.md](../scrum/product-backlog.md) est présent, mais se déclare proposition initiale à discuter et à valider avec le Product Owner. Aucune validation n'est consignée.
- **Conception :** [user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md) et la [maquette](../docs/conception/maquettes/index.html) sont présents. Le code de la maquette prévoit la recherche, les filtres, une modale et une mise en page responsive. L'ouverture dans un navigateur et une démonstration sur ordinateur et mobile ne sont pas attestées ici.
- **Socle Laravel :** la route `/hello` est déclarée dans `src/routes/web.php` et son test fonctionnel existe dans `src/tests/Feature/HelloWorldTest.php`. Vérification exécutée depuis `src/` : `php artisan test` — **3 tests réussis, 6 assertions**.
- **MySQL :** la connexion à une instance MySQL n'a pas été vérifiée dans cette revue documentaire.
- **Feuille Sprint 0 :** [sprint-0.md](./sprint-0.md) contient encore des dates et validations à compléter.

## 3. Écarts et points à confirmer

- Le backlog n'est pas indiqué comme accepté par le Product Owner.
- La démonstration de la maquette, son contrôle sur appareils ou largeurs réelles et les retours du Product Owner restent à réaliser et consigner.
- Le fichier [sprints.md](./sprints.md) indique Sprint 1 actif sur `sprint1`, tandis que la branche de travail constatée lors de la préparation est `sprint0`. Cette incohérence de suivi doit être clarifiée par l'équipe.
- La réussite des tests Laravel confirme les tests exécutés, mais ne prouve ni la connexion MySQL ni l'acceptation du socle par le Product Owner.

## 4. Décision et suite

- **Décision d'état documentaire : NO-GO provisoire pour déclarer le Sprint 0 accepté ou confirmer le passage au Sprint 1.**
- **Décision du Product Owner : non recueillie et non consignée.** Le NO-GO ci-dessus est un constat de préparation, pas une décision attribuée au Product Owner.
- Avant de remplacer ce statut, tenir la Sprint Review avec le Product Owner, présenter les livrables, consigner ses retours et inscrire explicitement sa décision **GO** ou **NO-GO**, avec les éventuelles corrections demandées.

## Documents associés

- [Feuille d'engagement Sprint 0](./sprint-0.md)
- [Rétrospective 0](./retrospective-0.md)
- [Product Backlog](../scrum/product-backlog.md)
