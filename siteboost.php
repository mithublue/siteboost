<?php
/**
 * Plugin Name:       SiteBoost
 * Plugin URI:        https://siteboost.com
 * Description:       Boost Your WordPress Site Performance & Customization - All-in-one solution for speed optimization, customization, and essential tools.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            SiteBoost Team
 * Author URI:        https://siteboost.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       siteboost
 * Domain Path:       /languages
 *
 * @package SiteBoost
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Current plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 */
define( 'SITEBOOST_VERSION', '1.0.0' );

/**
 * Plugin database version for migrations.
 */
define( 'SITEBOOST_DB_VERSION', '1.0' );

/**
 * Plugin root file path.
 */
define( 'SITEBOOST_PLUGIN_FILE', __FILE__ );

/**
 * Plugin directory path.
 */
define( 'SITEBOOST_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'SITEBOOST_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'SITEBOOST_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Minimum WordPress version required.
 */
define( 'SITEBOOST_MIN_WP_VERSION', '5.0' );

/**
 * Minimum PHP version required.
 */
define( 'SITEBOOST_MIN_PHP_VERSION', '7.4' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-activator.php
 */
function activate_siteboost() {
	require_once SITEBOOST_PLUGIN_DIR . 'includes/class-activator.php';
	SiteBoost_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-deactivator.php
 */
function deactivate_siteboost() {
	require_once SITEBOOST_PLUGIN_DIR . 'includes/class-deactivator.php';
	SiteBoost_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_siteboost' );
register_deactivation_hook( __FILE__, 'deactivate_siteboost' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require SITEBOOST_PLUGIN_DIR . 'includes/class-siteboost.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since 1.0.0
 */
function run_siteboost() {
	$plugin = new SiteBoost();
	$plugin->run();
}

run_siteboost();
