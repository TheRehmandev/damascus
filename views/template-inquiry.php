<?php
/*
Template Name: My Custom Template
Template Post Type: page  // Specify 'page' for page templates
*/
// Include the header
get_header();
// Check if the 'cart' query parameter is set
if (isset($_GET['cart'])) {
    // Extract the cart items from the query parameter
    $cartItems = explode(',', $_GET['cart']);
    $cartContents = [];
    foreach ($cartItems as $item) {
        list($productId, $quantity) = explode(':', $item);
        $cartContents[$productId] = $quantity;
    }
} else {
    $cartContents = [];
    // $inquiryType = 'direct';
    // // Get product information from the URL for direct inquiry
    // $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
    // $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
    // $product = $product_id ? get_post($product_id) : null;

    // // Get product name, SKU code, and quantity for direct inquiry
    // $product_name = $product ? $product->post_title : '';
    // $sku_code = $product ? get_field('product_skuarticle_code', $product_id) : '';
}
?>
<style>
    .form-container {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        /* max-width: 600px; */
        margin: 0 auto;
    }

    .form-group {
        display: flex;
        margin-bottom: 15px;
        flex-direction: column;
    }

    .form-group label {
        flex-basis: 100%;
        margin-bottom: 5px;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
        /* Added for consistency in box sizing */
    }

    .form-row {
        display: flex;
        justify-content: space-between;
    }

    .form-row>.form-group {
        flex-basis: 48%;
        /* Adjusted to allow for margin */
    }

    input[type="submit"] {
        background-color: #333;
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 4px;
        font-size: 16px;
    }

    input[type="submit"]:hover {
        background-color: #555;
    }

    .main-container {
        display: flex;
        max-width: 1140px;
        /* Adjust based on your design */
        padding-right: 15px;
        /* Bootstrap default padding */
        padding-left: 15px;
        /* Bootstrap default padding */
        margin-right: auto;
        /* Centers the container horizontally */
        margin-left: auto;
        /* Centers the container horizontally */
    }

    .side-container {
        width: 25%;
        padding: 22px 32px;
        border: 2px solid #e7e7e7 !important;
    }
    .side-container h2{
        margin-bottom: 13px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.01em;
    line-height: 32px;
    text-transform: uppercase !important;
    }
    .side-container h4{
        letter-spacing: -0.01em;
    font-size: 14px;
    font-weight: 600;
    }
    .side-container ul{
        list-style: none;
        padding: 0px;
    }
    .side-container ul li {
        padding: 12px 10px;
        font-weight: 500;
    word-break: break-word;
    color: var(--porto-heading-color);
    font-size: 14px;
    }
    .form-container {
        width: 75%;
        /* 75% width for form container */
        background-color: #ffffff;
        /* Example background color */
    }
</style>


