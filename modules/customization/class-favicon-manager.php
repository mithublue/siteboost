<?php
/**
 * Favicon Manager Module
 *
 * Handles favicon upload and display.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 * @since      1.0.0
 */

/**
 * Favicon Manager class.
 *
 * Manages site favicon.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 */
class SiteBoost_Favicon_Manager {

	/**
	 * Initialize the favicon manager.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'add_favicon' ) );
		add_action( 'admin_head', array( $this, 'add_favicon' ) );
		add_action( 'login_head', array( $this, 'add_favicon' ) );
	}

	/**
	 * Add favicon to site.
	 *
	 * @since 1.0.0
	 */
	public function add_favicon() {
		$favicon_id = get_option( 'siteboost_favicon_id' );

		if ( ! $favicon_id ) {
			return;
		}

		$favicon_url = wp_get_attachment_url( $favicon_id );

		if ( $favicon_url ) {
			echo '<link rel="icon" href="' . esc_url( $favicon_url ) . '" type="image/x-icon">' . "\n";
			echo '<link rel="shortcut icon" href="' . esc_url( $favicon_url ) . '" type="image/x-icon">' . "\n";
		}
	}
}
