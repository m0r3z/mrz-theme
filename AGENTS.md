# MRZ Theme : règles pour l'IA

Thème WordPress classique de l'Agence Double A, construit sur l'éditeur de blocs (Gutenberg). Le guide d'utilisation est dans `README.md`.

## Principes
- **Pages en blocs** : tout le contenu est dans `post_content` (pages, page des articles, Boutique, page 404, sections globales). Blocs du cœur aux couleurs du thème, styles de bloc et réglages du thème, trois blocs sur mesure (`mrz/anchors`, `mrz/marquee`, `mrz/carousel`), compositions (`patterns/`).
- **ACF ne construit jamais une page.** Il sert seulement aux données d'un site : types de contenu, taxonomies et champs des fiches (événement, acteur, ressource…), en JSON local dans `acf-json/` de l'enfant (`docs/ia/integrations.md`). Le thème lui-même ne dépend d'aucune extension.
- **Thème classique hybride** : header, footer et gabarits en PHP, couleurs et options dans le Customizer, pas de full site editing.
- `theme.json` verrouille l'éditeur : palette (couleurs du Customizer, injectées par `inc/editor.php`), tailles de texte, espacements et dégradés du thème seulement ; pas de couleur, de taille ni de dégradé libres. Blocs du cœur inutiles retirés de l'inserteur (`mrz_theme_disallowed_blocks()`).
- Un bloc sur mesure ne se crée que pour ce que les blocs du cœur, leurs styles et les compositions ne savent pas faire.

## Fiches de référence (`docs/ia/`)
Ce fichier contient les règles. Le détail est dans des fiches, à lire quand la tâche touche leur sujet :
- `docs/ia/blocs.md` : blocs autorisés, styles de bloc, réglages du thème, blocs sur mesure, compositions, construction d'une page en balisage de blocs. **À lire avant de construire une page.**
- `docs/ia/variables.md` : toutes les variables CSS, par famille. **À lire avant d'écrire du CSS dans l'enfant.**
- `docs/ia/composants.md` : header transparent, options du Customizer, réglages par page, sections globales et footer, transitions, carrousel, lightbox, sous-menus et mega menu, menu mobile.
- `docs/ia/integrations.md` : plugins MRZ (Display Post, Maps), types de contenu en ACF, SVG, Polylang, Gravity Forms, WooCommerce.

Les interdits de ces fiches, à connaître sans les ouvrir :
- Listes de contenus : toujours MRZ Display Post (`[mrzdpe]`) ; cartes : MRZ Maps (`[mrzme]`), dans un bloc Code court. Jamais de `WP_Query` ni de filtre JS maison.
- Carrousel, lightbox, sous-menus, mega menu : ceux du parent. Jamais de bibliothèque (Swiper, Fancybox…) ni de version maison dans l'enfant.
- Gravity Forms et WooCommerce : seulement les variables du thème, jamais leurs sélecteurs ni `--gf-*` dans l'enfant. Panier et commande restent en blocs.
- SVG : jamais d'autorisation maison (`upload_mimes`), le plugin Safe SVG s'en charge.
- Couleurs : dans le Customizer, jamais dans le CSS de l'enfant ni en couleur libre dans un bloc.

