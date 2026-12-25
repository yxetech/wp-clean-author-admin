# Clean Author Admin

A lightweight WordPress plugin that gives non-admin users (such as Authors) a simpler backend limited to **Posts**, **Media**, **Profile** and **Log Out**, and hides the top WordPress admin bar for them on both the public site and inside wp-admin.

> **Built with AI assistance** for YXETech's own WordPress sites and shared freely **as-is** under GPLv2+. No formal support or warranty is provided, though issues and pull requests are welcome.

- **Repository:** https://github.com/YXETECH/wp-clean-author-admin
- **Version:** 1.1.0

## Features

- **Administrators are never affected.** Anyone with the `manage_options` capability keeps the full WordPress admin.
- **Sidebar:** for non-admin users, every left-hand menu except **Posts**, **Media** and **Profile** is hidden, and a **Log Out** link is added at the bottom. The menus are hidden late, so menus added by other plugins are hidden too.
- **Top admin bar:** hidden for non-admin users on the public site and inside wp-admin.
- **After login:** non-admin users land straight on **Posts**.
- **Direct links:** if a non-admin user opens a hidden admin screen by its address (Dashboard, Comments, Tools, Pages, plugin screens and so on), they are sent back to **Posts**. Pages and other post types are also blocked on the Posts list and "Add New" screens. On the editing screen (`post.php`), non-admin users can only open normal Posts; opening a Page, a media attachment's edit screen or another post type by its address sends them back to **Posts**.
- Allowed admin screens for non-admins: Posts list, post editor, new post, categories and tags, Media Library, Add Media, media uploads, Profile, and admin AJAX (needed by the editor).
- No settings page, and no database options or tables.

## Who counts as a non-admin user

Any logged-in user **without** the `manage_options` capability. That includes the Editor, Author, Contributor and Subscriber roles, and custom roles without that capability. WordPress's own role permissions still apply on top of this plugin; it only simplifies the menus and screens.

## Requirements

- WordPress 5.0 or later.
- PHP 7.0 or later.

## Installation

1. Download `wp-clean-author-admin-v1.1.0.zip` from the [Releases](https://github.com/YXETECH/wp-clean-author-admin/releases) page.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, choose the zip, click **Install Now**, then **Activate**.
3. Give staff accounts that should only write posts the built-in **Author** role.

There is nothing to configure.

## Customising

To let non-admin users open another admin screen, add its file name to the `$allowed_pages` list in `wp-clean-author-admin.php`. To show another menu item, add its slug to the `$allowed_slugs` list.

## Notes

- Because the top admin bar is hidden inside wp-admin, the sidebar **Log Out** link is how non-admin users sign out. It links straight to WordPress's normal logout address, which includes a security token (nonce), so another site cannot log the user out with a link.
- The plugin simplifies the admin screens. It does not add or remove WordPress role capabilities.

## Uninstall / recovery

Deactivate the plugin under **Plugins** (or remove `wp-content/plugins/wp-clean-author-admin/` over SFTP) to restore the default WordPress menus immediately.

## Changelog

### 1.1.0
- Security: on the editing screen (`post.php`), non-admin users can now only open normal Posts. Before, a Page or another post type could be opened there by its direct address.
- Security: the sidebar **Log Out** link now goes straight to WordPress's logout address, which includes a security token (nonce). The old redirect page (`admin.php?page=caa-logout`) logged the user out without checking that token, and has been removed.

### 1.0.0
- First public release. Limits non-admin users to Posts, Media, Profile and Log Out, hides the top admin bar for them, and leaves administrators untouched.
- Prepared for GitHub: author set to YXETech, license details added, and staff names removed from this README. No change to how the plugin works.

## License

GPLv2 or later. See [LICENSE](LICENSE).

---
Steve Grok
