# Product Backlog initial — Blog des Lauréats

> **Statut :** proposition initiale à discuter et à valider avec le Product Owner (formateur).  
> Les priorités MoSCoW et les Story Points ci-dessous sont des estimations de départ, pas des décisions déjà validées.

## 1. Règles de construction du backlog

### Format d'une User Story

> **En tant que** [utilisateur], **je veux** [besoin ou fonctionnalité], **afin de** [bénéfice recherché].

### Critères INVEST

Chaque User Story doit être :

- **I — Indépendante :** autant que possible, elle peut être réalisée séparément des autres.
- **N — Négociable :** ses détails peuvent être discutés avec le Product Owner.
- **V — Valorisable :** elle apporte une valeur à un utilisateur ou au produit.
- **E — Estimable :** l'équipe comprend suffisamment le besoin pour l'estimer.
- **S — Small (petite) :** elle peut être réalisée dans un Sprint.
- **T — Testable :** des critères permettent de vérifier son résultat.

Lorsqu'un besoin regroupe plusieurs résultats différents, il est séparé en sous-stories (par exemple US-03a et US-03b). Cela facilite l'estimation et respecte mieux INVEST.

### Estimation en Story Points

L'équipe utilise la suite de Fibonacci demandée : **1, 2, 3, 5, 8**.

Les Story Points représentent l'effort global estimé (complexité, travail et incertitude). Ils ne représentent pas des heures ou des jours. Une estimation de **8** indique une story plus complexe qui pourra être redécoupée après discussion.

### Priorisation MoSCoW

- **Must Have :** indispensable à la première version utilisable.
- **Should Have :** important, mais la première version peut fonctionner sans cette fonctionnalité.
- **Could Have :** utile, à réaliser si la capacité de l'équipe le permet.
- **Won't Have (pour cette version) :** volontairement exclu de la première version.

L'ordre des stories dans chaque catégorie propose un ordre de travail initial. Le Product Owner peut le modifier.

## 2. Epics du projet

| Epic | Objectif | User Stories |
|---|---|---|
| **EPIC-01 — Lecture & Recherche** | Permettre aux visiteurs de découvrir, trouver et lire les articles publiés. | US-01, US-02, US-03a, US-07, US-10, US-12 |
| **EPIC-02 — Auteurs & Profils** | Permettre aux anciens apprenants de demander un compte, de gérer leur profil et rendre les profils visibles. | US-04a, US-04b, US-04c, US-09 |
| **EPIC-03 — Rédaction & Modération** | Permettre aux lauréats vérifiés de gérer leurs articles et organiser leur validation. | US-05a, US-05b, US-06, US-08a |
| **EPIC-04 — Administration & API** | Permettre à l'administration de gérer les catégories, les comptes et les accès, et préparer l'accès aux données par API. | US-03b, US-08b, US-11 |

## 3. Product Backlog ordonné par priorité MoSCoW

Les critères d'acceptation rendent les stories vérifiables. Ils pourront être précisés avec le Product Owner avant leur entrée dans un Sprint.

## Must Have — indispensables pour la première version

### US-01 — Lire un article complet

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que visiteur, je veux ouvrir et lire un article complet afin de découvrir le parcours, l'expérience et les conseils d'un lauréat.
- **Story Points :** **3**
- **Critères d'acceptation :**
  - Un visiteur peut ouvrir un article sans créer de compte.
  - Seuls les articles au statut `publié` sont accessibles publiquement.
  - La page affiche le titre, le contenu, l'auteur et les informations de classement disponibles (catégorie et tags).
  - L'image de l'article est affichée lorsqu'elle existe.
  - L'article est lisible sur ordinateur et sur téléphone.

### US-02 — Voir les derniers articles sur l'accueil

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que visiteur, je veux voir les derniers articles publiés sur la page d'accueil afin de découvrir rapidement les nouvelles expériences des lauréats.
- **Story Points :** **3**
- **Critères d'acceptation :**
  - La page d'accueil affiche les articles publiés les plus récents en premier.
  - Chaque carte présente au minimum le titre, une courte description, l'auteur et la catégorie.
  - Une image est affichée lorsqu'elle est disponible.
  - Un clic sur une carte ouvre l'article complet.

### US-03a — Filtrer les articles par catégorie

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que visiteur, je veux filtrer les articles par catégorie afin de trouver les expériences qui m'intéressent.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Le visiteur peut choisir une catégorie.
  - La liste affiche uniquement les articles publiés appartenant à cette catégorie.
  - Le visiteur peut retirer le filtre et retrouver tous les articles publiés.
  - Un message clair s'affiche lorsqu'aucun article ne correspond.

### US-03b — Gérer les catégories

- **Epic :** EPIC-04 — Administration & API
- **User Story :** En tant qu'administrateur, je veux créer, modifier et supprimer les catégories afin de garder les articles organisés.
- **Story Points :** **3**
- **Critères d'acceptation :**
  - L'administrateur peut créer une catégorie et modifier son nom ou sa description.
  - L'administrateur peut supprimer une catégorie qui n'est utilisée par aucun article.
  - Une catégorie déjà utilisée ne peut pas être supprimée sans traitement préalable des articles associés.
  - Les catégories disponibles sont proposées lors de la rédaction d'un article.

