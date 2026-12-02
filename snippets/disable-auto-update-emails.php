<?php
/**
 * Quiet auto-update emails
 *
 * Stops the success emails for plugin and theme auto-updates. Failure emails still go out.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Core update emails are separate (auto_core_update_send_email).
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'auto_plugin_update_send_email', function ( $send, $results ) {
	foreach ( (array) $results as $result ) {
		if ( empty( $result->result ) ) {
			return true;
		}
	}
	return false;
}, 10, 2 );
add_filter( 'auto_theme_update_send_email', function ( $send, $results ) {
	foreach ( (array) $results as $result ) {
		if ( empty( $result->result ) ) {
			return true;
		}
	}
	return false;
}, 10, 2 );
