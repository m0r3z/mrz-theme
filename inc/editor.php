<?php
/**
 * Éditeur de blocs : palette branchée sur le Customizer, styles du site dans l'éditeur, blocs proposés.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Couleurs proposées dans l'éditeur, dans l'ordre : celles de la marque, puis Sombre, Clair et le fond du site.
 *
 * @return array Slug => libellé.
 */
function mrz_theme_editor_palette_colors() {
	$labels = mrz_theme_color_labels();
	$slugs  = array( 'primary', 'secondary', 'tertiary', 'quaternary', 'dark', 'light', 'background' );

	return array_intersect_key( $labels, array_flip( $slugs ) );
}

/**
 * Couleurs de la palette : celles du Customizer, ou leur valeur par défaut (inc/options.php).
 *
 * @return array Slug => couleur hexadécimale.
 */
function mrz_theme_editor_palette_hex() {
	$hex = array();
	foreach ( array_keys( mrz_theme_editor_palette_colors() ) as $slug ) {
		$color        = sanitize_hex_color( mrz_theme_option( 'color_' . $slug ) );
		$hex[ $slug ] = $color ? $color : '#ffffff'; // Seul le fond du site est vide par défaut : blanc.
	}

	return $hex;
}

/**
 * Dégradés : quelques paires de la palette, en diagonale ou vers le bas (pas de dégradé libre).
 * Chacun porte la couleur de texte (Sombre ou Clair) la plus lisible sur ses deux extrémités.
 *
 * @return array Liste de slug, name, gradient et text (valeur CSS).
 */
function mrz_theme_editor_gradients() {
	$hex   = mrz_theme_editor_palette_hex();
	$pairs = array(
		array( 'primary', 'dark', '135deg', __( 'Primary to Dark (diagonal)', 'mrz-theme' ) ),
		array( 'primary', 'secondary', '135deg', __( 'Primary to Secondary (diagonal)', 'mrz-theme' ) ),
		array( 'background', 'light', 'to bottom', __( 'Background to Light', 'mrz-theme' ) ),
		array( 'dark', 'secondary', 'to bottom', __( 'Dark to Secondary', 'mrz-theme' ) ),
	);

	$gradients = array();
	foreach ( $pairs as $pair ) {
		$ends = array( mrz_theme_luminance( $hex[ $pair[0] ] ), mrz_theme_luminance( $hex[ $pair[1] ] ) );
		$best = array( 'var(--color-dark)', 0 );
		foreach ( array( 'dark', 'light' ) as $text ) {
			$luminance = mrz_theme_luminance( $hex[ $text ] );
			$worst     = min( mrz_theme_contrast_ratio( $luminance, $ends[0] ), mrz_theme_contrast_ratio( $luminance, $ends[1] ) );
			if ( $worst > $best[1] ) {
				$best = array( 'var(--color-' . $text . ')', $worst );
			}
		}

		$gradients[] = array(
			'slug'     => $pair[0] . '-' . $pair[1],
			'name'     => $pair[3],
			'gradient' => 'linear-gradient(' . $pair[2] . ',' . $hex[ $pair[0] ] . ',' . $hex[ $pair[1] ] . ')',
			'text'     => $best[0],
		);
	}

	return $gradients;
}

/**
 * Palette de theme.json : les couleurs du Customizer, seule source des couleurs du site.
 *
 * @param WP_Theme_JSON_Data $theme_json Données de theme.json.
 * @return WP_Theme_JSON_Data
 */
