<?php
/**
 * Plugin Name: Product Custom Data
 * Description: Custom Tabs + FAQ Elementor Widget for WooCommerce using SCF.
 * Version: 1.0
 * Author: Wp Pro Devs
 */

if (!defined('ABSPATH')) exit;

/*
|--------------------------------------------------------------------------
| Product Tabs
|--------------------------------------------------------------------------
*/
require_once(__DIR__ . '/includes/product-tabs.php');


/*
|--------------------------------------------------------------------------
| Elementor Widget Safe Load
|--------------------------------------------------------------------------
*/

function scf_init_elementor_widget() {

    // Check if Elementor is active
    if (!did_action('elementor/loaded')) {
        return;
    }

    add_action('elementor/widgets/register', function($widgets_manager) {

        require_once(__DIR__ . '/widgets/scf-faq-widget.php');

        if (class_exists('\SCF_FAQ_Widget')) {
            $widgets_manager->register(new \SCF_FAQ_Widget());
        }

    });

}

add_action('plugins_loaded', 'scf_init_elementor_widget');
