<?php
/**
 * Tools Settings Page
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
$cookie_consent = get_option( 'siteboost_cookie_consent', false );

// Get redirects.
global $wpdb;
$redirects_table = $wpdb->prefix . 'siteboost_redirects';
$redirects = $wpdb->get_results( "SELECT * FROM {$redirects_table} ORDER BY created_at DESC" );
$redirect_count = count( $redirects );

?>

<div class="wrap siteboost-container">
	
	<!-- Header -->
	<div class="siteboost-header">
		<div class="siteboost-header-title">
			<div class="siteboost-logo">🛠️</div>
			<div>
				<h1><?php esc_html_e( 'Tools & Utilities', 'siteboost' ); ?></h1>
				<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Manage redirects, forms, and other tools', 'siteboost' ); ?>
				</p>
			</div>
		</div>
		<div class="siteboost-header-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
				← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
			</a>
		</div>
	</div>

	<!-- Cookie Consent Settings -->
	<div class="siteboost-card" style="margin-bottom: 24px;">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Cookie Consent Banner', 'siteboost' ); ?></h2>
		</div>

		<form method="post" id="siteboost-tools-form">
			<input type="hidden" name="settings_group" value="tools">

			<div style="padding: 24px;">
				<div style="display: flex; justify-content: space-between; align-items: start;">
					<div style="flex: 1;">
						<h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 600; color: #111827;">
							🍪 <?php esc_html_e( 'Enable Cookie Consent', 'siteboost' ); ?>
						</h3>
						<p style="margin: 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Show a GDPR-compliant cookie consent banner to visitors. Required for EU compliance.', 'siteboost' ); ?>
						</p>
					</div>
					<label class="siteboost-toggle <?php echo $cookie_consent ? 'active' : ''; ?>" style="margin-left: 20px;">
						<input type="checkbox" name="cookie_consent" value="1" <?php checked( $cookie_consent ); ?> style="display: none;">
					</label>
				</div>
			</div>

			<div style="padding: 0 24px 24px 24px;">
				<button type="submit" class="siteboost-btn siteboost-btn-primary siteboost-save-settings">
					<?php esc_html_e( 'Save Settings', 'siteboost' ); ?>
				</button>
			</div>
		</form>
	</div>

	<!-- Redirect Manager -->
	<div class="siteboost-card" style="margin-bottom: 24px;">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title">
				<?php esc_html_e( 'Redirect Manager', 'siteboost' ); ?>
				<span style="font-size: 14px; font-weight: 400; color: #6b7280;">
					(<?php echo esc_html( $redirect_count ); ?> / 10 <?php esc_html_e( 'used', 'siteboost' ); ?>)
				</span>
			</h2>
			<?php if ( $redirect_count < 10 ) : ?>
				<button type="button" class="siteboost-btn siteboost-btn-primary" id="add-redirect">
					+ <?php esc_html_e( 'Add Redirect', 'siteboost' ); ?>
				</button>
			<?php else : ?>
				<span style="background: #fee2e2; color: #991b1b; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600;">
					<?php esc_html_e( 'Limit Reached - Upgrade to Pro for Unlimited', 'siteboost' ); ?>
				</span>
			<?php endif; ?>
		</div>

		<div style="padding: 24px;">
			<?php if ( ! empty( $redirects ) ) : ?>
				<table style="width: 100%; border-collapse: collapse;">
					<thead>
						<tr style="border-bottom: 2px solid #e5e7eb;">
							<th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Source URL', 'siteboost' ); ?></th>
							<th style="text-align: left; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Target URL', 'siteboost' ); ?></th>
							<th style="text-align: center; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Type', 'siteboost' ); ?></th>
							<th style="text-align: center; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Hits', 'siteboost' ); ?></th>
							<th style="text-align: center; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Status', 'siteboost' ); ?></th>
							<th style="text-align: right; padding: 12px; font-weight: 600; color: #374151;"><?php esc_html_e( 'Actions', 'siteboost' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $redirects as $redirect ) : ?>
							<tr style="border-bottom: 1px solid #f3f4f6;">
								<td style="padding: 12px; font-size: 13px; color: #374151;">
									<code style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px;"><?php echo esc_html( $redirect->source_url ); ?></code>
								</td>
								<td style="padding: 12px; font-size: 13px; color: #374151;">
									<code style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px;"><?php echo esc_html( $redirect->target_url ); ?></code>
								</td>
								<td style="padding: 12px; text-align: center;">
									<span style="background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600;">
										<?php echo esc_html( $redirect->redirect_type ); ?>
									</span>
								</td>
								<td style="padding: 12px; text-align: center; font-weight: 600; color: #6b7280;">
									<?php echo esc_html( number_format( $redirect->hit_count ) ); ?>
								</td>
								<td style="padding: 12px; text-align: center;">
									<?php if ( $redirect->is_active ) : ?>
										<span style="color: #10b981; font-weight: 600;">●</span>
									<?php else : ?>
										<span style="color: #ef4444; font-weight: 600;">●</span>
									<?php endif; ?>
								</td>
								<td style="padding: 12px; text-align: right;">
									<button type="button" class="siteboost-test-redirect" data-url="<?php echo esc_attr( $redirect->source_url ); ?>" 
										style="color: #6366f1; background: none; border: none; cursor: pointer; margin-right: 8px;">
										<?php esc_html_e( 'Test', 'siteboost' ); ?>
									</button>
									<button type="button" class="siteboost-delete-redirect" data-id="<?php echo esc_attr( $redirect->id ); ?>" 
										style="color: #ef4444; background: none; border: none; cursor: pointer;">
										<?php esc_html_e( 'Delete', 'siteboost' ); ?>
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<div style="text-align: center; padding: 40px; color: #9ca3af;">
					<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 16px; opacity: 0.3;">
						<polyline points="17 1 21 5 17 9"></polyline>
						<path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
						<polyline points="7 23 3 19 7 15"></polyline>
						<path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
					</svg>
					<p style="margin: 0; font-size: 14px;">
						<?php esc_html_e( 'No redirects yet. Click "Add Redirect" to create your first redirect.', 'siteboost' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Contact Forms -->
	<div class="siteboost-card">
		<div class="siteboost-card-header">
			<h2 class="siteboost-card-title"><?php esc_html_e( 'Contact Forms', 'siteboost' ); ?></h2>
		</div>

		<div style="padding: 24px;">
			<div style="background: #f9fafb; padding: 20px; border-radius: 8px; border-left: 3px solid #6366f1;">
				<h3 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 600; color: #374151;">
					<?php esc_html_e( 'Default Contact Form', 'siteboost' ); ?>
				</h3>
				<p style="margin: 0 0 12px 0; color: #6b7280; font-size: 14px;">
					<?php esc_html_e( 'Use this shortcode to display the contact form on any page or post:', 'siteboost' ); ?>
				</p>
				<code style="display: block; background: white; padding: 12px; border-radius: 6px; font-size: 14px; color: #6366f1; font-weight: 600;">
					[siteboost_contact_form id="1"]
				</code>
			</div>

			<div style="margin-top: 24px; padding: 20px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 12px; border-left: 4px solid #f59e0b;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
					<span class="siteboost-pro-badge">PRO</span>
					<h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #92400e;">
						<?php esc_html_e( 'Need More Forms?', 'siteboost' ); ?>
					</h3>
				</div>
				<p style="margin: 0 0 12px 0; color: #78350f; font-size: 14px;">
					<?php esc_html_e( 'Upgrade to Pro for unlimited forms, conditional logic, file uploads, and advanced features.', 'siteboost' ); ?>
				</p>
				<a href="https://siteboost.com/upgrade" target="_blank" class="siteboost-btn siteboost-btn-upgrade">
					<?php esc_html_e( 'Upgrade to Pro →', 'siteboost' ); ?>
				</a>
			</div>
		</div>
	</div>

</div>

<script>
jQuery(document).ready(function($) {
	// Toggle switches
	$('.siteboost-toggle').on('click', function() {
		$(this).toggleClass('active');
		$(this).find('input[type="checkbox"]').prop('checked', $(this).hasClass('active'));
	});

	// Add redirect modal
	$('#add-redirect').on('click', function() {
		// Create modal HTML
		var modalHtml = `
			<div class="siteboost-modal-overlay" id="redirect-modal">
				<div class="siteboost-modal">
					<div class="siteboost-modal-header">
						<h2>Add New Redirect</h2>
						<button class="siteboost-modal-close">&times;</button>
					</div>
					<div class="siteboost-modal-body">
						<div class="siteboost-form-field">
							<label>Source URL <span style="color: #ef4444;">*</span></label>
							<input type="text" id="redirect-source" class="siteboost-form-input" placeholder="/old-page">
							<small style="color: #6b7280;">The URL to redirect from (relative or absolute)</small>
						</div>
						<div class="siteboost-form-field">
							<label>Target URL <span style="color: #ef4444;">*</span></label>
							<input type="text" id="redirect-target" class="siteboost-form-input" placeholder="/new-page">
							<small style="color: #6b7280;">The URL to redirect to (relative or absolute)</small>
						</div>
						<div class="siteboost-form-field">
							<label>Redirect Type</label>
							<select id="redirect-type" class="siteboost-form-input">
								<option value="301">301 - Permanent</option>
								<option value="302">302 - Temporary</option>
								<option value="307">307 - Temporary (Preserve Method)</option>
							</select>
						</div>
					</div>
					<div class="siteboost-modal-footer">
						<button class="siteboost-btn siteboost-btn-secondary siteboost-modal-close">Cancel</button>
						<button class="siteboost-btn siteboost-btn-primary" id="save-redirect">Add Redirect</button>
					</div>
				</div>
			</div>
		`;
		
		$('body').append(modalHtml);
		
		// Close modal handlers
		$('.siteboost-modal-close').on('click', function() {
			$('#redirect-modal').fadeOut(300, function() {
				$(this).remove();
			});
		});
		
		// Save redirect
		$('#save-redirect').on('click', function() {
			var $btn = $(this);
			var originalText = $btn.text();
			
			var sourceUrl = $('#redirect-source').val().trim();
			var targetUrl = $('#redirect-target').val().trim();
			var redirectType = $('#redirect-type').val();
			
			if (!sourceUrl || !targetUrl) {
				alert('Please fill in both source and target URLs.');
				return;
			}
			
			$btn.prop('disabled', true).text('Adding...');
			
			$.ajax({
				url: siteboostAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'siteboost_add_redirect',
					nonce: siteboostAdmin.nonce,
					source_url: sourceUrl,
					target_url: targetUrl,
					redirect_type: redirectType
				},
				success: function(response) {
					$btn.prop('disabled', false).text(originalText);
					if (response.success) {
						$('#redirect-modal').fadeOut(300, function() {
							$(this).remove();
						});
						location.reload(); // Reload to show new redirect
					} else {
						alert(response.data.message);
					}
				},
				error: function() {
					$btn.prop('disabled', false).text(originalText);
					alert('An error occurred. Please try again.');
				}
			});
		});
	});
	
	// Delete redirect
	$('.siteboost-delete-redirect').on('click', function() {
		if (!confirm('Are you sure you want to delete this redirect?')) {
			return;
		}
		
		var $btn = $(this);
		var redirectId = $btn.data('id');
		
		$.ajax({
			url: siteboostAdmin.ajaxUrl,
			type: 'POST',
			data: {
				action: 'siteboost_delete_redirect',
				nonce: siteboostAdmin.nonce,
				id: redirectId
			},
			success: function(response) {
				if (response.success) {
					$btn.closest('tr').fadeOut(300, function() {
						$(this).remove();
					});
				} else {
					alert(response.data.message);
				}
			}
		});
	});
});
</script>
