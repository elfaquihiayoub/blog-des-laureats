# UI Kit — Annuaire de Podcasts

## 1. Identité visuelle

**Direction choisie : Calm & Editorial**

L'interface doit être calme, moderne et agréable à parcourir. Le fond clair et les couleurs douces facilitent la lecture. Les couvertures des podcasts apportent la personnalité et les couleurs principales de la page.

**Objectifs :**
- Garder une interface simple et lisible.
- Utiliser les mêmes couleurs et styles sur toutes les pages.
- Mettre en valeur les couvertures et les informations des podcasts.
- Adapter les composants aux mobiles et aux grands écrans.

## 2. Palette de couleurs

| Rôle | Couleur | Classe Tailwind | Utilisation |
|---|---|---|---|
| Couleur principale | Violet `#6558A6` | `bg-[#6558A6]`, `text-[#6558A6]` | Boutons principaux, liens et éléments actifs. |
| Couleur secondaire | Vert doux `#477C78` | `bg-[#477C78]`, `text-[#477C78]` | Catégories et petits éléments secondaires. |
| Couleur d'accent | Ambre `#D39A54` | `bg-[#D39A54]`, `text-[#D39A54]` | Petites mises en évidence uniquement. |
| Fond principal | Ivoire `#F7F6F2` | `bg-[#F7F6F2]` | Fond général des pages. |
| Surface | Blanc `#FFFFFF` | `bg-white` | Cartes et champs de recherche. |
| Texte principal | Anthracite `#24232B` | `text-[#24232B]` | Titres et contenu principal. |
| Texte secondaire | Gris `#716D7B` | `text-[#716D7B]` | Descriptions et informations secondaires. |
| Bordure | Beige gris `#E9E4E1` | `border-[#E9E4E1]` | Séparation des cartes et des champs. |
| Fond du footer | Violet foncé `#292333` | `bg-[#292333]` | Pied de page et zone de contraste. |

**Règle d'utilisation :** le violet est la couleur principale. Le vert et l'ambre restent secondaires. Les textes doivent garder un contraste suffisant avec leur arrière-plan.

## 3. Typographie

La police utilisée est `font-sans`, avec une hiérarchie simple :

| Élément | Classes Tailwind | Utilisation |
|---|---|---|
| Grand titre | `text-4xl md:text-5xl font-bold tracking-tight` | Titre principal de la page d'accueil. |
| Titre de section | `text-2xl md:text-3xl font-semibold` | « Podcasts populaires », « Catégories ». |
| Titre d'une carte | `text-lg font-semibold` | Nom du podcast. |
| Texte normal | `text-base` | Description d'un podcast. |
| Texte secondaire | `text-sm text-[#716D7B]` | Animateur, catégorie ou informations complémentaires. |
| Petit label | `text-xs font-medium` | Badge de catégorie. |

## 4. Formes, espacements et ombres

| Élément | Classes Tailwind |
|---|---|
| Carte | `rounded-2xl` |
| Bouton | `rounded-full` |
| Champ de recherche | `rounded-full` |
| Image de podcast | `rounded-xl` |
| Bordure légère | `border border-[#E9E4E1]` |
| Ombre discrète | `shadow-sm` |
| Ombre au survol | `hover:shadow-md` |
| Transition | `transition duration-200` |
| Conteneur principal | `mx-auto w-full max-w-7xl px-4 md:px-8` |

Les espacements restent réguliers : `gap-4`, `gap-6`, `p-4` et `py-8` selon le composant.

## 5. Les quatre composants de la page d'accueil

### 5.1 Header / Navbar

**Rôle :** permettre à l'utilisateur de reconnaître le site et d'accéder aux principales pages : Accueil, Explorer, Catégories et À propos. Le logo est placé à gauche.

**Sur mobile :**
- Afficher le logo et un bouton de menu.
- Regrouper les liens dans un menu repliable.
- Utiliser des espacements compacts.

Classes de base :

```text
flex items-center justify-between px-4 py-3 bg-[#F7F6F2]
border-b border-[#E9E4E1]
md:px-8
```

Liens de navigation : `hidden md:flex items-center gap-6`.
Bouton de menu mobile : `md:hidden`.

**Sur grand écran :**
- Afficher le logo, les liens et les actions sur une seule ligne.
- Garder une hauteur et des espacements confortables.

Classes de base : `mx-auto flex max-w-7xl items-center justify-between px-8 py-4`.

**Preline UI :** utiliser le composant Navbar comme point de départ. Pour un menu mobile repliable, utiliser le mécanisme Collapse de Preline UI.

### 5.2 Hero Section

**Rôle :** présenter l'annuaire et aider le visiteur à commencer sa recherche. Elle contient un titre accueillant, une courte description, un champ de recherche par nom de podcast et une illustration liée à l'audio.

