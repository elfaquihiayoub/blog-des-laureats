# Rétrospective de Sprint 0

## 1. Identification et cadre

- **Sprint évalué :** Sprint 0 — préparation et cadrage du Blog des Lauréats.
- **État relevé le :** 17/12/2026.
- **Participants à la rétrospective :** à confirmer par l'équipe; aucune séance de rétrospective n'est attestée dans les fichiers du projet.
- **Lien avec la Review :** le [procès-verbal de Review 0](./pv-review-0.md) relève des validations encore en attente. Ce bilan s'appuie sur le dépôt et ne prétend pas rapporter des échanges d'équipe qui n'ont pas été consignés.

## 2. Bilan réflexif

- **Ce qui est en place :** le dépôt contient les documents de cadrage, d'analyse, de vision, de conception, le backlog initial, la maquette HTML et le socle Laravel avec la route `/hello`.
- **Ce qui a été vérifié :** `php artisan test`, exécuté dans `src/` lors de la préparation de ce bilan, réussit avec 3 tests et 6 assertions.
- **Ce qui reste difficile ou incertain :** le backlog indique explicitement qu'il reste à valider avec le Product Owner; les dates et signatures de la feuille Sprint 0 sont à compléter.
- **Autres points à résoudre :** la revue de la maquette sur navigateur/appareils n'est pas consignée, la connexion MySQL n'est pas vérifiée, et le suivi de sprint indique `sprint1` actif alors que la branche observée est `sprint0`.
- **Apprentissage :** la présence d'un livrable et le succès de tests automatisés ne remplacent ni une démonstration réelle, ni une validation du Product Owner. Ces preuves doivent être consignées séparément.

## 3. Actions d'amélioration pour le Sprint 1

1. **Terminer la Sprint Review 0 avec le Product Owner.**
   - **Responsable :** El faquihi Ayoub, Scrum Master désigné dans [sprint-0.md](./sprint-0.md).
   - **Action :** présenter les livrables et la maquette, recueillir les retours et faire inscrire la décision réelle du Product Owner dans [pv-review-0.md](./pv-review-0.md).
   - **Critère de réussite :** décision GO ou NO-GO explicitement attribuée au Product Owner, date de séance et éventuelles corrections consignées; ne pas présenter le statut provisoire comme une approbation.

2. **Faire un contrôle reproductible de la maquette avant la prochaine revue.**
   - **Responsable :** équipe de développement.
   - **Action :** ouvrir la maquette dans un navigateur et vérifier au minimum la recherche, les filtres, l'ouverture/fermeture de la modale ainsi que les mises en page ordinateur et mobile.
   - **Critère de réussite :** chaque scénario est exécuté et son résultat est consigné; toute anomalie bloquante est corrigée avant la revue.

3. **Réconcilier le statut du sprint et vérifier la configuration de base de données.**
   - **Responsable :** El faquihi Ayoub, Scrum Master désigné.
   - **Action :** clarifier l'écart entre la branche de travail `sprint0` et le Sprint 1 déclaré actif sur `sprint1` dans [sprints.md](./sprints.md), puis confirmer la connexion Laravel/MySQL selon la configuration du projet.
   - **Critère de réussite :** le suivi indique sans contradiction le sprint et la branche actifs; la vérification MySQL est exécutée et son résultat est consigné.

## Documents associés

- [Procès-verbal de Review 0](./pv-review-0.md)
- [Feuille d'engagement Sprint 0](./sprint-0.md)
- [Planification des Sprints](./sprints.md)
