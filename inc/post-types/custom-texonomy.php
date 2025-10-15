<?php
add_action('init', function () {
    register_taxonomy('product_category', array(
        0 => 'product',
    ), array(
        'labels' => array(
            'name' => 'Categories',
            'singular_name' => 'Category',
            'menu_name' => 'Categories',
            'all_items' => 'All Categories',
            'edit_item' => 'Edit Category',
            'view_item' => 'View Category',
            'update_item' => 'Update Category',
            'add_new_item' => 'Add New Category',
            'new_item_name' => 'New Category Name',
            'search_items' => 'Search Categories',
            'popular_items' => 'Popular Categories',
            'separate_items_with_commas' => 'Separate categories with commas',
            'add_or_remove_items' => 'Add or remove categories',
            'choose_from_most_used' => 'Choose from the most used categories',
            'not_found' => 'No categories found',
            'no_terms' => 'No categories',
            'items_list_navigation' => 'Categories list navigation',
            'items_list' => 'Categories list',
            'back_to_items' => '← Go to categories',
            'item_link' => 'Category Link',
            'item_link_description' => 'A link to a category',
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
    ));

    register_taxonomy('product_tag', array(
        0 => 'product',
    ), array(
        'labels' => array(
            'name' => 'Tags',
            'singular_name' => 'Tag',
            'menu_name' => 'Tags',
            'all_items' => 'All Tags',
            'edit_item' => 'Edit Tag',
            'view_item' => 'View Tag',
            'update_item' => 'Update Tag',
            'add_new_item' => 'Add New Tag',
            'new_item_name' => 'New Tag Name',
            'search_items' => 'Search Tags',
            'popular_items' => 'Popular Tags',
            'separate_items_with_commas' => 'Separate tags with commas',
            'add_or_remove_items' => 'Add or remove tags',
            'choose_from_most_used' => 'Choose from the most used tags',
            'not_found' => 'No tags found',
            'no_terms' => 'No tags',
            'items_list_navigation' => 'Tags list navigation',
            'items_list' => 'Tags list',
            'back_to_items' => '← Go to tags',
            'item_link' => 'Tag Link',
            'item_link_description' => 'A link to a tag',
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
    ));
});
