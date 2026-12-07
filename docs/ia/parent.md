# Faire évoluer le parent

Fiche de référence pour l'IA, lue avant de modifier le thème parent. Seulement dans son dépôt, sur MRZ-Dev : jamais sur le parent installé d'un site. Les règles de construction d'un site sont dans `../../AGENTS.md`. Commandes (build, traductions, release) : `README.md`, « Faire évoluer le thème parent ».

## Parent ou enfant
- Parent : comportements, accessibilité, JS, intégrations (WooCommerce, Gravity Forms, Polylang, plugins MRZ), et les variantes qui reviennent d'un site à l'autre, sous forme de réglages (dispositions du header, styles du menu mobile). Une variante entre dans le parent quand trois sites en ont besoin, pas avant. Un bloc, un style ou une composition de l'enfant qui sert sur trois sites peut y remonter.
- Enfant : l'apparence du site, en variables et en CSS sur les classes `.mrz-` du parent.

## Noms à ne jamais casser
- Préfixes : `mrz_theme_` (fonctions), `mrz_` (theme_mods, CSS), `mrz/` (blocs), `mrz-<nom>` (styles de bloc, classe `is-style-mrz-<nom>`), `mrz-theme/` (compositions). L'enfant prend `mrzchild`.
- Un bloc, un style, un attribut, une fonction `mrz_theme_*`, une classe `.mrz-`, un hook, un emplacement de menu ou une composition n'est jamais renommé ni supprimé : le contenu des pages et les enfants y sont rattachés. Retirer de l'inserteur, garder le rendu. Un changement qui casse ces noms monte la version selon la règle du README (« Publier une mise à jour ») et demande des notes de migration.

## Tailwind et CSS du parent
- Tailwind v4 compile seulement le parent : `npm run build`. `dist/main.css` est commité ; recompiler avant chaque commit qui touche un template PHP ou `src/css/`.
- Variables dans `src/css/tokens.css` (`@theme static` pour couleurs, polices, rayons, espacements ; `:root` pour le reste).
- Composants dans `src/css/components.css`, préfixe `.mrz-`, dans `@layer components`. Éléments HTML (titres, champs, boutons d'envoi) dans `src/css/base.css`. Blocs dans `src/css/blocks.css`, **hors couche** : le CSS des blocs du cœur est hors couche et passerait devant une règle en couche.
- Gravity Forms et WooCommerce sont hors couche : leurs réglages vont dans `src/css/gravity-forms.css` (importé hors couche) et `assets/css/woocommerce.css` (sans build), toujours avec les variables.
- Une classe Tailwind s'écrit en entier dans un fichier scanné (pas de nom construit par concaténation).

## Code
- Conventions WordPress, échappement de toutes les sorties, `wp_enqueue_*` pour tous les assets.
- JS vanilla, sans jQuery, dans `assets/js/`, sans build. L'éditeur aussi (`assets/js/editor.js`, `index.js` des blocs) : objets globaux `wp.*`, sans JSX.
- Icônes SVG dans `assets/icons/`, affichées par `mrz_theme_icon( 'nom' )` (`fill="currentColor"`). L'enfant remplace une icône par un fichier du même nom dans son `assets/icons/`.
- Tailles d'images : le thème n'en ajoute aucune, il déclare seulement celles de WooCommerce (`inc/setup.php`). Les templates appellent `medium`, `medium_large`, `large` et `full`. Le tri des tailles générées relève du mu-plugin d'agence `aa-images`.
- **Traductions** : textdomain `mrz-theme`, chaînes source en anglais. Toute chaîne ajoutée ou modifiée : `.pot`, `fr_FR.po`, `.mo` et JSON des scripts (commandes : README).
- **Version** : montée seulement au moment de publier, selon la règle du README (« Publier une mise à jour »).

## À chaque changement du parent
Dans le même commit que le code :
1. **CHANGELOG.md** : une ligne sous `## Non publié` (créer la section si elle manque), en français, du point de vue du site.
2. **Fiche `docs/ia/` du sujet** : tout comportement, réglage, classe ou hook ajouté, modifié ou retiré y est décrit. Une fiche périmée induit l'IA en erreur sur le site suivant.
3. **`variables.md`** pour toute variable ajoutée (avec sa valeur par défaut), en plus de `src/css/tokens.css`.
4. **Traductions** si une chaîne change, **`npm run build`** si `src/css/` ou un template PHP change.

## Surcharges et hooks offerts à l'enfant
- Surcharge d'un gabarit : même chemin dans l'enfant (`parts/`), en dernier recours (la copie ne reçoit plus les corrections du parent).
- Hooks, à préférer :
  - `mrz_header_tools_start`, `mrz_header_tools_end` : dans le header, avant et après les outils (recherche, compte, panier), pour une icône ou un téléphone. Un bouton avec un texte passe par le menu secondaire : l'enfant n'a pas de fichier de traduction ;
  - `mrz_mobile_menu_end` : en bas du menu mobile (aussi emplacement de section globale) ;
  - les emplacements des sections globales (`mrz_theme_global_section_hooks()`, `docs/ia/composants.md`).
