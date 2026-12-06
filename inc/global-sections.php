<?php
/**
 * Sections globales : contenus réutilisables (CPT mrz_section) insérés
 * sur tout le site par un hook.
 *
 * Une section a un emplacement, une priorité et des conditions : sur tout le
 * site, seulement sur certains types de contenus ou pages, ou partout sauf sur eux.
 *
 * @package mrz-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emplacements disponibles.
 *
 * @return array Hook => libellé.
 */
function mrz_theme_global_section_hooks() {
	return array(
		'mrz_topbar'                       => __( 'Top bar (above the header, hidden on scroll)', 'mrz-theme' ),
		'mrz_before_header'                => __( 'Before the header', 'mrz-theme' ),
		'mrz_after_header'                 => __( 'After the header', 'mrz-theme' ),
		'mrz_before_content'               => __( 'Before the content', 'mrz-theme' ),
		'mrz_after_content'                => __( 'After the content', 'mrz-theme' ),
		'mrz_footer'                       => __( 'Footer (the site footer)', 'mrz-theme' ),
		'mrz_before_footer'                => __( 'Before the footer', 'mrz-theme' ),
		'mrz_after_footer'                 => __( 'After the footer', 'mrz-theme' ),
		'mrz_mobile_menu_end'              => __( 'Mobile menu: below the links', 'mrz-theme' ),
		'woocommerce_before_shop_loop'     => __( 'WooCommerce: before the product list', 'mrz-theme' ),
		'woocommerce_after_single_product' => __( 'WooCommerce: after a product', 'mrz-theme' ),
	);
}

/**
 * Déclare le type de contenu.
 */
