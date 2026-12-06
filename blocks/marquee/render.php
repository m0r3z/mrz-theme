<?php
/**
 * Bloc « Bandeau défilant » : textes ou logos qui défilent en continu, en CSS. Bouton pause
 * toujours affiché (RGAA 13.8), arrêt au survol et au focus, aucune animation si le visiteur
 * limite les animations. Apparence : variables --mrz-marquee-*.
 *
 * @package mrz-theme
 *
 * @var array    $attributes Réglages du bloc.
 * @var WP_Block $block      Bloc.
 */

defined( 'ABSPATH' ) || exit;

$mrz_items = array();
foreach ( $block->inner_blocks as $mrz_inner ) {
	$mrz_html = (string) $mrz_inner->render();
	$mrz_link = preg_match( '#<a\s[^>]*href="([^"]+)"#', $mrz_html, $mrz_match ) ? html_entity_decode( $mrz_match[1] ) : '';

	if ( 'core/image' === $mrz_inner->name && ! empty( $mrz_inner->attributes['id'] ) ) {
		$mrz_items[] = array(
			'image' => (int) $mrz_inner->attributes['id'],
			// L'alt du bloc vit dans son HTML : WordPress ne le lit pas en attribut côté serveur.
			'alt'   => preg_match( '#<img\s[^>]*\balt="([^"]*)"#', $mrz_html, $mrz_alt ) ? html_entity_decode( $mrz_alt[1], ENT_QUOTES, 'UTF-8' ) : '',
			'link'  => $mrz_link,
		);
	} elseif ( 'core/paragraph' === $mrz_inner->name && '' !== trim( wp_strip_all_tags( $mrz_html ) ) ) {
		$mrz_items[] = array(
			'text' => trim( html_entity_decode( wp_strip_all_tags( $mrz_html ), ENT_QUOTES, 'UTF-8' ) ),
			'link' => $mrz_link,
		);
	}
}
if ( ! $mrz_items ) {
	return;
}

wp_enqueue_script( 'mrz-marquee' );

$mrz_speed     = in_array( $attributes['speed'] ?? '', array( 'slow', 'fast' ), true ) ? $attributes['speed'] : 'normal';
$mrz_direction = 'right' === ( $attributes['direction'] ?? '' ) ? 'right' : 'left';
$mrz_separator = (string) ( $attributes['separator'] ?? '' );

// Assez d'éléments pour remplir un grand écran : la liste est répétée. Seule la première occurrence est lue.
$mrz_repeat = max( 1, (int) ceil( 12 / count( $mrz_items ) ) );

$mrz_list = static function ( $hidden ) use ( $mrz_items, $mrz_repeat, $mrz_separator ) {
	echo '<ul class="mrz-marquee__list"' . ( $hidden ? ' aria-hidden="true" inert' : '' ) . '>';
	for ( $round = 0; $round < $mrz_repeat; $round++ ) {
		foreach ( $mrz_items as $item ) {
			$copy = $hidden || $round > 0;
			echo '<li class="mrz-marquee__item"' . ( $copy ? ' aria-hidden="true"' : '' ) . '>';
			if ( ! empty( $item['image'] ) ) {
				$image_attributes = array(
					'class'   => 'mrz-marquee__logo',
					'loading' => 'lazy',
				);
				if ( '' !== $item['alt'] ) {
					$image_attributes['alt'] = $item['alt'];
				}
				$content = wp_get_attachment_image( $item['image'], 'medium', false, $image_attributes );
			} else {
				$content = '<span class="mrz-marquee__text">' . esc_html( $item['text'] ) . '</span>';
			}
			if ( $item['link'] ) {
				$content = sprintf( '<a href="%1$s"%2$s>%3$s</a>', esc_url( $item['link'] ), $copy ? ' tabindex="-1"' : '', $content );
			}
			echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé ci-dessus.
			if ( $mrz_separator && empty( $item['image'] ) ) {
				echo '<span class="mrz-marquee__separator" aria-hidden="true">' . esc_html( $mrz_separator ) . '</span>';
			}
			echo '</li>';
		}
	}
	echo '</ul>';
};
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mrz-marquee mrz-marquee--' . $mrz_speed . ' mrz-marquee--' . $mrz_direction ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par WordPress. ?> data-mrz-marquee>
	<div class="mrz-marquee__track">
		<?php
		$mrz_list( false );
		$mrz_list( true );
		?>
	</div>
	<button type="button" class="mrz-marquee__pause" data-mrz-marquee-pause aria-label="<?php esc_attr_e( 'Pause the scrolling band', 'mrz-theme' ); ?>">
		<svg class="mrz-marquee__icon-pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
		<svg class="mrz-marquee__icon-play" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5l11 7-11 7z" fill="currentColor"/></svg>
	</button>
</div>
