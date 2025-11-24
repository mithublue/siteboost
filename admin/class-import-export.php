<?php
/**
 * Import/Export Settings
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * Import/Export class.
 *
 * Handles settings backup and restore.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Import_Export {

	/**
	 * Add import/export page.
	 *
	 * @since 1.0.0
	 */
	public function add_import_export_page() {
		add_submenu_page(
			'siteboost',
			__( 'Import/Export Settings', 'siteboost' ),
			__( 'Import/Export', 'siteboost' ),
			'manage_options',
			'siteboost-import-export',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render import/export page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		?>
		<div class="wrap siteboost-container">
			
			<!-- Header -->
			<div class="siteboost-header">
				<div class="siteboost-header-title">
					<div class="siteboost-logo">💾</div>
					<div>
						<h1><?php esc_html_e( 'Import/Export Settings', 'siteboost' ); ?></h1>
						<p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
							<?php esc_html_e( 'Backup and restore your plugin configuration', 'siteboost' ); ?>
						</p>
					</div>
				</div>
				<div class="siteboost-header-actions">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>" class="siteboost-btn siteboost-btn-primary">
						← <?php esc_html_e( 'Back to Dashboard', 'siteboost' ); ?>
					</a>
				</div>
			</div>

			<div class="siteboost-content-grid">
				
				<!-- Export Settings -->
				<div class="siteboost-card">
					<div class="siteboost-card-header">
						<h2 class="siteboost-card-title"><?php esc_html_e( 'Export Settings', 'siteboost' ); ?></h2>
					</div>
					<div style="padding: 24px;">
						<p style="margin: 0 0 20px 0; color: #6b7280;">
							<?php esc_html_e( 'Download a JSON file containing all your SiteBoost settings. Use this to backup your configuration or transfer settings to another site.', 'siteboost' ); ?>
						</p>
						
						<div style="background: #f9fafb; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
							<h4 style="margin: 0 0 12px 0; color: #374151;"><?php esc_html_e( 'What will be exported:', 'siteboost' ); ?></h4>
							<ul style="margin: 0; padding-left: 20px; color: #6b7280;">
								<li><?php esc_html_e( 'All performance settings', 'siteboost' ); ?></li>
								<li><?php esc_html_e( 'Customization preferences', 'siteboost' ); ?></li>
								<li><?php esc_html_e( 'Security settings', 'siteboost' ); ?></li>
								<li><?php esc_html_e( 'Tools configuration', 'siteboost' ); ?></li>
								<li><?php esc_html_e( 'Analytics settings', 'siteboost' ); ?></li>
							</ul>
						</div>

						<div style="background: #fef3c7; padding: 16px; border-radius: 8px; border-left: 4px solid #f59e0b; margin-bottom: 20px;">
							<strong style="color: #92400e;"><?php esc_html_e( 'Note:', 'siteboost' ); ?></strong>
							<span style="color: #78350f;">
								<?php esc_html_e( 'Redirects, form submissions, and analytics data are not included in the export.', 'siteboost' ); ?>
							</span>
						</div>

						<button type="button" class="siteboost-btn siteboost-btn-primary" id="siteboost-export-settings">
							<?php esc_html_e( 'Export Settings', 'siteboost' ); ?>
						</button>
					</div>
				</div>

				<!-- Import Settings -->
				<div class="siteboost-card">
					<div class="siteboost-card-header">
						<h2 class="siteboost-card-title"><?php esc_html_e( 'Import Settings', 'siteboost' ); ?></h2>
					</div>
					<div style="padding: 24px;">
						<p style="margin: 0 0 20px 0; color: #6b7280;">
							<?php esc_html_e( 'Upload a previously exported JSON file to restore your settings. This will overwrite your current configuration.', 'siteboost' ); ?>
						</p>

						<div style="background: #fee2e2; padding: 16px; border-radius: 8px; border-left: 4px solid #ef4444; margin-bottom: 20px;">
							<strong style="color: #991b1b;"><?php esc_html_e( 'Warning:', 'siteboost' ); ?></strong>
							<span style="color: #7f1d1d;">
								<?php esc_html_e( 'Importing will replace all current settings. Consider exporting first as a backup.', 'siteboost' ); ?>
							</span>
						</div>

						<div style="border: 2px dashed #d1d5db; border-radius: 12px; padding: 40px; text-align: center; margin-bottom: 20px;">
							<input type="file" id="siteboost-import-file" accept=".json" style="display: none;">
							<label for="siteboost-import-file" style="cursor: pointer;">
								<div style="font-size: 48px; margin-bottom: 16px;">📁</div>
								<div style="font-weight: 600; color: #374151; margin-bottom: 8px;">
									<?php esc_html_e( 'Click to select file', 'siteboost' ); ?>
								</div>
								<div style="font-size: 13px; color: #9ca3af;">
									<?php esc_html_e( 'or drag and drop JSON file here', 'siteboost' ); ?>
								</div>
							</label>
						</div>

						<div id="siteboost-import-preview" style="display: none; background: #f9fafb; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
							<div style="display: flex; justify-content: space-between; align-items: center;">
								<div>
									<strong id="siteboost-import-filename" style="color: #374151;"></strong>
									<div style="font-size: 13px; color: #6b7280; margin-top: 4px;">
										<span id="siteboost-import-filesize"></span>
									</div>
								</div>
								<button type="button" class="siteboost-btn siteboost-btn-secondary" id="siteboost-remove-file">
									<?php esc_html_e( 'Remove', 'siteboost' ); ?>
								</button>
							</div>
						</div>

						<button type="button" class="siteboost-btn siteboost-btn-primary" id="siteboost-import-settings" disabled>
							<?php esc_html_e( 'Import Settings', 'siteboost' ); ?>
						</button>
					</div>
				</div>

			</div>
		</div>

		<script>
		jQuery(document).ready(function($) {
			var importFile = null;

			// Export settings
			$('#siteboost-export-settings').on('click', function() {
				var $btn = $(this);
				var originalText = $btn.text();
				
				$btn.prop('disabled', true).text('Exporting...');

				$.ajax({
					url: siteboostAdmin.ajaxUrl,
					type: 'POST',
					data: {
						action: 'siteboost_export_settings',
						nonce: siteboostAdmin.nonce
					},
					success: function(response) {
						$btn.prop('disabled', false).text(originalText);
						
						if (response.success) {
							// Create download
							var dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(response.data, null, 2));
							var downloadAnchorNode = document.createElement('a');
							downloadAnchorNode.setAttribute("href", dataStr);
							downloadAnchorNode.setAttribute("download", "siteboost-settings-" + Date.now() + ".json");
							document.body.appendChild(downloadAnchorNode);
							downloadAnchorNode.click();
							downloadAnchorNode.remove();
						} else {
							alert('Export failed. Please try again.');
						}
					}
				});
			});

			// File selection
			$('#siteboost-import-file').on('change', function(e) {
				var file = e.target.files[0];
				if (file) {
					handleFile(file);
				}
			});

			// Remove file
			$('#siteboost-remove-file').on('click', function() {
				importFile = null;
				$('#siteboost-import-file').val('');
				$('#siteboost-import-preview').hide();
				$('#siteboost-import-settings').prop('disabled', true);
			});

			// Handle file
			function handleFile(file) {
				if (file.type !== 'application/json') {
					alert('Please select a JSON file.');
					return;
				}

				importFile = file;
				$('#siteboost-import-filename').text(file.name);
				$('#siteboost-import-filesize').text((file.size / 1024).toFixed(2) + ' KB');
				$('#siteboost-import-preview').show();
				$('#siteboost-import-settings').prop('disabled', false);
			}

			// Import settings
			$('#siteboost-import-settings').on('click', function() {
				if (!importFile) {
					return;
				}

				if (!confirm('Are you sure? This will replace all current settings.')) {
					return;
				}

				var $btn = $(this);
				var originalText = $btn.text();
				$btn.prop('disabled', true).text('Importing...');

				var reader = new FileReader();
				reader.onload = function(e) {
					try {
						var settings = JSON.parse(e.target.result);
						
						$.ajax({
							url: siteboostAdmin.ajaxUrl,
							type: 'POST',
							data: {
								action: 'siteboost_import_settings',
								nonce: siteboostAdmin.nonce,
								settings: JSON.stringify(settings)
							},
							success: function(response) {
								$btn.prop('disabled', false).text(originalText);
								
								if (response.success) {
									alert('Settings imported successfully!');
									location.reload();
								} else {
									alert('Import failed: ' + response.data.message);
								}
							}
						});
					} catch (error) {
						$btn.prop('disabled', false).text(originalText);
						alert('Invalid JSON file.');
					}
				};
				reader.readAsText(importFile);
			});
		});
		</script>
		<?php
	}

	/**
	 * Export settings via AJAX.
	 *
	 * @since 1.0.0
	 */
	public function export_settings() {
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		// Collect all settings.
		$settings = array(
			'version'     => SITEBOOST_VERSION,
			'exported_at' => current_time( 'mysql' ),
			'settings'    => array(
				// Performance.
				'lazy_load_images'    => get_option( 'siteboost_lazy_load_images', true ),
				'minify_css'          => get_option( 'siteboost_minify_css', false ),
				'minify_js'           => get_option( 'siteboost_minify_js', false ),
				'browser_cache'       => get_option( 'siteboost_browser_cache', true ),

				// Customization.
				'favicon_id'          => get_option( 'siteboost_favicon_id' ),
				'login_logo_id'       => get_option( 'siteboost_login_logo_id' ),
				'color_scheme'        => get_option( 'siteboost_color_scheme' ),
				'remove_footer_credits' => get_option( 'siteboost_remove_footer_credits', false ),
				'maintenance_mode'    => get_option( 'siteboost_maintenance_mode', false ),

				// Security.
				'security_headers'    => get_option( 'siteboost_security_headers', true ),
				'login_protection'    => get_option( 'siteboost_login_protection', false ),

				// Tools.
				'cookie_consent'      => get_option( 'siteboost_cookie_consent', false ),

				// Analytics.
				'analytics_enabled'   => get_option( 'siteboost_analytics_enabled', true ),
				'analytics_retention_days' => get_option( 'siteboost_analytics_retention_days', 90 ),
			),
		);

		wp_send_json_success( $settings );
	}

	/**
	 * Import settings via AJAX.
	 *
	 * @since 1.0.0
	 */
	public function import_settings() {
		check_ajax_referer( 'siteboost_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'siteboost' ) ) );
		}

		$settings_json = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : '';
		
		if ( empty( $settings_json ) ) {
			wp_send_json_error( array( 'message' => __( 'No settings provided.', 'siteboost' ) ) );
		}

		$data = json_decode( $settings_json, true );

		if ( ! isset( $data['settings'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid settings format.', 'siteboost' ) ) );
		}

		$settings = $data['settings'];

		// Import each setting.
		foreach ( $settings as $key => $value ) {
			update_option( 'siteboost_' . $key, $value );
		}

		wp_send_json_success( array( 'message' => __( 'Settings imported successfully!', 'siteboost' ) ) );
	}
}

// Initialize import/export.
new SiteBoost_Import_Export();
