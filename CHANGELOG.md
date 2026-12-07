# Changelog

## 0.1.14 (07/12/2026)

- Image principale : une Couverture en premier bloc reçoit de nouveau `fetchpriority="high"` quand le header a un mega menu avec image. L'image du mega menu prenait la priorité de WordPress, que le thème lui retirait ensuite sans la rendre : plus aucune image de la page n'était prioritaire.
- Consignes pour l'IA : menu mobile (plein écran, burger, vitesses) et transitions de page à jour ; règle de version unique dans le README (en 0.x, deuxième chiffre si un nom casse, troisième pour le reste) ; à chaque changement du parent, CHANGELOG, fiche `docs/ia/` et `variables.md` dans le même commit.

## 0.1.13 (07/12/2026)

- Menu mobile plein écran : ouverture plus douce. Le fond arrive en fondu, puis le menu monte légèrement. Le header reste visible par-dessus (logo, menu, outils) et prend les couleurs du panneau ; son burger devient une croix et ferme le menu, le libellé « Menu » reste affiché. Le bouton fermer du panneau n'est plus affiché dans ce style. Le panneau n'est plus une fenêtre modale : le header reste utilisable, le reste de la page devient inerte.
- Burger : l'icône passe des trois traits à une croix quand le menu est ouvert (tous les styles). Sans libellé visible, son nom pour les lecteurs d'écran passe de « Ouvrir le menu » à « Fermer le menu ».
- Libellé « Menu » du burger : à droite de l'icône quand le bouton est à gauche du header, à gauche de l'icône quand il est à droite.
- Transition entre les pages : un lien du menu mobile ferme d'abord le menu, la page change une fois le fondu fini. Avant, la transition partait d'une capture avec le menu ouvert.
- Menu mobile : vitesses d'ouverture et de fermeture réglables dans l'enfant, `--mrz-menu-open-duration` (0.4s) et `--mrz-menu-close-duration` (0.25s), pour les quatre styles. Les panneaux latéraux et le menu sous le header passent de 0.3s dans les deux sens à ces valeurs.
- Header transparent : la rubrique en cours du menu prend la couleur du header et est soulignée, au lieu de la couleur des liens du site, sombre sur l'image de la bannière.
- Éditeur : les images en style Icône ont la même taille qu'en ligne.

## 0.1.12 (06/12/2026)

- Visibilité par écran des blocs (réglage natif « Masquer ») : deux écrans, comme le header. « Mobile » va jusqu'au point de rupture du menu réglé dans le Customizer, « Ordinateur » commence au-delà. Avant, WordPress basculait à ses propres largeurs (480 et 782 px), sans rapport avec le burger du site.

## 0.1.11 (06/12/2026)

- Consignes pour l'IA : la maquette décide. Dans l'ordre de construction, un outil « suffit » seulement s'il donne le rendu de la maquette ; sinon on passe au suivant, jusqu'au bloc ou au CSS de l'enfant, sans appauvrir le design.

## 0.1.10 (06/12/2026)

- Couverture : plus de vidéo YouTube, Vimeo… en fond (proposée d'office par WordPress 7.x) : iframe lourde en lecture automatique, sans bouton pause. La vidéo de fond reste un fichier de la médiathèque.
- Éditeur : liste des blocs du cœur autorisés (`mrz_theme_allowed_core_blocks()`) au lieu d'une liste d'exclusions. Les nouveaux blocs du cœur (onglets, playlist, fil d'Ariane, temps de lecture…) n'arrivent plus dans l'inserteur sans CSS du thème. Les blocs du thème, de l'enfant et des extensions restent tous proposés.
- Style Icône (bloc Image) : l'icône prend le texte de remplacement saisi dans le bloc, plus celui de la médiathèque ; vide ou case « décorative » cochée, elle est masquée aux lecteurs d'écran.
- Boutons : une seule règle pour les boutons des blocs et ceux des extensions (`.wp-element-button`). Rendu inchangé.
- Consignes pour l'IA réécrites : un seul ordre de construction (bloc du cœur, style, composition, composition synchronisée, section globale, bloc de l'enfant, CSS), tableau « Quoi choisir », mise en page native, styles de bloc de l'enfant, compositions synchronisées, vérification. Développement du parent dans `docs/ia/parent.md`.

## 0.1.9 (06/12/2026)

- Éditeur : les styles du site ne sont plus chargés que dans le contenu édité. L'interface de l'éditeur (titre du document, boîtes de réglages, barre latérale) garde le style neutre de WordPress au lieu de prendre les polices et les titres du thème.
- Boîtes MRZ Theme de l'éditeur (réglages de la page, emplacement d'une section globale) : les menus déroulants et champs pleine largeur ne débordent plus de la barre latérale.

