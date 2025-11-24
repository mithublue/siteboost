<?php
/**
 * Settings API handler.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * Settings API handler class.
 *
 * Handles all settings registration and sanitization.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Settings {

	/**
	 * Initialize settings.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_ajax_siteboost_save_settings', array( $this, 'ajax_save_settings' ) );
		add_action( 'wp_ajax_siteboost_toggle_module', array( $this, 'ajax_toggle_module' ) );
		add_action( 'wp_ajax_siteboost_optimize_database', array( $this, 'ajax_optimize_database' ) );
		add_action( 'wp_ajax_siteboost_delete_redirect', array( $this, 'ajax_delete_redirect' ) );
		add_action( 'wp_ajax_siteboost_add_redirect', array( $this, 'ajax_add_redirect' ) );
	}

	/**
	 * Register all settings.
	 *
	 * @since 1.0.0
	 */
	public function register_settings() {
		// Performance settings.
		register_setting( 'siteboost_performance', 'siteboost_lazy_load_images', array( 'type' => 'boolean', 'default' => true ) );
		register_setting( 'siteboost_performance', 'siteboost_minify_css', array( 'type' => 'boolean', 'default' => false ) );
		register_setting( 'siteboost_performance', 'siteboost_minify_js', array( 'type' => 'boolean', 'default' => false ) );
		register_setting( 'siteboost_performance', 'siteboost_browser_cache', array( 'type' => 'boolean', 'default' => true ) );

		// Customization settings.
		register_setting( 'siteboost_customization', 'siteboost_favicon_id', array( 'type' => 'integer' ) );
		register_setting( 'siteboost_customization', 'siteboost_login_logo_id', array( 'type' => 'integer' ) );
		register_setting( 'siteboost_customization', 'siteboost_color_scheme', array( 'type' => 'array' ) );
		register_setting( 'siteboost_customization', 'siteboost_remove_footer_credits', array( 'type' => 'boolean', 'default' => false ) );
		register_setting( 'siteboost_customization', 'siteboost_maintenance_mode', array( 'type' => 'boolean', 'default' => false ) );

		// Security settings.
		register_setting( 'siteboost_security', 'siteboost_security_headers', array( 'type' => 'boolean', 'default' => true ) );
		register_setting( 'siteboost_security', 'siteboost_login_protection', array( 'type' => 'boolean', 'default' => false ) );

		// Tools settings.
		register_setting( 'siteboost_tools', 'siteboost_cookie_consent', array( 'type' => 'boolean', 'default' => false ) );

		// Analytics settings.
		register_setting( 'siteboost_analytics', 'siteboost_analytics_enabled', array( 'type' => 'boolean', 'default' => true ) );
		register_setting( 'siteboost_analytics', 'siteboost_analytics_retention_days', array( 'type' => 'integer', 'default' => 90 ) );
	}

	/**
	 * AJAX handler for saving settings.
	 *
	 * @since 1.0.0
	 */
	public function ajax_save_settings() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		// Check permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		// Get settings group from POST data.
		$group = isset( $_POST['settings_group'] ) ? sanitize_text_field( wp_unslash( $_POST['settings_group'] ) ) : '';

		if ( empty( $group ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid settings group.', 'siteboost' ) ) );
		}

		// Save settings based on group.
		switch ( $group ) {
			case 'performance':
				$this->save_performance_settings();
				break;
			case 'customization':
				$this->save_customization_settings();
				break;
			case 'security':
				$this->save_security_settings();
				break;
			case 'tools':
				$this->save_tools_settings();
				break;
			case 'analytics':
				$this->save_analytics_settings();
				break;
			default:
				wp_send_json_error( array( 'message' => __( 'Unknown settings group.', 'siteboost' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'Settings saved successfully!', 'siteboost' ) ) );
	}

	/**
	 * Save performance settings.
	 *
	 * @since 1.0.0
	 */
	private function save_performance_settings() {
		$lazy_load = isset( $_POST['lazy_load_images'] ) ? 1 : 0;
		$minify_css = isset( $_POST['minify_css'] ) ? 1 : 0;
		$minify_js = isset( $_POST['minify_js'] ) ? 1 : 0;
		$browser_cache = isset( $_POST['browser_cache'] ) ? 1 : 0;

		update_option( 'siteboost_lazy_load_images', $lazy_load );
		update_option( 'siteboost_minify_css', $minify_css );
		update_option( 'siteboost_minify_js', $minify_js );
		update_option( 'siteboost_browser_cache', $browser_cache );
	}

	/**
	 * Save customization settings.
	 *
	 * @since 1.0.0
	 */
	private function save_customization_settings() {
		if ( isset( $_POST['favicon_id'] ) ) {
			update_option( 'siteboost_favicon_id', absint( $_POST['favicon_id'] ) );
		}

		if ( isset( $_POST['login_logo_id'] ) ) {
			update_option( 'siteboost_login_logo_id', absint( $_POST['login_logo_id'] ) );
		}

		$remove_footer = isset( $_POST['remove_footer_credits'] ) ? 1 : 0;
		update_option( 'siteboost_remove_footer_credits', $remove_footer );

		$maintenance_mode = isset( $_POST['maintenance_mode'] ) ? 1 : 0;
		update_option( 'siteboost_maintenance_mode', $maintenance_mode );

		// Color scheme.
		if ( isset( $_POST['color_primary'], $_POST['color_secondary'], $_POST['color_accent'] ) ) {
			$color_scheme = array(
				'primary'   => sanitize_hex_color( wp_unslash( $_POST['color_primary'] ) ?? '' ),
				'secondary' => sanitize_hex_color( wp_unslash( $_POST['color_secondary'] ) ?? '' ),
				'accent'    => sanitize_hex_color( wp_unslash( $_POST['color_accent'] ) ?? '' ),
			);
			update_option( 'siteboost_color_scheme', $color_scheme );
		}
	}

	/**
	 * Save security settings.
	 *
	 * @since 1.0.0
	 */
	private function save_security_settings() {
		$security_headers = isset( $_POST['security_headers'] ) ? 1 : 0;
		$login_protection = isset( $_POST['login_protection'] ) ? 1 : 0;

		update_option( 'siteboost_security_headers', $security_headers );
		update_option( 'siteboost_login_protection', $login_protection );
	}

	/**
	 * Save tools settings.
	 *
	 * @since 1.0.0
	 */
	private function save_tools_settings() {
		$cookie_consent = isset( $_POST['cookie_consent'] ) ? 1 : 0;
		update_option( 'siteboost_cookie_consent', $cookie_consent );
	}

	/**
	 * Save analytics settings.
	 *
	 * @since 1.0.0
	 */
	private function save_analytics_settings() {
		$analytics_enabled = isset( $_POST['analytics_enabled'] ) ? 1 : 0;
		update_option( 'siteboost_analytics_enabled', $analytics_enabled );

		if ( isset( $_POST['analytics_retention_days'] ) ) {
			$retention_days = absint( $_POST['analytics_retention_days'] );
			$retention_days = max( 30, min( 365, $retention_days ) ); // Clamp between 30-365 days.
			update_option( 'siteboost_analytics_retention_days', $retention_days );
		}
	}

	/**
	 * AJAX handler for toggling modules.
	 *
	 * @since 1.0.0
	 */
	public function ajax_toggle_module() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		// Check permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		$module = isset( $_POST['module'] ) ? sanitize_text_field( wp_unslash( $_POST['module'] ) ) : '';
		$active = isset( $_POST['active'] ) && 'true' === $_POST['active'];

		if ( empty( $module ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid module.', 'siteboost' ) ) );
		}

		// Get current modules.
		$modules = get_option( 'siteboost_modules_enabled', array() );
		$modules[ $module ] = $active;
		update_option( 'siteboost_modules_enabled', $modules );

		wp_send_json_success( array( 'message' => __( 'Module updated successfully!', 'siteboost' ) ) );
	}

	/**
	 * AJAX handler for database optimization.
	 *
	 * @since 1.0.0
	 */
	public function ajax_optimize_database() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		// Check permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		// Run optimization.
		$cleaner = new SiteBoost_Database_Cleaner();
		$cleaner->optimize_database();

		wp_send_json_success( array( 'message' => __( 'Database optimized successfully!', 'siteboost' ) ) );
	}

	/**
	 * AJAX handler for deleting a redirect.
	 *
	 * @since 1.0.0
	 */
	public function ajax_delete_redirect() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		// Check permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;

		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid redirect ID.', 'siteboost' ) ) );
		}

		global $wpdb;
		$table = $wpdb->prefix . 'siteboost_redirects';

		$deleted = $wpdb->delete( $table, array( 'id' => $id ), array( '%d' ) );

		if ( $deleted ) {
			wp_send_json_success( array( 'message' => __( 'Redirect deleted successfully!', 'siteboost' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to delete redirect.', 'siteboost' ) ) );
		}
	}

	/**
	 * AJAX handler for adding a redirect.
	 *
	 * @since 1.0.0
	 */
	public function ajax_add_redirect() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		// Check permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		// Get redirect count.
		global $wpdb;
		$table = $wpdb->prefix . 'siteboost_redirects';
		$count = $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );

		if ( $count >= 10 ) {
			wp_send_json_error( array( 'message' => __( 'Redirect limit reached (10 max in free version). Upgrade to Pro for unlimited redirects.', 'siteboost' ) ) );
		}

		// Get form data.
		$source_url = isset( $_POST['source_url'] ) ? esc_url_raw( wp_unslash( $_POST['source_url'] ) ) : '';
		$target_url = isset( $_POST['target_url'] ) ? esc_url_raw( wp_unslash( $_POST['target_url'] ) ) : '';
		$redirect_type = isset( $_POST['redirect_type'] ) ? absint( $_POST['redirect_type'] ) : 301;

		// Validate.
		if ( empty( $source_url ) || empty( $target_url ) ) {
			wp_send_json_error( array( 'message' => __( 'Source and target URLs are required.', 'siteboost' ) ) );
		}

		// Check if source URL already exists.
		$exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table} WHERE source_url = %s",
				$source_url
			)
		);

		if ( $exists ) {
			wp_send_json_error( array( 'message' => __( 'A redirect for this source URL already exists.', 'siteboost' ) ) );
		}

		// Insert redirect.
		$inserted = $wpdb->insert(
			$table,
			array(
				'source_url'    => $source_url,
				'target_url'    => $target_url,
				'redirect_type' => $redirect_type,
				'is_active'     => 1,
				'created_by'    => get_current_user_id(),
			),
			array( '%s', '%s', '%d', '%d', '%d' )
		);

		if ( $inserted ) {
			wp_send_json_success( array(
				'message' => __( 'Redirect added successfully!', 'siteboost' ),
				'redirect_id' => $wpdb->insert_id,
			) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to add redirect.', 'siteboost' ) ) );
		}
	}
}

// Initialize settings.
new SiteBoost_Settings();
