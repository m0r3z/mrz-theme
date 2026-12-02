<?php
/**
 * MRZ Theme Experience : chargeur.
 *
 * Ce fichier ne contient aucune logique : chaque fonctionnalité vit dans inc/.
 *
 * @package mrz-theme-exp
 */

defined( 'ABSPATH' ) || exit;

define( 'MRZ_THEME_VERSION', '0.20.1' );
define( 'MRZ_THEME_DIR', get_template_directory() );
define( 'MRZ_THEME_URI', get_template_directory_uri() );

$mrz_theme_includes = array(
	'options',
	'admin',
	'setup',
	'page-options',
	'assets',
	'customizer',
	'template-tags',
	'carousel',
	'video',
	'lightbox',
	'modules',
	'builder',
	'builder-sections',
	'global-sections',
	'blog',
	'search',
	'woocommerce',
	'updater',
);

foreach ( $mrz_theme_includes as $mrz_theme_file ) {
	require_once MRZ_THEME_DIR . '/inc/' . $mrz_theme_file . '.php';
}

// Commandes WP-CLI (wp mrz-theme sections) : rien n'est chargé hors de WP-CLI.
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once MRZ_THEME_DIR . '/inc/cli.php';
}
