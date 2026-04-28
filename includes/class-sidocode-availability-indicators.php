<?php
/**
 * Class file for Sidocode Availability Indicators.
 *
 * @package Sidocode_Availability_Indicators
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Sidocode_Availability_Indicators
 *
 * Main plugin class.
 */
class Sidocode_Availability_Indicators {

	/**
	 * Settings page.
	 *
	 * @var mixed
	 */
	private $settings_page;

	/**
	 * Function __construct
	 *
	 * Constructor.
	 *
	 * @return void
	 */
	public function __construct() {
		// Hook into WordPress.
		add_action( 'init', array( $this, 'init' ) );

		// Hook into WooCommerce stock display.
		add_filter( 'woocommerce_get_availability_text', array( $this, 'custom_stock_message' ), 999, 2 );

		// Enqueue styles.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_styles' ) );
	}

	/**
	 * Function init
	 *
	 * Initialize plugin.
	 *
	 * @return void
	 */
	public function init() {
		// Add settings page for admin.
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Function add_settings_page
	 *
	 * Add settings page under Settings menu.
	 *
	 * @return void
	 */
	public function add_settings_page() {
		$this->settings_page = add_options_page(
			__( 'Sidocode Availability Indicators', 'sidocode-availability-indicators-for-woocommerce' ),
			__( 'Sidocode Availability Indicators', 'sidocode-availability-indicators-for-woocommerce' ),
			'manage_options',
			'sidocode-availability-indicators-for-woocommerce',
			array( $this, 'settings_page_html' )
		);
	}

	/**
	 * Function enqueue_admin_styles
	 *
	 * Enqueue admin styles for settings page.
	 *
	 * @param mixed $hook Settings page hook.
	 *
	 * @return void
	 */
	public function enqueue_admin_styles( $hook ) {
		if ( $hook !== $this->settings_page ) {
			return;
		}
		wp_enqueue_style( 'sacai-admin-style', SACAI_PLUGIN_URL . 'assets/admin-style.css', array(), '1.0.0' );
	}

	/**
	 * Function enqueue_frontend_styles
	 *
	 * Inline dot styles only on WooCommerce pages that display stock messages.
	 * Using inline CSS avoids an extra HTTP request and prevents PageSpeed flagging
	 * a tiny file as render-blocking or unused CSS on unrelated pages.
	 *
	 * @return void
	 */
	public function enqueue_frontend_styles() {
		if ( ! is_product() ) {
			return;
		}
		wp_register_style( 'sacai-style', false, array(), '1.0.0' );
		wp_enqueue_style( 'sacai-style' );
		wp_add_inline_style(
			'sacai-style',
			':root{--sacai-dot-size:15px;--sacai-dot-gap:6px;--sacai-color-green:#0CC008;--sacai-color-yellow:#ffb900;--sacai-color-red:#dc3232;--sacai-color-black:#606060}.sacai-dot{display:inline-block;width:var(--sacai-dot-size);height:var(--sacai-dot-size);border-radius:50%;vertical-align:middle;flex-shrink:0}.sacai-dot-green{background-color:var(--sacai-color-green)}.sacai-dot-yellow{background-color:var(--sacai-color-yellow)}.sacai-dot-red{background-color:var(--sacai-color-red)}.sacai-dot-black{background-color:var(--sacai-color-black)}.stock-status{display:inline-flex;align-items:center;gap:var(--sacai-dot-gap)}'
		);
	}

	/**
	 * Function register_settings
	 *
	 * Register plugin settings.
	 *
	 * @return void
	 */
	public function register_settings() {
		// Enable/Disable custom stock messages.
		register_setting(
			'sacai_settings_group',
			'sacai_enable_custom_stock_messages',
			array(
				'type'              => 'boolean',
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		// Simple mode override.
		register_setting(
			'sacai_settings_group',
			'sacai_stock_simple_mode',
			array(
				'type'              => 'boolean',
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
	}

	/**
	 * Function settings_page_html
	 *
	 * Settings page HTML.
	 *
	 * @return void
	 */
	public function settings_page_html() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap sacai-settings-wrap">
			<div>
				<h2 class="sacai-header"><?php echo esc_html( get_admin_page_title() ); ?></h2>
			</div>

			<form action="options.php" method="post">
				<?php settings_fields( 'sacai_settings_group' ); ?>

				<!-- General Settings -->
				<div class="sacai-card">
					<div class="sacai-card-title"><span>⚙️</span> <?php esc_html_e( 'General Settings', 'sidocode-availability-indicators-for-woocommerce' ); ?></div>

					<div class="sacai-settings-row">
						<label class="sacai-toggle-label">
							<span class="sacai-switch">
								<input type="hidden" name="sacai_enable_custom_stock_messages" value="0" />
								<input type="checkbox" name="sacai_enable_custom_stock_messages" value="1" <?php checked( get_option( 'sacai_enable_custom_stock_messages', true ) ); ?> />
								<span class="sacai-slider"></span>
							</span>
							<?php esc_html_e( 'Enable Custom Stock Messages', 'sidocode-availability-indicators-for-woocommerce' ); ?>
						</label>
						<p class="sacai-description"><?php esc_html_e( 'Show colored dots and custom messages based on stock levels on product pages.', 'sidocode-availability-indicators-for-woocommerce' ); ?></p>
					</div>

					<div class="sacai-settings-row">
						<label class="sacai-toggle-label">
							<span class="sacai-switch">
								<input type="hidden" name="sacai_stock_simple_mode" value="0" />
								<input type="checkbox" name="sacai_stock_simple_mode" value="1" <?php checked( get_option( 'sacai_stock_simple_mode', false ) ); ?> />
								<span class="sacai-slider"></span>
							</span>
							<?php esc_html_e( 'Simple Mode', 'sidocode-availability-indicators-for-woocommerce' ); ?>
						</label>
						<p class="sacai-description"><?php esc_html_e( 'When checked, all in-stock products show a green dot with "In stock, ready to ship" regardless of the actual quantity.', 'sidocode-availability-indicators-for-woocommerce' ); ?></p>
					</div>
				</div>

				<div class="sacai-actions">
					<button type="submit" name="submit" id="submit" class="sacai-btn-save"><?php esc_html_e( 'Save All Changes', 'sidocode-availability-indicators-for-woocommerce' ); ?></button>
				</div>
			</form>
		</div>

		<?php
	}

	/**
	 * Function custom_stock_message
	 *
	 * Custom stock message filter.
	 *
	 * @param mixed $text    Availability text.
	 * @param mixed $product Product object.
	 *
	 * @return mixed
	 */
	public function custom_stock_message( $text, $product ) {
		// Check if WooCommerce is active.
		if ( ! class_exists( 'WooCommerce' ) ) {
			return $text;
		}

		// Check if custom messages are enabled.
		if ( ! get_option( 'sacai_enable_custom_stock_messages', true ) ) {
			return $text;
		}

		// Check if Simple Mode is enabled (override everything).
		$simple_mode = get_option( 'sacai_stock_simple_mode', false );

		// SIMPLE MODE: Always show "In stock, ready to ship" with green dot for any stock > 0.
		if ( $simple_mode && $product->is_in_stock() ) {
			return sprintf( '<span class="stock-status stock-high"><span class="sacai-dot sacai-dot-green" aria-hidden="true"></span> %s</span>', esc_html__( 'In stock, ready to ship', 'sidocode-availability-indicators-for-woocommerce' ) );
		}

		// If simple mode is on but product is out of stock.
		if ( $simple_mode && ! $product->is_in_stock() ) {
			return sprintf( '<span class="stock-status stock-out"><span class="sacai-dot sacai-dot-black" aria-hidden="true"></span> %s</span>', esc_html__( 'Out of stock', 'sidocode-availability-indicators-for-woocommerce' ) );
		}

		$high_min   = 11;
		$medium_min = 5;
		$low_max    = 4;

		$high_message   = __( 'In stock, ready to ship', 'sidocode-availability-indicators-for-woocommerce' );
		$medium_message = __( 'Only {quantity} left in stock', 'sidocode-availability-indicators-for-woocommerce' );
		$low_message    = __( 'Hurry, only {quantity} left in stock', 'sidocode-availability-indicators-for-woocommerce' );
		$single_message = __( 'Hurry, only 1 left in stock', 'sidocode-availability-indicators-for-woocommerce' );

		$dot_color = '';
		$css_class = 'stock-status ';
		$new_text  = '';

		// Case 1: Stock management is enabled (has specific quantity).
		if ( $product->managing_stock() && $product->is_in_stock() ) {
			$stock_qty = $product->get_stock_quantity();

			// Define logic based on stock quantity using admin-defined ranges.
			if ( $stock_qty >= $high_min ) {
				$dot_color  = '<span class="sacai-dot sacai-dot-green" aria-hidden="true"></span>';
				$css_class .= 'stock-high';
				$new_text   = $high_message;
			} elseif ( $stock_qty >= $medium_min && $stock_qty < $high_min ) {
				$dot_color  = '<span class="sacai-dot sacai-dot-yellow" aria-hidden="true"></span>';
				$css_class .= 'stock-medium';
				$new_text   = str_replace( '{quantity}', $stock_qty, $medium_message );
			} elseif ( 1 === $stock_qty ) {
				$dot_color  = '<span class="sacai-dot sacai-dot-red" aria-hidden="true"></span>';
				$css_class .= 'stock-low';
				$new_text   = $single_message;
			} elseif ( $stock_qty > 0 && $stock_qty <= $low_max ) {
				$dot_color  = '<span class="sacai-dot sacai-dot-red" aria-hidden="true"></span>';
				$css_class .= 'stock-low';
				$new_text   = str_replace( '{quantity}', $stock_qty, $low_message );
			} elseif ( 0 === $stock_qty ) {
				$dot_color  = '<span class="sacai-dot sacai-dot-black" aria-hidden="true"></span>';
				$css_class .= 'stock-out';
				$new_text   = __( 'Out of stock', 'sidocode-availability-indicators-for-woocommerce' );
			}
		} elseif ( ! $product->managing_stock() && $product->is_in_stock() ) {
			// Case 2: No stock tracking — return WooCommerce default text.
			return $text;
		} elseif ( ! $product->is_in_stock() ) {
			// Case 3: Out of stock (no stock management).
			$dot_color  = '<span class="sacai-dot sacai-dot-black" aria-hidden="true"></span>';
			$css_class .= 'stock-out';
			$new_text   = __( 'Out of stock', 'sidocode-availability-indicators-for-woocommerce' );
		}

		// Return the formatted message if we have one.
		if ( ! empty( $new_text ) ) {
			return sprintf( '<span class="%s">%s %s</span>', esc_attr( $css_class ), $dot_color, esc_html( $new_text ) );
		}

		return $text;
	}
}
