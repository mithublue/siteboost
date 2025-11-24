<?php
/**
 * Analytics Tracker Module
 *
 * Handles analytics tracking.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/analytics
 * @since      1.0.0
 */

/**
 * Analytics Tracker class.
 *
 * Tracks page views and events.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/analytics
 */
class SiteBoost_Analytics_Tracker {

	/**
	 * Add tracking script.
	 *
	 * @since 1.0.0
	 */
	public function add_tracking_script() {
		// Don't track admin users.
		if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
			return;
		}

		// Generate or get session ID.
		$session_id = $this->get_session_id();

		?>
		<script type="text/javascript">
		(function() {
			// Track page view.
			var data = {
				action: 'siteboost_track_event',
				nonce: '<?php echo esc_js( wp_create_nonce( 'siteboost_public_nonce' ) ); ?>',
				event_type: 'page_view',
				page_url: window.location.href,
				session_id: '<?php echo esc_js( $session_id ); ?>'
			};

			// Send via AJAX.
			var xhr = new XMLHttpRequest();
			xhr.open('POST', '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', true);
			xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
			xhr.send(Object.keys(data).map(function(key) {
				return encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
			}).join('&'));
		})();
		</script>
		<?php
	}

	/**
	 * Track event via AJAX.
	 *
	 * @since 1.0.0
	 */
	public function track_event() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_public_nonce', 'nonce' );

		$event_type = isset( $_POST['event_type'] ) ? sanitize_text_field( wp_unslash( $_POST['event_type'] ) ) : '';
		$page_url = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '';
		$session_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		$event_data = isset( $_POST['event_data'] ) ? sanitize_text_field( wp_unslash( $_POST['event_data'] ) ) : '';

		if ( empty( $event_type ) ) {
			wp_send_json_error();
		}

		global $wpdb;
		$table = $wpdb->prefix . 'siteboost_analytics';

		$user_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

		$wpdb->insert(
			$table,
			array(
				'event_type'  => $event_type,
				'event_data'  => $event_data,
				'page_url'    => $page_url,
				'user_id'     => get_current_user_id(),
				'session_id'  => $session_id,
				'user_ip'     => $user_ip,
				'user_agent'  => $user_agent,
			),
			array( '%s', '%s', '%s', '%d', '%s', '%s', '%s' )
		);

		wp_send_json_success();
	}

	/**
	 * Get or create session ID.
	 *
	 * @since  1.0.0
	 * @return string Session ID.
	 */
	private function get_session_id() {
		if ( isset( $_COOKIE['siteboost_session_id'] ) ) {
			return sanitize_text_field( wp_unslash( $_COOKIE['siteboost_session_id'] ) );
		}

		$session_id = wp_generate_password( 32, false );
		setcookie( 'siteboost_session_id', $session_id, time() + ( 30 * DAY_IN_SECONDS ), '/' );

		return $session_id;
	}
}
