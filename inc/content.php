<?php
/**
 * Contenu en blocs : affichage d'un contenu hors de la boucle, premier bloc, image de fond
 * de la bannière d'article et animations au défilement.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Le contenu a-t-il des blocs ou du texte ?
 *
 * @param int|null $post_id Contenu concerné.
 * @return bool
 */
function mrz_theme_has_content( $post_id = null ) {
	return '' !== trim( (string) get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) );
}

/**
 * Affiche le contenu d'un autre contenu que celui de la boucle (page du blog, boutique, 404, section globale).
 *
 * @param int $post_id Contenu à afficher.
 */
function mrz_theme_render_content( $post_id ) {
	echo '<div class="mrz-blocks is-layout-constrained has-global-padding">' . apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- contenu filtré par the_content.
}

/**
 * Premier bloc du contenu, hors blocs vides (retours à la ligne entre deux blocs).
 *
 * @param int $post_id Contenu concerné.
 * @return array|null Bloc analysé par parse_blocks().
 */
function mrz_theme_first_block( $post_id ) {
	foreach ( parse_blocks( (string) get_post_field( 'post_content', $post_id ) ) as $block ) {
		if ( ! empty( $block['blockName'] ) ) {
			return $block;
		}
	}

	return null;
}

/**
 * Chargement d'une image de section : prioritaire dans la première section de la page
 * (image principale, LCP), différé ailleurs.
 *
 * @return array Attributs loading, fetchpriority et decoding pour wp_get_attachment_image().
 */
function mrz_theme_section_image_loading() {
	$is_first = empty( $GLOBALS['mrz_theme_in_menu'] ) && 1 === ( $GLOBALS['mrz_theme_section_index'] ?? 0 );

	return array(
		'loading'       => $is_first ? 'eager' : 'lazy',
		'fetchpriority' => $is_first ? 'high' : 'auto',
		'decoding'      => $is_first ? 'sync' : 'async',
	);
}

/**
 * Image de fond d'une section : une vraie <img> décorative, recadrée sur toute la section.
 *
 * @param int $image_id ID de l'image.
 */
function mrz_theme_section_background_image( $image_id ) {
	echo wp_get_attachment_image(
		$image_id,
		'full',
		false,
		array(
			'class' => 'mrz-section__bg',
			'alt'   => '',
			'sizes' => '100vw',
		) + mrz_theme_section_image_loading()
	);
}

/**
 * Animations au défilement : charge assets/js/motion.js et pose la classe mrz-motion-js
 * sur <html>, dans <head> (inc/blocks.php, inc/setup.php). Le CSS ne cache les éléments à animer
 * qu'avec cette classe : sans JavaScript, tout s'affiche normalement. Si motion.js ne
 * démarre pas dans les 4 s, la classe est retirée.
 */
function mrz_theme_motion_init() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;

	wp_enqueue_script( 'mrz-motion' );
	wp_print_inline_script_tag( 'document.documentElement.classList.add("mrz-motion-js");setTimeout(function(){if(!window.mrzMotionReady){document.documentElement.classList.remove("mrz-motion-js");}},4000);' );
}
