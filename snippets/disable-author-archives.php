<?php
/**
 * Disable author archives
 *
 * Redirects author archive pages to the home page on single-author client sites, which also stops ?author=1 from revealing usernames.
 *
 * Suggested scope: PHP, hook init, context frontend.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'template_redirect', function () {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
