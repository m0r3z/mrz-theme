# MRZ Theme : règles pour l'IA

Thème WordPress classique de l'Agence Double A, construit sur l'éditeur de blocs (Gutenberg). Il vient d'un constructeur ACF (MRZ Theme Experience) : la construction part désormais du natif. Le guide d'utilisation est dans `README.md`.

## Principes
- **Pages en blocs** : tout le contenu est dans `post_content` (pages, page des articles, Boutique, page 404, sections globales).
- **ACF ne construit jamais une page.** Il sert seulement aux données d'un site (types de contenu, taxonomies, champs des fiches), en JSON dans `acf-json/` de l'enfant (`docs/ia/integrations.md`). Le thème ne dépend d'aucune extension.
- **Thème classique hybride** : header et gabarits en PHP, footer en section globale, couleurs et options dans le Customizer, pas de full site editing.
- `theme.json` verrouille l'éditeur : palette (couleurs du Customizer), tailles de texte, espacements et dégradés du thème seulement. Seuls les blocs du cœur de `mrz_theme_allowed_core_blocks()` sont proposés ; les blocs du thème, de l'enfant et des extensions le restent tous.

## Ordre de construction
Prendre le premier outil qui suffit, dans cet ordre :
1. **Bloc du cœur et ses réglages natifs** : mise en page Grille, Rangée, Pile ou contrainte, couleurs de la palette, espacements préréglés, largeur, typographie.
2. **Style de bloc** : du parent, puis de l'enfant.
3. **Composition** : du parent, puis de l'enfant. Un point de départ copié dans la page, puis adapté page par page.
4. **Composition synchronisée** (`wp_block`) : un même morceau posé à la main dans plusieurs pages, modifié une fois pour toutes. Écran MRZ Theme > Compositions (`site-editor.php?p=/pattern`).
5. **Section globale** (CPT `mrz_section`) : ce qui entoure le contenu et s'affiche seul, par emplacement et conditions (footer, bandeau du haut, colonnes de mega menu, bloc sur tout un type de contenu).
6. **Bloc de l'enfant** : seulement pour une donnée dynamique, une interaction JS ou un rendu impossible en blocs. Jamais pour une mise en page.
7. **CSS de l'enfant** : variables d'abord.

« Suffit » veut dire : donne le rendu de la maquette. La maquette décide, l'ordre ne fait que fixer par quoi commencer. Un outil du haut qui donne un rendu moins fidèle ne suffit pas : passer au suivant, jusqu'au bloc ou au CSS de l'enfant, sans appauvrir le design. Chaque site garde son identité.

### Quoi choisir
| Besoin | Outil |
| --- | --- |
| Disposer des blocs (colonnes, grille, alignement, écart) | Réglages natifs du bloc (`docs/ia/blocs.md`, « Mise en page native ») |
| Une variante visuelle qui revient | Style de bloc (parent, sinon enfant) |
| Un point de départ réutilisable, adapté à chaque page | Composition |
| Le même contenu dans plusieurs pages | Composition synchronisée |
| Du contenu autour de la page, selon des conditions | Section globale |
| Une donnée dynamique, une interaction JS | Bloc de l'enfant |
| Un contenu dans un gabarit PHP (fiche produit…) | Section globale si un emplacement existe (`mrz_theme_global_section_hooks()`), sinon composition synchronisée choisie par un réglage de l'enfant |

### Classes et styles
- Jamais de classe pour une couleur, une taille, un niveau de titre, un espacement ou une mise en page que le bloc règle lui-même.
- Une classe `mrzchild-<nom>` seulement sur le Groupe racine d'une composition, quand ni réglage ni style ne suffit. Jamais sur les blocs intérieurs.
- Une variante visuelle réutilisable est un style de bloc de l'enfant (`is-style-mrzchild-<nom>`) : recette dans `docs/ia/blocs.md`.

