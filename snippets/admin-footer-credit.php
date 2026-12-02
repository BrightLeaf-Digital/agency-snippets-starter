<?php
/**
 * Agency credit in the admin footer
 *
 * Replaces the admin footer text with a support line for the client.
 *
 * Suggested scope: PHP, hook init, context admin.
 * Notes: Edit $agency and $url.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'admin_footer_text', function () {
	$agency = 'Your Agency';
	$url    = 'https://example.com/support/';
	return sprintf( 'Site built and supported by <a href="%s" target="_blank" rel="noopener">%s</a>.', esc_url( $url ), esc_html( $agency ) );
} );
