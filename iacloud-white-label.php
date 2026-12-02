<?php

/**
 * Plugin Name:       White Label by iacloud – Custom Login, Admin Branding & Hide Menus
 * Plugin URI:        https://iacloud.es/plugins/white-label/
 * Description:       Brand the WordPress admin with your logo and colors, clean it up and hide what your clients don't need.
 * Version:           0.1.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            iacloud
 * Author URI:        https://iacloud.es/plugins/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iacloud-white-label
 * Domain Path:       /languages
 *
 * @package IacloudWhiteLabel
 */
defined( 'ABSPATH' ) || exit;
// Free and Pro both installed: Freemius keeps only one of them active.
if ( function_exists( 'iacwl_fs' ) ) {
    iacwl_fs()->set_basename( '-premium' === substr( basename( __DIR__ ), -8 ), __FILE__ );
    return;
}
if ( defined( 'IACWL_VERSION' ) ) {
    // Another copy (free or Pro) is already loaded: Freemius deactivates the other one.
    return;
}
define( 'IACWL_VERSION', '0.1.1' );
define( 'IACWL_FILE', __FILE__ );
define( 'IACWL_DIR', plugin_dir_path( __FILE__ ) );
define( 'IACWL_URL', plugin_dir_url( __FILE__ ) );
define( 'IACWL_BASENAME', plugin_basename( __FILE__ ) );
require_once IACWL_DIR . 'includes/freemius.php';
if ( !function_exists( 'iacwl_fs' ) ) {
    /**
     * Returns the Freemius instance (or the local stand-in).
     *
     * The settings stay in this file because Freemius only adapts the main
     * file when it makes the free version. The public key and the gatekeeper
     * are filled in by herramientas/construir.py for the release zip; while
     * they are placeholders, the local stand-in is used.
     *
     * @return object
     */
    function iacwl_fs() {
        global $iacwl_fs;
        if ( !isset( $iacwl_fs ) ) {
            if ( 0 === strpos( 'pk_d8089d39781411033292f0bb44de5', 'pk_' ) && file_exists( IACWL_DIR . 'vendor/freemius/start.php' ) ) {
                require_once IACWL_DIR . 'vendor/freemius/start.php';
                $iacwl_fs = fs_dynamic_init( array(
                    'id'               => '46679',
                    'slug'             => 'iacloud-white-label',
                    'premium_slug'     => 'iacloud-white-label-premium',
                    'type'             => 'plugin',
                    'public_key'       => 'pk_d8089d39781411033292f0bb44de5',
                    'is_premium'       => false,
                    'premium_suffix'   => 'Pro',
                    'has_addons'       => false,
                    'has_paid_plans'   => true,
                    'is_org_compliant' => true,
                    'trial'            => array(
                        'days'               => 14,
                        'is_require_payment' => false,
                    ),
                    'menu'             => array(
                        'slug'    => 'iacloud-white-label',
                        'support' => false,
                    ),
                    'is_live'          => true,
                ) );
            } else {
                $iacwl_fs = new IACWL_FS_Local();
            }
        }
        return $iacwl_fs;
    }

    iacwl_fs();
    do_action( 'iacwl_fs_loaded' );
}
require_once IACWL_DIR . 'includes/class-settings.php';
require_once IACWL_DIR . 'includes/class-access.php';
require_once IACWL_DIR . 'includes/class-admin-page.php';
require_once IACWL_DIR . 'includes/modules/class-login.php';
require_once IACWL_DIR . 'includes/modules/class-toolbar.php';
require_once IACWL_DIR . 'includes/modules/class-colors.php';
require_once IACWL_DIR . 'includes/modules/class-menus.php';
require_once IACWL_DIR . 'includes/bootstrap.php';