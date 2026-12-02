<?php
/**
 * Admin colors: one accent color and, optionally, the side menu background.
 * Pure CSS on top of the normal admin, so other plugins keep working.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Colors module.
 */
class IACWL_Colors {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'styles' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'toolbar_front' ), 20 );
	}

	/**
	 * Returns whether a hex color is dark.
	 *
	 * @param string $hex Color.
	 * @return bool
	 */
	public static function is_dark( $hex ) {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );
		return ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) < 150;
	}

	/**
	 * Builds the CSS.
	 *
	 * @return string
	 */
	public static function css() {
		$accent = sanitize_hex_color( IACWL_Settings::get( 'accent' ) );
		$menu   = sanitize_hex_color( IACWL_Settings::get( 'menu_bg' ) );
		$css    = '';

		if ( $accent ) {
			$on   = self::is_dark( $accent ) ? '#fff' : '#1d2327';
			$css .= sprintf(
				'#adminmenu li.current a.menu-top,#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu,#adminmenu .wp-has-current-submenu .wp-submenu .wp-submenu-head,.folded #adminmenu li.current.menu-top{background:%1$s;color:%2$s;}'
				. '#adminmenu li.current a.menu-top div.wp-menu-image:before,#adminmenu li.wp-has-current-submenu a.wp-has-current-submenu div.wp-menu-image:before{color:%2$s;}'
				. '#adminmenu .wp-submenu a:hover,#adminmenu .wp-submenu a:focus,#adminmenu li.menu-top:hover>a,#adminmenu li a:focus{color:%1$s;}'
				. '#adminmenu li.menu-top:hover div.wp-menu-image:before,#adminmenu li.opensub>a.menu-top div.wp-menu-image:before{color:%1$s;}'
				. '#adminmenu .awaiting-mod,#adminmenu .update-plugins{background:%1$s;color:%2$s;}'
				. '.wp-core-ui .button-primary{background:%1$s;border-color:%1$s;color:%2$s;}'
				. '.wp-core-ui .button-primary:hover,.wp-core-ui .button-primary:focus{background:%1$s;border-color:%1$s;color:%2$s;filter:brightness(.92);}'
				. '.wp-core-ui .button-secondary,.wp-core-ui .button:not(.button-primary){color:%1$s;border-color:%1$s;}'
				. 'a,.wp-core-ui .button-link{color:%1$s;}'
				. '#wpadminbar .ab-top-menu>li.hover>.ab-item,#wpadminbar .ab-top-menu>li:hover>.ab-item,#wpadminbar .quicklinks .menupop ul li a:hover{color:%1$s;}'
				. 'input[type=checkbox]:checked::before{filter:none;}input[type=radio]:checked::before{background:%1$s;}'
				. 'input:focus,select:focus,textarea:focus{border-color:%1$s;box-shadow:0 0 0 1px %1$s;}'
				. '.nav-tab-active,.nav-tab-active:hover{border-bottom-color:#f0f0f1;}',
				$accent,
				$on
			);
		}

		if ( $menu ) {
			$dark  = self::is_dark( $menu );
			$text  = $dark ? 'rgba(255,255,255,.85)' : '#1d2327';
			$css  .= sprintf(
				'#adminmenuback,#adminmenuwrap,#adminmenu{background:%1$s;}'
				. '#adminmenu a,#adminmenu div.wp-menu-image:before,#collapse-button{color:%2$s;}'
				. '#adminmenu .wp-submenu,#adminmenu .wp-has-current-submenu .wp-submenu,#adminmenu a.wp-has-current-submenu:focus+.wp-submenu,.folded #adminmenu .wp-has-current-submenu .wp-submenu{background:%3$s;}'
				. '#adminmenu .wp-submenu a{color:%2$s;opacity:.9;}'
				. '#adminmenu li.wp-has-submenu.wp-not-current-submenu.opensub:hover:after{border-right-color:%3$s;}',
				$menu,
				$text,
				$dark ? 'color-mix(in srgb,' . $menu . ' 80%,#000)' : 'color-mix(in srgb,' . $menu . ' 94%,#000)'
			);
			$css .= '#wpadminbar{background:' . $menu . ';}';
			if ( ! $dark ) {
				$css .= '#wpadminbar .ab-item,#wpadminbar a.ab-item,#wpadminbar>#wp-toolbar span.ab-label,#wpadminbar #adminbarsearch:before,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{color:#1d2327;}';
			}
		}

		return $css;
	}

	/**
	 * Admin CSS.
	 */
	public static function styles() {
		$css = self::css();
		if ( '' === $css ) {
			return;
		}
		wp_register_style( 'iacwl-colors', false, array(), IACWL_VERSION );
		wp_enqueue_style( 'iacwl-colors' );
		wp_add_inline_style( 'iacwl-colors', wp_strip_all_tags( $css ) );
	}

	/**
	 * Same toolbar color on the public site (only when the toolbar shows).
	 */
	public static function toolbar_front() {
		$menu = sanitize_hex_color( IACWL_Settings::get( 'menu_bg' ) );
		if ( ! $menu || ! is_admin_bar_showing() ) {
			return;
		}
		wp_register_style( 'iacwl-toolbar', false, array( 'admin-bar' ), IACWL_VERSION );
		wp_enqueue_style( 'iacwl-toolbar' );
		$css = '#wpadminbar{background:' . $menu . ';}';
		if ( ! self::is_dark( $menu ) ) {
			$css .= '#wpadminbar .ab-item,#wpadminbar a.ab-item,#wpadminbar .ab-icon:before,#wpadminbar .ab-item:before{color:#1d2327;}';
		}
		wp_add_inline_style( 'iacwl-toolbar', wp_strip_all_tags( $css ) );
	}
}
