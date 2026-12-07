<?php
/**
 * MRZ Theme : chargeur.
 *
 * Ce fichier ne contient aucune logique : chaque fonctionnalité vit dans inc/.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

define( 'MRZ_THEME_VERSION', '0.1.13' );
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
	'content',
	'editor',
	'blocks',
	'global-sections',
	'blog',
	'search',
	'woocommerce',
	'updater',
);

foreach ( $mrz_theme_includes as $mrz_theme_file ) {
	require_once MRZ_THEME_DIR . '/inc/' . $mrz_theme_file . '.php';
}
