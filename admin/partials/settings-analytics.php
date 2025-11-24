<?php
/**
 * Analytics Settings Page
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin/partials
 * @since      1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get current settings.
$analytics_enabled = get_option( 'siteboost_analytics_enabled', true );
$retention_days = get_option( 'siteboost_analytics_retention_days', 90 );

// Get analytics data.
global $wpdb;
$analytics_table = $wpdb->prefix . 'siteboost_analytics';

// Get stats for last 7 days.
$visitors_7days = $wpdb->get_var(
	"SELECT COUNT(DISTINCT session_id) FROM {$analytics_table} 
	WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
);

$page_views_7days = $wpdb->get_var(
	"SELECT COUNT(*) FROM {$analytics_table} 
	WHERE event_type = 'page_view' AND recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
);

// Get daily data for chart (last 7 days).
$daily_data = $wpdb->get_results(
	"SELECT DATE(recorded_at) as date, COUNT(*) as views, COUNT(DISTINCT session_id) as visitors
	FROM {$analytics_table}
	WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
	GROUP BY DATE(recorded_at)
	ORDER BY date ASC"
);

// Prepare chart data.
$chart_labels = array();
$chart_views = array();
$chart_visitors = array();

foreach ( $daily_data as $day ) {
	$chart_labels[] = date( 'D', strtotime( $day->date ) );
	$chart_views[] = $day->views;
	$chart_visitors[] = $day->visitors;
}

// Get top pages.
$top_pages = $wpdb->get_results(
	"SELECT page_url, COUNT(*) as views
	FROM {$analytics_table}
	WHERE event_type = 'page_view' AND recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
	GROUP BY page_url
	ORDER BY views DESC
	LIMIT 5"
);

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">📊</div>
			<div>
				<h1><?php esc_html_e( 'Analytics Dashboard', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Track your site performance and visitor statistics', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Stats Overview -->
	<div class="siteboost-stats-grid" style="margin-bottom: 24px;">
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon visitors">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
					<circle cx="9" cy="7" r="4"></circle>
					<path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
					<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Unique Visitors', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( number_format( $visitors_7days ) ); ?></div>
			<div style="font-size: 12px; color: #6b7280;"><?php esc_html_e( 'Last 7 days', 'siteboost' ); ?></div>
		</div>

		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon performance">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Page Views', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( number_format( $page_views_7days ) ); ?></div>
			<div style="font-size: 12px; color: #6b7280;"><?php esc_html_e( 'Last 7 days', 'siteboost' ); ?></div>
		</div>

		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon" style="background: linear-gradient(135deg, #ec4899, #db2777); color: white;">
				📈
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Avg. Pages/Visit', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value">
				<?php echo $visitors_7days > 0 ? esc_html( number_format( $page_views_7days / $visitors_7days, 1 ) ) : '0'; ?>
			</div>
			<div style="font-size: 12px; color: #6b7280;"><?php esc_html_e( 'Last 7 days', 'siteboost' ); ?></div>
		</div>
	</div>

	<!-- Charts -->
	<div class="siteboost-content-grid" style="margin-bottom: 24px;">
		<!-- Traffic Chart -->
		<div class="siteboost-card">
			<div class="siteboost-card-header">
				<h2 class="siteboost-card-title"><?php esc_html_e( 'Traffic Overview', 'siteboost' ); ?></h2>
			</div>
			<div style="padding: 24px;">
				<canvas id="siteboost-traffic-chart" style="max-height: 300px;"></canvas>
			</div>
		</div>

		<!-- Top Pages -->
		<div class="siteboost-card">
			<div class="siteboost-card-header">
				<h2 class="siteboost-card-title"><?php esc_html_e( 'Top Pages', 'siteboost' ); ?></h2>
			</div>
			<div style="padding: 24px;">
				<?php if ( ! empty( $top_pages ) ) : ?>
					<div style="display: flex; flex-direction: column; gap: 12px;">
						<?php foreach ( $top_pages as $index => $page ) : ?>
							<div style="display: flex; align-items: center; gap: 12px;">
								<div style="width: 32px; height: 32px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px;">
									<?php echo esc_html( $index + 1 ); ?>
								</div>
								<div style="flex: 1; min-width: 0;">
									<div style="font-size: 13px; color: #374151; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
										<?php echo esc_html( $page->page_url ); ?>
									</div>
									<div style="font-size: 12px; color: #9ca3af;">
										<?php echo esc_html( number_format( $page->views ) ); ?> <?php esc_html_e( 'views', 'siteboost' ); ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div style="text-align: center; padding: 40px; color: #9ca3af;">
						<p style="margin: 0;"><?php esc_html_e( 'No data available yet.', 'siteboost' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Settings -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Analytics Settings', 'siteboost' ); ?></h2>
		</div>

		<form method="post" id="siteboost-analytics-form">
			<input type="hidden" name="settings_group" value="analytics">

			<!-- Enable Analytics -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							📊 <?php esc_html_e( 'Enable Analytics Tracking', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Track page views and visitor statistics. Admin users are not tracked.', 'siteboost' ); ?>
						</p>
					</div>
					<label class="siteboost-toggle <?php echo $analytics_enabled ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="analytics_enabled" value="1" <?php checked( $analytics_enabled ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Data Retention -->
			<div style="padding: 24px;">
				<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
					🗄️ <?php esc_html_e( 'Data Retention', 'siteboost' ); ?>
				</h3>
				<p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'How long to keep analytics data before automatic deletion.', 'siteboost' ); ?>
				</p>
				<div style="display: flex; align-items: center; gap: 12px;">
					<input type="number" name="analytics_retention_days" value="<?php echo esc_attr( $retention_days ); ?>" 
						min="30" max="90" class="siteboost-form-input" style="width: 120px;">
					<span style="color: #6b7280;"><?php esc_html_e( 'days', 'siteboost' ); ?></span>
					<span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
						<?php esc_html_e( 'Max 90 days in free version', 'siteboost' ); ?>
					</span>
				</div>
			</div>

			<!-- Pro Features Teaser -->
			<div style="margin: 24px; padding: 24px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Unlock Advanced Analytics', 'siteboost' ); ?>
					</h3>
				</div>
				<ul style="margin: 0 0 16px 0; padding-left: 20px; color: #78350f;">
					<li><?php esc_html_e( 'Unlimited data retention', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Advanced reports and insights', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Custom date ranges and filters', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Export data to CSV/PDF', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Real-time visitor tracking', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Conversion tracking and goals', 'siteboost' ); ?></li>
				</ul>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
					<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
				</a>
			</div>

			<!-- Save Button -->
			<div style="padding: 0 24px 24px 24px;">
				<button type="submit" class="siteboost-btn siteboost-btn-primary siteboost-save-settings">
					<?php esc_html_e( 'Save Analytics Settings', 'siteboost' ); ?>
				</button>
			</div>
		</form>
	</div>

</div>

<script>
jQuery(document).ready(function($) {
	// Toggle switches
	$('.siteboost-toggle').on('click', function() {
		$(this).toggleClass('active');
		$(this).find('input[type="checkbox"]').prop('checked', $(this).hasClass('active'));
	});

	// Initialize Chart.js
	if (typeof Chart !== 'undefined') {
		var ctx = document.getElementById('siteboost-traffic-chart');
		if (ctx) {
			new Chart(ctx.getContext('2d'), {
				type: 'line',
				data: {
					labels: <?php echo wp_json_encode( $chart_labels ); ?>,
					datasets: [
						{
							label: '<?php esc_html_e( 'Page Views', 'siteboost' ); ?>',
							data: <?php echo wp_json_encode( $chart_views ); ?>,
							borderColor: '#6366f1',
							backgroundColor: 'rgba(99, 102, 241, 0.1)',
							tension: 0.4,
							fill: true
						},
						{
							label: '<?php esc_html_e( 'Unique Visitors', 'siteboost' ); ?>',
							data: <?php echo wp_json_encode( $chart_visitors ); ?>,
							borderColor: '#10b981',
							backgroundColor: 'rgba(16, 185, 129, 0.1)',
							tension: 0.4,
							fill: true
						}
					]
				},
				options: {
					responsive: true,
					maintainAspectRatio: true,
					plugins: {
						legend: {
							display: true,
							position: 'bottom'
						}
					},
					scales: {
						y: {
							beginAtZero: true,
							grid: {
								color: '#f3f4f6'
							}
						},
						x: {
							grid: {
								display: false
							}
						}
					}
				}
			});
		}
	}
});
</script>
