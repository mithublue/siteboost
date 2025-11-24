<?php
/**
 * Redirect Manager Module
 *
 * Handles URL redirects.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 * @since      1.0.0
 */

/**
 * Redirect Manager class.
 *
 * Manages URL redirects with hit tracking.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 */
class SiteBoost_Redirect_Manager {

	/**
	 * Handle redirects.
	 *
	 * @since 1.0.0
	 */
	public function handle_redirects() {
		global $wpdb;

		$table = $wpdb->prefix . 'siteboost_redirects';
		$current_url = $this->get_current_url();

		// Get matching redirect.
		$redirect = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE source_url = %s AND is_active = 1 LIMIT 1",
				$current_url
			)
		);

		if ( ! $redirect ) {
			return;
		}

		// Increment hit count.
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table} SET hit_count = hit_count + 1 WHERE id = %d",
				$redirect->id
			)
		);

		// Perform redirect.
		wp_redirect( $redirect->target_url, $redirect->redirect_type );
		exit;
	}

	/**
	 * Get current URL.
	 *
	 * @since  1.0.0
	 * @return string Current URL.
	 */
	private function get_current_url() {
		$protocol = isset( $_SERVER['HTTPS'] ) && 'on' === $_SERVER['HTTPS'] ? 'https' : 'http';
		$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		
		return $protocol . '://' . $host . $uri;
	}
}
