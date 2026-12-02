<?php
/**
 * Gravity Forms: scroll to the confirmation
 *
 * Scrolls the page to the confirmation message after a submission, which helps on long pages.
 *
 * Suggested scope: PHP, hook init, context everywhere.
 * Notes: Applies to every form; use gform_confirmation_anchor_{form_id} for one form.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'gform_confirmation_anchor', '__return_true' );
