<?php
/**
 * Plugin Name: Sidocode Availability Indicators for WooCommerce
 * Plugin URI: https://github.com/sidocodeyt/sidocode-availability-indicators-for-woocommerce
 * Description: Display custom stock availability messages with colored indicators for WooCommerce products.
 * Version: 1.0.0
 * Author: Abidemi Kusimo
 * Author URI: https://sidocode.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sidocode-availability-indicators-for-woocommerce
 * Domain Path: /languages
 * Requires at least: 5.8
 * Tested up to: 6.9
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 * WC tested up to: 10.5
 *
 * @package Sidocode_Availability_Indicators
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'SACAI_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SACAI_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Function sacai_init_plugin
 *
 * Check if WooCommerce is active and initialize the plugin.
 *
 * @return void
 */
function sacai_init_plugin() {
	// Check if WooCommerce is active.
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'sacai_missing_woocommerce_notice' );
		return;
	}

	// Include the main class file.
	require_once SACAI_PLUGIN_PATH . 'includes/class-sidocode-availability-indicators.php';

	// Initialize the plugin class.
	new Sidocode_Availability_Indicators();
}
add_action( 'plugins_loaded', 'sacai_init_plugin' );

/**
 * Function sacai_declare_woocommerce_compatibility
 *
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS).
 *
 * @return void
 */
function sacai_declare_woocommerce_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'sacai_declare_woocommerce_compatibility' );

/**
 * Function sacai_missing_woocommerce_notice
 *
 * Display an admin notice if WooCommerce is missing.
 *
 * @return void
 */
function sacai_missing_woocommerce_notice() {
	?>
	<div class="error">
		<p>
			<?php
			printf(
				/* translators: %s: WooCommerce plugin link */
				esc_html__( 'Sidocode Availability Indicators for WooCommerce requires %s to be installed and active.', 'sidocode-availability-indicators-for-woocommerce' ),
				'<a href="https://wordpress.org/plugins/woocommerce/" target="_blank">WooCommerce</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Function sacai_add_settings_link
 *
 * Add a Settings link to the plugin on the Plugins page.
 *
 * @param mixed $links Plugin action links array.
 *
 * @return mixed
 */
function sacai_add_settings_link( $links ) {
	$settings_link = '<a href="options-general.php?page=sidocode-availability-indicators-for-woocommerce">' . esc_html__( 'Settings', 'sidocode-availability-indicators-for-woocommerce' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'sacai_add_settings_link' );
