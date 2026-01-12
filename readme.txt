=== ConsentAI – Universal Privacy & Consent Engine ===
Contributors: consentai
Tags: privacy, gdpr, ccpa, consent, cookie blocker
Requires at least: 6.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 8.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

AI-powered, zero-config privacy and consent management for WordPress.

== Description ==

ConsentAI is the smartest way to make your WordPress site compliant with GDPR, CCPA, LGPD, and other global privacy laws. 
It automatically detects and blocks tracking scripts until consent is given.

Features:
*   **Automatic Script Blocking**: Blocks GA4, Meta Pixel, and others before they load.
*   **Geolocation**: Automatically detects visitor country and applies the correct law (GDPR vs CCPA).
*   **Consent Logs**: Keep a legal record of user consents.
*   **Admin Dashboard**: Monitor compliance status.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/consentai` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to ConsentAI -> Dashboard to configure settings.

== Frequently Asked Questions ==

= Does this work with caching plugins? =
Yes, ConsentAI uses output buffering that runs before caching plugins cache the page.

== Changelog ==

= 1.0.0 =
*   Initial Release.
