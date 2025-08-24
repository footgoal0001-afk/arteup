<?php
/**
 * Created by PhpStorm.
 * User: MSI
 * Date: 21/08/2015
 * Time: 9:45 SA
 */
add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles', 20 );

function enqueue_parent_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_uri() );
}


function add_ticker_to_header() {
    echo '<div id="ticker-container">';
    echo do_shortcode('[t4b-ticker]');
    echo '</div>';
}
add_action('wp_head', 'add_ticker_to_header');

