<?php
/**
 * @package 	WordPress
 * @subpackage 	Pet Rescue
 * @version 	1.3.1
 * 
 * Gutenberg Module Colors Rules
 * Created by CMSMasters
 * 
 */


function cmsms_gutenberg_module_colors($custom_css = '', $is_editor = false) {
	$cmsms_option = cmsms_get_global_options();
	
	$editor = ($is_editor ? '.editor-styles-wrapper' : '');
	
	$custom_css .= "
/***************** Start Gutenberg Module Custom Colors Scheme Rules ******************/

	{$editor} .wp-block-quote,
	.editor-styles-wrapper .wp-block-freeform blockquote,
	.editor-styles-wrapper .wp-block-freeform blockquote p {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_color']) . "
	}
	
	{$editor} .wp-block-quote:before,
	.editor-styles-wrapper .wp-block-freeform blockquote:before {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	
	{$editor} .wp-block-calendar thead th {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}	
	
	/* Start Table Colors */
	{$editor} .wp-block-table th,
	{$editor} .wp-block-table td,
	{$editor} .wp-block-table.is-style-stripes th,
	{$editor} .wp-block-table.is-style-stripes td,
	.editor-styles-wrapper .wp-block-freeform .mce-item-table tbody tr th,
	.editor-styles-wrapper .wp-block-freeform .mce-item-table tbody tr td,
	.editor-styles-wrapper .wp-block-freeform table tbody tr th,
	.editor-styles-wrapper .wp-block-freeform table tbody tr td {
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_border']) . "
	}
	
	{$editor} .wp-block-table.is-style-stripes tr:nth-child(odd) th,
	{$editor} .wp-block-table.is-style-stripes tr:nth-child(odd) td {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_alternate']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	
	{$editor} .wp-block-table thead th,
	{$editor} .wp-block-table thead td,
	{$editor} .wp-block-freeform.mce-content-body > table thead th,
	{$editor} .wp-block-freeform.mce-content-body > table thead td {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	
	{$editor} .wp-block-table tfoot th,
	{$editor} .wp-block-table tfoot td,
	{$editor} .wp-block-freeform.mce-content-body > table tfoot th,
	{$editor} .wp-block-freeform.mce-content-body > table tfoot td {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_alternate']) . "
	}
	/* Finish Table Colors */

/***************** Finish Gutenberg Module Custom Colors Scheme Rules ******************/





/***************** Start Gutenberg Module General Colors Scheme Rules ******************/
	/* Start Main Content Font Color */
	body .editor-styles-wrapper,
	.editor-styles-wrapper select,
	.editor-styles-wrapper .wp-block-html .block-editor-plain-text,		
	.editor-styles-wrapper p.wp-block-subhead,
	{$editor} .wp-block-image figcaption,
	{$editor} .wp-block-audio figcaption,
	{$editor} .wp-block-video figcaption,
	{$editor} .wp-caption dd,
	{$editor} .wp-block-latest-posts .wp-block-latest-posts__post-date,
	{$editor} .wp-block-latest-comments .wp-block-latest-comments__comment-date,
	{$editor} .wp-block-search .wp-block-search__input {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_color']) . "
	}
	/* Finish Main Content Font Color */
	
	
	/* Start Primary Color */
	.editor-styles-wrapper a,
	.editor-styles-wrapper .wp-block-freeform.block-library-rich-text__tinymce a,
	.editor-styles-wrapper .wp-block-file .wp-block-file__textlink {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	/* Finish Primary Color */
	
	
	/* Start Highlight Color */
	.editor-styles-wrapper a:hover,
	.editor-styles-wrapper a:active,
	body .editor-styles-wrapper h1 a:hover,
	body .editor-styles-wrapper h1 a:active,
	body .editor-styles-wrapper h2 a:hover,
	body .editor-styles-wrapper h2 a:active,
	body .editor-styles-wrapper h3 a:hover,
	body .editor-styles-wrapper h3 a:active,
	body .editor-styles-wrapper h4 a:hover,
	body .editor-styles-wrapper h4 a:active,
	body .editor-styles-wrapper h5 a:hover,
	body .editor-styles-wrapper h5 a:active,
	body .editor-styles-wrapper h6 a:hover,
	body .editor-styles-wrapper h6 a:active,
	.editor-styles-wrapper div.wp-block .wp-block-freeform.block-library-rich-text__tinymce a:hover,
	.editor-styles-wrapper div.wp-block .wp-block-freeform.block-library-rich-text__tinymce a:active {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_hover']) . "
	}
	
	.editor-styles-wrapper select:focus {
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_hover']) . "
	}
	/* Finish Highlight Color */
	
	
	/* Start Headings Color */
	.editor-post-title__block .editor-post-title__input,
	body .editor-styles-wrapper h1 a,
	body .editor-styles-wrapper h2,
	body .editor-styles-wrapper h2 a,
	body .editor-styles-wrapper h3,
	body .editor-styles-wrapper h3 a,
	body .editor-styles-wrapper h4,
	body .editor-styles-wrapper h4 a,
	body .editor-styles-wrapper h5,
	body .editor-styles-wrapper h5 a,
	body .editor-styles-wrapper h6,
	body .editor-styles-wrapper h6 a,
	{$editor} .wp-block-pullquote,
	{$editor} .wp-block-search .wp-block-search__button	{
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_heading']) . "
	}
	
	{$editor} .wp-block-pullquote.is-style-solid-color {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_heading']) . "
	}
	
	{$editor} .wp-block-pullquote {
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_heading']) . "
	}
	/* Finish Headings Color */
	
	
	/* Start Main Background Color */
	{$editor} .wp-block-pullquote.is-style-solid-color,
	{$editor} .wp-block-cover, 
	{$editor} .wp-block-cover-image,
	{$editor} .wp-block-cover a,
	{$editor} .wp-block-cover a:hover {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
	}
	
	body .editor-styles-wrapper,
	.editor-styles-wrapper select {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
	}
	/* Finish Main Background Color */
	
	/* Start Alternate Background Color */
	{$editor} .wp-block-search .wp-block-search__input {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_alternate']) . "	
	}	
	/* Finish Alternate Background Color */	
	
	/* Start Borders Color */
	{$editor} .wp-block-separator.is-style-dots:before{
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_border']) . "
	}
	
	{$editor} .wp-block-separator:not(.is-style-dots):before {
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_border']) . "
	}
	
	.editor-styles-wrapper select,
	.editor-styles-wrapper .wp-block-freeform hr,
	{$editor} .wp-block-calendar,
	{$editor} .wp-block-search .wp-block-search__input {
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_border']) . "
	}
	/* Finish Borders Color */
	
	
	/* Start Buttons Colors */
	{$editor} .wp-block-button .wp-block-button__link:not(.has-text-color):not(.has-background),
	{$editor} .wp-block-file .wp-block-file__button,
	{$editor} .wp-block-file a.wp-block-file__button {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	
	{$editor} .wp-block-button .wp-block-button__link:not(.has-text-color):not(.has-background):hover,
	{$editor} .wp-block-button .wp-block-button__link:not(.has-text-color):not(.has-background):focus,
	{$editor} .wp-block-button .wp-block-button__link:not(.has-text-color):not(.has-background):active,
	{$editor} .wp-block-file .wp-block-file__button:hover,
	{$editor} .wp-block-file .wp-block-file__button:focus,
	{$editor} .wp-block-file .wp-block-file__button:active,
	{$editor} .wp-block-file a.wp-block-file__button:hover,
	{$editor} .wp-block-file a.wp-block-file__button:focus,
	{$editor} .wp-block-file a.wp-block-file__button:active {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_hover']) . "
	}
	
	{$editor} .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color):not(.has-background) {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	
	{$editor} .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color):not(.has-background):hover,
	{$editor} .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color):not(.has-background):focus,
	{$editor} .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color):not(.has-background):active {
		" . cmsms_color_css('color', $cmsms_option[CMSMS_SHORTNAME . '_default_bg']) . "
		" . cmsms_color_css('background-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
		" . cmsms_color_css('border-color', $cmsms_option[CMSMS_SHORTNAME . '_default_link']) . "
	}
	/* Finish Buttons Colors */
	

/***************** Finish Gutenberg Module General Colors Scheme Rules ******************/

";
	
	
	return $custom_css;
}

add_filter('cmsms_theme_colors_secondary_filter', 'cmsms_gutenberg_module_colors');