## Ordre de travail d'un nouveau site
1. Charte dans le Customizer (MRZ Theme > Couleurs, Header, Général…).
2. Polices et variables dans le `style.css` de l'enfant (`docs/ia/variables.md`).
3. Footer et bandeau du haut en sections globales.
4. Compositions de l'enfant tirées de la maquette, en suivant l'ordre de construction.
5. Pages.
6. Compositions synchronisées pour ce qui se répète d'une page à l'autre.
7. Vérification (ci-dessous), puis fiche du site à jour dans `AGENTS.md` de l'enfant.

## Fiches de référence (`docs/ia/`)
- `blocs.md` : blocs autorisés, mise en page native, styles, compositions (synchronisées comprises), blocs sur mesure, balisage, validation. **À lire avant de construire une page.**
- `variables.md` : toutes les variables CSS. **À lire avant d'écrire du CSS dans l'enfant.**
- `composants.md` : header transparent, options, réglages par page, sections globales et footer, transitions, carrousel, lightbox, menus.
- `integrations.md` : plugins MRZ, ACF, SVG, Polylang, Gravity Forms, WooCommerce.
- `parent.md` : faire évoluer le parent (Tailwind, traductions, version, surcharges, hooks).

Interdits de ces fiches, à connaître sans les ouvrir :
- Listes de contenus : MRZ Display Post (`[mrzdpe]`) ; cartes : MRZ Maps (`[mrzme]`), dans un bloc Code court. Jamais de `WP_Query` ni de filtre JS maison.
- Carrousel, lightbox, sous-menus, mega menu : ceux du parent. Jamais de bibliothèque (Swiper, Fancybox…) ni de version maison.
- Gravity Forms et WooCommerce : seulement les variables du thème, jamais leurs sélecteurs ni `--gf-*`. Panier et commande restent en blocs.
- SVG : jamais d'autorisation maison (`upload_mimes`), Safe SVG s'en charge.
- Couleurs : dans le Customizer, jamais dans le CSS de l'enfant ni en couleur libre dans un bloc.

## Lighthouse : 100 partout
Chaque site vise **100 sur les quatre scores Lighthouse**, en mobile. À chaque choix, la solution la plus simple et la plus rapide à afficher.
- **CSS avant JS.** Pas de bibliothèque, pas de jQuery, pas de CDN. Un module JS ne se charge que sur les pages qui s'en servent.
- **Image principale (LCP)** : une vraie image. Une Couverture rend son image en `<img>`, prioritaire en premier bloc. Les images d'un mega menu ou du bandeau du haut ne la prennent jamais (`mrz_theme_menu_image_loading()`). Une vidéo de fond a toujours une image d'attente : c'est elle l'image principale.
- **Aucun décalage (CLS)** : images avec leurs dimensions, polices woff2 auto-hébergées avec `font-display: swap`. Jamais `aspect-ratio: auto` sur une image : il annule la place réservée par `width` et `height`.
- **SEO** : Rank Math pose le titre et la meta description.
- Hors du thème : cache, CSS critique, WebP/AVIF relèvent de WP Rocket et de l'hébergement. En local, ces alertes sont normales.

