<?php
/**
 * Hide the toolbar for non-admins
 *
 * Hides the front-end toolbar for anyone who cannot manage options.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'show_admin_bar', function ( $show ) {
	return current_user_can( 'manage_options' ) ? $show : false;
} );
