<?php

/**
 * Start-up: loads the modules, translations and the activation routine.
 * Kept apart from the main file so that a second copy (free and Pro both
 * installed) never declares the same functions twice.
 *
 * @package IacloudWhiteLabel
 */
defined( 'ABSPATH' ) || exit;
/**
 * Starts the plugin.
 */
function iacwl_boot() {
    IACWL_Admin_Page::init();
    IACWL_Login::init();
    IACWL_Toolbar::init();
    IACWL_Colors::init();
    IACWL_Menus::init();
}

add_action( 'plugins_loaded', 'iacwl_boot' );
/**
 * Loads the bundled translations (English and Spanish ship with the plugin).
 */
function iacwl_load_textdomain() {
    // Translations from translate.wordpress.org load on their own; this is the
    // fallback for the files bundled in /languages.
    $mofile = IACWL_DIR . 'languages/iacloud-white-label-' . determine_locale() . '.mo';
    if ( !is_textdomain_loaded( 'iacloud-white-label' ) && is_readable( $mofile ) ) {
        load_textdomain( 'iacloud-white-label', $mofile );
    }
}

add_action( 'init', 'iacwl_load_textdomain' );
/**
 * On activation, the user who activates the plugin becomes its first owner.
 */
function iacwl_activate() {
    $settings = get_option( IACWL_Settings::OPTION, array() );
    if ( empty( $settings['owners'] ) && get_current_user_id() ) {
        $settings = ( is_array( $settings ) ? $settings : array() );
        $settings['owners'] = array(get_current_user_id());
        IACWL_Settings::save( $settings );
    }
}

register_activation_hook( IACWL_FILE, 'iacwl_activate' );