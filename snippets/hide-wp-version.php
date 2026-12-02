<?php
/**
 * Hide the WordPress version
 *
 * Removes the generator meta tag and the version from RSS feeds.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
