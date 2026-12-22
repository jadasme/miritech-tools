<?php
/**
 * Plugin Name: Miritech Tools
 * Description: Custom WordPress functionality.
 * Version: 1.1.0
 * Author: Miritech Industries
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 */

defined('ABSPATH') || exit;

define('MIRITECH_TOOLS_VERSION', '1.1.0');

// Load modules
require_once __DIR__ . '/includes/post-types.php';
require_once __DIR__ . '/includes/taxonomies.php';
require_once __DIR__ . '/includes/metadata.php';
require_once __DIR__ . '/includes/admin.php';
require_once __DIR__ . '/includes/shortcodes.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/rest-api.php';

// Footer action
add_action('wp_footer', function () {
    echo "\n<!-- Miritech Tools is active -->\n";
});

// Body class filter
add_filter('body_class', function ($classes) {

    if (is_page('services-elementor')) {
        $classes[] = 'miritech-services-page';
    }

    return $classes;
});

// Load assets
add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'miritech-tools',
        plugin_dir_url(__FILE__) . 'assets/miritech-tools.css',
        [],
        MIRITECH_TOOLS_VERSION
    );

    wp_enqueue_script(
        'miritech-tools',
        plugin_dir_url(__FILE__) . 'assets/miritech-tools.js',
        [],
        MIRITECH_TOOLS_VERSION,
        true
    );

});

// Activation hook
register_activation_hook(__FILE__, function () {

    if (!post_type_exists('miritech_service')) {
        miritech_register_services();
    }

    flush_rewrite_rules(false);

});

// Deactivation hook
register_deactivation_hook(__FILE__, function () {

    if (post_type_exists('miritech_service')) {
        unregister_post_type('miritech_service');
    }

    flush_rewrite_rules(false);

});