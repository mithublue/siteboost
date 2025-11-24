<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for admin area.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Handles:
 * - Admin menu registration
 * - Admin assets enqueuing
 * - Settings page rendering
 * - Admin notices
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string $plugin_name The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string $version The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since 1.0.0
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since 1.0.0
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_styles( $hook ) {
		// Only load on our plugin pages.
		if ( ! $this->is_plugin_page( $hook ) ) {
			return;
		}

		// WordPress color picker.
		wp_enqueue_style( 'wp-color-picker' );

		// Tailwind CSS CDN for modern UI.
		wp_enqueue_style(
			'tailwindcss',
			'https://cdn.tailwindcss.com',
			array(),
			'3.4.1',
			'all'
		);

		// Custom admin styles.
		wp_enqueue_style(
			$this->plugin_name,
			SITEBOOST_PLUGIN_URL . 'assets/css/admin.css',
			array( 'wp-color-picker' ),
			$this->version,
			'all'
		);

		// Google Fonts for premium typography.
		wp_enqueue_style(
			'siteboost-fonts',
			'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
			array(),
			null,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since 1.0.0
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		// Only load on our plugin pages.
		if ( ! $this->is_plugin_page( $hook ) ) {
			return;
		}

		// WordPress color picker.
		wp_enqueue_script( 'wp-color-picker' );

		// Chart.js for analytics.
		wp_enqueue_script(
			'chartjs',
			'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js',
			array(),
			'4.4.0',
			true
		);

		// Custom admin scripts.
		wp_enqueue_script(
			$this->plugin_name,
			SITEBOOST_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'chartjs', 'wp-color-picker' ),
			$this->version,
			true
		);

		// Localize script with AJAX URL and nonce.
		wp_localize_script(
			$this->plugin_name,
			'siteboostAdmin',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'nonce'         => wp_create_nonce( 'siteboost_admin_nonce' ),
				'pluginUrl'     => SITEBOOST_PLUGIN_URL,
				'isPro'         => false, // Free version.
				'upgradeUrl'    => 'https://siteboost.com/upgrade',
				'translations'  => array(
					'saved'       => __( 'Settings saved successfully!', 'siteboost' ),
					'error'       => __( 'An error occurred. Please try again.', 'siteboost' ),
					'confirm'     => __( 'Are you sure?', 'siteboost' ),
					'upgradeText' => __( 'Upgrade to Pro', 'siteboost' ),
				),
			)
		);
	}

	/**
	 * Check if current page is a plugin page.
	 *
	 * @since  1.0.0
	 * @param  string $hook Current admin page hook.
	 * @return bool True if plugin page, false otherwise.
	 */
	private function is_plugin_page( $hook ) {
		$plugin_pages = array(
			'toplevel_page_siteboost',
			'siteboost_page_siteboost-performance',
			'siteboost_page_siteboost-customization',
			'siteboost_page_siteboost-security',
			'siteboost_page_siteboost-tools',
			'siteboost_page_siteboost-analytics',
			'siteboost_page_siteboost-settings',
			'siteboost_page_siteboost-import-export',
			'admin_page_siteboost-onboarding',
		);

		// Enqueue WordPress media uploader on customization page
		if ( $hook === 'siteboost_page_siteboost-customization' ) {
			wp_enqueue_media();
		}

		return in_array( $hook, $plugin_pages, true );
	}

	/**
	 * Add admin menu and submenus.
	 *
	 * @since 1.0.0
	 */
	public function add_admin_menu() {
		// Main menu.
		add_menu_page(
			__( 'SiteBoost', 'siteboost' ),
			__( 'SiteBoost', 'siteboost' ),
			'manage_options',
			'siteboost',
			array( $this, 'display_dashboard_page' ),
			$this->get_menu_icon(),
			30
		);

		// Dashboard submenu (rename first submenu).
		add_submenu_page(
			'siteboost',
			__( 'Dashboard', 'siteboost' ),
			__( 'Dashboard', 'siteboost' ),
			'manage_options',
			'siteboost',
			array( $this, 'display_dashboard_page' )
		);

		// Performance submenu.
		add_submenu_page(
			'siteboost',
			__( 'Performance', 'siteboost' ),
			__( 'Performance', 'siteboost' ),
			'manage_options',
			'siteboost-performance',
			array( $this, 'display_performance_page' )
		);

		// Customization submenu.
		add_submenu_page(
			'siteboost',
			__( 'Customization', 'siteboost' ),
			__( 'Customization', 'siteboost' ),
			'manage_options',
			'siteboost-customization',
			array( $this, 'display_customization_page' )
		);

		// Security submenu.
		add_submenu_page(
			'siteboost',
			__( 'Security', 'siteboost' ),
			__( 'Security', 'siteboost' ),
			'manage_options',
			'siteboost-security',
			array( $this, 'display_security_page' )
		);

		// Tools submenu.
		add_submenu_page(
			'siteboost',
			__( 'Tools', 'siteboost' ),
			__( 'Tools', 'siteboost' ),
			'manage_options',
			'siteboost-tools',
			array( $this, 'display_tools_page' )
		);

		// Analytics submenu.
		add_submenu_page(
			'siteboost',
			__( 'Analytics', 'siteboost' ),
			__( 'Analytics', 'siteboost' ),
			'manage_options',
			'siteboost-analytics',
			array( $this, 'display_analytics_page' )
		);

		// Settings submenu.
		add_submenu_page(
			'siteboost',
			__( 'Settings', 'siteboost' ),
			__( 'Settings', 'siteboost' ),
			'manage_options',
			'siteboost-settings',
			array( $this, 'display_settings_page' )
		);
	}

	/**
	 * Get menu icon SVG.
	 *
	 * @since  1.0.0
	 * @return string Base64 encoded SVG icon.
	 */
	private function get_menu_icon() {
		return 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEwIDJMMiA2VjE0TDEwIDE4TDE4IDE0VjZMMTAgMloiIHN0cm9rZT0iI0E3QUFBRCIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTIgNkwxMCAxME0xMCAxMEwxOCA2TTEwIDEwVjE4IiBzdHJva2U9IiNBN0FBQUQiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=';
	}

	/**
	 * Display dashboard page.
	 *
	 * @since 1.0.0
	 */
	public function display_dashboard_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/dashboard.php';
	}

	/**
	 * Display performance page.
	 *
	 * @since 1.0.0
	 */
	public function display_performance_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-performance.php';
	}

	/**
	 * Display customization page.
	 *
	 * @since 1.0.0
	 */
	public function display_customization_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-customization.php';
	}

	/**
	 * Display security page.
	 *
	 * @since 1.0.0
	 */
	public function display_security_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-security.php';
	}

	/**
	 * Display tools page.
	 *
	 * @since 1.0.0
	 */
	public function display_tools_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-tools.php';
	}

	/**
	 * Display analytics page.
	 *
	 * @since 1.0.0
	 */
	public function display_analytics_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-analytics.php';
	}

	/**
	 * Display settings page.
	 *
	 * @since 1.0.0
	 */
	public function display_settings_page() {
		require_once SITEBOOST_PLUGIN_DIR . 'admin/partials/settings-general.php';
	}

	/**
	 * Add action links to plugins page.
	 *
	 * @since  1.0.0
	 * @param  array $links Existing action links.
	 * @return array Modified action links.
	 */
	public function add_action_links( $links ) {
		$plugin_links = array(
			'<a href="' . admin_url( 'admin.php?page=siteboost-settings' ) . '">' . __( 'Settings', 'siteboost' ) . '</a>',
			'<a href="https://siteboost.com/docs" target="_blank">' . __( 'Docs', 'siteboost' ) . '</a>',
			'<a href="https://siteboost.com/upgrade" target="_blank" style="color:#f59e0b;font-weight:600;">' . __( 'Upgrade to Pro', 'siteboost' ) . '</a>',
		);

		return array_merge( $plugin_links, $links );
	}
}
