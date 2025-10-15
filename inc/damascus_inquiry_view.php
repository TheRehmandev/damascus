<div class="wrap">
    <h1><?php echo esc_html__('View Inquiry', 'text-domain'); ?></h1>

    <h2><?php echo esc_html__('Inquiry Details', 'text-domain'); ?></h2>
    <table class="form-table" role="presentation">
        <tbody>
            <!-- Display the main inquiry details here -->
            <tr>
                <th scope="row"><?php echo esc_html__('Full Name', 'text-domain'); ?></th>
                <td><?php echo esc_html($inquiry->full_name); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Company Name', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->company_name ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Email', 'text-domain' ); ?></th>
                <td><a href="mailto:<?php echo esc_attr( $inquiry->email ); ?>"><?php echo esc_html( $inquiry->email ); ?></a></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Address', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->address ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'City', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->city ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'State', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->state ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Country', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->country ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Phone Number', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->phone_number ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Mobile Number', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->mobile_number ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Payment Method', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->payment_method ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Shipping Address', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->shipping_address ); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php echo esc_html__( 'Time', 'text-domain' ); ?></th>
                <td><?php echo esc_html( $inquiry->time ); ?></td>
            </tr>
        </tbody>
    </table>

    <h2><?php echo esc_html__('Line Items', 'text-domain'); ?></h2>
    <table class="form-table" role="presentation">
        <thead>
            <tr>
                <th><?php echo esc_html__('Product ID', 'text-domain'); ?></th>
                <th><?php echo esc_html__('Product Name', 'text-domain'); ?></th>
                <th><?php echo esc_html__('SKU Code', 'text-domain'); ?></th>
                <th><?php echo esc_html__('Quantity', 'text-domain'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($line_items as $item) : ?>
                <tr>
                    <td><?php echo esc_html($item->product_id); ?></td>
                    <td><?php echo esc_html($item->product_name); ?></td>
                    <td><?php echo esc_html($item->sku_code); ?></td>
                    <td><?php echo esc_html($item->quantity); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

