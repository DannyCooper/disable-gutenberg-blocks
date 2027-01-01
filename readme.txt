=== Disable Gutenberg Blocks - Block Manager ===
Contributors: DannyCooper, editorblocks
Tags: gutenberg, blocks, patterns, disable blocks, block manager
Requires at least: 6.1
Tested up to: 7.2
License: GPLv2 or later
Stable tag: 1.2.0

Remove unwanted blocks and patterns from the block editor, for everyone on your site.

== Description ==

The block inserter can quickly become cluttered, and every plugin you add can make it longer. This plugin lets you disable the blocks and patterns you or your clients don't need.

Your choices apply to everyone on the site, in the post editor, site editor and widgets screen.

= Blocks =

* Disabled blocks can't be added by inserting, pasting, duplicating or typing a shortcut.
* Content that already uses a disabled block keeps working and can still be edited.
* Works with WordPress's own blocks and blocks from plugins and themes.

= Patterns =

* Disable patterns from your theme, your plugins and WordPress.
* Turn off patterns from the WordPress.org library with one setting.
* See which patterns contain a block you have disabled.
* Pages and theme templates that already use a disabled pattern are not affected.

Both lists can be searched and filtered, and changed in bulk.

= Is a block missing from the list? =

Some plugins only load their blocks in certain editors. Open the editor where the block appears, wait a few seconds, then go back to the settings page.

If it's still missing, please create a [support thread](https://wordpress.org/support/plugin/disable-gutenberg-blocks).

== Installation ==
Upload 'Disable Gutenberg Blocks', activate it, and you're done!

Navigate to wp-admin -> Settings -> Disable Blocks to use the plugin.

== Screenshots ==

1. Block Inserter with all Blocks disabled.
2. Disable Gutenberg Blocks list.

== Changelog ==

= 1.2.0 =

* New: disable block patterns, on their own tab.
* New: turn off patterns from the WordPress.org library.
* New: search the list, and filter it by status or by where the block or pattern comes from.
* Show which blocks are disabled in words, not only by fading them.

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
