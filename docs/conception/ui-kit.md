# UI Kit — Blog des Lauréats

Ce document définit une variante éditoriale et interactive du Blog des Lauréats. Elle conserve les fondations attendues du référentiel — Tailwind CSS, indigo/slate et composants réutilisables — mais utilise une composition, une typographie et des proportions différentes de la solution de référence.

## 1. Principes d'interface

- Mettre en avant les expériences professionnelles partagées par les lauréats de Solicode.
- Aider les apprenants et les visiteurs à trouver et lire les articles sans créer de compte.
- Offrir aux lauréats un accès visible à leur espace dédié.
- Garder une interface claire, responsive, accessible au clavier et cohérente sur toutes les pages.

## 2. Couleurs

### Couleurs de marque et neutres

| Rôle | Classe Tailwind | Valeur | Utilisation |
| --- | --- | --- | --- |
| Action principale | `indigo-600` | `#4f46e5` | Bouton principal, liens actifs, pagination active |
| Survol de l'action principale | `indigo-700` | `#4338ca` | Survol des boutons et liens importants |
| Fond de marque doux | `indigo-50` | `#eef2ff` | Fonds de mise en évidence et filtres sélectionnés |
| Fond de page | `slate-50` | `#f8fafc` | Arrière-plan général |
| Surface | `white` | `#ffffff` | Cartes, champs et modales |
| Bordure | `slate-200` | `#e2e8f0` | Séparation des composants |
| Texte principal | `slate-900` | `#0f172a` | Titres et contenu principal |
| Texte secondaire | `slate-600` | `#475569` | Paragraphes et descriptions |
| Texte discret | `slate-500` | `#64748b` | Métadonnées et aides |

### Couleurs des catégories

| Catégorie | Fond du badge | Texte | Bordure |
| --- | --- | --- | --- |
| Conseils Carrière | `emerald-50` | `emerald-700` | `emerald-200` |
| Tutoriels Laravel | `amber-50` | `amber-700` | `amber-200` |
| Insertion Professionnelle | `indigo-50` | `indigo-700` | `indigo-200` |
| Architecture & Bonnes Pratiques | `sky-50` | `sky-700` | `sky-200` |

Les couleurs de catégories servent à repérer les contenus ; elles ne doivent pas être le seul moyen de transmettre une information. Le nom de la catégorie reste toujours visible.

## 3. Typographie et mise en page

### Typographie

La maquette utilise `Manrope` pour les interfaces courtes et `Newsreader` pour les titres éditoriaux. Une police système sans-serif reste utilisée en solution de repli.

| Élément | Classes recommandées | Taille indicative |
| --- | --- | ---: |
| Titre principal de la page | `font-serif text-5xl md:text-7xl font-medium leading-[0.95]` | 48–72 px |
| Titre de section | `text-2xl md:text-3xl font-extrabold` | 24–30 px |
| Titre d'article | `text-xl font-bold leading-tight` | 20 px |
| Texte courant | `text-base leading-7` | 16 px |
| Navigation et boutons | `text-sm font-bold` | 14 px |
| Badges et métadonnées | `text-xs font-bold uppercase tracking-wide` | 12 px |

### Espacements et surfaces

- Conteneur principal : `max-w-[1380px] mx-auto px-5 sm:px-8 lg:px-12`.
- Héros éditorial : grille asymétrique `lg:grid-cols-[minmax(0,1.15fr)_minmax(300px,0.85fr)]`.
- Grille d'articles : une colonne sur mobile, deux de tablette à petit ordinateur, trois sur grand écran.
- Rayon des boutons : `rounded-md` ; champs : `rounded-lg`; cartes : `rounded-xl`; badges : `rounded-full`.
- Bordures fortes sur les cartes : `border-slate-200` avec un accent `border-t-4 border-t-indigo-600`.
- Ombre au repos : `shadow-sm` ; élévation au survol : `hover:shadow-lg`.
- Transition : `transition duration-200`.

## 4. Composants

