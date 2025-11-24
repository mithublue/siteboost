<?php
/**
 * Cache Manager Module
 *
 * Handles browser caching headers.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 * @since      1.0.0
 */

/**
 * Cache Manager class.
 *
 * Sets browser caching headers for better performance.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/performance
 */
class SiteBoost_Cache_Manager {

	/**
	 * Set cache headers.
	 *
	 * @since 1.0.0
	 */
	public function set_cache_headers() {
		// Don't cache admin pages or logged-in users.
		if ( is_admin() || is_user_logged_in() ) {
			return;
		}

		// Set cache headers for static assets.
		$cache_duration = 7 * DAY_IN_SECONDS; // 7 days.

		header( 'Cache-Control: public, max-age=' . $cache_duration );
		header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + $cache_duration ) . ' GMT' );
		header( 'Pragma: public' );
	}
}
