<?php
/**
 * Disable the emoji script
 *
 * Stops WordPress loading its emoji detection script and styles on every page.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Browsers still show emoji natively; only the polyfill is removed.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_action( 'admin_init', function () {
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
} );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );
