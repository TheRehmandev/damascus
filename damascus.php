<?php
/*
 * Plugin Name:       Damascus
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Handle the basics with this plugin.
 * Version:           1.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            John Smith
 * Author URI:        https://author.example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://example.com/my-plugin/
 * Text Domain:       my-basics-plugin
 * Domain Path:       /languages
 */
// Start session if not already started
if (!session_id()) {
    session_start();
}
// Register activation hook
register_activation_hook(__FILE__, 'damascus_activate');
function damascus_activate() {
    // Register the product post type
    damascus_register_product_post_type();
    damascus_create_submissions_table();
    damascus_create_page();
    // Flush rewrite rules to ensure the new post type's permalink structure is set up
    flush_rewrite_rules();
}

// Register deactivation hook
register_deactivation_hook(__FILE__, 'damascus_deactivate');
function damascus_deactivate() {
    // Unregister the product post type
    unregister_post_type('damascus_product');
    damascus_delete_pages();
    // Flush rewrite rules to remove the post type's permalink structure
    flush_rewrite_rules();
}



if(!defined('DAMASCUS')) {
    define( 'DAMASCUS', __FILE__ );
}
if(!defined('DAMASCUS_PLUGIN_PATH')) {
    define( "DAMASCUS_PLUGIN_PATH", plugin_dir_path(__FILE__) );
}
if(!defined('DAMASCUS_ASSETS_PATH')) {
    define( "DAMASCUS_ASSETS_PATH", plugins_url( 'assets/', __FILE__ ) );
}
if(!defined('DAMASCUS_WIDGET_ASSETS_PATH')) {
    define( "DAMASCUS_WIDGET_ASSETS_PATH", plugins_url( 'widgets/', __FILE__ ) );
}

require DAMASCUS_PLUGIN_PATH.'plugin-loader.php';