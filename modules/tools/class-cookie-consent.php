<?php
/**
 * Cookie Consent Module
 *
 * Handles cookie consent banner.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 * @since      1.0.0
 */

/**
 * Cookie Consent class.
 *
 * Displays GDPR-compliant cookie consent banner.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 */
class SiteBoost_Cookie_Consent {

	/**
	 * Display cookie consent banner.
	 *
	 * @since 1.0.0
	 */
	public function display_banner() {
		// Don't show if user already accepted.
		if ( isset( $_COOKIE['siteboost_cookie_consent'] ) ) {
			return;
		}

		include SITEBOOST_PLUGIN_DIR . 'public/partials/cookie-consent.php';
	}
}
