<?php
function damascus_handle_form_submission()
{
    // Check if the form is submitted
    if (isset($_POST['submit_damascus_form'])) {

        // Security check - Verify nonce field
        if (!isset($_POST['damascus_form_nonce']) || !wp_verify_nonce($_POST['damascus_form_nonce'], 'submit_damascus_form')) {
            wp_die('Security check failed');
        }
        global $wpdb;
        $table_name_submissions = $wpdb->prefix . 'damascus_submissions';
        $table_name_lines = $wpdb->prefix . 'damascus_submission_lines';

        // Sanitize form data
        $full_name = sanitize_text_field($_POST['fullname']);
        $company_name = sanitize_text_field($_POST['comp_name']);
        $email = sanitize_email($_POST['email']);
        $address = sanitize_text_field($_POST['address']);
        $city = sanitize_text_field($_POST['city']);
        $state = sanitize_text_field($_POST['state']);
        $country = sanitize_text_field($_POST['country']);
        $phone_number = sanitize_text_field($_POST['phone_number']);
        $mobile_number = sanitize_text_field($_POST['mobile_number']);
        $payment_method = sanitize_text_field($_POST['payment_method']);
        $shipping_address = sanitize_text_field($_POST['shipping_address']);
        // $order_number = wp_generate_uuid4();
        // Alternatively, for a numeric order number, you could use:
        $order_number = rand(100000, 999999); // This is less likely to be unique
        // You might want to check that this number isn't already in use:
        $existing = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name_submissions WHERE order_number = %d", $order_number));
        while ($existing > 0) {
            $order_number = rand(100000, 999999);
            $existing = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name_submissions WHERE order_number = %d", $order_number));
        }

        // Insert data into the submissions table
        $insert_result = $wpdb->insert(
            $table_name_submissions,
            array(
                'order_number' => $order_number,
                'full_name' => $full_name,
                'company_name' => $company_name,
                'email' => $email,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'country' => $country,
                'phone_number' => $phone_number,
                'mobile_number' => $mobile_number,
                'payment_method' => $payment_method,
                'shipping_address' => $shipping_address,
                'time' => current_time('mysql')
            )
        );

        if (false === $insert_result) {
            wp_die("Error: Data insertion failed.");
        }

        // Get the ID of the inserted submission
        $submission_id = $wpdb->insert_id;

        // Insert line items into the submission_lines table
        if (isset($_POST['product_ids']) && is_array($_POST['product_ids'])) {
            foreach ($_POST['product_ids'] as $index => $product_id) {
                $product_name = sanitize_text_field($_POST['product_names'][$index]);
                $sku_code = sanitize_text_field($_POST['product_skus'][$index]);
                $quantity = intval($_POST['product_quantities'][$index]);

                $wpdb->insert(
                    $table_name_lines,
                    array(
                        'submission_id' => $submission_id,
                        'product_id' => $product_id,
                        'product_name' => $product_name,
                        'sku_code' => $sku_code,
                        'quantity' => $quantity
                    )
                );
            }
        }
        // Fetch the line items for this submission
        $line_items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}damascus_submission_lines WHERE submission_id = %d", $submission_id));
        if (false === $insert_result) {
            // Handle insertion error
            echo "Error: Data insertion failed.";
        } else {
            // Send email to admin
            $admin_email = get_option('damascus_admin_email', '');;
            $subject = 'New Inquiry Submitted';
            $message = "A new inquiry has been submitted:\n\n";
            $message .= "Full Name: $full_name\n";
            $message .= "Company Name: $company_name\n";
            $message .= "Email: $email\n";
            $message .= "Address: $address\n";
            $message .= "City: $city\n";
            $message .= "State: $state\n";
            $message .= "Country: $country\n";
            $message .= "Phone Number: $phone_number\n";
            $message .= "Mobile Number: $mobile_number\n";
            $message .= "Payment Method: $payment_method\n";
            $message .= "Shipping Address: $shipping_address\n\n";

            // Add line items to the message
            $message .= "Line Items:\n";
            foreach ($line_items as $item) {
                $message .= "Product ID: " . $item->product_id . "\n";
                $message .= "Product Name: " . $item->product_name . "\n";
                $message .= "SKU Code: " . $item->sku_code . "\n";
                $message .= "Quantity: " . $item->quantity . "\n\n";
            }


            wp_mail($admin_email, $subject, $message);
            // Data inserted successfully
            // Redirect to the inquiry page after form submission
            wp_safe_redirect(add_query_arg('order_number', $order_number, home_url('/inquiry-submit-page')));
            exit;
        }
    }
}

add_action('init', 'damascus_handle_form_submission');
