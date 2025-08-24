<?php 
/**
 * @package 	WordPress Plugin
 * @subpackage 	CMSMasters Content Composer
 * @version		1.5.9
 * 
 * Composer Functions
 * Created by CMSMasters
 * 
 */


function cmsms_composer_load_template($template_name, $args = array()) {
	$template = locate_template($template_name);
	$out = '';
	
	
	if (is_array($args) && !empty($args)) {
		extract($args);
	}
	
	
	include($template);
	
	
	return $out;
}

