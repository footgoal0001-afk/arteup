<?php

/* @author    2codeThemes
*  @package   WPQA/shortcodes
*  @version   1.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/* Tags shortcode */
function wpqa_tags_shortcode($atts, $content = null) {
	$a = shortcode_atts( array(
			'type' => wpqa_question_tags,
			'post_type' => wpqa_questions_type,
			'style' => 'simple',
			'sort' => '',
			'order' => '',
			'number' => '3',
			'slider' => '',
			'follow' => '',
			'tags' => '{}',
	), $atts );
	$out = '';
	$tags_tax = $tag_type = (isset($a["type"])?wpqa_decode_data($a["type"]):"");
	$tag_post_type = (isset($a["post_type"]) && $a["post_type"] != ""?esc_html($a["post_type"]):"");
	$tag_style = (isset($a["style"]) && $a["style"] != ""?esc_html($a["style"]):"");
	$tag_sort = (isset($a["sort"]) && $a["sort"] != ""?esc_html($a["sort"]):"");
	$order_feed = (isset($a["order"]) && $a["order"] != ""?esc_html($a["order"]):"");
	$tag_per = (int)(isset($a["number"]) && $a["number"] != ""?$a["number"]:3);
	$tags_slider = (isset($a["slider"]) && $a["slider"] != ""?esc_html($a["slider"]):"");
	$follow_category = (isset($a["follow"]) && $a["follow"] != ""?esc_html($a["follow"]):"");
	$tags = (isset($a['tags']) && $a['tags'] != ""?unserialize(base64_decode($a['tags'])):array());
	$question_tags = ((!is_array($tags_tax) && ($tags_tax == wpqa_question_tags || $tags_tax == wpqa_questions_type)) || (is_array($tags_tax) && (in_array(wpqa_question_tags,$tags_tax) || in_array(wpqa_questions_type,$tags_tax)))?true:false);
	$meta_query = ($tag_sort == "meta_value_num"?array('meta_query' => array("relation" => "or",array("key" => "tag_follow_count","compare" => "NOT EXISTS"),array("key" => "tag_follow_count","value" => 0,"compare" => ">="))):array());
	if (is_array($tags) && !empty($tags)) {
		$terms = $tags;
	}else {
		$exclude = apply_filters('wpqa_exclude_question_tag',array());
		$terms = get_terms(array_merge($exclude,$meta_query,array(
			'taxonomy'   => $tags_tax,
			'orderby'    => $tag_sort,
			'order'      => $order_feed,
			'number'     => $tag_per,
			'hide_empty' => 0,
		)));
	}
	if (!empty($terms) && !is_wp_error($terms)) {
		$theme_sidebar = wpqa_sidebars("sidebar_where");
		$out .= '<div class="d-flex flex-wrap '.($follow_category == "on" && $tag_style == "simple_follow" && $question_tags == true?'row row-warp row-boot cats-sections tags-sections':'tagcloud '.($tag_style == "advanced"?"row row-warp row-boot":"tagcloud-simple")).'">';
			$tax_col = "col6 col-boot-sm-6";
			$slider_number = 2;
			foreach ($terms as $term) {
				include locate_template("theme-parts/show-tags.php");
			}
		$out .= '</div>';
	}
	return $out;
}?>