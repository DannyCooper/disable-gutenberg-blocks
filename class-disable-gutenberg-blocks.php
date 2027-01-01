<?php
/**
 * Disable Gutenberg Blocks - Block Manager
 *
 * Plugin Name: Disable Gutenberg Blocks & Patterns - Block Manager
 * Plugin URI:  https://wordpress.org/plugins/disable-gutenberg-blocks/
 * Description: Remove unwanted blocks and patterns from the block editor.
 * Version:     1.2.0
 * Requires at least: 6.1
 * Author:      Danny Cooper
 * Author URI:  https://editorblockswp.com
 * Text Domain: disable-gutenberg-blocks
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Domain Path: /languages
 *
 * @package   disable-gutenberg-blocks
 * @copyright Copyright (c) 2018, Danny Cooper
 * @license   http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DGB_VERSION', '1.2.0' );
define( 'DGB_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Main Disable_Gutenberg_Blocks Class.
 */
class Disable_Gutenberg_Blocks {

	/**
	 * Array of blocks.
	 *
	 * @var Disable_Gutenberg_Blocks The one instance.
	 */
	private static $instance = null;

	/**
	 * Blocks the settings page can't find by itself.
	 *
	 * @var DGB_Known_Blocks
	 */
	public $known_blocks;

	/**
	 * Hides and lists patterns.
	 *
	 * @var DGB_Patterns
	 */
	public $patterns;

	/**
	 * The object is created from within the class itself
	 * only if the class has no instance.
	 */
	public static function instance() {

		if ( null === self::$instance ) {
			self::$instance = new Disable_Gutenberg_Blocks();
		}

		return self::$instance;

	}

	/**
	 * Initialize plugin.
	 */
	private function __construct() {

		require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-known-blocks.php';
		$this->known_blocks = new DGB_Known_Blocks();

		require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-patterns.php';
		$this->patterns = new DGB_Patterns();

		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue' ) );
		require_once DGB_PLUGIN_DIR_PATH . 'class-dgb-admin-page.php';
		add_filter( 'plugin_action_links_' . plugin_basename( DGB_PLUGIN_DIR_PATH . 'class-disable-gutenberg-blocks.php' ), array( $this, 'links' ) );

	}

	/**
	 * Hide the disabled blocks from the inserter.
	 *
	 * Runs in every block editor: posts, site editor, widgets and customizer.
	 */
	public function enqueue() {

		$script  = 'window.dgbDisabledBlocks = ' . wp_json_encode( $this->get_disabled_blocks(), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ";\n";
		$script .= file_get_contents( DGB_PLUGIN_DIR_PATH . 'js/scripts.js' );

		// Attached to wp-blocks so it runs before any block is registered.
		wp_add_inline_script( 'wp-blocks', $script, 'after' );

	}

	/**
	 * Get the names of all disabled blocks.
	 */
	public function get_disabled_blocks() {

		return array_values( (array) get_option( 'dgb_disabled_blocks', array() ) );

	}

	/**
	 * Add custom links to plugin settings page.
	 *
	 * @param array $links Current links array.
	 */
	public function links( $links ) {

		$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=disable-blocks' ) ) . '">' . esc_html__( 'Disable Blocks', 'disable-gutenberg-blocks' ) . '</a>';
		array_push( $links, $settings_link );
		return $links;

	}

}

/**
 * The main function for that returns Disable_Gutenberg_Blocks.
 */
function DGB() {

	Disable_Gutenberg_Blocks::instance();

}

add_action( 'plugins_loaded', 'DGB', 100 );
