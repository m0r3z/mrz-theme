<?php
/**
 * Bloc « Carrousel » : chaque bloc intérieur devient une diapositive du carrousel du thème
 * (inc/carousel.php, assets/js/carousel.js). Diapositives par écran : 1 sur mobile, 2 en
 * tablette, le réglage du bloc sur grand écran.
 *
 * @package mrz-theme
 *
 * @var array    $attributes Réglages du bloc.
 * @var WP_Block $block      Bloc.
 */

defined( 'ABSPATH' ) || exit;

if ( ! $block->inner_blocks || ! count( $block->inner_blocks ) ) {
	return;
}

$mrz_per_view = max( 1, min( 6, (float) ( $attributes['perView'] ?? 3 ) ) );

echo '<div ' . get_block_wrapper_attributes( array( 'style' => '--mrz-carousel-per-view-lg:' . $mrz_per_view ) ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par WordPress.
mrz_theme_carousel_open(
	array(
		'label'    => (string) ( $attributes['label'] ?? '' ),
		'autoplay' => absint( $attributes['autoplay'] ?? 0 ),
		'dots'     => ! empty( $attributes['dots'] ),
	)
);
foreach ( $block->inner_blocks as $mrz_inner ) {
	echo '<li class="mrz-carousel__slide">' . $mrz_inner->render() . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu des blocs.
}
mrz_theme_carousel_close();
echo '</div>';
