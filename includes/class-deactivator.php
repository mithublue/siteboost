<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 * @since      1.0.0
 */

/**
 * Fired during plugin deactivation.
 *
 * This class handles:
 * - Clearing scheduled cron jobs
 * - Flushing rewrite rules
 * - Clearing transients
 * - Preserving user data (tables remain intact)
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 */
class SiteBoost_Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * Performs cleanup tasks when the plugin is deactivated.
	 * Note: Database tables and options are preserved for reactivation.
	 *
	 * @since 1.0.0
	 */
	public static function deactivate() {
		// Clear scheduled cron jobs.
		self::clear_cron_jobs();

		// Flush rewrite rules.
		flush_rewrite_rules();

		// Clear plugin transients.
		self::clear_transients();

		// Note: We intentionally do NOT delete database tables or options.
		// This preserves user data if they reactivate the plugin.
		// Complete cleanup happens only on uninstall.
	}

	/**
	 * Clear all scheduled cron jobs.
	 *
	 * Removes all cron events scheduled by the plugin.
	 *
	 * @since 1.0.0
	 */
	private static function clear_cron_jobs() {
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
	}

	/**
	 * Clear all plugin transients.
	 *
	 * Removes temporary data stored in transients.
	 *
	 * @since 1.0.0
	 */
	private static function clear_transients() {
		global $wpdb;

		// Delete all transients with 'siteboost_' prefix.
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_siteboost_' ) . '%',
				$wpdb->esc_like( '_transient_timeout_siteboost_' ) . '%'
			)
		);
	}
}
