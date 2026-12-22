<?php

defined('ABSPATH') || exit;

// Shortcode de contacto
add_shortcode('miritech_contact', function ($atts) {
    $atts = shortcode_atts([
        'label' => get_option('miritech_contact_label', 'Contact us')
    ], $atts, 'miritech_contact');

    return sprintf(
        '<a class="miritech-contact-link" href="%s">%s</a>',
        esc_url(home_url('/contact/')),
        esc_html($atts['label'])
    );
});

add_shortcode('miritech_services', function () {

    $services = new WP_Query([
        'post_type' => 'miritech_service',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'no_found_rows' => true
    ]);

    if (!$services->have_posts()) {
        return '<p>No services available.</p>';
    }

    // Recuperar categorías
    $categories = get_terms([
        'taxonomy' => 'miritech_service_category',
        'hide_empty' => true
    ]);

    $html = '<div class="miritech-services-catalog">';

    // Generar selector
    if (!is_wp_error($categories) && !empty($categories)) {

        $html .= '<label class="miritech-category-filter" hidden>
                    Filter by category
                    <select>
                        <option value="all">All services</option>';

        foreach ($categories as $category) {
            $html .= sprintf(
                '<option value="%s">%s</option>',
                esc_attr($category->term_id),
                esc_html($category->name)
            );
        }

        $html .= '</select></label>';
    }

    $html .= '<div class="miritech-services-list">';

    foreach ($services->posts as $service) {

        // Categorías del servicio
        $terms = get_the_terms(
            $service->ID,
            'miritech_service_category'
        );

        $category_ids = [];

        if ($terms && !is_wp_error($terms)) {
            $category_ids = wp_list_pluck($terms, 'term_id');
        }

        // Tecnologías
        $technologies = get_post_meta(
            $service->ID,
            'miritech_technologies',
            true
        );

        $tags = '';

        foreach (explode(',', (string) $technologies) as $technology) {

            $technology = trim($technology);

            if ($technology !== '') {
                $tags .= sprintf(
                    '<span class="miritech-tech-tag">%s</span>',
                    esc_html($technology)
                );
            }
        }

        $technology_html = '';

        if ($tags !== '') {
            $technology_html =
                '<div class="miritech-technologies">
                    <strong>Technologies</strong>
                    <div class="miritech-tech-list">' .
                        $tags .
                    '</div>
                </div>';
        }

        // Generar tarjeta
        $html .= sprintf(
            '<article class="miritech-service-item"
                      data-categories="%s">
                <h3>%s</h3>
                <p>%s</p>
                %s
            </article>',
            esc_attr(implode(' ', $category_ids)),
            esc_html(get_the_title($service)),
            esc_html(get_the_excerpt($service)),
            $technology_html
        );
    }

    return $html . '</div></div>';
});