### US-04a — Demander un compte lauréat

- **Epic :** EPIC-02 — Auteurs & Profils
- **User Story :** En tant qu'ancien apprenant de Solicode, je veux envoyer une demande de création de compte afin de pouvoir devenir auteur après vérification de mon statut.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Le formulaire permet à l'ancien apprenant d'envoyer les informations demandées.
  - Après l'envoi, la demande possède un statut en attente de vérification.
  - Le demandeur reçoit une confirmation que sa demande a été envoyée.
  - Il ne peut pas publier d'article avant la vérification de son compte.

### US-04b — Se connecter à son compte

- **Epic :** EPIC-02 — Auteurs & Profils
- **User Story :** En tant que lauréat dont le compte a été vérifié, je veux me connecter afin d'accéder à mon espace auteur.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Un lauréat vérifié peut se connecter avec ses identifiants.
  - Un compte non vérifié ne peut pas accéder aux fonctions de publication.
  - Un message adapté est affiché lorsque les identifiants sont incorrects.
  - Le lauréat peut se déconnecter.

### US-04c — Modifier son profil lauréat

- **Epic :** EPIC-02 — Auteurs & Profils
- **User Story :** En tant que lauréat connecté, je veux modifier mon profil professionnel afin de présenter mon parcours et mes compétences aux visiteurs et aux recruteurs.
- **Story Points :** **3**
- **Critères d'acceptation :**
  - Le lauréat peut modifier les informations de son profil.
  - Le profil peut présenter une biographie, une formation, des expériences, des compétences et des projets.
  - Le lauréat peut renseigner ou mettre à jour son CV.
  - Les modifications enregistrées apparaissent sur son profil public.

### US-05a — Rédiger et modifier un article avec des tags

- **Epic :** EPIC-03 — Rédaction & Modération
- **User Story :** En tant que lauréat vérifié, je veux rédiger et modifier mes articles avec des tags afin de partager et organiser mes expériences professionnelles.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - Le lauréat peut créer un article avec un titre et un contenu.
  - L'article peut présenter la formation suivie, la situation professionnelle actuelle, les difficultés rencontrées et les conseils aux apprenants.
  - Le lauréat peut ajouter une image et associer des tags à son article.
  - Le lauréat peut modifier uniquement ses propres articles.
  - Un article enregistré comme brouillon n'est pas visible publiquement.

### US-05b — Supprimer son propre article

- **Epic :** EPIC-03 — Rédaction & Modération
- **User Story :** En tant que lauréat vérifié, je veux supprimer l'un de mes articles afin de retirer un contenu que je ne souhaite plus conserver.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Le lauréat peut demander la suppression de ses propres articles.
  - Une confirmation est demandée avant la suppression.
  - Un lauréat ne peut pas supprimer l'article d'un autre auteur.

### US-06 — Gérer le cycle de validation d'un article

- **Epic :** EPIC-03 — Rédaction & Modération
- **User Story :** En tant que lauréat vérifié, je veux soumettre mes brouillons et suivre le statut de mes articles afin de savoir où en est leur publication.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - Un article peut être enregistré au statut `brouillon`.
  - Le lauréat peut soumettre son brouillon, qui passe au statut `en attente`.
  - Le lauréat peut consulter le statut de chacun de ses articles.
  - Après validation par l'administrateur, l'article passe au statut `publié`.
  - Un administrateur peut faire passer un article publié au statut `archivé`.
  - Seuls les articles au statut `publié` apparaissent dans les espaces publics.

### US-07 — Rechercher et filtrer sans recharger la page

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que visiteur, je veux rechercher des articles et ajuster les filtres sans recharger la page afin de trouver rapidement un contenu adapté à mes besoins.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - Le visiteur peut rechercher un article par mots-clés.
  - Les résultats peuvent être filtrés par catégorie et, si le champ est retenu pour les articles, par niveau.
  - La liste des résultats se met à jour sans rechargement complet de la page.
  - Un état de chargement et un message en cas de résultat vide sont affichés.
  - Le filtre par âge n'est pas inclus tant que le besoin signalé dans les personas n'a pas été confirmé.

### US-08a — Modérer les articles

- **Epic :** EPIC-03 — Rédaction & Modération
- **User Story :** En tant qu'administrateur, je veux consulter les articles en attente et décider de leur publication afin de garantir la qualité des contenus visibles sur le blog.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - L'administrateur peut consulter la liste des articles en attente.
  - Il peut ouvrir un article et examiner son contenu avant décision.
  - Il peut valider un article en attente pour le publier.
  - Il peut archiver un article déjà publié.
  - Un article en attente n'est pas visible dans la partie publique.
  - L'administrateur peut également gérer les articles conformément à son rôle.

### US-08b — Vérifier les comptes et gérer les rôles

