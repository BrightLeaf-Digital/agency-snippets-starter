<?php
/**
 * Shorter excerpts
 *
 * Sets automatic excerpts to 30 words and ends them with an ellipsis instead of [...].
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'excerpt_length', function () {
	return 30;
}, 20 );
add_filter( 'excerpt_more', function () {
	return '&hellip;';
} );
