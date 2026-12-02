<?php
/**
 * Disable XML-RPC
 *
 * Turns off XML-RPC, which most client sites never use and which is a common brute-force target.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Leave this off if the client uses the WordPress mobile app or Jetpack features that need XML-RPC.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'xmlrpc_enabled', '__return_false' );
