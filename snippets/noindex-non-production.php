<?php
/**
 * Keep staging out of search
 *
 * Adds noindex, nofollow on any environment that is not production (wp_get_environment_type()).
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Set WP_ENVIRONMENT_TYPE to production on the live site, or this treats it as staging. WordPress 5.7 or later.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'wp_robots', function ( $robots ) {
	if ( 'production' !== wp_get_environment_type() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
