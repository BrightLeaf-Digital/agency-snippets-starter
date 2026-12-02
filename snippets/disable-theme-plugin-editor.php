<?php
/**
 * Disable the theme and plugin file editors
 *
 * Removes the edit_themes and edit_plugins capabilities, which hides the theme and plugin file editors without touching wp-config.php. Unlike DISALLOW_FILE_EDIT it leaves edit_files alone.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'map_meta_cap', function ( $caps, $cap ) {
	if ( in_array( $cap, [ 'edit_themes', 'edit_plugins' ], true ) ) {
		return [ 'do_not_allow' ];
	}
	return $caps;
}, 10, 2 );
