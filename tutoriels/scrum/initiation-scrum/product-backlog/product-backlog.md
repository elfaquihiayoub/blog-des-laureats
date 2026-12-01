
# Fiche technique — Créer, estimer et ordonner le Product Backlog

**Projet :** Annuaire de Podcasts  
**Atelier :** Initiation Scrum — Product Backlog

## 1. Product Backlog

### Définition

Le Product Backlog est une liste organisée et évolutive de toutes les fonctionnalités, améliorations et corrections nécessaires au développement du produit.

Le Product Owner est responsable de son ordonnancement et de sa gestion.

### Objectifs

- Centraliser les besoins du produit.
- Organiser les User Stories par priorité.
- Estimer l'effort nécessaire.
- Identifier les fonctionnalités à développer en premier.

## 2. Estimation en Story Points

Les Story Points permettent d'estimer l'effort relatif nécessaire pour réaliser une User Story.

L'estimation prend en compte :

- **Complexité :** difficulté technique de la fonctionnalité.
- **Effort :** quantité de travail nécessaire.
- **Incertitude :** risques et éléments encore inconnus.

### Story Points vs heures

| Story Points | Heures |
|---|---|
| Estimation relative | Estimation temporelle |
| Mesurent l'effort et la complexité | Mesurent une durée |
| Permettent de comparer les stories | Indiquent un temps estimé |
| Pas de durée fixe | Unité de temps précise |

**Important :** 5 Story Points ne signifient pas 5 heures de travail.

### Suite de Fibonacci

Pour cet atelier, nous utilisons les valeurs suivantes :

**1 — 2 — 3 — 5 — 8**

| Points | Signification |
|---|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyennement complexe |
| 5 | Complexe |
| 8 | Très complexe ou incertain |

Plus le nombre de points augmente, plus l'effort et l'incertitude sont importants.

## 3. Priorisation MoSCoW

MoSCoW est une méthode permettant de classer les fonctionnalités selon leur importance.

| Priorité | Signification | Description |
|---|---|---|
| Must Have | Indispensable | Nécessaire au fonctionnement du produit |
| Should Have | Important | Important, mais peut être reporté |
| Could Have | Souhaitable | Amélioration facultative |
| Won't Have | Exclu pour le moment | Non prévu dans la version actuelle |

## 4. Product Backlog du projet

Les estimations sont relatives et proposées pour l'atelier.

| ID | User Story | Valeur métier | Story Points | MoSCoW |
|---|---|---|---:|---|
| US-01 | Gérer les thématiques (CRUD) | Organiser le catalogue | 3 | Must |
| US-02 | Consulter les épisodes | Découvrir les contenus | 3 | Must |
| US-03 | Consulter les détails d'un épisode | Comprendre le contenu | 2 | Must |
| US-04 | Gérer les épisodes (CRUD) | Maintenir le catalogue à jour | 8 | Must |
| US-05 | Gérer les animateurs (CRUD) | Organiser les informations des animateurs | 5 | Should |
| US-06 | Filtrer les épisodes par thématique | Faciliter la recherche | 3 | Should |
| US-07 | Ajouter des épisodes aux favoris | Personnaliser l'expérience | 3 | Could |
| US-08 | Proposer des recommandations personnalisées | Découvrir de nouveaux contenus | 8 | Won't |

### Justification des estimations

- US-01 : CRUD des thématiques avec formulaires et validation.
- US-02 : récupération et affichage des épisodes.
- US-03 : affichage des informations d'un épisode.
- US-04 : CRUD complet avec gestion des relations entre épisodes, animateurs et thématiques.
- US-05 : CRUD des animateurs.
- US-06 : filtrage des épisodes selon leur thématique.
- US-07 : gestion des épisodes favoris d'un utilisateur.
- US-08 : système de recommandation nécessitant une logique plus complexe.

## 5. MVP et Sprint 1

### MVP

Le MVP représente la première version utilisable du produit.

Il contient les fonctionnalités essentielles :

- Gérer les thématiques.
- Consulter les épisodes.
- Consulter les détails des épisodes.
- Gérer les épisodes.

Les fonctionnalités de gestion des animateurs et de filtrage peuvent être intégrées selon les dépendances et la capacité de l'équipe.

### Sprint 1

**Objectif :** mettre en place une gestion fonctionnelle des thématiques.

| User Story | Priorité | Estimation |
|---|---|---:|
| US-01 — Gérer les thématiques | Must | 3 SP |

**Résultat attendu :** un administrateur peut créer, consulter, modifier et supprimer une thématique avec validation des données.

Le Sprint 1 se concentre sur cette fonctionnalité pour disposer d'une première partie testée du produit.

## 6. Definition of Ready (DoR)

### Définition

La Definition of Ready est une liste de conditions permettant de vérifier qu'une User Story est suffisamment préparée avant de commencer son développement.

### Grille DoR

- [ ] La User Story respecte le format standard.
- [ ] Le besoin utilisateur est clairement expliqué.
- [ ] La valeur métier est identifiée.
- [ ] Les critères d'acceptation sont définis.
- [ ] Les dépendances sont identifiées.
- [ ] La Story a été estimée en Story Points.
- [ ] L'équipe comprend le travail à réaliser.

**Question :** sommes-nous prêts à commencer cette User Story ?

## 7. Definition of Done (DoD)

### Définition

La Definition of Done est une liste de conditions qui garantit qu'une User Story est réellement terminée et respecte les exigences de qualité de l'équipe.

### Grille DoD

- [ ] Le code de la fonctionnalité est implémenté.
- [ ] La fonctionnalité respecte les critères d'acceptation.
- [ ] Les validations des données sont fonctionnelles.
- [ ] La gestion des erreurs est implémentée.
- [ ] Les tests fonctionnels sont réussis.
- [ ] Le code a été relu.
- [ ] Les modifications sont intégrées au projet.
- [ ] Aucun bug bloquant ou critique ne reste.

**Question :** cette User Story est-elle réellement terminée ?

## 8. Différence entre DoR et DoD

| DoR | DoD |
|---|---|
| Avant le développement | Après le développement |
| Vérifie la préparation | Vérifie la réalisation |
| Story prête à commencer | Story terminée |
| Conditions d'entrée | Conditions de sortie |

## 9. Conclusion

Le Product Backlog organise les besoins du produit.

Les Story Points permettent d'estimer l'effort relatif.

MoSCoW permet de prioriser les fonctionnalités.

La DoR garantit qu'une Story est prête à être développée.

La DoD garantit que le travail réalisé respecte les exigences de qualité.