- **Epic :** EPIC-04 — Administration & API
- **User Story :** En tant qu'administrateur, je veux vérifier les demandes des anciens apprenants et gérer les rôles des utilisateurs afin de réserver la publication aux lauréats autorisés.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - L'administrateur peut consulter les demandes de compte en attente.
  - Il peut vérifier manuellement le statut d'un ancien apprenant et activer son compte comme lauréat.
  - Il peut gérer les comptes utilisateurs et leurs rôles selon les permissions prévues.
  - Seuls les lauréats vérifiés peuvent créer, modifier et supprimer leurs propres articles.
  - Les visiteurs peuvent lire les contenus publiés sans compte.

## Should Have — importantes, mais non bloquantes pour le socle initial

### US-09 — Consulter l'annuaire des lauréats

- **Epic :** EPIC-02 — Auteurs & Profils
- **User Story :** En tant que visiteur, apprenant ou recruteur, je veux consulter un annuaire des lauréats afin de découvrir leurs profils et leurs compétences.
- **Story Points :** **5**
- **Critères d'acceptation :**
  - Un visiteur peut consulter la liste des profils publics des lauréats.
  - Il peut ouvrir un profil pour consulter les informations professionnelles rendues publiques.
  - Les profils affichés appartiennent à des comptes lauréats vérifiés et actifs.

### US-10 — Afficher le temps de lecture

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que lecteur, je veux voir une estimation du temps de lecture avant d'ouvrir ou de terminer un article afin de choisir plus facilement le contenu qui me convient.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Une estimation du temps de lecture est calculée à partir du contenu de l'article.
  - Cette estimation est affichée sur la carte ou la page de l'article.
  - L'estimation est mise à jour lorsque le contenu change.

### US-11 — Fournir une API JSON avec Laravel Sanctum

- **Epic :** EPIC-04 — Administration & API
- **User Story :** En tant que développeur de l'application mobile, je veux accéder aux articles publiés et aux données nécessaires via une API JSON afin de permettre la consultation du blog depuis l'application mobile.
- **Story Points :** **8**
- **Critères d'acceptation :**
  - L'API fournit les données nécessaires à la consultation des articles publiés et de leurs catégories.
  - Les réponses sont structurées en JSON.
  - Les routes publiques de consultation ne donnent accès qu'aux contenus publiés.
  - Les routes qui nécessitent une authentification sont protégées avec Laravel Sanctum.
  - L'API ne permet pas à l'application mobile de rédiger des articles, de gérer les comptes ou d'administrer le blog.

> **Point à valider avec le Product Owner :** la note de cadrage inclut une application mobile de consultation. Si cette application doit être livrée dans la même première version, US-11 (et les écrans mobiles de consultation) devra probablement être remontée en **Must Have** plutôt qu'en Should Have.

## Could Have — utiles si la capacité de l'équipe le permet

### US-12 — Partager un article

- **Epic :** EPIC-01 — Lecture & Recherche
- **User Story :** En tant que lecteur, je veux partager le lien d'un article afin de faire découvrir cette expérience à d'autres personnes.
- **Story Points :** **2**
- **Critères d'acceptation :**
  - Le lecteur peut copier le lien public d'un article publié.
  - Le lien partagé ouvre directement l'article concerné.
  - Le partage ne donne pas accès aux brouillons ou aux articles archivés.

## Won't Have — exclus de la première version

Les éléments suivants sont exclus du périmètre de la première version, conformément à la note de cadrage :

- Messagerie instantanée entre les utilisateurs.
- Paiement en ligne.
- Fonctionnalités complexes de réseau social.
- Rédaction ou modification d'articles depuis l'application mobile.
- Modération, administration ou gestion des comptes depuis l'application mobile.

Le filtre par âge mentionné dans un persona est également laissé en attente de confirmation ; il n'est pas planifié dans ce backlog initial.

## 4. Synthèse des estimations

| Priorité | Nombre de sous-stories estimées | Total provisoire |
|---|---:|---:|
| Must Have | 13 | 45 points |
| Should Have | 3 | 15 points |
| Could Have | 1 | 2 points |
| **Total** | **17** | **62 points** |

Les totaux sont indicatifs. Ils devront être revus par l'équipe après discussion des stories avec le Product Owner.

## 5. Validation avec le Product Owner

À vérifier pendant la séance de validation :

- Les trois profils et leurs besoins correspondent-ils à la vision et aux personas ?
- Les fonctionnalités classées Must Have sont-elles indispensables à la première version ?
- L'application mobile doit-elle être livrée dans la première version ? Si oui, confirmer la priorité de US-11 et ajouter les stories nécessaires pour ses écrans de consultation.
- Le niveau d'un article doit-il être un champ permettant le filtrage ?
- Les règles exactes de validation, d'archivage et de suppression des articles sont-elles confirmées ?
- Les Story Points et l'ordre des stories sont-ils acceptés par l'équipe et le Product Owner ?

| Rôle | Nom / Groupe | Validation |
|---|---|---|
| Équipe de développement | Équipe projet | __________________ |
| Product Owner | Formateur | __________________ |

**Date de validation :** __________________

## 6. Documents de référence

- `docs/cadrage/note-cadrage.md`
- `docs/produit/vision-produit.md`
- `docs/analyse/personas.md`
