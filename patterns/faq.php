<?php
/**
 * Title: Questions fréquentes
 * Slug: mrz-theme/faq
 * Categories: mrz-theme, text
 * Description: Accordéon, un seul élément ouvert à la fois.
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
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
