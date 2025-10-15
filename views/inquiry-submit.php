<?php
// Get the WordPress header.
get_header();

// Check if the order number is set in the URL.
if ( isset( $_GET['order_number'] ) && ! empty( $_GET['order_number'] ) ) {
    $order_number = sanitize_text_field( $_GET['order_number'] );

    // You can include additional logic here to retrieve order details from the database using the order number if needed.
    ?>
<style>
    .order-received-container {
    max-width: 700px;
    margin: 20px auto;
    padding: 40px;
    background-color: #f7f7f7;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.order-received-container h1 {
    margin-bottom: 25px;
    color: #4CAF50;
}

.order-received-details p {
    font-size: 18px;
    line-height: 1.6;
    color: #666;
}

.order-received-confirmation p {
    margin-top: 30px;
    font-weight: bold;
    color: #000;
}

</style>
    <div class="wrap">
        <div class="order-received-container">
            <h1>Order Received</h1>
            <div class="order-received-details">
                <p>Thank you for your inquiry!</p>
                <p>We have received your order and will get back to you shortly.</p>
                <div class="order-received-confirmation">
                    <p>Your confirmation number is: <strong><?php echo esc_html( $order_number ); ?></strong></p>
                </div>
            </div>
        </div>
    </div>

    <?php
} else {
    // If order number is not present, display a generic message or redirect elsewhere.
    echo '<div class="wrap"><p>Order number is missing. Please check your link or contact support if you believe this is an error.</p></div>';
}

// Get the WordPress footer.
get_footer();
?>

