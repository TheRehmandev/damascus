<?php

/**
 * Damascus Loader class.
 *
 * @category   Class
 * @package    Damascus
 * @subpackage WordPress
 * //@author     WP Cone <hello@wpcone.com>
 * @copyright  2020 WP Cone
 * @since      1.0.0
 * php version 7.4
 */

if (!defined('ABSPATH')) {
    // Exit if accessed directly.
    exit;
}
final class DAMASCUS
{

    public function __construct()
    {
        // Include the ACF plugin file from inc/plugin/acf/acf.php
        include_once DAMASCUS_PLUGIN_PATH . 'inc/plugins/advanced-custom-fields/acf.php';
        // Hide the ACF admin menu item.
        add_filter('acf/settings/show_admin', '__return_false');
        include_once DAMASCUS_PLUGIN_PATH . 'inc/custom-fields.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/post-types/custom-texonomy.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/post-types/tax-custom-fields.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/view-settings.php';
        // Admin table filter and category
        include_once DAMASCUS_PLUGIN_PATH . 'inc/admin-tablefilter.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/register-template.php';

        // Settings Page 
        include_once DAMASCUS_PLUGIN_PATH . 'inc/settings.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/submission-table.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/submission-store.php';

        // Cart Funtionality 
        include_once DAMASCUS_PLUGIN_PATH . 'inc/handle-cart.php';
        include_once DAMASCUS_PLUGIN_PATH . 'inc/handle-cart-submissions.php';
        function damascus_create_page()
        {
            $pages = array(
                array(
                    'post_title'   => __('Inquiry Form', 'damascus'),
                    'post_content' => '[custom_template]',
                    'post_status'  => 'publish',
                    'post_type'    => 'page'
                ),
                array(
                    'post_title'   => __('Inquiry Submit Page', 'damascus'),
                    'post_content' => '[inqiury_submit]',
                    'post_status'  => 'publish',
                    'post_type'    => 'page'
                ),
                array(
                    'post_title'   => __('Basket', 'damascus'),
                    'post_content' => '[basket_page]',
                    'post_status'  => 'publish',
                    'post_type'    => 'page'
                )
                // Add more page arguments as needed
            );

            $saved_page_ids = array(); // Initialize an array to store the page IDs

            foreach ($pages as $page_args) {
                // Insert the page and get its id.
                $page_id = wp_insert_post($page_args);
                // Save page id to the array
                $saved_page_ids[] = $page_id;
            }
            // Save page ids to the database.
            add_option('damascus_save_inquiry_page_ids', $saved_page_ids);
        }
        function damascus_delete_pages()
        {
            // Get the saved page IDs
            $saved_page_ids = get_option('damascus_save_inquiry_page_ids');

            // Check if any saved page IDs exist
            if ($saved_page_ids && is_array($saved_page_ids)) {
                // Loop through each saved page ID and delete the page
                foreach ($saved_page_ids as $page_id) {
                    // Delete the saved page
                    wp_delete_post($page_id, true);
                }

                // Delete the saved page IDs record from the database
                delete_option('damascus_save_inquiry_page_ids');
            }
        }

        // Additional initialization code can go here
        // Function to register the product post type
        function damascus_register_product_post_type()
        {
            include_once DAMASCUS_PLUGIN_PATH . 'inc/post-types/product.php';
            register_post_type('product', $args);
        }

        // Register the product post type on plugin initialization
        add_action('init', 'damascus_register_product_post_type');
        add_action('init', 'damascus_initialize_cart');
        add_action('wp_enqueue_scripts', 'damascus_enqueue_scripts');
        function damascus_enqueue_scripts()
        {
            wp_enqueue_script('jquery');
            // Enqueue your custom script
            wp_enqueue_script('damascus-custom-script', DAMASCUS_ASSETS_PATH . '/js/script.js', array('jquery'), '1.0', true);

            // Enqueue the inputmask plugin
            wp_enqueue_script('inputmask-script', 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js', array('jquery'), '5.0.6', true);

            // Enqueue the countrySelector plugin
            wp_enqueue_script('country-selector-script', DAMASCUS_ASSETS_PATH . '/js/jquery.countrySelector.js', array('jquery'), '1.0', true);

            // Enqueue the countrySelector plugin CSS
            wp_enqueue_style('damascus-country-style', DAMASCUS_ASSETS_PATH . '/css/jquery-countryselector.min.css');

            // Localize the custom script with the 'ajax_object' data
            wp_localize_script('damascus-custom-script', 'ajax_object', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('ajax-nonce')
            ));
        }
    }

    // Other class methods can go here
}

// Initialize the DAMASCUS class
new DAMASCUS();
