---
marp: true
theme: gaia
paginate: true
size: 16:9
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

  section header,
  section footer {
    font-size: 14px;
    color: #64748b;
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

  section.lead ul {
    font-size: 19px;
    line-height: 1.4;
    margin-top: 1.5em;
  }

  section.cover .cover-brand {
    align-items: center;
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
  }

  section.cover .cover-brand img {
    object-fit: contain;
  }

  section img {
    border-radius: 12px;
    max-height: 470px;
  }
---

<!-- _class: lead cover -->

<div class="cover-brand">
  <img src="../../../../presentations/assets/solicode.png" width="220" height="58" alt="Logo Solicode">
  <img src="../../../../presentations/assets/ofppt.png" width="90" height="90" alt="Logo OFPPT">
</div>

# Comprendre Agile & Scrum
### Une façon progressive de piloter un projet Web

M5 · C.351 · Initiation Scrum

**Apprenant** : El faquihi ayoub  
**Encadrant** : ES-SARRAJ Fouad  
**Établissement** : Solicode Tanger

<!--
- Présenter le sujet et l'objectif de l'atelier.
- Scrum est un cadre Agile utilisé pour organiser le développement.
- Je vais illustrer les notions avec l Annuaire de Podcasts.
-->

---

## Cascade vs Agile

**Cascade :** phases successives, résultat visible surtout à la fin.

**Agile :** cycles courts, livraisons progressives, retours fréquents.

| Cascade | Agile |
|---|---|
| Plan initial détaillé | Plan qui évolue |
| Phases l'une après l'autre | Travail en itérations |
| Feedback tardif | Feedback régulier |

<!--
- En Cascade, les changements peuvent être difficiles et coûteux après une phase terminée.
- Agile accepte que les besoins évoluent et cherche à réagir.
- Agile ne signifie pas absence de plan : le plan est ajusté au fil des apprentissages.
-->

---

## Les 4 valeurs Agile

1. **Individus et interactions** plutôt que processus et outils.
2. **Logiciel fonctionnel** plutôt que documentation exhaustive.
3. **Collaboration client** plutôt que négociation contractuelle.
4. **Adaptation au changement** plutôt que suivi d'un plan.

Les éléments de droite ont de la valeur, mais ceux de gauche sont prioritaires.

<!--
- Ces valeurs viennent du Manifeste Agile.
- Elles encouragent communication, résultat concret et coopération.
- Exemple : plutôt que d'attendre une documentation parfaite, montrer une fonctionnalité et discuter avec les utilisateurs.
-->

---

## Les 3 piliers Scrum

**Transparence** — le travail et les difficultés sont visibles.

**Inspection** — on examine régulièrement le produit et l'avancement.

**Adaptation** — on ajuste le plan ou la méthode selon les observations.

<!--
- Scrum repose sur l'empirisme : apprendre grâce à l'expérience et aux faits.
- Les trois piliers fonctionnent ensemble.
- Exemple : rendre une fonctionnalité visible, la tester avec des utilisateurs, puis améliorer la prochaine version.
-->

---

## Les 3 rôles Scrum

- **Product Owner** : priorise le Product Backlog et maximise la valeur.
- **Scrum Master** : accompagne Scrum, facilite et aide à lever les obstacles.
- **Developers** : construisent un incrément utilisable et s'organisent pour le réaliser.

<!--
- Le PO clarifie ce qui apporte le plus de valeur.
- Le Scrum Master aide l'équipe à utiliser Scrum correctement; ce n'est pas simplement un chef.
- Les Developers réalisent le travail et sont responsables de la qualité de l'incrément.
-->

---

## Les 5 événements Scrum

1. **Sprint** — cycle (1 mois maximum).
2. **Sprint Planning** — décider de l'objectif et du travail.
3. **Daily Scrum** — synchroniser et ajuster (15 min max).
4. **Sprint Review** — inspecter le résultat avec les parties prenantes.
5. **Sprint Retrospective** — améliorer la manière de travailler.

<!--
- Le Sprint contient les quatre autres événements.
- Les événements donnent des occasions régulières d'inspecter et d'adapter.
- La Review porte sur le produit; la Retrospective porte sur l'équipe et son processus.
-->

---

# Exemple : Annuaire de Podcasts

**Objectif :** permettre aux auditeurs de découvrir des podcasts et aux administrateurs de gérer le répertoire.

**Exemples de besoins :**
- En tant qu'auditeur, je veux parcourir les podcasts.
- En tant qu'administrateur, je veux gérer les animateurs.
- En tant qu'administrateur, je veux gérer les thématiques et les épisodes.

**Priorité :** commencer par les fonctionnalités les plus importantes.
<!--

1. Notre projet est un annuaire de podcasts.
2. Les auditeurs peuvent découvrir les podcasts, et les administrateurs gèrent le contenu.
3. Le Product Owner organise les besoins selon leur valeur et l'équipe sélectionne le travail réalisable pendant le Sprint.
-->

---


# Exemple : Sprint 1

**Objectif :** réaliser la gestion des thématiques.

- Ajouter une thématique.
- Afficher la liste des thématiques.
- Modifier une thématique.
- Supprimer une thématique.
- Tester les fonctionnalités.

**Incrément :** une gestion des thématiques fonctionnelle et testée.


<!--

1. Pour le premier Sprint, l'équipe se concentre sur la gestion des thématiques.
2. À la fin du Sprint, l'administrateur peut ajouter, afficher, modifier et supprimer une thématique.
3. Même si l'annuaire n'est pas terminé, cette fonctionnalité constitue déjà un incrément utilisable.
-->

---

## À retenir

**Agile** : travailler par étapes, obtenir des retours et s'adapter.

**Scrum** : un cadre qui organise ce travail avec 3 responsabilités, 5 événements et un incrément utilisable.

### Livrer · Inspecter · Adapter

<!--
- Résumer la différence : Agile est une approche, Scrum est un cadre de travail Agile.
- Le feedback aide à améliorer le produit et à guider les priorités.
- Terminer par l'idée qu'on construit le produit progressivement, en réduisant les risques.
-->
