# Changelog

## 0.1.0 (en cours)

Premier état de MRZ Theme, issu de MRZ Theme Experience 0.20.1 (historique Git conservé).

- Le constructeur ACF (Flexible Content `mrz_builder`, sections, `acf-json/`, commande `wp mrz-theme sections`, texte de recherche `_mrz_search_text`) est retiré : les pages, la page des articles, la Boutique, la page 404 et les sections globales affichent leur `post_content`.
- Sections globales : emplacement et conditions dans une meta box native (mêmes metas qu'avant), sans ACF.
- Header transparent automatique quand la page commence par une Couverture.
- Éditeur de blocs réactivé (pages, articles, sections globales). `theme.json` : palette alimentée par les couleurs du Customizer, préréglages de WordPress coupés, couleurs, tailles et dégradés libres fermés, espacements et largeurs branchés sur les variables du thème.
- CSS des blocs du cœur chargé bloc par bloc ; styles du site dans l'éditeur ; blocs du full site editing et listes de contenus retirés de l'inserteur ; compositions distantes coupées.
- `src/css/blocks.css` (hors couche) : sections pleine largeur, fonds de la palette (texte, liens et boutons suivent), Couverture, texte, citation, boutons du thème avec le style « Lien fléché ».
