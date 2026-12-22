<?php

defined('ABSPATH') || exit;

// Register REST API endpoint
add_action('rest_api_init', function () {
    register_rest_route('miritech/v1', '/contact', [
        'methods' => WP_REST_Server::READABLE,
        'callback' => function () {
            return rest_ensure_response([
                'label' => get_option(
                    'miritech_contact_label',
                    'Contact us'
                ),
                'url' => home_url('/contact/')
            ]);
        },
        'permission_callback' => '__return_true'
    ]);
});

add_action('rest_api_init', function () {
    register_rest_route('miritech/v1', '/contact', [
        'methods' => 'POST',

        'permission_callback' => function () {
            return current_user_can('manage_options');
        },

        'args' => [
            'label' => [
                'required' => true,
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field'
            ]
        ],

        'callback' => function ($request) {
            $label = $request->get_param('label');

            if ($label === '') {
                return new WP_Error(
                    'invalid_label',
                    'The label cannot be empty.',
                    ['status' => 400]
                );
            }

            update_option('miritech_contact_label', $label);

            return rest_ensure_response([
                'success' => true,
                'label' => get_option('miritech_contact_label')
            ]);
        }
    ]);
});
