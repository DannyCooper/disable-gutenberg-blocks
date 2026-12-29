=== Disable Gutenberg Blocks - Block Manager ===
Contributors: DannyCooper, editorblocks
Tags: gutenberg, blocks, disable blocks, disable gutenberg blocks, manage blocks
Requires at least: 6.1
Tested up to: 7.2
License: GPLv2 or later
Stable tag: 1.1.0

Remove unwanted blocks from the Gutenberg Block Inserter.

== Description ==

The Gutenberg Block inserter can quickly become cluttered. There are currently over 200 free blocks available, in addition to the 34 core blocks. This plugin allows you to disable the blocks you or your clients don't need.

## TODO

* Add search function to the block list.
* Add 'enabled/disabled' filter to block list.
* Add 'Block Author' filter to block list.

## Missing Blocks

If you find a block you can't disable using this plugin, please create a [support thread](https://wordpress.org/support/plugin/disable-gutenberg-blocks).

## Supports

* Core Blocks
* [Advanced Gutenberg Blocks](https://wordpress.org/plugins/advanced-gutenberg-blocks/)
* [Atomic blocks](https://wordpress.org/plugins/atomic-blocks)
* [Block Gallery](https://wordpress.org/plugins/block-gallery/)
* [Bokez](https://wordpress.org/plugins/bokez-awesome-gutenberg-blocks/)
* [Caxton](https://wordpress.org/plugins/caxton/)
* [CoBlocks](https://wordpress.org/plugins/coblocks/)
* [Editor Blocks](https://wordpress.org/plugins/editor-blocks/)
* [Jetpack Blocks](https://wordpress.org/plugins/jetpack/)
* [GhostKit](https://wordpress.org/plugins/ghostkit/)
* [Kadence Blocks](https://wordpress.org/plugins/kadence-blocks/)
* [Secure Blocks](https://wordpress.org/plugins/secure-blocks-for-gutenberg/)
* [StagBlocks](https://wordpress.org/plugins/stag-blocks/)
* [Stackable Ultimate Gutenberg Blocks](https://wordpress.org/plugins/stackable-ultimate-gutenberg-blocks/)
* [Otter Blocks](https://wordpress.org/plugins/otter-blocks)
* [Orbit Fox by ThemeIsle](https://wordpress.org/plugins/themeisle-companion/)
* [WooCommerce Product Block](https://wordpress.org/plugins/woo-gutenberg-products-block/)
* [WPForms Blocks](https://wordpress.org/plugins/wpforms-lite/)
* [Recipe Card Blocks by WPZOOM](https://wordpress.org/plugins/recipe-card-blocks-by-wpzoom/)
* [Yoast Blocks](https://wordpress.org/plugins/wordpress-seo)

== Installation ==
Upload 'Disable Gutenberg Blocks', activate it, and you're done!

Navigate to wp-admin -> Settings -> Disable Blocks to use the plugin.

== Screenshots ==

1. Block Inserter with all Blocks disabled.
2. Disable Gutenberg Blocks list.

== Changelog ==

= 1.1.0 =

* Compatible with WordPress 7.2. Requires WordPress 6.1 or later.
* Disabled blocks are now hidden in the site editor and widgets screen, not just the post editor.
* Content that already uses a disabled block now stays editable, instead of showing as unsupported. New ones still can't be added by inserting, pasting, duplicating or typing a shortcut such as ##.
* Fix enabling a block that was already enabled clearing the whole list of disabled blocks.
* Fix some blocks missing from the settings page, so they couldn't be disabled: those loaded with the enqueue_block_assets hook, and those with more than one editor script.
* List blocks that plugins only load in certain editors, such as those from The Events Calendar, once an administrator has opened that editor.
* Fix a JavaScript error in the site editor.
* Show that the Paragraph block can't be disabled, as WordPress needs it.
* Add a security check to bulk actions.

= 1.0.9 =

* Compatibility check.

= 1.0.8 =

* Fix console error when block plugins are deactivated

= 1.0.7 =

* Improve Spacing Consistency

= 1.0.6 =

* Fix localization issues

= 1.0.5 =

* Fix issue with blocks registered using register_block_type()

= 1.0.4 =

* Further compatibility fixes

= 1.0.3 =
* Add compatibility for 5.0RC

= 1.0.2 =

* readme updates.

= 1.0.1 =

* Initial release
