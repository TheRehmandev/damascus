<?php
// Add a new column to the CPT listing
function damascus_add_custom_column($columns) {
    $columns['product_category'] = __('Category', 'damascus');
    return $columns;
}

// Populate the new column with the category data
function damascus_custom_column_content($column, $post_id) {
    switch ($column) {
        case 'product_category':
            $terms = get_the_terms($post_id, 'product_category');
            if ($terms) {
                foreach ($terms as $term) {
                    echo $term->name;
                }
            }
            break;
    }
}

// Hook into the actions to add and populate the column
add_filter('manage_product_posts_columns', 'damascus_add_custom_column');
add_action('manage_product_posts_custom_column', 'damascus_custom_column_content', 10, 2);

// Add filter dropdown for categories and tags
function damascus_add_taxonomy_filters() {
    global $typenow;

    // Use the current post type
    if ($typenow == 'product') {
        $taxonomies = array('product_category', 'product_tag');

        foreach ($taxonomies as $tax_slug) {
            // Retrieve taxonomy data
            $tax_obj = get_taxonomy($tax_slug);
            $tax_name = $tax_obj->labels->name;
            $terms = get_terms($tax_slug);

            // Output the html for the dropdown filter
            if (count($terms) > 0) {
                echo "<select name='$tax_slug' id='$tax_slug' class='postform'>";
                echo "<option value=''>Show All $tax_name</option>";
                foreach ($terms as $term) {
                    echo '<option value='. $term->slug, isset($_GET[$tax_slug]) && $_GET[$tax_slug] == $term->slug ? ' selected="selected"' : '','>' . $term->name . ' (' . $term->count . ')</option>'; 
                }
                echo "</select>";
            }
        }
    }
}

// Hook the function into the action
add_action('restrict_manage_posts', 'damascus_add_taxonomy_filters');
function damascus_admin_column_width() {
    echo '
    <style type="text/css">
        .widefat .column-product_category { 
            width: 15%; /* Adjust the width as needed */
        }
    </style>
    ';
}
add_action('admin_head', 'damascus_admin_column_width');
