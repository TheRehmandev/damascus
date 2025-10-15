<?php
// Include the header
get_header();

// Start the loop.
while (have_posts()) : the_post();
    $product_code = get_field('product_skuarticle_code');
    $is_product_price = get_field('is_product_price');
    $product_price = get_field('product_price');
    $currency_symbol = get_option('damascus_currency_symbol', '$'); // Using the currency symbol variable
    $short_desc = get_field('product_short_description');

    // New fields
    $is_product_sale_price = get_field('is_product_sale_price_copy');
    $product_sale_price = get_field('product_sale_price');
    $is_product_colour = get_field('is_product_colour');
    $product_colour = get_field('product_colour');
    $is_product_weight = get_field('is_product_weight');
    $product_weight = get_field('product_weight');
    $is_product_size = get_field('is_product_size');
    $product_size = get_field('product_size');
    $product_desc = get_field('product_description')
?>

    <div class="product-container container">
        <div class="product-image">
            <?php the_post_thumbnail() ?>
        </div>
        <div class="product-details">
            <?php
            // Function to generate breadcrumbs
            function generate_breadcrumbs()
            {
                // Logic to generate breadcrumbs
                echo '<div class="breadcrumbs">';
                echo '<a href="' . home_url() . '">Home</a>';

                if (is_single()) {
                    $post_type = get_post_type();
                    if ($post_type === 'product') { // Replace 'your_custom_post_type' with your actual custom post type slug
                        $archive_url = get_post_type_archive_link($post_type);
                        echo '<span class="breadcrumb-divider"> / </span>';
                        echo '<a href="' . esc_url($archive_url) . '">Shop</a>';
                    }
                    echo '<span class="breadcrumb-divider"> / </span>';
                    echo '<span class="current-page">' . get_the_title() . '</span>'; // Product title
                } elseif (is_archive()) {
                    echo '<span class="breadcrumb-divider"> / </span>';
                    echo '<span class="current-page">' . single_cat_title('', false) . '</span>'; // Archive title
                }

                echo '</div>';
            }

            // Output breadcrumbs
            generate_breadcrumbs();
            ?>

            <h1><?php the_title(); ?></h1>

            <?php if ($product_code) : ?>
                <p><strong>Product Code:</strong> <span class="product-code"><?php echo esc_html($product_code); ?></span></p>
            <?php else : ?>
                <p>No product code available.</p>
            <?php endif; ?>

            <?php if ($is_product_price && $product_price != '') : ?>
                <?php if ($is_product_sale_price && $product_sale_price != '') : ?>
                    <p>
                        <span class="regular-price"><?php echo esc_html($currency_symbol) . '-' . esc_html($product_price); ?></span>
                        <span class="sale-price"><?php echo esc_html($currency_symbol) . '-' . esc_html($product_sale_price); ?></span>
                    </p>
                <?php else : ?>
                    <p><span class="product-price"><?php echo esc_html($currency_symbol) . '-' . esc_html($product_price); ?></span></p>
                <?php endif; ?>
            <?php endif; ?>


            <?php if ($is_product_colour && $product_colour != '') : ?>
                <p><strong>Product Colour:</strong>
                    <span class="color-circle" style="background-color: <?php echo esc_attr($product_colour); ?>;"></span>
                    <!-- <span class="color-name"><?php echo esc_html($product_colour); ?></span> -->
                </p>
            <?php endif; ?>


            <?php if ($is_product_weight && $product_weight != '') : ?>
                <p><strong>Product Weight:</strong> <?php echo esc_html($product_weight); ?></p>
            <?php endif; ?>

            <?php if ($is_product_size && $product_size != '') : ?>
                <p><strong>Product Size:</strong> <?php echo esc_html($product_size); ?></p>
            <?php endif; ?>

            <?php if ($short_desc) : ?>
                <?php echo $short_desc; ?>
            <?php endif; ?>
            <!-- display quantity number field -->
            <div class="quantity-container">
                <strong class="quantity-label">QTY:</strong>
                <input type="number" name="quantity" id="quantity" value="1" min="1" class="quantity-input">
            </div>
            <?php
            $product_id = get_the_ID();
            $product = get_post($product_id);

            // Get product name, SKU code, and quantity
            $product_name = $product ? $product->post_title : '';
            $sku_code = $product ? get_field('product_skuarticle_code') : '';
            $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : '';
            ?>
            <input type="hidden" id="productId" value="<?php echo esc_attr($product_id); ?>">

            <!-- <a href="<?php echo esc_url(home_url('/inquiry-form/')); ?>?" id="enquire-button" class="enquire-button">Enquire Now</a> -->
            <button id="enquire-button" class="enquire-button">Enquire Now</button>
            <a data-href="<?php echo home_url('/basket'); ?>" class="add-to-basket-button" id="myButton">
                Add to Basket
            </a>
            <script>
                // document.getElementById('enquire-button').addEventListener('click', function(event) {
                //     var quantity = document.getElementById('quantity').value;
                //     this.href += encodeURIComponent(quantity);
                //     this.href += '&product_name=<?php echo urlencode($product_name); ?>&sku_code=<?php echo urlencode($sku_code); ?>';
                // });
                document.getElementById('myButton').addEventListener('click', function() {
                    var siteUrl = this.getAttribute('data-href');
                    var productId = document.getElementById('productId').value;
                    var quantity = document.getElementById('quantity').value;
                    var newUrl = siteUrl + '?product_id=' + productId + '&quantity=' + quantity + '&action=add_to_cart';
                    // console.log(newUrl);
                    window.location.href = newUrl;
                });
                // document.getElementById('enquire-button').addEventListener('click', function(event) {
                //     var productId = '<?php echo $product_id; ?>'; // Get the product ID from PHP
                //     var quantity = document.getElementById('quantity').value;
                //     var productInfo = productId + ':' + quantity;
                //     this.href += '&cart=' + encodeURIComponent(productInfo);
                // });
                document.getElementById('enquire-button').addEventListener('click', function(event) {
                    var productId = '<?php echo $product_id; ?>'; // Get the product ID from PHP
                    var quantity = document.getElementById('quantity').value;
                    var productInfo = productId + ':' + quantity;

                    // Construct the URL for the inquiry form with the cart item data
                    var inquiryUrl = '<?php echo home_url('/inquiry-form/'); ?>?cart=' + encodeURIComponent(productInfo);

                    // Redirect to the inquiry form page
                    window.location.href = inquiryUrl;
                });
            </script>

        </div>
    </div>
    <div class="product-desc-cont container">
        <h2>
            Product Description
        </h2>
        <?php if ($product_desc) : ?>
            <?php echo $product_desc; ?>
        <?php endif; ?>
    </div>

<?php
// End the loop.
endwhile;

// Include the footer.
get_footer();
?>