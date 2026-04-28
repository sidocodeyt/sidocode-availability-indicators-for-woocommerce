<?php
/**
 * Uninstall file for Sidocode Availability Indicators.
 *
 * @package Sidocode_Availability_Indicators
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * List of options to delete.
 */
$sacai_options = array(
	'sacai_enable_custom_stock_messages',
	'sacai_stock_simple_mode',
	'sacai_stock_high_min',
	'sacai_stock_high_message',
	'sacai_stock_medium_min',
	'sacai_stock_medium_message',
	'sacai_stock_low_max',
	'sacai_stock_low_message',
	'sacai_stock_single_message',
	'sacai_stock_default_message',
);

foreach ( $sacai_options as $sacai_option ) {
	delete_option( $sacai_option );
}
