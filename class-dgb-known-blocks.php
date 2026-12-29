<?php
/**
 * Keep track of blocks the settings page can't find by itself.
 *
 * Some plugins only load their blocks on certain screens, such as when editing an
 * event. Whenever an administrator opens a block editor, the blocks found there are
 * remembered so the settings page can list them.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

/**
 * Remembers the blocks seen in the block editors.
 */
class DGB_Known_Blocks {

	const OPTION = 'dgb_known_blocks';

	/**
	 * The most blocks to remember.
	 */
	const LIMIT = 2000;

	/**
	 * Register the hooks.
	 */
	public function __construct() {

		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue' ) );
		add_action( 'wp_ajax_dgb_remember_blocks', array( $this, 'remember' ) );

		// Forget blocks that may have gone. Which blocks are disabled is stored separately.
		add_action( 'deactivated_plugin', array( $this, 'forget' ) );
		add_action( 'switch_theme', array( $this, 'forget' ) );

	}

	/**
	 * Load the script that reports the blocks in the current editor.
	 */
	public function enqueue() {

		// The settings page runs this hook too, but it isn't an editor.
		if ( ! current_user_can( 'activate_plugins' ) || did_action( 'load-settings_page_disable-blocks' ) ) {
			return;
		}

		wp_enqueue_script( 'dgb-remember-blocks', plugins_url( 'js/remember-blocks.js', __FILE__ ), array( 'wp-blocks' ), DGB_VERSION, true );
		wp_localize_script(
			'dgb-remember-blocks',
			'dgb_remember',
			array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'dgb_remember_blocks' ),
				'known' => array_keys( $this->get_remembered() ),
			)
		);

	}

	/**
	 * Save the blocks reported by an editor.
	 */
	public function remember() {

		check_ajax_referer( 'dgb_remember_blocks' );

		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( null, 403 );
		}

		$known  = $this->get_remembered();
		$blocks = isset( $_POST['blocks'] ) ? json_decode( wp_unslash( $_POST['blocks'] ), true ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each value is checked below.

		foreach ( is_array( $blocks ) ? $blocks : array() as $block ) {

			if ( count( $known ) >= self::LIMIT ) {
				break;
			}

			if ( ! is_array( $block ) || ! isset( $block['name'] ) || ! is_string( $block['name'] ) || ! preg_match( '#^[a-z0-9-]+/[a-z0-9-]+$#', $block['name'] ) ) {
				continue;
			}

			$details = array( 'name' => $block['name'] );
			foreach ( array( 'title', 'description', 'category' ) as $key ) {
				$details[ $key ] = isset( $block[ $key ] ) && is_string( $block[ $key ] ) ? sanitize_text_field( $block[ $key ] ) : '';
			}
			$known[ $block['name'] ] = $details;

		}

		update_option( self::OPTION, $known, false );
		wp_send_json_success();

	}

	/**
	 * Forget all remembered blocks.
	 */
	public function forget() {

		delete_option( self::OPTION );

	}

	/**
	 * Get the remembered blocks, keyed by name.
	 */
	public function get_remembered() {

		$blocks = get_option( self::OPTION, array() );
		return is_array( $blocks ) ? $blocks : array();

	}

	/**
	 * Get every block known on the server: remembered, registered in PHP or disabled.
	 */
	public function get_all() {

		$blocks = $this->get_remembered();

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			if ( ! isset( $blocks[ $name ] ) ) {
				$blocks[ $name ] = array(
					'name'        => $name,
					'title'       => (string) $block_type->title,
					'description' => (string) $block_type->description,
					'category'    => (string) $block_type->category,
				);
			}
		}

		// Always list disabled blocks, so they can be enabled again.
		foreach ( Disable_Gutenberg_Blocks::instance()->get_disabled_blocks() as $name ) {
			if ( is_string( $name ) && '' !== $name && ! isset( $blocks[ $name ] ) ) {
				$blocks[ $name ] = array( 'name' => $name );
			}
		}

		return array_values( $blocks );

	}

}
