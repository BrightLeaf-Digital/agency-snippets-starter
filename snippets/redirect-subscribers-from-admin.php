<?php
/**
 * Keep subscribers out of wp-admin
 *
 * Sends users without the edit_posts capability to the home page when they open wp-admin. AJAX and admin-post requests still work.
 *
 * Suggested scope: PHP, hook init, context admin.
 * Notes: Members who need their profile page will lose it; link them to a front-end account page instead.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( isset( $GLOBALS['pagenow'] ) && 'admin-post.php' === $GLOBALS['pagenow'] ) {
		return;
	}
	wp_safe_redirect( home_url( '/' ) );
	exit;
} );
