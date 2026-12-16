
# User Flow — Annuaire de Podcasts

```mermaid
flowchart TD
    A[Visiteur] --> B[Page d'accueil]
    B --> C[Rechercher un podcast par nom]
    C --> D{Podcasts trouvés ?}

    D -->|Oui| E[Afficher les podcasts correspondants]
    E --> F[Sélectionner un podcast]
    F --> G[Page détails du podcast]

    D -->|Non| H[Afficher aucun résultat trouvé]
    H --> I[Afficher les podcasts disponibles]
    I --> B
```
