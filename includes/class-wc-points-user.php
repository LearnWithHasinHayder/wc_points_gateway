<?php
// User dashboard for points
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_User {
    public function __construct() {
        add_filter('woocommerce_account_menu_items', [$this, 'add_points_menu']);
        add_action('woocommerce_account_points_endpoint', [$this, 'points_endpoint_content']);
        add_action('woocommerce_account_dashboard', [$this, 'dashboard_points_summary']);
    }

    public function add_points_menu($items) {
        // Insert 'Points' after 'Dashboard'
        $new_items = [];
        foreach ($items as $key => $label) {
            $new_items[$key] = $label;
            if ($key === 'dashboard') {
                $new_items['points'] = __('Points', 'wc-points');
            }
        }
        return $new_items;
    }

    // Show a simple summary and last 5 histories in the main dashboard
    public function dashboard_points_summary() {
        $user_id = get_current_user_id();
        $points = WC_Points_Manager::get_points($user_id);
        $history = WC_Points_Manager::get_history($user_id);
        echo '<div style="margin:32px 0 24px 0;padding:24px 18px;background:#f8fafc;border-radius:8px;max-width:480px;box-shadow:0 1px 4px rgba(0,0,0,0.04);">';
        echo '<h4 style="margin:0 0 10px 0;">Your Points: <span style="color:#2271b1">' . intval($points) . '</span></h4>';
        echo '<div style="font-size:1.08em;margin-bottom:8px;">Recent Point Activity</div>';
        if (empty($history)) {
            echo '<p style="margin:0;">No point history found.</p>';
        } else {
            echo '<ul style="margin:0;padding-left:18px;">';
            $recent = array_slice(array_reverse($history), 0, 5);
            foreach($recent as $row) {
                echo '<li>' . esc_html($row['date']) . ': <b>' . esc_html($row['points']) . '</b> (' . esc_html($row['reason']) . ')</li>';
            }
            echo '</ul>';
        }
        echo '<div style="margin-top:10px;"><a href="' . esc_url(wc_get_account_endpoint_url('points')) . '" style="color:#2271b1;text-decoration:underline;">View detailed points history</a></div>';
        echo '</div>';
    }

    // Show the detailed table in the /points/ endpoint
    public function points_endpoint_content() {
        $user_id = get_current_user_id();
        $points = WC_Points_Manager::get_points($user_id);
        $history = WC_Points_Manager::get_history($user_id);
        echo '<h3 style="margin-bottom:18px;">Your Points: <span style="color:#2271b1">' . intval($points) . '</span></h3>';
        echo '<h4 style="margin-bottom:12px;">Detailed Point History</h4>';
        if (empty($history)) {
            echo '<p>No point history found.</p>';
            return;
        }
        echo '<table style="width:100%;max-width:600px;background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;">
            <thead>
                <tr style="background:#f6f7f7;">
                    <th style="padding:10px 14px;text-align:left;">Date</th>
                    <th style="padding:10px 14px;text-align:left;">Points</th>
                    <th style="padding:10px 14px;text-align:left;">Reason</th>
                </tr>
            </thead>
            <tbody>';
        foreach(array_reverse($history) as $row) {
            echo '<tr>';
            echo '<td style="padding:10px 14px;">' . esc_html($row['date']) . '</td>';
            echo '<td style="padding:10px 14px;">' . esc_html($row['points']) . '</td>';
            echo '<td style="padding:10px 14px;">' . esc_html($row['reason']) . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
    }
}

// Register endpoint on init (must be outside the class)
function wc_points_register_endpoint() {
    add_rewrite_endpoint('points', EP_PAGES);
}
add_action('init', 'wc_points_register_endpoint');
