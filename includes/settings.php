<?php

defined('ABSPATH') || exit;

// Register plugin settings
add_action('admin_init', function () {
    register_setting(
        'miritech_tools_settings',
        'miritech_contact_label',
        [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => 'Contact us'
        ]
    );
});

// Register admin menu
add_action('admin_menu', function () {
    add_options_page(
        'Miritech Tools Settings',
        'Miritech Tools',
        'manage_options',
        'miritech-tools',
        'miritech_tools_settings_page'
    );
});

// Render settings page
function miritech_tools_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>Miritech Tools Settings</h1>

        <form method="post" action="options.php">
            <?php settings_fields('miritech_tools_settings'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="miritech_contact_label">
                            Default button label
                        </label>
                    </th>
                    <td>
                        <input type="text"
                               id="miritech_contact_label"
                               name="miritech_contact_label"
                               class="regular-text"
                               value="<?php echo esc_attr(
                                   get_option('miritech_contact_label', 'Contact us')
                               ); ?>"
                               required>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}