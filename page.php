<?php
/**
 * Page : ses blocs, en pleine largeur. Une page n'affiche jamais son titre : son contenu porte son propre h1.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mrz-blocks is-layout-constrained has-global-padding' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
}

get_footer();
