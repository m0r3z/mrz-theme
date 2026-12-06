<?php
/**
 * Vidéo de fond d'une Couverture : l'image de fond s'affiche d'abord (image d'attente, LCP),
 * la vidéo ne se télécharge qu'une fois la page affichée, avec un bouton pause (RGAA 13.8).
 * Pas de vidéo sur mobile par défaut, ni si le visiteur limite les animations ou
 * économise ses données : l'image reste seule.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare le script de la vidéo (chargé seulement par mrz_theme_render_cover_video()).
 */
function mrz_theme_register_video_script() {
	wp_register_script(
		'mrz-video',
		MRZ_THEME_URI . '/assets/js/video.js',
		array(),
		mrz_theme_asset_version( 'assets/js/video.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'mrz-video',
		'window.mrzVideo = ' . wp_json_encode(
			array(
				'pause' => __( 'Pause the background video', 'mrz-theme' ),
				'play'  => __( 'Play the background video', 'mrz-theme' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'mrz_theme_register_video_script' );
