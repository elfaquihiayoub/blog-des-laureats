# Fiche technique : Sprint Review et Rétrospective

## 1. Contexte

- **Projet :** Podcast Directory Management
- **Sprint :** Sprint 1
- **Incrément :** Gestion des thématiques (CRUD)
- **Sprint suivant :** Sprint 2
- **Participant :** Ayoub Elfaquihi

## 2. Sprint Review

### Objectif

Présenter l'incrément fonctionnel aux parties prenantes, vérifier sa conformité à la Definition of Done (DoD) et recueillir des feedbacks.

### Démonstration en direct

| Étape | Scénario d'utilisation | Résultat attendu |
|---|---|---|
| 1 | Ajouter une thématique « Technologie » | La thématique est enregistrée |
| 2 | Modifier sa description | Les informations sont mises à jour |
| 3 | Consulter les thématiques | La liste affiche les données |
| 4 | Supprimer une thématique | La thématique est supprimée |

### Vérification de la Definition of Done

- [x] Modèle et migration créés.
- [x] Opérations CRUD fonctionnelles.
- [x] Validation des données.
- [x] Données enregistrées dans MySQL.
- [x] Interface testée.
- [x] Aucun bug bloquant identifié dans les scénarios présentés.

*Résultats simulés pour préparer la soutenance.*

### Feedbacks de l'utilisateur externe

| Feedback | Ajustement du Product Backlog |
|---|---|
| Je veux rechercher rapidement une thématique. | Compléter US-06 avec la recherche par nom. |
| Je veux connaître le nombre d'épisodes par thématique. | Ajouter une nouvelle User Story : afficher le nombre d'épisodes. |
| Je souhaite confirmer avant de supprimer une thématique. | Ajouter une confirmation dans les critères d'acceptation de US-01. |

## 3. Sprint Retrospective

### Objectif

Analyser le déroulement du Sprint 1 et identifier des améliorations pour le Sprint 2.

### Bilan avec les 3 questions

**1. Qu'est-ce qui a bien fonctionné ?**
- Le CRUD des thématiques a été réalisé.
- La séparation des fonctionnalités a facilité le développement.
- L'application permet de gérer les données.

**2. Qu'est-ce qui n'a pas bien fonctionné ?**
- Certains critères d'acceptation n'étaient pas assez précis.
- Les tests ont été réalisés tardivement.
- Certaines tâches ont pris plus de temps que prévu.

**3. Que peut-on améliorer ?**
- Définir les critères d'acceptation avant le développement.
- Tester chaque fonctionnalité dès sa réalisation.
- Suivre les blocages quotidiennement.

## 4. Plan d'actions pour le Sprint 2

| Action | Responsable | Indicateur de réussite |
|---|---|---|
| Définir les critères d'acceptation et la DoD avant chaque fonctionnalité. | Ayoub Elfaquihi | 100 % des User Stories du Sprint 2 ont des critères définis. |
| Tester chaque fonctionnalité avant de la déclarer terminée. | Ayoub Elfaquihi | 100 % des scénarios de test passent avant validation. |
| Suivre les blocages pendant le développement et les traiter rapidement. | Ayoub Elfaquihi | Chaque blocage est identifié et traité en moins d'un jour ouvré. |

## 5. Conclusion

La Sprint Review permet de vérifier la valeur de l'incrément et d'intégrer les feedbacks au Product Backlog.

La Sprint Retrospective permet d'améliorer la manière de travailler.

Les trois actions définies seront appliquées pendant le Sprint 2.