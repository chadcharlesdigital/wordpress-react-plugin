<?php
// Only run when WordPress triggers an uninstall — never directly.
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Runs when the plugin is deleted via the WordPress admin.
 * Clean up any options, custom DB tables, or other data your plugin created.
 *
 * Example: delete_option( 'wp-react-plugin_settings' );
 */
