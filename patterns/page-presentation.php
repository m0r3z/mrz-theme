<?php
/**
 * Title: Page de présentation
 * Slug: mrz-theme/page-presentation
 * Categories: mrz-theme
 * Description: Modèle de page : bannière, texte, cartes, chiffres clés, appel à l’action.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"metadata":{"name":"Bannière"},"dimRatio":100,"overlayColor":"dark","minHeight":70,"minHeightUnit":"vh","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark" style="min-height:70vh"><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Un titre qui dit <em>l’essentiel</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">Une phrase qui présente le sujet de la section en quelques mots, pour donner envie de lire la suite.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Bouton principal</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Bouton secondaire</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"mrzMotion":"fade-up"} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph {"className":"is-style-mrz-eyebrow"} -->
<p class="is-style-mrz-eyebrow">Surtitre</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Titre de la section</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Une phrase qui présente le sujet de la section en quelques mots, pour donner envie de lire la suite.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Bouton principal</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Bouton secondaire</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"mrzMotion":"cascade"} -->
<div class="wp-block-group alignfull"><!-- wp:heading -->
<h2 class="wp-block-heading">Titre de la section</h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-mrz-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Premier point</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Un texte court qui décrit ce point en deux lignes au plus.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-mrz-link"} -->
<div class="wp-block-button is-style-mrz-link"><a class="wp-block-button__link wp-element-button" href="#">En savoir plus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"light","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-light-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Deuxième point</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Un texte court qui décrit ce point en deux lignes au plus.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-mrz-link"} -->
<div class="wp-block-button is-style-mrz-link"><a class="wp-block-button__link wp-element-button" href="#">En savoir plus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-primary-background-color has-background"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Troisième point</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Un texte court qui décrit ce point en deux lignes au plus.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-mrz-link"} -->
<div class="wp-block-button is-style-mrz-link"><a class="wp-block-button__link wp-element-button" href="#">En savoir plus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"},"mrzMotion":"cascade"} -->
<div class="wp-block-group alignfull"><!-- wp:heading -->
<h2 class="wp-block-heading">Chiffres <em>clés</em></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-primary-background-color has-background"><!-- wp:heading {"level":3,"className":"is-style-mrz-figure-count"} -->
<h3 class="wp-block-heading is-style-mrz-figure-count">120</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>projets livrés</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-primary-background-color has-background"><!-- wp:heading {"level":3,"className":"is-style-mrz-figure-count"} -->
<h3 class="wp-block-heading is-style-mrz-figure-count">15 ans</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>d’expérience</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-mrz-card","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mrz-card has-primary-background-color has-background"><!-- wp:heading {"level":3,"className":"is-style-mrz-figure-count"} -->
<h3 class="wp-block-heading is-style-mrz-figure-count">98 %</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>de clients satisfaits</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"primary","layout":{"type":"constrained"},"mrzMotion":"zoom"} -->
<div class="wp-block-group alignfull has-primary-background-color has-background"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Un appel à l’action <em>clair</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Une phrase qui présente le sujet de la section en quelques mots, pour donner envie de lire la suite.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Nous contacter</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
