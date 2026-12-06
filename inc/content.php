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
 * Contenu dont les blocs remplissent la page affichée : la page ou le contenu seul, la page
 * des articles, la page Boutique ou la page 404 quand leur contenu est affiché.
 *
 * @return int 0 si la page n'affiche aucun contenu en blocs.
 */
function mrz_theme_displayed_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	if ( is_home() ) {
		return mrz_theme_blog_sections_page();
	}
	if ( function_exists( 'mrz_theme_shop_has_sections' ) && mrz_theme_shop_has_sections() ) {
		return (int) wc_get_page_id( 'shop' );
	}
	if ( is_404() ) {
		$page_id = mrz_theme_translated_id( mrz_theme_option( 'page_404' ) );
		return $page_id && 'publish' === get_post_status( $page_id ) ? (int) $page_id : 0;
	}

	return 0;
}

/**
 * Blocs d'un contenu, compositions synchronisées remplacées par leurs propres blocs.
 *
 * @param int $post_id Contenu concerné.
 * @return array Blocs analysés par parse_blocks().
 */
function mrz_theme_content_blocks( $post_id ) {
	$blocks = array();

	foreach ( parse_blocks( (string) get_post_field( 'post_content', $post_id ) ) as $block ) {
		$ref = (int) ( $block['attrs']['ref'] ?? 0 );
		if ( 'core/block' === $block['blockName'] && $ref && 'wp_block' === get_post_type( $ref ) ) {
			$blocks = array_merge( $blocks, parse_blocks( (string) get_post_field( 'post_content', $ref ) ) );
		} else {
			$blocks[] = $block;
		}
	}

	return $blocks;
}

/**
 * Premier bloc du contenu, hors blocs vides (retours à la ligne entre deux blocs).
 *
 * @param int $post_id Contenu concerné.
 * @return array|null Bloc analysé par parse_blocks().
 */
function mrz_theme_first_block( $post_id ) {
	foreach ( mrz_theme_content_blocks( $post_id ) as $block ) {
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
