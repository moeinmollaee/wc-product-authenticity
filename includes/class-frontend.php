<?php
/**
 * Frontend badge display.
 *
 * @package WC_Product_Authenticity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class WC_PA_Frontend
 */
class WC_PA_Frontend {

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_badge' ), 21 );
	}

	/**
	 * Enqueue badge styles on single product pages only.
	 */
	public static function enqueue_styles() {
		if ( ! is_product() ) {
			return;
		}

		wp_enqueue_style(
			'wc-pa-frontend',
			WC_PA_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			WC_PA_VERSION
		);
	}

	/**
	 * Render authenticity badge after the short description.
	 */
	public static function render_badge() {
		global $product;

		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$product_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$value      = WC_PA_Admin::get_authenticity( $product_id );

		if ( '' === $value ) {
			return;
		}

		$options = WC_PA_Admin::get_options();
		$label   = $options[ $value ];
		$class   = WC_PA_Admin::VALUE_ORIGINAL === $value ? 'wc-pa-badge--original' : 'wc-pa-badge--non-original';

		printf(
			'<div class="wc-pa-badge-wrap"><span class="wc-pa-badge %1$s">%2$s</span></div>',
			esc_attr( $class ),
			esc_html( $label )
		);
	}
}
