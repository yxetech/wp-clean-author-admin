<?php
/**
 * Plugin Name: Clean Author Admin
 * Description: Keeps Administrators untouched while limiting non-admin users (such as Authors) to Posts, Media, and Profile, and hides the top WordPress admin bar on both frontend and backend.
 * Version:     1.1.0
 * Author:      YXETech
 * Author URI:  https://yxetech.net
 * Plugin URI:  https://github.com/YXETECH/wp-clean-author-admin
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Manual Maintenance Notes:
 * - Administrators (users with `manage_options`) are never affected by this plugin.
 * - Recommended role for post-only staff: WordPress's built-in "Author" role.
 * - To allow another admin screen, add its filename to $allowed_pages below.
 * - Because the top WordPress admin bar is hidden in wp-admin, a "Log Out" link is
 *   added to the left sidebar so non-admin users can still sign out easily.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: true when the current user should see the simplified interface.
 * Administrators (manage_options) always keep full WordPress access.
 */
function caa_is_restricted_user() {
	return is_user_logged_in() && ! current_user_can( 'manage_options' );
}

/**
 * 1. Hide the top WordPress admin bar on the public frontend for non-admins.
 */
add_action( 'after_setup_theme', function () {
	if ( caa_is_restricted_user() ) {
		show_admin_bar( false );
	}
} );

/**
 * 2. Hide the top WordPress admin bar inside wp-admin for non-admins
 *    and remove the empty top spacing it leaves behind.
 */
add_action( 'admin_head', function () {
	if ( ! caa_is_restricted_user() ) {
		return;
	}
	echo '<style>
		#wpadminbar { display: none !important; }
		html.wp-toolbar { padding-top: 0 !important; }
		@media screen and (max-width: 782px) {
			html.wp-toolbar { padding-top: 0 !important; }
		}
	</style>';
} );

/**
 * 3. Strip the left admin sidebar down to Posts, Media, Profile, and a Log Out link.
 *    Runs late (priority 9999) so plugin menus (Oxygen, SEO, security, etc.) are hidden too.
 */
add_action( 'admin_menu', function () {
	if ( ! caa_is_restricted_user() ) {
		return;
	}

	global $menu;
	$allowed_slugs = array(
		'edit.php',      // Posts
		'upload.php',    // Media
		'profile.php',   // Profile
	);

	if ( is_array( $menu ) ) {
		foreach ( $menu as $item ) {
			if ( isset( $item[2] ) && ! in_array( $item[2], $allowed_slugs, true ) ) {
				remove_menu_page( $item[2] );
			}
		}
	}

	// Add a clean Log Out link in the sidebar since the top admin bar is hidden.
	// The menu item links straight to WordPress's own logout URL, which includes a
	// logout nonce. WordPress checks that nonce on wp-login.php?action=logout, so
	// another site cannot log the user out by sending them a link.
	// No callback is given, so WordPress prints this address as the menu link
	// instead of treating it as a plugin page (admin.php?page=...).
	add_menu_page(
		'Log Out',
		'Log Out',
		'read',
		wp_logout_url( home_url( '/' ) ),
		'',
		'dashicons-exit',
		99
	);
}, 9999 );

/**
 * 4. (Removed in 1.1.0.) The old Log Out redirect page (admin.php?page=caa-logout)
 *    logged the user out without checking a nonce. The menu item now links
 *    straight to the nonce-protected logout URL instead.
 */

/**
 * 5. Redirect non-admins straight to Posts on login and block direct URL visits
 *    to hidden admin screens (Dashboard, Tools, Comments, plugin pages, etc.).
 */
add_filter( 'login_redirect', function ( $redirect_to, $requested_redirect_to, $user ) {
	if ( $user instanceof WP_User && ! user_can( $user, 'manage_options' ) ) {
		return admin_url( 'edit.php' );
	}
	return $redirect_to;
}, 10, 3 );

add_action( 'admin_init', function () {
	if ( ! caa_is_restricted_user() ) {
		return;
	}

	// Allow AJAX, async media uploads, and REST/cron requests to work normally.
	if ( wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	global $pagenow;

	$allowed_pages = array(
		'edit.php',         // Posts list
		'post.php',         // Edit existing post
		'post-new.php',     // Add new post
		'edit-tags.php',    // Post categories & tags (if role permits)
		'term.php',         // Edit category/tag
		'upload.php',       // Media library
		'media-new.php',    // Upload media
		'async-upload.php', // Drag-and-drop media uploads
		'profile.php',      // User profile & password
		'admin-ajax.php',   // Editor autosave / block editor AJAX
	);

	// Block Pages / custom post types on edit.php and post-new.php (allow standard 'post' only).
	if ( in_array( $pagenow, array( 'edit.php', 'post-new.php' ), true ) ) {
		$post_type = isset( $_GET['post_type'] ) ? sanitize_key( $_GET['post_type'] ) : 'post';
		if ( 'post' !== $post_type ) {
			wp_safe_redirect( admin_url( 'edit.php' ) );
			exit;
		}
	}

	// On post.php, only allow editing normal Posts. Pages, media attachment
	// edit screens, and other post types are sent back to the Posts list.
	if ( 'post.php' === $pagenow ) {
		$caa_post_id = 0;
		if ( isset( $_GET['post'] ) ) {
			$caa_post_id = absint( $_GET['post'] );
		} elseif ( isset( $_POST['post_ID'] ) ) { // Saving an edited post.
			$caa_post_id = absint( $_POST['post_ID'] );
		}
		if ( ! $caa_post_id || 'post' !== get_post_type( $caa_post_id ) ) {
			wp_safe_redirect( admin_url( 'edit.php' ) );
			exit;
		}
	}

	if ( ! in_array( $pagenow, $allowed_pages, true ) ) {
		wp_safe_redirect( admin_url( 'edit.php' ) );
		exit;
	}
}, 20 );
