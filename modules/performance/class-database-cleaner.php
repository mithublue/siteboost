<?php
/**
 * Database Cleaner Module
 *
 * Handles database cleanup and optimization.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 * @since      1.0.0
 */

/**
 * Database Cleaner class.
 *
 * Cleans up expired cache and optimizes database tables.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 */
class SiteBoost_Database_Cleaner {

	/**
	 * Cleanup expired cache entries.
	 *
	 * Runs daily via cron job.
	 *
	 * @since 1.0.0
	 */
	public function cleanup_expired_cache() {
		$deleted = SiteBoost_Database::cleanup_expired_cache();
		
		// Log cleanup.
		error_log( sprintf( 'SiteBoost: Cleaned up %d expired cache entries.', $deleted ) );
	}

	/**
	 * Optimize database tables.
	 *
	 * Runs weekly via cron job.
	 *
	 * @since 1.0.0
	 */
	public function optimize_database() {
		global $wpdb;

		$tables = array(
			$wpdb->prefix . 'siteboost_settings',
			$wpdb->prefix . 'siteboost_redirects',
			$wpdb->prefix . 'siteboost_forms',
			$wpdb->prefix . 'siteboost_form_submissions',
			$wpdb->prefix . 'siteboost_analytics',
			$wpdb->prefix . 'siteboost_cache',
		);

		foreach ( $tables as $table ) {
			$wpdb->query( "OPTIMIZE TABLE {$table}" );
		}

		// Clean old analytics data (older than retention period).
		$retention_days = get_option( 'siteboost_analytics_retention_days', 90 );
		$analytics_table = $wpdb->prefix . 'siteboost_analytics';
		
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$analytics_table} WHERE recorded_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
				$retention_days
			)
		);

		error_log( 'SiteBoost: Database optimization completed.' );
	}
}
