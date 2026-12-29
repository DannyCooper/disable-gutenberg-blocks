<?php
/**
 * Extend the core List Table class.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

// Get the list table class.
require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-list-table.php';

/**
 * [DGB_ADMIN_MENU description]
 */
class DGB_Admin_Page {

	/**
	 * Autoload method
	 */
	public function __construct() {

		// Register the submenu.
		add_action( 'load-settings_page_disable-blocks', array( $this, 'process_bulk_action' ) );
		add_action( 'admin_menu', array( $this, 'register_sub_menu' ), 50 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );

	}

	/**
	 * Enqueue the scripts and styles.
	 *
	 * @param string $hook The current page ID.
	 */
	public function enqueue( $hook ) {

		if ( 'settings_page_disable-blocks' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'dgb-admin', plugins_url( 'css/style.css', __FILE__ ), array(), DGB_VERSION );

		$block_categories = get_block_categories( new WP_Block_Editor_Context( array( 'name' => 'core/edit-post' ) ) );

		wp_add_inline_script(
			'wp-blocks',
			sprintf( 'wp.blocks.setCategories( %s );', wp_json_encode( $block_categories, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) ),
			'after'
		);

		// Plugins load their block scripts on either of these hooks.
		do_action( 'enqueue_block_assets' );
		do_action( 'enqueue_block_editor_assets' );

		$local_arr = array(
			'disabledBlocks' => array_values( (array) get_option( 'dgb_disabled_blocks', array() ) ),
			'knownBlocks'    => Disable_Gutenberg_Blocks::instance()->known_blocks->get_all(),
			'nonce'          => wp_create_nonce( 'dgb_nonce' ),
		);

		$block_registry = WP_Block_Type_Registry::get_instance();
		foreach ( $block_registry->get_all_registered() as $block_name => $block_type ) {
			// A block can register more than one editor script.
			foreach ( $block_type->editor_script_handles as $handle ) {
				wp_enqueue_script( $handle );
			}
		}

		wp_enqueue_script( 'dgb-admin', plugins_url( 'js/admin.js', __FILE__ ), array( 'jquery', 'wp-blocks', 'wp-element', 'wp-data', 'wp-components', 'wp-block-library' ), DGB_VERSION, true );
		wp_localize_script( 'dgb-admin', 'dgb_object', $local_arr );
		wp_localize_script(
			'dgb-admin',
			'dgb_strings',
			array(
				'enable'      => __( 'Enable', 'disable-gutenberg-blocks' ),
				'disable'     => __( 'Disable', 'disable-gutenberg-blocks' ),
				'required'    => __( 'Always enabled: WordPress needs this block.', 'disable-gutenberg-blocks' ),
				'name'        => __( 'Name', 'disable-gutenberg-blocks' ),
				'id'          => __( 'ID', 'disable-gutenberg-blocks' ),
				'description' => __( 'Description', 'disable-gutenberg-blocks' ),
				'category'    => __( 'Category', 'disable-gutenberg-blocks' ),
			)
		);

	}

	/**
	 * [disable_gutenberg_blocks_add_menu description]
	 */
	public function register_sub_menu() {

		add_submenu_page(
			'options-general.php',
			esc_html__( 'Disable Blocks', 'disable-gutenberg-blocks' ),
			esc_html__( 'Disable Blocks', 'disable-gutenberg-blocks' ),
			'activate_plugins',
			'disable-blocks',
			array( $this, 'submenu_page_callback' )
		);

	}

	/**
	 * [admin description]
	 */
	public function submenu_page_callback() {

		$table = new DGB_List_Table();
		$table->prepare_items();
		?>
		<div class="wrap">
			<h2><?php esc_html_e( 'Disable Gutenberg Blocks', 'disable-gutenberg-blocks' ); ?></h2>
			<p><?php printf( __( 'You currently have %s blocks installed.', 'disable-gutenberg-blocks' ), '<span class="block-count"></span>' ); ?></p>
			<p><?php esc_html_e( 'Some plugins only load their blocks in certain editors. If a block is missing from this list, open the editor where it appears, wait a few seconds, then come back here.', 'disable-gutenberg-blocks' ); ?></p>
			<div id="poststuff">
				<div id="post-body" class="metabox-holder columns-2">
					<div id="post-body-content">
						<div class="meta-box-sortables ui-sortable">
							<form method="post">
								<?php $table->display(); ?>
							</form>
							</div>
						</div>
					</div>
					<br class="clear">
				</div>
			</div>
			<?php

	}

	/**
	 * Handle the row links and the bulk actions.
	 */
	public function process_bulk_action() {

		// Row links.
		$action = isset( $_GET['action'] ) ? sanitize_key( $_GET['action'] ) : '';

		if ( in_array( $action, array( 'enable', 'disable' ), true ) ) {

			check_admin_referer( 'dgb_nonce' );

			$block = isset( $_GET['block'] ) ? sanitize_text_field( wp_unslash( $_GET['block'] ) ) : '';
			$this->update_blocks( $action, array( $block ) );

		}

		// Bulk actions, from the menu above or below the table.
		foreach ( array( 'action', 'action2' ) as $field ) {

			$action = isset( $_POST[ $field ] ) ? sanitize_key( $_POST[ $field ] ) : '';

			if ( in_array( $action, array( 'bulk-enable', 'bulk-disable' ), true ) ) {

				check_admin_referer( 'bulk-blocks' );

				$blocks = isset( $_POST['bulk-change'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['bulk-change'] ) ) : array();
				$this->update_blocks( str_replace( 'bulk-', '', $action ), $blocks );

			}
		}

	}

	/**
	 * Enable or disable blocks, then return to the settings page.
	 *
	 * @param string $action Either 'enable' or 'disable'.
	 * @param array  $blocks Names of the blocks to change.
	 */
	private function update_blocks( $action, $blocks ) {

		foreach ( array_filter( $blocks ) as $block ) {
			if ( 'enable' === $action ) {
				$this->enable_block( $block );
			} else {
				$this->disable_block( $block );
			}
		}

		wp_safe_redirect( admin_url( 'options-general.php?page=disable-blocks' ) );
		exit();

	}

	/**
	 * [disable_block description]
	 *
	 * @param string $name Name of block to disable.
	 */
	public function disable_block( $name ) {

		// The editor's default block, which it can't work without.
		if ( 'core/paragraph' === $name ) {
			return;
		}

		$blocks = (array) get_option( 'dgb_disabled_blocks', array() );
		if ( ! in_array( $name, $blocks, true ) ) {
			$blocks[] = $name;
		}
		update_option( 'dgb_disabled_blocks', $blocks );

	}

	/**
	 * [disable_block description]
	 *
	 * @param string $name Name of block to enable.
	 */
	public function enable_block( $name ) {

		$blocks = (array) get_option( 'dgb_disabled_blocks', array() );
		update_option( 'dgb_disabled_blocks', array_values( array_diff( $blocks, array( $name ) ) ) );

	}

}

new DGB_Admin_Page();
