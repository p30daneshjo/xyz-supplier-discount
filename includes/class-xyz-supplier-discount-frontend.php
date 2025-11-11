<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class XYZ_Supplier_Discount_Frontend {

	public function __construct() {
		add_filter( 'woocommerce_product_get_price', array( $this, 'xyz_apply_supplier_discount' ), 10, 2 );
		add_filter( 'woocommerce_product_variation_get_price', array( $this, 'xyz_apply_supplier_discount' ), 10, 2 );
		add_filter( 'woocommerce_product_get_regular_price', array( $this, 'xyz_apply_supplier_discount' ), 10, 2 );
		add_filter( 'woocommerce_product_variation_get_regular_price', array( $this, 'xyz_apply_supplier_discount' ), 10, 2 );
		add_filter( 'woocommerce_get_price_html', array( $this, 'xyz_display_supplier_discount_price_html' ), 10, 2 );
	}

	/**
	 * Apply supplier discount to product price if the current user is a 'supplier'.
	 * Hooks: woocommerce_product_get_price, woocommerce_product_variation_get_price, etc.
	 * Reason: These hooks are fundamental for modifying how WooCommerce retrieves and displays product prices.
	 *         We use multiple hooks to ensure consistent price application across different scenarios (simple, variations, regular price).
	 */
	public function xyz_apply_supplier_discount( $price, $product ) {
		if ( current_user_can( 'supplier' ) ) {
			$product_id = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
			$variation_id = $product->is_type( 'variation' ) ? $product->get_id() : 0;

			$discount_percent = 0;

			// Get discount for variation first
			if ( $variation_id ) {
				$variation_discount = get_post_meta( $variation_id, '_xyz_supplier_discount_percent', true );
				if ( ! empty( $variation_discount ) && is_numeric( $variation_discount ) && $variation_discount >= 0 && $variation_discount <= 100 ) {
					$discount_percent = floatval( $variation_discount );
				}
			}

			// If no variation discount, get product discount
			if ( $discount_percent === 0 && $product_id ) {
				$product_discount = get_post_meta( $product_id, '_xyz_supplier_discount_percent', true );
				if ( ! empty( $product_discount ) && is_numeric( $product_discount ) && $product_discount >= 0 && $product_discount <= 100 ) {
					$discount_percent = floatval( $product_discount );
				}
			}

			if ( $discount_percent > 0 ) {
				$original_price = (float) $price;
				$discount_amount = ( $original_price * $discount_percent ) / 100;
				$price = $original_price - $discount_amount;
			}
		}
		return $price;
	}

	/**
	 * Display the discounted price with a label for 'supplier' users.
	 * Hook: woocommerce_get_price_html
	 * Reason: This hook allows modifying the HTML output of the product price,
	 *         enabling us to show the discounted price explicitly for suppliers.
	 */
	public function xyz_display_supplier_discount_price_html( $price_html, $product ) {
		if ( current_user_can( 'supplier' ) ) {
			$product_id = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
			$variation_id = $product->is_type( 'variation' ) ? $product->get_id() : 0;

			$discount_percent = 0;

			// Get discount for variation first
			if ( $variation_id ) {
				$variation_discount = get_post_meta( $variation_id, '_xyz_supplier_discount_percent', true );
				if ( ! empty( $variation_discount ) && is_numeric( $variation_discount ) && $variation_discount >= 0 && $variation_discount <= 100 ) {
					$discount_percent = floatval( $variation_discount );
				}
			}

			// If no variation discount, get product discount
			if ( $discount_percent === 0 && $product_id ) {
				$product_discount = get_post_meta( $product_id, '_xyz_supplier_discount_percent', true );
				if ( ! empty( $product_discount ) && is_numeric( $product_discount ) && $product_discount >= 0 && $product_discount <= 100 ) {
					$discount_percent = floatval( $product_discount );
				}
			}

			if ( $discount_percent > 0 ) {
				$original_price = (float) $product->get_regular_price(); // Get original price before any discounts
				$current_price = (float) $product->get_price(); // Get the price after our discount has been applied by the filter

				// Ensure we only show our specific discounted price if it's different from the original
				if ( $original_price > $current_price ) {
					$price_html = sprintf(
						'<span class="xyz-supplier-discount-price">%s <span class="xyz-supplier-discount-label">%s</span></span>',
						wc_price( $current_price ),
						__( '(Supplier Price)', 'xyz-supplier-discount' )
					);
				}
			}
		}
		return $price_html;
	}
}