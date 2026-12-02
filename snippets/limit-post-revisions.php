<?php
/**
 * Keep 10 revisions per post
 *
 * Caps stored revisions so the posts table does not grow without limit.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Change 10 to suit the client. Existing extra revisions are trimmed the next time each post is saved.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'wp_revisions_to_keep', function ( $num ) {
	return 10;
} );
