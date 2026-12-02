<?php
/**
 * Settings screen.
 *
 * @package IacloudWhiteLabel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin page.
 */
class IACWL_Admin_Page {

	const SLUG = 'iacloud-white-label';

	/**
	 * Screen hook suffix.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'plugin_action_links_' . IACWL_BASENAME, array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Whether the current user may open the settings.
	 *
	 * @return bool
	 */
	public static function can_manage() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}
		/**
		 * Lets the Pro version restrict the settings to the owners.
		 *
		 * @param bool $can Can manage.
		 */
		return (bool) apply_filters( 'iacwl_can_manage', true );
	}

	/**
	 * Adds the menu.
	 */
	public static function menu() {
		if ( ! self::can_manage() ) {
			return;
		}
		self::$hook = add_menu_page(
			__( 'White Label', 'iacloud-white-label' ),
			__( 'White Label', 'iacloud-white-label' ),
			'manage_options',
			self::SLUG,
			array( __CLASS__, 'render' ),
			'dashicons-art',
			81
		);
	}

	/**
	 * Settings link in the plugins list.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'admin.php?page=' . self::SLUG ) ), esc_html__( 'Settings', 'iacloud-white-label' ) )
		);
		return $links;
	}

	/**
	 * Registers the option.
	 */
	public static function register() {
		register_setting(
			'iacwl',
			IACWL_Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'IACWL_Settings', 'sanitize' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Scripts and styles for the settings screen.
	 *
	 * @param string $hook Hook suffix.
	 */
	public static function assets( $hook ) {
		if ( $hook !== self::$hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'iacwl-admin', IACWL_URL . 'assets/admin.css', array(), IACWL_VERSION );
		wp_enqueue_script( 'iacwl-admin', IACWL_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker' ), IACWL_VERSION, true );
		wp_localize_script(
			'iacwl-admin',
			'iacwlAdmin',
			array(
				'choose'   => __( 'Choose image', 'iacloud-white-label' ),
				'use'      => __( 'Use this image', 'iacloud-white-label' ),
				'image'    => __( 'Use an image…', 'iacloud-white-label' ),
				'original' => __( 'Original icon', 'iacloud-white-label' ),
				'confirmDelete' => __( 'Delete this role? This cannot be undone.', 'iacloud-white-label' ),
				/**
				 * Icons offered in the menu icon picker (Pro).
				 *
				 * @param string[] $icons Dashicons names.
				 */
				'icons'    => apply_filters( 'iacwl_icon_choices', array() ),
			)
		);
	}

	/**
	 * Tabs.
	 *
	 * @return array slug => label
	 */
	public static function tabs() {
		$tabs = array(
			'login' => __( 'Login screen', 'iacloud-white-label' ),
			'admin' => __( 'Admin look', 'iacloud-white-label' ),
			'menus' => __( 'Menus', 'iacloud-white-label' ),
		);

		/**
		 * Lets the Pro version add tabs.
		 *
		 * @param array $tabs Tabs.
		 */
		$tabs = apply_filters( 'iacwl_tabs', $tabs );

		$tabs['owners'] = __( 'Who sees everything', 'iacloud-white-label' );

		if ( iacwl_fs()->is_not_paying() ) {
			$tabs['pro'] = __( 'Pro', 'iacloud-white-label' );
		}
		return $tabs;
	}

	/**
	 * Renders the screen.
	 */
	public static function render() {
		if ( ! self::can_manage() ) {
			return;
		}
		$s    = IACWL_Settings::all();
		$tabs = self::tabs();
		?>
		<div class="wrap iacwl">
			<header class="iacwl-head">
				<div>
					<h1><?php esc_html_e( 'White Label', 'iacloud-white-label' ); ?></h1>
					<p><?php esc_html_e( 'Your brand in the WordPress admin, and a clean panel for your clients.', 'iacloud-white-label' ); ?></p>
				</div>
				<span class="iacwl-badge"><?php echo iacwl_fs()->is_not_paying() ? esc_html__( 'Free', 'iacloud-white-label' ) : esc_html__( 'Pro', 'iacloud-white-label' ); ?></span>
			</header>
			<hr class="wp-header-end">

			<?php settings_errors(); ?>

			<nav class="iacwl-tabs" role="tablist">
				<?php foreach ( $tabs as $slug => $label ) : ?>
					<a href="#<?php echo esc_attr( $slug ); ?>" class="iacwl-tab" role="tab" data-tab="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>

			<form method="post" action="options.php" class="iacwl-form">
				<?php settings_fields( 'iacwl' ); ?>

				<section class="iacwl-panel" data-panel="login">
					<input type="hidden" name="<?php echo esc_attr( self::name( '_s_login' ) ); ?>" value="1">
					<div class="iacwl-card">
						<h2><?php esc_html_e( 'Login screen with your brand', 'iacloud-white-label' ); ?></h2>
						<?php
						self::checkbox( 'login_enabled', __( 'Use my brand on the login screen', 'iacloud-white-label' ), $s );
						self::media( 'login_logo', __( 'Logo', 'iacloud-white-label' ), $s, __( 'PNG or SVG with a transparent background works best.', 'iacloud-white-label' ) );
						self::number( 'login_logo_height', __( 'Logo height (px)', 'iacloud-white-label' ), $s, 30, 200 );
						self::color( 'login_bg_color', __( 'Background color', 'iacloud-white-label' ), $s );
						self::media( 'login_bg_image', __( 'Background image', 'iacloud-white-label' ), $s, __( 'Optional. It covers the whole screen.', 'iacloud-white-label' ) );
						self::checkbox( 'login_link_home', __( 'The logo links to this website (instead of WordPress.org)', 'iacloud-white-label' ), $s );
						?>
						<p class="description"><?php esc_html_e( 'The login button uses the accent color from the "Admin look" tab.', 'iacloud-white-label' ); ?></p>
					</div>
					<div class="iacwl-card iacwl-preview-card">
						<h2><?php esc_html_e( 'Preview', 'iacloud-white-label' ); ?></h2>
						<div class="iacwl-login-preview" data-preview="login">
							<div class="iacwl-lp-logo"></div>
							<div class="iacwl-lp-form"><span></span><span></span><b><?php esc_html_e( 'Log In', 'iacloud-white-label' ); ?></b></div>
						</div>
						<p><a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open the real login screen (save first)', 'iacloud-white-label' ); ?></a></p>
					</div>
				</section>

				<section class="iacwl-panel" data-panel="admin">
					<input type="hidden" name="<?php echo esc_attr( self::name( '_s_admin' ) ); ?>" value="1">
					<div class="iacwl-card">
						<h2><?php esc_html_e( 'Colors', 'iacloud-white-label' ); ?></h2>
						<?php
						self::color( 'accent', __( 'Accent color', 'iacloud-white-label' ), $s, __( 'Buttons, links and the active menu item. Leave empty to keep the WordPress colors.', 'iacloud-white-label' ) );
						self::color( 'menu_bg', __( 'Side menu and toolbar background', 'iacloud-white-label' ), $s, __( 'Light or dark: the text color adapts automatically.', 'iacloud-white-label' ) );
						?>
					</div>
					<div class="iacwl-card">
						<h2><?php esc_html_e( 'Toolbar and footer', 'iacloud-white-label' ); ?></h2>
						<?php
						self::checkbox( 'hide_wp_logo', __( 'Remove the WordPress logo from the toolbar', 'iacloud-white-label' ), $s );
						self::media( 'toolbar_icon', __( 'Toolbar icon', 'iacloud-white-label' ), $s, __( 'Replaces the house icon next to the site name. A square PNG or SVG works best.', 'iacloud-white-label' ) );
						self::checkbox( 'hide_search', __( 'Remove the search button (Ctrl+K) from the toolbar (except for you)', 'iacloud-white-label' ), $s );
						self::checkbox( 'hide_new_content', __( 'Remove the "+ New" button from the toolbar (except for you)', 'iacloud-white-label' ), $s );
						self::checkbox( 'hide_toolbar_front', __( 'Hide the toolbar on the public website (except for you)', 'iacloud-white-label' ), $s );
						self::text( 'footer_text', __( 'Footer text', 'iacloud-white-label' ), $s, __( 'For example: "Website made by Your Agency". Links allowed. Empty = WordPress default.', 'iacloud-white-label' ) );
						self::checkbox( 'hide_version', __( 'Hide the WordPress version in the footer', 'iacloud-white-label' ), $s );
						?>
					</div>
					<?php
					/**
					 * Extra content at the end of the "Admin look" tab (Pro preview).
					 *
					 * @param array $s Settings.
					 */
					do_action( 'iacwl_panel_admin_end', $s );
					?>
				</section>

				<section class="iacwl-panel" data-panel="menus">
					<input type="hidden" name="<?php echo esc_attr( self::name( '_s_menus' ) ); ?>" value="1">
					<div class="iacwl-card">
						<h2><?php esc_html_e( 'Hide menus', 'iacloud-white-label' ); ?></h2>
						<p class="description"><?php esc_html_e( 'Ticked menus disappear for everyone except the people in "Who sees everything". The Dashboard and the user profile are always kept.', 'iacloud-white-label' ); ?></p>
						<p class="iacwl-note"><span class="dashicons dashicons-hidden"></span> <?php esc_html_e( 'You will keep seeing these menus because you are in "Who sees everything": in your menu they appear greyed out with this icon. To see the panel as your client does, log in with their user.', 'iacloud-white-label' ); ?></p>
						<?php self::menu_tree( 'hidden_menus', (array) $s['hidden_menus'] ); ?>
					</div>
				</section>

				<?php
				/**
				 * Pro panels.
				 *
				 * @param array $s Settings.
				 */
				do_action( 'iacwl_render_panels', $s );
				?>

				<section class="iacwl-panel" data-panel="owners">
					<input type="hidden" name="<?php echo esc_attr( self::name( '_s_owners' ) ); ?>" value="1">
					<div class="iacwl-card">
						<h2><?php esc_html_e( 'Who sees everything', 'iacloud-white-label' ); ?></h2>
						<p class="description"><?php esc_html_e( 'These administrators always see the full WordPress admin. Everything you hide applies to everyone else, including other administrators (handy when your client has an administrator account).', 'iacloud-white-label' ); ?></p>
						<?php self::owners_field( $s ); ?>
					</div>
				</section>

				<?php if ( iacwl_fs()->is_not_paying() ) : ?>
					<section class="iacwl-panel" data-panel="pro">
						<div class="iacwl-card iacwl-pro">
							<h2><?php esc_html_e( 'White Label by iacloud Pro', 'iacloud-white-label' ); ?></h2>
							<p><?php esc_html_e( 'Everything in the free version, plus:', 'iacloud-white-label' ); ?></p>
							<ul>
								<li><?php esc_html_e( 'Hide menus per user role, and block them for real (also by direct link).', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( '"View as": see the admin exactly as your client sees it, without logging out.', 'iacloud-white-label' ); ?></li>
							<li><?php esc_html_e( 'Rename menus and change their icons.', 'iacloud-white-label' ); ?></li>
							<li><?php esc_html_e( 'Create your own roles (for example "Client") and choose what they can do.', 'iacloud-white-label' ); ?></li>
							<li><?php esc_html_e( 'App design: modern look, your logo in the side menu and a live preview.', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( '"Client mode" in one click: a clean panel ready to hand over.', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( 'Your own Dashboard: welcome box and removal of other plugins\' widgets and notices.', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( 'Send each role to its own page after logging in.', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( 'Hide this plugin from everyone else.', 'iacloud-white-label' ); ?></li>
								<li><?php esc_html_e( 'Export and import your settings to brand all your websites in a minute.', 'iacloud-white-label' ); ?></li>
							</ul>
							<p><a class="button button-primary" href="<?php echo esc_url( iacwl_fs()->get_upgrade_url() ); ?>"><?php esc_html_e( 'See Pro', 'iacloud-white-label' ); ?></a></p>
						</div>
					</section>
				<?php endif; ?>

				<div class="iacwl-save">
					<?php submit_button( __( 'Save changes', 'iacloud-white-label' ), 'primary', 'submit', false ); ?>
				</div>
			</form>

			<?php
			/**
			 * Extra content outside the main form (Pro tools).
			 */
			do_action( 'iacwl_after_form' );
			?>
		</div>
		<?php
	}

	/**
	 * Field name.
	 *
	 * @param string $key Key.
	 * @return string
	 */
	public static function name( $key ) {
		return IACWL_Settings::OPTION . '[' . $key . ']';
	}

	/**
	 * Checkbox row.
	 *
	 * @param string $key   Key.
	 * @param string $label Label.
	 * @param array  $s     Settings.
	 */
	public static function checkbox( $key, $label, $s ) {
		?>
		<label class="iacwl-row iacwl-check">
			<input type="checkbox" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="1" <?php checked( ! empty( $s[ $key ] ) ); ?>>
			<span><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
	}

	/**
	 * Color row.
	 *
	 * @param string $key   Key.
	 * @param string $label Label.
	 * @param array  $s     Settings.
	 * @param string $help  Help.
	 */
	public static function color( $key, $label, $s, $help = '' ) {
		?>
		<div class="iacwl-row">
			<label><?php echo esc_html( $label ); ?></label>
			<input type="text" class="iacwl-color" data-key="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>">
			<?php if ( $help ) : ?>
				<p class="description"><?php echo esc_html( $help ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Text row.
	 *
	 * @param string $key   Key.
	 * @param string $label Label.
	 * @param array  $s     Settings.
	 * @param string $help  Help.
	 */
	public static function text( $key, $label, $s, $help = '' ) {
		?>
		<div class="iacwl-row">
			<label for="iacwl-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<input type="text" class="regular-text" id="iacwl-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>">
			<?php if ( $help ) : ?>
				<p class="description"><?php echo esc_html( $help ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Number row.
	 *
	 * @param string $key   Key.
	 * @param string $label Label.
	 * @param array  $s     Settings.
	 * @param int    $min   Min.
	 * @param int    $max   Max.
	 */
	public static function number( $key, $label, $s, $min, $max ) {
		?>
		<div class="iacwl-row">
			<label for="iacwl-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<input type="number" class="small-text" id="iacwl-<?php echo esc_attr( $key ); ?>" data-key="<?php echo esc_attr( $key ); ?>" min="<?php echo (int) $min; ?>" max="<?php echo (int) $max; ?>" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="<?php echo (int) $s[ $key ]; ?>">
		</div>
		<?php
	}

	/**
	 * Image row (media library).
	 *
	 * @param string $key   Key.
	 * @param string $label Label.
	 * @param array  $s     Settings.
	 * @param string $help  Help.
	 */
	public static function media( $key, $label, $s, $help = '' ) {
		?>
		<div class="iacwl-row iacwl-media">
			<label><?php echo esc_html( $label ); ?></label>
			<div class="iacwl-media-box">
				<img src="<?php echo esc_url( $s[ $key ] ); ?>" alt="" <?php echo $s[ $key ] ? '' : 'hidden'; ?>>
				<input type="hidden" data-key="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::name( $key ) ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>">
				<button type="button" class="button iacwl-media-pick"><?php esc_html_e( 'Choose image', 'iacloud-white-label' ); ?></button>
				<button type="button" class="button-link iacwl-media-clear" <?php echo $s[ $key ] ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'iacloud-white-label' ); ?></button>
			</div>
			<?php if ( $help ) : ?>
				<p class="description"><?php echo esc_html( $help ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Menu tree with checkboxes.
	 *
	 * @param string $field   Field key.
	 * @param array  $checked Checked keys.
	 */
	public static function menu_tree( $field, $checked ) {
		$tree = IACWL_Menus::tree();
		if ( empty( $tree ) ) {
			echo '<p>' . esc_html__( 'No menus found.', 'iacloud-white-label' ) . '</p>';
			return;
		}
		echo '<ul class="iacwl-tree">';
		foreach ( $tree as $slug => $item ) {
			if ( self::SLUG === $slug ) {
				continue;
			}
			$protected = IACWL_Menus::is_protected( $slug );
			echo '<li class="iacwl-tree-item">';
			printf(
				'<label class="iacwl-tree-top"><input type="checkbox" name="%1$s[]" value="%2$s" %3$s %4$s> <span>%5$s</span></label>',
				esc_attr( self::name( $field ) ),
				esc_attr( $slug ),
				checked( in_array( $slug, $checked, true ), true, false ),
				disabled( $protected, true, false ),
				esc_html( $item['label'] )
			);
			if ( ! empty( $item['children'] ) && count( $item['children'] ) > 1 ) {
				echo '<ul>';
				foreach ( $item['children'] as $key => $label ) {
					printf(
						'<li><label><input type="checkbox" name="%1$s[]" value="%2$s" %3$s %4$s> %5$s</label></li>',
						esc_attr( self::name( $field ) ),
						esc_attr( $key ),
						checked( in_array( $key, $checked, true ), true, false ),
						disabled( IACWL_Menus::is_protected( $key ), true, false ),
						esc_html( $label )
					);
				}
				echo '</ul>';
			}
			echo '</li>';
		}
		echo '</ul>';
	}

	/**
	 * Owners selector.
	 *
	 * @param array $s Settings.
	 */
	private static function owners_field( $s ) {
		$admins = get_users(
			array(
				'capability' => 'manage_options',
				'fields'     => array( 'ID', 'display_name', 'user_email' ),
				'number'     => 200,
			)
		);
		$owners = IACWL_Access::owners();
		if ( empty( $owners ) ) {
			$owners = array( get_current_user_id() );
		}
		echo '<div class="iacwl-owners">';
		foreach ( $admins as $admin ) {
			printf(
				'<label class="iacwl-row iacwl-check"><input type="checkbox" name="%1$s[]" value="%2$d" %3$s> <span>%4$s <small>%5$s</small>%6$s</span></label>',
				esc_attr( self::name( 'owners' ) ),
				(int) $admin->ID,
				checked( in_array( (int) $admin->ID, $owners, true ), true, false ),
				esc_html( $admin->display_name ),
				esc_html( $admin->user_email ),
				get_current_user_id() === (int) $admin->ID ? ' <em>' . esc_html__( '(you)', 'iacloud-white-label' ) . '</em>' : ''
			);
		}
		echo '</div>';
		echo '<p class="description">' . esc_html__( 'If you lose access, add define( \'IACWL_UNLOCK\', true ); to wp-config.php and every administrator will see everything again.', 'iacloud-white-label' ) . '</p>';
	}
}
