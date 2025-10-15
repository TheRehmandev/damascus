<?php
// function damascus_register_custom_template($templates) {
//     $templates[DAMASCUS_PLUGIN_PATH . 'views/template-inquiry.php'] = 'Inquiry Template';
//     return $templates;
// }
// add_filter('theme_page_templates', 'damascus_register_custom_template');

// function damascus_redirect_custom_template($template) {
//     $post = get_post();
//     $page_template = get_post_meta($post->ID, '_wp_page_template', true);

//     if ('views/template-inquiry.php' == basename($page_template)) {
//         $template = DAMASCUS_PLUGIN_PATH . 'views/template-inquiry.php';
//     }

//     return $template;
// }
// add_filter('template_include', 'damascus_redirect_custom_template');

// function custom_template_include($template) {
//     // Check if we're viewing a specific page
//     if (is_page('inquiry-form')) {
//         // Path to your custom template file
//         $custom_template = DAMASCUS_PLUGIN_PATH . 'views/template-inquiry.php';
        
//         // Check if the custom template file exists
//         if (file_exists($custom_template)) {
//             return $custom_template;
//         }
//     }
    
//     return $template;
// }
// add_filter('template_include', 'custom_template_include');


// function custom_inquiry_shortcode() {
//     ob_start(); // Start output buffering
//     include_once(DAMASCUS_PLUGIN_PATH . 'views/template-inquiry.php'); // Include your custom template
//     return ob_get_clean(); // Return the buffered output
// }
// add_shortcode('inquiry_form', 'custom_inquiry_shortcode'); // Define your shortcode

function custom_template_shortcode() {
    ob_start(); // Start output buffering

    // Check if we're viewing a specific page
    if (is_page('inquiry-form')) {
        // Path to your custom template file
        $custom_template = DAMASCUS_PLUGIN_PATH . 'views/template-inquiry.php';

        // Check if the custom template file exists
        if (file_exists($custom_template)) {
            include $custom_template;
        }
    }

    return ob_get_clean(); // Return buffered content
}
add_shortcode('custom_template', 'custom_template_shortcode');
function inquiry_submit_page_shortcode() {
    ob_start(); // Start output buffering

    // Check if we're viewing a specific page
    if (is_page('inquiry-submit-page')) {
        // Path to your custom template file
        $inquiry_submit = DAMASCUS_PLUGIN_PATH . 'views/inquiry-submit.php';

        // Check if the custom template file exists
        if (file_exists($inquiry_submit)) {
            include $inquiry_submit;
        }
    }

    return ob_get_clean(); // Return buffered content
}
add_shortcode('inqiury_submit', 'inquiry_submit_page_shortcode');
function basket_page_shortcode() {
    ob_start(); // Start output buffering

    // Check if we're viewing a specific page
    if (is_page('basket')) {
        // Path to your custom template file
        $inquiry_submit = DAMASCUS_PLUGIN_PATH . 'views/basket.php';

        // Check if the custom template file exists
        if (file_exists($inquiry_submit)) {
            include $inquiry_submit;
        }
    }

    return ob_get_clean(); // Return buffered content
}
add_shortcode('basket_page', 'basket_page_shortcode');
