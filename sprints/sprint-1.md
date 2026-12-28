# Sprint 1 — Lire un article publié et voir les derniers articles (US-01 + US-02)

## 1. Informations générales

| Élément | Information |
| --- | --- |
| Projet | Blog des Lauréats |
| Sprint | Sprint 1 — Premières fonctionnalités : page d'accueil et consultation d'un article |
| Niveau d'encadrement | **Découvrir (Imiter)** |
| Branche Git | `sprint1` |
| Product Owner | ES-SARRAJ Fouad |
| Scrum Master | El faquihi Ayoub |
| Équipe de développement | El faquihi Ayoub |
| Date de planification | À compléter avec le Product Owner |
| Période du sprint | À définir avec le Product Owner |
| Statut | Fiche d'engagement — à démarrer après publication des Issues |

### Objectif du Sprint 1 (Sprint Goal)

Permettre à un visiteur de découvrir les derniers articles publiés sur la page d'accueil et de lire un article publié complet du Blog des Lauréats : concevoir les fonctionnalités (UML, ADR-01), créer les données nécessaires, développer la page d'accueil et la page de consultation de l'article sous Laravel (architecture 2 couches : Contrôleur mince → Classe Service, gabarits Blade responsive, gestion de l'erreur 404), les tester, puis clôturer le sprint par la Review et la Rétrospective.

## 2. User Stories engagées

### US-01 — Lire un article complet (Epic 1, 3 pts)

> En tant que visiteur, je veux ouvrir et lire un article complet afin de découvrir le parcours, l'expérience et les conseils d'un lauréat.

