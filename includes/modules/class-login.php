<?php
/**
 * Branded login screen: logo, background and accent color.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Login module.
 */
class IACWL_Login {

	/**
	 * Hooks.
	 */
	public static function init() {
		if ( ! IACWL_Settings::get( 'login_enabled' ) ) {
			return;
		}
		add_action( 'login_enqueue_scripts', array( __CLASS__, 'styles' ) );
		add_filter( 'login_headerurl', array( __CLASS__, 'logo_url' ) );
		add_filter( 'login_headertext', array( __CLASS__, 'logo_text' ) );
	}

	/**
	 * Logo link.
	 *
	 * @param string $url Default URL.
	 * @return string
	 */
	public static function logo_url( $url ) {
		return IACWL_Settings::get( 'login_link_home' ) ? home_url( '/' ) : $url;
	}

	/**
	 * Logo text (screen readers).
	 *
	 * @return string
	 */
	public static function logo_text() {
		return get_bloginfo( 'name' );
	}

	/**
	 * Inline CSS for the login screen.
	 */
	public static function styles() {
		$s      = IACWL_Settings::all();
		$accent = (string) sanitize_hex_color( $s['accent'] );
		$css    = '';

		// Without a logo, the site icon (Settings > General) is used if there is one.
		if ( ! $s['login_logo'] && has_site_icon() ) {
			$s['login_logo'] = get_site_icon_url( 192 );
		}

		if ( $s['login_logo'] ) {
			$h    = (int) $s['login_logo_height'];
			$css .= sprintf(
				'.login h1 a{background-image:url("%1$s");background-size:contain;background-position:center;width:100%%;max-width:320px;height:%2$dpx;}',
				esc_url( $s['login_logo'] ),
				$h
			);
		}

		$bg = 'body.login{';
		$bg_color = sanitize_hex_color( $s['login_bg_color'] );
		if ( $bg_color ) {
			$bg .= 'background-color:' . $bg_color . ';';
		}
		if ( $s['login_bg_image'] ) {
			$bg .= 'background-image:url("' . esc_url( $s['login_bg_image'] ) . '");background-size:cover;background-position:center;background-attachment:fixed;';
		}
		$css .= $bg . '}';

		$css .= '.login form{border:0;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);padding:28px 24px;}';
		$css .= '.login form .input,.login input[type=text],.login input[type=password]{border-radius:8px;}';

		if ( $s['login_bg_image'] ) {
			$css .= '.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#fff;text-shadow:0 1px 3px rgba(0,0,0,.6);}';
		}

		if ( $accent ) {
			$css .= sprintf(
				'.wp-core-ui .button-primary{background:%1$s;border-color:%1$s;border-radius:8px;}.wp-core-ui .button-primary:hover,.wp-core-ui .button-primary:focus{background:%1$s;border-color:%1$s;filter:brightness(.92);}.login input:focus{border-color:%1$s;box-shadow:0 0 0 1px %1$s;}.login .message,.login .notice,.login .success{border-left-color:%1$s;}',
				$accent
			);
		}

		wp_register_style( 'iacwl-login', false, array(), IACWL_VERSION );
		wp_enqueue_style( 'iacwl-login' );
		wp_add_inline_style( 'iacwl-login', wp_strip_all_tags( $css ) );
	}
}