function mrz_theme_editor_palette( $theme_json ) {
	$hex     = mrz_theme_editor_palette_hex();
	$palette = array();
	foreach ( mrz_theme_editor_palette_colors() as $slug => $label ) {
		$palette[] = array(
			'slug'  => $slug,
			'name'  => $label,
			'color' => $hex[ $slug ],
		);
	}

	$gradients = array();
	foreach ( mrz_theme_editor_gradients() as $gradient ) {
		unset( $gradient['text'] );
		$gradients[] = $gradient;
	}

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'color' => array(
					'palette'   => $palette,
					'gradients' => $gradients,
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'mrz_theme_editor_palette' );

// CSS des blocs du cœur chargé bloc par bloc : seulement celui des blocs présents dans la page.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * Styles du site dans l'éditeur (dans son iframe) : même CSS, mêmes couleurs, même enfant.
 */
function mrz_theme_editor_styles() {
	// Seulement dans le contenu édité (iframe) : l'interface de l'éditeur garde son style neutre.
	if ( ! is_admin() || wp_should_load_block_editor_scripts_and_styles() ) {
		return;
	}

	wp_enqueue_style( 'mrz-theme-editor', MRZ_THEME_URI . '/dist/main.css', array(), mrz_theme_asset_version( 'dist/main.css' ) );
	wp_add_inline_style( 'mrz-theme-editor', mrz_theme_customizer_css() );

	if ( is_child_theme() ) {
		$child_dir = get_stylesheet_directory();
		wp_enqueue_style( 'mrz-theme-editor-child', get_stylesheet_uri(), array( 'mrz-theme-editor' ), (string) filemtime( $child_dir . '/style.css' ) );

		$child_files = glob( $child_dir . '/css/*.css' );
		foreach ( $child_files ? $child_files : array() as $child_file ) {
			wp_enqueue_style( 'mrz-theme-editor-child-' . sanitize_key( basename( $child_file, '.css' ) ), get_stylesheet_directory_uri() . '/css/' . rawurlencode( basename( $child_file ) ), array( 'mrz-theme-editor-child' ), (string) filemtime( $child_file ) );
		}
	}
}
add_action( 'enqueue_block_assets', 'mrz_theme_editor_styles' );

/**
 * Articles (et contenus rendus par parts/content/single.php) : même largeurs que sur le site,
 * colonne de lecture de 48rem, grande largeur de 64rem, pleine largeur sur tout l'écran.
 *
 * @param array                   $settings Réglages de l'éditeur.
 * @param WP_Block_Editor_Context $context  Contexte (contenu édité).
 * @return array
 */
function mrz_theme_post_editor_width( $settings, $context ) {
	if ( empty( $context->post ) || in_array( $context->post->post_type, array( 'page', 'wp_block', 'mrz_section', 'product' ), true ) ) {
		return $settings;
	}

	$settings['__experimentalFeatures']['layout']['contentSize'] = '48rem';
	$settings['__experimentalFeatures']['layout']['wideSize']    = '64rem';
	$settings['styles'][] = array( 'css' => 'body{--wp--style--global--content-size:48rem;--wp--style--global--wide-size:64rem}' );

	return $settings;
}
add_filter( 'block_editor_settings_all', 'mrz_theme_post_editor_width', 10, 2 );

/**
 * Blocs du cœur écartés : ceux qui font doublon avec le thème (navigation, accordéon
 * remplacé par les blocs Détails sans JavaScript, listes de
 * contenus remplacées par MRZ Display Post, recherche du header), ceux du full site
 * editing, et ceux qui ne servent pas sur un site vitrine. Les blocs des extensions
 * (WooCommerce, Gravity Forms, MRZ) restent proposés.
 *
 * @return array Noms de blocs.
 */
function mrz_theme_disallowed_blocks() {
	return array(
		'core/archives',
		'core/audio',
		'core/avatar',
		'core/calendar',
		'core/categories',
		'core/code',
		'core/comment-author-name',
		'core/comment-content',
		'core/comment-date',
		'core/comment-edit-link',
		'core/comment-reply-link',
		'core/comment-template',
		'core/comments',
		'core/comments-pagination',
		'core/comments-title',
		'core/footnotes',
		'core/freeform',
		'core/home-link',
		'core/latest-comments',
		'core/latest-posts',
		'core/accordion',
		'core/accordion-heading',
		'core/accordion-item',
		'core/accordion-panel',
		'core/loginout',
		'core/more',
		'core/navigation',
		'core/navigation-link',
		'core/navigation-submenu',
		'core/nextpage',
		'core/page-list',
		'core/post-author',
		'core/post-author-biography',
		'core/post-author-name',
		'core/post-comments-form',
		'core/post-content',
		'core/post-date',
		'core/post-excerpt',
		'core/post-featured-image',
		'core/post-navigation-link',
		'core/post-template',
		'core/post-terms',
		'core/post-title',
		'core/preformatted',
		'core/query',
		'core/query-no-results',
		'core/query-pagination',
		'core/query-title',
		'core/read-more',
		'core/rss',
		'core/search',
		'core/site-logo',
		'core/site-tagline',
		'core/site-title',
		'core/spacer',
		'core/tag-cloud',
		'core/template-part',
		'core/term-description',
		'core/verse',
	);
}

/**
 * Liste des blocs proposés : tous les blocs enregistrés, moins les blocs écartés.
 *
 * @param bool|array $allowed Blocs autorisés.
 * @return bool|array
 */
function mrz_theme_allowed_blocks( $allowed ) {
	if ( is_array( $allowed ) ) {
		return array_values( array_diff( $allowed, mrz_theme_disallowed_blocks() ) );
	}

	$names = array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );

	return array_values( array_diff( $names, mrz_theme_disallowed_blocks() ) );
}
add_filter( 'allowed_block_types_all', 'mrz_theme_allowed_blocks' );

// Pas de compositions téléchargées depuis wordpress.org : seulement celles du thème et du site.
add_filter( 'should_load_remote_block_patterns', '__return_false' );


/**
 * Catégorie « MRZ Theme » des compositions du thème (patterns/, enregistrées par WordPress).
 */
function mrz_theme_register_pattern_category() {
	register_block_pattern_category( 'mrz-theme', array( 'label' => 'MRZ Theme' ) );
}
add_action( 'init', 'mrz_theme_register_pattern_category' );

/**
 * Préréglages par défaut de WordPress retirés (couleurs, dégradés, duotones, tailles,
 * espacements, ombres) : l'éditeur ne les propose pas, et les styles globaux ne les
 * impriment plus. Ceux du thème (theme.json, palette du Customizer) restent.
 *
 * @param WP_Theme_JSON_Data $theme_json Données par défaut de WordPress.
 * @return WP_Theme_JSON_Data
 */
function mrz_theme_trim_default_presets( $theme_json ) {
	$data = $theme_json->get_data();

	unset(
		$data['settings']['color']['palette'],
		$data['settings']['color']['gradients'],
		$data['settings']['color']['duotone'],
		$data['settings']['typography']['fontSizes'],
		$data['settings']['spacing']['spacingSizes'],
		$data['settings']['shadow']['presets']
	);

	return new WP_Theme_JSON_Data( $data, 'default' );
}
add_filter( 'wp_theme_json_data_default', 'mrz_theme_trim_default_presets' );

/**
 * Icônes sociales : le CSS de WordPress (couleurs de chaque réseau) n'est pas chargé ;
 * src/css/blocks.css l'affiche à la couleur du texte, en quelques lignes, sans styles de bloc.
 *
 * @param array  $args Arguments du type de bloc.
 * @param string $name Nom du bloc.
 * @return array
 */
function mrz_theme_social_links_style( $args, $name ) {
	if ( 'core/social-links' === $name ) {
		$args['style_handles'] = array();
		// Styles « Logos seulement » et « Pilule » : sans effet avec ce CSS, retirés de l'éditeur.
		$args['styles'] = array();
	}

	return $args;
}
add_filter( 'register_block_type_args', 'mrz_theme_social_links_style', 10, 2 );
