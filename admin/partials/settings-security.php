<?php
/**
 * Security Settings Page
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
$security_headers = get_option( 'siteboost_security_headers', true );
$login_protection = get_option( 'siteboost_login_protection', false );

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">🔒</div>
			<div>
				<h1><?php esc_html_e( 'Security Settings', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Protect your site with security features', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Security Status -->
	<div class="siteboost-stats-grid" style="margin-bottom: 24px;">
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
				✓
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Security Headers', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo $security_headers ? esc_html__( 'Active', 'siteboost' ) : esc_html__( 'Inactive', 'siteboost' ); ?></div>
		</div>
		<div class="siteboost-stat-card">
			<div class="siteboost-stat-icon" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white;">
				🛡️
			</div>
			<div class="siteboost-stat-label"><?php esc_html_e( 'Login Protection', 'siteboost' ); ?></div>
			<div class="siteboost-stat-value"><?php echo $login_protection ? esc_html__( 'Active', 'siteboost' ) : esc_html__( 'Inactive', 'siteboost' ); ?></div>
		</div>
	</div>

	<!-- Settings Form -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Security Features', 'siteboost' ); ?></h2>
		</div>

		<form method="post" id="siteboost-security-form">
			<input type="hidden" name="settings_group" value="security">

			<!-- Security Headers -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🔐 <?php esc_html_e( 'Security Headers', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0 0 12px 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Add essential HTTP security headers to protect against common attacks.', 'siteboost' ); ?>
						</p>
						<div style="background: #f9fafb; padding: 16px; border-radius: 8px; border-left: 3px solid #6366f1;">
							<div style="font-weight: 600; margin-bottom: 8px; color: #374151; font-size: 14px;">
								<?php esc_html_e( 'Enabled Headers:', 'siteboost' ); ?>
							</div>
							<ul style="margin: 0; padding-left: 20px; color: #6b7280; font-size: 13px;">
								<li><code>X-Content-Type-Options: nosniff</code> - Prevents MIME type sniffing</li>
								<li><code>X-Frame-Options: SAMEORIGIN</code> - Prevents clickjacking</li>
								<li><code>X-XSS-Protection: 1; mode=block</code> - Enables XSS filter</li>
								<li><code>Referrer-Policy</code> - Controls referrer information</li>
								<li><code>Permissions-Policy</code> - Controls browser features</li>
							</ul>
						</div>
						<div style="margin-top: 12px;">
							<span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'HIGHLY RECOMMENDED', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $security_headers ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="security_headers" value="1" <?php checked( $security_headers ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Login Protection -->
			<div style="padding: 24px;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🔑 <?php esc_html_e( 'Basic Login Protection', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Enable basic login protection features (placeholder for Pro features).', 'siteboost' ); ?>
						</p>
						<div style="margin-top: 12px;">
							<span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'LIMITED IN FREE VERSION', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $login_protection ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="login_protection" value="1" <?php checked( $login_protection ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Pro Features Teaser -->
			<div style="margin-top: 24px; padding: 24px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Unlock Advanced Security Features', 'siteboost' ); ?>
					</h3>
				</div>
				<ul style="margin: 0 0 16px 0; padding-left: 20px; color: #78350f;">
					<li><?php esc_html_e( 'Advanced firewall with IP blocking', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Malware scanner and removal', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Two-factor authentication (2FA)', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Login attempt limiting and lockout', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Activity log and audit trail', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'File integrity monitoring', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Security notifications and alerts', 'siteboost' ); ?></li>
				</ul>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
					<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
				</a>
			</div>

			<!-- Save Button -->
			<div style="margin-top: 24px; padding-top: 24px; border-top: 2px solid #e5e7eb;">
				<button type="submit" class="siteboost-btn siteboost-btn-primary siteboost-save-settings">
					<?php esc_html_e( 'Save Security Settings', 'siteboost' ); ?>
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
});
</script>
