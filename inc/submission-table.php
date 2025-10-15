<?php
function damascus_create_submissions_table()
{
    global $wpdb;
    $table_name1 = $wpdb->prefix . 'damascus_submissions';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name1 (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            order_number text,
            full_name text NOT NULL,
            company_name text,
            email text NOT NULL,
            address text NOT NULL,
            city text NOT NULL,
            state text NOT NULL,
            country text NOT NULL,
            phone_number text,
            mobile_number text,
            payment_method text,
            shipping_address text,
            time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

    $table_name2 = $wpdb->prefix . 'damascus_submission_lines';

    $sql2 = "CREATE TABLE $table_name2 (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    submission_id int NOT NULL,
    product_id mediumint(9) NOT NULL,
    product_name text NOT NULL,
    sku_code text NOT NULL,
    quantity smallint(5) NOT NULL,
    PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    dbDelta($sql2);
}
