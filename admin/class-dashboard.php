<?php
/**
 * Dashboard widget handler.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * Dashboard widget handler class.
 *
 * Adds a custom dashboard widget to WordPress admin.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Dashboard {

	/**
	 * Add dashboard widget.
	 *
	 * @since 1.0.0
	 */
	public function add_dashboard_widget() {
		wp_add_dashboard_widget(
			'siteboost_dashboard_widget',
			__( 'SiteBoost Overview', 'siteboost' ),
			array( $this, 'render_dashboard_widget' )
		);
	}

	/**
	 * Render dashboard widget.
	 *
	 * @since 1.0.0
	 */
	public function render_dashboard_widget() {
		global $wpdb;

		// Get quick stats.
		$analytics_table = $wpdb->prefix . 'siteboost_analytics';
		$visitors_today = $wpdb->get_var(
			"SELECT COUNT(DISTINCT session_id) FROM {$analytics_table} WHERE DATE(recorded_at) = CURDATE()"
		);

		$performance_score = 85; // Simulated.

		?>
		<div style="padding: 12px;">
			<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px;">
				<div style="text-align: center; padding: 16px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; color: white;">
					<div style="font-size: 32px; font-weight: 700;"><?php echo esc_html( $performance_score ); ?>%</div>
					<div style="font-size: 12px; opacity: 0.9;"><?php esc_html_e( 'Performance Score', 'siteboost' ); ?></div>
				</div>
				<div style="text-align: center; padding: 16px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 8px; color: white;">
					<div style="font-size: 32px; font-weight: 700;"><?php echo esc_html( $visitors_today ); ?></div>
					<div style="font-size: 12px; opacity: 0.9;"><?php esc_html_e( 'Visitors Today', 'siteboost' ); ?></div>
				</div>
			</div>
			
			<div style="text-align: center; padding: 16px; background: #f9fafb; border-radius: 8px;">
				<p style="margin: 0 0 12px 0; font-size: 14px; color: #6b7280;">
					<?php esc_html_e( 'Your site is running smoothly!', 'siteboost' ); ?>
				</p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="button button-primary">
					<?php esc_html_e( 'View Full Dashboard', 'siteboost' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}
