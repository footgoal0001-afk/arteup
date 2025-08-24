<?php
/*
**==============================   
**    nioland Function File
**==============================
*/ 
// ===================theme=======================
require get_template_directory() . '/includes/functions/theme.php';
// ===================theme=======================
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;
// ============================== theme update ============================
if(class_exists('Nioland_update')):
    $myUpdateChecker = PucFactory::buildUpdateChecker(
        'https://themepanthers.com/updatedplugin/nioland/theme.json',
        __FILE__, //Full path to the main plugin file or functions.php.
        'nioland-theme-update'
    );
    endif;
// ============================== theme update ============================ 
add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );
 