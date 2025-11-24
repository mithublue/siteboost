<?php
/**
 * Footer Credits Module
 *
 * Handles removal of WordPress footer credits.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 * @since      1.0.0
 */

/**
 * Footer Credits class.
 *
 * Removes WordPress footer credits from admin.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 */
class SiteBoost_Footer_Credits {

	/**
	 * Remove admin footer text.
	 *
	 * @since  1.0.0
	 * @param  string $text Default footer text.
	 * @return string Modified footer text.
	 */
	public function remove_footer_admin( $text ) {
		return '';
	}

	/**
	 * Remove admin footer version.
	 *
	 * @since  1.0.0
	 * @param  string $text Default version text.
	 * @return string Modified version text.
	 */
	public function remove_footer_version( $text ) {
		return '';
	}
}
