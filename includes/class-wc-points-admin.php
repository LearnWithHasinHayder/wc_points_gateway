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
        <div class="wrap">
            <h1>WC Points Admin</h1>
            <form method="post">
                <h2>Add Points to User</h2>
                <select name="user_id">
                    <?php foreach($users as $user): ?>
                        <option value="<?php echo $user->ID; ?>"><?php echo $user->user_login; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="points" value="1" min="1" />
                <button type="submit" name="add_points" class="button button-primary">Add Points</button>
            </form>

            <h2 style="margin-top:40px;">All Users & Current Points</h2>
            <table class="widefat fixed striped">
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
        <?php
    }
}
