<?php
/**
 * Maintenance Mode Template
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/public/partials
 * @since      1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php esc_html_e( 'Maintenance Mode', 'siteboost' ); ?> - <?php bloginfo( 'name' ); ?></title>
	<link rel="stylesheet" href="<?php echo esc_url( SITEBOOST_PLUGIN_URL . 'assets/css/frontend.css' ); ?>">
</head>
<body>
	<div class="siteboost-maintenance">
		<div class="siteboost-maintenance-content">
			<div class="siteboost-maintenance-icon">
				<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
				</svg>
			</div>
			<h1><?php esc_html_e( 'We\'ll be back soon!', 'siteboost' ); ?></h1>
			<p><?php esc_html_e( 'Our site is currently undergoing scheduled maintenance. We should be back shortly. Thank you for your patience.', 'siteboost' ); ?></p>
		</div>
	</div>
</body>
</html>
