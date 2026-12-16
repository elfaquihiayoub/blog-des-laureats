# User Flow — Page d'accueil du Blog des Lauréats

## 1. Acteurs et objectifs

| Acteur | Objectif sur la page d'accueil |
|---|---|
| **Youssef — Apprenant** | Trouver des conseils sur les stages et l'insertion professionnelle, puis découvrir le parcours d'un lauréat. |
| **Sara — Lauréate** | Accéder à son espace pour se connecter et gérer ses articles. |
| **Visiteur extérieur / recruteur** | Découvrir les articles et consulter les profils des lauréats. |

*Le parcours de Karim (formateur/modérateur) n'est pas représenté ici : il concerne l'espace de modération, pas la page d'accueil publique.*

## 2. Diagramme du parcours utilisateur

Le parcours se limite aux actions essentielles : accéder à l'espace Lauréat ou explorer les articles, puis consulter un article ou le profil de son auteur.

```mermaid
flowchart TD
    A[Accueil /] --> B[Découvrir le blog : Navbar et Hero]
    B --> C{Action de l'utilisateur ?}

    C -->|Espace Lauréat - Sara| D[Accéder à /login]
    C -->|Explorer les articles - Youssef / visiteur| E[Rechercher ou filtrer par catégorie]

    E --> F{Articles trouvés ?}
    F -->|Non| G[Afficher l'état vide]
    G --> H[Réinitialiser les filtres]
    H --> E

    F -->|Oui| I[Afficher les cartes et la pagination]
    I --> J{Que consulter ?}
    J -->|Article| K[Ouvrir la modale de lecture rapide]
    J -->|Auteur| L[Consulter la fiche du lauréat]
```

## 3. Description des étapes

- **Navbar :** affiche le logo, les liens de navigation et le bouton **Espace Lauréat** qui mène à `/login`.
- **Hero Section :** présente la mission du blog et propose un bouton pour découvrir les articles.
- **Recherche et filtres :** permettent de rechercher un sujet ou de choisir une catégorie.
- **Cartes d'articles :** présentent le titre, un court extrait, la catégorie et le nom de l'auteur. Un clic permet de lire l'article ou de consulter son auteur.
- **Pagination :** permet de parcourir les autres pages lorsque les articles sont nombreux.

## 4. Cas particuliers

- **Aucun résultat :** afficher « Aucun article ne correspond à votre recherche » et proposer de réinitialiser les filtres.
- **Mobile :** regrouper la navigation dans un menu compact, afficher une carte par ligne et permettre aux filtres de défiler horizontalement.
- **Erreur de chargement :** afficher un message simple et proposer de réessayer.

## 5. Résultat attendu

Le diagramme couvre les deux parcours essentiels de la page d'accueil : l'accès de Sara à `/login` et l'exploration des articles par Youssef ou un visiteur, avec les cas de lecture, de consultation d'un profil et d'absence de résultats.
