<?php
/**
 * Theme functions and definitions.
 */
function nioland_child_enqueue_styles() {

    if ( SCRIPT_DEBUG ) {
        wp_enqueue_style( 'nioland-style' , get_template_directory_uri() . '/style.css' );
    } else {
        wp_enqueue_style( 'nioland-minified-style' , get_template_directory_uri() . '/style.min.css' );
    }

    wp_enqueue_style( 'nioland-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'nioland-style' ),
        wp_get_theme()->get('Version')
    );
}

add_action(  'wp_enqueue_scripts', 'nioland_child_enqueue_styles' );