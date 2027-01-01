<?php
/**
 * Find the plugin or theme that blocks and patterns come from.
 *
 * Names start with a code such as 'tribe' in 'tribe/event-datetime'. Plugins can use
 * any code, or more than one, so this finds the plugin or theme name to show instead.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

/**
 * Turns the first part of block and pattern names into plugin and theme names.
 */
class DGB_Sources {

	/**
	 * Names of the active plugins, keyed by folder.
	 *
	 * @var array
	 */
	private $plugins = array();

	/**
	 * Names of the active theme and its parent, keyed by folder.
	 *
	 * @var array
	 */
	private $themes = array();

	/**
	 * Plugin and theme names found from registered blocks, keyed by prefix.
	 *
	 * @var array
	 */
	private $found = array();

	/**
	 * Load the names.
	 */
	public function __construct() {

		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		foreach ( get_plugins() as $file => $plugin ) {
			if ( is_plugin_active( $file ) ) {
				$folder                   = false === strpos( $file, '/' ) ? basename( $file, '.php' ) : dirname( $file );
				$this->plugins[ $folder ] = wp_strip_all_tags( $plugin['Name'] );
			}
		}

		foreach ( array( get_template(), get_stylesheet() ) as $folder ) {
			$this->themes[ $folder ] = wp_strip_all_tags( wp_get_theme( $folder )->get( 'Name' ) );
		}

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			$prefix = self::get_prefix( $name );
			if ( ! isset( $this->found[ $prefix ] ) ) {
				$source = $this->get_from_callback( $block_type->render_callback );
				$source = $source ? $source : $this->get_from_assets( $block_type );
				if ( $source ) {
					$this->found[ $prefix ] = $source;
				}
			}
		}

	}

	/**
	 * Get the names to show for a list of blocks or patterns, keyed by prefix.
	 *
	 * @param array $names Names of blocks or patterns.
	 */
	public function get_labels( $names ) {

		$labels = array();
		foreach ( array_unique( array_map( array( __CLASS__, 'get_prefix' ), $names ) ) as $prefix ) {
			$labels[ $prefix ] = $this->get_label( $prefix );
		}

		return $labels;

	}

	/**
	 * Get the first part of a block or pattern name.
	 *
	 * @param string $name Name of a block or pattern.
	 */
	private static function get_prefix( $name ) {

		return explode( '/', $name )[0];

	}

	/**
	 * Get the name to show for a prefix.
	 *
	 * @param string $prefix First part of a block or pattern name.
	 */
	private function get_label( $prefix ) {

		if ( 'core' === $prefix ) {
			return 'WordPress';
		}

		foreach ( array( $this->themes, $this->found, $this->plugins ) as $names ) {
			if ( ! empty( $names[ $prefix ] ) ) {
				return $names[ $prefix ];
			}
		}

		// Such as 'woocommerce-blocks', from the plugin in the 'woocommerce' folder.
		$match = '';
		foreach ( array_keys( $this->plugins ) as $folder ) {
			if ( 0 === strpos( $prefix, $folder . '-' ) && strlen( $folder ) > strlen( $match ) ) {
				$match = $folder;
			}
		}

		if ( '' !== $match ) {
			return $this->plugins[ $match ];
		}

		// Nothing matched, so make the prefix itself easier to read.
		return ucwords( trim( str_replace( array( '-', '_' ), ' ', $prefix ) ) );

	}

	/**
	 * Find the plugin or theme containing the code that displays a block.
	 *
	 * @param callable|null $callback The block's render callback.
	 */
	private function get_from_callback( $callback ) {

		if ( ! is_callable( $callback ) ) {
			return '';
		}

		try {
			if ( is_string( $callback ) && false !== strpos( $callback, '::' ) ) {
				$callback = explode( '::', $callback );
			}
			if ( is_array( $callback ) ) {
				$reflection = new ReflectionMethod( $callback[0], $callback[1] );
			} elseif ( is_object( $callback ) && ! $callback instanceof Closure ) {
				$reflection = new ReflectionMethod( $callback, '__invoke' );
			} else {
				$reflection = new ReflectionFunction( $callback );
			}
		} catch ( ReflectionException $exception ) {
			return '';
		}

		$file = wp_normalize_path( (string) $reflection->getFileName() );

		foreach ( $this->themes as $folder => $name ) {
			if ( 0 === strpos( $file, wp_normalize_path( get_theme_root( $folder ) . '/' . $folder . '/' ) ) ) {
				return $name;
			}
		}

		// Gives the path inside the plugins folder, or the full path for any other file.
		$folder = self::get_prefix( plugin_basename( $file ) );
		return isset( $this->plugins[ $folder ] ) ? $this->plugins[ $folder ] : '';

	}

	/**
	 * Find the plugin or theme containing a block's scripts or styles.
	 *
	 * @param WP_Block_Type $block_type The block type.
	 */
	private function get_from_assets( $block_type ) {

		$assets = array(
			array( wp_scripts(), array_merge( $block_type->editor_script_handles, $block_type->script_handles, $block_type->view_script_handles ) ),
			array( wp_styles(), array_merge( $block_type->editor_style_handles, $block_type->style_handles ) ),
		);

		foreach ( $assets as list( $registry, $handles ) ) {
			foreach ( $handles as $handle ) {
				$url = isset( $registry->registered[ $handle ] ) ? (string) $registry->registered[ $handle ]->src : '';

				foreach ( $this->themes as $folder => $name ) {
					if ( false !== strpos( $url, '/themes/' . $folder . '/' ) ) {
						return $name;
					}
				}
				foreach ( $this->plugins as $folder => $name ) {
					if ( false !== strpos( $url, '/' . basename( WP_PLUGIN_DIR ) . '/' . $folder . '/' ) ) {
						return $name;
					}
				}
			}
		}

		return '';

	}

}
