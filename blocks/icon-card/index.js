( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var RichText = wp.blockEditor.RichText;
	var SelectControl = wp.components.SelectControl;
	var PanelBody = wp.components.PanelBody;

	var iconMap = ( window.sf2k27IconCard && window.sf2k27IconCard.icons ) || {};

	function iconOptions() {
		return Object.keys( iconMap ).map( function ( name ) {
			return { label: name, value: name };
		} );
	}

	function IconSvg( props ) {
		return el( 'svg', {
			xmlns: 'http://www.w3.org/2000/svg',
			width: 28,
			height: 28,
			viewBox: '0 0 24 24',
			fill: 'none',
			stroke: 'currentColor',
			strokeWidth: 2,
			strokeLinecap: 'round',
			strokeLinejoin: 'round',
			'aria-hidden': true,
			dangerouslySetInnerHTML: { __html: iconMap[ props.name ] || '' }
		} );
	}

	registerBlockType( 'sf2k27/icon-card', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var blockProps = useBlockProps( { className: 'sf2k27-icon-card' } );

			return el(
				'div',
				blockProps,
				el( InspectorControls, null,
					el( PanelBody, { title: 'Icon', initialOpen: true },
						el( SelectControl, {
							label: 'Icon',
							value: attributes.icon,
							options: iconOptions(),
							onChange: function ( value ) {
								props.setAttributes( { icon: value } );
							}
						} )
					)
				),
				el( 'div', { className: 'sf2k27-icon-card__icon', 'aria-hidden': true },
					el( IconSvg, { name: attributes.icon } )
				),
				el( 'div', { className: 'sf2k27-icon-card__text' },
					el( RichText, {
						tagName: 'h3',
						value: attributes.heading,
						onChange: function ( value ) {
							props.setAttributes( { heading: value } );
						},
						placeholder: 'Title'
					} ),
					el( RichText, {
						tagName: 'p',
						value: attributes.body,
						onChange: function ( value ) {
							props.setAttributes( { body: value } );
						},
						placeholder: 'Description'
					} )
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp );
