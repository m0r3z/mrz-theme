<?php
/**
 * Title: Appel à l’action
 * Slug: mrz-theme/call-to-action
 * Categories: mrz-theme, call-to-action
 * Description: Titre, texte et bouton centrés sur la couleur principale.
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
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
