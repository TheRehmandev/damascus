<?php
if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

class Damascus_List_Table extends WP_List_Table
{

    private $inquiry_data = array();

    public function set_inquiry_data($inquiries)
    {
        $this->inquiry_data = $inquiries;
    }

    public function prepare_items()
    {
        $columns = $this->get_columns();
        $hidden = array();
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = array($columns, $hidden, $sortable);
        $this->process_bulk_action();
        // $this->add_screen_option($args = array());
        // Handle pagination
        $per_page = $this->get_items_per_page('inquiries_per_page', 10); // Default 10 items per page
        $current_page = $this->get_pagenum();
        $total_items = count($this->inquiry_data);

        $this->set_pagination_args(array(
            'total_items' => $total_items,
            'per_page'    => $per_page,
        ));

        // Slice the data array based on the current page
        $this->items = array_slice($this->inquiry_data, (($current_page - 1) * $per_page), $per_page);
    }
    public function get_sortable_columns()
    {
        return array(
            'full_name' => array('full_name', false),  // true means it's initially sorted
            'email' => array('email', false),
            'phone_number' => array('phone_number', false),
            // Add more sortable columns as needed
        );
    }

    public function get_columns()
    {
        return array(
            'cb' => '<input type="checkbox" />', // to allow bulk actions
            'full_name' => 'Full Name',
            'email' => 'Email',
            'phone_number' => 'Phone Number',
            'view' => 'View', // This will be the view button
            // ... add more columns as needed
        );
    }

    protected function column_default($item, $column_name)
    {
        switch ($column_name) {
            case 'view':
                // Generate the link to the view page for this inquiry
                $view_link = admin_url('admin.php?page=damascus_inquiry_view&id=' . $item->id);
                return '<a href="' . $view_link . '">View</a>';
            default:
                return isset($item->$column_name) ? $item->$column_name : 'No data';
        }
    }

    public function __construct()
    {
        parent::__construct(array(
            'singular' => 'inquiry',
            'plural'   => 'inquiries',
            'ajax'     => false,
        ));
        
    }
    public function display_tablenav($which)
    {
        if ($which == 'top' || $which == 'bottom') {
    ?>
            <div class="tablenav <?php echo esc_attr($which); ?>">
                <div class="alignleft actions">
                    <?php $this->bulk_actions(); ?>
                </div>
                <?php
                $this->pagination($which);
                ?>
                <br class="clear" />
            </div>
    <?php
        }
    }
    public function get_bulk_actions()
    {
        $actions = array(
            'delete' => 'Delete', // Add your bulk actions here
            // Add more actions as needed
        );
        return $actions;
    }
    public function process_bulk_action()
    {
        error_log('Processing bulk action: ' . $this->current_action());
        $action = $this->current_action();

        if ('delete' === $action) {
            // Verify the nonce
            check_admin_referer('bulk-' . $this->_args['plural']);

            // Check user permissions
            if (!current_user_can('manage_options')) {
                wp_die('You do not have sufficient permissions to perform this action.');
            }

            // Retrieve the selected items
            $selected_ids = isset($_REQUEST['inquiry']) ? array_map('intval', $_REQUEST['inquiry']) : array();

            // Perform deletion for each selected item
            foreach ($selected_ids as $id) {
                delete_inquiry($id);
            }

            // Redirect back to the list table page after deletion
            $redirect_url = admin_url('admin.php?page=damascus_inquiries');
            echo '<script>window.location.href="' . esc_js($redirect_url) . '";</script>';
            exit;
        }
    }
    public function column_cb($item)
    {
        return sprintf(
            '<input type="checkbox" name="inquiry[]" value="%s" />',
            $item->id
        );
    }
}
function delete_inquiry($inquiry_id)
{
    global $wpdb;

    // Check if the inquiry ID is valid
    if (!$inquiry_id || !is_numeric($inquiry_id)) {
        return false;
    }

    // Define the table name
    $table_name = $wpdb->prefix . 'damascus_submissions';

    // Prepare the SQL query to delete the inquiry
    $query = $wpdb->prepare("DELETE FROM $table_name WHERE id = %d", $inquiry_id);

    // Execute the query
    $result = $wpdb->query($query);

    // Check if deletion was successful
    return false !== $result;
}
