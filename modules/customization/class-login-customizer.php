<?php
/**
 * Login Customizer Module
 *
 * Handles custom login page styling.
 *
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 * @since      1.0.0
 */

/**
 * Login Customizer class.
 *
 * Customizes the WordPress login page with custom logo and colors.
 *
 * @since      1.0.0
 * @package    SiteBoost
 * @subpackage SiteBoost/modules/customization
 */
class SiteBoost_Login_Customizer {

	/**
	 * Initialize the login customizer.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'login_enqueue_scripts', array( $this, 'customize_login_page' ) );
		add_filter( 'login_headerurl', array( $this, 'login_logo_url' ) );
	}

	/**
	 * Customize login page.
	 *
	 * @since 1.0.0
	 */
	public function customize_login_page() {
		$logo_id = get_option( 'siteboost_login_logo_id' );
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
			body.login {
				background: linear-gradient(135deg, <?php echo esc_attr( $primary ); ?>, <?php echo esc_attr( $secondary ); ?>);
				background-attachment: fixed;
			}

			#login h1 a {
				<?php if ( $logo_id ) : ?>
					background-image: url('<?php echo esc_url( wp_get_attachment_url( $logo_id ) ); ?>');
				<?php endif; ?>
				background-size: contain;
				width: 320px;
				height: 80px;
			}

			.login form {
				border-radius: 16px;
				box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
			}

			.login form .input,
			.login input[type="text"],
			.login input[type="password"] {
				border-radius: 8px;
				border: 2px solid #e5e7eb;
				padding: 12px;
			}

			.login form .input:focus,
			.login input[type="text"]:focus,
			.login input[type="password"]:focus {
				border-color: <?php echo esc_attr( $primary ); ?>;
				box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
			}

			.wp-core-ui .button-primary {
				background: linear-gradient(135deg, <?php echo esc_attr( $primary ); ?>, <?php echo esc_attr( $secondary ); ?>);
				border: none;
				border-radius: 8px;
				padding: 12px;
				font-weight: 600;
				box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
				text-shadow: none;
			}

			.wp-core-ui .button-primary:hover {
				background: linear-gradient(135deg, <?php echo esc_attr( $secondary ); ?>, <?php echo esc_attr( $primary ); ?>);
				box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
			}

			.login #backtoblog a,
			.login #nav a {
				color: white;
				text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
			}

			.login #backtoblog a:hover,
			.login #nav a:hover {
				color: white;
				opacity: 0.8;
			}
		</style>
		<?php
	}

	/**
	 * Change login logo URL.
	 *
	 * @since  1.0.0
	 * @param  string $url Default URL.
	 * @return string Modified URL.
	 */
	public function login_logo_url( $url ) {
		return home_url();
	}
}
