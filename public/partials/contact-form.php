<?php
/**
 * Contact Form Template
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/public/partials
 * @since      1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

?>

<form class="siteboost-contact-form" data-form-id="<?php echo esc_attr( $form->id ); ?>">
	<input type="hidden" name="action" value="siteboost_submit_form">
	<input type="hidden" name="form_id" value="<?php echo esc_attr( $form->id ); ?>">
	<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'siteboost_public_nonce' ) ); ?>">

	<div class="siteboost-form-message" style="display: none;"></div>

	<?php foreach ( $fields as $field ) : ?>
		<div class="siteboost-form-field">
			<label class="siteboost-form-label" for="<?php echo esc_attr( $field['name'] ); ?>">
				<?php echo esc_html( $field['label'] ); ?>
				<?php if ( ! empty( $field['required'] ) ) : ?>
					<span style="color: #ef4444;">*</span>
				<?php endif; ?>
			</label>

			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea
					class="siteboost-form-textarea"
					id="<?php echo esc_attr( $field['name'] ); ?>"
					name="<?php echo esc_attr( $field['name'] ); ?>"
					placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
					<?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>
				></textarea>
			<?php else : ?>
				<input
					type="<?php echo esc_attr( $field['type'] ); ?>"
					class="siteboost-form-input"
					id="<?php echo esc_attr( $field['name'] ); ?>"
					name="<?php echo esc_attr( $field['name'] ); ?>"
					placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
					<?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>
				>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>

	<button type="submit" class="siteboost-form-submit">
		<?php echo esc_html( $settings['submit_button_text'] ?? __( 'Send Message', 'siteboost' ) ); ?>
	</button>
</form>
