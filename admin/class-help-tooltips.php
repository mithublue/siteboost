<?php
/**
 * Help Tooltips System
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * Help Tooltips class.
 *
 * Provides contextual help tooltips throughout the admin interface.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Help_Tooltips {

	/**
	 * Get tooltip HTML.
	 *
	 * @since  1.0.0
	 * @param  string $content Tooltip content.
	 * @return string Tooltip HTML.
	 */
	public static function get_tooltip( $content ) {
		return sprintf(
			'<span class="siteboost-help-tooltip">
				<span class="siteboost-help-icon">?</span>
				<span class="siteboost-help-content">%s</span>
			</span>',
			esc_html( $content )
		);
	}

	/**
	 * Get all tooltip definitions.
	 *
	 * @since  1.0.0
	 * @return array Tooltip definitions.
	 */
	public static function get_tooltips() {
		return array(
			// Performance tooltips.
			'lazy_load'       => __( 'Lazy loading delays image loading until they\'re visible in the viewport, improving initial page load speed.', 'siteboost' ),
			'minify_css'      => __( 'CSS minification removes whitespace and comments to reduce file size. May conflict with some themes.', 'siteboost' ),
			'minify_js'       => __( 'JavaScript minification compresses JS files. Test thoroughly as it may break some plugins.', 'siteboost' ),
			'browser_cache'   => __( 'Browser caching stores static files in visitors\' browsers, reducing server requests on repeat visits.', 'siteboost' ),
			'database_clean'  => __( 'Optimizes database tables and removes expired cache entries to improve database performance.', 'siteboost' ),

			// Customization tooltips.
			'favicon'         => __( 'Upload a 32x32px or 64x64px PNG/ICO file to replace the default WordPress favicon.', 'siteboost' ),
			'login_logo'      => __( 'Recommended size: 320x80px. Replaces the WordPress logo on the login page.', 'siteboost' ),
			'color_scheme'    => __( 'Customize the color scheme used on your login page and admin interface.', 'siteboost' ),
			'footer_credits'  => __( 'Removes "Thank you for creating with WordPress" text from the admin footer.', 'siteboost' ),
			'maintenance'     => __( 'Shows a maintenance page to non-logged-in visitors. You can still access the site.', 'siteboost' ),

			// Security tooltips.
			'security_headers' => __( 'Adds HTTP security headers to protect against XSS, clickjacking, and MIME sniffing attacks.', 'siteboost' ),
			'login_protection' => __( 'Basic login protection features. Upgrade to Pro for advanced security like 2FA and IP blocking.', 'siteboost' ),

			// Tools tooltips.
			'redirects'       => __( 'Create URL redirects to send visitors from old URLs to new ones. Free version allows 10 redirects.', 'siteboost' ),
			'redirect_301'    => __( '301 (Permanent): Use when a page has permanently moved. Best for SEO.', 'siteboost' ),
			'redirect_302'    => __( '302 (Temporary): Use for temporary redirects. Search engines won\'t transfer ranking.', 'siteboost' ),
			'contact_form'    => __( 'Simple contact form with email notifications. Upgrade to Pro for unlimited forms and advanced features.', 'siteboost' ),
			'cookie_consent'  => __( 'GDPR-compliant cookie consent banner. Required if you collect visitor data in the EU.', 'siteboost' ),

			// Analytics tooltips.
			'analytics'       => __( 'Track page views and visitor statistics. Admin users are not tracked.', 'siteboost' ),
			'data_retention'  => __( 'How long to keep analytics data. Free version: max 90 days. Pro: unlimited.', 'siteboost' ),
			'unique_visitors' => __( 'Counted by unique session IDs. One visitor may have multiple sessions.', 'siteboost' ),
		);
	}

	/**
	 * Render tooltip by key.
	 *
	 * @since 1.0.0
	 * @param string $key Tooltip key.
	 */
	public static function render( $key ) {
		$tooltips = self::get_tooltips();
		
		if ( isset( $tooltips[ $key ] ) ) {
			echo wp_kses_post( self::get_tooltip( $tooltips[ $key ] ) );
		}
	}
}
