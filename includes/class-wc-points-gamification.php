<?php
// Gamification features for WC Points
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_Gamification {
    public function __construct() {
        add_action('wp_login', [$this, 'award_login_points'], 10, 2);
    }

    public function award_login_points($user_login, $user) {
        $user_id = $user->ID;
        $points_to_award = 10; // Points for each login
        $reason = 'Login Bonus';
        WC_Points_Manager::add_points($user_id, $points_to_award, $reason);
    }
}