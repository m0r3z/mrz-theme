<?php
/**
 * Blocs : blocs sur mesure (blocks/), styles de bloc, réglages du thème ajoutés aux blocs
 * du cœur (animation, parallaxe) et retouches de leur rendu (vidéo de fond, icônes,
 * chiffres clés, accordéon, titres dans un menu, balises du footer).
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enregistre les blocs sur mesure : chaque dossier de blocks/ du parent, puis de l'enfant.
 */
function mrz_theme_register_blocks() {
	$dirs = array( MRZ_THEME_DIR . '/blocks' );
	if ( is_child_theme() ) {
		$dirs[] = get_stylesheet_directory() . '/blocks';
	}

	foreach ( $dirs as $dir ) {
		foreach ( glob( $dir . '/*/block.json' ) ?: array() as $block_json ) { // phpcs:ignore Universal.Operators.DisallowShortTernary
			register_block_type( dirname( $block_json ) );
		}
	}
}
add_action( 'init', 'mrz_theme_register_blocks' );

/**
 * Catégorie « MRZ Theme » dans l'inserteur.
 *
 * @param array $categories Catégories.
 * @return array
 */
function mrz_theme_block_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'mrz-theme',
			'title' => 'MRZ Theme',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'mrz_theme_block_category' );

/**
 * Styles de bloc du thème.
 *
 * @return array Bloc => liste de [nom, libellé].
 */
function mrz_theme_block_styles() {
	return array(
		'core/button'    => array( array( 'mrz-link', __( 'Arrow link', 'mrz-theme' ) ) ),
		'core/paragraph' => array( array( 'mrz-eyebrow', __( 'Eyebrow', 'mrz-theme' ) ) ),
		'core/heading'   => array(
			array( 'mrz-figure', __( 'Key figure', 'mrz-theme' ) ),
			array( 'mrz-figure-count', __( 'Key figure (count up)', 'mrz-theme' ) ),
		),
		'core/group'     => array(
			array( 'mrz-card', __( 'Card', 'mrz-theme' ) ),
			array( 'mrz-accordion', __( 'Accordion (one open at a time)', 'mrz-theme' ) ),
		),
		'core/image'     => array( array( 'mrz-icon', __( 'Icon (text color)', 'mrz-theme' ) ) ),
		'core/gallery'   => array( array( 'mrz-masonry', __( 'Masonry', 'mrz-theme' ) ) ),
		'core/list'      => array( array( 'mrz-links', __( 'Link list', 'mrz-theme' ) ) ),
		'core/columns'   => array( array( 'mrz-split-sticky', __( 'Sticky first column', 'mrz-theme' ) ) ),
	);
}

/**
 * Déclare les styles de bloc.
 */
function mrz_theme_register_block_styles() {
	foreach ( mrz_theme_block_styles() as $block => $styles ) {
		foreach ( $styles as $style ) {
			register_block_style(
				$block,
				array(
					'name'  => $style[0],
					'label' => $style[1],
				)
			);
		}
	}
}
add_action( 'init', 'mrz_theme_register_block_styles' );

/**
 * Blocs qui reçoivent le réglage « Animation au défilement ».
 *
 * @return array
 */
function mrz_theme_motion_blocks() {
	return array( 'core/group', 'core/columns', 'core/cover', 'core/media-text', 'core/gallery', 'core/details', 'mrz/carousel' );
}

/**
 * Réglages du thème ajoutés aux blocs du cœur (aussi déclarés côté éditeur, assets/js/editor.js).
 *
 * @param array  $args Arguments du type de bloc.
 * @param string $name Nom du bloc.
 * @return array
 */
function mrz_theme_block_type_args( $args, $name ) {
	if ( in_array( $name, mrz_theme_motion_blocks(), true ) ) {
		$args['attributes']['mrzMotion'] = array(
			'type'    => 'string',
			'default' => '',
		);
	}
	if ( 'core/cover' === $name ) {
		$args['attributes']['mrzParallax']    = array(
			'type'    => 'string',
			'default' => '',
		);
		$args['attributes']['mrzVideoMobile'] = array(
			'type'    => 'boolean',
			'default' => false,
		);
		// Pas de vidéo YouTube, Vimeo… en fond : iframe lourde en lecture automatique, sans pause (Lighthouse, RGAA 13.8).
		$args['attributes']['allowedVideoProviders']['default'] = array();
	}

	return $args;
}
add_filter( 'register_block_type_args', 'mrz_theme_block_type_args', 10, 2 );

