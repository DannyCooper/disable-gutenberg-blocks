<?php
/**
 * The settings page, with a tab for blocks and a tab for patterns.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

// Get the list table class.
require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-list-table.php';

// Get the class that names where blocks and patterns come from.
require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-sources.php';

/**
 * Settings > Disable Blocks.
 */
class DGB_Admin_Page {

	/**
	 * Register the hooks.
	 */
	public function __construct() {

		// Register the submenu.
		add_action( 'load-settings_page_disable-blocks', array( $this, 'process_bulk_action' ) );
		add_action( 'admin_menu', array( $this, 'register_sub_menu' ), 50 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );

	}

	/**
	 * Get the current tab: 'blocks' or 'patterns'.
	 */
	private function get_tab() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks which tab to show.
		return isset( $_GET['tab'] ) && 'patterns' === $_GET['tab'] ? 'patterns' : 'blocks';

	}

	/**
	 * Get the address of a tab.
	 *
	 * @param string $tab Either 'blocks' or 'patterns'.
	 */
	private function get_tab_url( $tab ) {

		return admin_url( 'options-general.php?page=disable-blocks' . ( 'patterns' === $tab ? '&tab=patterns' : '' ) );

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

		$plugin       = Disable_Gutenberg_Blocks::instance();
		$is_patterns  = 'patterns' === $this->get_tab();
		$dependencies = array( 'jquery', 'wp-i18n' );

		wp_enqueue_style( 'dgb-admin', plugins_url( 'css/style.css', __FILE__ ), array(), DGB_VERSION );

		if ( ! $is_patterns ) {
			$this->enqueue_blocks();
			$dependencies = array_merge( $dependencies, array( 'wp-blocks', 'wp-element', 'wp-data', 'wp-components', 'wp-block-library' ) );
		}

		wp_enqueue_script( 'dgb-admin', plugins_url( 'js/admin.js', __FILE__ ), $dependencies, DGB_VERSION, true );
		wp_set_script_translations( 'dgb-admin', 'disable-gutenberg-blocks' );

		$items   = $is_patterns ? $plugin->patterns->get_all( $plugin->get_disabled_blocks() ) : $plugin->known_blocks->get_all();
		$sources = new DGB_Sources();

		$data = array(
			'tab'      => $this->get_tab(),
			'url'      => $this->get_tab_url( $this->get_tab() ),
			'items'    => $items,
			'sources'  => (object) $sources->get_labels( wp_list_pluck( $items, 'name' ) ),
			'disabled' => $is_patterns ? $plugin->patterns->get_disabled() : $plugin->get_disabled_blocks(),
			'nonce'    => wp_create_nonce( 'dgb_nonce' ),
		);
		wp_add_inline_script( 'dgb-admin', 'window.dgbAdmin = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';', 'before' );

	}

	/**
	 * Load the scripts that register blocks, so they can be listed.
	 */
	private function enqueue_blocks() {

		$block_categories = get_block_categories( new WP_Block_Editor_Context( array( 'name' => 'core/edit-post' ) ) );

		wp_add_inline_script(
			'wp-blocks',
			sprintf( 'wp.blocks.setCategories( %s );', wp_json_encode( $block_categories, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) ),
			'after'
		);

		// Some plugins expect the editor's scripts to be loaded already, without asking for them.
		wp_register_script( 'dgb-editor-scripts', false, array( 'wp-block-editor', 'wp-editor' ), DGB_VERSION, false );
		wp_enqueue_script( 'dgb-editor-scripts' );

		// Plugins load their block scripts on either of these hooks.
		do_action( 'enqueue_block_assets' );
		do_action( 'enqueue_block_editor_assets' );

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $block_type ) {
			// A block can register more than one editor script.
			foreach ( $block_type->editor_script_handles as $handle ) {
				wp_enqueue_script( $handle );
			}
		}

	}

	/**
	 * Add the page to the Settings menu.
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
	 * Print the page.
	 */
	public function submenu_page_callback() {

		$tab         = $this->get_tab();
		$is_patterns = 'patterns' === $tab;
		$tabs        = array(
			'blocks'   => __( 'Blocks', 'disable-gutenberg-blocks' ),
			'patterns' => __( 'Patterns', 'disable-gutenberg-blocks' ),
		);

		$table = new DGB_List_Table();
		$table->prepare_items();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Disable Gutenberg Blocks', 'disable-gutenberg-blocks' ); ?></h1>
			<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Blocks and patterns', 'disable-gutenberg-blocks' ); ?>">
				<?php foreach ( $tabs as $name => $label ) : ?>
					<a href="<?php echo esc_url( $this->get_tab_url( $name ) ); ?>" class="nav-tab<?php echo $name === $tab ? ' nav-tab-active' : ''; ?>"<?php echo $name === $tab ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php if ( $is_patterns ) : ?>
				<p><?php esc_html_e( 'Disabled patterns are no longer offered in the editor. Pages and theme templates that already use them are not affected. Patterns created on this site are not listed.', 'disable-gutenberg-blocks' ); ?></p>
				<?php $this->print_remote_setting(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Some plugins only load their blocks in certain editors. If a block is missing from this list, open the editor where it appears, wait a few seconds, then come back here.', 'disable-gutenberg-blocks' ); ?></p>
			<?php endif; ?>
			<div class="dgb-filters">
				<label for="dgb-search" class="screen-reader-text"><?php esc_html_e( 'Search', 'disable-gutenberg-blocks' ); ?></label>
				<input type="search" id="dgb-search" placeholder="<?php echo esc_attr( $is_patterns ? __( 'Search patterns', 'disable-gutenberg-blocks' ) : __( 'Search blocks', 'disable-gutenberg-blocks' ) ); ?>">
				<label for="dgb-status" class="screen-reader-text"><?php esc_html_e( 'Filter by status', 'disable-gutenberg-blocks' ); ?></label>
				<select id="dgb-status">
					<option value=""><?php esc_html_e( 'Enabled and disabled', 'disable-gutenberg-blocks' ); ?></option>
					<option value="enabled"><?php esc_html_e( 'Enabled', 'disable-gutenberg-blocks' ); ?></option>
					<option value="disabled"><?php esc_html_e( 'Disabled', 'disable-gutenberg-blocks' ); ?></option>
					<?php if ( $is_patterns ) : ?>
						<option value="affected"><?php esc_html_e( 'Contains disabled blocks', 'disable-gutenberg-blocks' ); ?></option>
					<?php endif; ?>
				</select>
				<label for="dgb-source" class="screen-reader-text"><?php esc_html_e( 'Filter by plugin or theme', 'disable-gutenberg-blocks' ); ?></label>
				<select id="dgb-source">
					<option value=""><?php esc_html_e( 'All plugins and themes', 'disable-gutenberg-blocks' ); ?></option>
				</select>
				<span id="dgb-count" role="status"></span>
			</div>
			<form method="post" action="<?php echo esc_url( $this->get_tab_url( $tab ) ); ?>">
				<?php $table->display(); ?>
			</form>
		</div>
		<?php

	}

	/**
	 * Print the switch for patterns from WordPress.org.
	 */
	private function print_remote_setting() {

		?>
		<form method="post" action="<?php echo esc_url( $this->get_tab_url( 'patterns' ) ); ?>" class="dgb-remote">
			<?php wp_nonce_field( 'dgb_remote_patterns' ); ?>
			<input type="hidden" name="dgb_save_remote" value="1">
			<label>
				<input type="checkbox" name="dgb_disable_remote" value="1" <?php checked( get_option( DGB_Patterns::REMOTE_OPTION ) ); ?>>
				<?php esc_html_e( 'Disable patterns from the WordPress.org library. These are not listed below.', 'disable-gutenberg-blocks' ); ?>
			</label>
			<?php submit_button( __( 'Save', 'disable-gutenberg-blocks' ), 'secondary', 'submit', false ); ?>
		</form>
		<?php

	}

	/**
	 * Handle the row links, the bulk actions and the WordPress.org switch.
	 */
	public function process_bulk_action() {

		// Row links.
		$action = isset( $_GET['action'] ) ? sanitize_key( $_GET['action'] ) : '';

		if ( in_array( $action, array( 'enable', 'disable' ), true ) ) {

			check_admin_referer( 'dgb_nonce' );

			$item = isset( $_GET['item'] ) ? sanitize_text_field( wp_unslash( $_GET['item'] ) ) : '';
			$this->update( $action, array( $item ) );
			$this->redirect();

		}

		// Patterns from WordPress.org.
		if ( isset( $_POST['dgb_save_remote'] ) ) {

			check_admin_referer( 'dgb_remote_patterns' );

			update_option( DGB_Patterns::REMOTE_OPTION, isset( $_POST['dgb_disable_remote'] ) ? 1 : 0 );
			$this->redirect();

		}

		// Bulk actions, from the menu above or below the table.
		foreach ( array( 'action', 'action2' ) as $field ) {

			$action = isset( $_POST[ $field ] ) ? sanitize_key( $_POST[ $field ] ) : '';

			if ( in_array( $action, array( 'bulk-enable', 'bulk-disable' ), true ) ) {

				check_admin_referer( 'bulk-blocks' );

				$items = isset( $_POST['bulk-change'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['bulk-change'] ) ) : array();
				$this->update( str_replace( 'bulk-', '', $action ), $items );
				$this->redirect();

			}
		}

	}

	/**
	 * Return to the current tab.
	 */
	private function redirect() {

		wp_safe_redirect( $this->get_tab_url( $this->get_tab() ) );
		exit();

	}

	/**
	 * Enable or disable blocks or patterns, depending on the current tab.
	 *
	 * @param string $action Either 'enable' or 'disable'.
	 * @param array  $items  Names of the blocks or patterns to change.
	 */
	private function update( $action, $items ) {

		$option  = 'patterns' === $this->get_tab() ? DGB_Patterns::OPTION : 'dgb_disabled_blocks';
		$current = (array) get_option( $option, array() );
		$items   = array_filter( $items );

		if ( 'enable' === $action ) {
			$current = array_diff( $current, $items );
		} else {
			// The paragraph is the editor's default block, which it can't work without.
			$current = array_diff( array_unique( array_merge( $current, $items ) ), array( 'core/paragraph' ) );
		}

		update_option( $option, array_values( $current ) );

	}

}

new DGB_Admin_Page();
