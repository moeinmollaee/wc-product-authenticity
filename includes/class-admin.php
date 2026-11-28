<?php
/**
 * Admin product meta field.
 *
 * @package WC_Product_Authenticity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class WC_PA_Admin
 */
class WC_PA_Admin {

	const META_KEY = '_product_authenticity';

	const VALUE_ORIGINAL     = 'original';
	const VALUE_NON_ORIGINAL = 'non_original';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_product_options_general_product_data', array( __CLASS__, 'render_field' ) );
		add_action( 'woocommerce_process_product_meta', array( __CLASS__, 'save_field' ) );
	}

	/**
	 * Allowed authenticity values.
	 *
	 * @return array<string, string>
	 */
	public static function get_options() {
		return array(
			self::VALUE_ORIGINAL     => __( 'Original product', 'wc-product-authenticity' ),
			self::VALUE_NON_ORIGINAL => __( 'Non-original product', 'wc-product-authenticity' ),
		);
	}

	/**
	 * Output select field in the General product data tab.
	 */
	public static function render_field() {
		global $post;

		$value = get_post_meta( $post->ID, self::META_KEY, true );

		echo '<div class="options_group wc-pa-authenticity-field">';

		woocommerce_wp_select(
			array(
				'id'          => self::META_KEY,
				'label'       => __( 'Product authenticity', 'wc-product-authenticity' ),
				'description' => __( 'The authenticity badge is shown on the single product page.', 'wc-product-authenticity' ),
				'desc_tip'    => true,
				'value'       => $value,
				'options'     => array_merge(
					array( '' => __( '— Select —', 'wc-product-authenticity' ) ),
					self::get_options()
				),
			)
		);

		echo '</div>';
	}

	/**
	 * Save authenticity meta on product save.
	 *
	 * @param int $post_id Product ID.
	 */
	public static function save_field( $post_id ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce handles nonce verification.
		if ( ! isset( $_POST[ self::META_KEY ] ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce handles nonce verification.
		$value = sanitize_text_field( wp_unslash( $_POST[ self::META_KEY ] ) );

		if ( '' === $value ) {
			delete_post_meta( $post_id, self::META_KEY );
			return;
		}

		if ( ! array_key_exists( $value, self::get_options() ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_KEY, $value );
	}

	/**
	 * Get stored authenticity for a product.
	 *
	 * @param int $product_id Product ID.
	 * @return string Empty string when not set.
	 */
	public static function get_authenticity( $product_id ) {
		$value = get_post_meta( $product_id, self::META_KEY, true );

		if ( ! is_string( $value ) || ! array_key_exists( $value, self::get_options() ) ) {
			return '';
		}

		return $value;
	}
}
