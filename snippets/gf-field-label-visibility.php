<?php
/**
 * Gravity Forms: label visibility setting
 *
 * Turns on the Field Label Visibility option in the form editor so labels can be hidden per field.
 *
 * Suggested scope: PHP, hook init, context admin.
 * Part of agency-snippets-starter. License: GPL-2.0-or-later.
 */

add_filter( 'gform_enable_field_label_visibility_settings', '__return_true' );
