<?php
/**
 * Onboarding Wizard
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 * @since      1.0.0
 */

/**
 * Onboarding Wizard class.
 *
 * Handles first-time setup wizard for new users.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/admin
 */
class SiteBoost_Onboarding {

	/**
	 * Add onboarding page (hidden from menu).
	 *
	 * @since 1.0.0
	 */
	public function add_onboarding_page() {
		add_submenu_page(
			null, // No parent = hidden from menu.
			__( 'Welcome to SiteBoost', 'siteboost' ),
			__( 'Welcome', 'siteboost' ),
			'manage_options',
			'siteboost-onboarding',
			array( $this, 'render_onboarding_page' )
		);
	}

	/**
	 * Check if we should redirect to onboarding.
	 *
	 * @since 1.0.0
	 */
	public function check_onboarding_redirect() {
		// Only redirect once after activation.
		if ( get_transient( 'siteboost_show_onboarding' ) ) {
			delete_transient( 'siteboost_show_onboarding' );
			
			// Don't redirect if already completed.
			if ( get_option( 'siteboost_onboarding_completed', false ) ) {
				return;
			}

			// Redirect to onboarding.
			wp_safe_redirect( admin_url( 'admin.php?page=siteboost-onboarding' ) );
			exit;
		}
	}

	/**
	 * Render onboarding page.
	 *
	 * @since 1.0.0
	 */
	public function render_onboarding_page() {
		?>
		<div class="siteboost-onboarding-wrapper">
			<div class="siteboost-onboarding-container">
				
				<!-- Step 1: Welcome -->
				<div class="siteboost-onboarding-step active" data-step="1">
					<div class="siteboost-onboarding-icon">🎉</div>
					<h1><?php esc_html_e( 'Welcome to SiteBoost!', 'siteboost' ); ?></h1>
					<p><?php esc_html_e( 'Thank you for choosing SiteBoost! Let\'s get your site optimized in just a few steps.', 'siteboost' ); ?></p>
					<div class="siteboost-onboarding-features">
						<div class="siteboost-feature-item">
							<span class="siteboost-feature-icon">⚡</span>
							<span><?php esc_html_e( 'Performance Optimization', 'siteboost' ); ?></span>
						</div>
						<div class="siteboost-feature-item">
							<span class="siteboost-feature-icon">🎨</span>
							<span><?php esc_html_e( 'Site Customization', 'siteboost' ); ?></span>
						</div>
						<div class="siteboost-feature-item">
							<span class="siteboost-feature-icon">🔒</span>
							<span><?php esc_html_e( 'Security Features', 'siteboost' ); ?></span>
						</div>
						<div class="siteboost-feature-item">
							<span class="siteboost-feature-icon">📊</span>
							<span><?php esc_html_e( 'Analytics Tracking', 'siteboost' ); ?></span>
						</div>
					</div>
					<button class="siteboost-btn siteboost-btn-primary siteboost-next-step">
						<?php esc_html_e( 'Get Started →', 'siteboost' ); ?>
					</button>
				</div>

				<!-- Step 2: Performance -->
				<div class="siteboost-onboarding-step" data-step="2">
					<div class="siteboost-onboarding-icon">⚡</div>
					<h1><?php esc_html_e( 'Optimize Performance', 'siteboost' ); ?></h1>
					<p><?php esc_html_e( 'Enable these recommended performance features to speed up your site:', 'siteboost' ); ?></p>
					<div class="siteboost-onboarding-options">
						<label class="siteboost-onboarding-option">
							<input type="checkbox" name="lazy_load" checked>
							<div>
								<strong><?php esc_html_e( 'Image Lazy Loading', 'siteboost' ); ?></strong>
								<span><?php esc_html_e( 'Load images only when visible', 'siteboost' ); ?></span>
							</div>
						</label>
						<label class="siteboost-onboarding-option">
							<input type="checkbox" name="browser_cache" checked>
							<div>
								<strong><?php esc_html_e( 'Browser Caching', 'siteboost' ); ?></strong>
								<span><?php esc_html_e( 'Store assets in visitor browsers', 'siteboost' ); ?></span>
							</div>
						</label>
						<label class="siteboost-onboarding-option">
							<input type="checkbox" name="security_headers" checked>
							<div>
								<strong><?php esc_html_e( 'Security Headers', 'siteboost' ); ?></strong>
								<span><?php esc_html_e( 'Add essential security headers', 'siteboost' ); ?></span>
							</div>
						</label>
					</div>
					<div class="siteboost-onboarding-actions">
						<button class="siteboost-btn siteboost-btn-secondary siteboost-prev-step">
							<?php esc_html_e( '← Back', 'siteboost' ); ?>
						</button>
						<button class="siteboost-btn siteboost-btn-primary siteboost-next-step">
							<?php esc_html_e( 'Continue →', 'siteboost' ); ?>
						</button>
					</div>
				</div>

				<!-- Step 3: Analytics -->
				<div class="siteboost-onboarding-step" data-step="3">
					<div class="siteboost-onboarding-icon">📊</div>
					<h1><?php esc_html_e( 'Enable Analytics', 'siteboost' ); ?></h1>
					<p><?php esc_html_e( 'Track your site visitors and performance:', 'siteboost' ); ?></p>
					<div class="siteboost-onboarding-options">
						<label class="siteboost-onboarding-option">
							<input type="checkbox" name="analytics_enabled" checked>
							<div>
								<strong><?php esc_html_e( 'Enable Analytics Tracking', 'siteboost' ); ?></strong>
								<span><?php esc_html_e( 'Track page views and visitor statistics', 'siteboost' ); ?></span>
							</div>
						</label>
						<label class="siteboost-onboarding-option">
							<input type="checkbox" name="cookie_consent">
							<div>
								<strong><?php esc_html_e( 'Cookie Consent Banner', 'siteboost' ); ?></strong>
								<span><?php esc_html_e( 'Show GDPR-compliant cookie notice', 'siteboost' ); ?></span>
							</div>
						</label>
					</div>
					<div class="siteboost-onboarding-actions">
						<button class="siteboost-btn siteboost-btn-secondary siteboost-prev-step">
							<?php esc_html_e( '← Back', 'siteboost' ); ?>
						</button>
						<button class="siteboost-btn siteboost-btn-primary siteboost-next-step">
							<?php esc_html_e( 'Continue →', 'siteboost' ); ?>
						</button>
					</div>
				</div>

				<!-- Step 4: Complete -->
				<div class="siteboost-onboarding-step" data-step="4">
					<div class="siteboost-onboarding-icon">✅</div>
					<h1><?php esc_html_e( 'All Set!', 'siteboost' ); ?></h1>
					<p><?php esc_html_e( 'Your site is now optimized with SiteBoost. You can always change these settings later.', 'siteboost' ); ?></p>
					<div class="siteboost-onboarding-next-steps">
						<h3><?php esc_html_e( 'What\'s Next?', 'siteboost' ); ?></h3>
						<ul>
							<li>✓ <?php esc_html_e( 'Explore the dashboard to see your stats', 'siteboost' ); ?></li>
							<li>✓ <?php esc_html_e( 'Customize your login page and branding', 'siteboost' ); ?></li>
							<li>✓ <?php esc_html_e( 'Set up redirects and contact forms', 'siteboost' ); ?></li>
							<li>✓ <?php esc_html_e( 'Consider upgrading to Pro for unlimited features', 'siteboost' ); ?></li>
						</ul>
					</div>
					<div class="siteboost-onboarding-actions">
						<button class="siteboost-btn siteboost-btn-secondary siteboost-prev-step">
							<?php esc_html_e( '← Back', 'siteboost' ); ?>
						</button>
						<button class="siteboost-btn siteboost-btn-primary" id="siteboost-finish-onboarding">
							<?php esc_html_e( 'Go to Dashboard →', 'siteboost' ); ?>
						</button>
					</div>
				</div>

				<!-- Progress Indicator -->
				<div class="siteboost-onboarding-progress">
					<div class="siteboost-progress-bar">
						<div class="siteboost-progress-fill" style="width: 25%;"></div>
					</div>
					<div class="siteboost-progress-text">
						<span class="siteboost-current-step">1</span> / 4
					</div>
				</div>

			</div>
		</div>

		<style>
		.siteboost-onboarding-wrapper {
			min-height: 100vh;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 40px 20px;
		}

		.siteboost-onboarding-container {
			background: white;
			border-radius: 24px;
			padding: 60px;
			max-width: 700px;
			width: 100%;
			box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
			position: relative;
		}

		.siteboost-onboarding-step {
			display: none;
			text-align: center;
			animation: fadeIn 0.5s ease-out;
		}

		.siteboost-onboarding-step.active {
			display: block;
		}

		.siteboost-onboarding-icon {
			font-size: 80px;
			margin-bottom: 24px;
		}

		.siteboost-onboarding-step h1 {
			font-size: 36px;
			font-weight: 700;
			margin: 0 0 16px 0;
			background: linear-gradient(135deg, #6366f1, #8b5cf6);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
		}

		.siteboost-onboarding-step p {
			font-size: 16px;
			color: #6b7280;
			margin: 0 0 32px 0;
			line-height: 1.6;
		}

		.siteboost-onboarding-features {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 16px;
			margin-bottom: 32px;
		}

		.siteboost-feature-item {
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 16px;
			background: #f9fafb;
			border-radius: 12px;
			font-weight: 600;
			color: #374151;
		}

		.siteboost-feature-icon {
			font-size: 24px;
		}

		.siteboost-onboarding-options {
			display: flex;
			flex-direction: column;
			gap: 12px;
			margin-bottom: 32px;
			text-align: left;
		}

		.siteboost-onboarding-option {
			display: flex;
			align-items: start;
			gap: 12px;
			padding: 16px;
			border: 2px solid #e5e7eb;
			border-radius: 12px;
			cursor: pointer;
			transition: all 0.3s;
		}

		.siteboost-onboarding-option:hover {
			border-color: #6366f1;
			background: #f9fafb;
		}

		.siteboost-onboarding-option input[type="checkbox"] {
			margin-top: 4px;
		}

		.siteboost-onboarding-option strong {
			display: block;
			color: #111827;
			margin-bottom: 4px;
		}

		.siteboost-onboarding-option span {
			display: block;
			font-size: 13px;
			color: #6b7280;
		}

		.siteboost-onboarding-actions {
			display: flex;
			justify-content: center;
			gap: 12px;
		}

		.siteboost-onboarding-next-steps {
			text-align: left;
			background: #f9fafb;
			padding: 24px;
			border-radius: 12px;
			margin-bottom: 32px;
		}

		.siteboost-onboarding-next-steps h3 {
			margin: 0 0 16px 0;
			color: #111827;
		}

		.siteboost-onboarding-next-steps ul {
			margin: 0;
			padding-left: 0;
			list-style: none;
		}

		.siteboost-onboarding-next-steps li {
			padding: 8px 0;
			color: #374151;
		}

		.siteboost-onboarding-progress {
			margin-top: 40px;
		}

		.siteboost-progress-bar {
			height: 8px;
			background: #e5e7eb;
			border-radius: 4px;
			overflow: hidden;
			margin-bottom: 8px;
		}

		.siteboost-progress-fill {
			height: 100%;
			background: linear-gradient(90deg, #6366f1, #8b5cf6);
			transition: width 0.5s ease;
		}

		.siteboost-progress-text {
			text-align: center;
			font-size: 14px;
			color: #6b7280;
			font-weight: 600;
		}

		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(20px); }
			to { opacity: 1; transform: translateY(0); }
		}
		</style>

		<script>
		jQuery(document).ready(function($) {
			var currentStep = 1;
			var totalSteps = 4;

			// Next step
			$('.siteboost-next-step').on('click', function() {
				if (currentStep < totalSteps) {
					currentStep++;
					updateStep();
				}
			});

			// Previous step
			$('.siteboost-prev-step').on('click', function() {
				if (currentStep > 1) {
					currentStep--;
					updateStep();
				}
			});

			// Update step display
			function updateStep() {
				$('.siteboost-onboarding-step').removeClass('active');
				$('.siteboost-onboarding-step[data-step="' + currentStep + '"]').addClass('active');
				
				var progress = (currentStep / totalSteps) * 100;
				$('.siteboost-progress-fill').css('width', progress + '%');
				$('.siteboost-current-step').text(currentStep);
			}

			// Finish onboarding
			$('#siteboost-finish-onboarding').on('click', function() {
				var $btn = $(this);
				$btn.prop('disabled', true).text('Saving...');

				// Collect settings
				var settings = {
					lazy_load: $('input[name="lazy_load"]').is(':checked'),
					browser_cache: $('input[name="browser_cache"]').is(':checked'),
					security_headers: $('input[name="security_headers"]').is(':checked'),
					analytics_enabled: $('input[name="analytics_enabled"]').is(':checked'),
					cookie_consent: $('input[name="cookie_consent"]').is(':checked')
				};

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: {
						action: 'siteboost_complete_onboarding',
						nonce: '<?php echo esc_js( wp_create_nonce( 'siteboost_onboarding' ) ); ?>',
						settings: settings
					},
					success: function() {
						window.location.href = '<?php echo esc_url( admin_url( 'admin.php?page=siteboost' ) ); ?>';
					}
				});
			});
		});
		</script>
		<?php
	}

	/**
	 * Complete onboarding and save settings.
	 *
	 * @since 1.0.0
	 */
	public function complete_onboarding() {
		check_ajax_referer( 'siteboost_onboarding', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		// Get settings.
		$settings = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : array();

		// Save settings.
		if ( isset( $settings['lazy_load'] ) ) {
			update_option( 'siteboost_lazy_load_images', (bool) $settings['lazy_load'] );
		}
		if ( isset( $settings['browser_cache'] ) ) {
			update_option( 'siteboost_browser_cache', (bool) $settings['browser_cache'] );
		}
		if ( isset( $settings['security_headers'] ) ) {
			update_option( 'siteboost_security_headers', (bool) $settings['security_headers'] );
		}
		if ( isset( $settings['analytics_enabled'] ) ) {
			update_option( 'siteboost_analytics_enabled', (bool) $settings['analytics_enabled'] );
		}
		if ( isset( $settings['cookie_consent'] ) ) {
			update_option( 'siteboost_cookie_consent', (bool) $settings['cookie_consent'] );
		}

		// Mark onboarding as completed.
		update_option( 'siteboost_onboarding_completed', true );

		wp_send_json_success();
	}
}
