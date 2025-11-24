<?php
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 * @since      1.0.0
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 */
class SiteBoost_i18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since 1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'siteboost',
			false,
			dirname( SITEBOOST_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
