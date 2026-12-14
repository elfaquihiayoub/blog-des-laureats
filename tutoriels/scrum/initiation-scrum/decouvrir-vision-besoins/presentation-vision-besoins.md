---
marp: true
theme: gaia
paginate: true
size: 16:9
title: Vision Produit et User Stories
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

# Vision Produit & User Stories

### Expression des besoins — Initiation Scrum

**Projet : Annuaire de Podcasts**

**Apprenant** : El faquihi ayoub  
**Encadrant** : ES-SARRAJ Fouad

<div class="cover-brand">
  <img src="../../../../presentations/assets/solicode.png" width="220" height="58" alt="Logo Solicode">
  <img src="../../../../presentations/assets/ofppt.png" width="90" height="90" alt="Logo OFPPT">
</div>

<!--
Notes présentateur :
1. Présenter le sujet de cette séance.
2. Expliquer que nous allons appliquer les notions Scrum à notre projet Annuaire de Podcasts.
3. Annoncer les cinq notions : Vision Produit, Personas, User Stories, critères d'acceptation et MVP.
-->

---

## 1. Pourquoi exprimer les besoins ?

- Comprendre les problèmes des utilisateurs.
- Définir une direction commune pour l'équipe.
- Transformer les besoins en fonctionnalités.
- Vérifier que le produit apporte de la valeur.

**Objectif : construire le bon produit, pas seulement développer des fonctionnalités.**

<!--
Notes présentateur :
1. Un projet commence par la compréhension d'un besoin.
2. Les fonctionnalités doivent répondre à des problèmes réels.
3. Une bonne expression des besoins réduit les erreurs de développement.
-->

---

## 2. Vision Produit (Product Vision)

La Vision Produit décrit le problème à résoudre, les utilisateurs ciblés et la valeur apportée.

### Notre vision

> L'Annuaire de Podcasts permet aux auditeurs de découvrir facilement des épisodes classés par thématique et aux administrateurs de gérer un catalogue organisé de podcasts, d'animateurs et de thématiques.

**Valeur apportée :**
- Auditeurs : découverte facile des contenus.
- Administrateurs : gestion centralisée du catalogue.

<!--
Notes présentateur :
1. La Vision Produit donne une direction générale au projet.
2. Elle identifie les utilisateurs et le problème à résoudre.
3. Notre application facilite la découverte des podcasts et leur gestion.
-->

---

## 3. Personas

Un Persona est un profil fictif représentant un type d'utilisateur réel.

### Youssef — Auditeur

- 22 ans, étudiant.
- Veut découvrir des épisodes intéressants.
- Besoin d'une navigation simple.
- Dispose de peu de temps.

### Sara — Administratrice

- 28 ans, responsable du catalogue.
- Veut maintenir les informations à jour.
- Besoin de gérer les épisodes, animateurs et thématiques.
- Doit éviter les données incomplètes.

<!--
Notes présentateur :
1. Les Personas nous aident à comprendre les différents profils d'utilisateurs.
2. Youssef représente les personnes qui consultent les podcasts.
3. Sara représente les personnes qui administrent le catalogue.
-->

---

## 4. User Story

Une User Story décrit un besoin du point de vue de l'utilisateur.

### Structure standard

**En tant que** [utilisateur]

**Je veux** [action]

**Afin de** [bénéfice]

### Exemple

En tant qu'auditeur, je veux consulter les épisodes par thématique afin de trouver des contenus sur les sujets qui m'intéressent.

<!--
Notes présentateur :
1. Une User Story exprime une fonctionnalité du point de vue de l'utilisateur.
2. Elle contient trois éléments : utilisateur, action et bénéfice.
3. Elle permet à l'équipe de comprendre pourquoi une fonctionnalité est nécessaire.
-->

---

## 5. Critères d'acceptation

Ils définissent les conditions permettant de vérifier qu'une User Story est correctement réalisée.

### Exemple : Filtrer par thématique

- Les thématiques disponibles sont affichées.
- La sélection d'une thématique affiche uniquement les épisodes associés.
- Si aucun épisode ne correspond, un message adapté apparaît.

**User Story :** le besoin à satisfaire.

**Critères d'acceptation :** les conditions pour valider le résultat.

<!--
Notes présentateur :
1. Les critères d'acceptation précisent le comportement attendu.
2. Ils doivent être concrets, mesurables et testables.
3. Ils permettent aux développeurs et aux testeurs de vérifier la fonctionnalité.
-->

---

## 6. Nos User Stories principales

| ID | Utilisateur | Besoin |
|---|---|---|
| US-01 | Auditeur | Consulter le catalogue |
| US-02 | Auditeur | Découvrir par thématique |
| US-03 | Auditeur | Consulter les détails d'un épisode |
| US-04 | Administratrice | Gérer les épisodes |
| US-05 | Administratrice | Gérer les animateurs et thématiques |

Chaque User Story possède ses propres critères d'acceptation.

<!--
Notes présentateur :
1. Ces User Stories représentent les besoins principaux de notre application.
2. Les trois premières concernent la consultation par les auditeurs.
3. Les deux dernières concernent la gestion du catalogue par l'administratrice.
-->

---

## 7. MVP — Minimum Viable Product

Le MVP est la première version utilisable du produit, contenant les fonctionnalités essentielles.

### Fonctionnalités incluses

- Consulter les épisodes et leurs détails.
- Parcourir les épisodes par thématique.
- CRUD des épisodes.
- CRUD des animateurs.
- CRUD des thématiques.
- Validation des formulaires.

<!--
Notes présentateur :
1. MVP signifie Minimum Viable Product.
2. Il contient uniquement les fonctionnalités nécessaires pour apporter une première valeur aux utilisateurs.
3. Les fonctionnalités retenues doivent être fonctionnelles et testables.
-->

---

## 8. Fonctionnalités futures

### Reportées après le MVP

- Ajouter des épisodes aux favoris.
- Publier des avis et commentaires.
- Proposer des recommandations personnalisées.
- Ajouter des statistiques avancées.
- Ajouter des notifications.

**Pourquoi les reporter ?**

Elles améliorent l'expérience, mais ne sont pas indispensables à la première version.

<!--
Notes présentateur :
1. Toutes les fonctionnalités ne doivent pas être développées immédiatement.
2. Les fonctionnalités secondaires peuvent être ajoutées dans les versions suivantes.
3. Cette approche permet de concentrer les efforts sur les besoins prioritaires.
-->

---

## 9. Priorisation de la réalisation

### Première étape : CRUD des thématiques

- Organiser le catalogue.
- Classer les épisodes.
- Préparer la navigation par catégorie.

### Étapes suivantes

1. Gestion des animateurs.
2. Gestion des épisodes.
3. Consultation du catalogue.

<!--
Notes présentateur :
1. Nous commençons par le CRUD des thématiques.
2. Les thématiques permettent de structurer les épisodes du catalogue.
3. Ensuite, nous développons la gestion des animateurs et des épisodes.
-->

---

## 10. Conclusion

| Concept | Question principale |
|---|---|
| Vision Produit | Où voulons-nous aller ? |
| Personas | Pour qui construisons-nous ? |
| User Stories | De quoi les utilisateurs ont-ils besoin ? |
| Critères d'acceptation | Comment vérifier le résultat ? |
| MVP | Que faut-il développer en premier ? |

### Un produit utile commence par une bonne compréhension des utilisateurs.

<!--
Notes présentateur :
1. La Vision Produit donne une direction au projet.
2. Les Personas et les User Stories permettent de comprendre et formaliser les besoins.
3. Les critères d'acceptation et le MVP aident à développer et valider les bonnes fonctionnalités.
-->
