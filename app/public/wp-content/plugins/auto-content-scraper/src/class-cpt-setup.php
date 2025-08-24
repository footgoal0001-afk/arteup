<?php

class ACS_CPT_Setup {

    public function __construct() {
        add_action( 'init', array( $this, 'register_campaign_cpt' ) );
    }

    public function register_campaign_cpt() {
        $labels = array(
            'name'                  => _x( 'Campaigns', 'Post type general name', 'auto-content-scraper' ),
            'singular_name'         => _x( 'Campaign', 'Post type singular name', 'auto-content-scraper' ),
            'menu_name'             => _x( 'Campaigns', 'Admin Menu text', 'auto-content-scraper' ),
            'name_admin_bar'        => _x( 'Campaign', 'Add New on Toolbar', 'auto-content-scraper' ),
            'add_new'               => __( 'Add New', 'auto-content-scraper' ),
            'add_new_item'          => __( 'Add New Campaign', 'auto-content-scraper' ),
            'new_item'              => __( 'New Campaign', 'auto-content-scraper' ),
            'edit_item'             => __( 'Edit Campaign', 'auto-content-scraper' ),
            'view_item'             => __( 'View Campaign', 'auto-content-scraper' ),
            'all_items'             => __( 'All Campaigns', 'auto-content-scraper' ),
            'search_items'          => __( 'Search Campaigns', 'auto-content-scraper' ),
            'parent_item_colon'     => __( 'Parent Campaigns:', 'auto-content-scraper' ),
            'not_found'             => __( 'No campaigns found.', 'auto-content-scraper' ),
            'not_found_in_trash'    => __( 'No campaigns found in Trash.', 'auto-content-scraper' ),
            'featured_image'        => _x( 'Campaign Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'auto-content-scraper' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'auto-content-scraper' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'auto-content-scraper' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'auto-content-scraper' ),
            'archives'              => _x( 'Campaign archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'auto-content-scraper' ),
            'insert_into_item'      => _x( 'Insert into campaign', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'auto-content-scraper' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this campaign', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'auto-content-scraper' ),
            'filter_items_list'     => _x( 'Filter campaigns list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'auto-content-scraper' ),
            'items_list_navigation' => _x( 'Campaigns list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'auto-content-scraper' ),
            'items_list'            => _x( 'Campaigns list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'auto-content-scraper' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'campaign' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments' ),
            'show_in_rest'       => true,
        );

        register_post_type( 'campaign', $args );
    }
}

new ACS_CPT_Setup();
