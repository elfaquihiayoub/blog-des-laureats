
# Fiche technique — Planifier, découper et piloter un Sprint

**Projet :** Annuaire de Podcasts  
**Atelier :** Initiation Scrum — Sprint Planning et exécution

## 1. Sprint et Sprint Goal

### Définition du Sprint

Un Sprint est une période de travail à durée fixe pendant laquelle l'équipe développe un incrément fonctionnel du produit.

### Sprint Goal

Le Sprint Goal est l'objectif principal que l'équipe souhaite atteindre pendant le Sprint.

**Sprint 1 — Objectif :**

> Permettre à l'administrateur de gérer les thématiques afin d'organiser le catalogue de podcasts.

**Durée proposée :** 2 semaines.

## 2. Sprint Backlog

Le Sprint Backlog contient les User Stories sélectionnées pour le Sprint ainsi que les tâches nécessaires à leur réalisation.

### User Story sélectionnée

**US-01 — Gérer les thématiques**

En tant qu'administrateur, je veux créer, consulter, modifier et supprimer des thématiques afin d'organiser le catalogue de podcasts.

**Estimation :** 3 Story Points.

**Valeur métier :** permettre de structurer les contenus du catalogue par thématique.

### Sélection du Sprint 1

| User Story | Priorité | Story Points |
|---|---|---:|
| US-01 — Gérer les thématiques | Must | 3 |

Cette User Story est sélectionnée car elle constitue une fonctionnalité essentielle et une première étape pour organiser le catalogue.

## 3. Découpage en micro-tâches techniques

Chaque User Story est divisée en petites tâches techniques estimées entre 1 et 3 heures.

| ID | Micro-tâche | Estimation |
|---|---|---:|
| T-01 | Créer le modèle Thematique et sa migration Laravel | 2h |
| T-02 | Implémenter la gestion des thématiques avec Eloquent et la validation | 3h |
| T-03 | Créer les routes et le contrôleur pour les opérations CRUD | 2h |
| T-04 | Créer le formulaire avec Alpine.js et tester les opérations CRUD | 3h |

**Total estimé : 10 heures.**

Les Story Points estiment l'effort relatif de la User Story, tandis que les heures servent à planifier les micro-tâches techniques.

## 4. Tableau Kanban

### Définition

Kanban est un outil visuel qui permet de suivre l'avancement des tâches pendant le Sprint.

### Colonnes du tableau

| Colonne | Description |
|---|---|
| To Do | Tâches à réaliser |
| In Progress | Tâches en cours |
| Review / Testing | Tâches en vérification |
| Done | Tâches terminées |

### Exemple de tableau Sprint 1

| To Do | In Progress | Review / Testing | Done |
|---|---|---|---|
| T-02 | T-03 | — | T-01 |
| T-04 | | | |

*Exemple illustratif d'un état du tableau pendant le Sprint.*

### WIP — Work In Progress

Le WIP représente la limite du nombre de tâches pouvant être en cours simultanément.

**Règle proposée :**
- Maximum 2 tâches dans In Progress.
- Une nouvelle tâche ne commence pas tant qu'une place n'est pas disponible.
- Une tâche terminée passe en Review / Testing avant d'être déplacée vers Done.

### Objectifs

- Éviter le travail simultané excessif.
- Améliorer la concentration.
- Identifier les blocages.
- Faciliter le suivi du Sprint.

## 5. Daily Scrum

### Définition

Le Daily Scrum est une réunion quotidienne de 15 minutes permettant aux développeurs d'inspecter leur progression vers le Sprint Goal et d'adapter leur plan de travail.

### Les trois questions

1. Qu'ai-je réalisé hier ?
2. Que vais-je réaliser aujourd'hui ?
3. Quels obstacles bloquent mon travail ?

### Simulation d'un Daily Scrum

**Situation :** un développeur rencontre un problème de connexion entre Laravel et MySQL.

| Question | Réponse |
|---|---|
| Hier ? | J'ai créé le modèle Thematique et la migration. |
| Aujourd'hui ? | Je vais implémenter les opérations CRUD. |
| Blocage ? | Laravel n'arrive pas à se connecter à MySQL à cause d'une mauvaise configuration du fichier `.env`. |

### Résolution du blocage

L'équipe décide de :

1. Vérifier que le serveur MySQL fonctionne.
2. Vérifier les paramètres `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `.env`.
3. Corriger la configuration et tester la connexion.
4. Reprendre le développement après validation.

**Résultat attendu :** le développeur peut continuer son travail sans bloquer l'avancement du Sprint.

## 6. Organisation du Sprint

| Activité | Objectif |
|---|---|
| Sprint Planning | Définir le Sprint Goal et sélectionner les tâches |
| Développement | Réaliser les micro-tâches |
| Daily Scrum | Suivre l'avancement et identifier les blocages |
| Sprint Review | Présenter la gestion des thématiques fonctionnelle |
| Sprint Retrospective | Identifier les améliorations pour le prochain Sprint |

## 7. Conclusion

Le Sprint Goal donne une direction claire à l'équipe.

Le Sprint Backlog organise le travail à réaliser.

Les micro-tâches facilitent le développement et le suivi.

Kanban rend l'avancement visible et limite le travail en cours.

Le Daily Scrum permet à l'équipe de se coordonner et de résoudre rapidement les obstacles.
