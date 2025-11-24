<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 * @since      1.0.0
 */

/**
 * Fired during plugin activation.
 *
 * This class handles:
 * - WordPress and PHP version checks
 * - Database table creation
 * - Default options setup
 * - Directory creation for uploads
 * - Scheduling cron jobs
 * - Flushing rewrite rules
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 */
class SiteBoost_Activator {

	/**
	 * Activate the plugin.
	 *
	 * Performs all necessary setup tasks when the plugin is activated.
	 *
	 * @since 1.0.0
	 */
	public static function activate() {
		// Check WordPress version compatibility.
		if ( ! self::check_wp_version() ) {
			deactivate_plugins( SITEBOOST_PLUGIN_BASENAME );
			wp_die(
				sprintf(
					/* translators: %s: minimum WordPress version required */
					esc_html__( 'SiteBoost requires WordPress version %s or higher. Please update WordPress.', 'siteboost' ),
					SITEBOOST_MIN_WP_VERSION
				),
				esc_html__( 'Plugin Activation Error', 'siteboost' ),
				array( 'back_link' => true )
			);
		}

		// Check PHP version compatibility.
		if ( ! self::check_php_version() ) {
			deactivate_plugins( SITEBOOST_PLUGIN_BASENAME );
			wp_die(
				sprintf(
					/* translators: %s: minimum PHP version required */
					esc_html__( 'SiteBoost requires PHP version %s or higher. Please contact your hosting provider to upgrade PHP.', 'siteboost' ),
					SITEBOOST_MIN_PHP_VERSION
				),
				esc_html__( 'Plugin Activation Error', 'siteboost' ),
				array( 'back_link' => true )
			);
		}

		// Create database tables.
		self::create_tables();

		update_option( 'siteboost_activation_date', current_time( 'timestamp' ) );

		// Set flag to show welcome screen.
		set_transient( 'siteboost_show_welcome', true, 30 );
	}

	/**
	 * Check if WordPress version meets minimum requirement.
	 *
	 * @since  1.0.0
	 * @return bool True if WordPress version is compatible, false otherwise.
	 */
	private static function check_wp_version() {
		global $wp_version;
		return version_compare( $wp_version, SITEBOOST_MIN_WP_VERSION, '>=' );
	}

	/**
	 * Check if PHP version meets minimum requirement.
	 *
	 * @since  1.0.0
	 * @return bool True if PHP version is compatible, false otherwise.
	 */
	private static function check_php_version() {
		return version_compare( PHP_VERSION, SITEBOOST_MIN_PHP_VERSION, '>=' );
	}

