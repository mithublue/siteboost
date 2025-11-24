<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * @package    SiteBoost
 * @since      1.0.0
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Complete plugin cleanup on uninstall.
 *
 * This file is executed when the user explicitly uninstalls the plugin.
 * It removes ALL plugin data including:
 * - Database tables
 * - Options
 * - Upload directories
 * - Transients
 * - Cron jobs
 */

global $wpdb;

// Define table prefix.
$table_prefix = $wpdb->prefix;

/**
 * Delete all database tables.
 */
$tables = array(
	$table_prefix . 'siteboost_settings',
	$table_prefix . 'siteboost_redirects',
	$table_prefix . 'siteboost_forms',
	$table_prefix . 'siteboost_form_submissions',
	$table_prefix . 'siteboost_analytics',
	$table_prefix . 'siteboost_cache',
);

foreach ( $tables as $table ) {
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
}

/**
 * Delete all plugin options.
 */
$options = array(
	'siteboost_version',
	'siteboost_db_version',
	'siteboost_activation_date',
	'siteboost_modules_enabled',
	'siteboost_performance_enabled',
	'siteboost_lazy_load_images',
	'siteboost_minify_css',
	'siteboost_minify_js',
	'siteboost_browser_cache',
	'siteboost_maintenance_mode',
	'siteboost_remove_footer_credits',
	'siteboost_color_scheme',
	'siteboost_security_headers',
	'siteboost_login_protection',
	'siteboost_cookie_consent',
	'siteboost_analytics_enabled',
	'siteboost_analytics_retention_days',
	'siteboost_favicon_id',
	'siteboost_login_logo_id',
);

foreach ( $options as $option ) {
	delete_option( $option );
}

/**
 * Delete all transients.
 */
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_siteboost_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_siteboost_' ) . '%'
	)
);

/**
 * Clear scheduled cron jobs.
 */
$cron_hooks = array(
	'siteboost_daily_cleanup',
	'siteboost_weekly_optimization',
);

foreach ( $cron_hooks as $hook ) {
	$timestamp = wp_next_scheduled( $hook );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, $hook );
	}
}

/**
 * Delete upload directories.
 */
$upload_dir = wp_upload_dir();
$base_dir   = $upload_dir['basedir'] . '/siteboost';

if ( file_exists( $base_dir ) ) {
	// Recursively delete directory and all contents.
	$files = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $base_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);

	foreach ( $files as $fileinfo ) {
		$todo = ( $fileinfo->isDir() ? 'rmdir' : 'unlink' );
		$todo( $fileinfo->getRealPath() );
	}

	rmdir( $base_dir );
}

/**
 * Clear any cached data.
 */
wp_cache_flush();
