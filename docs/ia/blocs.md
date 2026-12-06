# Blocs, styles, réglages et compositions

Fiche de référence pour l'IA, lue avant de construire une page. Les règles générales et l'ordre de construction sont dans `../../AGENTS.md` : toujours le premier outil qui suffit.

## Ce que l'éditeur propose
- **Blocs du cœur** : seulement ceux de la liste `mrz_theme_allowed_core_blocks()` (`inc/editor.php`) : Groupe (et ses variantes Rangée, Pile, Grille), Colonnes, Couverture, Média et texte, Titre, Paragraphe, Liste, Citation, Exergue, Tableau, Image, Galerie, Vidéo, Fichier, Contenu embarqué, Boutons, Séparateur, Détails, Icônes sociales, Code court, HTML personnalisé, Composition synchronisée (`core/block`). Le reste est écarté : full site editing, listes de contenus (MRZ Display Post les remplace), Recherche (celle du header), Accordéon du cœur (les blocs Détails le remplacent), Espacement (les espacements du thème le remplacent), Audio, Code, Vers, Préformaté. Tous les blocs qui ne sont pas `core/` (thème, enfant, WooCommerce, Gravity Forms, plugins MRZ) restent proposés.
- **Couleurs** : la palette du Customizer (`primary`, `secondary`, `tertiary`, `quaternary`, `dark`, `light`, `background`), injectée dans `theme.json` par `mrz_theme_editor_palette()`. Pas de couleur libre. Un fond de la palette redéfinit le texte, les liens, les titres, le focus et les boutons de ce qu'il contient (`src/css/blocks.css`). Sur `primary`, le bouton plein s'inverse.
- **Dégradés** : quatre, tirés de la palette (`primary-dark`, `primary-secondary`, `background-light`, `dark-secondary`). Pas de dégradé libre. Chacun porte la couleur de texte (Sombre ou Clair) la plus lisible sur ses deux extrémités, calculée depuis la palette (`mrz_theme_editor_gradients()`) ; titres, liens et focus la suivent.
- **Tailles de texte** : `small`, `medium`, `large` (variables `--mrz-text-sm`, `--mrz-body-size`, `--mrz-text-lg`). Les titres ont leur taille par niveau.
- **Espacements** (marges intérieures, écart entre blocs) : `xs`, `sm`, `md`, `lg`, `xl` (échelle `--mrz-space-*`) et `section-sm`, `section`, `section-lg` (`--spacing-section*`). Pas de marge extérieure.
- **Largeurs** : contenu `--mrz-container` (réglage du Customizer), large `--mrz-container-wide`. Une largeur de lecture : Groupe en mise en page contrainte avec `contentSize` `var(--mrz-container-narrow)`. Articles (et CPT sans gabarit propre) : contenu 48rem, large 64rem, pleine largeur sur l'écran (`.mrz-post-content`, `mrz_theme_post_editor_width()` pour l'éditeur).

## Mise en page native
Les dispositions se règlent dans le bloc, jamais en CSS. Ne pas refaire en CSS une grille, une rangée, un écart ou un alignement que le bloc sait faire.
- **Grille** : Groupe en mise en page grille. Largeur minimale de colonne (les colonnes se replient seules, sans point de rupture) : `"layout":{"type":"grid","minimumColumnWidth":"16rem"}` ; nombre de colonnes fixe : `"layout":{"type":"grid","columnCount":3}`.
- **Rangée** : Groupe en `"layout":{"type":"flex","flexWrap":"nowrap"}` (ou `wrap` pour passer à la ligne). **Pile** : `"layout":{"type":"flex","orientation":"vertical"}`.
- **Masquer un bloc sur mobile ou sur ordinateur** : réglage natif du bloc (barre latérale, « Masquer »), jamais de CSS. Deux écrans seulement, comme le header : « Mobile » jusqu'au point de rupture du menu (Customizer), « Ordinateur » au-delà (`settings.viewport` réglé par `mrz_theme_editor_palette()`). Balisage : `"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}`.
- **Justification** : dans le `layout` (`"justifyContent":"space-between"`, `"center"`, `"right"` ; `"verticalAlignment":"center"` pour une Rangée).
- **Écart entre blocs** : `blockGap` sur un préréglage du thème, `"style":{"spacing":{"blockGap":"var:preset|spacing|md"}}`.
- **Largeur** : mise en page contrainte (`contentSize`, `wideSize`), alignements `wide` et `full`.
- **Colonnes** : le bloc Colonnes pour des colonnes de largeurs différentes ; sinon une Grille.

