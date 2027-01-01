<?php
/**
 * Hide disabled patterns from the block editors.
 *
 * Patterns are only hidden in the copy WordPress sends to the editors. They stay
 * registered, as block themes use patterns to build their templates.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

/**
 * Hides patterns and lists them for the settings page.
 */
class DGB_Patterns {

	const OPTION        = 'dgb_disabled_patterns';
	const REMOTE_OPTION = 'dgb_disable_remote_patterns';

	/**
	 * Register the hooks.
	 */
	public function __construct() {

		add_filter( 'rest_request_after_callbacks', array( $this, 'filter_response' ), 10, 3 );
		add_filter( 'block_editor_settings_all', array( $this, 'filter_settings' ), 100 );
		add_filter( 'should_load_remote_block_patterns', array( $this, 'filter_remote' ), 100 );

	}

	/**
	 * Get the names of all disabled patterns.
	 */
	public function get_disabled() {

		return array_values( array_filter( (array) get_option( self::OPTION, array() ), 'is_string' ) );

	}

	/**
	 * Hide disabled patterns in the list the editors load.
	 *
	 * @param WP_REST_Response|WP_Error|mixed $response Response for the request.
	 * @param array                           $handler  Route handler.
	 * @param WP_REST_Request                 $request  The request.
	 */
	public function filter_response( $response, $handler, $request ) {

		if ( $response instanceof WP_REST_Response && '/wp/v2/block-patterns/patterns' === $request->get_route() && is_array( $response->get_data() ) ) {
			$response->set_data( $this->hide( $response->get_data() ) );
		}

		return $response;

	}

	/**
	 * Hide disabled patterns in the editor settings, used for patterns registered late.
	 *
	 * @param array $settings Editor settings.
	 */
	public function filter_settings( $settings ) {

		foreach ( array( '__experimentalAdditionalBlockPatterns', '__experimentalBlockPatterns' ) as $key ) {
			if ( ! empty( $settings[ $key ] ) && is_array( $settings[ $key ] ) ) {
				$settings[ $key ] = $this->hide( $settings[ $key ] );
			}
		}

		return $settings;

	}

	/**
	 * Stop patterns from WordPress.org being offered, if they're turned off.
	 *
	 * @param bool $load Whether to load them.
	 */
	public function filter_remote( $load ) {

		return get_option( self::REMOTE_OPTION ) ? false : $load;

	}

	/**
	 * Hide the disabled patterns in a list sent to an editor.
	 *
	 * @param array $patterns List of patterns.
	 */
	private function hide( $patterns ) {

		$disabled = $this->get_disabled();

		foreach ( $patterns as $index => $pattern ) {
			if ( isset( $pattern['name'] ) && in_array( $pattern['name'], $disabled, true ) ) {
				$patterns[ $index ]['inserter'] = false;

				// The site editor suggests patterns for templates by these, even if they're hidden from the inserter.
				unset(
					$patterns[ $index ]['blockTypes'],
					$patterns[ $index ]['block_types'],
					$patterns[ $index ]['templateTypes'],
					$patterns[ $index ]['template_types']
				);
			}
		}

		return $patterns;

	}

	/**
	 * Get the patterns to list on the settings page.
	 *
	 * Patterns from inactive themes and plugins are not listed, but stay disabled
	 * if the theme or plugin is used again.
	 *
	 * @param array $disabled_blocks Names of the disabled blocks.
	 */
	public function get_all( $disabled_blocks ) {

		$categories = array();
		foreach ( WP_Block_Pattern_Categories_Registry::get_instance()->get_all_registered() as $category ) {
			$categories[ $category['name'] ] = $category['label'];
		}

		$block_titles = array();
		foreach ( Disable_Gutenberg_Blocks::instance()->known_blocks->get_all() as $block ) {
			$block_titles[ $block['name'] ] = empty( $block['title'] ) ? $block['name'] : $block['title'];
		}

		$patterns = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {

			// Themes and plugins hide some patterns themselves, so there is nothing to disable.
			if ( isset( $pattern['inserter'] ) && ! $pattern['inserter'] ) {
				continue;
			}

			$labels = array();
			foreach ( isset( $pattern['categories'] ) ? (array) $pattern['categories'] : array() as $name ) {
				$labels[] = isset( $categories[ $name ] ) ? $categories[ $name ] : $name;
			}

			$blocks = parse_blocks( $pattern['content'] );
			if ( function_exists( 'resolve_pattern_blocks' ) ) { // WordPress 6.6.
				$blocks = resolve_pattern_blocks( $blocks );
			}

			$contains = array();
			foreach ( array_intersect( $disabled_blocks, $this->get_block_names( $blocks ) ) as $name ) {
				$contains[] = isset( $block_titles[ $name ] ) ? $block_titles[ $name ] : $name;
			}

			$patterns[] = array(
				'name'           => $pattern['name'],
				'title'          => $pattern['title'],
				'description'    => isset( $pattern['description'] ) ? (string) $pattern['description'] : '',
				'category'       => implode( ', ', $labels ),
				'disabledBlocks' => $contains,
			);

		}

		return $patterns;

	}

	/**
	 * Get the names of all blocks in a list, including blocks inside other blocks.
	 *
	 * @param array $blocks Parsed blocks.
	 */
	private function get_block_names( $blocks ) {

		$names = array();
		foreach ( $blocks as $block ) {
			$names[] = $block['blockName'];
			$names   = array_merge( $names, $this->get_block_names( $block['innerBlocks'] ) );
		}

		return array_unique( array_filter( $names ) );

	}

}
