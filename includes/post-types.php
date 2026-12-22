<?php

defined('ABSPATH') || exit;

// Register custom post type
function miritech_register_services() {
    register_post_type('miritech_service', [
        'labels' => [
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service'
        ],
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-portfolio',
        'rewrite' => [
            'slug' => 'miritech-service'
        ],
        'supports' => [
            'title',
            'editor',
            'excerpt',
            'thumbnail'
        ]
    ]);
}

add_action('init', 'miritech_register_services');