<?php

defined('ABSPATH') || exit;

// Register custom admin column
add_filter('manage_miritech_service_posts_columns', function ($columns) {

    $new_columns = [];

    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;

        if ($key === 'title') {
            $new_columns['miritech_technologies'] = 'Technologies';
        }
    }

    return $new_columns;
});

// Render custom admin column
add_action('manage_miritech_service_posts_custom_column',
    function ($column, $post_id) {

        if ($column === 'miritech_technologies') {

            $technologies = get_post_meta(
                $post_id,
                'miritech_technologies',
                true
            );

            echo $technologies !== ''
                ? esc_html($technologies)
                : '—';
        }
    },
    10,
    2
);
