<?php
// Points logic: add, deduct, get, history
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_Manager {
    public static function get_points($user_id) {
        return intval(get_user_meta($user_id, '_wc_points', true));
    }
    public static function add_points($user_id, $points, $reason = '') {
        $current = self::get_points($user_id);
        update_user_meta($user_id, '_wc_points', $current + $points);
        self::add_history($user_id, $points, $reason);
    }
    public static function deduct_points($user_id, $points, $reason = '') {
        $current = self::get_points($user_id);
        if ($current < $points) return false;
        update_user_meta($user_id, '_wc_points', $current - $points);
        self::add_history($user_id, -$points, $reason);
        return true;
    }
    public static function has_enough_points($user_id, $points) {
        return self::get_points($user_id) >= $points;
    }
    public static function add_history($user_id, $points, $reason) {
        $history = get_user_meta($user_id, '_wc_points_history', true);
        if (!is_array($history)) $history = [];
        $history[] = [
            'date' => current_time('mysql'),
            'points' => $points,
            'reason' => $reason
        ];
        update_user_meta($user_id, '_wc_points_history', $history);
    }
    public static function get_history($user_id) {
        $history = get_user_meta($user_id, '_wc_points_history', true);
        return is_array($history) ? $history : [];
    }
}
