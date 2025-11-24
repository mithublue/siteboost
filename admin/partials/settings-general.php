<?php
/**
 * General Settings Page
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin/partials
 * @since      1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">⚙️</div>
			<div>
				<h1><?php esc_html_e( 'General Settings', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Configure general plugin settings', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Plugin Info -->
	<div class="siteboost-card" style="margin-bottom: 24px;">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Plugin Information', 'siteboost' ); ?></h2>
		</div>
		<div style="padding: 24px;">
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
				<div>
					<div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;"><?php esc_html_e( 'Version', 'siteboost' ); ?></div>
					<div style="font-size: 18px; font-weight: 600; color: #111827;"><?php echo esc_html( SITEBOOST_VERSION ); ?></div>
				</div>
				<div>
					<div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;"><?php esc_html_e( 'Database Version', 'siteboost' ); ?></div>
					<div style="font-size: 18px; font-weight: 600; color: #111827;"><?php echo esc_html( get_option( 'siteboost_db_version', '1.0' ) ); ?></div>
				</div>
				<div>
					<div style="font-size: 13px; color: #6b7280; margin-bottom: 4px;"><?php esc_html_e( 'Activated On', 'siteboost' ); ?></div>
					<div style="font-size: 18px; font-weight: 600; color: #111827;">
						<?php echo esc_html( date_i18n( get_option( 'date_format' ), get_option( 'siteboost_activation_date', time() ) ) ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Quick Links -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Quick Links', 'siteboost' ); ?></h2>
		</div>
		<div style="padding: 24px;">
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-performance' ) ); ?>" 
					style="display: block; padding: 20px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; text-decoration: none; color: white; transition: transform 0.3s;">
					<div style="font-size: 32px; margin-bottom: 8px;">⚡</div>
					<div style="font-weight: 600; font-size: 16px;"><?php esc_html_e( 'Performance', 'siteboost' ); ?></div>
					<div style="font-size: 13px; opacity: 0.9;"><?php esc_html_e( 'Optimize speed', 'siteboost' ); ?></div>
				</a>

				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-customization' ) ); ?>" 
					style="display: block; padding: 20px; background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 12px; text-decoration: none; color: white; transition: transform 0.3s;">
					<div style="font-size: 32px; margin-bottom: 8px;">🎨</div>
					<div style="font-weight: 600; font-size: 16px;"><?php esc_html_e( 'Customization', 'siteboost' ); ?></div>
					<div style="font-size: 13px; opacity: 0.9;"><?php esc_html_e( 'Brand your site', 'siteboost' ); ?></div>
				</a>

				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-security' ) ); ?>" 
					style="display: block; padding: 20px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 12px; text-decoration: none; color: white; transition: transform 0.3s;">
					<div style="font-size: 32px; margin-bottom: 8px;">🔒</div>
					<div style="font-weight: 600; font-size: 16px;"><?php esc_html_e( 'Security', 'siteboost' ); ?></div>
					<div style="font-size: 13px; opacity: 0.9;"><?php esc_html_e( 'Protect your site', 'siteboost' ); ?></div>
				</a>

				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-tools' ) ); ?>" 
					style="display: block; padding: 20px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; text-decoration: none; color: white; transition: transform 0.3s;">
					<div style="font-size: 32px; margin-bottom: 8px;">🛠️</div>
					<div style="font-weight: 600; font-size: 16px;"><?php esc_html_e( 'Tools', 'siteboost' ); ?></div>
					<div style="font-size: 13px; opacity: 0.9;"><?php esc_html_e( 'Redirects & forms', 'siteboost' ); ?></div>
				</a>

				<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost-analytics' ) ); ?>" 
					style="display: block; padding: 20px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 12px; text-decoration: none; color: white; transition: transform 0.3s;">
					<div style="font-size: 32px; margin-bottom: 8px;">📊</div>
					<div style="font-weight: 600; font-size: 16px;"><?php esc_html_e( 'Analytics', 'siteboost' ); ?></div>
					<div style="font-size: 13px; opacity: 0.9;"><?php esc_html_e( 'Track visitors', 'siteboost' ); ?></div>
				</a>
			</div>
		</div>
	</div>

</div>
