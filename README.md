# MRZ Theme

Thème WordPress classique et léger de l'Agence Double A. Il remplace Salient + WPBakery sur les nouveaux projets, et succède à MRZ Theme Experience (constructeur ACF), gelé pour les sites déjà construits avec lui.

- **Éditeur de blocs (Gutenberg) verrouillé** : blocs du cœur aux couleurs du site, palette du Customizer, pas de couleur ni de taille libre. Le contenu reste du HTML dans `post_content` : il survit à un changement de thème ou de prestataire.
- **Trois blocs sur mesure** (sous-menu d'ancres, bandeau défilant, carrousel), des styles de bloc (carte, chiffre clé, surtitre, icône, mosaïque, accordéon…) et des compositions prêtes à l'emploi, dont des modèles de page.
- **Aucune extension requise** pour construire une page. ACF ne sert qu'aux données d'un site (types de contenu et champs).
- **Un seul CSS compilé** (Tailwind v4), CSS des blocs chargé bloc par bloc, JS vanilla sans jQuery, en petits modules chargés seulement là où ils servent.
- **Retouches sans compiler** : le thème enfant redéfinit des variables CSS et ajoute du CSS classique.

Ce guide s'adresse à la personne qui installe ou retouche un site. Les règles détaillées pour l'IA sont dans [AGENTS.md](AGENTS.md).

## Sommaire

1. [Prérequis](#prérequis)
2. [Démarrer un site](#démarrer-un-site)
3. [Construire une page](#construire-une-page)
4. [Réglages par page](#réglages-par-page)
5. [Sections globales](#sections-globales)
6. [Menu MRZ Theme](#menu-mrz-theme)
7. [Retoucher un site à la main](#retoucher-un-site-à-la-main)
8. [Blog, CPT et plugins](#blog-cpt-et-plugins)
9. [Pour l'IA](#pour-lia)
10. [Faire évoluer le thème parent](#faire-évoluer-le-thème-parent)
11. [État et feuille de route](#état-et-feuille-de-route)

## Prérequis

| Élément | Version |
| --- | --- |
| WordPress | 6.6 ou plus (testé jusqu'à 7.1) |
| PHP | 8.1 ou plus |
| Safe SVG | Requis pour les icônes en SVG (style d'image « Icône ») et un logo en SVG : WordPress refuse les SVG sans lui, et il les nettoie |
| Rank Math | Titre et meta description de chaque page |
| ACF Pro | Seulement si le site a des types de contenu ou des champs à lui (fiches) : jamais pour la mise en page |

Aucun Node n'est nécessaire sur le serveur : le CSS compilé (`dist/main.css`) et les blocs (JavaScript sans build) sont livrés avec le thème.

## Démarrer un site

1. Installer le thème parent `mrz-theme` (zip de la dernière release) et un thème enfant copié de celui du starter (site Local `starter-mrz-theme`, source de l'enfant des nouveaux sites). Activer **l'enfant**, jamais le parent seul. L'enfant de MRZ-Dev sert au développement du parent, pas de modèle.
2. **Apparence > Menus** : affecter les emplacements.

   | Emplacement | Rôle |
   | --- | --- |
   | Primary menu | Menu du header (3 niveaux) |
   | Secondary menu | Menu secondaire à droite du header, avant la recherche, le compte et le panier (2 niveaux) ; repris sous le menu principal dans le menu mobile. Vide = rien ne s'affiche |
   | Mobile menu | Menu mobile ; s'il est vide, le menu principal est repris |

3. **MRZ Theme** (menu de l'admin) : couleurs, logo, header, menu mobile, 404 (voir [Menu MRZ Theme](#menu-mrz-theme)). Les couleurs réglées ici forment la palette de l'éditeur de blocs.
4. **Le footer** : le thème n'en affiche aucun par défaut. Créer une section globale placée à l'emplacement « Footer », à partir de la composition « Footer » (voir [Sections globales](#sections-globales)). Sans elle, le site n'a pas de pied de page.
5. Dans le `style.css` de l'enfant : polices et variables du client (voir [Retoucher un site à la main](#retoucher-un-site-à-la-main)).

## Construire une page

Les pages, les articles et les sections globales s'éditent avec l'éditeur de blocs. Une nouvelle page propose les modèles du thème (« Page de présentation », « Page contact ») ; l'inserteur propose les compositions de la catégorie **MRZ Theme** (bannière, texte, cartes, chiffres clés, texte et média, appel à l'action, FAQ, carrousel de cartes, footer).

- **Une section** = un Groupe pleine largeur. Fond : une couleur de la palette (le texte, les liens et les boutons suivent) ou un dégradé de la palette. Espacement : celui des sections par défaut, ou réglé en haut et en bas (compact, normal, grand, aucun).
- **Une bannière** = une Couverture pleine largeur avec le titre en H1 (image ou vidéo de fond, voile, hauteur). Si l'option est cochée, le header devient transparent sur toute page qui commence par une Couverture.
- **Un seul H1 par page**, dans le premier bloc : la page n'affiche jamais son titre.
- **Mot en couleur dans un titre** : le mettre en italique (bouton *I*).

### Ce que le thème ajoute à l'éditeur

| Élément | Où | Effet |
| --- | --- | --- |
| Lien fléché | Style du bloc Bouton | Texte souligné suivi d'une flèche (« Voir tout », « Télécharger ») |
| Surtitre | Style du bloc Paragraphe | Petite ligne au-dessus d'un titre |
| Chiffre clé, avec ou sans compteur | Style du bloc Titre | Chiffre en grand ; le compteur le fait monter depuis 0 à l'écran |
| Carte | Style du bloc Groupe | Bloc encadré (icône ou image, titre, texte, lien en bas). Plusieurs cartes : un Groupe en grille autour |
| Accordéon | Style du bloc Groupe | Ses blocs Détails (questions) ne restent ouverts qu'un à la fois. Sans JavaScript |
| Icône | Style du bloc Image | Un SVG prend la couleur du texte |
| Mosaïque | Style du bloc Galerie | Images à leur format d'origine, en colonnes |
| Liste de liens | Style du bloc Liste | Sans puces ni soulignement (footer) |
| Première colonne collante | Style du bloc Colonnes | La première colonne reste à l'écran pendant que l'autre défile |
| Animation au défilement | Panneau « MRZ Theme » des Groupe, Colonnes, Couverture, Média et texte, Galerie, Détails, Carrousel | Apparition vers le haut, fondu, zoom, cascade. Jamais sur le premier bloc, coupée si le visiteur limite les animations |
| Parallaxe | Panneau « MRZ Theme » de la Couverture | L'image de fond défile moins vite que la page |
| Vidéo sur mobile | Panneau « MRZ Theme » d'une Couverture vidéo | Par défaut, la vidéo ne se lit pas sur mobile : l'image de prévisualisation reste seule |
| Sous-menu d'ancres | Bloc | Liens vers les sections ancrées (seulement celles renommées dans la Vue en liste, si l'une l'est), collé sous le header en option |
| Bandeau défilant | Bloc | Textes (paragraphes) ou logos (images) qui défilent, avec bouton pause |
| Carrousel | Bloc | Chaque bloc intérieur est une diapositive ; défilement automatique en option, avec bouton pause |

- **Vidéo de fond** : une Couverture avec un fichier vidéo de la médiathèque (pas de YouTube ni de Vimeo en fond) et une **image de prévisualisation** (réglage de la Couverture). L'image s'affiche d'abord et reste seule sur mobile (sauf réglage), si le visiteur limite les animations ou économise ses données ; la vidéo se lit ensuite, avec un bouton pause.
- **Lightbox** : une image ou une galerie liée à son fichier (« Lien vers : fichier média ») s'ouvre dans la lightbox du thème, comme les liens vers une image, une vidéo YouTube ou un fichier MP4 dans le texte.
- **Formulaire, liste MRZ Display Post, carte MRZ Maps** : leur shortcode dans un bloc Code court.
- Les couleurs, tailles de texte, espacements et dégradés proposés sont ceux du site : pas de couleur ni de taille libre, pour garder le contraste et l'unité du site.

### Ajouter un bloc ou une composition sur mesure

On part toujours du natif : réglages du bloc, styles, compositions, puis seulement un bloc de l'enfant. L'ordre complet est dans [AGENTS.md](AGENTS.md) (« Ordre de construction »), les recettes dans [docs/ia/blocs.md](docs/ia/blocs.md). Une mise à jour du parent ne touche jamais les blocs ni les compositions de l'enfant.

## Réglages par page

Chaque page, article ou CPT a, dans la colonne de droite de son édition, une boîte **MRZ Theme** :

| Réglage | Effet |
| --- | --- |
| Masquer le header | Masque le header et le menu mobile (landing page). Le bandeau du haut et les sections globales placées avant ou après le header restent. Le body reçoit `mrz-no-header` |
| Header | Défaut (réglage du Customizer), transparent ou non transparent, pour cette page seulement |

- **Titre** : une page n'affiche jamais son titre, son contenu porte son propre `<h1>` (en général le premier bloc). Un article affiche toujours le sien. Les pages faites d'un seul bloc ou shortcode (panier, commande, compte, mentions légales) ont donc besoin d'un `<h1>` dans leur contenu.
- **Footer** : c'est une section globale. Pour le retirer d'une page, l'exclure dans les conditions de la section (« Partout sauf sur… »).

## Sections globales

**MRZ Theme > Global sections.** Une section globale se construit comme une page (éditeur de blocs) et s'affiche automatiquement à l'emplacement choisi (c'est ainsi qu'on fait le footer et le bandeau du haut), ou forme une colonne de mega menu (aucun emplacement). Un même bloc répété à la main dans quelques pages : une **composition synchronisée** de WordPress, pas une section globale.

| Emplacement | Position |
| --- | --- |
| Top bar (above the header, hidden on scroll) | **Bandeau au-dessus du header** (« Livraison offerte dès… ») : il défile avec la page, le header sticky reste seul en haut ; sous un header transparent, le header descend sous le bandeau puis remonte. Immobile pendant les transitions de page, comme le header. Les mêmes sections s'affichent en haut du panneau du panier. Espacement réduit et texte plus petit d'office ; fond par un Groupe de la couleur voulue. Rien ne s'affiche sans section |
| Before the header / After the header | Autour du header |
| Before the content / After the content | Au début ou à la fin du contenu principal |
| Footer (the site footer) | **Le footer du site**, dans la balise `<footer>`. Le thème n'a pas d'autre footer |
| Before the footer / After the footer | Avant ou après le footer |
| Mobile menu: below the links | En bas du menu mobile |
| WooCommerce: before the product list | Au-dessus de la liste des produits |
| WooCommerce: after a product | Sous la fiche produit |

**Où l'afficher** (boîte « Location and conditions », colonne de droite) :

| Choix | Effet |
| --- | --- |
| Sur tout le site | Partout (par défaut) |
| Seulement sur… | Uniquement sur les types de contenus et les contenus choisis |
| Partout sauf sur… | Partout, sauf sur les types de contenus et les contenus choisis |

Un type de contenu couvre ses contenus et ses pages de liste : « Articles » inclut le blog, les catégories et les étiquettes ; « Produits » inclut la boutique et les catégories de produits. « Contenus précis » vise des pages par leur ID (séparés par des virgules) : une page, la page du blog, la boutique.

La **priorité** ordonne plusieurs sections au même emplacement (10 par défaut, plus petit = plus haut). La colonne « Where it shows » de la liste résume où chaque section apparaît. Seules les sections publiées s'affichent.

## Menu MRZ Theme

Le menu **MRZ Theme** de l'admin rassemble le thème :

- **Theme options** ouvre le Customizer natif directement sur le panneau MRZ Theme, avec l'aperçu en direct ;
- **Global sections** liste les [sections globales](#sections-globales) ;
- **Compositions** ouvre l'écran Compositions de WordPress : toutes les compositions avec leur aperçu, celles du thème (modèles insérés en copie) et « Mes compositions » (créées dans l'admin, dont les synchronisées, à modifier une fois pour toutes les pages).

Restent à leur place native : les menus (**Apparence**), le titre, le slogan et l'icône du site (**Personnaliser > Identité du site**). Les couleurs de la charte sont dans le Customizer. Le reste de l'identité visuelle (polices, tailles, rayons) est dans le CSS de l'enfant.

Les écrans Design (éditeur du site) et Polices, faits pour les thèmes en blocs, sont retirés d'Apparence ; Compositions est passé dans le menu MRZ Theme.

| Section | Réglage | Défaut |
| --- | --- | --- |
| MRZ Theme > Colors | Fond du site (vide = blanc) ; texte courant (vide = comme les titres) ; couleurs principale, secondaire, tertiaire et quaternaire de la marque, chacune avec « Texte sur … » (automatique, Sombre ou Clair) ; sombre (texte sur fond clair, et un fond de la palette) ; clair (texte sur fond sombre, et un fond de la palette) ; bordures et traits. Le texte suit le fond : sur un fond sombre, il passe en Clair | vide, vide, `#2a5bd7`, `#1d1d1f`, `#e0a526`, `#8a5cc2` (texte : automatique), `#20201f`, `#f4f4f2`, `#dededd` |
| MRZ Theme > Header | Logo (le logo natif de WordPress, déplacé ici) | |
| | Logo du header transparent : affiché avant le défilement, remplacé par le logo principal ensuite | aucun |
| | Hauteur du logo : desktop, mobile (px) | 48, 40 |
| | Disposition : classique (logo à gauche, menu à droite), menu à gauche (logo, menu juste après, outils à droite), centrée (logo au-dessus, menu dessous), logo centré (menu principal à gauche, menu secondaire et outils à droite ; logo à gauche sur mobile) ou bouton Menu à gauche (logo et bouton Menu à gauche, sur ordinateur comme sur mobile ; menu principal et outils à droite. Avec « Bouton Menu sur ordinateur » à la place du menu principal, il ne reste à droite que le menu secondaire et les outils) | classique |
| | Bouton Menu sur ordinateur : non (mobile seulement), à la place du menu principal, ou en plus du menu principal. Il ouvre le panneau du menu mobile (menu Mobile s'il est affecté, sinon le menu principal) | non |
| | Mot « Menu » écrit à côté de l'icône du bouton Menu | non |
| | Header sticky | oui |
| | Cacher le header en descendant : il glisse hors de l'écran, revient en remontant et en bas de la page (rend le header collant même si « Header sticky » est décoché ; reste visible quand il a le focus, qu'une recherche est ouverte ou que le menu mobile est ouvert) | non |
| | Header transparent quand applicable (pages qui commencent par une Couverture) | non |
| | Recherche : icône qui déplie le formulaire de recherche (Échap ou clic ailleurs pour fermer) | non |
| | Chercher dans : tout le site, les articles, les pages ou les produits (WooCommerce actif ; résultats affichés comme une page boutique), pour tous les formulaires de recherche et une recherche tapée dans l'adresse (`?s=`) | tout le site |
| | Lien vers le compte : icône vers la page « Mon compte » de WooCommerce, à côté du panier | non |
| MRZ Theme > Mobile header | Header sticky sur mobile | oui |
| | Menu mobile : panneau à droite, panneau à gauche, plein écran, ou déroulé sous le header (le burger ouvre et ferme). Le parent ne pose que la position et l'ouverture ; fond, flou, survol se règlent dans l'enfant | panneau à droite |
| | Point de rupture mobile (px) : à augmenter si le menu a beaucoup d'entrées | 1000 |
| MRZ Theme > Page transitions | Transitions animées entre les pages, sans JavaScript ; désactivées pour les visiteurs qui limitent les animations | non |
| | Effet : fondu, glissement, rideau (la page s'efface en balayant) ou zoom ; durée (ms). En deux temps : la page disparaît sur une couleur, puis la suivante arrive, sans superposition | fondu, 300 |
| | Couleur entre les deux pages (palette ou fond du site) ; sens du rideau, affiché seulement pour le rideau | fond du site, vers le haut |
| MRZ Theme > Blog | Disposition de l'article seul : classique (titre, puis image à la une) ou bannière (titre posé sur l'image à la une) | classique |
| | Articles par ligne sur ordinateur (page des articles, catégories, archives, recherche ; un seul sur mobile) : 2 ou 3 | 3 |
| | Extrait affiché dans les listes | oui |
| | Liens vers l'article précédent et suivant, en bas d'un article | oui |
| MRZ Theme > General | Largeur du contenu (px) | 1280 |
| | Surlignage animé du mot en couleur des titres | non |
| | Jouer les animations au défilement une seule fois : un élément apparu reste affiché, même si on remonte puis redescend (décoché : l'animation se joue en descendant, et à l'envers en remontant) | non |
| | Page 404 : page affichée pour une URL inexistante, avec un vrai statut 404 | page par défaut du thème |
| MRZ Theme > Shop (WooCommerce actif) | Icône du panier : ouvre un panneau à droite, ou mène à la page Panier (toujours le cas sur les pages Panier et Commande) | panneau |
| | Ajout au panier sans recharger la fiche produit (les listes suivent le réglage de WooCommerce) | oui |
| | Description, informations complémentaires et avis, en accordéons : à côté des images sous le bouton d'ajout, ou sous les images | à côté des images |
| | Images du produit : diaporama avec miniatures dessous, à gauche ou à droite, ou images empilées avec miniatures à gauche ou à droite (la fiche reste à l'écran au défilement ; sur mobile, glissé de côté) | diaporama, miniatures dessous |
| | Zoom au survol de l'image du produit (sans zoom, un clic ouvre l'image en plein écran) | oui |
| | Produits par ligne (boutique, catégories ; le shortcode `[products]` garde ses colonnes, MRZ Product Filter impose les siennes avec sa barre latérale) ; sur mobile (1 ou 2) | 4, 2 |
| | Produits similaires : nombre sous la fiche produit, sur une ligne (0 : aucun) | 4 |
| | Fil d'Ariane sur les fiches produit, les catégories et les étiquettes (variables `--mrz-breadcrumb-gap`, `--mrz-breadcrumb-color`, `--mrz-breadcrumb-size`) | oui |
| | Produits par page | 12 |
| | Menu de tri, nombre de résultats | oui, oui |
| | Badge promo : texte, réduction en pourcentage, aucun | texte |
| | Boutons + et − autour de la quantité | oui |

## Retoucher un site à la main

Toutes les retouches se font dans le **thème enfant**, en CSS classique : dans l'éditeur de fichiers, le gestionnaire de fichiers N0C ou en FTP. Le thème parent ne se modifie jamais sur un site : il serait écrasé à la mise à jour.

### Couleurs, polices, formes

Les **couleurs** se règlent dans **MRZ Theme > Couleurs**, jamais dans le CSS : une charte de une à quatre couleurs de marque, plus sombre, clair, bordures, fond du site et texte courant.

Le reste se règle en redéfinissant les variables dans le `:root` du `style.css` de l'enfant :

```css
:root {
	--font-title: "Urbanist", Arial, sans-serif;
	--radius-button: 6px;
}
```

| Variable | Rôle | Défaut |
| --- | --- | --- |
| `--font-title` / `--font-body` | Polices des titres / du texte | police système |
| `--font-accent` | Troisième police, facultative (mono, manuscrite…) | police du texte |
| `--radius-base` / `--radius-button` | Arrondi des cartes et images / des boutons | `10px` / `999px` |
| `--spacing-section`, `-sm`, `-lg` | Espacement vertical des sections : normal, compact, large | `6rem`, `3rem`, `9rem` |
| `--mrz-space-2xs` à `--mrz-space-3xl` | Échelle des marges, paddings et écarts des composants, en huit niveaux | `0.25rem`, `0.5rem`, `0.75rem`, `1rem`, `1.5rem`, `2rem`, `3rem`, `4rem` |
| `--mrz-h1` à `--mrz-h6` | Tailles des titres | valeurs fluides |
| `--mrz-button-*`, `--mrz-field-*`, `--mrz-label-*` | Boutons, champs et libellés, les mêmes partout (thème, Gravity Forms, WooCommerce) | voir `tokens.css` |
| `--mrz-menu-font-family`, `-font-size`, `-font-weight`, `-text-transform`, `-letter-spacing` | Police, taille, graisse, casse et espacement des menus | police du texte, `1rem`, `500`, aucune, aucun |
| `--mrz-body-size`, `--mrz-body-line-height` | Taille et interligne du texte | `1.0625rem`, `1.6` |
| `--mrz-gutter` | Marges latérales du contenu, du header et des sections | de 20 à 40 px selon l'écran |
| `--mrz-header-padding` | Espace en haut et en bas du header | `1rem` |
| `--mrz-header-bg`, `--mrz-header-color`, `--mrz-header-border` | Header | fond, texte, bordure du site |
| `--mrz-icon-filter`, `--mrz-icon-filter-light` | Couleur des icônes noires en image (SVG, PNG) : `filter: var(--mrz-icon-filter)`. Valeurs possibles : `url(#mrz-icon-primary)`, `-secondary`, `-tertiary`, `-quaternary`, `-dark`, `-light`, `-border`, `-white` | principale, blanc |

Les couleurs du Customizer s'écrivent en variables, à utiliser dans le CSS de l'enfant : `--color-primary`, `--color-secondary`, `--color-tertiary`, `--color-quaternary`, `--color-dark`, `--color-light`, `--color-border`. Le fond de page est `--color-background` (réglage « Fond du site », blanc par défaut). En découlent : le texte atténué (`--color-muted`) et le texte posé sur chaque couleur de la marque (`--color-primary-contrast`, `-secondary-`, `-tertiary-`, `-quaternary-`), Sombre ou Clair selon la couleur, ou forcé par son réglage « Texte sur … ». La liste complète est dans `src/css/tokens.css` du parent. La largeur du site et la hauteur du logo du header se règlent dans MRZ Theme, pas en CSS.

### Polices

Les polices sont auto-hébergées (performance, RGPD) : déposer les fichiers `woff2` dans un dossier `fonts/` de l'enfant, déclarer le `@font-face` en haut de son `style.css` (exemple commenté dans le modèle), puis renseigner `--font-title` et `--font-body`.

### CSS sur mesure

Écrire sous les variables, avec les classes `.mrz-` du thème :

```css
.mrz-header .mrz-menu a {
	text-transform: uppercase;
}
```

Le CSS du parent est rangé dans des couches (`@layer`) : le CSS de l'enfant passe toujours devant, **sans `!important`**.

**Règle absolue** : pas de classe Tailwind nouvelle dans l'enfant (`mt-12`, `bg-red-500`…). Le CSS du parent ne contient que les classes qu'il utilise lui-même : une classe ajoutée dans l'enfant n'existe nulle part et n'aura aucun effet. Écrire une vraie règle CSS à la place.

### Surcharger un template

Copier le fichier du parent dans l'enfant, au même chemin, puis le modifier :

| Pour changer | Copier |
| --- | --- |
| Le header | `parts/header/header-<disposition>.php` (`classic`, `left`, `centered`, `split`, `button`) |
| Le menu mobile | `parts/mobile-menu/offcanvas.php` |
| La carte d'un article dans les listes | `parts/content/content.php`, ou `content-{post_type}.php` pour un seul type |
| L'affichage d'un article seul | `parts/content/single.php`, ou `single-{post_type}.php` pour un seul type |

Une surcharge ne reçoit plus les corrections du parent : n'en faire qu'en dernier recours.

Pour ajouter un élément sans copier de template, l'enfant se branche sur un hook dans son `functions.php` :

| Hook | Où |
| --- | --- |
| `mrz_header_tools_start` | Header, avant le menu secondaire, la recherche, le compte et le panier |
| `mrz_header_tools_end` | Header, après le panier, avant le bouton du menu mobile |
| `mrz_mobile_menu_end` | En bas du menu mobile, aussi disponible comme emplacement de section globale (« Menu mobile : sous les liens ») |

Un hook ne doit pas écrire de texte visible : l'enfant n'a pas de fichier de traduction, et le texte ne suivrait pas les langues du site. Un bouton comme « Prendre rendez-vous » se met dans le **menu secondaire**, avec une classe CSS sur l'élément du menu (champ « Classes CSS » d'Apparence > Menus), mise en forme dans `css/header.css` de l'enfant : le texte se traduit avec le menu. Les hooks servent aux éléments sans texte ou dont le texte vient d'un champ (section globale, réglage) :

```php
add_action( 'mrz_header_tools_end', function () {
	// Une section globale « Bouton du header », traduite avec Polylang comme les autres.
	mrz_theme_render_global_section( 123 );
} );
```

### Changer une icône

Les icônes du header sont dans `assets/icons/` du parent : `cart.svg` (panier), `account.svg` (compte), `search.svg` (recherche). Pour en changer une, déposer un SVG du même nom dans `assets/icons/` de l'enfant : il est pris à la place, sans toucher au code. Le SVG prend la couleur du texte s'il utilise `fill="currentColor"` ; sa taille se règle en CSS sur `.mrz-icon`.

## Blog, CPT et plugins

- **Blog et archives** : grille de cartes avec image, date et catégories, extrait, pagination, titres d'archive sans préfixe (« Actualités » plutôt que « Catégorie : Actualités »). Réglages dans MRZ Theme > Blog : articles par ligne sur ordinateur (2 ou 3, un seul sur mobile), extrait affiché ou non. Sur la page des articles et les catégories, les catégories s'affichent en cartouches entre le titre et les articles : « Tous » puis chaque catégorie qui a des articles, celle de la page en plein. Ce sont des liens vers les pages de catégorie, pas un filtre. Rien sous deux catégories. Variables `--mrz-blog-category-radius`, `--mrz-blog-categories-space`.
- **Page des articles** (Réglages > Lecture) : si elle a un contenu en blocs, il s'affiche au-dessus de la liste et porte le `h1` (comme la page Boutique), sur la première page de la liste seulement. Sans contenu, son titre s'affiche en `h1`.
- **Article seul** : date et catégories, titre, image à la une, contenu, étiquettes, navigation entre articles, commentaires. MRZ Theme > Blog > « Disposition de l'article seul » : classique (titre, puis image) ou bannière (l'image à la une en fond du haut de l'article, titre posé dessus avec le voile des images de section, header transparent par-dessus, même si le header transparent n'est pas activé). Un article sans image à la une reste en classique, les CPT aussi. Le contenu est lu dans une colonne de 48rem ; dans l'éditeur, chaque bloc peut passer en grande largeur (64rem, celle de l'image à la une) ou en pleine largeur (tout l'écran), comme dans les thèmes de WordPress. Les liens vers les articles précédent et suivant se retirent dans MRZ Theme > Blog.
- **CPT** : affichés comme les articles. Pour un rendu propre à un CPT, créer `parts/content/single-{post_type}.php` (et `content-{post_type}.php` pour sa carte) dans l'enfant.
- **WooCommerce** : aucun template surchargé, donc rien à mettre à jour quand WooCommerce évolue. Les styles suivent les variables du thème. Icône du panier dans le header, avec le nombre d'articles, qui ouvre le panneau du panier ; icône du compte en option (MRZ Theme > Header). Réglages de la boutique dans MRZ Theme > Shop. Les pages Panier et Commande gardent les **blocs** de WooCommerce (pages créées ainsi à l'installation) : leur mise en page vient de WooCommerce, leurs boutons du thème (`.wp-element-button`, dans `assets/css/woocommerce.css`). Ne pas les remplacer par les anciens shortcodes. **Variations** : sur chaque attribut (Produits > Attributs > Modifier), champ « Type » : Menu déroulant (WooCommerce), Pastilles (texte, pour les tailles) ou Couleurs (ronds, pour les teintes ; une couleur par terme dans Configurer les termes). Les attributs propres à un seul produit restent en menu déroulant. Mon compte, visiteur : connexion seule, et inscription sur `?action=register` quand elle est ouverte (WooCommerce > Réglages > Comptes et confidentialité, « Autoriser les clients à créer un compte sur la page Mon compte »). Panier vide : le thème ne garde que le message et le lien vers la boutique (filtre `render_block_data`). Les boutons + et − du thème ne concernent que le panier en shortcode : le bloc Panier a les siens.
- **Polylang** : sélecteur de langue dans le header et le menu mobile, dès que Polylang est actif.
- **Gravity Forms**, **MRZ Display Post**, **MRZ Maps** : leurs shortcodes (`[gravityform]`, `[mrzdpe]`, `[mrzme]`), dans un bloc Code court ou un widget.
- **Types de contenu et champs d'un site** : ACF, en JSON local dans `acf-json/` de l'enfant (règles dans `docs/ia/integrations.md`). ACF ne sert jamais à construire une page.

## Pour l'IA

Les règles pour l'IA (ordre de construction, CSS, vérification) sont dans [AGENTS.md](AGENTS.md), le détail dans `docs/ia/`. Tout ce que l'IA construit reste visible et modifiable dans l'éditeur.

## Faire évoluer le thème parent

Seul le thème parent se compile, dans son dépôt Git.

```bash
npm install
npm run build
```

`npm run watch` recompile à chaque modification pendant le développement.

- **Recompiler avant chaque commit** qui touche un template PHP ou `src/css/` : Tailwind ne garde que les classes trouvées dans les fichiers. `dist/main.css` est commité.
- Une classe Tailwind s'écrit en entier dans le code (pas `'md:grid-cols-' . $n`), sinon Tailwind ne la voit pas.
- Le JS (`assets/js/`, l'éditeur et les blocs compris) et `assets/css/woocommerce.css` ne passent par aucun build.
- **Valider un balisage de blocs** : `npm run validate -- fichier.html` (`tools/validate-blocks.cjs`, avec les scripts de l'éditeur du WordPress du site : blocs invalides et blocs à l'ancien format ; outil de développement, exclu des releases).
- **Compositions** : WordPress garde leur liste en cache jusqu'au changement de version du thème. Après l'ajout ou la modification d'une composition (parent ou enfant) : `wp eval 'wp_get_theme()->delete_pattern_cache(); wp_get_theme( get_template() )->delete_pattern_cache();'`.
- **Traductions** : chaînes source en anglais, traduction française dans `languages/fr_FR.po` et `fr_FR.mo`. Après un ajout ou une modification de chaîne : régénérer le `.pot` (`wp i18n make-pot . languages/mrz-theme.pot --exclude=node_modules,lib,dist,src,tools`), compléter `fr_FR.po`, puis `wp i18n make-mo languages/fr_FR.po languages/` et `wp i18n make-json languages/fr_FR.po --no-purge` (traductions des scripts de l'éditeur et des blocs).
### Publier une mise à jour

Les sites se mettent à jour depuis les releases GitHub du dépôt, grâce à [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (`lib/`, branché dans `inc/updater.php`).

1. **Version** : monter `Version:` dans `style.css` et `MRZ_THEME_VERSION` dans `functions.php`, toujours identiques. Un nom « casse » quand un nom utilisé par les enfants ou les pages change ou disparaît (fonction `mrz_theme_*`, classe `.mrz-`, variable, hook, bloc `mrz/`, style de bloc, composition) :
   - en 0.x (aujourd'hui) : deuxième chiffre si un nom casse, troisième pour tout le reste, ajout ou correction ;
   - à partir de 1.0 : premier chiffre si un nom casse, deuxième pour un ajout, troisième pour une correction.
2. **CHANGELOG.md** : déplacer « Non publié » sous le numéro de version, avec la date. Les notes de la release reprennent ce bloc.
3. **Build** : `npm run build`. Commiter, pousser `main`.
4. **Recette sur MRZ-Dev**, connecté en administrateur, en desktop et en mobile :
   - la **page d'accueil** de MRZ-Dev, qui sert de recette : titres, texte, listes, citation, boutons et lien fléché sur chaque fond, animations, vidéo de fond (bouton pause), parallaxe, dégradé, chiffres clés avec compteur, cartes en grille et en carrousel (flèches, points, pause, glissé au doigt), galeries (grille, carrousel, mosaïque, lightbox), bandeau défilant, accordéon, sous-menu d'ancres collé sous le header, ancre sous le header, formulaire, MRZ Display Post, MRZ Maps, HTML brut ;
   - **dans l'éditeur** : l'accueil et une page créée depuis un modèle s'ouvrent sans bloc invalide, l'éditeur a les couleurs et polices du site ;
   - accueil, une page de texte, un article, une catégorie, une recherche, une 404 (vrai statut 404) ;
   - boutique, fiche produit (galerie dans ses cinq dispositions, zoom, variations, accordéons, + et −), ajout au panier sans rechargement (la pastille se met à jour, le panneau s'ouvre), panneau du panier (clavier, Échap, suppression d'un article, panier vide), panier, commande, compte ;
   - menu mobile (ouverture, Échap, sous-menus), sous-menus desktop (survol, Tab puis Échap, appui sur tablette), recherche du header, footer ;
   - **site sombre** : dans le Customizer, régler « Fond du site » sur une couleur sombre et repasser la page Recette en aperçu, sans publier (texte de chaque fond de section, formulaire dans une section claire, header transparent, image de fond) ;
   - **bilingue** (site de test Polylang) : sélecteur de langue, footer et bandeau du haut dans chaque langue, 404 dans chaque langue ;
   - aucune nouvelle ligne dans `wp-content/debug.log`.
5. **Release** : un tag égal à la version précédée de `v`, les notes tirées du CHANGELOG :

   ```bash
   GH_TOKEN=$(gh auth token --user m0r3z) gh release create v0.4.0 --title "0.4.0" --notes-file notes.md
   ```

6. **Premier site** : lancer la mise à jour sur un site de test qui n'est pas une copie Git, refaire la recette rapide, puis seulement les autres sites, depuis ManageWP. Chaque site affiche « Mise à jour disponible » dans les 12 heures, ou tout de suite depuis **Tableau de bord > Mises à jour**.

- Le zip téléchargé est celui que GitHub génère pour la release : les fichiers listés dans `.gitattributes` (`package.json`…) en sont exclus.
- Une release marquée « pre-release » est ignorée par les sites.
- Sans aucune release, les sites lisent la version de `style.css` sur `main` : ne monter la version qu'au moment de publier.
- Une copie de travail Git (site de développement) ne cherche jamais de mise à jour : elle écraserait le dépôt.
- La mise à jour n'est détectée que sur un site où le thème est actif (directement ou par son enfant) : le contrôle est chargé par son `functions.php`. Pour tester sur un site de démo, activer le thème le temps du test.
- Le thème enfant n'est jamais mis à jour à distance.

### Organisation des fichiers

```
mrz-theme/
├── functions.php        chargeur, aucune logique
├── theme.json           réglages de l'éditeur de blocs (palette injectée depuis le Customizer)
├── inc/                 options, setup, page-options, assets, customizer, template-tags,
│                        content (contenu en blocs hors de la boucle, premier bloc),
│                        editor (palette, dégradés, styles dans l'éditeur, blocs proposés),
│                        blocks (blocs sur mesure, styles et réglages de bloc, rendus retouchés),
│                        carousel, video, lightbox, modules, global-sections, blog, search,
│                        woocommerce, woocommerce-swatches, updater
├── blocks/              blocs sur mesure : anchors, marquee, carousel (block.json, render.php,
│                        index.js sans build)
├── patterns/            compositions et modèles de page
├── docs/ia/             fiches pour l'IA (blocs, variables, composants, intégrations, parent)
├── parts/               header/ (classic, centered, left, split, button), mobile-menu/, content/
├── src/css/             tokens.css (variables), base.css, components.css, blocks.css (hors couche),
│                        gravity-forms.css, main.css (entrée)
├── dist/main.css        CSS compilé, commité
├── assets/js/           main, editor (éditeur), motion, carousel, lightbox, video, counter,
│                        marquee, anchors, shop (chacun chargé seulement où il sert)
├── assets/css/          woocommerce.css (sans build)
├── assets/icons/        SVG du header et du menu d'admin
├── languages/           traduction française (admin, éditeur, blocs)
├── lib/                 Plugin Update Checker (mises à jour par GitHub)
├── tools/               validate-blocks.cjs (validation du balisage, exclu des releases)
└── AGENTS.md            règles pour l'IA
```

## État et feuille de route

**Version publiée : 0.1.14 (07/12/2026).** Issue de MRZ Theme Experience 0.20.1 (historique Git conservé), passée à l'éditeur de blocs le 05/12/2026. Détail dans [CHANGELOG.md](CHANGELOG.md).

Le thème tourne sur MRZ-Dev, où vit le dépôt ; l'accueil (page 7) sert de recette. Le Monde de la Glace et Domaine des Manguiers sont sur MRZ Theme et passent en production depuis le 07/12/2026 : un nom qui casse demande désormais un chemin de migration pour ces sites. Kayamb sera refait. Beta-Bird et Beta-Sonny sont des sites de test. Les nouveaux sites partent du starter (`starter-mrz-theme`), qui fournit leur thème enfant.

En place : éditeur de blocs verrouillé par `theme.json` (palette du Customizer, dégradés, tailles et espacements du thème), blocs du cœur aux couleurs du thème, styles de bloc, animations et parallaxe, vidéo de fond conforme, trois blocs sur mesure, compositions et modèles de page, sections globales en blocs (footer, bandeau du haut, colonnes de mega menu), header, menus, transitions de page, lightbox, carrousel, blog, WooCommerce, Gravity Forms, Polylang, mises à jour par les releases GitHub.

Suite : audit Lighthouse et RGAA de la recette.
