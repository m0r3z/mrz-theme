<?php
/**
 * Bloc « Sous-menu d'ancres » : un lien par section de la page qui a une ancre HTML,
 * collé sous le header en option. Lien de la section à l'écran en aria-current (assets/js/anchors.js).
 *
 * @package mrz-theme
 *
 * @var array    $attributes Réglages du bloc.
 * @var WP_Block $block      Bloc.
 */

defined( 'ABSPATH' ) || exit;

// Aperçu de l'éditeur : le contenu édité, seulement pour qui peut le modifier. Sur le site : le contenu affiché.
$mrz_post_id = isset( $_GET['post_id'] ) && defined( 'REST_REQUEST' ) && REST_REQUEST ? absint( $_GET['post_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- lecture seule, droits vérifiés ci-dessous.
if ( $mrz_post_id && ! current_user_can( 'edit_post', $mrz_post_id ) ) {
	return;
}
if ( ! $mrz_post_id ) {
	$mrz_post_id = mrz_theme_displayed_id() ? mrz_theme_displayed_id() : get_the_ID();
}
$mrz_items   = mrz_theme_anchor_items( (int) $mrz_post_id );
if ( ! $mrz_items ) {
	return;
}

wp_enqueue_script( 'mrz-anchors' );

$mrz_classes = array( 'mrz-anchors-bar', 'has-global-padding', 'center' === ( $attributes['position'] ?? 'center' ) ? 'mrz-anchors--center' : 'mrz-anchors--left' );
if ( ! empty( $attributes['sticky'] ) ) {
	$mrz_classes[] = 'mrz-anchors--sticky';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => implode( ' ', $mrz_classes ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par WordPress. ?>>
	<nav class="mrz-anchors" aria-label="<?php esc_attr_e( 'On this page', 'mrz-theme' ); ?>" data-mrz-anchors>
		<ul class="mrz-anchors__list">
			<?php foreach ( $mrz_items as $mrz_anchor => $mrz_label ) : ?>
				<li><a class="mrz-anchors__link" href="#<?php echo esc_attr( $mrz_anchor ); ?>"><?php echo esc_html( $mrz_label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
