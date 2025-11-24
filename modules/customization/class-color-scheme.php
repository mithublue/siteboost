<?php
/**
 * Color Scheme Module
 *
 * Handles site color scheme customization.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 * @since      1.0.0
 */

/**
 * Color Scheme class.
 *
 * Manages site color scheme.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 */
class SiteBoost_Color_Scheme {

	/**
	 * Apply color scheme.
	 *
	 * @since 1.0.0
	 */
	public function apply_color_scheme() {
		$color_scheme = get_option( 'siteboost_color_scheme', array(
			'primary'   => '#6366f1',
			'secondary' => '#8b5cf6',
			'accent'    => '#ec4899',
		) );

		// Ensure all values exist and are not null.
		$primary   = isset( $color_scheme['primary'] ) && $color_scheme['primary'] ? $color_scheme['primary'] : '#6366f1';
		$secondary = isset( $color_scheme['secondary'] ) && $color_scheme['secondary'] ? $color_scheme['secondary'] : '#8b5cf6';
		$accent    = isset( $color_scheme['accent'] ) && $color_scheme['accent'] ? $color_scheme['accent'] : '#ec4899';

		?>
		<style type="text/css">
			:root {
				--siteboost-primary: <?php echo esc_attr( $primary ); ?>;
				--siteboost-secondary: <?php echo esc_attr( $secondary ); ?>;
				--siteboost-accent: <?php echo esc_attr( $accent ); ?>;
			}
		</style>
		<?php
	}
}
