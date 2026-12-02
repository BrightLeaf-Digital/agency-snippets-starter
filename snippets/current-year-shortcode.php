<?php
/**
 * Current year shortcode
 *
 * Adds [current_year] for footer copyright lines.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_shortcode( 'current_year', function () {
	return esc_html( wp_date( 'Y' ) );
} );
