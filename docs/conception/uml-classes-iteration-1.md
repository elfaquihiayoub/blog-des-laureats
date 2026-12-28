# Diagramme de classes — Blog des Lauréats

- **Phase :** Conception (vue statique)
- **Itération :** 1 (Sprint 1)
- **Source :** `docs/analyse/uml-cas-sprint-1-iteration-1.md`

Au Sprint 1, une seule entité métier est modélisée : `Article`. Le diagramme est 100 % statique : aucune classe technique de service n'y apparaît (les échanges entre composants relèvent du diagramme de séquence, vue dynamique).

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```

## Attributs

- `title`, `excerpt`, `content` : le titre, le résumé affiché sur la page d'accueil (UC1.1) et le contenu complet lu sur la page de détail (UC1.2).
- `slug` : identifiant lisible de l'article dans l'URL.
- `author_name`, `reading_time` : informations affichées avec l'article.
- `is_published`, `published_at` : seuls les articles publiés (`is_published = true`) sont visibles, les plus récents d'abord selon `published_at` ; un article non publié ou inexistant renvoie une erreur 404.

Ce diagramme évoluera par itération : au Sprint 2, une nouvelle version `uml-classes-iteration-2.md` sera créée sans toucher à l'Itération 1.