## 0.1.8 (06/12/2026)

- Images : les SVG des blocs Image, Média et texte et Galerie ne reçoivent plus l'arrondi du thème, qui rognait les icônes (une icône de 18 px avec 24 px d'arrondi perdait ses coins). Les photos gardent leurs coins arrondis.
- Menu mobile plein écran : le bouton fermer est toujours en haut à droite, dans la marge du site, centré sur la hauteur du header. Il ne se cale plus sur la position du burger (calcul retiré de main.js), qui le décalait quand le bouton Menu était plus large que la croix.

## 0.1.7 (06/12/2026)

- Articles : le contenu suit les largeurs de WordPress. Colonne de lecture de 48rem, et chaque bloc peut passer en grande largeur (64rem, celle de l'image à la une) ou en pleine largeur (tout l'écran) ; l'éditeur montre les mêmes largeurs. Remplace la colonne fixe de la 0.1.5. Le contenu prend les mêmes règles d'espacement que les pages.
- Article en disposition classique : l'image à la une est de nouveau centrée (une marge de WordPress sur les `<figure>` annulait son centrage).

## 0.1.6 (06/12/2026)

- Menu MRZ Theme > Compositions : ouvre l'écran Compositions de WordPress (aperçus, catégories, synchronisées ou non, « Mes compositions ») au lieu de la simple liste des compositions synchronisées.

## 0.1.5 (06/12/2026)

- Articles : l'éditeur prend la largeur de la colonne de lecture du site (48rem) et ne propose plus « Grande largeur » ni « Pleine largeur », qui ne s'affichaient pas sur le site.
- Dégradés de l'éditeur : chacun porte la couleur de texte (Sombre ou Clair) la plus lisible sur ses deux extrémités ; titres, liens et focus la suivent.
- Icônes sociales : les styles « Logos seulement » et « Pilule », sans effet avec le CSS du thème, ne sont plus proposés.
- Libellés corrigés : « Aucun emplacement (mega menu ou appel par code) » pour une section globale, aide des couleurs Sombre et Clair, aide du header transparent (pages qui commencent par une Couverture).
- Ménage du constructeur ACF retiré : vidéo de fond de section, compteur de sections, reprise de l'ancienne case « bouton Menu », classes CSS sans usage (`.mrz-container--wide`, `--narrow`, `--full`, `.mrz-input`, `.mrz-space--normal`, `--compact`, `.mrz-height--screen`, `.mrz-eyebrow`), commentaires qui parlaient encore de sections ou d'éditeur classique. Aucun changement visible.
- Documentation alignée sur le code : menu MRZ Theme, disposition de header « bouton Menu à gauche », réglages de couleur, « Masquer le header ».

## 0.1.4 (06/12/2026)

- Menu MRZ Theme : lien **Compositions**, vers la liste des compositions synchronisées (introuvable jusque-là dans un thème classique).
- Boutique : une page Boutique avec un contenu en blocs ne l'affiche plus deux fois (WooCommerce le réimprimait en description).
- Menu mobile : le reste de la page devient inerte pendant l'ouverture, le focus ne sort plus du menu ; en style « sous le header », il n'est plus annoncé comme une fenêtre modale. Chaque bouton de sous-menu porte le nom de son lien.
- Page des articles, Boutique et 404 : la boîte MRZ Theme (masquer le header, header transparent) et le header transparent sur une Couverture y fonctionnent ; le sous-menu d'ancres y lit la bonne page. Un article ou un produit qui commence par une Couverture ne rend plus le header transparent par-dessus son titre.
- Compositions synchronisées : leur contenu compte comme celui de la page (Couverture en tête, ancres, animations au défilement).
- Sections globales : lues une seule fois par page ; les animations ne chargent leur script que si une section affichée sur la page en a ; la priorité 0 est respectée ; avec Polylang, un contenu précis vaut aussi pour sa traduction.
- Sous-menu d'ancres : l'aperçu de l'éditeur ne lit un autre contenu que pour qui peut le modifier (l'API ne livre plus les titres d'un brouillon à un visiteur).
- Panier : les + / − du tiroir respectent le stock, la quantité maximale, « vendu à l'unité » et les extensions de quantité ; le focus clavier reste sur le bouton après la mise à jour.
- Notification du panier : la zone d'annonce reste en place, le message est lu par les lecteurs d'écran.
- Recherche : la portée réglée dans le Customizer n'écrase plus un type demandé (recherche de produits).
- Bandeau défilant : l'alt saisi sur un logo est repris.
- Barre d'ancres collante sous un header qui défile : les ancres s'arrêtent sous la barre.
- Fond « Fond du site » posé dans une section colorée : il reprend le texte, les liens, le focus et les boutons du site.

