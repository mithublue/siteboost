<?php
/**
 * Admin Notices Handler
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin/notices
 * @since      1.0.0
 */

/**
 * Admin Notices class.
 *
 * Handles displaying admin notices and notifications.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin/notices
 */
class SiteBoost_Admin_Notices {

	/**
	 * Initialize the class.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'admin_notices', array( $this, 'display_notices' ) );
		add_action( 'wp_ajax_siteboost_dismiss_notice', array( $this, 'dismiss_notice' ) );
	}

	/**
	 * Display admin notices.
	 *
	 * @since 1.0.0
	 */
	public function display_notices() {
		// Welcome notice (shown once after activation).
		if ( get_transient( 'siteboost_show_welcome' ) ) {
			$this->show_welcome_notice();
		}

		// Pro upgrade notice (dismissible).
		if ( ! get_option( 'siteboost_dismiss_pro_notice', false ) ) {
			$this->show_pro_upgrade_notice();
		}

		// Maintenance mode warning.
		if ( get_option( 'siteboost_maintenance_mode', false ) ) {
			$this->show_maintenance_warning();
		}
	}

	/**
	 * Show welcome notice.
	 *
	 * @since 1.0.0
	 */
	private function show_welcome_notice() {
		?>
		<div class="notice notice-success is-dismissible" style="border-left-color: #6366f1; padding: 16px;">
			<div style="display: flex; align-items: center; gap: 16px;">
				<div style="font-size: 48px;">🎉</div>
				<div>
					<h2 style="margin: 0 0 8px 0; font-size: 18px;">
						<?php esc_html_e( 'Welcome to SiteBoost!', 'siteboost' ); ?>
					</h2>
					<p style="margin: 0 0 12px 0;">
						<?php esc_html_e( 'Thank you for installing SiteBoost! Your site is now ready to be optimized.', 'siteboost' ); ?>
					</p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="button button-primary">
						<?php esc_html_e( 'Get Started →', 'siteboost' ); ?>
					</a>
					<a href="https://siteboost.com/docs" target="_blank" class="button">
						<?php esc_html_e( 'View Documentation', 'siteboost' ); ?>
					</a>
				</div>
			</div>
		</div>
		<?php
		delete_transient( 'siteboost_show_welcome' );
	}

	/**
	 * Show Pro upgrade notice.
	 *
	 * @since 1.0.0
	 */
	private function show_pro_upgrade_notice() {
		// Only show on SiteBoost pages.
		$screen = get_current_screen();
		if ( ! $screen || strpos( $screen->id, 'siteboost' ) === false ) {
			return;
		}

		?>
		<div class="notice notice-info is-dismissible siteboost-pro-notice" style="border-left-color: #f59e0b; padding: 16px; background: linear-gradient(90deg, #fffbeb 0%, #ffffff 100%);">
			<div style="display: flex; align-items: center; gap: 16px;">
				<div style="font-size: 48px;">💎</div>
				<div style="flex: 1;">
					<h2 style="margin: 0 0 8px 0; font-size: 18px; color: #92400e;">
						<?php esc_html_e( 'Unlock the Full Power of SiteBoost Pro!', 'siteboost' ); ?>
					</h2>
					<p style="margin: 0 0 12px 0; color: #78350f;">
						<?php esc_html_e( 'Get unlimited redirects, advanced forms, white-labeling, priority support, and much more.', 'siteboost' ); ?>
					</p>
					<a href="https://siteboost.com/upgrade" target="_blank" class="button button-primary" style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
						<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
					</a>
					<button type="button" class="button siteboost-dismiss-pro-notice">
						<?php esc_html_e( 'Maybe Later', 'siteboost' ); ?>
					</button>
				</div>
			</div>
		</div>
		<script>
		jQuery(document).ready(function($) {
			$('.siteboost-dismiss-pro-notice').on('click', function() {
				$.post(ajaxurl, {
					action: 'siteboost_dismiss_notice',
					notice: 'pro_upgrade',
					nonce: '<?php echo esc_js( wp_create_nonce( 'siteboost_dismiss_notice' ) ); ?>'
				});
				$('.siteboost-pro-notice').fadeOut();
			});
		});
		</script>
		<?php
	}

	/**
	 * Show maintenance mode warning.
	 *
	 * @since 1.0.0
	 */
	private function show_maintenance_warning() {
		?>
		<div class="notice notice-warning" style="border-left-color: #f59e0b; padding: 16px;">
			<div style="display: flex; align-items: center; gap: 16px;">
				<div style="font-size: 32px;">⚠️</div>
				<div>
					<h2 style="margin: 0 0 4px 0; font-size: 16px;">
						<?php esc_html_e( 'Maintenance Mode is Active', 'siteboost' ); ?>
					</h2>
					<p style="margin: 0;">
						<?php esc_html_e( 'Your site is currently showing a maintenance page to visitors. Don\'t forget to disable it when you\'re done!', 'siteboost' ); ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-customization' ) ); ?>">
							<?php esc_html_e( 'Manage Maintenance Mode →', 'siteboost' ); ?>
						</a>
					</p>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Dismiss notice via AJAX.
	 *
	 * @since 1.0.0
	 */
	public function dismiss_notice() {
		check_ajax_referer( 'siteboost_dismiss_notice', 'nonce' );

		$notice = isset( $_POST['notice'] ) ? sanitize_text_field( wp_unslash( $_POST['notice'] ) ) : '';

		if ( 'pro_upgrade' === $notice ) {
			update_option( 'siteboost_dismiss_pro_notice', true );
		}

		wp_send_json_success();
	}

	/**
	 * Add a custom notice.
	 *
	 * @since  1.0.0
	 * @param  string $message Notice message.
	 * @param  string $type    Notice type (success, error, warning, info).
	 * @param  bool   $dismissible Whether the notice is dismissible.
	 */
	public static function add_notice( $message, $type = 'info', $dismissible = true ) {
		$notices = get_transient( 'siteboost_admin_notices' );
		if ( ! is_array( $notices ) ) {
			$notices = array();
		}

		$notices[] = array(
			'message'     => $message,
			'type'        => $type,
			'dismissible' => $dismissible,
		);

		set_transient( 'siteboost_admin_notices', $notices, 60 );
	}
}

// Initialize admin notices.
new SiteBoost_Admin_Notices();
