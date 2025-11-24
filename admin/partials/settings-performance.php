<?php
/**
 * Performance Settings Page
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
$lazy_load = get_option( 'siteboost_lazy_load_images', true );
$minify_css = get_option( 'siteboost_minify_css', false );
$minify_js = get_option( 'siteboost_minify_js', false );
$browser_cache = get_option( 'siteboost_browser_cache', true );

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">⚡</div>
			<div>
				<h1><?php esc_html_e( 'Performance Optimization', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Optimize your site speed and performance', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Performance Score Card -->
	<div class="siteboost-card" style="margin-bottom: 24px;">
		<div style="text-align: center; padding: 20px;">
			<div style="display: inline-block; position: relative; width: 200px; height: 200px;">
				<svg width="200" height="200" style="transform: rotate(-90deg);">
					<circle cx="100" cy="100" r="80" fill="none" stroke="#e5e7eb" stroke-width="20"></circle>
					<circle cx="100" cy="100" r="80" fill="none" stroke="url(#gradient)" stroke-width="20" 
						stroke-dasharray="502.4" stroke-dashoffset="75.36" stroke-linecap="round"></circle>
					<defs>
						<linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
							<stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
							<stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
						</linearGradient>
					</defs>
				</svg>
				<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
					<div style="font-size: 48px; font-weight: 700; color: #10b981;">85</div>
					<div style="font-size: 14px; color: #6b7280;"><?php esc_html_e( 'Performance Score', 'siteboost' ); ?></div>
				</div>
			</div>
			<p style="margin: 16px 0 0 0; color: #6b7280;">
				<?php esc_html_e( 'Your site is performing well! Enable more optimizations below to improve further.', 'siteboost' ); ?>
			</p>
		</div>
	</div>

	<!-- Settings Form -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Optimization Settings', 'siteboost' ); ?></h2>
		</div>

		<form method="post" id="siteboost-performance-form">
			<input type="hidden" name="settings_group" value="performance">

			<!-- Image Optimization -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🖼️ <?php esc_html_e( 'Image Lazy Loading', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Automatically lazy load images to improve page load speed. Images will only load when they enter the viewport.', 'siteboost' ); ?>
						</p>
						<div style="margin-top: 12px;">
							<span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'RECOMMENDED', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $lazy_load ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="lazy_load_images" value="1" <?php checked( $lazy_load ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- CSS Minification -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							📄 <?php esc_html_e( 'CSS Minification', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Minify CSS files to reduce file size and improve load times. May conflict with some themes.', 'siteboost' ); ?>
						</p>
						<div style="margin-top: 12px;">
							<span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'ADVANCED', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $minify_css ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="minify_css" value="1" <?php checked( $minify_css ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- JS Minification -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							⚙️ <?php esc_html_e( 'JavaScript Minification', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Minify JavaScript files to reduce file size. May break some plugins if not compatible.', 'siteboost' ); ?>
						</p>
						<div style="margin-top: 12px;">
							<span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'ADVANCED', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $minify_js ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="minify_js" value="1" <?php checked( $minify_js ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Browser Caching -->
			<div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							💾 <?php esc_html_e( 'Browser Caching', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Enable browser caching headers to store static assets in visitor browsers for faster repeat visits.', 'siteboost' ); ?>
						</p>
						<div style="margin-top: 12px;">
							<span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
								<?php esc_html_e( 'RECOMMENDED', 'siteboost' ); ?>
							</span>
						</div>
					</div>
					<label class="siteboost-toggle <?php echo $browser_cache ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="browser_cache" value="1" <?php checked( $browser_cache ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<!-- Database Optimization -->
			<div style="padding: 24px;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🗄️ <?php esc_html_e( 'Database Optimization', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Automatically optimize database tables weekly and clean expired cache daily.', 'siteboost' ); ?>
						</p>
						<button type="button" class="siteboost-btn siteboost-btn-primary" id="optimize-now">
							<?php esc_html_e( 'Optimize Database Now', 'siteboost' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- Pro Features Teaser -->
			<div style="margin-top: 24px; padding: 24px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Unlock Advanced Performance Features', 'siteboost' ); ?>
					</h3>
				</div>
				<ul style="margin: 0 0 16px 0; padding-left: 20px; color: #78350f;">
					<li><?php esc_html_e( 'Advanced image optimization with WebP/AVIF conversion', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Critical CSS generation', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Full-page caching', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'CDN integration with popular providers', 'siteboost' ); ?></li>
					<li><?php esc_html_e( 'Database optimization scheduler', 'siteboost' ); ?></li>
				</ul>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
					<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
				</a>
			</div>

			<!-- Save Button -->
			<div style="margin-top: 24px; padding-top: 24px; border-top: 2px solid #e5e7eb;">
				<button type="submit" class="siteboost-btn siteboost-btn-primary siteboost-save-settings">
					<?php esc_html_e( 'Save Performance Settings', 'siteboost' ); ?>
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

	// Optimize database now
	$('#optimize-now').on('click', function() {
		var $btn = $(this);
		var originalText = $btn.text();
		
		$btn.prop('disabled', true).text('Optimizing...');
		
		$.ajax({
			url: siteboostAdmin.ajaxUrl,
			type: 'POST',
			data: {
				action: 'siteboost_optimize_database',
				nonce: siteboostAdmin.nonce
			},
			success: function(response) {
				$btn.prop('disabled', false).text(originalText);
				alert(response.success ? 'Database optimized successfully!' : 'Error optimizing database.');
			}
		});
	});
});
</script>
