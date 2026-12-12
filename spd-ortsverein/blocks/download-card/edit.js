/* Download-Karte – Editor-Ansicht (ohne Build-Schritt) */
( function ( blocks, blockEditor, element, components ) {
	var el = element.createElement;
	var useBlockProps = blockEditor.useBlockProps;
	var RichText = blockEditor.RichText;
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var Button = components.Button;

	blocks.registerBlockType( 'spd-ortsverein/download-card', {
		edit: function ( props ) {
			var a = props.attributes;
			function set( key ) {
				return function ( value ) {
					var o = {};
					o[ key ] = value;
					props.setAttributes( o );
				};
			}

			var blockProps = useBlockProps( { className: 'spd-ortsheft' } );

			var inspector = el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: 'Datei', initialOpen: true },
					el(
						MediaUploadCheck,
						null,
						el( MediaUpload, {
							onSelect: function ( media ) {
								props.setAttributes( { url: media.url } );
							},
							render: function ( o ) {
								return el(
									Button,
									{ variant: 'secondary', onClick: o.open, style: { marginBottom: '12px' } },
									a.url ? 'Datei ersetzen' : 'Datei aus Mediathek wählen'
								);
							}
						} )
					),
					el( TextControl, {
						label: 'Datei-URL',
						value: a.url,
						onChange: set( 'url' ),
						placeholder: 'https://…/ortsheft.pdf',
						help: 'Direktlink zur Datei (z. B. PDF).'
					} )
				)
			);

			var card = el(
				'div',
				blockProps,
				el( RichText, { tagName: 'span', className: 'tag', value: a.tag, onChange: set( 'tag' ), allowedFormats: [], placeholder: 'Label' } ),
				el( RichText, { tagName: 'h3', value: a.title, onChange: set( 'title' ), allowedFormats: [], placeholder: 'Titel' } ),
				el( RichText, { tagName: 'p', value: a.description, onChange: set( 'description' ), placeholder: 'Kurzer Beschreibungstext …' } ),
				el(
					'div',
					{ className: 'spd-download-link', style: { cursor: 'default' } },
					el( RichText, { tagName: 'span', className: 'ic', value: a.fileType, onChange: set( 'fileType' ), allowedFormats: [], placeholder: 'PDF' } ),
					el( RichText, { tagName: 'span', className: 'meta', value: a.fileLabel, onChange: set( 'fileLabel' ), allowedFormats: [], placeholder: 'Dateiname · Größe' } )
				)
			);

			return el( element.Fragment, null, inspector, card );
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element, window.wp.components );
