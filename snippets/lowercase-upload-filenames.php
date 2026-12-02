<?php
/**
 * Lowercase upload file names
 *
 * Lowercases file names on upload so links do not break on case-sensitive servers.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'sanitize_file_name', function ( $filename ) {
	return strtolower( $filename );
}, 10 );
