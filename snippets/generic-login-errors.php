<?php
/**
 * Generic login error message
 *
 * Shows one message for a wrong username or a wrong password, so the login form does not confirm which usernames exist.
 *
 * Suggested scope: PHP, hook init, context login.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'login_errors', function () {
	return 'The login details were not correct.';
} );
