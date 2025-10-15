<?php
// Get the WordPress header.
get_header();

$cart_contents = damascus_get_cart_contents();
?>
<style>
    .basket-items {
        list-style: none;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .basket-item {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 10px;
        background-color: #f2f2f2;
        padding: 10px;
        border-radius: 5px;
    }

    .basket-item-image {
        flex: 0 0 auto;
    }

    .basket-item-image img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }

    .basket-item-details {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .basket-item-actions {
        flex: 0 0 auto;
        display: flex;
        gap: 5px;
    }

    .cart-quantity {
        width: 50px;
    }

    .update-cart-quantity,
    .remove-from-basket-button {
        background-color: #007bff;
        color: #fff;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }

    .update-cart-quantity:hover,
    .remove-from-basket-button:hover {
        background-color: #0056b3;
    }

    .cart-container {
        width: 90%;
        margin: auto;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table th,
    .cart-table td {
        text-align: left;
        padding: 8px;
        border-bottom: 1px solid #ddd;
    }

    .cart-table th {
        background-color: #f2f2f2;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
    }

    .quantity-selector button {
        padding: 5px 10px;
        border: none;
        background-color: #5e5c5c;
        cursor: pointer;
    }

    .quantity-selector input {
        text-align: center;
        width: 60px;
        margin: 0 5px;
        border: 1px solid #ddd;
        padding: 6px 0px;
    }

    .remove-btn {
        background-color: red;
        color: white;
        padding: 5px 10px;
        border: none;
        cursor: pointer;
        text-decoration: none !important;
        margin-top: 10px;
    }

    .actions {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
    }

    .actions button {
        padding: 10px 20px;
        cursor: pointer;
        border: none;
    }

    .continue-shopping {
        background-color: #f2f2f2;
    }

    .checkout {
        background-color: green;
        color: white;
    }

    .product-info {
        display: flex;
        align-items: center;
    }

    .product-info img {
        width: 50px;
        margin-right: 10px;
    }

    /* You might want to add responsive design elements here */
    @media (max-width: 768px) {

        .cart-table,
        .actions {
            width: 100%;
        }

        .cart-table thead {
            display: none;
        }

        .cart-table tr {
            margin-bottom: 10px;
            display: block;
            border-bottom: none;
        }

        .cart-table td {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-left: 0;
            padding-right: 0;
        }

        .cart-table td::before {
            content: attr(data-label);
            flex-basis: 50%;
            text-align: left;
        }
    }
</style>
<div class="basket-container">
    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU Code</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- PHP loop to generate table rows -->
                <?php foreach ($cart_contents as $id => $quantity) : ?>
                    <?php
                    // Get product details
                    $product = get_post($id);
                    $product_name = $product ? $product->post_title : '';
                    $sku_code = $product ? get_field('product_skuarticle_code', $id) : '';
                    $featured_image_url = get_the_post_thumbnail_url($id, 'thumbnail'); // Get the URL of the featured image thumbnail
                    ?>

                    <tr>
                        <td>
                            <div class="product-info">
                                <?php if (!empty($featured_image_url)) : ?>
                                    <img src="<?php echo esc_url($featured_image_url); ?>" alt="<?php echo esc_attr($product_name); ?>">
                                <?php endif; ?>
                                <span><?php echo esc_html($product_name); ?></span>
                            </div>
                        </td>
                        <td><?php echo esc_html($sku_code); ?></td>
                        <td>
                            <div class="quantity-selector">
                                <input type="number" class="cart-quantity" value="<?php echo esc_attr($quantity); ?>" min="1">
                                <button class="update-cart-quantity" data-product-id="<?php echo esc_attr($id); ?>">Update</button>
                            </div>
                        </td>
                        <td>
                            <a href="<?php echo esc_url(add_query_arg(array('action' => 'remove_from_cart', 'product_id' => $id), home_url('/basket/'))); ?>" class="remove-from-basket-button remove-btn">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <!-- End of PHP loop -->
            </tbody>
        </table>

        <div class="actions">
            <button class="continue-shopping" id="continue-shopping">Continue Shopping</button>
            <button class="checkout" id="send-inquiry-button">Check Out</button>
        </div>
    </div>
</div>

<script>
    document.getElementById('continue-shopping').addEventListener('click', () => {
        window.location.href = '<?php echo home_url('/product'); ?>'
    });

    document.getElementById('send-inquiry-button').addEventListener('click', function() {
        var cartItems = [];
        document.querySelectorAll('.cart-container .cart-table tbody tr').forEach(function(row) {
            var productId = row.querySelector('.update-cart-quantity').dataset.productId;
            var quantity = row.querySelector('.cart-quantity').value;
            var productInfo = productId + ':' + quantity;
            console.log('Product:', productInfo); // Log product info to console
            cartItems.push(productId + ':' + quantity);
        });
        var inquiryUrl = '<?php echo home_url('/inquiry-form/?cart='); ?>' + encodeURIComponent(cartItems.join(','));
        window.location.href = inquiryUrl;
    });
</script>

</div>

<?php
// Get the WordPress footer.
get_footer();
