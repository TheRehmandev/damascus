<?php
function damascus_initialize_cart()
{
    if (!isset($_SESSION['damascus_cart'])) {
        $_SESSION['damascus_cart'] = array();
    }
}

function damascus_add_to_cart($product_id, $quantity)
{
    damascus_initialize_cart();
    // Check if the item already exists in the cart
    if (isset($_SESSION['damascus_cart'][$product_id])) {
        // Update the quantity
        $_SESSION['damascus_cart'][$product_id] += $quantity;
    } else {
        // Add to the cart
        $_SESSION['damascus_cart'][$product_id] = $quantity;
    }
}
function damascus_remove_from_cart($product_id)
{
    damascus_initialize_cart();
    // Check if the item exists in the cart
    if (isset($_SESSION['damascus_cart'][$product_id])) {
        // Remove the item from the cart
        unset($_SESSION['damascus_cart'][$product_id]);
    }
}

function damascus_update_cart_quantity()
{
    if (isset($_POST['product_id'], $_POST['quantity'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);

        damascus_initialize_cart();

        // Check if the item exists in the cart
        if (isset($_SESSION['damascus_cart'][$product_id])) {
            // Update the quantity
            $_SESSION['damascus_cart'][$product_id] = $quantity;
            wp_send_json_success(); // Send success response
        } else {
            wp_send_json_error('Product not found in the cart.'); // Send error response
        }
    } else {
        wp_send_json_error('Invalid request.'); // Send error response
    }
}
add_action('wp_ajax_update_cart_quantity', 'damascus_update_cart_quantity');
add_action('wp_ajax_nopriv_update_cart_quantity', 'damascus_update_cart_quantity'); // Allow non-logged-in users to access the AJAX handler


function damascus_get_cart_contents()
{
    damascus_initialize_cart();
    return $_SESSION['damascus_cart'];
}

