<?php

defined('ABSPATH') || exit;

// Register service categories
add_action('init', function () {

    register_taxonomy(
        'miritech_service_category',
        ['miritech_service'],
        [
            'labels' => [
                'name' => 'Service Categories',
                'singular_name' => 'Service Category',
                'add_new_item' => 'Add New Category',
                'edit_item' => 'Edit Category'
            ],
            'hierarchical' => true,
            'public' => false,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'rewrite' => false
        ]
    );

});