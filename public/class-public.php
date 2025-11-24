<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/public
 * @since      1.0.0
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Handles:
 * - Public assets enqueuing
 * - Frontend functionality
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/public
 */
class SiteBoost_Public {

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
	 * @param string $plugin_name The name of the plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			SITEBOOST_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			SITEBOOST_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		// Localize script.
		wp_localize_script(
			$this->plugin_name,
			'siteboostPublic',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'siteboost_public_nonce' ),
			)
		);
	}
}
