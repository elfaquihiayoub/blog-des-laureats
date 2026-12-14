
# Fiche de synthèse — Vision Produit et besoins

## 1. POV

Le POV est la description du problème à résoudre, de l'utilisateur concerné et du besoin à satisfaire.

**Structure :**

> Nous avons observé que [groupe d'utilisateurs] rencontre [problème]. Nous pensons que [solution] permettra de [bénéfice].

### Exemple

Dans une application de tâches, les utilisateurs oublient facilement leurs travaux lorsque les tâches ne sont pas organisées. Nous pensons qu'une liste avec les tâches, les priorités et les dates de réalisation aidera les utilisateurs à mieux gérer leur travail.

### Application au Blog des Lauréats

Nous avons observé que les apprenants peuvent avoir du mal à découvrir les parcours professionnels des anciens apprenants. Nous pensons qu'un blog regroupant les articles publiés permettra aux visiteurs de trouver facilement des témoignages et des conseils utiles.

## 2. Product Goal

Le Product Goal indique le résultat à atteindre à moyen terme. Il décrit une situation concrète que le produit doit permettre d'obtenir.

### Exemple

> Permettre à chaque utilisateur de créer, organiser et suivre ses tâches depuis une application simple.

### Application au Blog des Lauréats

> Mettre à disposition une plateforme qui permet aux lauréats vérifiés de publier leurs parcours et aux visiteurs de consulter les articles publiés.

## 3. User Story INVEST

Une User Story décrit une fonctionnalité du point de vue d'un utilisateur. Elle doit respecter le format suivant :

> En tant que [utilisateur], je veux [action], afin de [bénéfice].

INVEST permet de vérifier la qualité d'une User Story :

- **I — Indépendante :** la User Story peut être réalisée sans dépendre trop fortement d'une autre.
- **N — Négociable :** les détails peuvent être discutés avec l'équipe et le Product Owner.
- **V — Valuable :** la fonctionnalité apporte une valeur à l'utilisateur.
- **E — Estimable :** l'équipe peut estimer le travail nécessaire.
- **S — Small :** la fonctionnalité est assez petite pour être réalisée dans un sprint.
- **T — Testable :** des critères permettent de vérifier son bon fonctionnement.

Les critères d'acceptation indiquent clairement les résultats attendus. Ils doivent être vérifiables par un test ou une démonstration.

## 4. User Stories du Blog des Lauréats

### US-01 — Lire les articles publiés

**En tant que** visiteur, **je veux** consulter la liste des articles publiés, **afin de** découvrir les parcours des lauréats.

**Critères d'acceptation :**

1. La page affiche uniquement les articles dont le statut est publié.
2. Chaque article affiche au minimum le titre, le nom du lauréat et la catégorie.
3. Un message indique que le catalogue est vide lorsqu'aucun article n'est publié.
4. Un visiteur peut ouvrir un article sans créer de compte.

### US-02 — Publier un article vérifié

**En tant que** lauréat vérifié, **je veux** créer et publier un article, **afin de** partager mon parcours professionnel.

**Critères d'acceptation :**

1. Seul un lauréat dont le compte est vérifié peut accéder au formulaire de publication.
2. Le formulaire refuse l'enregistrement si le titre, le contenu ou la catégorie sont absents.
3. Après l'enregistrement, l'article apparaît dans le catalogue avec le statut prévu.
4. Un lauréat non vérifié ne peut pas publier d'article.

