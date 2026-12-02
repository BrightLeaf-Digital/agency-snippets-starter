<?php
/**
 * Gravity Forms: stop counting form views
 *
 * Stops Gravity Forms writing a database row for every form view on busy sites.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Form view and conversion stats stop updating.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'gform_disable_view_counter', '__return_true' );
