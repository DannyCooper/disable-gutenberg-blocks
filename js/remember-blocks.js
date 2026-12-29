/**
 * Tell the settings page about the blocks in this editor.
 */
window.addEventListener( 'load', function() {
	// Give the editor and other plugins time to register their blocks.
	setTimeout( function() {
		const blocks = window.wp.blocks.getBlockTypes().filter( function( block ) {
			return -1 === dgb_remember.known.indexOf( block.name );
		} ).map( function( block ) {
			return {
				name: block.name,
				title: block.title,
				description: block.description,
				category: block.category,
			};
		} );

		if ( ! blocks.length ) {
			return;
		}

		const data = new FormData();
		data.append( 'action', 'dgb_remember_blocks' );
		data.append( '_ajax_nonce', dgb_remember.nonce );
		data.append( 'blocks', JSON.stringify( blocks ) );

		// If this fails, the next visit to an editor tries again.
		window.fetch( dgb_remember.url, { method: 'POST', body: data, credentials: 'same-origin' } ).catch( function() {} );
	}, 2000 );
} );
