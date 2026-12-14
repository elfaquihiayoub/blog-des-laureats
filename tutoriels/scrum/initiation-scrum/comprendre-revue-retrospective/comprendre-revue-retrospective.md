# Fiche de synthèse — Clôturer un Sprint

## Travail à faire

Appliquer les notions de Sprint Review et de Sprint Retrospective au projet individuel Blog des Lauréats.

## 1. Les deux réunions de fin de Sprint

### Sprint Review : vérifier le produit

La Sprint Review permet de présenter au Product Owner l'incrément terminé durant le Sprint.

Elle répond à la question : « Est-ce que nous avons réalisé une fonctionnalité utile et conforme ? »

Pendant cette réunion :

- l'apprenant présente une démonstration dans l'application ;
- le Product Owner utilise les critères d'acceptation ;
- les feedbacks sont recueillis ;
- le résultat est accepté ou renvoyé pour correction.

Un incrément terminé peut être démontré, testé et intégré au produit.

### Sprint Retrospective : améliorer le travail

La Sprint Retrospective permet d'évaluer le déroulement du Sprint sans modifier directement le produit.

Elle répond à la question : « Comment travailler mieux au prochain Sprint ? »

Chaque membre ou l'apprenant identifie :

- les pratiques efficaces à conserver ;
- les difficultés rencontrées ;
- une action concrète à appliquer dans le Sprint suivant.

## 2. Exemple de démonstration pour le Blog des Lauréats

Supposons que le Sprint 1 doit permettre à un lauréat vérifié de publier un article.

La démonstration peut suivre ces étapes :

1. Se connecter avec un compte lauréat vérifié.
2. Ouvrir le formulaire de création d'article.
3. Renseigner le titre, le contenu, la catégorie et une image valide.
4. Publier l'article.
5. Vérifier qu'il apparaît dans la liste publique des articles.
6. Se connecter avec un compte non vérifié et confirmer qu'il ne peut pas publier.

Après la démonstration, le formateur vérifie les critères suivants :

- les champs obligatoires sont contrôlés ;
- l'article est enregistré dans MySQL ;
- seules les personnes autorisées peuvent publier ;
- l'article publié est accessible aux visiteurs ;
- les tests de publication réussissent.

Si tous les critères sont respectés, la décision est **Go**. Dans le cas contraire, la décision est **No-Go** jusqu'à la correction des problèmes.

## 3. Exemple d'amélioration en Rétrospective

À la fin du Sprint, l'apprenant peut constater que les tests ont été écrits après chaque fonctionnalité. Certaines erreurs ont donc été détectées tardivement.

**Constat :** les validations Laravel ont été testées seulement après la réalisation du formulaire.

**Action pour le Sprint suivant :** avant de développer une nouvelle route, écrire ou préparer le test du scénario principal. Ensuite, coder la route puis vérifier immédiatement son fonctionnement.

**Indicateur simple :** 100 % des fonctionnalités du prochain Sprint disposent d'un test vérifié avant leur présentation.

## 4. Tableau comparatif

| Sprint Review | Sprint Retrospective |
|---|---|
| Présente le résultat réalisé | Analyse le déroulement du Sprint |
| Concerne le produit | Concerne l'organisation de travail |
| Réunit l'équipe et le Product Owner | Réunit principalement l'équipe ou l'apprenant |
| Produit une décision Go / No-Go | Produit une ou plusieurs actions d'amélioration |
| Examine les critères de validation | Examine les difficultés et les bonnes pratiques |
