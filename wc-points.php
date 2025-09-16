<?php
/*
Plugin Name: WC Points
Description: Simple point based payment gateway for WooCommerce.
Author: Your Name
Version: 1.0
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// Always load the manager class (no WC dependency)
require_once plugin_dir_path(__FILE__) . 'includes/class-wc-points-manager.php';

// Load gateway and other classes only after WooCommerce is loaded
add_action('plugins_loaded', function() {
	if (class_exists('WC_Payment_Gateway')) {
		require_once plugin_dir_path(__FILE__) . 'includes/class-wc-points-gateway.php';
		// Register payment gateway
		add_filter('woocommerce_payment_gateways', function($gateways) {
			$gateways[] = 'WC_Points_Gateway';
			return $gateways;
		});
	}
	require_once plugin_dir_path(__FILE__) . 'includes/class-wc-points-admin.php';
	require_once plugin_dir_path(__FILE__) . 'includes/class-wc-points-user.php';
	require_once plugin_dir_path(__FILE__) . 'includes/class-wc-points-gamification.php';
	if (is_admin()) {
		new WC_Points_Admin();
	}
	if (function_exists('WC')) {
		new WC_Points_User();
	}
	// Initialize gamification
	new WC_Points_Gamification();
});
