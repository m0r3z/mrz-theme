<?php
/**
 * Title: Page contact
 * Slug: mrz-theme/page-contact
 * Categories: mrz-theme
 * Description: Modèle de page : titre, coordonnées et formulaire, questions fréquentes.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Nous contacter</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Une phrase qui présente le sujet de la section en quelques mots, pour donner envie de lire la suite.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Coordonnées</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Adresse<br>Code postal Ville</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="tel:+262000000000">+262 0 00 00 00 00</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:shortcode -->
[gravityform id="1" title="false" description="false"]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-mrz-accordion","align":"full","layout":{"type":"constrained","contentSize":"var(--mrz-container-narrow)"}} -->
<div class="wp-block-group alignfull is-style-mrz-accordion"><!-- wp:heading -->
<h2 class="wp-block-heading">Questions <em>fréquentes</em></h2>
<!-- /wp:heading -->

<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Première question ?</summary><!-- wp:paragraph -->
<p>Réponse à la première question.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Deuxième question ?</summary><!-- wp:paragraph -->
<p>Réponse à la deuxième question.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Troisième question ?</summary><!-- wp:paragraph -->
<p>Réponse à la troisième question.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
