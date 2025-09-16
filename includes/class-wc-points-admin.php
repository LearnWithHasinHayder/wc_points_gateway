<?php
// Admin panel for managing points and settings
if ( ! defined( 'ABSPATH' ) ) exit;

class WC_Points_Admin {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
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
        ?>
        <style>
        .wc-points-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            padding: 32px 24px 24px 24px;
            margin-bottom: 32px;
            max-width: 600px;
        }
        .wc-points-card h2 {
            margin-top: 0;
            font-size: 1.3em;
            color: #2271b1;
        }
        .wc-points-form-row {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 16px;
        }
        .wc-points-table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            background: #fff;
            width: 100%;
            max-width: 600px;
        }
        .wc-points-table th, .wc-points-table td {
            padding: 12px 16px;
            text-align: left;
        }
        .wc-points-table th {
            background: #f6f7f7;
            color: #333;
            font-weight: 600;
        }
        .wc-points-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .wc-points-table tr:hover {
            background: #f1f8ff;
        }
        </style>
        <div class="wrap">
            <h1 style="margin-bottom:32px;">WC Points Admin</h1>
            <div class="wc-points-card">
                <form method="post">
                    <h2>Add Points to User</h2>
                    <div class="wc-points-form-row">
                        <select name="user_id">
                            <?php foreach($users as $user): ?>
                                <option value="<?php echo $user->ID; ?>"><?php echo $user->user_login; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="points" value="1" min="1" style="width:100px;" />
                        <button type="submit" name="add_points" class="button button-primary">Add Points</button>
                    </div>
                </form>
            </div>
            <div class="wc-points-card">
                <h2>All Users & Current Points</h2>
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
        <?php
    }
}
