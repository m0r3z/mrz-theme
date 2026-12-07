# Composants et réglages du thème

Fiche de référence pour l'IA, lue quand la tâche touche ce sujet. Les règles générales sont dans `../../AGENTS.md`.

## Header transparent
Header transparent : automatique quand l'option du Customizer est cochée et que la page commence par une Couverture (image ou vidéo de fond). Pour le forcer ou le couper sur une page : meta box « MRZ Theme » de la page (`_mrz_transparent_header` à `on` ou `off`).
Sous un header transparent, la Couverture du haut reçoit en haut `--spacing-section` + `--mrz-header-offset` (place du header). Un premier bloc qui n'est pas une Couverture ne rend pas le header transparent.

## Options
- Customizer natif, panneau « MRZ Theme » (le logo natif y est déplacé, section Header), ouvert par le menu d'admin « MRZ Theme » (`inc/admin.php`), qui porte aussi les sections globales. Pas de page d'options sur mesure : garder les écrans natifs de WordPress. Lecture : `mrz_theme_option( 'nom' )`, valeurs par défaut dans `inc/options.php`.
- Le point de rupture mobile est un réglage : les classes `.mrz-desktop-only` et `.mrz-mobile-only` sont pilotées par du CSS en ligne, pas par Tailwind. Une variable ne peut pas servir dans `@media` : l'enfant recopie la valeur du réglage (`@media (max-width: <valeur>px)`) et la note dans sa fiche de site.
- Classes `.mrz-bg--*` (`light`, `dark`, `primary`, `secondary`, `tertiary`, `quaternary` ; `src/css/components.css`) : le pendant des fonds de la palette pour le balisage PHP du parent (bannière d'article). Elles redéfinissent fond, texte et texte atténué. Dans une page, le fond se règle sur le bloc, jamais par ces classes.

## Réglages par page
Meta box native « MRZ Theme » (`inc/page-options.php`), sans ACF, sur tous les types publics. Metas `_mrz_hide_header` (`'1'` ou absente) et `_mrz_transparent_header` (`on`, `off` ou absente). Lecture : `mrz_theme_page_option( '_mrz_hide_header' )`. Classe du body : `mrz-no-header`. Ne jamais écrire de CSS sur `.page-id-*` : passer par ces réglages.
- **Titre** : une page n'affiche jamais son titre ; son premier bloc porte le `<h1>`. Un article affiche toujours son titre.
- **Footer** : section globale ; on le retire d'une page par ses conditions, pas par un réglage de page.

## Sections globales
CPT `mrz_section`, édité en blocs comme une page. Meta box native « Emplacement et conditions » (`inc/global-sections.php`). Place dans l'ordre de construction : `../../AGENTS.md`.

### Emplacements
Liste de référence : `mrz_theme_global_section_hooks()`. Meta `mrz_section_hook` ; `mrz_section_priority` ordonne plusieurs sections au même emplacement (10 par défaut).

| Emplacement | Position |
| --- | --- |
| `mrz_topbar` | Bandeau au-dessus du header et en haut du panneau du panier (`mrz_theme_topbar( 'header' \| 'cart' )`). Ses images ne prennent pas la priorité de chargement, ses titres deviennent des paragraphes |
| `mrz_before_header`, `mrz_after_header` | Autour du header |
| `mrz_before_content`, `mrz_after_content` | Début et fin du contenu principal |
| `mrz_footer` | Le footer du site, dans `<footer class="mrz-footer">` |
| `mrz_before_footer`, `mrz_after_footer` | Avant et après le footer |
| `mrz_mobile_menu_end` | En bas du menu mobile |
| `woocommerce_before_shop_loop` | Au-dessus de la liste des produits |
| `woocommerce_after_single_product` | Sous la fiche produit |
| Aucun | Colonne de mega menu (voir Sous-menus du header) |

### Conditions
- `mrz_section_display` : `all` (tout le site), `include` (seulement sur…), `exclude` (partout sauf sur…).
- `mrz_section_post_types` : types publics ; un type couvre ses contenus et ses listes.
- `mrz_section_posts` : IDs séparés par des virgules ; avec Polylang, un ID vaut aussi pour sa traduction.

### Quand l'utiliser
- Ce qui entoure le contenu et s'affiche seul, selon l'emplacement et les conditions : footer, bandeau du haut, colonne de mega menu, bloc sur tout un type de contenu (sous chaque fiche produit). Exemple : bannière avant le footer sur tout le site, emplacement `mrz_before_footer`, conditions `all`.
- Pas pour un même bloc posé à la main dans quelques pages : c'est une composition synchronisée (`docs/ia/blocs.md`).

### Fonctions PHP
- `mrz_theme_global_section_matches( $section_id )` : la section s'affiche-t-elle sur la page courante.
- `mrz_theme_page_sections()` : sections de la page courante.
- `mrz_theme_render_global_section( $section_id )` : affiche une section (dans un hook de l'enfant, par exemple).
- `mrz_theme_content_blocks( $post_id )` : le thème lit le contenu des sections comme celui de la page (header transparent, sous-menu d'ancres, animations).
- `mrz_theme_displayed_id()` : contenu en blocs de la page affichée (page, page des articles, Boutique, 404).
- Polylang : voir `integrations.md`.

### Footer
- Le parent n'a pas de footer par défaut (ni widgets, ni menu de footer, ni copyright). Le footer d'un site est une section globale à l'emplacement `mrz_footer`, que `footer.php` enveloppe dans `<footer class="mrz-footer">`.
- Le parent fournit la composition `mrz-theme/footer` (catégorie Footer) : phrase et bouton, icônes sociales (bloc du cœur, à la couleur du texte), colonnes de liens (style de liste « Liste de liens »), colonne libre, séparateur et ligne du bas (balises `{year}` et `{site}`). Un logo : bloc Image centré. Apparence : variables `--mrz-footer-*` et les fonds de la palette. Quand une maquette s'en écarte trop, l'enfant fait sa propre composition.
- Les liens du footer sont écrits dans la section globale, pas dans des menus WordPress : une section globale se traduit en une fois avec Polylang, au lieu d'un menu par emplacement et par langue.

## Transitions de page
Customizer > Transitions de page : fondu, glissement, rideau ou zoom, en View Transitions entre documents (CSS seul, `inc/customizer.php`). En deux temps : l'ancienne page disparaît entièrement sur la « couleur entre les deux pages » (fond du site par défaut), puis la nouvelle arrive ; jamais de superposition. Le header (`view-transition-name: mrz-header`) et la barre d'admin restent immobiles. Un lien du menu mobile ferme d'abord le menu, la page change une fois la fermeture finie (`--mrz-menu-close-duration`) : la transition part d'une page propre. Coupées si le visiteur limite les animations. Un effet propre au site (transformation d'image, révélation circulaire) va dans l'enfant ; ne jamais réutiliser le nom `mrz-header`.

## Carrousel
Pour tout ce qui défile (cartes, témoignages, images) : le bloc **Carrousel** (`mrz/carousel`, `docs/ia/blocs.md`). Dans un template PHP (bloc sur mesure, gabarit), la même mécanique :
```php
mrz_theme_carousel_open( array( 'label' => $mrzchild_title, 'autoplay' => 0, 'dots' => true ) );
foreach ( $mrzchild_items as $mrzchild_item ) {
	echo '<li class="mrz-carousel__slide">…</li>';
}
mrz_theme_carousel_close();
```
- Défilement natif du navigateur (scroll-snap) : glissé au doigt, trackpad, flèches du clavier sur la piste. `assets/js/carousel.js` (commandes) ne se charge que sur les pages qui appellent `mrz_theme_carousel_open()`.
- `label` : le titre de la section (nom du carrousel pour les lecteurs d'écran). Sans libellé, le carrousel n'est pas une région nommée (pas de `role="region"`). `autoplay` : secondes entre deux défilements, 0 par défaut ; activé, un bouton pause est toujours affiché, et la lecture s'arrête au survol, au focus et si l'utilisateur limite les animations (RGAA 13.8).
- Précédent et Suivant avancent d'une page de cartes visibles ; en fin de liste, Suivant revient au début. Commandes masquées si tout tient à l'écran.
- Apparence dans l'enfant : `--mrz-carousel-per-view` (le bloc la règle avec son réglage « Diapositives par écran », par `--mrz-carousel-per-view-lg` ; décimales acceptées : `3.5` montre la moitié de la suivante), `--mrz-carousel-gap`, `--mrz-carousel-button-size`, `--mrz-carousel-button-bg` et `--mrz-carousel-button-color` (transparent et texte par défaut), `--mrz-carousel-dot-size`.

## Lightbox
- `assets/js/lightbox.js` (`<dialog>` natif) s'ouvre sur les images d'une Galerie ou d'une Image liées à leur fichier (une lightbox par galerie), les liens vers une image, une vidéo YouTube, ou un fichier MP4 ou WebM du site dans un contenu (`.mrz-blocks`, `.mrz-prose`), et les galeries natives `[gallery link="file"]`. Chargé seulement si la page en a besoin (`inc/lightbox.php` regarde le contenu). La lightbox de WordPress (« Agrandir au clic ») est coupée dans `theme.json`.
- Image affichée en entier ; plus grande que l'écran, elle passe en taille réelle au clic (ou bouton loupe) et l'on s'y déplace en faisant défiler. Flèches, Échap, glissé au doigt, focus rendu au lien.
- Vidéos : lecteur chargé seulement à l'ouverture, `youtube-nocookie.com`. Ça reste un service tiers : à mentionner dans la politique de confidentialité du site. Vimeo n'est pas pris en charge : une vidéo Vimeo s'héberge sur le site en MP4, ou passe par YouTube. Fichier MP4 ou WebM : lecteur natif avec ses commandes ; le texte du lien nomme la vidéo. Une vidéo parlée a besoin de sous-titres ou d'une transcription à côté (RGAA 4).
- Dans un bloc sur mesure : un lien `<a href="(image en taille réelle)" data-mrz-lightbox="groupe">` autour de l'image et `wp_enqueue_script( 'mrz-lightbox' )`. Jamais de lightbox maison ni de bibliothèque (Fancybox, GLightbox).

## Sous-menus du header
Menus principal et secondaire, jusqu'à trois niveaux. Ouverts au survol (fermeture retardée de 0.2s), au clavier (Tab entre dans le sous-menu, Échap le ferme et rend le focus au lien parent) et au toucher (premier appui ouvre, second suit le lien). Le premier niveau part du bas du header (coins du haut droits, même fond que le header par défaut) ; un pont invisible garde le survol entre le lien et le sous-menu. Un sous-menu qui sortirait de l'écran s'ouvre vers la gauche (classe `.mrz-submenu--flip`). Tout est dans le parent (`src/css/components.css`, `assets/js/main.js`) : l'enfant ne règle que l'apparence, par les variables `--mrz-submenu-*`.
- **Mega menu** : classe CSS `mrz-megamenu` sur un élément du premier niveau (Apparence > Menus, « Classes CSS »). Son sous-menu devient un panneau en colonnes : chaque élément du deuxième niveau est un titre de colonne, ses enfants sont listés dessous, toujours visibles. Échap ferme tout le panneau et rend le focus au lien du premier niveau. Une **section globale** placée au deuxième niveau (boîte « Sections globales » d'Apparence > Menus) forme une colonne : image, texte, bouton, carte… Emplacement de la section : aucun. Elle n'apparaît que dans le mega menu du header (retirée du menu mobile, du menu secondaire et du premier niveau). Dans le menu, ses titres deviennent des paragraphes (le menu passe avant le `h1` de la page), elle perd les marges du site et ses images ne prennent pas la priorité de chargement. Apparence : `--mrz-megamenu-columns` (`auto-fit` : une colonne par élément du deuxième niveau, ou un nombre), `--mrz-megamenu-column-min`, `--mrz-megamenu-width`, et les `--mrz-submenu-*` ; une mise en forme propre au site va dans `css/header.css` de l'enfant, sur `.mrz-megamenu`. Ne jamais recoder l'ouverture ni Échap dans l'enfant.
- **Dispositions du header** (Customizer > Header) : classique, menu à gauche (`parts/header/header-left.php`), centrée, logo centré (`parts/header/header-split.php` : menu principal à gauche, logo au centre, menu secondaire et outils à droite ; sur mobile, logo à gauche), bouton Menu à gauche (`parts/header/header-button.php` : logo et bouton Menu à gauche, menu et outils à droite). Réglage « Bouton Menu sur ordinateur » (`mrz_menu_button_desktop` : `none`, `replace` à la place du menu principal, `add` en plus du menu principal) : le bouton ouvre le panneau du menu mobile, qui montre le menu Mobile s'il est affecté, sinon le menu principal. Option « Menu » écrit à côté de l'icône (`mrz_menu_button_label`), qui devient le nom du bouton.

## Menu mobile
Quatre styles au choix (Customizer > Header mobile, theme_mod `mrz_mobile_menu_style` : `right`, `left`, `fullscreen`, `dropdown`), sur le même balisage `parts/mobile-menu/offcanvas.php`, classe `.mrz-offcanvas--<style>`. Le parent ne pose que la position et l'ouverture.
- **Plein écran** : le fond arrive en fondu, puis le contenu monte légèrement. Le header reste visible par-dessus (classe `.is-menu-open` sur `.mrz-header`, couleurs du panneau, logo normal) et son burger ferme le menu ; le bouton fermer du panneau n'est pas affiché. Le panneau n'est pas une fenêtre modale : le header reste actif, le reste de la page devient inerte. Le contenu commence sous le header (`--mrz-menu-offset`, mesuré par `main.js`).
- **Burger** : trois traits, croix quand le menu est ouvert (tous les styles). Le libellé « Menu » se place du côté extérieur : à droite de l'icône quand le bouton est à gauche du header, à gauche quand il est dans `.mrz-header__end`.
- **Vitesses** : `--mrz-menu-open-duration` et `--mrz-menu-close-duration` (`variables.md`), pour les quatre styles ; `main.js` lit la durée de fermeture.
- L'apparence (fond, flou, opacité, survol des liens) se fait dans `css/mobile-menu.css` de l'enfant, en ciblant `.mrz-offcanvas--<style> .mrz-offcanvas__panel`. Ne pas copier le template.