<div class="main-container">
    <div class="side-container">
        <h2>Your Order</h2>
        <h4>Product</h4>
        <hr>
        <ul>
            <?php foreach ($cartContents as $id => $quantity) : ?>
                <?php
                $product = get_post($id);
                $product_name = $product ? $product->post_title : '';
                $sku_code = $product ? get_field('product_skuarticle_code', $id) : '';
                ?>
                <li>
                    <?php echo esc_html($product_name); ?> (<?php echo esc_html($sku_code); ?>) - x : <?php echo esc_html($quantity); ?>
                </li>
            <?php endforeach; ?>
        </ul>


    </div>
    <div class="form-container">
        <form method="post">
            <?php wp_nonce_field('submit_damascus_form', 'damascus_form_nonce'); ?>
            <?php foreach ($cartContents as $id => $quantity) : ?>
                <?php
                $product = get_post($id);
                $product_name = $product ? $product->post_title : '';
                $sku_code = $product ? get_field('product_skuarticle_code', $id) : '';
                ?>
                <input type="hidden" name="product_ids[]" value="<?php echo esc_attr($id); ?>">
                <input type="hidden" name="product_skus[]" value="<?php echo esc_attr($sku_code); ?>">
                <input type="hidden" name="product_quantities[]" value="<?php echo esc_attr($quantity); ?>">
                <input type="hidden" name="product_names[]" value="<?php echo esc_attr($product_name); ?>">
            <?php endforeach; ?>


            <!-- Hidden field for form submission identifier -->
            <input type="hidden" name="submit_damascus_form" value="1">

            <div class="form-group">
                <label for="fullName">Enter Your Full Name</label>
                <input type="text" id="fullName" placeholder="First Name" name="fullname">
                <span class="error" id="fullNameError"></span>
            </div>

            <div class="form-group">
                <label for="companyName">Company Name</label>
                <input type="text" id="companyName" placeholder="Enter Your Company Name" name="comp_name">
                <span class="error" id="companyNameError"></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Email Address" name="email">
                <span class="error" id="emailError"></span>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" placeholder="Address" name="address">
                <span class="error" id="addressError"></span>
            </div>

            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" placeholder="City" name="city">
                <span class="error" id="cityError"></span>
            </div>

            <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" placeholder="State" name="state">
                <span class="error" id="stateError"></span>
            </div>

            <div class="form-group">
                <label for="country">Country</label>
                <select value="USA" data-role="country-selector"></select>
                <span class="error" id="countryError"></span>
            </div>

            <div class="form-group">
                <label for="phoneNumber">Phone Number</label>
                <input type="tel" id="phoneNumber" placeholder="(xx)-xxx-xxxx-xxx" name="phone_number">
                <span class="error" id="phoneNumberError"></span>
            </div>

            <div class="form-group">
                <label for="mobileNumber">Mobile Number</label>
                <input type="tel" id="mobileNumber" placeholder="(xx)-xxx-xxxx-xxx" name="mobile_number">
                <span class="error" id="mobileNumberError"></span>
            </div>

            <div class="form-group">
                <label for="paymentMethod">Payment Method</label>
                <select id="paymentMethod" name="payment_method">
                    <option value="1">- Select -</option>
                    <option value="FOB">FOB</option>
                    <option value="C&amp;F">C&amp;F</option>
                    <option value="CIF">CIF</option>
                </select>
                <span class="error" id="paymentMethodError"></span>
            </div>

            <div class="form-group">
                <label for="shippingAddress">Shipping Address</label>
                <select id="shippingAddress" name="shipping_address">
                    <option value="1">- Select -</option>
                    <option value="BY SEA">BY SEA</option>
                    <option value="BY AIR">BY AIR</option>
                    <option value="DHL">DHL</option>
                </select>
                <span class="error" id="shippingAddressError"></span>
            </div>

            <div class="form-group">
                <input type="submit" value="Send Inquiry" onclick="return validateForm()">
            </div>
            <script>
                function validateForm() {
                    const fullName = document.getElementById('fullName').value.trim();
                    const companyName = document.getElementById('companyName').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const address = document.getElementById('address').value.trim();
                    const city = document.getElementById('city').value.trim();
                    const state = document.getElementById('state').value.trim();
                    // const phoneNumber = document.getElementById('phoneNumber').value.trim();
                    // const mobileNumber = document.getElementById('mobileNumber').value.trim();
                    const paymentMethod = document.getElementById('paymentMethod').value.trim();
                    const shippingAddress = document.getElementById('shippingAddress').value.trim();

                    // Error variables
                    const fullNameError = document.getElementById('fullNameError');
                    const companyNameError = document.getElementById('companyNameError');
                    const emailError = document.getElementById('emailError');
                    const addressError = document.getElementById('addressError');
                    const cityError = document.getElementById('cityError');
                    const stateError = document.getElementById('stateError');
                    // const phoneNumberError = document.getElementById('phoneNumberError');
                    // const mobileNumberError = document.getElementById('mobileNumberError');
                    const paymentMethodError = document.getElementById('paymentMethodError');
                    const shippingAddressError = document.getElementById('shippingAddressError');

                    // Reset previous error messages
                    fullNameError.textContent = '';
                    companyNameError.textContent = '';
                    emailError.textContent = '';
                    addressError.textContent = '';
                    cityError.textContent = '';
                    stateError.textContent = '';
                    countryError.textContent = '';
                    // phoneNumberError.textContent = '';
                    // mobileNumberError.textContent = '';
                    paymentMethodError.textContent = '';
                    shippingAddressError.textContent = '';

                    // Perform validation
                    let isValid = true;

                    if (fullName === '') {
                        fullNameError.textContent = 'Please enter your full name.';
                        isValid = false;
                    }

                    if (companyName === '') {
                        companyNameError.textContent = 'Please enter your company name.';
                        isValid = false;
                    }

                    if (email === '') {
                        emailError.textContent = 'Please enter your email address.';
                        isValid = false;
                    } else if (!isValidEmail(email)) {
                        emailError.textContent = 'Please enter a valid email address.';
                        isValid = false;
                    }

                    if (address === '') {
                        addressError.textContent = 'Please enter your address.';
                        isValid = false;
                    }

                    if (city === '') {
                        cityError.textContent = 'Please enter your city.';
                        isValid = false;
                    }

                    if (state === '') {
                        stateError.textContent = 'Please enter your state.';
                        isValid = false;
                    }

                    // phoneNumberInput.addEventListener('input', () => {
                    //     const phoneNumber = phoneNumberInput.value.trim(); // Get the trimmed phone number value
                    //     // Check if the phone number is valid
                    //     if (!isValidPhoneNumber(phoneNumber)) {
                    //         // If not valid, display error message
                    //         phoneNumberError.textContent = 'Please enter a valid phone number.';
                    //     } else {
                    //         // If valid, clear any previous error message
                    //         phoneNumberError.textContent = '';
                    //     }
                    // });

                    // if (mobileNumber === '') {
                    //     mobileNumberError.textContent = 'Please enter your mobile number.';
                    //     isValid = false;
                    // } else if (!isValidPhoneNumber(mobileNumber)) {
                    //     mobileNumberError.textContent = 'Please enter a valid mobile number.';
                    //     isValid = false;
                    // }

                    if (paymentMethod === '' || paymentMethod === '1') {
                        paymentMethodError.textContent = 'Please select your payment method.';
                        isValid = false;
                    }

                    if (shippingAddress === '' || shippingAddress === '1') {
                        shippingAddressError.textContent = 'Please select your shipping address.';
                        isValid = false;
                    }

                    return isValid;
                };

                const isValidEmail = (email) => {
                    // Basic email validation regex
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return emailRegex.test(email);
                };

                const isValidPhoneNumber = (phoneNumber) => {
                    // Basic phone number validation regex
                    const phoneRegex = /^\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/;
                    return phoneRegex.test(phoneNumber);
                };
                jQuery(document).ready(function() {
                    console.log(jQuery().jquery);
                    jQuery('#phoneNumber').inputmask('(99)-999-9999-999');
                    jQuery('#mobileNumber').inputmask('(99)-999-9999-999');
                });
            </script>

        </form>
    </div>
</div>


<?php

get_footer();