	/**
	 * Create plugin database tables.
	 *
	 * Creates all necessary database tables for the plugin.
	 * Uses dbDelta for safe table creation and updates.
	 *
	 * @since 1.0.0
	 */
	private static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();
		$table_prefix    = $wpdb->prefix;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		// Table 1: Settings.
		$sql_settings = "CREATE TABLE {$table_prefix}siteboost_settings (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			setting_key VARCHAR(100) NOT NULL,
			setting_value LONGTEXT,
			setting_type VARCHAR(50) DEFAULT 'string',
			module VARCHAR(50) NOT NULL,
			autoload TINYINT(1) DEFAULT 1,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY setting_key (setting_key),
			KEY module (module),
			KEY autoload (autoload)
		) $charset_collate;";

		// Table 2: Redirects.
		$sql_redirects = "CREATE TABLE {$table_prefix}siteboost_redirects (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			source_url VARCHAR(255) NOT NULL,
			target_url VARCHAR(255) NOT NULL,
			redirect_type SMALLINT DEFAULT 301,
			is_active TINYINT(1) DEFAULT 1,
			hit_count BIGINT(20) DEFAULT 0,
			created_by BIGINT(20) UNSIGNED,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY source_url (source_url),
			KEY is_active (is_active),
			KEY created_by (created_by)
		) $charset_collate;";

		// Table 3: Forms.
		$sql_forms = "CREATE TABLE {$table_prefix}siteboost_forms (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			form_name VARCHAR(100) NOT NULL,
			form_fields LONGTEXT,
			form_settings LONGTEXT,
			email_to VARCHAR(255),
			email_subject VARCHAR(255),
			success_message TEXT,
			is_active TINYINT(1) DEFAULT 1,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY is_active (is_active)
		) $charset_collate;";

		// Table 4: Form Submissions.
		$sql_submissions = "CREATE TABLE {$table_prefix}siteboost_form_submissions (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			form_id BIGINT(20) UNSIGNED NOT NULL,
			submission_data LONGTEXT,
			user_ip VARCHAR(45),
			user_agent VARCHAR(255),
			is_read TINYINT(1) DEFAULT 0,
			is_spam TINYINT(1) DEFAULT 0,
			submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY form_id (form_id),
			KEY is_read (is_read),
			KEY submitted_at (submitted_at)
		) $charset_collate;";

		// Table 5: Analytics.
		$sql_analytics = "CREATE TABLE {$table_prefix}siteboost_analytics (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			event_type VARCHAR(50) NOT NULL,
			event_data LONGTEXT,
			page_url VARCHAR(255),
			user_id BIGINT(20) UNSIGNED DEFAULT NULL,
			session_id VARCHAR(100),
			user_ip VARCHAR(45),
			user_agent VARCHAR(255),
			recorded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY event_type (event_type),
			KEY page_url (page_url),
			KEY user_id (user_id),
			KEY recorded_at (recorded_at),
			KEY session_id (session_id)
		) $charset_collate;";

		// Table 6: Cache.
		$sql_cache = "CREATE TABLE {$table_prefix}siteboost_cache (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			cache_key VARCHAR(191) NOT NULL,
			cache_value LONGTEXT,
			cache_group VARCHAR(50) DEFAULT 'default',
			expires_at DATETIME,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY cache_key_group (cache_key, cache_group),
			KEY expires_at (expires_at),
			KEY cache_group (cache_group)
		) $charset_collate;";

		// Execute table creation.
		dbDelta( $sql_settings );
		dbDelta( $sql_redirects );
		dbDelta( $sql_forms );
		dbDelta( $sql_submissions );
		dbDelta( $sql_analytics );
		dbDelta( $sql_cache );

		// Update database version.
		update_option( 'siteboost_db_version', SITEBOOST_DB_VERSION );
	}

	/**
	 * Set default plugin options.
	 *
	 * Initializes default settings for all modules.
	 *
	 * @since 1.0.0
	 */
	private static function set_default_options() {
		// Plugin version.
		update_option( 'siteboost_version', SITEBOOST_VERSION );

		// Enabled modules (all enabled by default).
		$default_modules = array(
			'performance'    => true,
			'customization'  => true,
			'security'       => true,
			'tools'          => true,
			'analytics'      => true,
		);
		update_option( 'siteboost_modules_enabled', $default_modules );

		// Performance settings.
		update_option( 'siteboost_performance_enabled', true );
		update_option( 'siteboost_lazy_load_images', true );
		update_option( 'siteboost_minify_css', false );
		update_option( 'siteboost_minify_js', false );
		update_option( 'siteboost_browser_cache', true );

		// Customization settings.
		update_option( 'siteboost_maintenance_mode', false );
		update_option( 'siteboost_remove_footer_credits', false );
		update_option( 'siteboost_color_scheme', array(
			'primary'   => '#6366f1',
			'secondary' => '#8b5cf6',
			'accent'    => '#ec4899',
		) );

		// Security settings.
		update_option( 'siteboost_security_headers', true );
		update_option( 'siteboost_login_protection', false );

		// Tools settings.
		update_option( 'siteboost_cookie_consent', false );

		// Analytics settings.
		update_option( 'siteboost_analytics_enabled', true );
		update_option( 'siteboost_analytics_retention_days', 90 );

		// Create default contact form.
		self::create_default_form();
	}

	/**
	 * Create default contact form.
	 *
	 * Creates a basic contact form with name, email, and message fields.
	 *
	 * @since 1.0.0
	 */
	private static function create_default_form() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'siteboost_forms';

		$default_fields = wp_json_encode( array(
			array(
				'type'        => 'text',
				'name'        => 'name',
				'label'       => 'Your Name',
				'placeholder' => 'Enter your name',
				'required'    => true,
			),
			array(
				'type'        => 'email',
				'name'        => 'email',
				'label'       => 'Your Email',
				'placeholder' => 'Enter your email',
				'required'    => true,
			),
			array(
				'type'        => 'textarea',
				'name'        => 'message',
				'label'       => 'Message',
				'placeholder' => 'Enter your message',
				'required'    => true,
			),
		) );

		$default_settings = wp_json_encode( array(
			'submit_button_text' => 'Send Message',
			'redirect_url'       => '',
			'enable_spam_check'  => true,
		) );

		$wpdb->insert(
			$table_name,
			array(
				'form_name'       => 'Contact Form',
				'form_fields'     => $default_fields,
				'form_settings'   => $default_settings,
				'email_to'        => get_option( 'admin_email' ),
				'email_subject'   => 'New Contact Form Submission',
				'success_message' => 'Thank you for your message! We will get back to you soon.',
				'is_active'       => 1,
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%d' )
		);
	}

	/**
	 * Create upload directories.
	 *
	 * Creates necessary directories for file uploads with proper permissions.
	 *
	 * @since 1.0.0
	 */
	private static function create_directories() {
		$upload_dir = wp_upload_dir();
		$base_dir   = $upload_dir['basedir'] . '/siteboost';

		$directories = array(
			$base_dir,
			$base_dir . '/favicons',
			$base_dir . '/custom-assets',
		);

		foreach ( $directories as $dir ) {
			if ( ! file_exists( $dir ) ) {
				wp_mkdir_p( $dir );

				// Add index.php to prevent directory listing.
				$index_file = $dir . '/index.php';
				if ( ! file_exists( $index_file ) ) {
					file_put_contents( $index_file, '<?php // Silence is golden.' );
				}
			}
		}
	}

	/**
	 * Schedule cron jobs.
	 *
	 * Schedules recurring tasks for maintenance and cleanup.
	 *
	 * @since 1.0.0
	 */
	private static function schedule_cron_jobs() {
		// Daily cache cleanup.
		if ( ! wp_next_scheduled( 'siteboost_daily_cleanup' ) ) {
			wp_schedule_event( time(), 'daily', 'siteboost_daily_cleanup' );
		}

		// Weekly database optimization.
		if ( ! wp_next_scheduled( 'siteboost_weekly_optimization' ) ) {
			wp_schedule_event( time(), 'weekly', 'siteboost_weekly_optimization' );
		}
	}
}