function mrz_theme_register_global_sections() {
	register_post_type(
		'mrz_section',
		array(
			'labels'              => array(
				'name'          => __( 'Global sections', 'mrz-theme' ),
				'singular_name' => __( 'Global section', 'mrz-theme' ),
				'add_new_item'  => __( 'Add a global section', 'mrz-theme' ),
				'edit_item'     => __( 'Edit the global section', 'mrz-theme' ),
				'all_items'     => __( 'Global sections', 'mrz-theme' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => mrz_theme_admin_menu_slug(),
			// Proposée dans Apparence > Menus : une section globale peut former une colonne de mega menu.
			'show_in_nav_menus'   => true,
			'exclude_from_search' => true,
			// Requis par l'éditeur de blocs.
			'show_in_rest'        => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-layout',
			'supports'            => array( 'title', 'editor', 'revisions' ),
			'capability_type'     => 'page',
		)
	);
}
add_action( 'init', 'mrz_theme_register_global_sections' );

/**
 * Polylang : sections globales traduisibles d'office (une version par langue),
 * sans cocher le type dans les réglages de Polylang.
 *
 * @param array $post_types Types traduisibles.
 * @return array
 */
function mrz_theme_translatable_global_sections( $post_types ) {
	$post_types['mrz_section'] = 'mrz_section';

	return $post_types;
}
add_filter( 'pll_get_post_types', 'mrz_theme_translatable_global_sections' );

/**
 * Affiche une section globale (garde-fou contre une section qui s'inclut elle-même).
 *
 * @param int $section_id ID de la section.
 */
function mrz_theme_render_global_section( $section_id ) {
	static $rendering = array();

	// Section appelée par code ou dans un mega menu : sa traduction, si elle existe.
	$section_id = mrz_theme_translated_id( $section_id );
	if ( ! $section_id || isset( $rendering[ $section_id ] ) || 'mrz_section' !== get_post_type( $section_id ) || 'publish' !== get_post_status( $section_id ) ) {
		return;
	}

	$rendering[ $section_id ] = true;

	echo '<div class="mrz-global-section mrz-global-section--' . esc_attr( $section_id ) . '">';
	mrz_theme_render_content( $section_id );
	echo '</div>';

	unset( $rendering[ $section_id ] );
}

/**
 * Sections globales publiées, lues une fois par page avec leurs réglages.
 *
 * @return WP_Post[]
 */
function mrz_theme_published_sections() {
	static $sections = null;

	if ( null === $sections ) {
		$sections = get_posts(
			array(
				'post_type'      => 'mrz_section',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'no_found_rows'  => true,
			)
		);
	}

	return $sections;
}

/**
 * Sections qui peuvent apparaître sur la page en cours : celles accrochées à un emplacement
 * dont les conditions correspondent, et celles sans emplacement (mega menu, appel par code).
 *
 * @return int[]
 */
function mrz_theme_page_sections() {
	$hooks = mrz_theme_global_section_hooks();
	$ids   = array();

	foreach ( mrz_theme_published_sections() as $section ) {
		$hook = (string) get_post_meta( $section->ID, 'mrz_section_hook', true );
		if ( '' === $hook || ( isset( $hooks[ $hook ] ) && mrz_theme_global_section_matches( $section->ID ) ) ) {
			$ids[] = $section->ID;
		}
	}

	return $ids;
}

/**
 * Accroche chaque section globale publiée à son emplacement.
 */
function mrz_theme_hook_global_sections() {
	if ( is_admin() ) {
		return;
	}

	foreach ( mrz_theme_page_sections() as $section_id ) {
		$hook = get_post_meta( $section_id, 'mrz_section_hook', true );
		if ( '' === $hook ) {
			continue;
		}

		$priority = get_post_meta( $section_id, 'mrz_section_priority', true );

		add_action(
			$hook,
			static function () use ( $section_id ) {
				mrz_theme_render_global_section( $section_id );
			},
			'' === $priority ? 10 : (int) $priority
		);
	}
}
add_action( 'wp', 'mrz_theme_hook_global_sections' );

/**
 * La section doit-elle s'afficher sur la page en cours ?
 *
 * @param int $section_id Section.
 * @return bool
 */
function mrz_theme_global_section_matches( $section_id ) {
	$display = get_post_meta( $section_id, 'mrz_section_display', true );
	if ( 'include' !== $display && 'exclude' !== $display ) {
		return true;
	}

	$post_types = array_filter( (array) get_post_meta( $section_id, 'mrz_section_post_types', true ) );
	$post_ids   = array_map( 'absint', array_filter( (array) get_post_meta( $section_id, 'mrz_section_posts', true ) ) );

	return 'include' === $display ? mrz_theme_request_matches( $post_types, $post_ids ) : ! mrz_theme_request_matches( $post_types, $post_ids );
}

/**
 * La page en cours fait-elle partie de ces types de contenus ou de ces contenus précis ?
 * Un type couvre ses contenus et ses pages de liste (blog et taxonomies pour les
 * articles, boutique et catégories de produits pour WooCommerce).
 *
 * @param array $post_types Types de contenus.
 * @param array $post_ids   Contenus précis (une page, la page du blog…).
 * @return bool
 */
function mrz_theme_request_matches( $post_types, $post_ids ) {
	$queried_id = get_queried_object_id();

	// Polylang : un ID saisi dans une langue vaut aussi pour sa traduction.
	$post_ids = array_unique( array_merge( $post_ids, array_map( 'mrz_theme_translated_id', $post_ids ) ) );

	if ( $post_ids && ( is_singular() || is_home() || ( function_exists( 'is_shop' ) && is_shop() ) ) ) {
		$current_id = ( function_exists( 'is_shop' ) && is_shop() ) ? (int) wc_get_page_id( 'shop' ) : $queried_id;
		if ( in_array( $current_id, $post_ids, true ) ) {
			return true;
		}
	}

	foreach ( $post_types as $post_type ) {
		if ( is_singular( $post_type ) || is_post_type_archive( $post_type ) ) {
			return true;
		}
		if ( 'post' === $post_type && ( is_home() || is_category() || is_tag() || is_author() || is_date() ) ) {
			return true;
		}
		if ( 'product' === $post_type && function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
			return true;
		}
	}

	return false;
}

/**
 * Types de contenus publics utilisables dans les conditions.
 *
 * @return array
 */
function mrz_theme_section_condition_post_types() {
	$post_types = get_post_types( array( 'public' => true ), 'names' );
	unset( $post_types['attachment'], $post_types['mrz_section'] );

	return array_values( $post_types );
}

/**
 * Meta box « Emplacement et conditions » (meta natives, sans ACF).
 */
function mrz_theme_add_section_box() {
	add_meta_box( 'mrz-theme-section', __( 'Location and conditions', 'mrz-theme' ), 'mrz_theme_render_section_box', 'mrz_section', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'mrz_theme_add_section_box' );

/**
 * Affiche la meta box.
 *
 * @param WP_Post $post Section éditée.
 */
function mrz_theme_render_section_box( $post ) {
	wp_nonce_field( 'mrz_theme_section', 'mrz_theme_section_nonce' );

	$hook       = (string) get_post_meta( $post->ID, 'mrz_section_hook', true );
	$priority   = get_post_meta( $post->ID, 'mrz_section_priority', true );
	$display    = (string) get_post_meta( $post->ID, 'mrz_section_display', true );
	$post_types = array_filter( (array) get_post_meta( $post->ID, 'mrz_section_post_types', true ) );
	$posts      = array_map( 'absint', array_filter( (array) get_post_meta( $post->ID, 'mrz_section_posts', true ) ) );

	echo '<p><label for="mrz-section-hook"><strong>' . esc_html__( 'Location', 'mrz-theme' ) . '</strong></label><br>';
	echo '<select id="mrz-section-hook" name="mrz_section_hook" class="widefat">';
	foreach ( array( '' => __( 'No location (mega menu or called by code)', 'mrz-theme' ) ) + mrz_theme_global_section_hooks() as $value => $label ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $value ), selected( $hook, $value, false ), esc_html( $label ) );
	}
	echo '</select></p>';

	printf(
		'<p><label for="mrz-section-priority"><strong>%1$s</strong></label><br><input id="mrz-section-priority" type="number" name="mrz_section_priority" min="0" max="100" value="%2$s" class="small-text"><br><span class="description">%3$s</span></p>',
		esc_html__( 'Priority', 'mrz-theme' ),
		esc_attr( '' === $priority ? '10' : (string) (int) $priority ),
		esc_html__( 'Lower = shown before the other sections of the same location.', 'mrz-theme' )
	);

	echo '<p><label for="mrz-section-display"><strong>' . esc_html__( 'Where to show it', 'mrz-theme' ) . '</strong></label><br>';
	echo '<select id="mrz-section-display" name="mrz_section_display" class="widefat">';
	$choices = array(
		'all'     => __( 'On the whole site', 'mrz-theme' ),
		'include' => __( 'Only on…', 'mrz-theme' ),
		'exclude' => __( 'Everywhere except…', 'mrz-theme' ),
	);
	foreach ( $choices as $value => $label ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $value ), selected( $display ? $display : 'all', $value, false ), esc_html( $label ) );
	}
	echo '</select></p>';

	echo '<fieldset><legend><strong>' . esc_html__( 'Content types', 'mrz-theme' ) . '</strong></legend>';
	foreach ( mrz_theme_section_condition_post_types() as $post_type ) {
		$object = get_post_type_object( $post_type );
		printf(
			'<label style="display:block"><input type="checkbox" name="mrz_section_post_types[]" value="%1$s"%2$s> %3$s</label>',
			esc_attr( $post_type ),
			checked( in_array( $post_type, $post_types, true ), true, false ),
			esc_html( $object ? $object->labels->name : $post_type )
		);
	}
	echo '<span class="description">' . esc_html__( 'Content of this type and its list pages (blog, categories, shop…).', 'mrz-theme' ) . '</span></fieldset>';

	printf(
		'<p><label for="mrz-section-posts"><strong>%1$s</strong></label><br><input id="mrz-section-posts" type="text" name="mrz_section_posts" value="%2$s" class="widefat"><br><span class="description">%3$s</span></p>',
		esc_html__( 'Specific content (IDs)', 'mrz-theme' ),
		esc_attr( implode( ', ', $posts ) ),
		esc_html__( 'IDs separated by commas: a page, the blog page, the shop page…', 'mrz-theme' )
	);
}

