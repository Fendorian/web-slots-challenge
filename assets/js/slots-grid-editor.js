( function ( wp ) {
	const { __ } = wp.i18n;
	const { registerBlockType } = wp.blocks;
	const { InspectorControls } = wp.blockEditor || wp.editor;
	const { PanelBody, RangeControl, SelectControl } = wp.components;
	const { createElement: el } = wp.element;

	registerBlockType( 'wrsp/slots-grid', {
		title: __( 'Slots Grid', 'slots-pages' ),
		icon: 'screenoptions',
		category: 'widgets',
		attributes: {
			limit: { type: 'number', default: 6 },
			sortMode: { type: 'string', default: 'recent' },
		},
		edit: function ( props ) {
			const { attributes, setAttributes } = props;

			return el(
				'div',
				{ className: props.className },
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Settings', 'slots-pages' ), initialOpen: true },
						el( RangeControl, {
							label: __( 'Limit', 'slots-pages' ),
							min: 1,
							max: 50,
							value: attributes.limit,
							onChange: ( val ) => setAttributes( { limit: val } ),
						} ),
						el( SelectControl, {
							label: __( 'Sorting', 'slots-pages' ),
							value: attributes.sortMode,
							options: [
								{ label: __( 'Recent (last updated)', 'slots-pages' ), value: 'recent' },
								{ label: __( 'Random', 'slots-pages' ), value: 'random' },
							],
							onChange: ( val ) => setAttributes( { sortMode: val } ),
						} )
					)
				),
				el(
					'div',
					{ style: { padding: '12px', border: '1px dashed #ccc' } },
					__( 'Slots Grid will render on the frontend.', 'slots-pages' )
				)
			);
		},
		save: function () {
			return null; // dynamic render
		},
	} );
} )( window.wp );