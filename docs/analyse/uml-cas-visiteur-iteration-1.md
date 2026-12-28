# Cas d'utilisation : Visiteur — Blog des Lauréats

- **Phase :** Analyse
- **Vue :** par Acteur (Visiteur / Apprenant)
- **Itération :** 1 (Sprint 1)
- **Source :** `docs/analyse/uml-contexte-iteration-1.md`, `sprints/sprint-1.md`

Au Sprint 1, le Visiteur (Youssef), sans compte, réalise deux actions : consulter la liste des derniers articles publiés sur la page d'accueil (US-02), puis lire un article publié complet (US-01). Lire un article étend la consultation de la liste : c'est l'action optionnelle qui complète le parcours.

```mermaid
usecase-beta
    actor Visiteur("Visiteur / Apprenant (Youssef)")
    systemBoundary "Cas d'utilisation : Visiteur (Itération 1)" {
        UC11(UC1.1 : Consulter la liste des articles publiés)
        UC12(UC1.2 : Lire un article publié complet)
    }
    Visiteur -- UC11
    Visiteur -- UC12
    UC12 ..> UC11 : extend
```

Règles : seuls les articles publiés (`is_published = true`) sont visibles, les plus récents d'abord sur l'accueil (`published_at`) ; un article non publié ou inexistant renvoie une erreur 404.

Cette vue évoluera par itération : si le Visiteur gagne de nouvelles actions dans un sprint ultérieur, une nouvelle version portera le numéro de ce sprint, sans effacer l'Itération 1.
