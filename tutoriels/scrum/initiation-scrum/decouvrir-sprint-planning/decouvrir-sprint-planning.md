# Découvrir le Sprint Planning

## 1. Travail à faire

Cette fiche présente le Sprint Planning, le Sprint Goal, le Sprint Backlog et le Kanban. Elle applique ces notions au projet individuel Blog des Lauréats.

## 2. Sprint Planning

Le Sprint Planning est la réunion au début d'un Sprint. L'équipe choisit les besoins à réaliser et définit un objectif commun.

Pendant cette réunion, l'équipe :

- lit le Sprint Goal proposé par le Product Owner ;
- sélectionne les User Stories prioritaires du Product Backlog ;
- vérifie que les User Stories sont assez claires ;
- découpe les User Stories en tâches réalisables ;
- estime les tâches et organise le travail.

## 3. Sprint Goal

Le Sprint Goal est une phrase qui décrit le résultat principal attendu à la fin du Sprint. Il donne une direction claire au travail de l'équipe.

**Sprint Goal proposé pour le Blog des Lauréats :**

> Permettre à un lauréat vérifié de publier un article valide afin qu'il soit visible dans le catalogue.

Ce Sprint dure une semaine. Il reste centré sur une fonction essentielle : la création d'un article conforme aux règles de publication.

## 4. Sprint Backlog

Le Sprint Backlog contient les besoins et les tâches que l'équipe s'engage à réaliser pendant le Sprint.

### User Story sélectionnée

**US-03 — Publier un article**

En tant que lauréat vérifié, je veux créer et publier un article afin de partager mon parcours professionnel.

**Estimation :** 5 Story Points.

### Tâches du Sprint

| ID | Tâche concrète | Résultat attendu | Estimation |
|---|---|---|---:|
| T-01 | Créer le formulaire Laravel de publication avec les champs titre, contenu, catégorie et photo | Un lauréat vérifié peut saisir les informations de son article. | 3 h |
| T-02 | Valider les données côté serveur et enregistrer l'article avec son statut dans MySQL | Les champs obligatoires sont contrôlés et les données validées sont enregistrées. | 3 h |
| T-03 | Afficher l'article publié dans le catalogue public et tester les accès vérifiés | Un visiteur peut consulter l'article publié et un utilisateur non vérifié ne peut pas publier. | 3 h |

**Charge totale estimée :** 9 heures.

## 5. Kanban

Kanban est un tableau visuel utilisé pour suivre l'avancement des tâches. Il permet de voir les tâches à faire, les tâches en cours, les tâches en vérification et les tâches terminées.

| To Do | In Progress | Review / Testing | Done |
|---|---|---|---|
| T-02 | T-01 | — | — |
| T-03 | — | — | — |

Les tâches restent limitées dans la colonne « In Progress ». Une nouvelle tâche ne commence que lorsqu'une tâche en cours est terminée ou passe en vérification.

## 6. Livrable attendu

- **Fichier :** `tutoriels/scrum/initiation-scrum/decouvrir-sprint-planning/decouvrir-sprint-planning.md`
- Le Sprint Goal, le Sprint Backlog et le Kanban sont expliqués simplement.
- Trois tâches concrètes sont proposées pour le projet Blog des Lauréats.
