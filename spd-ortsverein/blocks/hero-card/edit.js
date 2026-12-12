/* Hero-Zitatkarte – Editor-Ansicht (ohne Build-Schritt) */
( function ( blocks, blockEditor, element, components ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var useBlockProps = blockEditor.useBlockProps;
	var RichText = blockEditor.RichText;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var ToggleControl = components.ToggleControl;

	blocks.registerBlockType( 'spd-ortsverein/hero-card', {
		edit: function ( props ) {
			var a = props.attributes;
			function set( key ) {
				return function ( value ) {
					var obj = {};
					obj[ key ] = value;
					props.setAttributes( obj );
				};
			}

			var showAuthor = a.showAuthor !== false;
			var blockProps = useBlockProps( { className: 'spd-hero-card' } );

			var inspector = el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: 'Unterschrift', initialOpen: true },
					el( ToggleControl, {
						label: 'Name & Initialen anzeigen',
						checked: showAuthor,
						onChange: set( 'showAuthor' ),
						help: showAuthor ? 'Name, Initialen und Funktion werden angezeigt.' : 'Es wird nur das Zitat angezeigt.'
					} )
				)
			);

			var sig = null;
			if ( showAuthor ) {
				sig = el(
					'div',
					{ className: 'sig', style: { display: 'flex', alignItems: 'center', gap: '14px' } },
					el( RichText, { tagName: 'div', className: 'avatar', value: a.initials, onChange: set( 'initials' ), allowedFormats: [], placeholder: 'JS' } ),
					el(
						'div',
						null,
						el( RichText, { tagName: 'strong', value: a.author, onChange: set( 'author' ), allowedFormats: [], placeholder: 'Name' } ),
						el( RichText, { tagName: 'small', style: { opacity: 0.82, display: 'block' }, value: a.role, onChange: set( 'role' ), allowedFormats: [], placeholder: 'Funktion' } )
					)
				);
			}

			var card = el(
				'div',
				blockProps,
				el( RichText, { tagName: 'p', className: 'quote', value: a.quote, onChange: set( 'quote' ), placeholder: 'Zitat eingeben …' } ),
				sig
			);

			return el( Fragment, null, inspector, card );
		},
		// Dynamischer Block: Ausgabe erfolgt in render.php
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element, window.wp.components );