## 0.1.3 (06/12/2026)

- Sections globales : elles s'ouvrent dans l'éditeur de blocs, comme les pages, au lieu de l'éditeur classique. L'emplacement et les conditions restent dans la barre latérale.

## 0.1.2 (05/12/2026)

- Accordéons de la fiche produit (Description, Informations complémentaires, Avis et onglets ajoutés) : ils retrouvent leur style. Leur balisage `.mrz-accordion__item` n'avait plus de CSS depuis le retrait du constructeur ; ils prennent désormais les règles des blocs Détails (trait, question, icône, ouverture animée).

## 0.1.1 (05/12/2026)

- Émojis de WordPress coupés sur le site : plus de script de détection ni de style en ligne, plus d'images de s.w.org dans les flux et les e-mails, plus de préchargement de ce domaine. Les navigateurs affichent les émojis eux-mêmes ; l'administration ne change pas.

## 0.1.0 (05/12/2026)

Premier état de MRZ Theme, issu de MRZ Theme Experience 0.20.1 (historique Git conservé).

- Le constructeur ACF (Flexible Content `mrz_builder`, sections, `acf-json/`, commande `wp mrz-theme sections`, texte de recherche `_mrz_search_text`) est retiré : les pages, la page des articles, la Boutique, la page 404 et les sections globales affichent leur `post_content`.
- Sections globales : emplacement et conditions dans une meta box native (mêmes metas qu'avant), sans ACF.
- Header transparent automatique quand la page commence par une Couverture.
- Éditeur de blocs réactivé (pages, articles, sections globales). `theme.json` : palette alimentée par les couleurs du Customizer, préréglages de WordPress coupés, couleurs, tailles et dégradés libres fermés, espacements et largeurs branchés sur les variables du thème.
- CSS des blocs du cœur chargé bloc par bloc ; styles du site dans l'éditeur ; blocs du full site editing et listes de contenus retirés de l'inserteur ; compositions distantes coupées.
- `src/css/blocks.css` (hors couche) : sections pleine largeur, fonds de la palette (texte, liens et boutons suivent), Couverture, texte, citation, boutons du thème avec le style « Lien fléché ».
- Blocs sur mesure (sous-menu d'ancres, bandeau défilant, carrousel), styles de bloc (carte, chiffre clé avec compteur, surtitre, icône, mosaïque, accordéon, liste de liens, première colonne collante, lien fléché), réglages Animation et Parallaxe sur les blocs du cœur, vidéo de fond conforme (image d'attente, rien sur mobile, bouton pause), dégradés tirés de la palette, lightbox du thème sur les images.
- Compositions : bannière, texte, cartes, chiffres clés, texte et média, appel à l'action, FAQ, carrousel de cartes, footer, et deux modèles de page.
- Sections globales en blocs ; titres d'un mega menu ou du bandeau du haut rendus en paragraphe ; leurs images ne prennent jamais la priorité de chargement.
- Allègement : préréglages par défaut de WordPress retirés des styles globaux (15 Ko → 8 Ko), CSS des icônes sociales remplacé (12 Ko → quelques lignes), CSS, fonctions et variables des anciennes sections retirés.
- Header mobile : plus de débordement horizontal (logo qui rétrécit, écarts resserrés, libellé « Menu » masqué sous 480 px mais lu par les lecteurs d'écran).
- Outil `npm run validate` : validation du balisage de blocs avec les scripts de l'éditeur du WordPress du site (blocs invalides et blocs à l'ancien format).
- Documentation pour l'IA réécrite (`AGENTS.md`, `docs/ia/blocs.md`), traductions françaises de l'éditeur et des blocs.
