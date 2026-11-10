=== La Poste Pro Expéditions WooCommerce ===
Contributors: laposteproexpeditions
Tags: shipping, delivery, La Poste, Colissimo, Chronopost
Requires at least: 4.6
Tested up to: 7.1.3
Requires PHP: 5.6.0
Stable tag: 2.0.3
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Manage your ecommerce shipments. No subscription, no hidden fees.

== Description ==

Your orders are synchronized with your La Poste Pro Expéditions account, where you can automate shipping rules to generate your shipping labels.

Ship all types parcels or letters with all the offers from La Poste. No volume restrictions, no subscription, no hidden costs.

Tracking is automatically synchronized with your orders and is available at any time in your customer’s account pages.

A single invoice for all your shipments and a single customer service to manage all delivery issues.

Add a parcel point map to your checkout.

This plugin rely on these third party services:
- Maplibre gl: https://github.com/maplibre/maplibre-gl-js
- tom-select: https://github.com/orchidjs/tom-select

Tools used to compile and minify this plugin's files:
- css: gulp, gulp-less, gulp-clean-css
- js: gulp, gulp-babel, gulp-terser

== Installation ==

= Minimum requirements =
* WooCommerce version: 2.6.14 or greater
* WordPress version: 4.6 or greater
* Php version: 5.6.0 or greater

= Step by step guide =

* Have a look here: https://aide.expeditions-pro.laposte.fr/fr/en/article/getting-started-bc-wc

== Screenshots ==

1. Manage your ecommerce shipping more efficiently
2. Compare and ship across all of La Poste pro services
3. Automate your shipping workflows
4. Add a parcel point map to your checkout journey

== Changelog ==

2026-10-14 - version 2.0.3
* Added text to speech to parcel point selection
* Fixed an issue causing parcel point scripts to be loaded on all pages with woocommerce blocks
* Pricing table "add line" button now use the theme color instead of disabled gray
* Customer notes are no longer added to shipping contact information
* Fixed a date conversion issue

2026-07-07 - version 2.0.2
* Updated tested versions

2026-05-27 - version 2.0.1
* Upgraded pairing request

2026-03-20 - version 2.0.0
* Implemented new order synchronization endpoints, which provide more complete information for orders and enable more efficient incremental synchronization