# Cas d'utilisation : Sprint 1 — Blog des Lauréats

- **Phase :** Analyse
- **Vue :** par Sprint (périmètre à développer)
- **Itération :** 1 (Sprint 1)
- **Source :** `sprints/sprint-1.md`, `scrum/product-backlog.md`

Le périmètre fonctionnel du Sprint 1 contient uniquement les deux cas d'utilisation du Visiteur, sans compte : la page d'accueil (US-02) et la lecture d'un article complet (US-01). Aucun cas d'utilisation de l'Auteur ou du Modérateur n'est développé dans ce sprint.

```mermaid
usecase-beta
    actor Visiteur("Visiteur / Apprenant (Youssef)")
    systemBoundary "Périmètre : Sprint 1" {
        UC11(UC1.1 : Consulter la liste des articles publiés)
        UC12(UC1.2 : Lire un article publié complet)
    }
    Visiteur -- UC11
    Visiteur -- UC12
    UC12 ..> UC11 : extend
```

| Cas | User Story | Résultat |
| --- | --- | --- |
| UC1.1 | US-02 (3 pts) | Page d'accueil : derniers articles publiés (`published_at`), en cartes (`title`, `excerpt`) |
| UC1.2 | US-01 (3 pts) | Page show article : `title`, `content`, `author_name`, `reading_time` ; non publié/absent → 404 |