**Sur mobile :**
- Placer le texte, la recherche et l'illustration verticalement.
- Centrer le contenu et garder un champ de recherche facile à utiliser.

Classes de base :

```text
grid grid-cols-1 gap-8 px-4 py-10 text-center
```

**Sur grand écran :**
- Organiser le texte et l'illustration en deux colonnes.
- Placer le titre et la recherche à gauche, l'illustration à droite.

Classes de base : `md:grid-cols-2 md:items-center md:gap-12 md:px-8 md:py-20`.

Titre : `text-4xl font-bold tracking-tight text-[#24232B] md:text-5xl`.
Description : `mt-4 text-base text-[#716D7B] md:text-lg`.
Champ de recherche : `flex items-center gap-3 rounded-full border border-[#E9E4E1] bg-white p-2 shadow-sm`.
Bouton de recherche : `rounded-full bg-[#6558A6] px-6 py-3 text-white hover:bg-[#55488F]`.

### 5.3 Podcast Card

**Rôle :** présenter rapidement un podcast dans les listes de résultats ou les sections « Podcasts populaires » et « Derniers ajouts ».

**Informations affichées :** couverture, nom du podcast, animateur, catégorie et lien « Voir les détails ».

**Sur mobile :**
- Afficher les cartes sur une colonne ou deux colonnes lorsque l'écran est assez large.
- Garder une image carrée et des informations faciles à lire.

Classes de grille : `grid grid-cols-1 gap-4 sm:grid-cols-2`.

**Sur grand écran :**
- Afficher plusieurs cartes sur une ligne.
- Utiliser une grille de trois ou quatre colonnes selon l'espace disponible.

Classes de grille : `md:grid-cols-3 lg:grid-cols-4 md:gap-6`.

Classes de la carte :

```text
rounded-2xl border border-[#E9E4E1] bg-white p-4 shadow-sm
transition duration-200 hover:-translate-y-1 hover:shadow-md
```

Image : `aspect-square w-full rounded-xl object-cover`.
Titre : `mt-3 text-lg font-semibold text-[#24232B]`.
Informations secondaires : `mt-1 text-sm text-[#716D7B]`.
Badge de catégorie : `rounded-full bg-[#EEEAF8] px-3 py-1 text-xs font-medium text-[#6558A6]`.
Lien : `text-sm font-semibold text-[#6558A6] hover:underline`.

**Preline UI :** utiliser le composant Card comme point de départ, puis adapter sa couverture, son contenu et ses couleurs.

### 5.4 Footer

**Rôle :** afficher les informations utiles à la fin de la page : nom du projet, courte description, liens À propos, Contact, FAQ et mentions légales.

**Sur mobile :**
- Empiler le logo, les liens et le copyright.
- Centrer le contenu pour faciliter la lecture.

Classes de base : `flex flex-col items-center gap-5 px-4 py-8 text-center`.

**Sur grand écran :**
- Placer l'identité du site, les liens et les informations de copyright sur une ou plusieurs lignes alignées.
- Garder des espaces réguliers entre les éléments.

Classes de base : `md:flex-row md:items-center md:justify-between md:px-8 md:text-left`.

Style général : `bg-[#292333] text-white`.
Liens : `text-sm text-white/80 hover:text-white`.
Copyright : `text-xs text-white/70`.

## 6. Responsive Design

Le site utilise une approche mobile-first : les classes sans préfixe définissent le style mobile, puis les préfixes Tailwind adaptent la mise en page aux écrans plus grands.

| Préfixe | Utilisation dans ce UI Kit |
|---|---|
| Aucun préfixe | Style de base, notamment mobile. |
| `sm:` | Ajustements pour les petits écrans plus larges. |
| `md:` | Navigation horizontale et mise en page en deux colonnes. |
| `lg:` | Grille de trois ou quatre cartes. |

Exemple :

```html
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <!-- Cartes de podcasts -->
</div>
```

## 7. Utilisation de Tailwind CSS et Preline UI

- **Tailwind CSS** fournit les classes utilisées pour les couleurs, la typographie, les espacements, les bordures et le responsive design.
- **Preline UI** fournit des composants prêts à personnaliser. Pour cette page, le Navbar et les Cards servent de points de départ. Le Hero et le Footer sont composés avec les classes utilitaires Tailwind CSS.
- Les composants doivent conserver la même palette, la même typographie et les mêmes rayons de bordure.

## 8. Références

- [Preline UI — Navbar](https://preline.co/docs/components/navbar.html)
- [Preline UI — Cards](https://preline.co/docs/components/card.html)
- [Preline UI — Documentation et installation](https://preline.co/docs/)
