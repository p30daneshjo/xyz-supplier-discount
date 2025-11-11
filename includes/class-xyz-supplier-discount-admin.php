<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class XYZ_Supplier_Discount_Admin {

	public function __construct() {
		// Add custom field to simple products
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'xyz_add_supplier_discount_field' ) );
		// Save custom field for simple products
		add_action( 'woocommerce_process_product_meta', array( $this, 'xyz_save_supplier_discount_field' ) );

		// Add custom field to variations
		add_action( 'woocommerce_product_after_variable_attributes', array( $this, 'xyz_add_supplier_discount_variation_field' ), 10, 3 );
		// Save custom field for variations
		add_action( 'woocommerce_save_product_variation', array( $this, 'xyz_save_supplier_discount_variation_field' ), 10, 2 );
	}

	/**
	 * Add "Supplier Discount Percentage" field to simple products.
	 * Hook: woocommerce_product_options_general_product_data
	 * Reason: This hook is specifically for adding fields to the general tab of product data for simple products.
	 */
	public function xyz_add_supplier_discount_field() {
		global $product_object;

		woocommerce_wp_text_input(
			array(
				'id'            => '_xyz_supplier_discount_percent',
				'label'         => __( 'Supplier Discount Percentage', 'xyz-supplier-discount' ),
				'placeholder'   => '0-100',
				'description'   => __( 'Enter a discount percentage (0-100) for suppliers.', 'xyz-supplier-discount' ),
				'data_type'     => 'decimal',
				'custom_attributes' => array(
					'step' => 'any',
					'min'  => '0',
					'max'  => '100',
				),
			)
		);
	}

	/**
	 * Save "Supplier Discount Percentage" field for simple products.
	 * Hook: woocommerce_process_product_meta
	 * Reason: This hook is used to save custom product meta data when a product is saved.
	 */
	public function xyz_save_supplier_discount_field( $post_id ) {
		$discount_percent = isset( $_POST['_xyz_supplier_discount_percent'] ) ? sanitize_text_field( $_POST['_xyz_supplier_discount_percent'] ) : '';

		// Validation: Ensure the value is between 0 and 100
		if ( '' !== $discount_percent && ( ! is_numeric( $discount_percent ) || $discount_percent < 0 || $discount_percent > 100 ) ) {
			wc_add_notice( __( 'Supplier Discount Percentage must be a number between 0 and 100.', 'xyz-supplier-discount' ), 'error' );
			return; // Stop saving if validation fails
		}

		update_post_meta( $post_id, '_xyz_supplier_discount_percent', $discount_percent );
	}

	/**
	 * Add "Supplier Discount Percentage" field to product variations.
	 * Hook: woocommerce_product_after_variable_attributes
	 * Reason: This hook allows adding custom fields to each variation panel in the product edit screen.
	 */
	public function xyz_add_supplier_discount_variation_field( $loop, $variation_data, $variation ) {
		woocommerce_wp_text_input(
			array(
				'id'            => '_xyz_supplier_discount_percent' . '[' . $variation->ID . ']',
				'name'          => '_xyz_supplier_discount_percent[' . $variation->ID . ']',
				'label'         => __( 'Supplier Discount Percentage', 'xyz-supplier-discount' ),
				'placeholder'   => '0-100',
				'description'   => __( 'Enter a discount percentage (0-100) for suppliers for this variation.', 'xyz-supplier-discount' ),
				'value'         => get_post_meta( $variation->ID, '_xyz_supplier_discount_percent', true ),
				'data_type'     => 'decimal',
				'custom_attributes' => array(
					'step' => 'any',
					'min'  => '0',
					'max'  => '100',
				),
			)
		);
	}

	/**
	 * Save "Supplier Discount Percentage" field for product variations.
	 * Hook: woocommerce_save_product_variation
	 * Reason: This hook is used to save custom meta data for product variations when they are saved.
	 */
	public function xyz_save_supplier_discount_variation_field( $variation_id, $i ) {
		$discount_percent = isset( $_POST['_xyz_supplier_discount_percent'][ $variation_id ] ) ? sanitize_text_field( $_POST['_xyz_supplier_discount_percent'][ $variation_id ] ) : '';

		// Validation: Ensure the value is between 0 and 100
		if ( '' !== $discount_percent && ( ! is_numeric( $discount_percent ) || $discount_percent < 0 || $discount_percent > 100 ) ) {
			wc_add_notice( __( 'Supplier Discount Percentage for variation must be a number between 0 and 100.', 'xyz-supplier-discount' ), 'error' );
			return; // Stop saving if validation fails
		}

		update_post_meta( $variation_id, '_xyz_supplier_discount_percent', $discount_percent );
	}
}