## Accessibilité : RGAA
Le thème et chaque site suivent le RGAA : https://accessibilite.numerique.gouv.fr/methode/criteres-et-tests/. Un 100 Lighthouse n'en couvre qu'une petite partie.
- **Images** (1) : alternative pertinente, vide pour une image décorative (celle d'une Couverture), jamais de texte important dans une image.
- **Couleurs** (3) : contraste 4,5:1 (3:1 pour un grand texte et les composants) ; jamais d'information par la couleur seule. Ne pas forcer une couleur de texte sur un fond de la palette.
- **Liens** (6) : intitulé explicite, ou complété pour les lecteurs d'écran.
- **Scripts et clavier** (7, 12) : tout au clavier, focus visible, ordre logique, rôles et états ARIA.
- **Structure** (8, 9) : `lang` juste, un seul `h1` (premier bloc), titres sans saut, vraies listes, zones `<header>`, `<nav>`, `<main>`, `<footer>`. Dans un mega menu ou le bandeau du haut, les titres deviennent des paragraphes.
- **Formulaires** (11) : étiquettes visibles et liées, erreurs explicites. Gravity Forms : jamais le balisage hérité.
- **Mouvement** (13) : rien ne défile seul sans bouton pause ; animations coupées avec `prefers-reduced-motion`.
- Pas de mention « conforme RGAA » ni de déclaration d'accessibilité, sauf demande expresse.

## Construire une page
Écrire le balisage dans `post_content` (`wp post update <id> <fichier>` ou `wp_update_post()`), exactement comme l'éditeur l'enregistre, sinon le bloc s'affiche « invalide ». Partir d'une composition plutôt que d'une page vide. Une **section** = un Groupe pleine largeur en mise en page contrainte ; une **bannière** = une Couverture pleine largeur avec le `h1`. Détail et exemples : `docs/ia/blocs.md`.

## CSS de l'enfant
- **Un seul style** de bouton, de champ, de titre et de texte sur tout le site, thème, Gravity Forms et WooCommerce compris. Trois formes de bouton : plein, « Contour », « Lien fléché » (`is-style-mrz-link`) ; en PHP, `.mrz-btn`, `.mrz-btn--outline`, `.mrz-btn--link`.
- **Jamais de valeur en dur** (taille, graisse, couleur, rayon, espace) : toujours une variable. Chercher d'abord dans `src/css/tokens.css` du parent ; une valeur qui manque devient une variable `--mrzchild-*` dans `style.css` (jamais pour une police : `--font-title`, `--font-body`, `--font-accent`).
- **Jamais de CSS propre à une page** (`.page-id-*`). **Le moins de CSS possible** : ne pas redéfinir ce que le parent fait déjà. Pas de `!important`.
- **Le texte suit le fond** : chaque fond de la palette posé sur un bloc redéfinit `--color-background`, `--color-text` et `--color-muted`. Toujours `var(--color-text)`, `var(--color-muted)`, `var(--color-background)`, jamais `--color-dark` ni un blanc pour du texte. Une carte qui change de fond reçoit ce même jeu de variables. Redéfinir `--color-text` ou `--color-muted` sur une section est permis si le contraste reste suffisant. Les champs suivent la section (`--mrz-field-bg`, `--mrz-field-color`, `--mrz-field-border` ne se définissent que pour les fixer sur tout le site).
- Une variable qui en cite une autre est calculée une fois dans `:root` : pour suivre le fond d'une section, `currentColor` ou redéfinir la variable sur la section.
- Fichiers : `style.css` = en-tête, `@font-face`, variables dans `:root` (et ses `@media`), rien d'autre. `css/<partie>.css` = un fichier par partie, chargés par le parent après `style.css`, par ordre alphabétique, aussi dans l'éditeur.
- Une section globale est enveloppée dans `.mrz-global-section` : `+` et `:last-child` visent cette enveloppe.
- Pas de nouvelle classe Tailwind dans l'enfant : elle n'existe pas dans `dist/main.css`.

## Vérifier
- **Balisage** : `npm run validate` avant d'enregistrer (`docs/ia/blocs.md`, « Valider »), puis la page ouverte dans l'éditeur sans bloc invalide.
- **Rendu, Lighthouse mobile et parcours clavier** : avec le skill `agent-browser`.
- **`wp-content/debug.log`** : aucune nouvelle ligne.

## Ce qui manque au parent
Ne jamais modifier le parent installé sur un site, même pour dépanner : la prochaine mise à jour l'écrase. Contourner le moins possible dans l'enfant et lister le manque dans la fiche du site (« Manques du parent ») : il sera corrigé dans le dépôt du parent.

## Faire évoluer le parent
Seulement dans son dépôt, sur MRZ-Dev. Règles (Tailwind, traductions, version, noms à ne jamais casser, surcharges de gabarits et hooks offerts à l'enfant, parent ou enfant) : `docs/ia/parent.md`.