/**
 * Script de l'éditeur : réglages du thème dans la barre latérale des blocs du cœur.
 */
function mrz_theme_enqueue_editor_script() {
	wp_enqueue_script(
		'mrz-theme-editor',
		MRZ_THEME_URI . '/assets/js/editor.js',
		array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		mrz_theme_asset_version( 'assets/js/editor.js' ),
		true
	);
	wp_set_script_translations( 'mrz-theme-editor', 'mrz-theme', MRZ_THEME_DIR . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'mrz_theme_enqueue_editor_script' );

/**
 * Ajoute des classes à la première balise d'un rendu de bloc.
 *
 * @param string $html    Rendu du bloc.
 * @param array  $classes Classes à ajouter.
 * @return string
 */
function mrz_theme_add_block_classes( $html, $classes ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		foreach ( $classes as $class ) {
			$tags->add_class( $class );
		}
		return $tags->get_updated_html();
	}

	return $html;
}

/**
 * Animation au défilement et parallaxe : classes du thème (src/css/blocks.css). motion.js est
 * chargé dans <head> par mrz_theme_block_motion() ; sans lui, rien n'est caché ni animé.
 * La première section de la page n'est jamais animée (image principale, LCP).
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 * @return string
 */
function mrz_theme_render_motion( $html, $block ) {
	$motion   = (string) ( $block['attrs']['mrzMotion'] ?? '' );
	$parallax = (string) ( $block['attrs']['mrzParallax'] ?? '' );
	$classes  = array();

	if ( in_array( $motion, array( 'fade-up', 'fade', 'zoom', 'cascade' ), true ) && empty( $GLOBALS['mrz_theme_in_menu'] ) ) {
		$classes[] = 'mrz-motion--' . $motion;
	}
	if ( in_array( $parallax, array( 'light', 'medium' ), true ) ) {
		$classes[] = 'mrz-parallax--' . $parallax;
	}

	return $classes ? mrz_theme_add_block_classes( $html, $classes ) : $html;
}
add_filter( 'render_block', 'mrz_theme_render_motion', 10, 2 );

/**
 * Couverture avec une vidéo de fond : l'image d'attente (« poster ») s'affiche d'abord, en
 * vraie image (LCP) ; la vidéo ne se télécharge qu'après l'affichage de la page, jamais sur
 * mobile (sauf réglage), avec un bouton pause (RGAA 13.8). Voir assets/js/video.js.
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 * @return string
 */
function mrz_theme_render_cover_video( $html, $block ) {
	if ( 'video' !== ( $block['attrs']['backgroundType'] ?? '' ) || empty( $block['attrs']['url'] ) ) {
		return $html;
	}

	$url    = (string) $block['attrs']['url'];
	$poster = (string) ( $block['attrs']['poster'] ?? '' );
	$type   = wp_check_filetype( $url );
	$mobile = ! empty( $block['attrs']['mrzVideoMobile'] );

	wp_enqueue_script( 'mrz-video' );

	$image = '';
	if ( $poster ) {
		$poster_id = attachment_url_to_postid( $poster );
		$image     = $poster_id
			? wp_get_attachment_image(
				$poster_id,
				'full',
				false,
				array(
					'class' => 'wp-block-cover__image-background mrz-cover__poster',
					'alt'   => '',
					'sizes' => '100vw',
				)
			)
			: '<img class="wp-block-cover__image-background mrz-cover__poster" src="' . esc_url( $poster ) . '" alt="">';
	}

	$video = sprintf(
		'<video class="wp-block-cover__video-background mrz-section__video" muted loop playsinline preload="none" aria-hidden="true" data-mrz-video data-src="%1$s" data-type="%2$s"%3$s></video>',
		esc_url( $url ),
		esc_attr( $type['type'] ? $type['type'] : 'video/mp4' ),
		$mobile ? ' data-mobile' : ''
	);
	$button = sprintf(
		'<button type="button" class="mrz-section__video-toggle" data-mrz-video-toggle hidden aria-label="%1$s">%2$s</button>',
		esc_attr__( 'Pause the background video', 'mrz-theme' ),
		'<svg class="mrz-section__video-icon-pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg><svg class="mrz-section__video-icon-play" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5l11 7-11 7z" fill="currentColor"/></svg>'
	);

	$html = (string) preg_replace( '#<video\b[^>]*class="wp-block-cover__video-background[^>]*>(\s*</video>)?#', $image . $video, $html, 1 );

	// Le bouton est un enfant direct de la Couverture (video.js le cherche là), quelle que soit sa balise.
	return (string) preg_replace( '#(</[a-z]+>)\s*$#', $button . '$1', $html, 1 );
}
add_filter( 'render_block_core/cover', 'mrz_theme_render_cover_video', 10, 2 );

