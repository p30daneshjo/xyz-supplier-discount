<?php
/**
 * Plugin Name:       XYZ Supplier Discount
 * Plugin URI:        https://p30daneshjo.ir/
 * Description:       Adds a "Supplier Discount Percentage" field to WooCommerce products.
 * Version:           1.0.0
 * Author:            javad mahdizadeh
 * Author URI:        https://p30daneshjo.ir
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       xyz-supplier-discount
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-xyz-supplier-discount-admin.php';
require plugin_dir_path( __FILE__ ) . 'includes/class-xyz-supplier-discount-frontend.php';

/**
 * Initialize the plugin
 */
function xyz_supplier_discount_init() {
	new XYZ_Supplier_Discount_Admin();
	new XYZ_Supplier_Discount_Frontend();
}
add_action( 'plugins_loaded', 'xyz_supplier_discount_init' );

// Add supplier user role if it doesn't exist
function xyz_supplier_discount_add_supplier_role() {
    add_role(
        'supplier',
        __( 'Supplier', 'xyz-supplier-discount' ),
        array(
            'read'         => true,  // Allow suppliers to read posts
            'edit_posts'   => false, // Prevent suppliers from editing posts
        )
    );
}
register_activation_hook( __FILE__, 'xyz_supplier_discount_add_supplier_role' );

// Remove supplier user role on deactivation (optional)
function xyz_supplier_discount_remove_supplier_role() {
    remove_role( 'supplier' );
}
register_deactivation_hook( __FILE__, 'xyz_supplier_discount_remove_supplier_role' );