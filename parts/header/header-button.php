<?php
/**
 * Header « bouton Menu à gauche » : logo et bouton Menu à gauche, menu et outils à droite.
 *
 * @package mrz-theme-exp
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="mrz-header mrz-header--button">
	<div class="mrz-container mrz-header__bar flex items-center justify-between gap-8">
		<div class="mrz-header__start flex items-center gap-6">
			<?php mrz_theme_logo(); ?>
			<?php mrz_theme_menu_button( true ); ?>
		</div>
		<div class="mrz-header__end flex items-center gap-6">
			<?php mrz_theme_primary_nav(); ?>
			<?php mrz_theme_header_tools(); ?>
		</div>
	</div>
</header>
