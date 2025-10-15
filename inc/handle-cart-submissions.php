<?php
function damascus_handle_cart_action() {
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        switch ($action) {
            case 'add_to_cart':
                // Handle add to cart action
                $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
                $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1; // Default quantity to 1
                damascus_add_to_cart($product_id, $quantity);
                wp_redirect(home_url('/basket/')); // Redirect to the basket page
                exit;
            case 'remove_from_cart':
                // Handle remove from cart action
                $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
                damascus_remove_from_cart($product_id);
                wp_redirect(home_url('/basket/')); // Redirect to the basket page
                exit;
            default:
                // Unknown action, do nothing
                break;
        }
    }
}
add_action('template_redirect', 'damascus_handle_cart_action');
