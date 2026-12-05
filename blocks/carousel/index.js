/**
 * Bloc « Carrousel » : chaque bloc à l'intérieur est une diapositive. Dans l'éditeur, les
 * diapositives sont en grille ; le carrousel n'est monté que sur le site (render.php).
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var useInnerBlocksProps = wp.blockEditor.useInnerBlocksProps;
	var PanelBody = wp.components.PanelBody;
	var RangeControl = wp.components.RangeControl;
	var ToggleControl = wp.components.ToggleControl;
	var TextControl = wp.components.TextControl;

	wp.blocks.registerBlockType( 'mrz/carousel', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var blockProps = useBlockProps( { className: 'mrz-carousel-editor', style: { '--mrz-carousel-per-view': attributes.perView } } );
			var innerProps = useInnerBlocksProps( blockProps, {
				template: [ [ 'core/group', { className: 'is-style-mrz-card' } ], [ 'core/group', { className: 'is-style-mrz-card' } ], [ 'core/group', { className: 'is-style-mrz-card' } ] ],
				orientation: 'horizontal',
			} );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'mrz-theme' ) },
						el( TextControl, {
							label: __( 'Carousel name (screen readers)', 'mrz-theme' ),
							help: __( 'Usually the heading of the section.', 'mrz-theme' ),
							value: attributes.label,
							onChange: function ( value ) {
								props.setAttributes( { label: value } );
							},
						} ),
						el( RangeControl, {
							label: __( 'Slides per view (large screen)', 'mrz-theme' ),
							value: attributes.perView,
							min: 1,
							max: 6,
							step: 0.5,
							onChange: function ( value ) {
								props.setAttributes( { perView: value } );
							},
						} ),
						el( RangeControl, {
							label: __( 'Autoplay (seconds, 0 = off)', 'mrz-theme' ),
							value: attributes.autoplay,
							min: 0,
							max: 15,
							onChange: function ( value ) {
								props.setAttributes( { autoplay: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Dots', 'mrz-theme' ),
							checked: !! attributes.dots,
							onChange: function ( value ) {
								props.setAttributes( { dots: value } );
							},
						} )
					)
				),
				el( 'div', innerProps )
			);
		},
		save: function () {
			return el( InnerBlocks.Content );
		},
	} );
}( window.wp ) );
