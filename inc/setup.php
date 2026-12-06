<?php
/**
 * Supports du thème, menus, zones de widgets.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare les fonctionnalités du thème.
 */
function mrz_theme_setup() {
	load_theme_textdomain( 'mrz-theme', MRZ_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce : déclaré même si le plugin est inactif, sans effet dans ce cas.
	// Tailles des images produit, doublées pour les écrans haute densité : vignette de la liste
	// (4 colonnes d'environ 300 px), grande image de la fiche (environ 600 px), miniatures de la
	// galerie (environ 100 px). Déclarées ici, elles disparaissent du Customizer ; le format des
	// vignettes (carré, d'origine, personnalisé) y reste.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width'         => 600,
			'single_image_width'            => 1200,
			'gallery_thumbnail_image_width' => 200,
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	remove_theme_support( 'core-block-patterns' );

	register_nav_menus(
		array(
			'primary'   => __( 'Primary menu', 'mrz-theme' ),
			'secondary' => __( 'Secondary menu (header, right)', 'mrz-theme' ),
			'mobile'    => __( 'Mobile menu (falls back to primary)', 'mrz-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'mrz_theme_setup' );

/**
 * Largeur de contenu pour les embeds.
 */
function mrz_theme_content_width() {
	$GLOBALS['content_width'] = 768;
}
add_action( 'after_setup_theme', 'mrz_theme_content_width', 0 );

// Widgets : écran classique (les zones de widgets ne servent qu'aux extensions).
add_filter( 'use_widgets_block_editor', '__return_false' );

/**
 * Retire les styles de boutons des thèmes classiques (le thème a les siens) et le CSS
 * général des blocs WooCommerce (panier et commande le chargent eux-mêmes).
 */
function mrz_theme_dequeue_block_styles() {
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wc-blocks-style' );
}
add_action( 'wp_enqueue_scripts', 'mrz_theme_dequeue_block_styles', 100 );

/*
 * Émojis : le navigateur les affiche lui-même. WordPress n'imprime plus son script de
 * détection ni son style sur le site, ne les remplace plus par des images de s.w.org dans
 * les flux et les e-mails, et ne précharge plus ce domaine. L'administration ne change pas.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'embed_head', 'print_emoji_detection_script' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' ); // Ancien branchement, que wp_enqueue_emoji_styles() retirait lui-même.
remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Classes du body selon les options.
 *
 * @param array $classes Classes existantes.
 * @return array
 */
function mrz_theme_body_classes( $classes ) {
	$classes[] = 'mrz-header-layout-' . sanitize_html_class( mrz_theme_option( 'header_layout' ) );

	// Caché en descendant : le header est collant, sinon il ne pourrait pas revenir en remontant.
	if ( mrz_theme_option( 'header_sticky' ) || mrz_theme_option( 'header_reveal' ) ) {
		$classes[] = 'mrz-header-sticky';
	}
	if ( mrz_theme_option( 'header_reveal' ) ) {
		$classes[] = 'mrz-header-reveal';
	}
	if ( ! mrz_theme_option( 'mobile_sticky' ) ) {
		$classes[] = 'mrz-mobile-static';
	}
	if ( mrz_theme_is_transparent_header() ) {
		$classes[] = 'mrz-header-transparent';
	}
	if ( mrz_theme_option( 'highlight_animated' ) ) {
		$classes[] = 'mrz-highlight-animated';
	}

	return $classes;
}
add_filter( 'body_class', 'mrz_theme_body_classes' );

/**
 * Header transparent : seulement si l'option est active et que la page commence par
 * une Couverture (image ou vidéo de fond).
 * Un article en bannière (Customizer > Blog) l'est toujours.
 *
 * @return bool
 */
function mrz_theme_is_transparent_header() {
	static $transparent = null;
	if ( null === $transparent ) {
		$transparent = mrz_theme_compute_transparent_header();
	}

	return $transparent;
}

/**
 * Calcule le header transparent (voir mrz_theme_is_transparent_header()).
 *
 * @return bool
 */
function mrz_theme_compute_transparent_header() {
	$displayed_id = mrz_theme_displayed_id();
	if ( ! $displayed_id || mrz_theme_page_option( '_mrz_hide_header' ) ) {
		return false;
	}

	// Réglage de la page (meta box MRZ Theme) : il passe avant l'option du Customizer.
	$page_setting = mrz_theme_page_option( '_mrz_transparent_header' );
	if ( 'on' === $page_setting || 'off' === $page_setting ) {
		return 'on' === $page_setting;
	}

	// Article en bannière (Customizer > Blog) : le header passe toujours sur l'image.
	if ( mrz_theme_is_post_banner() ) {
		return true;
	}

	if ( ! mrz_theme_option( 'header_transparent' ) ) {
		return false;
	}

	// La page commence par une Couverture : seulement là où le contenu ouvre la page (pas sous le titre d'un article).
	if ( is_singular() && ! is_page() ) {
		return false;
	}
	$first = mrz_theme_first_block( $displayed_id );

	return $first && 'core/cover' === $first['blockName'];
}

/**
 * Titre d'archive sans préfixe « Catégorie : ».
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Surlignage animé du mot en couleur (Customizer) : sur tout le site, donc motion.js
 * et la classe mrz-motion-js sont posés dès <head>, avant le premier titre.
 */
function mrz_theme_highlight_motion() {
	if ( mrz_theme_option( 'highlight_animated' ) ) {
		mrz_theme_motion_init();
	}
}
add_action( 'wp_head', 'mrz_theme_highlight_motion', 1 );