/**
 * Enregistre l'emplacement et les conditions.
 *
 * @param int $post_id Section enregistrée.
 */
function mrz_theme_save_section_box( $post_id ) {
	if ( ! isset( $_POST['mrz_theme_section_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mrz_theme_section_nonce'] ) ), 'mrz_theme_section' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$hook = isset( $_POST['mrz_section_hook'] ) ? sanitize_key( wp_unslash( $_POST['mrz_section_hook'] ) ) : '';
	update_post_meta( $post_id, 'mrz_section_hook', array_key_exists( $hook, mrz_theme_global_section_hooks() ) ? $hook : '' );

	$priority = isset( $_POST['mrz_section_priority'] ) ? absint( $_POST['mrz_section_priority'] ) : 10;
	update_post_meta( $post_id, 'mrz_section_priority', min( 100, $priority ) );

	$display = isset( $_POST['mrz_section_display'] ) ? sanitize_key( wp_unslash( $_POST['mrz_section_display'] ) ) : 'all';
	update_post_meta( $post_id, 'mrz_section_display', in_array( $display, array( 'all', 'include', 'exclude' ), true ) ? $display : 'all' );

	$post_types = isset( $_POST['mrz_section_post_types'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['mrz_section_post_types'] ) ) : array();
	update_post_meta( $post_id, 'mrz_section_post_types', array_values( array_intersect( $post_types, mrz_theme_section_condition_post_types() ) ) );

	$posts = isset( $_POST['mrz_section_posts'] ) ? wp_parse_id_list( sanitize_text_field( wp_unslash( $_POST['mrz_section_posts'] ) ) ) : array();
	update_post_meta( $post_id, 'mrz_section_posts', array_values( array_filter( $posts ) ) );
}
add_action( 'save_post_mrz_section', 'mrz_theme_save_section_box' );

