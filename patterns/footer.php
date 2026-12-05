<?php
/**
 * Title: Footer
 * Slug: mrz-theme/footer
 * Categories: mrz-theme, footer
 * Description: Footer en colonnes : phrase, bouton, réseaux, liens, ligne du bas. À placer dans une section globale à l’emplacement « Footer ».
 * Viewport Width: 1400
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","backgroundColor":"dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-dark-background-color has-background"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading -->
<h2 class="wp-block-heading">Une phrase qui résume le site.</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Nous contacter</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:social-links {"className":"is-style-logos-only"} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook"} /--><!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /--><!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Le site</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-mrz-links"} -->
<ul class="wp-block-list is-style-mrz-links"><!-- wp:list-item -->
<li><a href="#">Accueil</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#">À propos</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#">Contact</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Informations</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-mrz-links"} -->
<ul class="wp-block-list is-style-mrz-links"><!-- wp:list-item -->
<li><a href="#">Mentions légales</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#">Politique de confidentialité</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#">Plan du site</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Newsletter</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Un texte ou un formulaire d’inscription (shortcode).</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">© {year} {site}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
