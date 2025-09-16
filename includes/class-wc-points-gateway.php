<?php
// Point Based Payment Gateway for WooCommerce
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_Gateway extends WC_Payment_Gateway {
    public function __construct() {
        $this->id = 'wc_points_gateway';
        $this->method_title = 'Points Gateway';
        $this->method_description = 'Allow customers to pay using points.';
        $this->has_fields = false;
        $this->init_form_fields();
        $this->init_settings();
        $this->title = $this->get_option('title', 'Pay with Points');
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }
    public function init_form_fields() {
        $this->form_fields = [
            'enabled' => [
                'title' => 'Enable/Disable',
                'type' => 'checkbox',
                'label' => 'Enable Points Payment Gateway',
                'default' => 'no'
            ],
            'title' => [
                'title' => 'Title',
                'type' => 'text',
                'default' => 'Pay with Points'
            ],
            'conversion_rate' => [
                'title' => 'Point Conversion Rate',
                'type' => 'number',
                'desc_tip' => true,
                'description' => 'How much is 1 point worth in your store currency?',
                'default' => 1,
                'custom_attributes' => [
                    'step' => '0.01',
                    'min' => '0.01',
                ],
            ]
        ];
    }

    public function process_payment($order_id) {
        $order = wc_get_order($order_id);
        $user_id = $order->get_user_id();
        $total = $order->get_total();
        $conversion = $this->get_option('conversion_rate', 1);
        $points_needed = ceil($total / $conversion);
        if (!WC_Points_Manager::has_enough_points($user_id, $points_needed)) {
            wc_add_notice('Not enough points.', 'error');
            return [
                'result' => 'failure',
                'redirect' => wc_get_checkout_url(),
            ];
        }
        WC_Points_Manager::deduct_points($user_id, $points_needed, 'Order #' . $order_id);
        $order->payment_complete();
        $order->add_order_note("Paid with {$points_needed} points.");
        return [
            'result' => 'success',
            'redirect' => $this->get_return_url($order)
        ];
    }
    /**
     * Only show gateway if user has enough points for the cart total.
     */
    public function is_available() {
        if (!is_user_logged_in()) {
            return false;
        }
        if (!is_checkout() && !is_cart()) {
            return parent::is_available();
        }
        $user_id = get_current_user_id();
        $points = WC_Points_Manager::get_points($user_id);
        $conversion = $this->get_option('conversion_rate', 1);
        $cart_total = WC()->cart ? WC()->cart->get_total('edit') : 0;
        $cart_total = floatval(preg_replace('/[^0-9.]/', '', $cart_total)); // Remove currency symbols
        $points_needed = $conversion > 0 ? ceil($cart_total / $conversion) : PHP_INT_MAX;
        if ($points < $points_needed) {
            return false;
        }
        return parent::is_available();
    }
}