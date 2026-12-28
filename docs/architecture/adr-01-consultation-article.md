# ADR-01 : Architecture MVC + Couche Service

- **Statut :** Accepté
- **Date :** 2026-12-23
- **Sprint :** Sprint 1 — US-01 (lire un article) et US-02 (derniers articles sur l'accueil)

## Contexte

Les règles métier du Sprint 1 (articles publiés uniquement — `is_published = true`, récents d'abord sur l'accueil selon `published_at`, article non publié ou inexistant → 404) rendraient le Contrôleur trop lourd s'il les contenait avec les requêtes et l'affichage : code difficile à lire, corriger et tester, responsabilité unique non respectée.

## Options envisagées

- **MVC classique :** logique dans le Contrôleur, qui grossit vite et se teste mal.
- **MVC + Service + Repository :** abstraction inutile pour une seule entité (`Article`).
- **MVC + Couche Service (retenue) :** responsabilités séparées, reste simple.

## Décision

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service (Logique métier)"]
    SVC --> MODEL["Modèle (Accès aux données)"]
    MODEL --> DB[("Base de Données")]
    CTRL --> VIEW["Vue (Affichage HTML)"]
```

- **Contrôleur (`ArticleController`) :** reçoit la demande, appelle le Service, renvoie la Vue. Mince : aucune requête, aucune règle métier.
- **Service (`ArticleService`) :** porte les règles métier (publiés uniquement, récents d'abord, 404 si non publié/absent) et demande les données au Modèle.
- **Modèle (`Article`) :** communique avec la base de données MySQL.
- **Vue (Blade) :** affiche l'accueil et l'article complet, responsive ordinateur/téléphone.

Périmètre : article uniquement, aucune autre intégration.

## Conséquences

- **Avantages :** responsabilité unique par couche, Contrôleur léger, règles métier isolées et faciles à tester (PHPUnit).
- **Limites :** un fichier Service en plus pour les cas très simples.
