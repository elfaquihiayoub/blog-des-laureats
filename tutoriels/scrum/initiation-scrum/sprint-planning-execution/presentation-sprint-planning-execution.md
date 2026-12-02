---
marp: true
theme: gaia
paginate: true
size: 16:9
title: Planification et pilotage d'un Sprint
header: "Solicode M5 - Initiation Scrum"
footer: "C.351 | Solicode Tanger"
style: |
  section {
    --color: #2563eb;
    background: #f8fafc;
    color: #1e293b;
    font-family: "Aptos", "Segoe UI", sans-serif;
    font-size: 25px;
    letter-spacing: -0.01em;
    line-height: 1.5;
    padding: 58px 72px;
  }

  section h1 {
    color: #0f172a;
    font-size: 38px;
    letter-spacing: -0.03em;
    line-height: 1.15;
    margin: 0 0 28px;
    padding-bottom: 14px;
    border-bottom: 2px solid #dbeafe;
  }

  section h2 {
    color: #1d4ed8;
    font-size: 29px;
  }

  section header,
  section footer {
    color: #64748b;
    font-size: 14px;
    letter-spacing: 0.02em;
  }

  section p,
  section li {
    line-height: 1.55;
  }

  section li {
    margin-bottom: 0.45em;
  }

  section li::marker {
    color: #2563eb;
  }

  section strong {
    color: #0f172a;
  }

  section table {
    font-size: 20px;
  }

  section th {
    background: #0f172a;
    color: #ffffff;
  }

  section th,
  section td {
    padding: 8px 12px;
  }

  section.lead {
    background: linear-gradient(135deg, #0f172a 0%, #163b72 62%, #2563eb 100%);
    color: #f8fafc;
    justify-content: center;
  }

  section.lead h1 {
    background: none;
    border: 0;
    color: #ffffff;
    font-size: 64px;
    margin: 0 0 12px;
    padding: 0;
  }

  section.lead h3 {
    color: #bfdbfe;
    font-size: 30px;
    font-weight: 500;
    margin-top: 0;
  }

  section.lead strong,
  section.lead header,
  section.lead footer {
    color: #ffffff;
  }

  section.cover .cover-brand {
    align-items: center;
    display: flex;
    gap: 34px;
    justify-content: center;
    margin-top: 20px;
  }

  section.cover .cover-brand img {
    border-radius: 0;
    max-height: none;
    object-fit: contain;
  }
---

<!-- _class: lead cover -->

# Planifier et piloter un Sprint

### Sprint Planning et exécution — Initiation Scrum

**Projet : Annuaire de Podcasts**

**Apprenant** : El faquihi ayoub  
**Encadrant** : ES-SARRAJ Fouad

<div class="cover-brand">
  <img src="../../../../presentations/assets/solicode.png" width="220" height="58" alt="Logo Solicode">
  <img src="../../../../presentations/assets/ofppt.png" width="90" height="90" alt="Logo OFPPT">
</div>

<!--
Notes présentateur :
1. Présenter le thème de cette séance.
2. Expliquer que nous allons passer du Product Backlog à la réalisation concrète.
3. Présenter les notions : Sprint Goal, Sprint Backlog, micro-tâches, Kanban et Daily Scrum.
-->

---

## Objectif de la séance

Organiser le travail et suivre le développement pendant un Sprint.

### Au programme

- Définir un Sprint Goal et un Sprint Backlog.
- Découper une User Story en micro-tâches.
- Visualiser le travail avec Kanban et limiter le WIP.
- Se synchroniser avec le Daily Scrum et traiter les blocages.

<!--
Notes présentateur :
1. L'objectif est de passer de la planification à l'exécution concrète.
2. Les notions seront illustrées avec le Sprint 1 de l'Annuaire de Podcasts.
3. La séance montre comment organiser et suivre le travail en équipe.
-->

---

## 1. Le Sprint

Un Sprint est une période de travail à durée fixe pendant laquelle l'équipe développe un incrément fonctionnel du produit.

### Exemple — Sprint 1

- Durée proposée : 2 semaines.
- Projet : Annuaire de Podcasts.
- Fonctionnalité : CRUD des thématiques.

**Objectif : livrer une fonctionnalité utilisable et testée.**

<!--
Notes présentateur :
1. Un Sprint est une période de développement avec une durée définie.
2. L'équipe travaille sur un objectif précis pendant cette période.
3. Notre premier Sprint sera consacré à la gestion des thématiques.
-->

---

## 2. Sprint Goal

Le Sprint Goal est l'objectif principal que l'équipe souhaite atteindre pendant le Sprint.

### Notre Sprint Goal

> Permettre à l'administrateur de gérer les thématiques afin d'organiser le catalogue de podcasts.

**Pourquoi ?**

- Structurer le catalogue.
- Classer les contenus.
- Préparer la navigation par thématique.

<!--
Notes présentateur :
1. Le Sprint Goal donne une direction commune à l'équipe.
2. Il explique pourquoi les User Stories ont été sélectionnées.
3. Notre objectif est de rendre la gestion des thématiques fonctionnelle.
-->

---

## 3. Sprint Backlog

Le Sprint Backlog regroupe les User Stories sélectionnées et les tâches nécessaires à leur réalisation.

### Sprint 1

| User Story | Priorité | Points |
|---|---|---:|
| Gérer les thématiques (CRUD) | Must | 3 |

**Valeur métier :** organiser les contenus du catalogue.

<!--
Notes présentateur :
1. Le Sprint Backlog est extrait du Product Backlog.
2. L'équipe sélectionne les User Stories qu'elle pense pouvoir réaliser.
3. Pour ce Sprint, nous sélectionnons le CRUD des thématiques.
-->

---

## 4. Découpage en micro-tâches

Une User Story doit être divisée en petites tâches techniques.

**Règle : chaque tâche dure entre 1 et 3 heures.**

| Micro-tâche | Durée |
|---|---:|
| Modèle et migration Laravel | 2h |
| Eloquent et validation | 3h |
| Routes et contrôleur | 2h |
| Formulaire Alpine.js et tests CRUD | 3h |

### Total : 10 heures

<!--
Notes présentateur :
1. Une User Story peut contenir plusieurs actions techniques.
2. Le découpage facilite l'organisation et le suivi du travail.
3. Chaque micro-tâche doit durer entre une et trois heures selon les consignes de l'atelier.
-->

---

## 5. Tableau Kanban

Kanban est un tableau visuel permettant de suivre l'avancement des tâches.

| To Do | In Progress | Review / Testing | Done |
|---|---|---|---|
| T-02 | T-03 | — | T-01 |
| T-04 | | | |

### Les colonnes

- To Do : à faire.
- In Progress : en cours.
- Review / Testing : en vérification.
- Done : terminé.

<!--
Notes présentateur :
1. Kanban permet de visualiser le travail de toute l'équipe.
2. Chaque tâche change de colonne selon son avancement.
3. Le tableau aide à identifier les tâches en attente et les blocages.
-->

---

## 6. WIP — Work In Progress

Le WIP limite le nombre de tâches en cours simultanément.

### Exemple

**Limite WIP : 2 tâches**

- Maximum deux tâches dans In Progress.
- Ne pas commencer une troisième tâche si la limite est atteinte.
- Terminer ou faire avancer une tâche avant d'en commencer une autre.

**Objectif :** réduire le travail inachevé et améliorer la concentration.

<!--
Notes présentateur :
1. WIP signifie Work In Progress.
2. Il limite le nombre de tâches en cours dans une colonne.
3. Cette règle évite la dispersion et facilite la gestion du travail.
-->

---

## 7. Daily Scrum

Le Daily Scrum est une réunion quotidienne de **15 minutes**.

### Les trois questions

1. Qu'ai-je réalisé hier ?
2. Que vais-je réaliser aujourd'hui ?
3. Quels obstacles bloquent mon travail ?

**Objectif :** inspecter la progression et adapter le travail de l'équipe.

<!--
Notes présentateur :
1. Le Daily Scrum est un événement quotidien de coordination.
2. Les développeurs partagent leur progression et leur plan de travail.
3. Les obstacles sont identifiés pour trouver rapidement une solution.
-->

---

## 8. Simulation d'un blocage

### Problème : connexion Laravel / MySQL

| Question | Réponse |
|---|---|
| Hier ? | Création du modèle et de la migration |
| Aujourd'hui ? | Développement du CRUD |
| Blocage ? | Mauvaise configuration de la connexion MySQL |

### Solution

- Vérifier le serveur MySQL.
- Vérifier les paramètres du fichier `.env`.
- Corriger la configuration.
- Tester à nouveau la connexion.

<!--
Notes présentateur :
1. Un développeur signale un problème de connexion à MySQL.
2. L'équipe identifie une mauvaise configuration dans le fichier `.env`.
3. Elle organise une aide pour corriger le problème et permettre la reprise du développement.
-->

---

## 9. Organisation du Sprint

| Événement | Objectif |
|---|---|
| Sprint Planning | Définir l'objectif et le travail |
| Développement | Réaliser les tâches |
| Daily Scrum | Suivre la progression |
| Sprint Review | Présenter le résultat |
| Sprint Retrospective | Améliorer le fonctionnement de l'équipe |

<!--
Notes présentateur :
1. Le Sprint Planning prépare le travail.
2. Le Daily Scrum accompagne l'équipe pendant le développement.
3. La Review et la Retrospective permettent respectivement d'inspecter le résultat et d'améliorer la collaboration.
-->

---

## 10. Conclusion

| Notion | Rôle |
|---|---|
| Sprint Goal | Donner une direction |
| Sprint Backlog | Organiser le travail |
| Micro-tâches | Faciliter l'exécution |
| Kanban | Visualiser l'avancement |
| WIP | Limiter le travail en cours |
| Daily Scrum | Coordonner l'équipe |

### Planifier, suivre et collaborer pour atteindre le Sprint Goal.

<!--
Notes présentateur :
1. Le Sprint Goal donne un objectif commun.
2. Le Sprint Backlog et Kanban organisent et rendent visible le travail.
3. Le Daily Scrum permet de suivre la progression et de résoudre les obstacles.
-->