- **Epic :** EPIC-01 — Lecture & Recherche (`scrum/product-backlog.md`)
- **Source :** `scrum/product-backlog.md` (branche `sprint1`)
- **Périmètre du Sprint 1 :** article uniquement — aucune autre intégration (pas de catégories ni tags ; l'auteur est le champ `author_name`, pas une relation). Attributs de `Article` (diagramme de classes Itération 1) : `id`, `title`, `slug`, `excerpt`, `content`, `author_name`, `reading_time`, `is_published`, `published_at`. Les résultats finaux sont la **page d'accueil** (liste des derniers articles publiés) et la page **show article**.

### Critères d'acceptation de US-01

- [ ] Un visiteur peut ouvrir un article sans créer de compte.
- [ ] Seuls les articles publiés (`is_published = true`) sont accessibles publiquement.
- [ ] La page affiche le `title`, le `content`, l'`author_name`, le `reading_time` et la date `published_at` de l'article.
- [ ] L'article est lisible sur ordinateur et sur téléphone.

### US-02 — Voir les derniers articles sur l'accueil (Epic 1, 3 pts)

> En tant que visiteur, je veux voir les derniers articles publiés sur la page d'accueil afin de découvrir rapidement les nouvelles expériences des lauréats.

- **Epic :** EPIC-01 — Lecture & Recherche (`scrum/product-backlog.md`)
- **Source :** `scrum/product-backlog.md` (branche `sprint1`)

### Critères d'acceptation de US-02

- [ ] La page d'accueil affiche les articles publiés les plus récents en premier.
- [ ] Chaque carte présente au minimum le `title`, l'`excerpt`, l'`author_name` et le `reading_time`.
- [ ] Un clic sur une carte ouvre l'article complet (page show article, US-01).
- [ ] Les articles non publiés (`is_published = false`) n'apparaissent pas sur la page d'accueil.

> Une User Story décrit le **besoin utilisateur**. Les tâches ci-dessous sont les **tâches techniques** concrètes qui permettent de réaliser ce besoin. Chaque tâche technique est publiée en Issue GitHub et reliée à US-01.

## 3. Découpage de US-01 et US-02 en tâches techniques (Issues GitHub)

Chaque Issue mentionne sa User Story (US-01 ou US-02). Pendant la réalisation, chaque Issue est fermée automatiquement par son commit : le message de commit associé contient `Closes #<numéro>`.

| # | Axe | Issue GitHub (tâche technique US-01) | Message de commit associé |
| --- | --- | --- | --- |
| 1 | Conception | `[US-01][Conception] Diagrammes UML : contexte, cas d'utilisation et classes (Mermaid)` | `docs(conception): diagrammes UML de US-01 (Closes #1)` |
| 2 | Conception | `[US-01][Conception] ADR-01 : architecture 2 couches Contrôleur mince → Classe Service` | `docs(conception): ADR-01 architecture 2 couches pour US-01 (Closes #2)` |
| 3 | Base de données | `[US-01][Base de données] Migration articles (title, slug, excerpt, content, author_name, reading_time, is_published, published_at)` | `feat(database): migration articles pour US-01 (Closes #3)` |
| 4 | Base de données | `[US-01][Base de données] Seeder : articles de démonstration publiés et un non publié` | `feat(database): seeder d'articles de demonstration pour US-01 (Closes #4)` |
| 5 | Back-end | `[US-01][Back-end] Modèle Article et scope publié` | `feat(article): modele Article pour US-01 (Closes #5)` |
| 6 | Back-end | `[US-01][Back-end] ArticleService, ArticleController@show et route publique avec 404 si non publié` | `feat(article): consultation publique d'un article publie pour US-01 (Closes #6)` |
| 7 | Front-end | `[US-01][Front-end] Vue Blade de l'article complet, responsive Tailwind/Preline` | `feat(article): vue Blade responsive de l'article complet pour US-01 (Closes #7)` |
| 8 | Tests | `[US-01][Tests] Tests PHPUnit : article publié 200, non publié 404, accès sans compte` | `test(article): tests de consultation d'article pour US-01 (Closes #8)` |
| 9 | Clôture | `[US-01][Clôture] Vérification de la DoD et préparation de la Sprint Review 1` | `docs(sprint-1): verification DoD et PV de review pour US-01 (Closes #9)` |
| 10 | Clôture | `[US-01][Clôture] Rétrospective du Sprint 1` | `docs(sprint-1): retrospective du Sprint 1 pour US-01 (Closes #10)` |
| 11 | Back-end | `[US-02][Back-end] ArticleService : derniers articles publiés, ArticleController@index et route d'accueil` | `feat(article): liste des derniers articles publies pour US-02 (Closes #11)` |
| 12 | Front-end | `[US-02][Front-end] Vue Blade de la page d'accueil : cartes des derniers articles, responsive Tailwind/Preline` | `feat(article): page d'accueil avec cartes d'articles pour US-02 (Closes #12)` |
| 13 | Tests | `[US-02][Tests] Tests PHPUnit : accueil affiche les articles publiés récents, pas les non publiés` | `test(article): tests de la page d'accueil pour US-02 (Closes #13)` |

> Les Issues #1 à #13 sont publiées sur GitHub : [#1](https://github.com/elfaquihiayoub/blog-des-laureats/issues/1) à [#13](https://github.com/elfaquihiayoub/blog-des-laureats/issues/13). Elles restent ouvertes : chacune sera fermée par le commit de réalisation contenant `Closes #<numéro>`.

### Détail des tâches par axe

#### Conception (UML, ADR-01)

1. **Diagrammes UML (Mermaid)** — diagramme de contexte et cas d'utilisation « Voir les derniers articles publiés » et « Lire un article publié » (acteur : visiteur, sans compte), diagramme de classes limité à `Article` (aucune autre intégration dans ce sprint).
2. **ADR-01** — décision d'architecture : architecture 2 couches (Contrôleur mince → Classe Service) sous Laravel, accès public en lecture seule aux articles `publié`, erreur 404 pour tout article non publié ou inexistant.

#### Base de données

3. **Migration** — table `articles` uniquement, avec les attributs du diagramme de classes Itération 1 (`title`, `slug`, `excerpt`, `content`, `author_name`, `reading_time`, `is_published`, `published_at`), selon la stack MySQL du projet (`docs/cadrage/stack-technique.md`). Aucune autre table ni intégration dans ce sprint.
4. **Seeder** — articles de démonstration publiés (`is_published = true`, avec `slug`, `excerpt`, `author_name`, `reading_time`, `published_at`) et au moins un article non publié pour vérifier qu'il n'est pas accessible publiquement.

#### Back-end

5. **Modèle `Article`** — scope `published` limitant aux articles `is_published = true`. Aucune relation dans ce sprint.
6. **Service + Contrôleur + route (show)** — `ArticleService` récupère un article publié, `ArticleController@show` (contrôleur mince) l'affiche via une route publique ; réponse 404 si l'article n'est pas publié ou n'existe pas. C'est la page *show article*, accessible par son `slug`.
11. **Service + Contrôleur + route (accueil)** — `ArticleService` récupère les articles publiés les plus récents en premier (tri par `published_at`), `ArticleController@index` (contrôleur mince) les affiche via la route d'accueil publique, sans compte.

#### Front-end

7. **Vue Blade (show article)** — page de l'article complet : `title`, `content`, `author_name`, `reading_time`, `published_at` ; mise en page responsive (Tailwind CSS / Preline UI) lisible sur ordinateur et téléphone.
12. **Vue Blade (accueil)** — cartes des derniers articles publiés : `title`, `excerpt`, `author_name`, `reading_time` ; un clic sur une carte ouvre la page show article ; mise en page responsive lisible sur ordinateur et téléphone.

#### Tests

8. **Tests PHPUnit (Feature, show)** — un article publié répond 200 et affiche `title` et `content` sans connexion ; un article non publié répond 404 ; un article inexistant répond 404.
13. **Tests PHPUnit (Feature, accueil)** — la page d'accueil répond 200 sans connexion, affiche les articles publiés les plus récents en premier (`published_at`) et n'affiche aucun article non publié.

#### Clôture

9. **DoD + Sprint Review** — vérifier chaque point de la Definition of Done ci-dessous, démontrer US-01 et US-02 au Product Owner et rédiger `sprints/pv-review-1.md`.
10. **Rétrospective** — rédiger `sprints/retrospective-1.md` : ce qui a bien fonctionné, les difficultés rencontrées et les améliorations pour le Sprint 2.

## 4. Definition of Done (DoD) — Sprint 1 terminé

Le Sprint 1 est considéré comme terminé lorsque les éléments suivants sont vérifiables :

- [ ] Tous les critères d'acceptation de US-01 et US-02 sont remplis et démontrés.
- [ ] Les diagrammes UML et l'ADR-01 sont documentés dans le dépôt.
- [ ] La migration `articles` et le seeder s'exécutent sans erreur sur MySQL.
- [ ] Un visiteur sans compte peut lire un article publié complet sur la page show article (`title`, `content`, `author_name`, `reading_time`, `published_at`).
- [ ] La page d'accueil affiche les articles publiés les plus récents en premier (`published_at`), en cartes (`title`, `excerpt`, `author_name`, `reading_time`), et un clic ouvre l'article complet.
- [ ] Aucun article non publié n'apparaît sur la page d'accueil.
- [ ] Un article non publié ou inexistant renvoie une erreur 404.
- [ ] La page d'accueil et la page de l'article sont lisibles sur ordinateur et sur téléphone.
- [ ] Les tests PHPUnit de US-01 et US-02 passent.
- [ ] Chaque Issue du Sprint 1 est fermée par son commit contenant `Closes #<numéro>`.
- [ ] La Sprint Review 1 est réalisée avec le Product Owner et son PV est rédigé (`sprints/pv-review-1.md`).
- [ ] La Rétrospective du Sprint 1 est rédigée (`sprints/retrospective-1.md`).

## 5. Validation du Sprint 1

| Rôle | Responsable | Validation / Signature |
| --- | --- | --- |
| Équipe de développement | El faquihi Ayoub | À compléter |
| Scrum Master | El faquihi Ayoub | À compléter |
| Product Owner | ES-SARRAJ Fouad | À compléter |

**Date de validation :** à compléter.
