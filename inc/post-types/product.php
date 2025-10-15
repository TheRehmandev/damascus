<?php
 $label = get_option('damascus_product_label', 'Products');
 $slug = get_option('damascus_product_slug', 'products');
 
 $labels = array(
     'name' => _x($label, 'Post Type General Name', 'damascus'),
     'singular_name' => _x($label, 'Post Type Singular Name', 'damascus'),
     'menu_name' => _x($label, 'Admin Menu text', 'damascus'),
     'name_admin_bar' => _x($label, 'Add New on Toolbar', 'damascus'),
     'archives' => __($label . ' Archives', 'damascus'),
     'attributes' => __($label . ' Attributes', 'damascus'),
     'parent_item_colon' => __('Parent ' . $label . ':', 'damascus'),
     'all_items' => __('All ' . $label, 'damascus'),
     'add_new_item' => __('Add New ' . $label, 'damascus'),
     'add_new' => __('Add New', 'damascus'),
     'new_item' => __('New ' . $label, 'damascus'),
     'edit_item' => __('Edit ' . $label, 'damascus'),
     'update_item' => __('Update ' . $label, 'damascus'),
     'view_item' => __('View ' . $label, 'damascus'),
     'view_items' => __('View ' . $label . 's', 'damascus'),
     'search_items' => __('Search ' . $label, 'damascus'),
     'not_found' => __('Not found', 'damascus'),
     'not_found_in_trash' => __('Not found in Trash', 'damascus'),
     'featured_image' => __('Featured Image', 'damascus'),
     'set_featured_image' => __('Set featured image', 'damascus'),
     'remove_featured_image' => __('Remove featured image', 'damascus'),
     'use_featured_image' => __('Use as featured image', 'damascus'),
     'insert_into_item' => __('Insert into ' . $label, 'damascus'),
     'uploaded_to_this_item' => __('Uploaded to this ' . $label, 'damascus'),
     'items_list' => __($label . 's list', 'damascus'),
     'items_list_navigation' => __($label . 's list navigation', 'damascus'),
     'filter_items_list' => __('Filter ' . $label . 's list', 'damascus'),
 );
 
 $args = array(
     'label' => $label,
     'description' => __('', 'damascus'),
     'labels' => $labels,
     'menu_icon' => 'dashicons-store',
     'supports' => array('title', 'thumbnail', 'revisions', 'author', 'page-attributes'),
     'taxonomies' => array(),
     'public' => true,
     'show_ui' => true,
     'show_in_menu' => true,
     'menu_position' => 5,
     'show_in_admin_bar' => true,
     'show_in_nav_menus' => true,
     'can_export' => true,
     'has_archive' => true,
     'rewrite' => array('slug' => $slug), // Use the $slug variable for rewrite
     'hierarchical' => false,
     'exclude_from_search' => false,
     'show_in_rest' => true,
     'publicly_queryable' => true,
     'capability_type' => 'post',
 );

 