/**
 * Colonne « Où ça s'affiche » dans la liste des sections.
 *
 * @param array $columns Colonnes.
 * @return array
 */
function mrz_theme_section_columns( $columns ) {
	$date = $columns['date'] ?? null;
	unset( $columns['date'] );

	$columns['mrz_location'] = __( 'Where it shows', 'mrz-theme' );
	if ( $date ) {
		$columns['date'] = $date;
	}

	return $columns;
}
add_filter( 'manage_mrz_section_posts_columns', 'mrz_theme_section_columns' );

/**
 * Contenu de la colonne.
 *
 * @param string $column  Colonne.
 * @param int    $post_id Section.
 */
function mrz_theme_section_column_content( $column, $post_id ) {
	if ( 'mrz_location' !== $column ) {
		return;
	}

	$hooks = mrz_theme_global_section_hooks();
	$hook  = get_post_meta( $post_id, 'mrz_section_hook', true );

	if ( isset( $hooks[ $hook ] ) ) {
		$priority = (int) get_post_meta( $post_id, 'mrz_section_priority', true );
		$display  = get_post_meta( $post_id, 'mrz_section_display', true );
		$targets  = array();
		foreach ( array_filter( (array) get_post_meta( $post_id, 'mrz_section_post_types', true ) ) as $post_type ) {
			$object    = get_post_type_object( $post_type );
			$targets[] = $object ? $object->labels->name : $post_type;
		}
		foreach ( array_filter( (array) get_post_meta( $post_id, 'mrz_section_posts', true ) ) as $target_id ) {
			$targets[] = get_the_title( (int) $target_id );
		}

		if ( 'include' === $display && $targets ) {
			/* translators: %s: list of content types or pages. */
			$scope = sprintf( __( 'only on %s', 'mrz-theme' ), implode( ', ', $targets ) );
		} elseif ( 'exclude' === $display && $targets ) {
			/* translators: %s: list of content types or pages. */
			$scope = sprintf( __( 'everywhere except %s', 'mrz-theme' ), implode( ', ', $targets ) );
		} else {
			$scope = __( 'whole site', 'mrz-theme' );
		}

		/* translators: 1: location, 2: where it shows, 3: priority. */
		echo esc_html( sprintf( __( '%1$s, %2$s (priority %3$d)', 'mrz-theme' ), $hooks[ $hook ], $scope, $priority ? $priority : 10 ) );
	} else {
		esc_html_e( 'No location (mega menu or called by code)', 'mrz-theme' );
	}
}
add_action( 'manage_mrz_section_posts_custom_column', 'mrz_theme_section_column_content', 10, 2 );

