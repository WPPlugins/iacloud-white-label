<?php

/**
 * Freemius (licenses, Pro trial and checkout).
 *
 * iacwl_fs() itself is in the main file (Freemius adapts only that file).
 * This is the stand-in used while the Freemius keys are not filled in
 * (local test builds). Pro can be simulated with the IACWL_DEV_PRO constant.
 *
 * @package IacloudWhiteLabel
 */
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'IACWL_FS_Local' ) ) {
    /**
     * Stand-in used only while the Freemius SDK is not bundled.
     * Pro can be simulated on a test site with the IACWL_DEV_PRO constant.
     */
    class IACWL_FS_Local {
        /**
         * Simulated license: only on a test site with IACWL_DEV_PRO, and only
         * in the Pro build (the free build has no Pro files).
         *
         * @return bool
         */
        private function licensed() {
            return defined( 'IACWL_DEV_PRO' ) && IACWL_DEV_PRO && is_dir( IACWL_DIR . 'includes/pro' );
        }

        /**
         * Whether the site has no paid license.
         *
         * @return bool
         */
        public function is_not_paying() {
            return !$this->licensed();
        }

        /**
         * Upgrade link.
         *
         * @return string
         */
        public function get_upgrade_url() {
            return 'https://iacloud.es/plugins/white-label/';
        }

        /**
         * Freemius free/Pro switch stand-in (the main file handles it locally).
         *
         * @param bool   $is_premium Pro copy.
         * @param string $file       Main file.
         */
        public function set_basename( $is_premium, $file ) {
            unset($is_premium, $file);
        }

        /**
         * Freemius hook stand-in.
         *
         * @param string   $tag      Hook name.
         * @param callable $callback Callback.
         */
        public function add_action( $tag, $callback ) {
            unset($tag, $callback);
        }

    }

}