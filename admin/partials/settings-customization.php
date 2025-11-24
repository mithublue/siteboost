<?php
/**
 * Customization Settings Page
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
$favicon_id = get_option( 'siteboost_favicon_id' );
$login_logo_id = get_option( 'siteboost_login_logo_id' );
$color_scheme = get_option( 'siteboost_color_scheme', array(
	'primary'   => '#6366f1',
	'secondary' => '#8b5cf6',
	'accent'    => '#ec4899',
) );
$remove_footer = get_option( 'siteboost_remove_footer_credits', false );
$maintenance_mode = get_option( 'siteboost_maintenance_mode', false );

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">🎨</div>
			<div>
				<h1><?php esc_html_e( 'Site Customization', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Customize your site appearance and branding', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Settings Form -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Branding & Appearance', 'siteboost' ); ?></h2>
		</div>

		<form method="post" id="siteboost-customization-form">
			<input type="hidden" name="settings_group" value="customization">

			<!-- Favicon -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
					🔖 <?php esc_html_e( 'Site Favicon', 'siteboost' ); ?>
				</h3>
				<p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Upload a custom favicon for your site. Recommended size: 32x32 pixels.', 'siteboost' ); ?>
				</p>
				<div style="display: flex; align-items: center; gap: 16px;">
					<div class="siteboost-preview" style="width: 64px; height: 64px; border: 2px dashed #d1d5db; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #f9fafb;">
						<?php if ( $favicon_id ) : ?>
							<img src="<?php echo esc_url( wp_get_attachment_url( $favicon_id ) ); ?>" style="max-width: 60px; max-height: 60px; border-radius: 4px;">
						<?php else : ?>
							<span style="color: #9ca3af; font-size: 12px;">No favicon</span>
						<?php endif; ?>
					</div>
					<input type="hidden" id="favicon_id" name="favicon_id" value="<?php echo esc_attr( $favicon_id ); ?>">
					<button type="button" class="siteboost-btn siteboost-btn-primary siteboost-upload-btn" data-target="favicon_id">
						<?php esc_html_e( 'Upload Favicon', 'siteboost' ); ?>
					</button>
				</div>
			</div>

			<!-- Login Logo -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
					🖼️ <?php esc_html_e( 'Custom Login Logo', 'siteboost' ); ?>
				</h3>
				<p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Replace the WordPress logo on the login page with your own. Recommended size: 320x80 pixels.', 'siteboost' ); ?>
				</p>
				<div style="display: flex; align-items: center; gap: 16px;">
					<div class="siteboost-preview" style="width: 160px; height: 80px; border: 2px dashed #d1d5db; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #f9fafb;">
						<?php if ( $login_logo_id ) : ?>
							<img src="<?php echo esc_url( wp_get_attachment_url( $login_logo_id ) ); ?>" style="max-width: 156px; max-height: 76px; border-radius: 4px;">
						<?php else : ?>
							<span style="color: #9ca3af; font-size: 12px;">No logo</span>
						<?php endif; ?>
					</div>
					<input type="hidden" id="login_logo_id" name="login_logo_id" value="<?php echo esc_attr( $login_logo_id ); ?>">
					<button type="button" class="siteboost-btn siteboost-btn-primary siteboost-upload-btn" data-target="login_logo_id">
						<?php esc_html_e( 'Upload Logo', 'siteboost' ); ?>
					</button>
				</div>
			</div>

			<!-- Color Scheme -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
					🎨 <?php esc_html_e( 'Color Scheme', 'siteboost' ); ?>
				</h3>
				<p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Customize the color scheme for your login page and admin interface.', 'siteboost' ); ?>
				</p>
				<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
					<div>
						<label style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
							<?php esc_html_e( 'Primary Color', 'siteboost' ); ?>
						</label>
						<input type="text" name="color_primary" value="<?php echo esc_attr( $color_scheme['primary'] ); ?>" 
							class="siteboost-color-picker" style="width: 100%;">
					</div>
					<div>
						<label style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
							<?php esc_html_e( 'Secondary Color', 'siteboost' ); ?>
						</label>
						<input type="text" name="color_secondary" value="<?php echo esc_attr( $color_scheme['secondary'] ); ?>" 
							class="siteboost-color-picker" style="width: 100%;">
					</div>
					<div>
						<label style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
							<?php esc_html_e( 'Accent Color', 'siteboost' ); ?>
						</label>
						<input type="text" name="color_accent" value="<?php echo esc_attr( $color_scheme['accent'] ); ?>" 
							class="siteboost-color-picker" style="width: 100%;">
					</div>
				</div>
			</div>

			<!-- Footer Credits -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🏷️ <?php esc_html_e( 'Remove Footer Credits', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Remove "Thank you for creating with WordPress" and version text from admin footer.', 'siteboost' ); ?>
						</p>
					</div>
					<label class="siteboost-toggle <?php echo $remove_footer ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="remove_footer_credits" value="1" <?php checked( $remove_footer ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Maintenance Mode -->
			<div style="padding: 24px;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🔧 <?php esc_html_e( 'Maintenance Mode', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Show a maintenance page to visitors while you work on your site. Logged-in users can still access the site.', 'siteboost' ); ?>
						</p>
						<?php if ( $maintenance_mode ) : ?>
							<div style="margin-top: 12px;">
								<span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
									⚠️ <?php esc_html_e( 'MAINTENANCE MODE ACTIVE', 'siteboost' ); ?>
								</span>
							</div>
						<?php endif; ?>
					</div>
					<label class="siteboost-toggle <?php echo $maintenance_mode ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="maintenance_mode" value="1" <?php checked( $maintenance_mode ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Pro Features Teaser -->
			<div style="margin-top: 24px; padding: 24px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Unlock Advanced Customization', 'siteboost' ); ?>
					</h3>
				</div>
				<ul style="margin: 0 0 16px 0; padding-left: 20px; color: #78350f;">
					<li><?php esc_html_e( 'Complete white-labeling (remove all SiteBoost branding)', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Custom admin dashboard builder', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Advanced login page designer with templates', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Custom admin menu editor', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Role-based customization', 'siteboost' ); ?></li>
				</ul>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
					<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
				</a>
			</div>

			<!-- Save Button -->
			<div style="margin-top: 24px; padding-top: 24px; border-top: 2px solid #e5e7eb;">
				<button type="submit" class="siteboost-btn siteboost-btn-primary siteboost-save-settings">
					<?php esc_html_e( 'Save Customization Settings', 'siteboost' ); ?>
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

	// Color pickers
	if (typeof $.fn.wpColorPicker !== 'undefined') {
		$('.siteboost-color-picker').wpColorPicker();
	}
});
</script>
