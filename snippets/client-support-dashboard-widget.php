<?php
/**
 * Support widget on the dashboard
 *
 * Adds a dashboard box telling the client how to reach you.
 *
 * Suggested scope: PHP, hook init, context admin.
 * Notes: Edit $email and $url.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'agst_support_widget', 'Need help with your site?', function () {
		$email = 'support@example.com';
		$url   = 'https://example.com/support/';
		printf(
			'<p>Email <a href="mailto:%1$s">%1$s</a> or open a ticket at <a href="%2$s" target="_blank" rel="noopener">%2$s</a>. Tell us the page and what you expected to happen.</p>',
			esc_html( $email ),
			esc_url( $url )
		);
	} );
} );
