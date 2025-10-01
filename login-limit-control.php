<?php
/**
 * Plugin Name: Login Limit Control
 * Description: Control and limit user logins from the admin panel on a per-user basis.
 * Version: 1.0
 * Author: teshvenk - https://www.linkedin.com/in/teshvenk/
 */

// 🔹 Add fields in user profile
add_action('show_user_profile', 'llc_login_limit_field');
add_action('edit_user_profile', 'llc_login_limit_field');

function llc_login_limit_field($user) {
    $limit = get_user_meta($user->ID, 'login_limit', true);
    $used  = get_user_meta($user->ID, 'login_count_used', true);
    ?>
    <h3>Login Limit Control</h3>
    <table class="form-table">
        <tr>
            <th><label for="login_limit">Allowed Logins</label></th>
            <td>
                <input type="number" name="login_limit" value="<?php echo esc_attr($limit); ?>" />
                <p class="description">Maximum number of logins allowed for this user.</p>
            </td>
        </tr>
        <tr>
            <th><label>Logins Used</label></th>
            <td>
                <?php echo intval($used); ?>
                <p class="description">Number of logins already used.</p>
            </td>
        </tr>
    </table>
    <?php
}

add_action('personal_options_update', 'llc_save_login_limit_field');
add_action('edit_user_profile_update', 'llc_save_login_limit_field');

function llc_save_login_limit_field($user_id) {
    if (current_user_can('edit_user', $user_id)) {
        update_user_meta($user_id, 'login_limit', intval($_POST['login_limit']));
    }
}

// 🔹 Track logins and block if limit reached
add_action('wp_login', function($user_login, $user) {
    $limit = get_user_meta($user->ID, 'login_limit', true);
    $used  = get_user_meta($user->ID, 'login_count_used', true);

    if ($limit && $used >= $limit) {
        wp_logout();
        wp_die('Your login limit has been reached. Please contact the administrator.');
    }

    update_user_meta($user->ID, 'login_count_used', intval($used) + 1);
}, 10, 2);
