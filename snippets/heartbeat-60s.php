<?php
/**
 * Slow the Heartbeat API
 *
 * Sets the Heartbeat interval to 60 seconds to cut admin-ajax requests on shared hosting.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Post locking and autosave notices update less often.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'heartbeat_settings', function ( $settings ) {
	$settings['interval'] = 60;
	return $settings;
} );
