<?php
function damascus_single_product_template($single_template) {
    global $post;

    if ($post->post_type == 'product') {
        $single_template = DAMASCUS_PLUGIN_PATH . 'views/single-product.php';
    }

    return $single_template;
}
add_filter('single_template', 'damascus_single_product_template');

function damascus_enqueue_single_product_styles() {
    if ( is_singular('product') ) { // Change 'product' to your actual custom post type name
        wp_enqueue_style('damascus-single-product-style', DAMASCUS_ASSETS_PATH . 'css/style.css', array(), '1.0.0', 'all');
    }
}
add_action('wp_enqueue_scripts', 'damascus_enqueue_single_product_styles');
