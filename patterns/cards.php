<?php
/**
 * Title: Cartes
 * Slug: mrz-theme/cards
 * Categories: mrz-theme, featured
 * Description: Trois cartes en grille, apparition en cascade.
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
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
