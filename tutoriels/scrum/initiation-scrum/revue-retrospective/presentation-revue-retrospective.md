---
marp: true
theme: gaia
paginate: true
size: 16:9
title: Valider l'incrément, Sprint Review et Rétrospective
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


# Sprint Review
# & Rétrospective

### Valider l'incrément et améliorer le prochain Sprint

**Projet :** Podcast Directory Management

**Présenté par :** Ayoub Elfaquihi

**Encadrant** : ES-SARRAJ Fouad

<div class="cover-brand">
  <img src="../../../../presentations/assets/solicode.png" width="220" height="58" alt="Logo Solicode">
  <img src="../../../../presentations/assets/ofppt.png" width="90" height="90" alt="Logo OFPPT">
</div>
<!-- Notes présentateur:
1. Présenter le sujet : la clôture d'un Sprint avec la Review et la Rétrospective.
2. Préciser que l'exemple concerne le projet Podcast Directory Management.
3. Annoncer que le Sprint 1 porte sur le CRUD des thématiques.
-->

---

# Objectifs de la séance

À la fin de cette séance, nous saurons :

- Présenter un incrément fonctionnel en direct.
- Vérifier la Definition of Done.
- Recueillir et exploiter les feedbacks.
- Animer une rétrospective.
- Définir des actions mesurables pour le Sprint 2.

<!-- Notes présentateur:
1. Expliquer que la séance porte sur la clôture d'un Sprint.
2. Présenter les deux objectifs principaux : évaluer le produit et améliorer le travail.
3. Annoncer l'application pratique au projet individuel.
-->

---

# 1. Sprint Review vs Rétrospective

| Sprint Review | Sprint Retrospective |
|---|---|
| Axée sur le produit | Axée sur l'équipe et le travail |
| Présenter l'incrément | Analyser le Sprint |
| Recueillir des feedbacks | Identifier les améliorations |
| Ajuster le Product Backlog | Préparer un plan d'actions |

**Review :** Qu'avons-nous livré ?

**Rétrospective :** Comment pouvons-nous mieux travailler ?

<!-- Notes présentateur:
1. La Sprint Review permet d'évaluer le résultat du Sprint.
2. La Rétrospective permet d'évaluer la façon dont le travail a été réalisé.
3. Les deux événements sont complémentaires et ne doivent pas être confondus.
-->

---

# 2. Préparer la démonstration

**Projet :** Podcast Directory Management

**Incrément du Sprint 1 :** CRUD des thématiques.

Scénarios de démonstration :

1. Ajouter une thématique « Technologie ».
2. Modifier sa description.
3. Consulter la liste des thématiques.
4. Supprimer une thématique.

**Principe :** montrer l'application fonctionnelle, pas seulement des captures d'écran.

<!-- Notes présentateur:
1. Présenter l'incrément développé pendant le Sprint 1.
2. Expliquer que la démonstration utilise des scénarios proches d'un usage réel.
3. Préciser que les résultats présentés sont une simulation pour la soutenance.
-->

---

# 3. Vérifier la Definition of Done

Avant de valider l'incrément :

- Modèle et migration créés.
- CRUD fonctionnel.
- Validation des données.
- Données enregistrées dans MySQL.
- Interface testée.
- Aucun bug bloquant dans les scénarios présentés.

**Un élément non conforme à la DoD ne peut pas être considéré comme terminé.**

<!-- Notes présentateur:
1. Définir la DoD comme une liste de conditions nécessaires pour terminer une fonctionnalité.
2. Vérifier les critères pendant la démonstration.
3. Expliquer que la validation repose sur des résultats observables.
-->

---

# 4. Collecter les feedbacks

**Utilisateur externe simulé : un auditeur.**

| Feedback | Ajustement |
|---|---|
| Rechercher une thématique rapidement | Compléter US-06 |
| Voir le nombre d'épisodes | Ajouter une User Story |
| Confirmer avant suppression | Compléter US-01 |

Les feedbacks permettent d'adapter le **Product Backlog** aux besoins réels.

<!-- Notes présentateur:
1. Demander à l'utilisateur de réagir après avoir testé l'application.
2. Noter chaque remarque de manière claire.
3. Transformer les remarques pertinentes en éléments du Product Backlog.
-->

---

# 5. Sprint Retrospective

Analyser le Sprint avec trois questions :

**1. Qu'est-ce qui a bien fonctionné ?**
- Le CRUD des thématiques a été réalisé.
- Les fonctionnalités sont séparées.

**2. Qu'est-ce qui n'a pas bien fonctionné ?**
- Critères d'acceptation parfois imprécis.
- Tests réalisés tardivement.

**3. Que faut-il améliorer ?**
- Mieux préparer les tâches.
- Tester progressivement.
- Suivre les blocages.

<!-- Notes présentateur:
1. Commencer par les réussites pour créer un échange constructif.
2. Identifier les difficultés sans chercher à désigner un responsable.
3. Transformer les problèmes identifiés en améliorations concrètes.
-->

---

# 6. Plan d'actions — Sprint 2

| Action | Responsable | Mesure |
|---|---|---|
| Définir les critères et la DoD avant le développement | Ayoub | 100 % des User Stories préparées |
| Tester chaque fonctionnalité avant validation | Ayoub | 100 % des scénarios passent |
| Suivre et traiter les blocages rapidement | Ayoub | Résolution en moins d'un jour ouvré |

**Chaque action possède un responsable et un indicateur mesurable.**

<!-- Notes présentateur:
1. Présenter les trois actions prioritaires retenues.
2. Expliquer que chaque action est attribuée à un responsable.
3. Montrer comment les indicateurs permettront de vérifier leur application au Sprint 2.
-->

---

# 7. Résultat attendu

<grid>
  <div>

  **Sprint Review**

  - Incrément présenté.
  - DoD vérifiée.
  - Feedbacks collectés.
  - Product Backlog ajusté.

  </div>
  <div>

  **Rétrospective**

  - Réussites identifiées.
  - Difficultés analysées.
  - Trois actions définies.
  - Sprint 2 mieux préparé.

  </div>
</grid>

<!-- Notes présentateur:
1. Résumer les résultats de la Sprint Review.
2. Résumer les résultats de la Rétrospective.
3. Souligner que les deux événements contribuent à l'amélioration continue du produit et du travail.
-->

---

<!-- _class: lead -->

# Merci !

### Des feedbacks utiles, une équipe qui progresse.

**Podcast Directory Management**

**Ayoub Elfaquihi — Solicode Tanger**

<!-- Notes présentateur:
1. Remercier les participants pour leur attention.
2. Inviter les participants à poser leurs questions.
3. Conclure sur l'importance de l'amélioration continue dans Scrum.
-->