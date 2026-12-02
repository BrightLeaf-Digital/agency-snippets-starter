<?php
/**
 * Application passwords for admins only
 *
 * Lets only administrators create application passwords.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Check first that no integration logs in as a non-admin user with an application password.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'wp_is_application_passwords_available_for_user', function ( $available, $user ) {
	return $available && user_can( $user, 'manage_options' );
}, 10, 2 );
