<?php
/**
 * Dashboard Page Template
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin/partials
 * @since      1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get stats for dashboard.
global $wpdb;
$analytics_table = $wpdb->prefix . 'siteboost_analytics';
$redirects_table = $wpdb->prefix . 'siteboost_redirects';
$forms_table     = $wpdb->prefix . 'siteboost_forms';
$submissions_table = $wpdb->prefix . 'siteboost_form_submissions';

// Calculate stats.
$total_visitors = $wpdb->get_var( "SELECT COUNT(DISTINCT session_id) FROM {$analytics_table} WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)" );
$total_redirects = $wpdb->get_var( "SELECT COUNT(*) FROM {$redirects_table} WHERE is_active = 1" );
$total_forms = $wpdb->get_var( "SELECT COUNT(*) FROM {$forms_table}" );
$total_submissions = $wpdb->get_var( "SELECT COUNT(*) FROM {$submissions_table} WHERE is_read = 0" );

// Performance score (simulated for now).
$performance_score = 85;

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M12 2L4 6V14L12 18L20 14V6L12 2Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M4 6L12 10M12 10L20 6M12 10V18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>
			<div>
				<h1><?php esc_html_e( 'SiteBoost Dashboard', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Welcome back! Here\'s what\'s happening with your site.', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="https://siteboost.com/docs" target="_blank" class="siteboost-btn siteboost-btn-primary">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
					<path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
				</svg>
				<?php esc_html_e( 'Documentation', 'siteboost' ); ?>
			</a>
			<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M12 2L2 7l10 5 10-5-10-5z"></path>
					<path d="M2 17l10 5 10-5"></path>
					<path d="M2 12l10 5 10-5"></path>
				</svg>
				<?php esc_html_e( 'Upgrade to Pro', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Stats Grid -->
	<div class="siteboost-stats-grid">
		<!-- Performance Score -->
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon performance">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Performance Score', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( $performance_score ); ?>%</div>
			<div class="siteboost-stat-change positive">
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<polyline points="18 15 12 9 6 15"></polyline>
				</svg>
				<?php esc_html_e( '+12% this week', 'siteboost' ); ?>
			</div>
		</div>

		<!-- Visitors -->
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon visitors">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
					<circle cx="9" cy="7" r="4"></circle>
					<path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
					<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Unique Visitors (7 days)', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( number_format( $total_visitors ) ); ?></div>
			<div class="siteboost-stat-change positive">
				<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<polyline points="18 15 12 9 6 15"></polyline>
				</svg>
				<?php esc_html_e( '+8% from last week', 'siteboost' ); ?>
			</div>
		</div>

		<!-- Form Submissions -->
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon forms">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Unread Submissions', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( $total_submissions ); ?></div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-tools&tab=submissions' ) ); ?>" style="font-size: 13px; color: #6366f1; text-decoration: none; font-weight: 600;">
				<?php esc_html_e( 'View All →', 'siteboost' ); ?>
			</a>
		</div>

		<!-- Active Redirects -->
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon redirects">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<polyline points="17 1 21 5 17 9"></polyline>
					<path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
					<polyline points="7 23 3 19 7 15"></polyline>
					<path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
				</svg>
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Active Redirects', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo esc_html( $total_redirects ); ?> / 10</div>
			<div style="font-size: 13px; color: #6b7280;">
				<?php
				if ( $total_redirects >= 10 ) {
					echo '<span style="color: #f59e0b; font-weight: 600;">' . esc_html__( 'Limit reached', 'siteboost' ) . '</span>';
				} else {
					echo esc_html( 10 - $total_redirects ) . ' ' . esc_html__( 'remaining', 'siteboost' );
				}
				?>
			</div>
		</div>
	</div>

	<!-- Content Grid -->
	<div class="siteboost-content-grid">
		
		<!-- Quick Actions -->
		<div class="siteboost-card">
			<div class="siteboost-card-header">
				<h2 class="siteboost-card-title"><?php esc_html_e( 'Quick Actions', 'siteboost' ); ?></h2>
			</div>
			
			<div class="siteboost-module-list">
				<!-- Performance Module -->
				<div class="siteboost-module-item">
					<div class="siteboost-module-info">
						<div class="siteboost-module-icon" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
							</svg>
						</div>
						<div class="siteboost-module-details">
							<h4><?php esc_html_e( 'Performance Optimization', 'siteboost' ); ?></h4>
							<p><?php esc_html_e( 'Image lazy loading, minification, caching', 'siteboost' ); ?></p>
						</div>
					</div>
					<div class="siteboost-toggle active" data-module="performance" data-active="true"></div>
				</div>

				<!-- Customization Module -->
				<div class="siteboost-module-item">
					<div class="siteboost-module-info">
						<div class="siteboost-module-icon" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white;">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M12 2v6m0 4v10m-6-8a6 6 0 1 0 12 0 6 6 0 1 0-12 0z"></path>
							</svg>
						</div>
						<div class="siteboost-module-details">
							<h4><?php esc_html_e( 'Site Customization', 'siteboost' ); ?></h4>
							<p><?php esc_html_e( 'Login page, favicon, colors, branding', 'siteboost' ); ?></p>
						</div>
					</div>
					<div class="siteboost-toggle active" data-module="customization" data-active="true"></div>
				</div>

				<!-- Security Module -->
				<div class="siteboost-module-item">
					<div class="siteboost-module-info">
						<div class="siteboost-module-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
							</svg>
						</div>
						<div class="siteboost-module-details">
							<h4><?php esc_html_e( 'Security Headers', 'siteboost' ); ?></h4>
							<p><?php esc_html_e( 'Protect your site with security headers', 'siteboost' ); ?></p>
						</div>
					</div>
					<div class="siteboost-toggle active" data-module="security" data-active="true"></div>
				</div>

				<!-- Analytics Module -->
				<div class="siteboost-module-item">
					<div class="siteboost-module-info">
						<div class="siteboost-module-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white;">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<line x1="18" y1="20" x2="18" y2="10"></line>
								<line x1="12" y1="20" x2="12" y2="4"></line>
								<line x1="6" y1="20" x2="6" y2="14"></line>
							</svg>
						</div>
						<div class="siteboost-module-details">
							<h4><?php esc_html_e( 'Analytics Tracking', 'siteboost' ); ?></h4>
							<p><?php esc_html_e( 'Track visitors and site performance', 'siteboost' ); ?></p>
						</div>
					</div>
					<div class="siteboost-toggle active" data-module="analytics" data-active="true"></div>
				</div>
			</div>

			<div style="margin-top: 24px; padding: 20px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Unlock Premium Features', 'siteboost' ); ?>
					</h3>
				</div>
				<p style="margin: 0 0 12px 0; color: #78350f; font-size: 14px;">
					<?php esc_html_e( 'Get unlimited redirects, advanced forms, white-labeling, and priority support.', 'siteboost' ); ?>
				</p>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade" style="display: inline-flex;">
					<?php esc_html_e( 'Upgrade Now →', 'siteboost' ); ?>
				</a>
			</div>
		</div>

		<!-- Recent Activity -->
		<div class="siteboost-card">
			<div class="siteboost-card-header">
				<h2 class="siteboost-card-title"><?php esc_html_e( 'Recent Activity', 'siteboost' ); ?></h2>
			</div>
			
			<?php
			// Get recent analytics events.
			$recent_events = $wpdb->get_results(
				"SELECT event_type, page_url, recorded_at 
				FROM {$analytics_table} 
				ORDER BY recorded_at DESC 
				LIMIT 10"
			);
			?>

			<div style="display: flex; flex-direction: column; gap: 16px;">
				<?php if ( ! empty( $recent_events ) ) : ?>
					<?php foreach ( $recent_events as $event ) : ?>
						<div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f9fafb; border-radius: 8px;">
							<div style="width: 8px; height: 8px; background: #6366f1; border-radius: 50%;"></div>
							<div style="flex: 1;">
								<div style="font-size: 14px; font-weight: 600; color: #111827;">
									<?php echo esc_html( ucfirst( str_replace( '_', ' ', $event->event_type ?? '' ) ) ); ?>
								</div>
								<div style="font-size: 12px; color: #6b7280;">
									<?php echo esc_html( $event->page_url ?? '' ); ?>
								</div>
							</div>
							<div style="font-size: 12px; color: #9ca3af;">
								<?php echo esc_html( human_time_diff( strtotime( $event->recorded_at ), current_time( 'timestamp' ) ) ); ?> ago
							</div>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<div style="text-align: center; padding: 40px 20px; color: #9ca3af;">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 16px; opacity: 0.3;">
							<line x1="18" y1="20" x2="18" y2="10"></line>
							<line x1="12" y1="20" x2="12" y2="4"></line>
							<line x1="6" y1="20" x2="6" y2="14"></line>
						</svg>
						<p style="margin: 0; font-size: 14px;">
							<?php esc_html_e( 'No activity yet. Analytics will appear here once tracking is enabled.', 'siteboost' ); ?>
						</p>
					</div>
				<?php endif; ?>
			</div>
		</div>

	</div>

</div>
