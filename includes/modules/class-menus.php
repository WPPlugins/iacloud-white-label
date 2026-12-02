<?php
/**
 * Hide admin menus and submenus from everyone except the owners.
 *
 * Keys: "slug" for a top-level menu, "parent::slug" for a submenu.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menus module.
 */
class IACWL_Menus {

	const SEP = '::';

	/**
	 * Menu tree as registered, before this plugin changes anything.
	 *
	 * @var array
	 */
	private static $original = array();

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'capture' ), 9990 );
		add_action( 'admin_menu', array( __CLASS__, 'hide' ), 9999 );
		add_action( 'admin_menu', array( __CLASS__, 'mark_for_owner' ), 9999 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'owner_css' ) );
	}

	/**
	 * Menus that can never be hidden (so nobody is locked out).
	 *
	 * @param string $key Menu key.
	 * @return bool
	 */
	public static function is_protected( $key ) {
		return in_array( $key, array( 'index.php', 'profile.php', 'index.php' . self::SEP . 'index.php' ), true );
	}

	/**
	 * Cleans a menu label: drops counters ("Plugins 3") and HTML.
	 *
	 * @param string $label Raw label.
	 * @return string
	 */
	public static function clean_label( $label ) {
		$label = preg_replace( '#<span[^>]*>.*?</span>#s', '', (string) $label );
		return trim( wp_strip_all_tags( $label ) );
	}

	/**
	 * Saves the menu tree as registered by WordPress and other plugins.
	 */
	public static function capture() {
		global $menu, $submenu;
		$tree  = array();
		$items = (array) $menu;
		uksort(
			$items,
			function ( $a, $b ) {
				return (float) $a <=> (float) $b;
			}
		);
		foreach ( $items as $pos => $item ) {
			if ( empty( $item[2] ) || ( isset( $item[4] ) && false !== strpos( $item[4], 'wp-menu-separator' ) ) ) {
				continue;
			}
			$slug  = $item[2];
			$label = self::clean_label( $item[0] );
			if ( '' === $label ) {
				continue;
			}
			$children = array();
			if ( ! empty( $submenu[ $slug ] ) ) {
				foreach ( $submenu[ $slug ] as $sub ) {
					$sub_label = self::clean_label( $sub[0] );
					if ( '' !== $sub_label && ! empty( $sub[2] ) ) {
						$children[ $slug . self::SEP . $sub[2] ] = $sub_label;
					}
				}
			}
			$tree[ $slug ] = array(
				'label'    => $label,
				'icon'     => isset( $item[6] ) ? $item[6] : '',
				'children' => $children,
				'pos'      => $pos,
			);
		}
		self::$original = $tree;
	}

	/**
	 * Menu tree (for the settings screen).
	 *
	 * @return array
	 */
	public static function tree() {
		return self::$original;
	}

	/**
	 * Keys hidden for the current user.
	 *
	 * @return string[]
	 */
	public static function hidden_for_current_user() {
		if ( ! IACWL_Access::restrict() ) {
			return array();
		}
		$keys = (array) IACWL_Settings::get( 'hidden_menus' );

		/**
		 * Lets the Pro version add keys (per role).
		 *
		 * @param string[] $keys Hidden keys.
		 */
		$keys = (array) apply_filters( 'iacwl_hidden_menus', $keys );

		return array_values(
			array_filter(
				array_unique( $keys ),
				function ( $key ) {
					return ! IACWL_Menus::is_protected( $key );
				}
			)
		);
	}

	/**
	 * Keys hidden for everyone else (what the owner would not see as a client).
	 *
	 * @return string[]
	 */
	public static function hidden_for_others() {
		$keys = (array) IACWL_Settings::get( 'hidden_menus' );
		/**
		 * Menus hidden for everyone else, as marked for the owners.
		 *
		 * @param string[] $keys Hidden keys.
		 */
		$keys = (array) apply_filters( 'iacwl_hidden_menus_for_others', $keys );
		return array_values( array_unique( $keys ) );
	}

	/**
	 * Owners keep every menu, but the ones hidden for everyone else are shown
	 * greyed out with a "hidden" mark, so it is clear what clients don't see.
	 */
	public static function mark_for_owner() {
		global $menu, $submenu;
		if ( ! is_user_logged_in() || IACWL_Access::restrict() ) {
			return;
		}
		$hidden = self::hidden_for_others();
		if ( empty( $hidden ) ) {
			return;
		}
		$label = esc_html__( 'Hidden for everyone else', 'iacloud-white-label' );
		foreach ( (array) $menu as $pos => $item ) {
			if ( ! empty( $item[2] ) && in_array( $item[2], $hidden, true ) ) {
				$menu[ $pos ][4] = ( isset( $item[4] ) ? $item[4] : '' ) . ' iacwl-hidden-others'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				$menu[ $pos ][0] = $item[0] . ' <span class="iacwl-hidden-mark dashicons dashicons-hidden" title="' . $label . '" aria-label="' . $label . '"></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			}
		}
		foreach ( (array) $submenu as $parent => $items ) {
			foreach ( $items as $i => $sub ) {
				if ( ! empty( $sub[2] ) && in_array( $parent . self::SEP . $sub[2], $hidden, true ) && ! in_array( $parent, $hidden, true ) ) {
					$submenu[ $parent ][ $i ][0] = '<span class="iacwl-hidden-sub">' . $sub[0] . '</span> <span class="iacwl-hidden-mark dashicons dashicons-hidden" title="' . $label . '" aria-label="' . $label . '"></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				}
			}
		}
	}

	/**
	 * Style for the greyed-out menus (owners only).
	 */
	public static function owner_css() {
		if ( IACWL_Access::restrict() || empty( self::hidden_for_others() ) ) {
			return;
		}
		wp_register_style( 'iacwl-owner', false, array(), IACWL_VERSION );
		wp_enqueue_style( 'iacwl-owner' );
		wp_add_inline_style(
			'iacwl-owner',
			'#adminmenu li.iacwl-hidden-others>a .wp-menu-name,#adminmenu li.iacwl-hidden-others>a .wp-menu-image,#adminmenu .iacwl-hidden-sub{opacity:.45;}'
			. '#adminmenu .iacwl-hidden-mark{font-size:14px;width:14px;height:14px;line-height:1;vertical-align:middle;opacity:.7;margin-left:2px;}'
		);
	}

	/**
	 * Removes the hidden menus.
	 */
	public static function hide() {
		foreach ( self::hidden_for_current_user() as $key ) {
			if ( false !== strpos( $key, self::SEP ) ) {
				list( $parent, $slug ) = explode( self::SEP, $key, 2 );
				remove_submenu_page( $parent, $slug );
			} else {
				remove_menu_page( $key );
			}
		}
	}
}
