=== Disable Gutenberg Blocks & Patterns - Block Manager ===
Contributors: DannyCooper, editorblocks
Tags: gutenberg, block editor, blocks, patterns, disable blocks
Requires at least: 6.1
Tested up to: 7.2
License: GPLv2 or later
Stable tag: 1.2.0

Hide the blocks and patterns you don't need, and give everyone on your site a simpler block editor.

== Description ==

**Hundreds of blocks. You probably use a dozen.**

Every plugin you install can add more blocks to the editor. WooCommerce alone adds more than 170. The ones you need get harder to find, and it's easy for clients and writers to pick the wrong one.

Disable Gutenberg Blocks lets you choose which blocks and patterns are available. Turn off the rest in a few clicks, for everyone on your site.

= Why use it? =

* **Find blocks faster.** A shorter list means less scrolling and searching.
* **Hand over simpler sites.** Clients only see the blocks you want them to use.
* **Keep designs consistent.** Stop off-brand blocks and patterns being added to new content.
* **Change your mind at any time.** Existing content isn't changed, and you can turn anything back on.

= Disable blocks =

* Turn off WordPress's own blocks, and blocks from your plugins and theme.
* Works in the post editor, site editor and widgets screen.
* Disabled blocks can't be inserted, pasted, duplicated or added with a typing shortcut.
* Content that already uses a disabled block still works, and can still be edited.

= Disable patterns =

* Turn off patterns from WordPress, your plugins and your theme.
* Turn off every pattern from the WordPress.org library with one setting.
* See which patterns contain a block you've disabled.
* Pages and theme templates that already use a disabled pattern stay the same.

= Quick to manage =

* Search by name, or type a plugin's name to see everything it adds.
* Filter by plugin, theme or status.
* Enable or disable as many as you like at once.

= Compatible plugins =

Tested with WordPress's own blocks and these popular plugins:

* [WooCommerce](https://wordpress.org/plugins/woocommerce/)
* [The Events Calendar](https://wordpress.org/plugins/the-events-calendar/)
* [Jetpack](https://wordpress.org/plugins/jetpack/)
* [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/)
* [WPForms](https://wordpress.org/plugins/wpforms-lite/)
* [Spectra Legacy](https://wordpress.org/plugins/ultimate-addons-for-gutenberg/)
* [Spectra Blocks](https://wordpress.org/plugins/spectra-blocks/)
* [Kadence Blocks](https://wordpress.org/plugins/kadence-blocks/)
* [Otter Blocks](https://wordpress.org/plugins/otter-blocks/)
* [CoBlocks](https://wordpress.org/plugins/coblocks/)
* [GenerateBlocks](https://wordpress.org/plugins/generateblocks/)
* [Layout Grid Block](https://wordpress.org/plugins/layout-grid/)
* [Crowdsignal Forms](https://wordpress.org/plugins/crowdsignal-forms/)
* [Stackable](https://wordpress.org/plugins/stackable-ultimate-gutenberg-blocks/)
* [Essential Blocks](https://wordpress.org/plugins/essential-blocks/)
* [VK Blocks](https://wordpress.org/plugins/vk-blocks/)
* [Superb Addons](https://wordpress.org/plugins/superb-blocks/)
* [JetFormBuilder](https://wordpress.org/plugins/jetformbuilder/)
* [GutenKit](https://wordpress.org/plugins/gutenkit-blocks-addon/)
* [Greenshift](https://wordpress.org/plugins/greenshift-animation-and-page-builder-blocks/)
* [Qi Blocks](https://wordpress.org/plugins/qi-blocks/)
* [The Icon Block](https://wordpress.org/plugins/icon-block/)
* [Ultimate Blocks](https://wordpress.org/plugins/ultimate-blocks/)
* [Getwid](https://wordpress.org/plugins/getwid/)
* [Genesis Blocks](https://wordpress.org/plugins/genesis-blocks/)

Using something else? Any plugin that adds blocks in the standard WordPress way should work too.

= Free, with no ads =

No upsells, no ads and no account needed. There's one settings page, and nothing is added to the pages your visitors see.

== Installation ==

1. In your WordPress dashboard, go to **Plugins > Add New Plugin** and search for "Disable Gutenberg Blocks".
2. Select **Install Now**, then **Activate**.
3. Go to **Settings > Disable Blocks** and turn off what you don't need.

== Frequently Asked Questions ==

= What happens to content that already uses a disabled block? =

It stays as it is. Visitors see no difference, and you can still edit, move or delete the block. You just can't add new ones.

= How is this different from hiding blocks in the editor's preferences? =

The editor's own preferences only apply to your account. This plugin applies to everyone on the site, and covers patterns too.

= Can I disable blocks for some users only? =

Not at the moment. Your choices apply to everyone, including administrators.

= Does it turn off Gutenberg or bring back the Classic Editor? =

No. You keep the block editor, with fewer blocks and patterns in it.

= Will it make my site faster? =

It isn't a speed plugin. It changes what the editor offers, not what your pages load.

= Why can't I disable the Paragraph block? =

WordPress uses it whenever you start typing, so the editor can't work without it.

= A block is missing from the list. What can I do? =

Some plugins only load their blocks in certain editors. As an administrator, open the editor where the block appears, wait a few seconds, then go back to the settings page.

If it's still missing, please create a [support thread](https://wordpress.org/support/plugin/disable-gutenberg-blocks/).

= If I disable a block, are patterns that contain it disabled too? =

Not always. The Patterns tab shows which patterns contain a disabled block and can filter the list to just those, so you can turn them off together.

= What happens if I deactivate the plugin? =

All your blocks and patterns become available again. Your choices are kept in case you reactivate it.

== Screenshots ==

1. A tidier block inserter, showing only the blocks you need.
2. Search, filter and disable blocks from WordPress, your plugins and your theme.
3. Disable patterns, and see which ones contain a block you've disabled.

== Changelog ==

= 1.2.0 =

* New: disable block patterns, on their own tab.
* New: turn off patterns from the WordPress.org library.
* New: search the list, and filter it by status, or by plugin or theme.
* Show which blocks are disabled in words, not only by fading them.
* Show full block details on small screens.
* Fix a JavaScript error on the settings page when The Events Calendar is active.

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
