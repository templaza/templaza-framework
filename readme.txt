=== TemPlaza Framework ===
Contributors:  templaza, tuyennv, duongtv
Donate link: https://templaza.com/
Tags: theme framework, theme options
Requires at least: 5.5
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.5.9
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

TemPlaza Framework help you to easy to create header, footer and many options for theme, typography, color, layout...

== Description ==

We’re so pleased to introduce TemPlaza Framework WordPress plugin which plays an important role in creating footer, header template layout for archive, single of post or custom post type. It has many options for typography, blog, color...

= Highlighted Features =

- Layout builder for Header
- Layout builder for Footer
- Layout builder for Megamenu
- Layout builder for archiver and single post, custom post type
- Define many color for theme
- Menu, Megamenu config padding, margin, color, typo...
- Many options for Woocommerce
- Dedicated support team.

== Installation ==

= Minimum Requirements =

* PHP 7.4 or greater is required (PHP 8.0 or greater is recommended)
* MySQL 5.6 or greater, OR MariaDB version 10.1 or greater, is required

= Manual installation =

Manual installation method requires downloading the TemPlaza Framework plugin and uploading it to your web server via your favorite FTP application. The WordPress codex contains [instructions on how to do this here](https://wordpress.org/support/article/managing-plugins/#manual-plugin-installation).

= Updating =

Automatic updates should work smoothly, but we still recommend you back up your site.

== Changelog ==

= 1.5.9 2026-12-29 =
- Security:
    - Require the right capability for the global colors, support email, license, layout library and presets AJAX actions, and check a nonce in the license, support email, layout library, presets and widget clone actions
    - Prepare the database queries for post duplication and layout assignment
    - Allow SVG uploads only for users who can manage options or post unfiltered HTML
    - Reject template names that point outside the template folders
- Fix bugs:
    - Fix installing and updating a theme with a TemPlaza license key
    - Fix fatal error when installing a theme from the Themes page on sites where the WordPress upgrader is not loaded
    - Show the message of templaza.com when a license, theme or demo data request is refused
    - Fix error 500 when saving global colors with Redux 4.5.20
    - Fix fatal error on the front end before WordPress 6.8 and when Redux is not active
    - Fix theme settings not applied on the first save
    - Fix default header and footer when switching theme
    - Fix Redux JS errors in the post editor
    - Fix documentation link and help text of Custom CSS/JS
- Improvement:
    - Reduce file reads and database queries on every page (SCSS check and mega menu)
    - Load GSAP only on pages that use it
    - Hide the preloader as soon as the page is ready, and turn it off by default when the option was never saved
    - Let browsers cache the scripts and styles of the plugin
- Added:
    - Add option "Host Google Fonts locally", enabled by default
    - Add option "Load GSAP on every page" for custom code that uses GSAP

= 1.2.2 2024-13-11 =
- Fix bugs:
    - Fix cursor enable and not choose value,
    - Remove static user box in dealership page in mobile
    - Fix change color svg icon in header
    - Fix show wishlist icon

== Upgrade Notice ==
Always try to keep your plugin update so that you can get the improved and additional features added to this plugin till the moment.
