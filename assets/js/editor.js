/**
 * MRZ Theme : réglages du thème dans l'éditeur de blocs (sans build).
 * Animation au défilement (Groupe, Colonnes, Couverture, Média et texte, Galerie, Détails,
 * Carrousel), parallaxe et vidéo sur mobile (Couverture). Le rendu est fait en PHP (inc/blocks.php).
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;

	var motionBlocks = [ 'core/group', 'core/columns', 'core/cover', 'core/media-text', 'core/gallery', 'core/details', 'mrz/carousel' ];

	wp.hooks.addFilter( 'blocks.registerBlockType', 'mrz-theme/attributes', function ( settings, name ) {
		var attributes = Object.assign( {}, settings.attributes );
		if ( motionBlocks.indexOf( name ) > -1 ) {
			attributes.mrzMotion = { type: 'string', default: '' };
		}
		if ( 'core/cover' === name ) {
			attributes.mrzParallax = { type: 'string', default: '' };
			attributes.mrzVideoMobile = { type: 'boolean', default: false };
			// Pas de vidéo YouTube, Vimeo… en fond (inc/blocks.php).
			attributes.allowedVideoProviders = Object.assign( {}, attributes.allowedVideoProviders, { default: [] } );
		}
		return Object.assign( {}, settings, { attributes: attributes } );
	} );

	var withThemeControls = wp.compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			var hasMotion = motionBlocks.indexOf( props.name ) > -1;
			var isCover = 'core/cover' === props.name;
			if ( ! hasMotion && ! isCover ) {
				return el( BlockEdit, props );
			}

			var attributes = props.attributes;
			var controls = [];

			if ( hasMotion ) {
				controls.push( el( SelectControl, {
					key: 'motion',
					label: __( 'Scroll animation', 'mrz-theme' ),
					help: __( 'Never on the first section of the page.', 'mrz-theme' ),
					value: attributes.mrzMotion || '',
					options: [
						{ value: '', label: __( 'None', 'mrz-theme' ) },
						{ value: 'fade-up', label: __( 'Fade up', 'mrz-theme' ) },
						{ value: 'fade', label: __( 'Fade', 'mrz-theme' ) },
						{ value: 'zoom', label: __( 'Zoom', 'mrz-theme' ) },
						{ value: 'cascade', label: __( 'Cascade (one item after another)', 'mrz-theme' ) },
					],
					onChange: function ( value ) {
						props.setAttributes( { mrzMotion: value } );
					},
				} ) );
			}

			if ( isCover ) {
				controls.push( el( SelectControl, {
					key: 'parallax',
					label: __( 'Parallax', 'mrz-theme' ),
					help: __( 'Background image only. Not with the fixed background option.', 'mrz-theme' ),
					value: attributes.mrzParallax || '',
					options: [
						{ value: '', label: __( 'None', 'mrz-theme' ) },
						{ value: 'light', label: __( 'Light', 'mrz-theme' ) },
						{ value: 'medium', label: __( 'Medium', 'mrz-theme' ) },
					],
					onChange: function ( value ) {
						props.setAttributes( { mrzParallax: value } );
					},
				} ) );
				if ( 'video' === attributes.backgroundType ) {
					controls.push( el( ToggleControl, {
						key: 'video-mobile',
						label: __( 'Play the video on mobile', 'mrz-theme' ),
						help: __( 'Off: the poster image stays alone on mobile. Set a poster image in the cover settings.', 'mrz-theme' ),
						checked: !! attributes.mrzVideoMobile,
						onChange: function ( value ) {
							props.setAttributes( { mrzVideoMobile: value } );
						},
					} ) );
				}
			}

			return el(
				Fragment,
				null,
				el( BlockEdit, props ),
				el( InspectorControls, null, el( PanelBody, { title: 'MRZ Theme', initialOpen: false }, controls ) )
			);
		};
	}, 'withThemeControls' );

	wp.hooks.addFilter( 'editor.BlockEdit', 'mrz-theme/controls', withThemeControls );
}( window.wp ) );
