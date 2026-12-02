<?php
/**
 * Settings storage: one option, same format in the free and Pro versions,
 * so nothing is lost when upgrading.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings helper.
 */
class IACWL_Settings {

	const OPTION = 'iacwl_settings';

	/**
	 * Cached settings.
	 *
	 * @var array|null
	 */
	private static $cache = null;

	/**
	 * True while saving values that were already sanitized.
	 *
	 * @var bool
	 */
	private static $trusted = false;

	/**
	 * Last sanitized result. WordPress may run the sanitize callback twice on
	 * the first save (update_option + add_option): the second pass returns it.
	 *
	 * @var array|null
	 */
	private static $last = null;

	/**
	 * Default values (free and Pro).
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'owners'             => array(),
			// Login.
			'login_enabled'      => 0,
			'login_logo'         => '',
			'login_logo_height'  => 84,
			'login_bg_color'     => '#f0f2f5',
			'login_bg_image'     => '',
			'login_link_home'    => 1,
			// Admin look.
			'accent'             => '',
			'menu_bg'            => '',
			'hide_wp_logo'       => 0,
			'hide_toolbar_front' => 0,
			'toolbar_icon'       => '',
			'hide_new_content'   => 0,
			'hide_search'        => 0,
			'footer_text'        => '',
			'hide_version'       => 0,
			// Menus (hidden for everyone except the owners).
			'hidden_menus'       => array(),
			// Pro.
			'role_menus'         => array(),
			'menu_renames'       => array(),
			'menu_icons'         => array(),
			'modern_ui'          => 0,
			'ui_radius'          => 10,
			'menu_logo'          => '',
			'menu_logo_height'   => 40,
			'block_hidden'       => 1,
			'clean_notices'      => 0,
			'clean_widgets'      => 0,
			'hide_screen_tabs'   => 0,
			'welcome_enabled'    => 0,
			'welcome_title'      => '',
			'welcome_text'       => '',
			'login_redirects'    => array(),
			'hide_self'          => 0,
		);
	}

	/**
	 * All settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function all() {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION, array() );
			self::$cache = wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
		}
		return self::$cache;
	}

	/**
	 * One setting.
	 *
	 * @param string $key Key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Clears the cache (after saving).
	 */
	public static function flush() {
		self::$cache = null;
	}

	/**
	 * Sanitizes a color (hex) or returns an empty string.
	 *
	 * @param mixed $value Value.
	 * @return string
	 */
	public static function color( $value ) {
		$value = sanitize_hex_color( is_string( $value ) ? trim( $value ) : '' );
		return $value ? $value : '';
	}

	/**
	 * Sanitizes a list of admin menu keys.
	 *
	 * @param mixed $list Raw list.
	 * @return array
	 */
	public static function menu_keys( $list ) {
		$out = array();
		foreach ( (array) $list as $key ) {
			$key = sanitize_text_field( wp_unslash( (string) $key ) );
			if ( '' !== $key && ! IACWL_Menus::is_protected( $key ) ) {
				$out[] = $key;
			}
		}
		return array_values( array_unique( $out ) );
	}

	/**
	 * Saves settings that were already sanitized (import, presets, activation).
	 *
	 * @param array $settings Clean settings.
	 */
	public static function save( array $settings ) {
		self::$trusted = true;
		update_option( self::OPTION, $settings );
		self::$trusted = false;
		self::flush();
	}

	/**
	 * Settings API callback. Only the sections present in the form are updated,
	 * so the rest of the stored values are kept untouched.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		if ( self::$trusted ) {
			return $input;
		}
		if ( null !== self::$last && $input === self::$last ) {
			return $input;
		}
		$input = is_array( $input ) ? $input : array();
		$old   = self::all();
		$out   = $old;

		if ( isset( $input['_s_login'] ) ) {
			$out['login_enabled']     = empty( $input['login_enabled'] ) ? 0 : 1;
			$out['login_logo']        = esc_url_raw( isset( $input['login_logo'] ) ? $input['login_logo'] : '' );
			$out['login_logo_height'] = min( 200, max( 30, absint( isset( $input['login_logo_height'] ) ? $input['login_logo_height'] : 84 ) ) );
			$out['login_bg_color']    = self::color( isset( $input['login_bg_color'] ) ? $input['login_bg_color'] : '' );
			$out['login_bg_image']    = esc_url_raw( isset( $input['login_bg_image'] ) ? $input['login_bg_image'] : '' );
			$out['login_link_home']   = empty( $input['login_link_home'] ) ? 0 : 1;
		}

		if ( isset( $input['_s_admin'] ) ) {
			$out['accent']             = self::color( isset( $input['accent'] ) ? $input['accent'] : '' );
			$out['menu_bg']            = self::color( isset( $input['menu_bg'] ) ? $input['menu_bg'] : '' );
			$out['hide_wp_logo']       = empty( $input['hide_wp_logo'] ) ? 0 : 1;
			$out['hide_toolbar_front'] = empty( $input['hide_toolbar_front'] ) ? 0 : 1;
			$out['toolbar_icon']       = esc_url_raw( isset( $input['toolbar_icon'] ) ? $input['toolbar_icon'] : '' );
			$out['hide_new_content']   = empty( $input['hide_new_content'] ) ? 0 : 1;
			$out['hide_search']        = empty( $input['hide_search'] ) ? 0 : 1;
			$out['footer_text']        = wp_kses(
				isset( $input['footer_text'] ) ? $input['footer_text'] : '',
				array(
					'a'      => array( 'href' => array(), 'target' => array() ),
					'strong' => array(),
					'em'     => array(),
				)
			);
			$out['hide_version']       = empty( $input['hide_version'] ) ? 0 : 1;
		}

		if ( isset( $input['_s_menus'] ) ) {
			$out['hidden_menus'] = self::menu_keys( isset( $input['hidden_menus'] ) ? $input['hidden_menus'] : array() );
		}

		if ( isset( $input['_s_owners'] ) ) {
			$owners = array();
			foreach ( (array) ( isset( $input['owners'] ) ? $input['owners'] : array() ) as $id ) {
				$user = get_userdata( absint( $id ) );
				if ( $user && user_can( $user, 'manage_options' ) ) {
					$owners[] = (int) $user->ID;
				}
			}
			// Never leave the settings without an owner: keep the current user.
			if ( empty( $owners ) ) {
				$owners[] = get_current_user_id();
			}
			$out['owners'] = array_values( array_unique( $owners ) );
		}

		/**
		 * Lets the Pro version sanitize its own sections.
		 *
		 * @param array $out   Sanitized settings.
		 * @param array $input Raw input.
		 * @param array $old   Previous settings.
		 */
		$out = apply_filters( 'iacwl_sanitize_settings', $out, $input, $old );

		self::flush();
		self::$last = $out;
		return $out;
	}
}
