<?php
/**
 * Recherche : portée choisie dans le Customizer.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

// Portée de la recherche (Customizer) : posée avant la requête, une recherche de produits devient la page boutique de WooCommerce.
function mrz_theme_search_scope( $query_vars ) {
	// Un type déjà demandé (recherche de produits de WooCommerce…) passe avant la portée.
	if ( is_admin() || ! isset( $query_vars['s'] ) || ! empty( $query_vars['post_type'] ) ) {
		return $query_vars;
	}

	$post_type = (string) mrz_theme_option( 'search_scope' );
	if ( 'all' === $post_type || ! post_type_exists( $post_type ) ) {
		return $query_vars;
	}

	$query_vars['post_type'] = $post_type;

	return $query_vars;
}
add_filter( 'request', 'mrz_theme_search_scope' );