/**
 * Image en style « Icône » : un SVG affiché en masque, à la couleur du texte autour.
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 * @return string
 */
function mrz_theme_render_icon( $html, $block ) {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'is-style-mrz-icon' ) || empty( $block['attrs']['id'] ) ) {
		return $html;
	}

	$id = (int) $block['attrs']['id'];
	// Texte de remplacement saisi dans le bloc (vide ou case « décorative » : image décorative), pas celui de la médiathèque.
	$alt = empty( $block['attrs']['isDecorative'] ) && preg_match( '#<img\b[^>]*\balt="([^"]*)"#', (string) $html, $match ) ? html_entity_decode( $match[1], ENT_QUOTES, 'UTF-8' ) : '';
	$url = wp_get_attachment_url( $id );
	if ( ! $url ) {
		return $html;
	}

	$icon = sprintf(
		'<span class="mrz-block-icon" style="--mrz-block-icon:url(\'%1$s\')"%2$s></span>',
		esc_url( $url ),
		$alt ? ' role="img" aria-label="' . esc_attr( $alt ) . '"' : ' aria-hidden="true"'
	);

	return (string) preg_replace( '#<img\b[^>]*>#', $icon, $html, 1 );
}
add_filter( 'render_block_core/image', 'mrz_theme_render_icon', 10, 2 );

/**
 * Titre « Chiffre clé (compteur) » : le nombre monte depuis 0 à l'écran (assets/js/counter.js).
 * Dans un mega menu ou le bandeau du haut, un titre devient un paragraphe (il passerait
 * avant le h1 de la page, RGAA 9.1).
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 * @return string
 */
function mrz_theme_render_heading( $html, $block ) {
	if ( str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'is-style-mrz-figure-count' ) ) {
		wp_enqueue_script( 'mrz-counter' );
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag() ) {
			$tags->set_attribute( 'data-mrz-count', true );
			$html = $tags->get_updated_html();
		}
	}

	if ( ! empty( $GLOBALS['mrz_theme_in_menu'] ) ) {
		$level = (int) ( $block['attrs']['level'] ?? 2 );
		$html  = (string) preg_replace( '#^(\s*)<h[1-6]\b#', '$1<p data-mrz-heading="' . $level . '"', $html, 1 );
		$html  = (string) preg_replace( '#</h[1-6]>(\s*)$#', '</p>$1', $html, 1 );
		$html  = mrz_theme_add_block_classes( $html, array( 'mrz-heading--h' . $level ) );
	}

	return $html;
}
add_filter( 'render_block_core/heading', 'mrz_theme_render_heading', 10, 2 );

/**
 * Groupe en style « Accordéon » : ses blocs Détails partagent un nom, un seul reste ouvert.
 *
 * @param string $html  Rendu du bloc.
 * @param array  $block Bloc analysé.
 * @return string
 */
