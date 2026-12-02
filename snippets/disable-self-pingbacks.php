<?php
/**
 * No self-pingbacks
 *
 * Stops the site sending pingbacks to its own posts when you link between them.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'pre_ping', function ( &$links ) {
	$home = home_url();
	foreach ( $links as $key => $link ) {
		if ( 0 === strpos( $link, $home ) ) {
			unset( $links[ $key ] );
		}
	}
} );
