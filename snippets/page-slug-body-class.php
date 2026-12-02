<?php
/**
 * Page slug body class
 *
 * Adds page-{slug} to the body classes on pages so you can style one page without its ID.
 *
 * Suggested scope: PHP, hook init, context frontend.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'body_class', function ( $classes ) {
	if ( is_page() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$classes[] = 'page-' . sanitize_html_class( $post->post_name );
		}
	}
	return $classes;
} );
