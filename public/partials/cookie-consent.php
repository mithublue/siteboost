<?php
/**
 * Cookie Consent Banner Template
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

<div class="siteboost-cookie-banner">
	<div class="siteboost-cookie-content">
		<div class="siteboost-cookie-text">
			<strong><?php esc_html_e( 'We use cookies', 'siteboost' ); ?></strong><br>
			<?php esc_html_e( 'This website uses cookies to ensure you get the best experience on our website.', 'siteboost' ); ?>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" style="color: #60a5fa; text-decoration: underline;">
				<?php esc_html_e( 'Learn more', 'siteboost' ); ?>
			</a>
		</div>
		<div class="siteboost-cookie-actions">
			<button class="siteboost-cookie-btn siteboost-cookie-accept">
				<?php esc_html_e( 'Accept', 'siteboost' ); ?>
			</button>
			<button class="siteboost-cookie-btn siteboost-cookie-decline">
				<?php esc_html_e( 'Decline', 'siteboost' ); ?>
			</button>
		</div>
	</div>
</div>