function mrz_theme_render_accordion( $html, $block ) {
	static $count = 0;

	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'is-style-mrz-accordion' ) ) {
		return $html;
	}

	++$count;
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'details' ) ) {
		$tags->set_attribute( 'name', 'mrz-accordion-' . $count );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'mrz_theme_render_accordion', 10, 2 );

/**
 * Balises {year} et {site} dans un paragraphe (copyright d'un footer).
 *
 * @param string $html Rendu du bloc.
 * @return string
 */
function mrz_theme_render_text_tags( $html ) {
	if ( ! str_contains( $html, '{year}' ) && ! str_contains( $html, '{site}' ) ) {
		return $html;
	}

	return str_replace( array( '{year}', '{site}' ), array( wp_date( 'Y' ), esc_html( get_bloginfo( 'name' ) ) ), $html );
}
add_filter( 'render_block_core/paragraph', 'mrz_theme_render_text_tags' );

/**
 * Liens du sous-menu d'ancres : les blocs du premier niveau de la page qui ont une ancre HTML.
 * Seuls les blocs renommés (Vue en liste > Renommer) y figurent, avec leur nom ; si aucun
 * ne l'est, toutes les sections ancrées, avec leur premier titre.
 *
 * @param int $post_id Page.
 * @return array Ancre => libellé.
 */
function mrz_theme_anchor_items( $post_id ) {
	$named = array();
	$all   = array();
	if ( ! $post_id ) {
		return $all;
	}

	foreach ( mrz_theme_content_blocks( $post_id ) as $block ) {
		if ( empty( $block['blockName'] ) || ! preg_match( '#^\s*<[a-z0-9]+\b[^>]*\sid="([^"]+)"#i', (string) $block['innerHTML'], $match ) ) {
			continue;
		}

		$name = trim( (string) ( $block['attrs']['metadata']['name'] ?? '' ) );
		if ( '' !== $name ) {
			$named[ $match[1] ] = $name;
		}
		if ( preg_match( '#<h[1-6]\b[^>]*>(.*?)</h[1-6]>#is', serialize_block( $block ), $heading ) && '' !== trim( wp_strip_all_tags( $heading[1] ) ) ) {
			$all[ $match[1] ] = trim( html_entity_decode( wp_strip_all_tags( $heading[1] ), ENT_QUOTES, 'UTF-8' ) );
		}
	}

	return $named ? $named : $all;
}

/**
 * Images d'un mega menu ou du bandeau du haut : toujours en chargement différé, jamais
 * prioritaires (elles passeraient devant l'image principale de la page, LCP).
 *
 * @param array $attributes Attributs de chargement calculés par WordPress.
 * @return array
 */
function mrz_theme_menu_image_loading( $attributes ) {
	if ( empty( $GLOBALS['mrz_theme_in_menu'] ) ) {
		return $attributes;
	}

	// WordPress ne donne la priorité qu'à une image : retirée ici, elle revient à l'image principale.
	if ( isset( $attributes['fetchpriority'] ) && 'high' === $attributes['fetchpriority'] ) {
		wp_high_priority_element_flag( true );
	}
	unset( $attributes['fetchpriority'] );
	$attributes['loading']  = 'lazy';
	$attributes['decoding'] = 'async';

	return $attributes;
}
add_filter( 'wp_get_loading_optimization_attributes', 'mrz_theme_menu_image_loading' );

/**
 * Animations au défilement : motion.js et la classe mrz-motion-js sont posés dans <head>, avant
 * le contenu, si la page affichée ou une section globale de la page contient un bloc animé,
 * compositions synchronisées comprises. Jamais pendant le rendu du contenu (extraits, flux).
 */
function mrz_theme_block_motion() {
	$ids = array_merge( array( mrz_theme_displayed_id() ), mrz_theme_page_sections() );

	foreach ( array_filter( $ids ) as $post_id ) {
		foreach ( mrz_theme_content_blocks( $post_id ) as $block ) {
			if ( preg_match( '/"mrzMotion":"[^"]/', serialize_block( $block ) ) ) {
				mrz_theme_motion_init();
				return;
			}
		}
	}
}
add_action( 'wp_head', 'mrz_theme_block_motion', 1 );