## Mise en page d'une page
- Le contenu est posé dans `.mrz-blocks`, en mise en page contrainte avec les marges du site (`has-global-padding`). Un bloc pleine largeur (`alignfull`) touche les bords ; ses enfants retrouvent les marges du site.
- **Section** = Groupe pleine largeur, mise en page contrainte. Sans espacement réglé, il prend `--spacing-section` en haut et en bas ; deux sections pleine largeur se touchent (pas d'écart entre elles). Espacement propre : marges intérieures `section-sm`, `section`, `section-lg` ou `0`.
- **Bannière** = Couverture pleine largeur avec le `h1`. Sans espacement réglé : `--spacing-section` en haut et en bas, marges du site sur les côtés. En première position sous un header transparent, elle passe sous le header (place du header ajoutée en haut). Le header devient transparent tout seul quand la page commence par une Couverture (option du Customizer).
- Un seul `h1` par page, dans le premier bloc. La page n'affiche jamais son titre WordPress.

## Styles de bloc du thème
Choisis dans l'onglet Styles du bloc. Un bloc n'a qu'un style : pour en cumuler deux, imbriquer (une Galerie « Mosaïque » dans un Groupe animé). Préfixe `mrz-` (classe `is-style-mrz-<nom>`), réservé au parent.

| Bloc | Style | Classe | Effet |
| --- | --- | --- | --- |
| Bouton | Contour (natif) | `is-style-outline` | Bouton à contour du thème |
| Bouton | Lien fléché | `is-style-mrz-link` | Texte souligné suivi de la flèche `--mrz-link-arrow` |
| Paragraphe | Surtitre | `is-style-mrz-eyebrow` | Petite ligne au-dessus d'un titre (`--mrz-eyebrow-*`), collée au titre qui suit |
| Titre | Chiffre clé | `is-style-mrz-figure` | Chiffre en grand (`--mrz-card-figure-size`) |
| Titre | Chiffre clé (compteur) | `is-style-mrz-figure-count` | Idem, monte depuis 0 à l'écran (`assets/js/counter.js`, chargé seulement là) |
| Groupe | Carte | `is-style-mrz-card` | Carte (`--mrz-card-*`) : bord fin sans fond, coins arrondis, lien en bas. Plusieurs cartes : un Groupe en grille autour |
| Groupe | Accordéon (un seul ouvert) | `is-style-mrz-accordion` | Ses blocs Détails partagent un nom : un seul reste ouvert |
| Image | Icône (couleur du texte) | `is-style-mrz-icon` | SVG affiché en masque, à la couleur du texte (`--mrz-card-icon-size`). Texte alternatif de la médiathèque, sinon décoratif |
| Galerie | Mosaïque | `is-style-mrz-masonry` | Colonnes CSS, images à leur format d'origine (2, puis 3 colonnes, ou le nombre de colonnes réglé) |
| Liste | Liste de liens | `is-style-mrz-links` | Sans puces, liens sans soulignement (footer, colonnes de liens) |
| Colonnes | Première colonne collante | `is-style-mrz-split-sticky` | Sur ordinateur, la première colonne reste sous le header pendant que l'autre défile |

### Style de bloc de l'enfant
Une variante visuelle qui revient sur le site (carte d'une autre forme, liste en pastilles) est un style de bloc de l'enfant, pas une classe :
1. Dans `functions.php` de l'enfant (ou un fichier de son `inc/`), au crochet `init` : `register_block_style( 'core/group', array( 'name' => 'mrzchild-<nom>', 'label' => '<Libellé>' ) );`.
2. Classe produite : `is-style-mrzchild-<nom>`. Balisage : `"className":"is-style-mrzchild-<nom>"` dans le commentaire, la classe dans le HTML.
3. CSS dans `css/<partie>.css` de l'enfant, sur `.is-style-mrzchild-<nom>`, avec les variables du site. Ce CSS est aussi chargé dans l'éditeur.

## Réglages du thème (barre latérale, panneau « MRZ Theme »)
Ajoutés aux blocs du cœur par `assets/js/editor.js`, rendus par `inc/blocks.php`.
- **Animation au défilement** (`mrzMotion`) : `fade-up`, `fade`, `zoom`, `cascade`. Sur Groupe, Colonnes, Couverture, Média et texte, Galerie, Détails, Carrousel. Jamais jouée sur le premier bloc de la page (LCP). Cascade : les éléments du bloc, ou ceux de sa grille, de ses colonnes, de sa galerie ou de son carrousel, un peu décalés (`--mrz-motion-stagger`). Coupée si le visiteur limite les animations.
- **Parallaxe** (`mrzParallax`, Couverture) : `light`, `medium`. CSS seul (`animation-timeline`), sur l'image de fond.
- **Vidéo sur mobile** (`mrzVideoMobile`, Couverture vidéo) : par défaut, pas de vidéo sur mobile, l'image d'attente reste seule.

## Rendus retouchés par le thème
- **Couverture vidéo** : seulement un fichier vidéo de la médiathèque ; la Couverture ne propose pas de vidéo YouTube ou Vimeo en fond (`allowedVideoProviders` vide par défaut, `inc/blocks.php` et `assets/js/editor.js`). L'image d'attente (« Image de prévisualisation » de la Couverture, `poster`) est rendue en vraie image ; la vidéo ne se télécharge qu'après l'affichage de la page, jamais sur mobile (sauf réglage), ni si le visiteur limite les animations ou économise ses données ; bouton pause (RGAA 13.8). Toujours une image d'attente.
- **Images liées à leur fichier** (Image, Galerie avec « Lien vers : fichier média ») et liens vers une image, une vidéo YouTube ou un fichier MP4 dans le texte : lightbox du thème, une par galerie. La lightbox de WordPress est coupée.
- **Titres dans un mega menu ou le bandeau du haut** : rendus en paragraphe (`data-mrz-heading`, classe `mrz-heading--h<n>`), même apparence.
- **Paragraphe** : `{year}` et `{site}` remplacés par l'année et le nom du site (copyright du footer).
- **Icônes sociales** : toujours à la couleur du texte, sans les couleurs des réseaux (le CSS de WordPress pour ce bloc n'est pas chargé, ni ses styles « Logos seulement » et « Pilule » ; taille : `--mrz-social-icon-size`).
- **Styles globaux** : les couleurs, dégradés, tailles et ombres par défaut de WordPress sont retirés (`mrz_theme_trim_default_presets()`) ; seuls ceux du thème existent.

## Blocs sur mesure du parent (`blocks/`)
Dynamiques : le HTML vient de `render.php`, à l'affichage.

| Bloc | Contenu | Attributs |
| --- | --- | --- |
| `mrz/anchors` (Sous-menu d'ancres) | Aucun : un lien par bloc du premier niveau de la page qui a une ancre HTML. Seuls les blocs **renommés** (Vue en liste > Renommer, `metadata.name`) y figurent, avec leur nom ; si aucun ne l'est, toutes les sections ancrées, avec leur premier titre | `sticky` (collé sous le header, oui par défaut), `position` (`center`, `left`), `align` (`full`), couleurs de fond et de texte |
| `mrz/marquee` (Bandeau défilant) | Blocs intérieurs : un Paragraphe par texte, une Image par logo (texte alternatif de l'image ; lien de l'image ou du paragraphe repris) | `speed` (`slow`, `normal`, `fast`), `direction` (`left`, `right`), `separator` (entre deux textes), couleurs, marges intérieures |
| `mrz/carousel` (Carrousel) | Blocs intérieurs : chaque bloc est une diapositive (Carte, Image, Groupe…) | `label` (nom pour les lecteurs d'écran : le titre de la section), `perView` (diapositives par écran sur ordinateur, 1 à 6 par demi ; 1 sur mobile, 2 en tablette), `autoplay` (secondes, 0 : non ; bouton pause affiché), `dots` |

## Compositions (`patterns/`)
Catégorie « MRZ Theme » de l'inserteur. Textes et liens à remplacer, images à ajouter.

| Slug | Contenu |
| --- | --- |
| `mrz-theme/banner` | Couverture : `h1`, texte, deux boutons |
| `mrz-theme/text` | Surtitre, titre, texte, deux boutons |
| `mrz-theme/cards` | Trois cartes en grille, cascade |
| `mrz-theme/key-figures` | Trois chiffres clés avec compteur |
| `mrz-theme/media-text` | Texte et média |
| `mrz-theme/call-to-action` | Titre, texte, bouton centrés sur la couleur principale |
| `mrz-theme/faq` | Accordéon, un seul ouvert, largeur de lecture |
| `mrz-theme/card-carousel` | Carrousel de quatre cartes |
| `mrz-theme/footer` | Footer en colonnes (à mettre dans une section globale « Footer ») |
| `mrz-theme/page-presentation` | Modèle de page : bannière, texte, cartes, chiffres clés, appel à l'action |
| `mrz-theme/page-contact` | Modèle de page : titre, coordonnées et formulaire, FAQ |

Les deux modèles de page (`Block Types: core/post-content`, `Post Types: page`) sont proposés à la création d'une page.

### Compositions de l'enfant
Une rangée de maquette faite de blocs du cœur devient une composition de l'enfant : `patterns/<nom>.php` (en-tête `Title`, `Slug: mrz-theme-child/<nom>`, `Categories: mrz-theme`), chargée automatiquement par WordPress. Construite selon l'ordre de construction : réglages natifs et styles de bloc d'abord ; une classe `mrzchild-<nom>` seulement sur son Groupe racine, si rien d'autre ne suffit, jamais sur les blocs intérieurs.

WordPress garde la liste des compositions en cache jusqu'au changement de version du thème. Après l'ajout ou la modification d'une composition, vider le cache du parent et de l'enfant :

```bash
wp eval 'wp_get_theme()->delete_pattern_cache(); wp_get_theme( get_template() )->delete_pattern_cache();'
```

## Compositions synchronisées
Un même morceau posé dans plusieurs pages (FAQ, appel à l'action, encart) : une composition synchronisée (`wp_block`), modifiée une fois pour toutes. Ce n'est pas une section globale : elle ne s'affiche que là où on la pose.
- **Balisage dans la page** : `<!-- wp:block {"ref":N} /-->`, où `N` est l'ID du `wp_block`.
- **Création** : `wp_insert_post( array( 'post_type' => 'wp_block', 'post_status' => 'publish', 'post_title' => '<Nom>', 'post_content' => $balisage ) )`. Synchronisée : sans meta `wp_pattern_sync_status` ; non synchronisée (simple modèle) : meta `wp_pattern_sync_status` à `unsynced`. Valider `$balisage` avant.
- Noter l'ID et les pages où elle sert dans la fiche du site (`AGENTS.md` de l'enfant).
- **Texte qui varie d'une page à l'autre** : substitutions de contenu. Dans la composition, le bloc à varier (Paragraphe, Titre, Bouton, Image) porte un nom et la liaison `"metadata":{"name":"Titre","bindings":{"__default":{"source":"core/pattern-overrides"}}}` ; dans la page, `<!-- wp:block {"ref":N,"content":{"Titre":{"content":"Autre texte"}}} /-->`. Si la mise en page varie aussi, c'est une composition (copiée), pas une synchronisée.
- Écran : MRZ Theme > Compositions (`site-editor.php?p=/pattern`).

## Bloc sur mesure de l'enfant
**Critère d'entrée** : une donnée dynamique (requête, champ, état de WooCommerce), une interaction JS, ou un rendu impossible en blocs (texte sur un cercle en SVG). Jamais pour une mise en page : celle-ci se fait en blocs du cœur, styles et compositions. Une liste de contenus passe par MRZ Display Post, pas par un bloc.
1. Dossier `blocks/<nom>/` de l'enfant, enregistré automatiquement par le parent (`mrz_theme_register_blocks()`).
2. `block.json` (`apiVersion` 3, nom `mrzchild/<nom>`, catégorie `mrz-theme`, `textdomain` du thème), `render.php` (bloc **dynamique** : le HTML est produit en PHP à l'affichage, il peut évoluer sans rendre les pages invalides), `index.js` + `index.asset.php` (éditeur sans build : `wp.element.createElement`, `wp.blockEditor`, `wp.components`). Modèles : `blocks/anchors`, `blocks/marquee`, `blocks/carousel` du parent.
3. Contenu saisissable : blocs intérieurs (`InnerBlocks`) plutôt que des champs maison.
4. CSS dans `css/<partie>.css` de l'enfant, sur `.wp-block-mrzchild-<nom>`, avec les variables du site.

Code (`render.php`) :
- **Échapper toute sortie** : `esc_html()`, `esc_url()`, `esc_attr()` ; `get_block_wrapper_attributes()` pour l'enveloppe.
- **Images** : `wp_get_attachment_image( $id, $taille )`, jamais une balise `<img>` à la main. Image recadrée (`object-fit: cover`) en chargement différé : WordPress ajoute `sizes="auto"` et le fichier choisi peut être trop petit, donc flou : demander la taille `full`.
- **Aucun texte visible en dur** : tout texte vient du contenu du bloc (blocs intérieurs, attribut saisi), qui se traduit avec la page. L'enfant n'a pas de fichier de traduction.
- **Liens** : `target="_blank"` toujours avec `rel="noopener"`. Un lien sans texte visible porte un texte pour les lecteurs d'écran.
- Variables PHP préfixées `$mrzchild_`. Jamais de bloc `mrz/` ni de composition `mrz-theme/` dans l'enfant.

## Balisage de référence
Le balisage enregistré doit être exactement celui que produit l'éditeur. Exemples tirés de la page de recette de MRZ-Dev (page d'accueil, ID 7) : section, Couverture, cartes, galerie, accordéon, carrousel, bandeau, ancres.

```html
<!-- wp:group {"metadata":{"name":"Apparition"},"align":"full","backgroundColor":"light","layout":{"type":"constrained"},"mrzMotion":"fade-up"} -->
<div id="demo-apparition" class="wp-block-group alignfull has-light-background-color has-background"><!-- wp:heading -->
<h2 class="wp-block-heading">Titre de la section</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Bouton</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Contour</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-primary-background-color has-background"><!-- wp:heading {"level":3,"className":"is-style-mrz-figure-count"} -->
<h3 class="wp-block-heading is-style-mrz-figure-count">1 200</h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
```

- L'ancre HTML d'un bloc est l'attribut `id` de sa balise, pas un attribut du commentaire.
- Un fond de la palette : `"backgroundColor":"light"` dans le commentaire, classes `has-light-background-color has-background` dans le HTML.
- Une marge intérieure de préréglage : `"style":{"spacing":{"padding":{"top":"var:preset|spacing|section-sm"}}}` dans le commentaire, `style="padding-top:var(--wp--preset--spacing--section-sm)"` dans le HTML.
- Formulaire, liste MRZ Display Post, carte MRZ Maps : bloc Code court (`<!-- wp:shortcode -->[gravityform id="1" title="false" description="false"]<!-- /wp:shortcode -->`).

## Valider avant d'enregistrer
Depuis le dépôt du parent sur MRZ-Dev (après `npm install`), contre le WordPress du site visé :

```bash
WP_PATH=<site>/app/public npm run validate -- /chemin/absolu/page.html
```

- `WP_PATH` est la racine WordPress du site (le dossier qui contient `wp-includes/`). Sans `WP_PATH`, le script prend le WordPress quatre dossiers au-dessus de `tools/` (celui de MRZ-Dev). `npm run` s'exécute dans le dossier du parent : donner un chemin absolu au fichier.
- Le script charge **les scripts de l'éditeur du WordPress du site** (`wp-includes/js/dist`) et signale chaque bloc invalide (HTML attendu et HTML trouvé) et chaque bloc dans un **ancien format** (accepté, mais réécrit par l'éditeur à l'ouverture).
- **Limite** : il ne déclare que les blocs du parent (`blocks/` du parent) et ses réglages. Un bloc `mrzchild/` n'est pas vérifié : ouvrir la page dans l'éditeur. Les styles de bloc ne sont qu'une classe et passent sans déclaration.

Le balisage attendu change avec les versions de WordPress (en 7.1, l'image ou la vidéo d'une Couverture passe avant son voile, et la vidéo porte `data-object-fit="cover"`) : toujours valider contre le WordPress du site, jamais de mémoire.
