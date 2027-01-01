/**
 * List the blocks or patterns on the settings page, and filter them.
 */
window.addEventListener( 'load', function() {
	const $ = window.jQuery;
	const __ = window.wp.i18n.__;
	const sprintf = window.wp.i18n.sprintf;
	const data = window.dgbAdmin;
	const isPatterns = 'patterns' === data.tab;

	/**
	 * Get every block: those loaded on this page, then any others the server knows of.
	 */
	function getBlocks() {
		window.wp.blockLibrary.registerCoreBlocks();

		const loaded = window.wp.blocks.getBlockTypes();
		const names = loaded.map( function( block ) {
			return block.name;
		} );

		return loaded.concat( data.items.filter( function( block ) {
			return -1 === names.indexOf( block.name );
		} ) );
	}

	/**
	 * Make a code name easier to read, such as 'my-blocks' to 'My Blocks'.
	 */
	function humanize( name ) {
		return name.replace( /[-_]+/g, ' ' ).replace( /(^|\s)\S/g, function( letter ) {
			return letter.toUpperCase();
		} );
	}

	/**
	 * Get the plugin or theme that a block or pattern comes from.
	 */
	function getSource( name ) {
		const prefix = name.split( '/' )[ 0 ];

		// Blocks that only exist in JavaScript may be unknown to the server.
		return data.sources[ prefix ] || humanize( prefix );
	}

	/**
	 * Get the title of a category. Patterns already have theirs.
	 */
	function getCategory( category ) {
		if ( isPatterns || ! category ) {
			return category;
		}

		const match = window.wp.blocks.getCategories().find( function( item ) {
			return category === item.slug;
		} );

		// Some plugins only add their category in certain editors.
		return match ? match.title : humanize( category );
	}

	/**
	 * Build a table row. Details come from other plugins, so they are added as text, not HTML.
	 */
	function createRow( item ) {
		const title = item.title || item.name;
		const action = item.isDisabled ? 'enable' : 'disable';
		const actionLabel = item.isDisabled ? __( 'Enable', 'disable-gutenberg-blocks' ) : __( 'Disable', 'disable-gutenberg-blocks' );
		const url = data.url + '&' + $.param( { action: action, item: item.name, _wpnonce: data.nonce } );
		const $name = $( '<td class="name column-name has-row-actions column-primary">' );

		$name.append( $( '<strong>' ).text( title ) );

		if ( item.isDisabled ) {
			$name.find( 'strong' ).append( ' — ', $( '<span class="post-state">' ).text( __( 'Disabled', 'disable-gutenberg-blocks' ) ) );
		}

		if ( item.disabledBlocks && item.disabledBlocks.length ) {
			$name.append( $( '<p class="description">' ).text(
				/* translators: %s: list of block names. */
				sprintf( __( 'Contains disabled blocks: %s', 'disable-gutenberg-blocks' ), item.disabledBlocks.join( ', ' ) )
			) );
		}

		if ( item.isRequired ) {
			$name.append( $( '<p class="description">' ).text( __( 'Always enabled: WordPress needs this block.', 'disable-gutenberg-blocks' ) ) );
		} else {
			$name.append( $( '<div class="row-actions">' ).append(
				$( '<span>' ).addClass( action ).append( $( '<a>' ).attr( 'href', url ).text( actionLabel ) )
			) );
		}

		// On small screens WordPress hides the other columns until this is used.
		$name.append( $( '<button type="button" class="toggle-row">' ).append(
			$( '<span class="screen-reader-text">' ).text( __( 'Show more details', 'disable-gutenberg-blocks' ) )
		) );

		return $( '<tr>' ).toggleClass( 'disabled', item.isDisabled ).append(
			$( '<th scope="row" class="check-column">' ).append(
				item.isRequired ? '' : $( '<input type="checkbox" name="bulk-change[]">' ).val( item.name ).attr( 'aria-label', title )
			),
			$name,
			$( '<td class="id column-id">' ).attr( 'data-colname', __( 'ID', 'disable-gutenberg-blocks' ) ).text( item.name ),
			$( '<td class="description column-description">' ).attr( 'data-colname', __( 'Description', 'disable-gutenberg-blocks' ) ).text( item.description || '' ),
			$( '<td class="category column-category">' ).attr( 'data-colname', __( 'Category', 'disable-gutenberg-blocks' ) ).text( item.category || '' )
		);
	}

	const items = ( isPatterns ? data.items : getBlocks() ).map( function( item ) {
		const source = getSource( item.name );
		const category = getCategory( item.category );

		// The editor's default block, which can't be disabled.
		const isRequired = ! isPatterns && 'core/paragraph' === item.name;

		return {
			name: item.name,
			title: item.title,
			description: item.description,
			category: category,
			disabledBlocks: item.disabledBlocks,
			isRequired: isRequired,
			isDisabled: ! isRequired && -1 !== data.disabled.indexOf( item.name ),
			source: source,
			text: [ item.title, item.name, item.description, category, source ].concat( item.keywords || [] ).join( ' ' ).toLowerCase(),
		};
	} ).sort( function( a, b ) {
		return a.name.localeCompare( b.name );
	} );

	items.forEach( function( item ) {
		item.$row = createRow( item );
	} );

	const $empty = $( '<tr class="dgb-empty">' ).append( $( '<td colspan="5">' ).text( __( 'Nothing matches your search and filters.', 'disable-gutenberg-blocks' ) ) ).hide();

	$( '#the-list' ).append( items.map( function( item ) {
		return item.$row;
	} ), $empty );

	// Filters.
	const $search = $( '#dgb-search' );
	const $status = $( '#dgb-status' );
	const $source = $( '#dgb-source' );
	const storageKey = 'dgb-filters-' + data.tab;

	items.map( function( item ) {
		return item.source;
	} ).filter( function( source, index, all ) {
		return source && index === all.indexOf( source );
	} ).sort( function( a, b ) {
		return a.localeCompare( b );
	} ).forEach( function( source ) {
		$source.append( $( '<option>' ).val( source ).text( source ) );
	} );

	function applyFilters() {
		const words = $search.val().toLowerCase().split( /\s+/ ).filter( Boolean );
		const status = $status.val();
		const source = $source.val();
		let visible = 0;

		items.forEach( function( item ) {
			const matches = words.every( function( word ) {
				return -1 !== item.text.indexOf( word );
			} ) &&
				( ! source || source === item.source ) &&
				( 'enabled' !== status || ! item.isDisabled ) &&
				( 'disabled' !== status || item.isDisabled ) &&
				( 'affected' !== status || ( item.disabledBlocks && item.disabledBlocks.length > 0 ) );

			item.$row.toggle( matches );

			if ( matches ) {
				visible++;
			} else {
				// Never let a bulk action change a row that can't be seen.
				item.$row.find( ':checkbox' ).prop( 'checked', false );
			}
		} );

		// The "select all" boxes no longer describe what is shown.
		$( '.wp-list-table' ).find( 'thead, tfoot' ).find( ':checkbox' ).prop( 'checked', false );

		$empty.toggle( 0 === visible );
		$( '#dgb-count' ).text(
			/* translators: 1: number shown, 2: total number. */
			sprintf( __( 'Showing %1$d of %2$d', 'disable-gutenberg-blocks' ), visible, items.length )
		);

		// Keep the filters when the page reloads after a change.
		try {
			window.sessionStorage.setItem( storageKey, JSON.stringify( { search: $search.val(), status: status, source: source } ) );
		} catch ( error ) {} // Storage can be turned off in the browser.
	}

	function restoreFilters() {
		try {
			const saved = JSON.parse( window.sessionStorage.getItem( storageKey ) ) || {};
			$search.val( saved.search || '' );
			$status.val( saved.status || '' );
			$source.val( saved.source || '' );
		} catch ( error ) {} // Start with no filters.

		// A saved choice may no longer exist.
		[ $status, $source ].forEach( function( $select ) {
			if ( null === $select.val() ) {
				$select.val( '' );
			}
		} );
	}

	restoreFilters();
	applyFilters();
	$search.on( 'input', applyFilters );
	$status.add( $source ).on( 'change', applyFilters );
} );
