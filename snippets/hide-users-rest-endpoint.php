<?php
/**
 * Hide the users REST endpoint from visitors
 *
 * Removes /wp/v2/users for logged-out requests so usernames are not listed publicly. Logged-in editors (and the block editor) keep it.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Keys match the routes registered by WP_REST_Users_Controller. Some plugins (and headless front ends) read this endpoint; test before using.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	return $endpoints;
} );
