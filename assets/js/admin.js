/**
 * SiteBoost Admin JavaScript
 * Handles all admin interactions and AJAX requests
 */

(function ($) {
	'use strict';

	/**
	 * Main SiteBoost Admin Object
	 */
	const SiteBoostAdmin = {

		/**
		 * Initialize
		 */
		init: function () {
			this.bindEvents();
			this.initToggles();
			this.initCharts();
			this.initColorPickers();
			this.initMediaUploader();
		},

		/**
		 * Bind event listeners
		 */
		bindEvents: function () {
			// Save settings
			$(document).on('click', '.siteboost-save-settings', this.saveSettings);

			// Module toggles
			$(document).on('click', '.siteboost-toggle', this.toggleModule);

			// Tab switching
			$(document).on('click', '.siteboost-tab', this.switchTab);

			// File upload
			$(document).on('click', '.siteboost-upload-btn', this.uploadFile);

			// Delete redirect
			$(document).on('click', '.siteboost-delete-redirect', this.deleteRedirect);

			// Test redirect
			$(document).on('click', '.siteboost-test-redirect', this.testRedirect);
		},

		/**
		 * Initialize toggle switches
		 */
		initToggles: function () {
			$('.siteboost-toggle').each(function () {
				const $toggle = $(this);
				const isActive = $toggle.data('active');

				if (isActive) {
					$toggle.addClass('active');
				}
			});
		},

		/**
		 * Initialize charts
		 */
		initCharts: function () {
			if (typeof Chart === 'undefined') {
				return;
			}

			// Analytics chart
			const analyticsCanvas = document.getElementById('siteboost-analytics-chart');
			if (analyticsCanvas) {
				const ctx = analyticsCanvas.getContext('2d');

				new Chart(ctx, {
					type: 'line',
					data: {
						labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
						datasets: [{
							label: 'Page Views',
							data: [120, 190, 150, 220, 180, 240, 200],
							borderColor: '#6366f1',
							backgroundColor: 'rgba(99, 102, 241, 0.1)',
							tension: 0.4,
							fill: true
						}]
					},
					options: {
						responsive: true,
						maintainAspectRatio: false,
						plugins: {
							legend: {
								display: false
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
		},

		/**
		 * Initialize color pickers
		 */
		initColorPickers: function () {
			if (typeof wp !== 'undefined' && wp.wpColorPicker) {
				$('.siteboost-color-picker').wpColorPicker();
			}
		},

		/**
		 * Initialize media uploader
		 */
		initMediaUploader: function () {
			// Favicon uploader
			$('#upload-favicon').on('click', function (e) {
				e.preventDefault();
				SiteBoostAdmin.openMediaUploader('siteboost_favicon_id', '#favicon-preview', function (attachment) {
					$('#favicon-preview').html('<img src="' + attachment.url + '" style="max-width: 64px; max-height: 64px; border-radius: 8px;">');
				});
			});

			// Login logo uploader
			$('#upload-logo').on('click', function (e) {
				e.preventDefault();
				SiteBoostAdmin.openMediaUploader('siteboost_login_logo_id', '#logo-preview', function (attachment) {
					$('#logo-preview').html('<img src="' + attachment.url + '" style="max-width: 160px; max-height: 80px; border-radius: 8px;">');
				});
			});
		},

		/**
		 * Open WordPress media uploader
		 */
		openMediaUploader: function (inputId, previewId, callback) {
			if (typeof wp === 'undefined' || !wp.media) {
				alert('Media uploader not available');
				return;
			}

			const mediaUploader = wp.media({
				title: 'Select or Upload File',
				button: {
					text: 'Use this file'
				},
				multiple: false
			});

			mediaUploader.on('select', function () {
				const attachment = mediaUploader.state().get('selection').first().toJSON();
				$('#' + inputId).val(attachment.id);
				if (callback) {
					callback(attachment);
				}
			});

			mediaUploader.open();
		},

		/**
		 * Toggle module on/off
		 */
		toggleModule: function (e) {
			e.preventDefault();

			const $toggle = $(this);
			const module = $toggle.data('module');
			const isActive = $toggle.hasClass('active');

			// Toggle visual state
			$toggle.toggleClass('active');

			// Save state via AJAX
			$.ajax({
				url: siteboostAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'siteboost_toggle_module',
					nonce: siteboostAdmin.nonce,
					module: module,
					active: !isActive
				},
				success: function (response) {
					if (response.success) {
						SiteBoostAdmin.showNotification('success', siteboostAdmin.translations.saved);
					} else {
						// Revert on error
						$toggle.toggleClass('active');
						SiteBoostAdmin.showNotification('error', siteboostAdmin.translations.error);
					}
				},
				error: function () {
					// Revert on error
					$toggle.toggleClass('active');
					SiteBoostAdmin.showNotification('error', siteboostAdmin.translations.error);
				}
			});
		},

		/**
		 * Save settings
		 */
		saveSettings: function (e) {
			e.preventDefault();

			const $button = $(this);
			const $form = $button.closest('form');
			const originalText = $button.text();

			// Show loading state
			$button.prop('disabled', true).html('<span class="siteboost-spinner"></span> Saving...');

			$.ajax({
				url: siteboostAdmin.ajaxUrl,
				type: 'POST',
				data: $form.serialize() + '&action=siteboost_save_settings&nonce=' + siteboostAdmin.nonce,
				success: function (response) {
					$button.prop('disabled', false).text(originalText);

					if (response.success) {
						SiteBoostAdmin.showNotification('success', siteboostAdmin.translations.saved);
					} else {
						SiteBoostAdmin.showNotification('error', response.data.message || siteboostAdmin.translations.error);
					}
				},
				error: function () {
					$button.prop('disabled', false).text(originalText);
					SiteBoostAdmin.showNotification('error', siteboostAdmin.translations.error);
				}
			});
		},

		/**
		 * Switch tabs
		 */
		switchTab: function (e) {
			e.preventDefault();

			const $tab = $(this);
			const target = $tab.data('tab');

			// Update active tab
			$('.siteboost-tab').removeClass('active');
			$tab.addClass('active');

			// Show target content
			$('.siteboost-tab-content').removeClass('active');
			$('#' + target).addClass('active');
		},

		/**
		 * Upload file
		 */
		uploadFile: function (e) {
			e.preventDefault();

			const $button = $(this);
			const targetInput = $button.data('target');

			// WordPress media uploader
			const mediaUploader = wp.media({
				title: 'Select or Upload File',
				button: {
					text: 'Use this file'
				},
				multiple: false
			});

			mediaUploader.on('select', function () {
				const attachment = mediaUploader.state().get('selection').first().toJSON();
				$('#' + targetInput).val(attachment.id);
				$button.siblings('.siteboost-preview').html('<img src="' + attachment.url + '" style="max-width: 100px; border-radius: 8px;">');
			});

			mediaUploader.open();
		},

		/**
		 * Delete redirect
		 */
		deleteRedirect: function (e) {
			e.preventDefault();

			if (!confirm(siteboostAdmin.translations.confirm)) {
				return;
			}

			const $button = $(this);
			const redirectId = $button.data('id');

			$.ajax({
				url: siteboostAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'siteboost_delete_redirect',
					nonce: siteboostAdmin.nonce,
					id: redirectId
				},
				success: function (response) {
					if (response.success) {
						$button.closest('tr').fadeOut(300, function () {
							$(this).remove();
						});
						SiteBoostAdmin.showNotification('success', 'Redirect deleted successfully');
					} else {
						SiteBoostAdmin.showNotification('error', siteboostAdmin.translations.error);
					}
				}
			});
		},

		/**
		 * Test redirect
		 */
		testRedirect: function (e) {
			e.preventDefault();

			const url = $(this).data('url');
			window.open(url, '_blank');
		},

		/**
		 * Show notification
		 */
		showNotification: function (type, message) {
			const $notification = $('<div class="siteboost-notification siteboost-notification-' + type + '">' + message + '</div>');

			$('body').append($notification);

			setTimeout(function () {
				$notification.addClass('show');
			}, 100);

			setTimeout(function () {
				$notification.removeClass('show');
				setTimeout(function () {
					$notification.remove();
				}, 300);
			}, 3000);
		}
	};

	/**
	 * Initialize on document ready
	 */
	$(document).ready(function () {
		SiteBoostAdmin.init();
	});

})(jQuery);
