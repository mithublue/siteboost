<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 * @since      1.0.0
 */

/**
 * The core plugin class.
 *
 * This class orchestrates all plugin functionality by:
 * - Loading dependencies
 * - Defining locale for internationalization
 * - Registering admin and public hooks
 * - Managing plugin lifecycle
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/includes
 */
class SiteBoost {

	/**
	 * The loader that's responsible for maintaining and registering all hooks.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    SiteBoost_Loader $loader Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string $plugin_name The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string $version The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->version     = SITEBOOST_VERSION;
		$this->plugin_name = 'siteboost';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_module_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - SiteBoost_Loader: Orchestrates the hooks of the plugin.
	 * - SiteBoost_i18n: Defines internationalization functionality.
	 * - SiteBoost_Admin: Defines all hooks for the admin area.
	 * - SiteBoost_Public: Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function load_dependencies() {
		// Core classes.
		require_once SITEBOOST_PLUGIN_DIR . 'includes/class-loader.php';
		require_once SITEBOOST_PLUGIN_DIR . 'includes/class-i18n.php';
		require_once SITEBOOST_PLUGIN_DIR . 'includes/class-database.php';

		// Admin classes.
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-admin.php';
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-settings.php';
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-dashboard.php';
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-onboarding.php';
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-help-tooltips.php';
		require_once SITEBOOST_PLUGIN_DIR . 'admin/class-import-export.php';

		// Public classes.
		require_once SITEBOOST_PLUGIN_DIR . 'public/class-public.php';

		// Module classes - Performance.
		require_once SITEBOOST_PLUGIN_DIR . 'modules/performance/class-image-optimizer.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/performance/class-minifier.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/performance/class-cache-manager.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/performance/class-database-cleaner.php';

		// Module classes - Customization.
		require_once SITEBOOST_PLUGIN_DIR . 'modules/customization/class-login-customizer.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/customization/class-favicon-manager.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/customization/class-color-scheme.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/customization/class-footer-credits.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/customization/class-maintenance-mode.php';

		// Module classes - Security.
		require_once SITEBOOST_PLUGIN_DIR . 'modules/security/class-security-headers.php';

		// Module classes - Tools.
		require_once SITEBOOST_PLUGIN_DIR . 'modules/tools/class-redirect-manager.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/tools/class-contact-form.php';
		require_once SITEBOOST_PLUGIN_DIR . 'modules/tools/class-cookie-consent.php';

		// Module classes - Analytics.
		require_once SITEBOOST_PLUGIN_DIR . 'modules/analytics/class-analytics-tracker.php';

		$this->loader = new SiteBoost_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the SiteBoost_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function set_locale() {
		$plugin_i18n = new SiteBoost_i18n();
		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new SiteBoost_Admin( $this->get_plugin_name(), $this->get_version() );

		// Enqueue admin styles and scripts.
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		// Add admin menu.
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );

		// Add settings link on plugins page.
		$this->loader->add_filter( 'plugin_action_links_' . SITEBOOST_PLUGIN_BASENAME, $plugin_admin, 'add_action_links' );

		// Dashboard widget.
		$plugin_dashboard = new SiteBoost_Dashboard();
		$this->loader->add_action( 'wp_dashboard_setup', $plugin_dashboard, 'add_dashboard_widget' );

		// Import/Export functionality.
		$import_export = new SiteBoost_Import_Export();
		$this->loader->add_action( 'admin_menu', $import_export, 'add_import_export_page' );
		$this->loader->add_action( 'wp_ajax_siteboost_export_settings', $import_export, 'export_settings' );
		$this->loader->add_action( 'wp_ajax_siteboost_import_settings', $import_export, 'import_settings' );

		// Onboarding wizard.
		$onboarding = new SiteBoost_Onboarding();
		$this->loader->add_action( 'admin_menu', $onboarding, 'add_onboarding_page' );
		$this->loader->add_action( 'admin_init', $onboarding, 'check_onboarding_redirect' );
		$this->loader->add_action( 'wp_ajax_siteboost_complete_onboarding', $onboarding, 'complete_onboarding' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function define_public_hooks() {
		$plugin_public = new SiteBoost_Public( $this->get_plugin_name(), $this->get_version() );

		// Enqueue public styles and scripts.
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	/**
	 * Register all module-specific hooks.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function define_module_hooks() {
		// Performance module.
		if ( get_option( 'siteboost_lazy_load_images', true ) ) {
			$image_optimizer = new SiteBoost_Image_Optimizer();
			$this->loader->add_filter( 'the_content', $image_optimizer, 'add_lazy_loading' );
			$this->loader->add_filter( 'post_thumbnail_html', $image_optimizer, 'add_lazy_loading' );
		}

		if ( get_option( 'siteboost_minify_css', false ) || get_option( 'siteboost_minify_js', false ) ) {
			$minifier = new SiteBoost_Minifier();
			$this->loader->add_action( 'wp_enqueue_scripts', $minifier, 'minify_assets', 999 );
		}

		if ( get_option( 'siteboost_browser_cache', true ) ) {
			$cache_manager = new SiteBoost_Cache_Manager();
			$this->loader->add_action( 'send_headers', $cache_manager, 'set_cache_headers' );
		}

		// Customization module.
		$login_customizer = new SiteBoost_Login_Customizer();
		$this->loader->add_action( 'login_enqueue_scripts', $login_customizer, 'customize_login_page' );
		$this->loader->add_filter( 'login_headerurl', $login_customizer, 'login_logo_url' );

		$favicon_manager = new SiteBoost_Favicon_Manager();
		$this->loader->add_action( 'wp_head', $favicon_manager, 'add_favicon' );
		$this->loader->add_action( 'admin_head', $favicon_manager, 'add_favicon' );

		if ( get_option( 'siteboost_remove_footer_credits', false ) ) {
			$footer_credits = new SiteBoost_Footer_Credits();
			$this->loader->add_filter( 'admin_footer_text', $footer_credits, 'remove_footer_admin' );
			$this->loader->add_filter( 'update_footer', $footer_credits, 'remove_footer_version', 11 );
		}

		if ( get_option( 'siteboost_maintenance_mode', false ) ) {
			$maintenance_mode = new SiteBoost_Maintenance_Mode();
			$this->loader->add_action( 'template_redirect', $maintenance_mode, 'show_maintenance_page' );
		}

		// Security module.
		if ( get_option( 'siteboost_security_headers', true ) ) {
			$security_headers = new SiteBoost_Security_Headers();
			$this->loader->add_action( 'send_headers', $security_headers, 'add_security_headers' );
		}

		// Tools module.
		$redirect_manager = new SiteBoost_Redirect_Manager();
		$this->loader->add_action( 'template_redirect', $redirect_manager, 'handle_redirects' );

		$contact_form = new SiteBoost_Contact_Form();
		$this->loader->add_action( 'init', $contact_form, 'register_shortcode' );
		$this->loader->add_action( 'wp_ajax_siteboost_submit_form', $contact_form, 'handle_submission' );
		$this->loader->add_action( 'wp_ajax_nopriv_siteboost_submit_form', $contact_form, 'handle_submission' );

		if ( get_option( 'siteboost_cookie_consent', false ) ) {
			$cookie_consent = new SiteBoost_Cookie_Consent();
			$this->loader->add_action( 'wp_footer', $cookie_consent, 'display_banner' );
		}

		// Analytics module.
		if ( get_option( 'siteboost_analytics_enabled', true ) ) {
			$analytics_tracker = new SiteBoost_Analytics_Tracker();
			$this->loader->add_action( 'wp_footer', $analytics_tracker, 'add_tracking_script' );
			$this->loader->add_action( 'wp_ajax_siteboost_track_event', $analytics_tracker, 'track_event' );
			$this->loader->add_action( 'wp_ajax_nopriv_siteboost_track_event', $analytics_tracker, 'track_event' );
		}

		// Cron jobs.
		$database_cleaner = new SiteBoost_Database_Cleaner();
		$this->loader->add_action( 'siteboost_daily_cleanup', $database_cleaner, 'cleanup_expired_cache' );
		$this->loader->add_action( 'siteboost_weekly_optimization', $database_cleaner, 'optimize_database' );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since 1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since  1.0.0
	 * @return string The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since  1.0.0
	 * @return SiteBoost_Loader Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since  1.0.0
	 * @return string The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}
