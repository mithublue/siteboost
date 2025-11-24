<?php
/**
 * Contact Form Module
 *
 * Handles contact form display and submissions.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 * @since      1.0.0
 */

/**
 * Contact Form class.
 *
 * Manages contact form shortcode and submissions.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/tools
 */
class SiteBoost_Contact_Form {

	/**
	 * Register shortcode.
	 *
	 * @since 1.0.0
	 */
	public function register_shortcode() {
		add_shortcode( 'siteboost_contact_form', array( $this, 'render_form' ) );
	}

	/**
	 * Render contact form.
	 *
	 * @since  1.0.0
	 * @param  array $atts Shortcode attributes.
	 * @return string Form HTML.
	 */
	public function render_form( $atts ) {
		$atts = shortcode_atts( array(
			'id' => 1,
		), $atts );

		global $wpdb;
		$table = $wpdb->prefix . 'siteboost_forms';

		$form = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE id = %d AND is_active = 1",
				$atts['id']
			)
		);

		if ( ! $form ) {
			return '<p>' . esc_html__( 'Form not found.', 'siteboost' ) . '</p>';
		}

		$fields = json_decode( $form->form_fields, true );
		$settings = json_decode( $form->form_settings, true );

		ob_start();
		include SITEBOOST_PLUGIN_DIR . 'public/partials/contact-form.php';
		return ob_get_clean();
	}

	/**
	 * Handle form submission.
	 *
	 * @since 1.0.0
	 */
	public function handle_submission() {
		// Verify nonce.
		check_ajax_referer( 'siteboost_public_nonce', 'nonce' );

		$form_id = isset( $_POST['form_id'] ) ? absint( $_POST['form_id'] ) : 0;

		if ( ! $form_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid form.', 'siteboost' ) ) );
		}

		global $wpdb;
		$forms_table = $wpdb->prefix . 'siteboost_forms';
		$submissions_table = $wpdb->prefix . 'siteboost_form_submissions';

		// Get form.
		$form = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$forms_table} WHERE id = %d AND is_active = 1",
				$form_id
			)
		);

		if ( ! $form ) {
			wp_send_json_error( array( 'message' => __( 'Form not found.', 'siteboost' ) ) );
		}

		// Collect form data.
		$fields = json_decode( $form->form_fields, true );
		$submission_data = array();

		foreach ( $fields as $field ) {
			$field_name = $field['name'];
			$field_value = isset( $_POST[ $field_name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field_name ] ) ) : '';

			// Validate required fields.
			if ( ! empty( $field['required'] ) && empty( $field_value ) ) {
				wp_send_json_error( array(
					'message' => sprintf(
						/* translators: %s: field label */
						__( '%s is required.', 'siteboost' ),
						$field['label']
					),
				) );
			}

			$submission_data[ $field_name ] = $field_value;
		}

		// Get user IP and user agent.
		$user_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

		// Save submission.
		$wpdb->insert(
			$submissions_table,
			array(
				'form_id'         => $form_id,
				'submission_data' => wp_json_encode( $submission_data ),
				'user_ip'         => $user_ip,
				'user_agent'      => $user_agent,
				'is_read'         => 0,
				'is_spam'         => 0,
			),
			array( '%d', '%s', '%s', '%s', '%d', '%d' )
		);

		// Send email notification.
		$this->send_email_notification( $form, $submission_data );

		wp_send_json_success( array(
			'message' => $form->success_message,
		) );
	}

	/**
	 * Send email notification.
	 *
	 * @since 1.0.0
	 * @param object $form Form object.
	 * @param array  $data Submission data.
	 */
	private function send_email_notification( $form, $data ) {
		$to = $form->email_to;
		$subject = $form->email_subject;

		$message = "New form submission:\n\n";
		foreach ( $data as $key => $value ) {
			$message .= ucfirst( $key ) . ": " . $value . "\n";
		}

		wp_mail( $to, $subject, $message );
	}
}
