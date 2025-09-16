<?php
// User dashboard for points
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_User {
    public function __construct() {
        add_action('woocommerce_account_dashboard', [$this, 'show_points']);
    }
    public function show_points() {
        $user_id = get_current_user_id();
        $points = WC_Points_Manager::get_points($user_id);
        $history = WC_Points_Manager::get_history($user_id);
        echo '<h3>Your Points: ' . intval($points) . '</h3>';
        echo '<h4>Point History</h4>';
        echo '<ul>';
        foreach($history as $row) {
            echo '<li>' . esc_html($row['date']) . ': ' . esc_html($row['points']) . ' (' . esc_html($row['reason']) . ')</li>';
        }
        echo '</ul>';
    }
}