## Lighthouse : 100 partout
Chaque site vise **100 sur les quatre scores Lighthouse** (Performance, Accessibilité, Bonnes pratiques, SEO), en mobile. À chaque choix, prendre la solution la plus simple et la plus rapide à afficher.
- **CSS avant JS.** Pas de bibliothèque, pas de jQuery, pas de CDN. Un module JS (carrousel, lightbox, compteur, animations) ne se charge que sur les pages qui s'en servent. Le CSS des blocs du cœur est chargé bloc par bloc.
- **Image principale (LCP)** : une vraie image. Une Couverture rend son image en `<img>`, et WordPress donne la priorité à la première image du contenu. Les images d'un mega menu ou du bandeau du haut ne la prennent jamais (`mrz_theme_menu_image_loading()`). Une vidéo de fond a toujours une image d'attente (« poster ») : c'est elle l'image principale.
- **Aucun décalage de mise en page (CLS)** : images avec leurs dimensions, polices en woff2 auto-hébergées avec `font-display: swap`. Ne jamais écrire `aspect-ratio: auto` sur une image : il annule la place réservée par ses attributs `width` et `height`, et une image en chargement différé (`sizes="auto"`) prend alors la taille de réserve du navigateur (3000 × 1500).
- **Accessibilité** : voir RGAA ci-dessous, qui couvre largement ce que mesure Lighthouse.
- **SEO** : Rank Math pose le titre et la meta description. Le contenu est dans `post_content` : Rank Math l'analyse et l'extrait automatique fonctionne.
- Hors du thème : durée de cache, CSS critique et formats WebP/AVIF relèvent de WP Rocket et de l'hébergement. En local, ces alertes de Lighthouse sont normales.

## Accessibilité : RGAA
Le thème et chaque site suivent les critères du RGAA : https://accessibilite.numerique.gouv.fr/methode/criteres-et-tests/. Un 100 en accessibilité sur Lighthouse n'en couvre qu'une petite partie : le reste se vérifie à la main.
- **Images** (thème 1) : texte alternatif pertinent pour une image porteuse de sens, vide pour une image décorative, jamais de texte important dans une image. L'image d'une Couverture est décorative.
- **Couleurs** (thème 3) : contraste d'au moins 4,5:1 pour le texte (3:1 pour un grand texte et les composants d'interface) ; une information n'est jamais donnée par la couleur seule. Les fonds de la palette redéfinissent le texte qui va dessus : ne pas forcer une couleur de texte qui casse le contraste.
- **Liens** (thème 6) : intitulé explicite, ou complété par un texte pour lecteur d'écran (« Lire la suite » ne suffit pas seul).
- **Scripts et clavier** (thèmes 7 et 12) : tout se fait au clavier, focus toujours visible, ordre de tabulation logique, composants JS avec les rôles et états ARIA attendus.
- **Structure** (thèmes 8 et 9) : `lang` de la page juste, un seul `h1` par page (dans le premier bloc), titres hiérarchisés sans saut, listes en `<ul>`/`<ol>`, zones `<header>`, `<nav>`, `<main>`, `<footer>`. Dans un mega menu ou le bandeau du haut, les titres deviennent des paragraphes (ils passent avant le `h1`).
- **Formulaires** (thème 11) : chaque champ a une étiquette visible et liée, erreurs explicites. Gravity Forms : jamais le balisage hérité (« legacy markup ») ; étiquettes visibles, pas de simple texte indicatif dans le champ.
- **Contenu en mouvement** (thème 13) : rien ne défile tout seul sans bouton pause (carrousel, bandeau, vidéo de fond) ; animations coupées avec `prefers-reduced-motion`.
- Pas de mention « conforme RGAA » ni de déclaration d'accessibilité sur un site, sauf demande expresse (clients publics soumis à l'obligation légale).

## Construire une page
Écrire le balisage de blocs dans `post_content` (`wp post update <id> <fichier>` ou `wp_update_post()`), exactement comme l'éditeur l'enregistre : commentaire `<!-- wp:nom {attributs} -->`, puis le HTML que produit la fonction `save` du bloc. Un écart (classe manquante, ordre des balises) affiche le bloc « invalide » dans l'éditeur. Blocs, styles, réglages et exemples : `docs/ia/blocs.md`. Partir d'une composition (`patterns/`) plutôt que d'une page vide.
- Une **section** = un Groupe pleine largeur (`align: full`, mise en page « contrainte »), avec un fond de la palette si besoin. Une bannière = une Couverture pleine largeur avec le `h1`.
- Après l'écriture, vérifier dans l'éditeur (ou avec le validateur de blocs décrit dans `docs/ia/blocs.md`) qu'aucun bloc n'est invalide, puis le rendu de la page.