/**
 * Mega menu : une section globale placée au deuxième niveau d'un élément « mrz-megamenu »
 * forme une colonne (image, texte, bouton…). Ailleurs (premier niveau, menu mobile,
 * menu secondaire), l'élément est retiré : une section n'est pas un lien.
 *
 * @param array    $items Éléments du menu.
 * @param stdClass $args  Arguments de wp_nav_menu().
 * @return array
 */
function mrz_theme_megamenu_section_items( $items, $args ) {
	$by_id = array();
	foreach ( $items as $item ) {
		$by_id[ $item->ID ] = $item;
	}

	$is_desktop_menu = isset( $args->menu_class ) && 'mrz-menu' === $args->menu_class;

	return array_filter(
		$items,
		static function ( $item ) use ( $by_id, $is_desktop_menu ) {
			if ( 'mrz_section' !== $item->object ) {
				return true;
			}
			$parent = $by_id[ $item->menu_item_parent ] ?? null;

			return $is_desktop_menu && $parent && ! $parent->menu_item_parent && in_array( 'mrz-megamenu', (array) $parent->classes, true );
		}
	);
}
add_filter( 'wp_nav_menu_objects', 'mrz_theme_megamenu_section_items', 10, 2 );

/**
 * Colonne de mega menu : la section globale à la place du lien.
 *
 * @param string   $output Lien de l'élément.
 * @param WP_Post  $item   Élément du menu.
 * @param int      $depth  Profondeur.
 * @param stdClass $args   Arguments de wp_nav_menu().
 * @return string
 */
function mrz_theme_megamenu_section_output( $output, $item, $depth, $args ) {
	if ( 'mrz_section' !== $item->object || ! isset( $args->menu_class ) || 'mrz-menu' !== $args->menu_class ) {
		return $output;
	}

	// Pendant le rendu du menu, les sections ne comptent pas comme première section de la page (image prioritaire).
	$GLOBALS['mrz_theme_in_menu'] = true;
	ob_start();
	mrz_theme_render_global_section( (int) $item->object_id );
	$section = ob_get_clean();
	$GLOBALS['mrz_theme_in_menu'] = false;

	return '<div class="mrz-megamenu__section">' . $section . '</div>';
}
add_filter( 'walker_nav_menu_start_el', 'mrz_theme_megamenu_section_output', 10, 4 );

/**
 * Classe de la colonne qui porte une section globale.
 *
 * @param array   $classes Classes de l'élément.
 * @param WP_Post $item    Élément du menu.
 * @return array
 */
function mrz_theme_megamenu_section_class( $classes, $item ) {
	if ( 'mrz_section' === $item->object ) {
		$classes[] = 'mrz-megamenu__column--section';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'mrz_theme_megamenu_section_class', 10, 2 );
