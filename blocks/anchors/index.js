/**
 * Bloc « Sous-menu d'ancres » : réglages dans l'éditeur, aperçu rendu par render.php.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var SelectControl = wp.components.SelectControl;
	var ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'mrz/anchors', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'mrz-theme' ) },
						el( ToggleControl, {
							label: __( 'Stick under the header', 'mrz-theme' ),
							checked: !! attributes.sticky,
							onChange: function ( value ) {
								props.setAttributes( { sticky: value } );
							},
						} ),
						el( SelectControl, {
							label: __( 'Links position', 'mrz-theme' ),
							value: attributes.position,
							options: [
								{ value: 'center', label: __( 'Center', 'mrz-theme' ) },
								{ value: 'left', label: __( 'Left', 'mrz-theme' ) },
							],
							onChange: function ( value ) {
								props.setAttributes( { position: value } );
							},
						} )
					)
				),
				el( 'p', { className: 'mrz-editor-note' }, __( 'Anchor menu: one link per section with an HTML anchor (Advanced settings). Only renamed sections are listed (List View, Rename), with their name; if none is renamed, every anchored section with its first heading. The preview shows the saved page.', 'mrz-theme' ) ),
				el( ServerSideRender, { block: 'mrz/anchors', attributes: attributes, urlQueryArgs: { post_id: wp.data.select( 'core/editor' ) ? wp.data.select( 'core/editor' ).getCurrentPostId() : 0 } } )
			);
		},
		save: function () {
			return null;
		},
	} );
}( window.wp ) );