### Blocs et compositions sur mesure (thème enfant)
Une rangée de maquette que les blocs du cœur savent faire devient une **composition** de l'enfant : `patterns/<nom>.php` (en-tête `Title`, `Slug: mrz-theme-child/<nom>`, `Categories: mrz-theme`), chargée automatiquement par WordPress. Seulement si aucun assemblage de blocs ne convient, un **bloc** de l'enfant :
1. Dossier `blocks/<nom>/` de l'enfant, enregistré automatiquement par le parent (`mrz_theme_register_blocks()`).
2. `block.json` (`apiVersion` 3, nom `mrzchild/<nom>`, catégorie `mrz-theme`, `textdomain` du thème), `render.php` (bloc **dynamique** : le HTML est produit en PHP à l'affichage, il peut évoluer sans rendre les pages invalides), `index.js` + `index.asset.php` (éditeur en JavaScript sans build : `wp.element.createElement`, `wp.blockEditor`, `wp.components`). Modèles : `blocks/anchors`, `blocks/marquee`, `blocks/carousel` du parent.
3. Contenu saisissable : blocs intérieurs (`InnerBlocks`) plutôt que des champs maison.
4. CSS dans le fichier de sa partie (`css/<partie>.css` de l'enfant), sur `.wp-block-mrzchild-<nom>`, avec les variables du site.

### Code d'un bloc sur mesure (PHP)
- **Échapper toute sortie** : `esc_html()` pour un texte, `esc_url()` pour un lien, `esc_attr()` pour un attribut ; `get_block_wrapper_attributes()` pour l'enveloppe du bloc.
- **Images** : `wp_get_attachment_image( $id, $taille )`, jamais une balise `<img>` écrite à la main (WordPress ajoute `srcset`, dimensions et chargement).
- **Image recadrée (`object-fit: cover`)** : en chargement différé, WordPress ajoute `sizes="auto"` et le navigateur choisit le fichier d'après la largeur affichée. Dans un cadre plus haut que l'image, ce fichier est trop petit, donc flou : demander la taille `full`.
- **Aucun texte visible écrit en dur dans un bloc de l'enfant** : tout texte vient du contenu du bloc (blocs intérieurs, attribut saisi), qui se traduit avec la page. L'enfant n'a pas de fichier de traduction.
- **Liens** : `target="_blank"` toujours avec `rel="noopener"`. Un lien sans texte visible (icône) porte un texte pour les lecteurs d'écran.
- **Variables PHP préfixées** `$mrzchild_` dans `render.php`.

### Règles des blocs
- Préfixes : `mrz/` pour les blocs du parent, `mrzchild/` pour ceux de l'enfant. Styles de bloc du parent : `mrz-<nom>` (classe `is-style-mrz-<nom>`).
- Un bloc, un style ou un attribut du parent n'est jamais renommé ni supprimé : le contenu des pages y est rattaché. Le retirer de l'inserteur, garder son rendu.
- Un bloc ou une composition de l'enfant qui sert sur trois sites peut remonter dans le parent.

## CSS

### Règle d'or : un CSS minimal, entièrement fait de variables
Un site doit avoir **un seul** style de bouton, de champ, de titre et de texte, partout : un bouton « Envoyer » de Gravity Forms, « Ajouter au panier » de WooCommerce et un bouton d'une section ont la même police, la même taille, la même graisse, le même rayon. Trois formes seulement : bloc Bouton plein (par défaut), style « Contour » et style « Lien fléché » (`is-style-mrz-link`, pour « Voir tout », « Télécharger ») ; en PHP, les classes `.mrz-btn`, `.mrz-btn--outline` et `.mrz-btn--link`. Jamais de couleur de bouton choisie dans l'éditeur (fermée par `theme.json`) ni de style de bouton maison dans l'enfant.
- **Jamais de valeur en dur** (taille de police, graisse, couleur, rayon) dans un fichier de section ou de partie : toujours une variable. Une valeur qui manque devient une variable dans le `style.css` de l'enfant, puis sert partout.
- **Jamais de CSS propre à une page.** Pas de règle sur `.page-id-12`, pas de bouton retouché pour un seul formulaire. Si une page semble demander un style à part, c'est une composition ou un bloc sur mesure qui le porte, avec les variables du site.
- **Le moins de CSS possible.** Avant d'écrire une règle, vérifier qu'une variable ne suffit pas. Ne pas redéfinir ce que le parent fait déjà (boutons, champs, titres, prose).
- Pas de `!important` : le CSS de l'enfant est hors couche et passe déjà devant celui du parent.

### Site clair ou sombre : le texte suit le fond
- Le thème marche aussi bien sur un site clair que sombre. Le fond du site se règle dans le Customizer (« Fond du site ») ; `--color-text` y prend Sombre ou Clair, celle qui contraste le plus.
- Chaque fond de la palette posé sur un bloc (`.has-light-background-color`, `.has-dark-background-color`…, et les classes `.mrz-bg--*` pour le HTML écrit à la main) redéfinit `--color-background`, `--color-text` et `--color-muted` pour tout ce qu'il contient. Les champs de formulaire suivent la section (`--mrz-field-bg`, `--mrz-field-color` et `--mrz-field-border` ne sont pas définies par défaut : ne les définir que pour fixer les champs sur tout le site).
- Dans le CSS de l'enfant : **toujours `var(--color-text)`, `var(--color-muted)`, `var(--color-background)`**, jamais `var(--color-dark)` ni un blanc pour colorer du texte. Ainsi, un bloc reste lisible quel que soit le fond où on le pose.
- Une carte qui change de fond dans une section : lui donner le même jeu de variables (`--color-background`, `--color-text`, `--color-muted`) plutôt que des couleurs.
- Redéfinir `--color-text` ou `--color-muted` sur une section ou un bloc est permis (liens gris d'un footer sur fond clair : `--color-text: var(--color-tertiary)`), à condition que le contraste reste suffisant.

### Fichiers du thème enfant
- `style.css` : en-tête du thème, `@font-face` des polices du site, et les variables du site dans `:root` (et dans des `@media` du `:root` pour les redéfinir sous un point de rupture). Rien d'autre.
- Une variable qui cite une autre variable (`--mrz-eyebrow-color: var(--color-text)`) est calculée dans `:root`, une fois pour toutes : elle ne suit pas une section qui redéfinit `--color-text`. Pour suivre le fond de la section, écrire `currentColor` ou redéfinir la variable sur la section.
- Une section globale est enveloppée dans `.mrz-global-section` : les sélecteurs `+` et `:last-child` visent cette enveloppe, pas la section qu'elle contient.
- `css/<partie>.css` : un fichier par partie du site (`header.css`, `footer.css`, `sections.css`, `formulaires.css` si besoin…). Chargés automatiquement par le parent, après `style.css`, par ordre alphabétique : aucun `wp_enqueue_style` à écrire.
- Un bloc sur mesure a ses règles dans le fichier de sa partie, ciblées par sa classe `.wp-block-mrzchild-<nom>` ; une composition, par une classe ajoutée à son Groupe (réglage « Classe(s) CSS additionnelle(s) », préfixe `mrzchild-`).

### Thème parent
- Tailwind v4 compile seulement le thème parent : `npm run build`. Le CSS compilé `dist/main.css` est commité.
- Variables de design dans `src/css/tokens.css` (`@theme static` pour couleurs, polices, rayons, espacements ; `:root` pour le reste). Classes générées : `bg-primary`, `text-muted`, `font-title`, `rounded-base`, `py-section`…
- Les composants sont en CSS dans `src/css/components.css`, préfixe `.mrz-`, dans `@layer components`. Les éléments HTML (titres, champs, boutons d'envoi) dans `src/css/base.css`. Les blocs dans `src/css/blocks.css`, **hors couche** : le CSS des blocs du cœur est hors couche lui aussi et passerait devant une règle en couche.
- Le CSS de Gravity Forms et de WooCommerce est hors couche : il passe devant le CSS du thème. Leurs réglages vont dans `src/css/gravity-forms.css` (importé hors couche dans `main.css`) et `assets/css/woocommerce.css` (chargé dès que WooCommerce est actif), toujours avec les variables.
- **Thème enfant : CSS classique uniquement.** Ne jamais écrire de nouvelle classe Tailwind dans un template de l'enfant : elle n'existe pas dans `dist/main.css`.
- Une classe Tailwind utilisée dans le parent doit apparaître en entier dans un fichier scanné (pas de nom construit par concaténation).

## Ce qui manque au parent
Ne jamais modifier le parent installé sur un site, même pour le dépanner : la prochaine mise à jour l'écrase. Contourner le moins possible dans l'enfant, et lister le manque dans le compte rendu (« Manques du parent ») : il sera corrigé dans le dépôt du parent.

## Code
- Préfixe `mrz_theme_` (fonctions), `mrz_` (theme_mods, CSS), textdomain `mrz-theme`, chaînes source en anglais. Toute chaîne ajoutée ou modifiée : mettre à jour `languages/mrz-theme.pot`, `fr_FR.po` et recompiler `fr_FR.mo` (commandes dans le README).
- Conventions WordPress, échappement de toutes les sorties, `wp_enqueue_*` pour tous les assets.
- JS vanilla, sans jQuery, dans `assets/js/` (pas de build JS). L'éditeur aussi : `assets/js/editor.js` et l'`index.js` des blocs utilisent les objets globaux `wp.*`, sans JSX.
- Icônes SVG dans `assets/icons/`, affichées avec `mrz_theme_icon( 'nom' )` (en ligne, `fill="currentColor"`). L'enfant remplace une icône par un fichier du même nom dans son `assets/icons/`.
- Tailles d'images : le thème n'en ajoute aucune. Il déclare seulement celles de WooCommerce (`inc/setup.php` : vignette 600, fiche 1200, galerie 200). Les templates appellent `medium`, `medium_large`, `large` et `full` ; une taille absente est remplacée par `full`. Le tri des tailles générées (plafond à 1920 px, seulement 768 px et WooCommerce) relève du mu-plugin d'agence `aa-images`, pas du thème.
- Surcharges depuis l'enfant : mêmes chemins (`parts/`), en dernier recours (la copie ne reçoit plus les corrections du parent). Préférer les hooks :
  - `mrz_header_tools_start`, `mrz_header_tools_end` : dans le header, avant et après les outils (recherche, compte, panier), pour un téléphone ou une icône. Un bouton avec un texte passe plutôt par le menu secondaire (texte traduit avec les menus) : l'enfant n'a pas de fichier de traduction ;
  - `mrz_mobile_menu_end` : en bas du menu mobile (aussi emplacement de section globale) ;
  - les emplacements des sections globales (`mrz_before_header`… `mrz_after_footer`).
- Le parent ne renomme ni ne supprime ce que les enfants utilisent (fonctions `mrz_theme_*`, classes `.mrz-`, hooks, emplacements de menus, blocs, styles de bloc et compositions). Un changement qui casse ces noms impose une version majeure et des notes de release.

## Parent ou enfant
- Parent : comportements, accessibilité, JS, intégrations (WooCommerce, Gravity Forms, Polylang, plugins MRZ), et les variantes qui reviennent d'un site à l'autre, sous forme de réglages (dispositions du header, styles du menu mobile, style du lien des cartes). Une variante entre dans le parent quand trois sites en ont besoin, pas avant.
- Enfant : l'apparence du site, en variables et en CSS sur les classes `.mrz-` du parent.
