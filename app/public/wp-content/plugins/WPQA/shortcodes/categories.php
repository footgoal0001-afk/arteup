<?php

/* @author    2codeThemes
*  @package   WPQA/shortcodes
*  @version   1.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/* Categories shortcode */
function wpqa_categories_shortcode($atts, $content = null) {
	$a = shortcode_atts( array(
			'type' => wpqa_question_categories,
			'post_type' => wpqa_questions_type,
			'style' => 'simple',
			'sort' => '',
			'order' => '',
			'number' => '3',
			'slider' => '',
			'follow' => '',
			'categories' => '{}',
	), $atts );
	$out = '';
	$cats_tax = (isset($a["type"])?wpqa_decode_data($a["type"]):"");
	$cat_post_type = (isset($a["post_type"]) && $a["post_type"] != ""?esc_html($a["post_type"]):"");
	$cat_style = (isset($a["style"]) && $a["style"] != ""?esc_html($a["style"]):"");
	$cat_sort = (isset($a["sort"]) && $a["sort"] != ""?esc_html($a["sort"]):"");
	$order_feed = (isset($a["order"]) && $a["order"] != ""?esc_html($a["order"]):"");
	$cat_per = (int)(isset($a["number"]) && $a["number"] != ""?$a["number"]:3);
	$cats_slider = (isset($a["slider"]) && $a["slider"] != ""?esc_html($a["slider"]):"");
	$follow_category = (isset($a["follow"]) && $a["follow"] != ""?esc_html($a["follow"]):"");
	$categories = (isset($a['categories']) && $a['categories'] != ""?unserialize(base64_decode($a['categories'])):array());
	$question_categories = ((!is_array($cats_tax) && ($cats_tax == wpqa_question_categories || $cats_tax == wpqa_questions_type)) || (is_array($cats_tax) && (in_array(wpqa_question_categories,$cats_tax) || in_array(wpqa_questions_type,$cats_tax)))?true:false);
	$meta_query = ($cat_sort == "meta_value_num"?array('meta_query' => array("relation" => "or",array("key" => "cat_follow_count","compare" => "NOT EXISTS"),array("key" => "cat_follow_count","value" => 0,"compare" => ">="))):array());
	if (is_array($categories) && !empty($categories)) {
		$terms = $categories;
	}else {
		$exclude = apply_filters('wpqa_exclude_question_category',array());
		$terms = get_terms(array_merge($exclude,$meta_query,array(
			'taxonomy'   => $cats_tax,
			'orderby'    => $cat_sort,
			'order'      => $order_feed,
			'number'     => $cat_per,
			'hide_empty' => 0,
		)));
	}
	if (!empty($terms) && !is_wp_error($terms)) {
		$theme_sidebar = wpqa_sidebars("sidebar_where");
		$out .= '<div class="row row-warp row-boot cats-sections cat_'.$cat_style.'">';
			$tax_col = "col6 col-boot-sm-6";
			$slider_number = 2;
			if (has_discy()) {
				if ($question_categories == true && ($cat_style == "with_icon_1" || $cat_style == "with_icon_2" || $cat_style == "with_icon_3" || $cat_style == "with_icon_4" || $cat_style == "with_cover_1" || $cat_style == "with_cover_2" || $cat_style == "with_cover_3")) {
					$tax_col = "col4";
					$slider_number = 3;
					if ($theme_sidebar == "full") {
						$tax_col = "col3";
						$slider_number = 4;
					}
				}else if ($theme_sidebar == "full" && $question_categories == true && ($cat_style == "with_cover_4" || $cat_style == "with_cover_5" || $cat_style == "with_cover_6")) {
					$tax_col = "col4";
					$slider_number = 3;
				}else {
					if ($theme_sidebar == "full") {
						$tax_col = "col4";
						$slider_number = 3;
					}
				}
			}else {
				$tax_col = "col-boot-sm-6";
				if ($question_categories == true && ($cat_style == "simple_follow" || $cat_style == "with_icon_1" || $cat_style == "with_icon_2" || $cat_style == "with_icon_3" || $cat_style == "with_icon_4")) {
					$tax_col = "col-boot-12";
				}else if ($question_categories == true && ($cat_style == "with_cover_1" || $cat_style == "with_cover_3")) {
					$tax_col = "col-boot-sm-4";
					if ($theme_sidebar == "full") {
						$tax_col = "col-boot-sm-3";
					}
				}else if ($theme_sidebar == "full" && $question_categories == true && ($cat_style == "with_cover_4" || $cat_style == "with_cover_6")) {
					$tax_col = "col-boot-sm-4";
				}
			}
			$cat_k = 0;
			if ($cats_slider == "on") {
				$out .= "<div class='slider-feed-wrap slider-cat-wrap'><ul class='slider-owl'>";
			}
			foreach ($terms as $term) {
				$cat_k++;
				if ($cats_slider == "on" && $cat_k == 1) {
					$out .= "<li class='slider-item'>";
				}
				$tax_id = $term->term_id;
				$category_icon = get_term_meta($tax_id,prefix_terms."category_icon",true);
				if ($follow_category == "on") {
					$cat_follow = get_term_meta($tax_id,"cat_follow",true);
				}
				include locate_template("theme-parts/show-categories.php");
				if ($cats_slider == "on" && $cat_k == $slider_number) {
					$out .= "</li>";
					$cat_k = 0;
				}
			}
			if ($cats_slider == "on") {
				$out .= "</ul></div>";
			}
		$out .= '</div>';
	}
	return $out;
}?>