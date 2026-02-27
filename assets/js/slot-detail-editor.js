( function ( wp ) {
	const { __ } = wp.i18n;
	const { registerBlockType } = wp.blocks;
	const { createElement: el } = wp.element;

	registerBlockType( 'wrsp/slot-detail', {
		title: __( 'Slot Detail', 'slots-pages' ),
		icon: 'info',
		category: 'widgets',
		edit: function ( props ) {
			return el(
				'div',
				{ className: props.className },
				el(
					'div',
					{ style: { padding: '12px', border: '1px dashed #ccc' } },
					__( 'Slot Detail will render on the frontend.', 'slots-pages' )
				)
			);
		},
		save: function () {
			return null; // dynamic render
		},
	} );
} )( window.wp );
