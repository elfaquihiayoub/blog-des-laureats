
# Fiche technique — Vision Produit et expression des besoins

**Projet :** Annuaire de Podcasts  
**Atelier :** Initiation Scrum — Vision et besoins

## 1. Vision Produit (Product Vision)

### Problème identifié

Les auditeurs peuvent avoir des difficultés à découvrir des podcasts et des épisodes correspondant à leurs centres d'intérêt lorsque les contenus sont dispersés ou mal organisés.

De leur côté, les administrateurs ont besoin d'un espace centralisé pour gérer et mettre à jour les informations du catalogue.

### Vision

> L'Annuaire de Podcasts permet aux auditeurs de découvrir facilement des épisodes classés par thématique et aux administrateurs de gérer un catalogue organisé de podcasts, d'animateurs et de thématiques.

### Valeur apportée

- **Auditeurs :** découvrir et consulter facilement des podcasts.
- **Administrateurs :** organiser et maintenir les informations du catalogue depuis une interface centralisée.

---

## 2. Personas

Un Persona est un profil fictif représentant un type d'utilisateur. Il permet de comprendre ses objectifs, ses besoins et ses contraintes.

### Persona 1 — Youssef, auditeur

| Élément | Description |
|---|---|
| Profil | Étudiant de 22 ans |
| Objectif | Trouver rapidement des épisodes intéressants |
| Besoins | Parcourir le catalogue, consulter les détails et découvrir les contenus par thématique |
| Motivations | Apprendre, se divertir et découvrir de nouveaux sujets |
| Contraintes | Peu de temps disponible et besoin d'une navigation simple |

### Persona 2 — Sara, administratrice

| Élément | Description |
|---|---|
| Profil | Administratrice de 28 ans |
| Objectif | Garder les informations du catalogue correctes et organisées |
| Besoins | Ajouter, consulter, modifier et supprimer les épisodes, animateurs et thématiques |
| Motivations | Proposer un annuaire fiable et bien structuré |
| Contraintes | Gérer les informations rapidement et éviter les données incomplètes |

### Différence entre les Personas

Youssef utilise principalement les fonctionnalités de consultation, tandis que Sara utilise les fonctionnalités d'administration.

Cette différence influence les fonctionnalités et les interfaces de l'application.

---

## 3. User Stories et critères d'acceptation

Une User Story décrit une fonctionnalité du point de vue de l'utilisateur.

**Structure standard :**

> En tant que [utilisateur], je veux [action], afin de [bénéfice].

Les critères d'acceptation définissent les conditions vérifiables permettant de confirmer que la fonctionnalité fonctionne correctement.

### US-01 — Consulter le catalogue

**En tant qu'** auditeur, **je veux** consulter la liste des épisodes disponibles, **afin de** découvrir les contenus proposés.

**Critères d'acceptation :**

1. La page du catalogue affiche les épisodes enregistrés.
2. Chaque épisode présente au minimum son titre et sa thématique.
3. Si aucun épisode n'est disponible, un message indique que le catalogue est vide.

### US-02 — Découvrir les épisodes par thématique

**En tant qu'** auditeur, **je veux** choisir une thématique, **afin de** trouver des épisodes sur un sujet qui m'intéresse.

**Critères d'acceptation :**

1. La liste des thématiques disponibles est affichée.
2. Lorsqu'une thématique est sélectionnée, seuls les épisodes associés sont affichés.
3. Si aucun épisode ne correspond à la thématique choisie, un message adapté est affiché.

### US-03 — Consulter les détails d'un épisode

**En tant qu'** auditeur, **je veux** consulter les informations d'un épisode, **afin de** comprendre son contenu avant de le choisir.

**Critères d'acceptation :**

1. Chaque épisode permet d'accéder à une page ou une vue de détails.
2. Les détails affichent le titre, la description, la thématique et l'animateur associé lorsqu'ils sont renseignés.
3. Si l'épisode n'existe pas, un message d'erreur est affiché.

### US-04 — Gérer les épisodes

**En tant qu'** administratrice, **je veux** créer, consulter, modifier et supprimer des épisodes, **afin de** maintenir le catalogue à jour.

**Critères d'acceptation :**

1. L'administratrice peut enregistrer un épisode avec des champs obligatoires valides.
2. Un épisode enregistré apparaît dans la liste du catalogue.
3. L'administratrice peut modifier un épisode et retrouver les nouvelles informations après l'enregistrement.
4. Avant la suppression d'un épisode, une confirmation est demandée.

### US-05 — Gérer les animateurs et les thématiques

**En tant qu'** administratrice, **je veux** gérer les animateurs et les thématiques, **afin de** classer correctement les épisodes et d'associer les bonnes informations.

**Critères d'acceptation :**

1. L'administratrice peut ajouter, consulter, modifier et supprimer un animateur.
2. L'administratrice peut ajouter, consulter, modifier et supprimer une thématique.
3. Les formulaires refusent l'enregistrement lorsque les champs obligatoires sont absents ou invalides.
4. Les épisodes peuvent être associés à un animateur et à une thématique existants.

---

## 4. MVP — Minimum Viable Product

### Définition

Le MVP (Minimum Viable Product) est la première version utilisable d'une application qui contient uniquement les fonctionnalités essentielles pour apporter de la valeur aux utilisateurs.

L'objectif est de développer les fonctionnalités prioritaires, tester le produit et recueillir les retours des utilisateurs avant d'ajouter d'autres fonctionnalités.

### Fonctionnalités incluses dans le MVP

| Fonctionnalité | Utilisateur | Priorité |
|---|---|---|
| Consulter la liste des épisodes | Auditeur | Essentielle |
| Consulter les détails d'un épisode | Auditeur | Essentielle |
| Parcourir les épisodes par thématique | Auditeur | Essentielle |
| CRUD des épisodes | Administrateur | Essentielle |
| CRUD des animateurs | Administrateur | Essentielle |
| CRUD des thématiques | Administrateur | Essentielle |
| Validation des formulaires | Administrateur | Essentielle |

### Fonctionnalités reportées aux versions futures

- Ajouter des épisodes aux favoris.
- Publier des avis ou des commentaires.
- Proposer des recommandations personnalisées.
- Ajouter des statistiques avancées pour l'administration.
- Ajouter des notifications.

### Justification des choix

Les fonctionnalités du MVP couvrent les deux besoins fondamentaux :

- Permettre aux auditeurs de découvrir les contenus.
- Permettre aux administrateurs de maintenir le catalogue.

Les fonctionnalités reportées améliorent l'expérience utilisateur, mais ne sont pas indispensables pour lancer une première version utile.

---

## 5. Priorisation et périmètre

La priorité est donnée aux fonctionnalités qui apportent directement de la valeur aux utilisateurs et qui sont nécessaires au fonctionnement de base du produit.

Le CRUD des thématiques constitue une première étape de réalisation :

- Les thématiques structurent le catalogue.
- Elles permettent de classer les épisodes.
- Elles préparent la navigation par catégorie.

---

## 6. Conclusion

La Vision Produit donne une direction commune au projet.

Les Personas représentent les utilisateurs ciblés.

Les User Stories décrivent leurs besoins.

Les critères d'acceptation rendent ces besoins vérifiables.

Enfin, le MVP permet de concentrer le développement sur les fonctionnalités essentielles.
