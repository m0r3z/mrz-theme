<?php
/**
 * Title: Section de texte
 * Slug: mrz-theme/text
 * Categories: mrz-theme, text
 * Description: Surtitre, titre, texte et deux boutons.
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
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
