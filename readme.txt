=== Sidocode Availability Indicators for WooCommerce ===
Contributors: sidocode, kusimo
Tags: woocommerce, stock availability, availability indicators, stock status, product availability
Requires at least: 5.8
Tested up to: 6.9
Stable tag: 1.0.0
Requires PHP: 7.4
WC requires at least: 5.0
WC tested up to: 10.5
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display color-coded bullet points next to WooCommerce stock messages to help customers quickly understand product availability.

== Description ==

Sidocode Availability Indicators transforms your WooCommerce stock notifications into visually appealing, color-coded messages that help customers quickly understand product availability.

= Key Features =

* **Colored Bullet Points** - Green 🟢, Yellow 🟡, Red 🔴, and Black ⚫ indicators for different stock levels
* **Simple Mode** - One-click solution to show "In stock, ready to ship" for all in-stock products
* **Automatic Quantity Display** - Stock numbers appear automatically in medium and low stock messages
* **Single Item Special Message** - Displays a unique message when only 1 item remains
* **No Coding Required** - All settings are managed through a simple admin interface

= Stock Level Indicators =

* 🟢 **Green** - High stock (11 or more items)
* 🟡 **Yellow** - Medium stock (5–10 items, alerts customers stock is running low)
* 🔴 **Red** - Low stock (1–4 items, creates urgency to purchase)
* ⚫ **Black** - Out of stock

= Use Cases =

* **Create Urgency** - Red bullets with "Hurry, only 3 left!" messages
* **Build Trust** - Green bullets with "In stock, ready to ship" reassure customers
* **Simple Stores** - Use Simple Mode for consistent "In stock" messaging

= Perfect For =

* **E-commerce stores** wanting better stock visibility
* **Dropshipping sites** with varying inventory levels
* **Limited edition products** requiring urgency messaging

= Integration =

* Works seamlessly with all WooCommerce-enabled themes
* Compatible with variable products and simple products
* Respects WooCommerce stock management settings

== Installation ==

1. Upload the `sidocode-availability-indicators-for-woocommerce` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to **Settings → Sidocode Availability Indicators**
4. Enable the plugin and optionally turn on Simple Mode
5. View your products to see the new stock indicators in action

== Frequently Asked Questions ==

= Do I need WooCommerce installed? =

Yes, this plugin requires WooCommerce to be installed and activated. It will not work without WooCommerce.

= Will this work with my theme? =

Yes! The plugin works with any WooCommerce-compatible theme. It hooks into WooCommerce's native stock display system.

= What are the stock level thresholds? =

The plugin uses fixed thresholds: 11 or more items shows a green dot, 5–10 shows yellow, 1–4 shows red, and 0 shows black (out of stock).

= What happens in Simple Mode? =

When Simple Mode is enabled, all in-stock products (regardless of quantity) will show a green bullet with "In stock, ready to ship". Out of stock products show a black bullet with "Out of stock".

= Will this affect my site's performance? =

No. The plugin is lightweight and only loads on single product pages where stock information is displayed.

= Can I translate the messages? =

Yes! The plugin is fully translation-ready with the text domain `sidocode-availability-indicators-for-woocommerce`. You can use translation plugins like Loco Translate or WPML.

= What happens if I deactivate the plugin? =

All custom stock messages will revert to WooCommerce's default stock messages. Your settings are saved in the database and will be restored if you reactivate the plugin.

= Does it work with variable products? =

Yes! Stock messages work with variable products and will update when customers select different variations.

== Screenshots ==

1. Settings page with Enable and Simple Mode toggles
2. Product page with green bullet for high stock
3. Product page with yellow bullet for medium stock
4. Product page with red bullet for low stock
5. Simple Mode in action

== Changelog ==

= 1.0.0 =
* Initial release
* Added colored bullet points for stock messages
* Added Simple Mode toggle
* Added settings page under Settings menu

== Upgrade Notice ==

= 1.0.0 =
First stable release. All features are working and tested with WordPress 6.7 and WooCommerce 8.0+.

== Additional Information ==

= Support =

For support questions, bug reports, or feature requests, please use the WordPress.org support forums.

= Contributing =

Contributions are welcome! Feel free to submit pull requests or report issues on our GitHub repository.

= Credits =

Developed by sidocode and kusimo.

= Requirements =

* WordPress 5.8 or higher
* WooCommerce 5.0 or higher
* PHP 7.4 or higher

= Technical Details =

The plugin uses:
- WordPress Settings API for configuration
- WooCommerce hooks for stock display
- Options API for data storage
- No external dependencies or API calls
