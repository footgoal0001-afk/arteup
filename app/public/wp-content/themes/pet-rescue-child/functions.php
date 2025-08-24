<?php
/**
 * @package 	WordPress
 * @subpackage 	Pet Rescue Child
 * @version		1.0.0
 * 
 * Child Theme Functions File
 * Created by CMSMasters
 * 
 */


function pet_rescue_child_enqueue_styles() {
    wp_enqueue_style('pet-rescue-child-style', get_stylesheet_uri(), array(), '1.0.0', 'screen, print');
}

add_action('wp_enqueue_scripts', 'pet_rescue_child_enqueue_styles', 11);
?>