<?php
/**
 * Extend the core List Table class.
 *
 * @package    disable-gutenberg-blocks
 * @copyright  Copyright (c) 2018, Danny Cooper
 * @license    http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Extend the core list table class.
 *
 * Shared by the blocks and patterns tabs. Only the table frame is printed here. Many
 * blocks are registered in JavaScript alone, so js/admin.js adds the rows in the browser.
 */
class DGB_List_Table extends WP_List_Table {

	/**
	 * Set up the table.
	 */
	public function __construct() {

		parent::__construct(
			array(
				'singular' => 'block',
				'plural'   => 'blocks', // Not translated: the bulk action nonce is built from it.
				'ajax'     => false,
			)
		);

	}

	/**
	 * Always show the bulk actions, as the rows are added later.
	 */
	public function has_items() {

		return true;

	}

	/**
	 * Print no rows, as js/admin.js adds them.
	 */
	public function display_rows() {}

	/**
	 * [get_columns description]
	 */
	public function get_columns() {

		$columns = array(
			'cb'          => '<input type="checkbox" />',
			'name'        => __( 'Name', 'disable-gutenberg-blocks' ),
			'id'          => __( 'ID', 'disable-gutenberg-blocks' ),
			'description' => __( 'Description', 'disable-gutenberg-blocks' ),
			'category'    => __( 'Category', 'disable-gutenberg-blocks' ),
		);
		return $columns;

	}

	/**
	 * [prepare_items description]
	 */
	public function prepare_items() {

		$columns               = $this->get_columns();
		$hidden                = array();
		$sortable              = array();
		$this->_column_headers = array( $columns, $hidden, $sortable );
		$this->items           = array();

	}

	/**
	 * Returns an associative array containing the bulk action
	 */
	public function get_bulk_actions() {

		$actions = array(
			'bulk-enable'  => esc_html__( 'Enable', 'disable-gutenberg-blocks' ),
			'bulk-disable' => esc_html__( 'Disable', 'disable-gutenberg-blocks' ),
		);

		return $actions;

	}

}
