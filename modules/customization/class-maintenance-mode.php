<?php
/**
 * Maintenance Mode Module
 *
 * Handles site maintenance mode.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 * @since      1.0.0
 */

/**
 * Maintenance Mode class.
 *
 * Shows maintenance page to non-logged-in users.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 */
class SiteBoost_Maintenance_Mode {

	/**
	 * Show maintenance page.
	 *
	 * @since 1.0.0
	 */
	public function show_maintenance_page() {
		// Don't show to logged-in users.
		if ( is_user_logged_in() ) {
			return;
		}

		// Don't show on login page.
		if ( $GLOBALS['pagenow'] === 'wp-login.php' ) {
			return;
		}

		// Set 503 status.
		status_header( 503 );
		header( 'Retry-After: 3600' );

		// Load maintenance template.
		include SITEBOOST_PLUGIN_DIR . 'public/partials/maintenance-mode.php';
		exit;
	}
}
