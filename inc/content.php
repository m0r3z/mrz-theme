<?php
/**
 * Contenu en blocs : affichage d'un contenu hors de la boucle, rang des sections et images de section.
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
 * Format réel d'une image en variable CSS (--mrz-img-ratio) : la place de l'image
 * est réservée avant son chargement (pas de décalage, CLS).
 *
 * @param int    $image_id ID de l'image.
 * @param string $size     Taille affichée.
 * @return string Déclaration CSS ('' si dimensions inconnues).
 */
function mrz_theme_image_ratio_style( $image_id, $size ) {
	$source = wp_get_attachment_image_src( $image_id, $size );

	return $source && $source[1] && $source[2] ? '--mrz-img-ratio:' . (int) $source[1] . ' / ' . (int) $source[2] . ';' : '';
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
 * Balise d'un titre : celle demandée, ou un paragraphe dans un mega menu ou le bandeau
 * du haut (ils passent avant le h1 de la page, RGAA 9.1).
 *
 * @param string $tag Balise voulue (h1 à h6).
 * @return string
 */
function mrz_theme_heading_tag( $tag ) {
	return empty( $GLOBALS['mrz_theme_in_menu'] ) ? $tag : 'p';
}

/**
 * Texte d'un titre : seuls <em> (mot en couleur), <strong> et <br> passent.
 *
 * @param string $title Titre saisi.
 * @return string HTML sûr.
 */
function mrz_theme_title_html( $title ) {
	return wp_kses(
		(string) $title,
		array(
			'em'     => array(),
			'strong' => array(),
			'br'     => array(),
		)
	);
}

/**
 * Animations au défilement : charge assets/js/motion.js et pose la classe mrz-motion-js
 * sur <html> avant le premier élément animé. Le CSS ne cache les éléments à animer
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
