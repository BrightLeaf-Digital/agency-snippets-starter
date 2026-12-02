<?php
/**
 * Tidy the dashboard
 *
 * Removes the WordPress Events and News, Quick Draft and Welcome panels that clients do not use.
 *
 * Suggested scope: PHP, hook init, context admin.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_action( 'wp_dashboard_setup', function () {
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
} );
