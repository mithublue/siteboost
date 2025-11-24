<?php
/**
 * Security Headers Module
 *
 * Handles security headers implementation.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/security
 * @since      1.0.0
 */

/**
 * Security Headers class.
 *
 * Adds security headers to protect the site.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/security
 */
class SiteBoost_Security_Headers {

	/**
	 * Add security headers.
	 *
	 * @since 1.0.0
	 */
	public function add_security_headers() {
		// X-Content-Type-Options.
		header( 'X-Content-Type-Options: nosniff' );

		// X-Frame-Options.
		header( 'X-Frame-Options: SAMEORIGIN' );

		// X-XSS-Protection.
		header( 'X-XSS-Protection: 1; mode=block' );

		// Referrer-Policy.
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );

		// Permissions-Policy.
		header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
	}
}
