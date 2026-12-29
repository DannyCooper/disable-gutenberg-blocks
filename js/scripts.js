/**
 * Stop disabled blocks being added, without breaking content that uses them.
 *
 * Printed inline straight after wp-blocks, so the filters are in place before any
 * block is registered. The blocks stay registered, which keeps existing content
 * and theme templates that already use them working.
 */
( function( hooks, disabledBlocks ) {
	function isDisabled( name ) {
		return 'core/paragraph' !== name && -1 !== disabledBlocks.indexOf( name );
	}

	// What pasted content may still be converted by. Pasted headings become paragraphs,
	// as without a rule of their own their text runs into the line above.
	function getFromTransforms( settings, name ) {
		if ( 'core/heading' !== name || ! settings.transforms || ! settings.transforms.from ) {
			return [];
		}

		return settings.transforms.from.filter( function( transform ) {
			return 'raw' === transform.type;
		} ).map( function( transform ) {
			return Object.assign( {}, transform, {
				transform: function( node ) {
					return window.wp.blocks.createBlock( 'core/paragraph', { content: node.innerHTML } );
				},
			} );
		} );
	}

	// Hide the block from the inserter, and stop pasted content and typed shortcuts
	// such as "## " being converted into it.
	hooks.addFilter(
		'blocks.registerBlockType',
		'disable-gutenberg-blocks/hide-block',
		function( settings, name, deprecation ) {
			// This filter also runs for deprecated versions of a block; leave those alone.
			if ( deprecation || ! isDisabled( name ) ) {
				return settings;
			}

			return Object.assign( {}, settings, {
				supports: Object.assign( {}, settings.supports, { inserter: false } ),
				transforms: Object.assign( {}, settings.transforms, { from: getFromTransforms( settings, name ) } ),
			} );
		}
	);

	// Refuse the block everywhere else it could be added, such as pasting a copied
	// block or duplicating one. If WordPress ever drops this filter, the block is
	// still hidden by the one above.
	hooks.addFilter(
		'blockEditor.__unstableCanInsertBlockType',
		'disable-gutenberg-blocks/prevent-insertion',
		function( canInsert, blockType ) {
			return canInsert && ! isDisabled( blockType.name );
		}
	);
}( window.wp.hooks, window.dgbDisabledBlocks || [] ) );
