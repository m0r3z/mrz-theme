<?php
/**
 * Article seul (repli pour tous les types de contenus).
 * Deux dispositions (Customizer > MRZ Theme > Blog) : classique (titre, puis image à la
 * une) ou bannière (titre posé sur l'image, header transparent par-dessus).
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

$mrz_theme_banner = mrz_theme_is_post_banner();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $mrz_theme_banner ? 'mrz-post--banner' : '' ); ?>>
	<?php if ( $mrz_theme_banner ) : ?>
		<header class="mrz-section mrz-post-banner mrz-bg--none mrz-space--large mrz-height--large mrz-has-bg-image mrz-has-image">
			<?php mrz_theme_section_background_image( get_post_thumbnail_id() ); ?>
			<div class="mrz-container">
				<div class="mx-auto max-w-3xl">
					<p class="mb-3 text-sm text-muted"><?php mrz_theme_posted_on(); ?></p>
					<h1 class="mrz-page-title"><?php the_title(); ?></h1>
				</div>
			</div>
		</header>
	<?php else : ?>
		<div class="mrz-container pt-16">
			<header class="mx-auto mb-10 max-w-3xl">
				<p class="mb-3 text-sm text-muted"><?php mrz_theme_posted_on(); ?></p>
				<h1 class="mrz-page-title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<?php // Une <div> et non une <figure> : WordPress pose une marge sur les figures, hors couche, qui annulerait le centrage. ?>
				<div class="mx-auto mb-12 max-w-5xl overflow-hidden rounded-base">
					<?php the_post_thumbnail( 'large', array( 'class' => 'h-auto w-full' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php // Colonne de lecture ; chaque bloc peut passer en grande largeur ou en pleine largeur (src/css/blocks.css). ?>
	<div class="mrz-blocks mrz-post-content is-layout-constrained has-global-padding<?php echo $mrz_theme_banner ? ' pt-16' : ''; ?>">
		<?php
		the_content();
		wp_link_pages();
		?>
	</div>

	<footer class="mrz-container mt-12 pb-16">
		<div class="mx-auto max-w-3xl">
			<?php the_tags( '<p class="mrz-tags text-sm text-muted">', ', ', '</p>' ); ?>
			<?php
			// Articles précédent et suivant : réglage Customizer > MRZ Theme > Blog.
			if ( mrz_theme_option( 'blog_post_nav' ) ) {
				the_post_navigation(
					array(
						'class'     => 'mrz-post-nav',
						'prev_text' => '<span class="text-sm text-muted">' . esc_html__( 'Previous', 'mrz-theme' ) . '</span><br>%title',
						'next_text' => '<span class="text-sm text-muted">' . esc_html__( 'Next', 'mrz-theme' ) . '</span><br>%title',
					)
				);
			}

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</footer>
</article>
