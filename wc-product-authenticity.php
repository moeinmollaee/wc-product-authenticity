<?php
/**
 * Plugin Name:       WC Product Authenticity
 * Plugin URI:        https://moeinmollaee.com
 * Description:       Add an authenticity badge (original / non-original) on WooCommerce single product pages.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Moein Mollaee
 * Author URI:        https://moeinmollaee.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wc-product-authenticity
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 *
 * @package WC_Product_Authenticity
 */

defined( 'ABSPATH' ) || exit;

define( 'WC_PA_VERSION', '1.1.0' );
define( 'WC_PA_PLUGIN_FILE', __FILE__ );
define( 'WC_PA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WC_PA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load plugin translations.
 */
function wc_pa_load_textdomain() {
	load_plugin_textdomain(
		'wc-product-authenticity',
		false,
		dirname( plugin_basename( WC_PA_PLUGIN_FILE ) ) . '/languages'
	);
}
add_action( 'init', 'wc_pa_load_textdomain' );

/**
 * Bootstrap the plugin after WooCommerce is loaded.
 */
function wc_pa_init() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action(
			'admin_notices',
			static function () {
				echo '<div class="notice notice-error"><p>';
				esc_html_e( 'WC Product Authenticity requires WooCommerce to be installed and active.', 'wc-product-authenticity' );
				echo '</p></div>';
			}
		);
		return;
	}

	require_once WC_PA_PLUGIN_DIR . 'includes/class-admin.php';
	require_once WC_PA_PLUGIN_DIR . 'includes/class-frontend.php';

	WC_PA_Admin::init();
	WC_PA_Frontend::init();
}
add_action( 'plugins_loaded', 'wc_pa_init' );
