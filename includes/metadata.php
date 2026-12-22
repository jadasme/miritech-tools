<?php

defined('ABSPATH') || exit;

// Register service meta box
add_action('add_meta_boxes_miritech_service', function () {
    add_meta_box(
        'miritech_service_technologies',
        'Service Technologies',
        'miritech_render_technologies_box',
        'miritech_service',
        'normal',
        'default'
    );
});

// Render meta box
function miritech_render_technologies_box($post) {

    wp_nonce_field(
        'miritech_save_service_meta_' . $post->ID,
        'miritech_service_nonce'
    );

    $technologies = get_post_meta(
        $post->ID,
        'miritech_technologies',
        true
    );

    ?>
    <p>
        <label for="miritech_technologies">
            Technologies used:
        </label>
    </p>

    <input type="text"
           id="miritech_technologies"
           name="miritech_technologies"
           value="<?php echo esc_attr($technologies); ?>"
           class="widefat"
           placeholder="PHP, Python, JavaScript">

    <p class="description">
        Separate technologies with commas.
    </p>
    <?php
}

// Save service meta box
add_action('save_post_miritech_service', function ($post_id) {

    // Ignore autosaves and revisions
    if (wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id)) {
        return;
    }

    // Verify nonce
    if (
        !isset($_POST['miritech_service_nonce']) ||
        !is_string($_POST['miritech_service_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['miritech_service_nonce'])
            ),
            'miritech_save_service_meta_' . $post_id
        )
    ) {
        return;
    }

    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Validate and save field
    if (
        isset($_POST['miritech_technologies']) &&
        is_string($_POST['miritech_technologies'])
    ) {
        $technologies = sanitize_text_field(
            wp_unslash($_POST['miritech_technologies'])
        );

        update_post_meta(
            $post_id,
            'miritech_technologies',
            $technologies
        );
    }
});
