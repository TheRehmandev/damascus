<?php
function damascus_add_admin_menu()
{
    // Add main menu page
    add_menu_page(
        'AlterEcomm',           // Page title
        'AlterEcomm',           // Menu title
        'manage_options',       // Capability
        'alterecomm',           // Menu slug
        'damascus_settings_page', // Function that will render the settings page
        'dashicons-admin-generic', // Icon URL (dashicon)
        6                        // Position in menu
    );
    // // Add submenu page
    $hook_suffix = add_submenu_page(
        'alterecomm',             // Parent slug
        'Inquiries',
        'Inquiries',
        'manage_options',
        'damascus_inquiries',
        'damascus_display_inquiries_page',
        6
    );
     add_submenu_page(
        null, // parent_slug
        'View Inquiry', // page_title
        'View Inquiry', // menu_title
        'manage_options',
        'damascus_inquiry_view', // menu_slug
        'damascus_inquiry_view_page' // function
    );
     // Hook the function that loads the screen options
     add_action("load-$hook_suffix", 'damascus_load_screen_options');
}
add_action('admin_menu', 'damascus_add_admin_menu');

function damascus_settings_page()
{
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        return;
    }

    // Add the settings page content here
?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form action="options.php" method="post">
            <?php
            // Output security fields for the registered setting "alterecomm"
            settings_fields('alterecomm');
            // Output setting sections and their fields
            do_settings_sections('alterecomm');
            // Output save settings button
            submit_button('Save Settings');
            ?>
        </form>
    </div>
<?php
}
function damascus_load_screen_options() {
    add_screen_option('per_page', array(
        'label' => 'Inquiries per page',
        'default' => 10,
        'option' => 'inquiries_per_page'
    ));
}

function damascus_set_screen_options($status, $option, $value) {
    if ('inquiries_per_page' === $option) {
        return $value;
    }
    return $status;
}
add_filter('set-screen-option', 'damascus_set_screen_options', 10, 3);

function damascus_display_inquiries_page()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'damascus_submissions';

    // Fetch the inquiries from the database
    $inquiries = $wpdb->get_results("SELECT * FROM $table_name");

    // Include a separate file for handling the display table
    include_once DAMASCUS_PLUGIN_PATH . 'inc/damascus-list-table.php';
    // Create an instance of your WP_List_Table class
    $list_table = new Damascus_List_Table();
    $list_table->set_inquiry_data($inquiries);
    $list_table->prepare_items();

    // Display the list table within a form for bulk actions
?>
    <div class="wrap">
        <h1 class="wp-heading-inline"><?php esc_html_e('Inquiries', 'text-domain'); ?></h1>
        <form method="post">
            <?php
            wp_nonce_field('bulk-' . $list_table->_args['plural']);
            $list_table->display();
            ?>
        </form>
    </div>
<?php
}

function damascus_inquiry_view_page()
{
    $inquiry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    global $wpdb;
    $submissions_table = $wpdb->prefix . 'damascus_submissions';
    $lines_table = $wpdb->prefix . 'damascus_submission_lines';

    // Fetch the single inquiry from the submissions table
    $inquiry = $wpdb->get_row($wpdb->prepare("SELECT * FROM $submissions_table WHERE id = %d", $inquiry_id));

    // Fetch the line items for this inquiry from the submission_lines table
    $line_items = $wpdb->get_results($wpdb->prepare("SELECT * FROM $lines_table WHERE submission_id = %d", $inquiry_id));

    if ($inquiry) {
        // Pass the inquiry and line items data to the template
        include_once(DAMASCUS_PLUGIN_PATH . 'inc/damascus_inquiry_view.php');
    } else {
        echo '<div class="notice notice-error"><p>Inquiry not found.</p></div>';
    }
}

function damascus_register_settings()
{
    register_setting('alterecomm', 'damascus_product_label');
    register_setting('alterecomm', 'damascus_product_slug');
    register_setting('alterecomm', 'damascus_currency_symbol'); // Registering new setting for currency symbol
    register_setting('alterecomm', 'damascus_admin_email'); // Registering new setting for currency symbol

    add_settings_section(
        'damascus_product_settings',
        __('Product Custom Post Type Settings', 'text-domain'),
        'damascus_product_settings_section_cb',
        'alterecomm'
    );

    add_settings_field(
        'damascus_product_label_field',
        __('Product Label', 'text-domain'),
        'damascus_product_label_field_cb',
        'alterecomm',
        'damascus_product_settings'
    );

    add_settings_field(
        'damascus_product_slug_field',
        __('Product Slug', 'text-domain'),
        'damascus_product_slug_field_cb',
        'alterecomm',
        'damascus_product_settings'
    );

    add_settings_field(
        'damascus_currency_symbol_field',
        __('Currency Symbol', 'text-domain'),
        'damascus_currency_symbol_field_cb',
        'alterecomm',
        'damascus_product_settings'
    );

    add_settings_field(
        'damascus_admin_email',
        __('Admin Email', 'text-domain'),
        'damascus_admin_email_field_cb',
        'alterecomm',
        'damascus_product_settings'
    );
}

add_action('admin_init', 'damascus_register_settings');

function damascus_product_settings_section_cb()
{
    echo '<p>' . esc_html__('Customize the product post type.', 'text-domain') . '</p>';
}

function damascus_product_label_field_cb()
{
    $label = get_option('damascus_product_label');
    echo '<input type="text" id="damascus_product_label" name="damascus_product_label" value="' . esc_attr($label) . '" />';
}

function damascus_product_slug_field_cb()
{
    $slug = get_option('damascus_product_slug');
    echo '<input type="text" id="damascus_product_slug" name="damascus_product_slug" value="' . esc_attr($slug) . '" />';
}

function damascus_currency_symbol_field_cb()
{
    $currency_symbol = get_option('damascus_currency_symbol', '$'); // Default currency symbol is set to '$'
    echo '<input type="text" id="damascus_currency_symbol" name="damascus_currency_symbol" value="' . esc_attr($currency_symbol) . '" />';
}
function damascus_admin_email_field_cb()
{
    $admin_email = get_option('damascus_admin_email', ''); // Default currency symbol is set to '$'
    echo '<input type="email" id="damascus_admin_email" name="damascus_admin_email" value="' . esc_attr($admin_email) . '" />';
}

// Flush rewrite rules after settings have been saved
function damascus_flush_rewrite_rules()
{
    flush_rewrite_rules();
}
add_action('admin_init', 'damascus_flush_rewrite_rules');


if (isset($_GET['settings-updated']) && $_GET['settings-updated']) {
    // Set a transient to display the admin notice
    set_transient('damascus_settings_saved', 'yes', 5);
}
function damascus_admin_notices()
{
    // Check if our transient is set, and display the notice
    if (get_transient('damascus_settings_saved')) {
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved successfully.', 'text-domain') . '</p></div>';
        // Delete the transient so it's not shown until the next save
        delete_transient('damascus_settings_saved');
    }
}
add_action('admin_notices', 'damascus_admin_notices');
