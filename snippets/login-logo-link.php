<?php
/**
 * Login logo links to the site
 *
 * Points the login screen logo at the client site instead of wordpress.org and uses the site name as its text.
 *
 * Suggested scope: PHP, hook init, context login.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );
add_filter( 'login_headertext', function () {
	return get_bloginfo( 'name' );
} );
