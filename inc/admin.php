<?php
/**
 * Menus de l'admin : un menu MRZ Theme qui rassemble les réglages du thème.
 *
 * Les réglages restent dans le Customizer natif (aperçu en direct) : le menu
 * ouvre directement son panneau MRZ Theme.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lien du menu : le Customizer, ouvert sur le panneau MRZ Theme.
 * Sert aussi de menu parent aux sections globales.
 *
 * @return string
 */
function mrz_theme_admin_menu_slug() {
	return 'customize.php?autofocus%5Bpanel%5D=mrz_theme';
}

/**
 * Icône du menu MRZ Theme : le SVG du thème (assets/icons/menu.svg), en data URI.
 * WordPress la repeint aux couleurs de l'admin (gris, blanc au survol), comme ses
 * propres icônes : le SVG n'a donc que des formes pleines, sans blanc dessiné.
 *
 * @return string
 */
function mrz_theme_admin_menu_icon() {
	$file = MRZ_THEME_DIR . '/assets/icons/menu.svg';
	$svg  = is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du thème.

	return $svg ? 'data:image/svg+xml;base64,' . base64_encode( $svg ) : 'dashicons-admin-appearance'; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- format attendu par add_menu_page().
}

/**
 * Déclare le menu MRZ Theme et son premier sous-menu.
 */
function mrz_theme_admin_menu() {
	add_menu_page(
		__( 'MRZ Theme', 'mrz-theme' ),
		__( 'MRZ Theme', 'mrz-theme' ),
		'edit_theme_options',
		mrz_theme_admin_menu_slug(),
		'',
		mrz_theme_admin_menu_icon(),
		59
	);

	add_submenu_page(
		mrz_theme_admin_menu_slug(),
		__( 'Theme options', 'mrz-theme' ),
		__( 'Theme options', 'mrz-theme' ),
		'edit_theme_options',
		mrz_theme_admin_menu_slug()
	);
}
add_action( 'admin_menu', 'mrz_theme_admin_menu', 9 );

/**
 * Compositions synchronisées dans le menu MRZ Theme, après les sections globales :
 * un thème classique n'a pas d'autre accès à leur liste.
 */
function mrz_theme_admin_menu_patterns() {
	add_submenu_page(
		mrz_theme_admin_menu_slug(),
		__( 'Patterns', 'mrz-theme' ),
		__( 'Patterns', 'mrz-theme' ),
		'edit_posts',
		'edit.php?post_type=wp_block'
	);
}
add_action( 'admin_menu', 'mrz_theme_admin_menu_patterns', 11 );

/**
 * Garde le menu MRZ Theme ouvert sur la liste des compositions.
 *
 * @param string $parent_file Menu parent de l'écran.
 * @return string
 */
function mrz_theme_patterns_parent_file( $parent_file ) {
	global $submenu_file;

	if ( 'wp_block' === get_current_screen()->post_type ) {
		$submenu_file = 'edit.php?post_type=wp_block'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- seule façon de choisir le sous-menu actif.
		return mrz_theme_admin_menu_slug();
	}

	return $parent_file;
}
add_filter( 'parent_file', 'mrz_theme_patterns_parent_file' );

/**
 * Retire d'Apparence les écrans de l'éditeur du site et des polices, faits pour les thèmes
 * en blocs, et les Compositions, déjà dans le menu MRZ Theme.
 */
function mrz_theme_remove_block_screens() {
	global $submenu;

	foreach ( $submenu['themes.php'] ?? array() as $item ) {
		$slug = $item[2];

		if ( str_starts_with( $slug, 'site-editor.php' ) || str_starts_with( $slug, 'font-library.php' ) || 'edit.php?post_type=wp_block' === $slug ) {
			remove_submenu_page( 'themes.php', $slug );
		}
	}
}
add_action( 'admin_menu', 'mrz_theme_remove_block_screens', 999 );
