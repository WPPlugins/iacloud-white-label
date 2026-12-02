<?php
/**
 * Who is the "owner" (the agency or the person who set the site up).
 * Owners always see the full admin; everything this plugin hides applies to
 * everyone else, administrators included (many clients get an admin account).
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Access helper.
 */
class IACWL_Access {

	/**
	 * Valid owner IDs (users that still exist and can manage options).
	 *
	 * @return int[]
	 */
	public static function owners() {
		$ids = array();
		foreach ( (array) IACWL_Settings::get( 'owners' ) as $id ) {
			$user = get_userdata( absint( $id ) );
			if ( $user && user_can( $user, 'manage_options' ) ) {
				$ids[] = (int) $user->ID;
			}
		}
		return $ids;
	}

	/**
	 * Whether a user is an owner. If no valid owner exists (for example the
	 * owner account was deleted), every administrator counts as owner, so
	 * nobody can be locked out.
	 *
	 * @param int $user_id User ID (current user by default).
	 * @return bool
	 */
	public static function is_owner( $user_id = 0 ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}
		/**
		 * True while an owner is previewing the admin as another role (Pro):
		 * then everything hidden applies to them too.
		 *
		 * @param bool $viewing Viewing as another role.
		 * @param int  $user_id User ID.
		 */
		if ( apply_filters( 'iacwl_viewing_as', false, $user_id ) ) {
			return false;
		}
		if ( defined( 'IACWL_UNLOCK' ) && IACWL_UNLOCK && user_can( $user_id, 'manage_options' ) ) {
			return true;
		}
		$owners = self::owners();
		if ( empty( $owners ) ) {
			return user_can( $user_id, 'manage_options' );
		}
		return in_array( $user_id, $owners, true );
	}

	/**
	 * Whether the plugin's restrictions apply to the current user.
	 *
	 * @return bool
	 */
	public static function restrict() {
		return is_user_logged_in() && ! self::is_owner();
	}
}
