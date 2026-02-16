<?php
if (!defined('ABSPATH')) exit;

add_filter('woocommerce_product_tabs', 'scf_add_custom_product_tabs');

function scf_add_custom_product_tabs($tabs) {

    if (!is_product()) return $tabs;
    if (!function_exists('get_field')) return $tabs;

    global $post;

    $custom_tabs = get_field('product_tab', $post->ID);

    if ($custom_tabs && is_array($custom_tabs)) {

        $priority = 31;

        foreach ($custom_tabs as $index => $tab) {

            if (!empty($tab['title']) && !empty($tab['content'])) {

                $tabs['scf_tab_' . $index] = array(
                    'title'    => esc_html($tab['title']),
                    'priority' => $priority + $index,
                    'callback' => function() use ($tab) {
                        echo '<div class="scf-custom-tab-content">';
                        echo wp_kses_post($tab['content']);
                        echo '</div>';
                    }
                );
            }
        }
    }

    return $tabs;
}
