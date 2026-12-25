# Diagramme de contexte — Blog des Lauréats

- **Phase :** Analyse
- **Itération :** 1 (Sprint 1)
- **Source :** `docs/analyse/personas.md`, `scrum/product-backlog.md`

Le Blog des Lauréats est représenté comme une boîte noire : seuls ses échanges avec les acteurs externes sont montrés, sans son fonctionnement interne.

```mermaid
usecase-beta
    Blog[Blog des Lauréats]
    actor Visiteur("Visiteur / Apprenant (Youssef)")
    actor Auteur("Lauréat Auteur (Sara)")
    actor Moderateur("Modérateur / Admin (Karim)")
    Visiteur -- Consulte les articles -- Blog
    Auteur -- Rédige et suit ses articles -- Blog
    Moderateur -- Modère les articles et catégories -- Blog
```

## Acteurs externes

- **Visiteur / Apprenant (Youssef) :** consulte les articles publiés pour préparer son stage et son insertion professionnelle. Au Sprint 1, c'est l'acteur de US-01 et US-02, sans compte.
- **Lauréat Auteur (Sara) :** rédige ses articles d'expérience, les enregistre en brouillon et les soumet à validation.
- **Modérateur / Admin (Karim) :** modère les articles et les catégories avant publication.

Ce diagramme évoluera par itération : une nouvelle version ne sera créée que si un acteur externe est ajouté ou modifié, avec le numéro du Sprint concerné.