### Bouton principal

```text
inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2
```

Usage : « Explorer les articles », « Espace Lauréat ».

### Bouton secondaire

```text
inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2
```

Usage : actions complémentaires et fermeture de la modale.

### Filtres de catégorie

- Filtre actif : `rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm`.
- Filtre inactif : `rounded-full bg-white px-4 py-2 text-sm font-medium text-slate-600 ring-1 ring-inset ring-slate-200 transition hover:bg-slate-100`.
- Garder les filtres accessibles au clavier et afficher clairement l'état sélectionné avec `aria-pressed`.

### Badge d'article

```text
inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold
```

Ajouter les couleurs définies pour la catégorie correspondante. Le libellé complet est affiché dans le badge.

### Champ de recherche

```text
w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20
```

Placer une icône de recherche décorative à gauche (`pointer-events-none`) et associer un `<label>` accessible au champ. La recherche porte sur le titre, le résumé, l'auteur et la catégorie.

### Carte d'article

- Conteneur : `group flex h-full flex-col rounded-xl border border-slate-200 border-t-4 border-t-indigo-600 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg`.
- Rangée supérieure : numéro éditorial, badge de catégorie et durée de lecture (`text-xs text-slate-500`).
- Titre : `mt-4 text-lg font-bold leading-snug text-slate-900 group-hover:text-indigo-700`.
- Résumé : `mt-3 flex-1 text-sm leading-relaxed text-slate-600`.
- Pied de carte : auteur, date et action « Lire l'article » séparés par `border-t border-slate-100`.
- Toute la carte est activable au clavier et ouvre la modale de lecture rapide.

### Barre de navigation

- En-tête fixe en haut : `sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur`.
- Conteneur : `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`.
- Sur grand écran : marque, liens de navigation, recherche et bouton Espace Lauréat.
- Sur petit écran : marque et bouton de menu ; le menu déplié contient les liens, le champ de recherche et le bouton Espace Lauréat.
- Le bouton de menu expose son état avec `aria-expanded` et son panneau avec `aria-controls`.

### Pied de page

- Fond sombre : `bg-slate-900 text-slate-300`.
- Conteneur : `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12`.
- Trois zones : présentation du projet, navigation thématique et informations sur Solicode/le projet.
- Liens visibles au survol et au focus clavier (`hover:text-white focus-visible:ring-2`).

### Modale de lecture rapide

- Fond d'écran : `fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4`.
- Contenu : `max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl sm:p-8`.
- Implémenter `role="dialog"`, `aria-modal="true"`, un titre accessible, un bouton de fermeture et la fermeture par Échap.

### État vide

Afficher un message explicite lorsqu'aucun résultat ne correspond à la recherche ou aux filtres, avec une action pour réinitialiser ces critères.

## 5. Responsive et accessibilité

- Navigation mobile sous `lg`; grille des articles en une colonne sur mobile, deux colonnes à partir de `md`, trois à partir de `lg`.
- Les filtres peuvent défiler horizontalement sur les écrans étroits sans provoquer de débordement de page.
- Utiliser des éléments HTML sémantiques (`header`, `nav`, `main`, `article`, `footer`) et des noms accessibles pour les commandes.
- Garder un indicateur de focus visible (`focus-visible:ring-2`).
- Respecter un contraste de texte d'au moins 4,5:1 pour le texte courant et ne pas distinguer une catégorie uniquement par sa couleur.
- Les transitions respectent `motion-reduce:transition-none` ou la préférence de réduction des animations.
- Vérifier le parcours complet au clavier et l'affichage à 320 px de largeur jusqu'aux grands écrans.

## 6. Références de mise en œuvre

La maquette associée est `docs/conception/maquettes/index.html`. Elle utilise Tailwind CSS et Alpine.js chargés par CDN pour rester directement ouvrable dans un navigateur. Les articles et les objectifs affichés y sont des données de démonstration ; ils ne représentent pas des publications ni des résultats réels du projet.
