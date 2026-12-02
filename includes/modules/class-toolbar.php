<?php
/**
 * Toolbar and footer: WordPress logo, front-end toolbar, footer text and version.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Toolbar and footer module.
 */
class IACWL_Toolbar {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_bar_menu', array( __CLASS__, 'toolbar' ), 999 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'icon_css' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'icon_css' ) );
		add_filter( 'show_admin_bar', array( __CLASS__, 'front_toolbar' ) );
		add_filter( 'admin_footer_text', array( __CLASS__, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( __CLASS__, 'footer_version' ), 99 );
	}

	/**
	 * Removes the WordPress logo menu.
	 *
	 * @param WP_Admin_Bar $bar Toolbar.
	 */
	public static function toolbar( $bar ) {
		if ( IACWL_Settings::get( 'hide_wp_logo' ) ) {
			$bar->remove_node( 'wp-logo' );
		}

		if ( IACWL_Settings::get( 'hide_new_content' ) && IACWL_Access::restrict() ) {
			$bar->remove_node( 'new-content' );
		}

		if ( IACWL_Settings::get( 'hide_search' ) && IACWL_Access::restrict() ) {
			$bar->remove_node( 'command-palette' );
			$bar->remove_node( 'search' );
		}

		// Toolbar shortcuts to hidden menus go away too.
		$hidden = IACWL_Menus::hidden_for_current_user();
		$map    = array(
			'edit-comments.php'            => array( 'comments' ),
			'edit.php'                     => array( 'new-post' ),
			'upload.php'                   => array( 'new-media' ),
			'edit.php?post_type=page'      => array( 'new-page' ),
			'users.php'                    => array( 'new-user' ),
			'themes.php'                   => array( 'customize', 'themes', 'widgets', 'menus', 'site-editor' ),
			'update-core.php'              => array( 'updates' ),
			'index.php::update-core.php'   => array( 'updates' ),
		);
		foreach ( $map as $key => $nodes ) {
			if ( in_array( $key, $hidden, true ) ) {
				foreach ( $nodes as $node ) {
					$bar->remove_node( $node );
				}
			}
		}
	}

	/**
	 * Own icon instead of the house next to the site name.
	 */
	public static function icon_css() {
		$icon = IACWL_Settings::get( 'toolbar_icon' );
		if ( ! $icon || ! is_admin_bar_showing() ) {
			return;
		}
		$css = sprintf(
			'#wpadminbar #wp-admin-bar-site-name>.ab-item:before{content:""!important;width:20px!important;height:20px!important;margin:6px 6px 0 0!important;padding:0!important;background:url("%1$s") center/contain no-repeat!important;-webkit-mask:none!important;mask:none!important;}'
			. '@media screen and (max-width:782px){#wpadminbar #wp-admin-bar-site-name>.ab-item:before{width:30px!important;height:30px!important;margin:8px auto 0!important;float:none!important;display:block!important;}}',
			esc_url( $icon )
		);
		wp_add_inline_style( 'admin-bar', wp_strip_all_tags( $css ) );
	}

	/**
	 * Hides the toolbar on the public site for non-owners.
	 *
	 * @param bool $show Show.
	 * @return bool
	 */
	public static function front_toolbar( $show ) {
		if ( IACWL_Settings::get( 'hide_toolbar_front' ) && IACWL_Access::restrict() ) {
			return false;
		}
		return $show;
	}

	/**
	 * Footer text on the left.
	 *
	 * @param string $text Default text.
	 * @return string
	 */
	public static function footer_text( $text ) {
		$custom = IACWL_Settings::get( 'footer_text' );
		return '' !== $custom ? $custom : $text;
	}

	/**
	 * WordPress version on the right.
	 *
	 * @param string $text Default text.
	 * @return string
	 */
	public static function footer_version( $text ) {
		return IACWL_Settings::get( 'hide_version' ) ? '' : $text;
	}
}
