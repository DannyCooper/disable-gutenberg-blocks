window.addEventListener( 'load', function() {
	const $ = window.jQuery;
	const disabledBlocks = dgb_object.disabledBlocks;

	wp.blockLibrary.registerCoreBlocks();

	const loadedBlocks = wp.blocks.getBlockTypes();
	const loadedNames = loadedBlocks.map( function( block ) {
		return block.name;
	} );

	// Add the blocks that aren't loaded on this page.
	const blocks = loadedBlocks.concat( dgb_object.knownBlocks.filter( function( block ) {
		return -1 === loadedNames.indexOf( block.name );
	} ) ).sort( function( a, b ) {
		return a.name.localeCompare( b.name );
	} );

	$( '.block-count' ).text( blocks.length );

	const rows = blocks.map( function( block ) {
		// The editor's default block, which can't be disabled.
		const isRequired = 'core/paragraph' === block.name;
		const isDisabled = ! isRequired && -1 !== disabledBlocks.indexOf( block.name );
		const action = isDisabled ? 'enable' : 'disable';
		const url = '?' + $.param( {
			page: 'disable-blocks',
			action: action,
			block: block.name,
			_wpnonce: dgb_object.nonce,
		} );

		// Block details come from other plugins, so add them as text, not HTML.
		return $( '<tr>' ).toggleClass( 'disabled', isDisabled ).append(
			$( '<th scope="row" class="check-column">' ).append(
				isRequired ? '' : $( '<input type="checkbox" name="bulk-change[]">' ).val( block.name ).attr( 'aria-label', block.title || block.name )
			),
			$( '<td class="name column-name has-row-actions column-primary">' ).attr( 'data-colname', dgb_strings.name ).append(
				$( '<strong>' ).text( block.title || block.name ),
				isRequired ? $( '<p class="description">' ).text( dgb_strings.required ) : $( '<div class="row-actions">' ).append(
					$( '<span>' ).addClass( action ).append( $( '<a>' ).attr( 'href', url ).text( dgb_strings[ action ] ) )
				)
			),
			$( '<td class="id column-id">' ).attr( 'data-colname', dgb_strings.id ).text( block.name ),
			$( '<td class="description column-description">' ).attr( 'data-colname', dgb_strings.description ).text( block.description || '' ),
			$( '<td class="category column-category">' ).attr( 'data-colname', dgb_strings.category ).text( block.category || '' )
		);
	} );

	$( '.wp-list-table tbody' ).append( rows );
} );
