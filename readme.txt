=== White Label by iacloud – Custom Login, Admin Branding & Hide Menus ===
Contributors: iacloud, freemius
Tags: white label, custom login, login customizer, custom dashboard, admin menu
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

White label WordPress admin for agencies: custom login page, your colors, toolbar and footer, and hide the admin menus your clients don't need.

== Description ==

https://youtu.be/25TmDxutrJw

You build a beautiful website, hand it over, and your client logs in to… the standard WordPress admin: dozens of menus, notices from other plugins and nothing that reminds them who made their website.

**White Label by iacloud** fixes that in a few minutes. Your client sees **your brand** from the login screen to the footer, and **only the menus they really use**. Fewer doubts, fewer "I broke something" calls, and a more professional handover.

We made it for **web agencies, freelancers and anyone who builds WordPress websites for others**.

= What you get for free =

Everything below is free, with no time limit and nothing locked:

* **Login screen with your brand:** your logo, a background color or image, and the logo links to the website instead of WordPress.org. Live preview while you edit.
* **Admin in your colors:** one accent color for buttons, links and the active menu, and a light or dark side menu.
* **Toolbar and footer:** remove the WordPress logo, use your own icon, add your footer text ("Website by Your Agency") and hide the WordPress version.
* **Hide the menus your clients don't need:** menus and submenus disappear for everyone except the people in "Who sees everything", **including other administrators**. You always keep full access.
* **Safe by design:** if you ever hide something by mistake, there is a simple way back (see the FAQ).
* **Lightweight:** only a few lines of CSS on top of the normal admin. Nothing loads on your public pages.
* **Private:** the free version does not connect to any external service unless you choose to opt in (see "External services").
* In **English and Spanish**.

= White Label by iacloud Pro =

For agencies that manage many client websites:

* Different menus **for each user role**, and hidden pages are **blocked for real**, also when opened by direct link.
* **Rename menus** in plain words ("Photos & files" instead of "Media").
* **Client mode** in one click: a clean admin ready to hand over.
* **Your own Dashboard:** a welcome box with your contact details, and other plugins' boxes and notices removed.
* **App design:** a modern, rounded admin with your logo in the side menu.
* Send each role to its own page after logging in, create roles in plain words and **preview the admin as that role**.
* Hide the plugin itself from everyone else.
* **Export and import** your settings to brand all your websites in a minute.

The Pro version is sold separately at [iacloud.es/plugins/white-label](https://iacloud.es/plugins/white-label/).

= Support =

Our team answers questions in the [support forum](https://wordpress.org/support/plugin/iacloud-white-label/). For the Pro version, write to plugins@iacloud.es.

== Installation ==

1. Install and activate the plugin from Plugins > Add New.
2. Go to **White Label** in the admin menu.
3. The user who activates the plugin is the first person in "Who sees everything". You can add more administrators there.

== Frequently Asked Questions ==

= What if I hide something by mistake? =

The people in "Who sees everything" always see the full admin. If you ever lose access, add `define( 'IACWL_UNLOCK', true );` to `wp-config.php` and every administrator will see everything again.

= Does it slow down my website? =

No. It only adds a few lines of CSS to the admin and the login screen.

= Will my clients notice the plugin? =

Your clients see your brand, not ours. The Pro version can also hide the plugin's own menu from everyone except you.

= Does it work with page builders and other plugins? =

Yes. It only changes how the admin looks and which menus are shown. It does not touch your content, your theme or the front end of your website.

= What happens if I deactivate or delete it? =

The admin goes back to normal WordPress straight away. Your content is not touched.

= Is hiding a menu a security feature? =

In the free version, hidden menus are only removed from the menu. The Pro version can also block the pages. For real security, give your clients the right user role.

== External services ==

The free version does not send any data about your website to external services by itself.

* **Freemius (optional):** when you activate the plugin, it asks whether you want to share basic, non-sensitive usage data and receive updates and offers. Nothing is sent unless you click "Allow & Continue". If you click "Skip", no data is sent. Freemius also handles licenses and payments for the Pro version. [Freemius terms](https://freemius.com/terms/) and [privacy policy](https://freemius.com/privacy/).

== Screenshots ==

1. The login screen with your logo and colors.
2. Pro: what your client sees, a clean admin with your brand, renamed menus and a welcome message.
3. Login screen settings with a live preview.
4. Admin look: accent color, side menu color, toolbar icon and footer text.
5. Hide the menus your clients do not need (you always see everything).
6. Pro: app design with a modern, rounded admin and your logo in the side menu.
7. Pro: different menus for each user role.
8. Pro: create roles in plain words and preview the admin as that role.

== Changelog ==

= 0.1.1 =
* Output escaping for inline styles.
* Translation files removed from the package (translations come from translate.wordpress.org).

= 0.1.0 =
* First version.
