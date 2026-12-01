---
marp: true
theme: gaia
paginate: true
size: 16:9
title: Product Backlog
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

# Product Backlog

### Estimation et priorisation — Initiation Scrum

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
2. Expliquer que nous allons organiser les User Stories de notre projet.
3. Annoncer les notions : Product Backlog, Story Points, Fibonacci, MoSCoW, DoR et DoD.
-->

---

## 1. Product Backlog

Le Product Backlog est une liste organisée et évolutive des fonctionnalités nécessaires au produit.

### Ses objectifs

- Centraliser les besoins.
- Organiser les User Stories.
- Définir les priorités.
- Estimer l'effort de développement.

**Responsable : Product Owner**

<!--
Notes présentateur :
1. Le Product Backlog centralise tous les besoins du produit.
2. Le Product Owner est responsable de son ordonnancement.
3. Le backlog évolue selon les besoins et les retours des utilisateurs.
-->

---

## 2. Story Points

Les Story Points permettent d'estimer l'effort relatif nécessaire pour réaliser une User Story.

### Trois facteurs

- **Complexité :** difficulté de réalisation.
- **Effort :** travail nécessaire.
- **Incertitude :** éléments encore inconnus.

### Story Points vs heures

| Story Points | Heures |
|---|---|
| Estimation relative | Durée estimée |
| Effort et complexité | Temps |
| Comparaison des stories | Estimation temporelle |

**5 Story Points ≠ 5 heures**

<!--
Notes présentateur :
1. Les Story Points mesurent l'effort relatif d'une fonctionnalité.
2. Ils prennent en compte la complexité, l'effort et l'incertitude.
3. Contrairement aux heures, ils ne représentent pas une durée précise.
-->

---

## 3. Suite de Fibonacci

Pour estimer les User Stories, nous utilisons :

# 1 — 2 — 3 — 5 — 8

| Points | Difficulté |
|---|---|
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyenne |
| 5 | Complexe |
| 8 | Très complexe |

Plus une fonctionnalité est complexe et incertaine, plus son estimation augmente.

<!--
Notes présentateur :
1. Fibonacci est une suite de nombres utilisée pour estimer les User Stories.
2. Chaque valeur représente un niveau d'effort relatif.
3. Les écarts entre les valeurs évitent de donner une fausse précision aux estimations.
-->

---

## 4. Priorisation MoSCoW

MoSCoW permet de classer les fonctionnalités selon leur importance.

| Catégorie | Signification |
|---|---|
| Must Have | Indispensable |
| Should Have | Important |
| Could Have | Facultatif |
| Won't Have | Exclu pour le moment |

**Objectif :** identifier les fonctionnalités prioritaires du MVP.

<!--
Notes présentateur :
1. MoSCoW est une méthode de priorisation.
2. Must représente les fonctionnalités indispensables, tandis que Should représente les fonctionnalités importantes mais reportables.
3. Could et Won't permettent de reporter ou d'exclure les fonctionnalités secondaires.
-->

---

## 5. Notre Product Backlog

| ID | User Story | Points | Priorité |
|---|---|---:|---|
| US-01 | Gérer les thématiques | 3 | Must |
| US-02 | Consulter les épisodes | 3 | Must |
| US-03 | Consulter les détails | 2 | Must |
| US-04 | Gérer les épisodes | 8 | Must |
| US-05 | Gérer les animateurs | 5 | Should |
| US-06 | Filtrer par thématique | 3 | Should |
| US-07 | Ajouter aux favoris | 3 | Could |
| US-08 | Recommandations personnalisées | 8 | Won't |

*Estimations proposées pour l'atelier.*

<!--
Notes présentateur :
1. Ce tableau représente le Product Backlog de notre Annuaire de Podcasts.
2. Chaque fonctionnalité possède une valeur métier, une estimation et une priorité.
3. Les fonctionnalités Must constituent la base du MVP.
-->

---

## 6. MVP et Sprint 1

### MVP — Fonctionnalités essentielles

- Gérer les thématiques.
- Consulter les épisodes.
- Consulter les détails.
- Gérer les épisodes.

### Sprint 1

**Objectif : CRUD des thématiques**

- Créer une thématique.
- Consulter les thématiques.
- Modifier une thématique.
- Supprimer une thématique.

**Estimation : 3 Story Points**

<!--
Notes présentateur :
1. Le MVP regroupe les fonctionnalités essentielles à la première version.
2. Pour notre premier Sprint, nous nous concentrons sur le CRUD des thématiques.
3. Cette première étape permet de structurer le catalogue et de tester une fonctionnalité complète.
-->

---

## 7. Definition of Ready (DoR)

La DoR définit les conditions nécessaires pour commencer une User Story.

### Checklist

- User Story clairement rédigée.
- Besoin et valeur métier identifiés.
- Critères d'acceptation définis.
- Dépendances identifiées.
- Estimation en Story Points réalisée.
- Équipe capable de comprendre la story.

**Question : sommes-nous prêts à commencer ?**

<!--
Notes présentateur :
1. DoR signifie Definition of Ready.
2. Elle vérifie que la User Story est suffisamment préparée avant le développement.
3. Elle évite de commencer un travail avec des besoins incomplets ou mal compris.
-->

---

## 8. Definition of Done (DoD)

La DoD définit les conditions nécessaires pour considérer une User Story comme terminée.

### Checklist

- Code implémenté.
- Critères d'acceptation respectés.
- Validations fonctionnelles.
- Gestion des erreurs.
- Tests réussis.
- Code relu.
- Modifications intégrées.
- Aucun bug bloquant ou critique.

**Question : cette fonctionnalité est-elle réellement terminée ?**

<!--
Notes présentateur :
1. DoD signifie Definition of Done.
2. Elle garantit que le travail respecte les exigences fonctionnelles et techniques.
3. Une fonctionnalité ne peut pas être considérée comme terminée si les critères de la DoD ne sont pas respectés.
-->

---

## 9. DoR vs DoD

| DoR | DoD |
|---|---|
| Avant le développement | Après le développement |
| Préparation | Réalisation |
| Prête à commencer | Terminée |
| Conditions d'entrée | Conditions de sortie |

**DoR = Ready**

**DoD = Done**

<!--
Notes présentateur :
1. La DoR intervient avant le développement.
2. La DoD intervient lorsque le développement est terminé.
3. Les deux définitions garantissent une meilleure organisation et une meilleure qualité.
-->

---

## 10. Conclusion

| Notion | Objectif |
|---|---|
| Product Backlog | Organiser les besoins |
| Story Points | Estimer l'effort |
| Fibonacci | Faciliter l'estimation |
| MoSCoW | Prioriser les fonctionnalités |
| DoR | Vérifier la préparation |
| DoD | Garantir la qualité |

### Bien organiser le travail, c'est développer les bonnes fonctionnalités au bon moment.

<!--
Notes présentateur :
1. Le Product Backlog organise les besoins du produit.
2. Les Story Points et MoSCoW permettent de mieux estimer et prioriser le travail.
3. La DoR et la DoD garantissent que les fonctionnalités sont bien préparées et correctement terminées.
-->
