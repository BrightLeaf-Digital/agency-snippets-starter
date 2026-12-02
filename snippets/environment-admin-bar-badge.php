<?php
/**
 * Show the environment in the toolbar
 *
 * Adds a toolbar label such as STAGING when the site is not production, so nobody edits the wrong copy.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'admin_bar_menu', function ( $bar ) {
	$type = wp_get_environment_type();
	if ( 'production' === $type || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$bar->add_node(
		[
			'id'    => 'agst-environment',
			'title' => esc_html( strtoupper( $type ) ),
			'meta'  => [ 'title' => 'Environment type' ],
		]
	);
}, 100 );
