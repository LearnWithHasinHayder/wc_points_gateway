<?php
// Admin panel for managing points and settings
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_Admin {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_styles']);
    }
    public function enqueue_admin_styles($hook) {
        // Only load on our plugin page
        if ($hook !== 'toplevel_page_wc_points') return;
        wp_enqueue_style(
            'wc-points-admin-style',
            plugins_url('../assets/css/admin-style.css', __FILE__),
            [],
            filemtime(plugin_dir_path(__FILE__) . '../assets/css/admin-style.css')
        );
    }
    public function add_menu() {
        add_menu_page('WC Points', 'WC Points', 'manage_options', 'wc_points', [$this, 'admin_page']);
    }
    public function admin_page() {
        if (isset($_POST['add_points'])) {
            $user_id = intval($_POST['user_id']);
            $points = intval($_POST['points']);
            WC_Points_Manager::add_points($user_id, $points, 'Admin adjustment');
            echo '<div class="updated"><p>Points added!</p></div>';
        }
        $users = get_users(['fields' => ['ID', 'user_login']]);
        // Get current point conversion rate from gateway settings
        $conversion_rate = 1;
        if (class_exists('WC_Points_Gateway')) {
            $gateways = WC()->payment_gateways ? WC()->payment_gateways->payment_gateways() : [];
            if (isset($gateways['wc_points_gateway'])) {
                $conversion_rate = $gateways['wc_points_gateway']->get_option('conversion_rate', 1);
            }
        }
        ?>
        <div class="wrap wc-points-center">
            <div class="wc-points-title">WC Points Admin</div>
            <div class="wc-points-card">
                <form method="post">
                    <h2>Add Points to User</h2>
                    <div class="wc-points-conversion-info">
                        <strong>Current Point Conversion Rate:</strong> 1 point = <?php echo esc_html($conversion_rate); ?> <?php echo esc_html(get_woocommerce_currency_symbol()); ?>
                    </div>
                    <div class="wc-points-form-row">
                        <select name="user_id" required>
                            <option value="">Select User</option>
                            <?php foreach($users as $user): ?>
                                <option value="<?php echo $user->ID; ?>"><?php echo $user->user_login; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="points" value="10" min="1" placeholder="Points" required />
                        <button type="submit" name="add_points">Add Points</button>
                    </div>
                </form>
            </div>
            <div class="wc-points-card">
                <h2>All Users & Current Points</h2>
                <div class="wc-points-table-container">
                    <table class="wc-points-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?php echo esc_html($user->user_login); ?></td>
                                    <td><?php echo intval(WC_Points_Manager::get_points($user->ID)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
    }
}
