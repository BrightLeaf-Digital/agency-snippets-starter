<?php
/**
 * Maintenance mode for visitors
 *
 * Shows a 503 maintenance page to logged-out visitors while you work. Logged-in users see the site.
 *
 * Suggested scope: PHP, hook init, context frontend.
 * Notes: Activate only while you need it. Set $enabled to false or deactivate the snippet when done.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'template_redirect', function () {
	$enabled = true;
	if ( ! $enabled || is_user_logged_in() ) {
		return;
	}
	wp_die(
		'<h1>We will be right back</h1><p>The site is getting an update. Please check again shortly.</p>',
		'Maintenance',
		[ 'response' => 503 ]
	);
} );
