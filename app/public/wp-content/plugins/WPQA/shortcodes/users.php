<?php

/* @author    2codeThemes
*  @package   WPQA/shortcodes
*  @version   1.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/* Users shortcode */
function wpqa_users_shortcode($atts, $content = null) {
	$a = shortcode_atts( array(
			'role' => '',
			'sort' => '',
			'style' => '',
			'masonry' => '',
			'order' => '',
			'slider' => '',
			'number' => '',
			'user_shows' => '',
			'specific_user' => '',
			'users' => '',
	), $atts );
	$out = '';
	$user_group = (isset($a["role"])?wpqa_decode_data($a["role"]):"");
	$user_sort = (isset($a["sort"]) && $a["sort"] != ""?esc_html($a["sort"]):"");
	$user_style = (isset($a["style"]) && $a["style"] != ""?esc_html($a["style"]):"");
	$masonry_style = (isset($a["masonry"]) && $a["masonry"] != ""?esc_html($a["masonry"]):"");
	$user_order = (isset($a["order"]) && $a["order"] != ""?esc_html($a["order"]):"");
	$number = (int)(isset($a["number"]) && $a["number"] != ""?$a["number"]:4);
	$users_slider = (isset($a["slider"]) && $a["slider"] != ""?esc_html($a["slider"]):"");
	$user_shows = (isset($a["user_shows"]) && $a["user_shows"] != ""?esc_html($a["user_shows"]):"");
	$specific_user = (isset($a["specific_user"])?wpqa_decode_data($a["specific_user"]):"");
	$users = (isset($a['users'])?wpqa_decode_data($a['users']):array());

	$theme_sidebar = wpqa_sidebars("sidebar_where");
	$user_col = "col6 col-boot-sm-6";
	if (($user_style == "columns" && $theme_sidebar == "menu_left") || ($user_style == "small_grid" && $theme_sidebar != "full")) {
		$user_col = "col4 col-boot-sm-4";
	}else if ($theme_sidebar == "full") {
		$user_col = "col3 col-boot-sm-3";
	}
	
	if (is_array($users) && !empty($users)) {
		$query = $users;
	}else {
		$active_points = wpqa_options("active_points");
		$user_sort     = (isset($_GET["user_filter"]) && $_GET["user_filter"] != ""?esc_html($_GET["user_filter"]):(isset($user_sort) && $user_sort != ""?$user_sort:"user_registered"));
		$user_order    = (isset($_GET["user_filter"]) && ($_GET["user_filter"] == "ID" || $_GET["user_filter"] == "display_name" || $_GET["user_filter"] == "user_registered")?"ASC":$user_order);
		$role__in      = array('role__in' => (isset($user_group) && is_array($user_group)?$user_group:array()));
		$specific_user = ($user_shows == "users" && isset($specific_user) && $specific_user != ""?$specific_user:"");
		$specific_user = ($specific_user != ""?explode(",",$specific_user):array());
		$include       = (is_array($specific_user) && !empty($specific_user)?array('include' => $specific_user):array());

		$author__not_in = array();
		$block_users = wpqa_options("block_users");
		if ($block_users == "on") {
			$user_id = get_current_user_id();
			if ($user_id > 0) {
				$get_block_users = get_user_meta($user_id,"wpqa_block_users",true);
				if (is_array($get_block_users) && !empty($get_block_users)) {
					$author__not_in = $get_block_users;
				}
			}
		}

		if (($user_sort == "points" && $active_points == "on") || $user_sort == "followers" || $user_sort == "the_best_answer" || $user_sort == "post_count" || $user_sort == "question_count" || $user_sort == "answers" || $user_sort == "comments") {
			$user_key = $user_sort;
			if ($user_sort == "the_best_answer") {
				$user_key = "wpqa_count_best_answers";
			}else if ($user_sort == "post_count") {
				$user_key = "wpqa_posts_count";
			}else if ($user_sort == "question_count") {
				$user_key = "wpqa_questions_count";
			}else if ($user_sort == "answers") {
				$user_key = "wpqa_answers_count";
			}else if ($user_sort == "comments") {
				$user_key = "wpqa_comments_count";
			}else if ($user_sort == "followers") {
				$user_key = "count_following_you";
			}
			$args = array_merge($include,$role__in,array(
				'orderby'    => 'meta_value_num',
				'order'      => $user_order,
				'number'     => $number,
				'fields'     => 'ID',
				'exclude'    => $author__not_in
			));
			$query = new WP_User_Query($args);
			$total_query = $query->get_total();
			$total_pages = ceil($total_query/$number);
			$get_results = true;
		}else {
			if ($user_sort != "user_registered" && $user_sort != "display_name" && $user_sort != "ID") {
				$user_sort = "user_registered";
			}
			$args = array_merge($include,$role__in,array(
				'orderby'    => $user_sort,
				'order'      => $user_order,
				'number'     => $number,
				'fields'     => 'ID',
				'exclude'    => $author__not_in
			));
			$query = new WP_User_Query($args);
			$total_query = $query->get_total();
			$total_pages = ceil($total_query/$number);
			$get_results = true;
		}
		$query = (isset($get_results)?$query->get_results():$query);
	}
	$out .= "<div class='user-section user-section-".$user_style.($user_style == "small_grid" || $user_style == "grid" || $user_style == "small" || $user_style == "columns"?" row":"").($user_style != "normal"?" user-not-normal":"").(isset($query) && !empty($query)?"":" wpqa_hide")."'>
		<div".($user_style == "small_grid" || $user_style == "grid" || $user_style == "small" || $user_style == "columns"?" class='row-boot".($masonry_style == "on"?" users-masonry":"")."'":"").">";
			if (isset($query) && !empty($query)) {
				$user_col = "col6 col-boot-sm-6";
				$slider_number = 2;
				if (($user_style == "columns" && $theme_sidebar == "menu_left") || ($user_style == "small_grid" && $theme_sidebar != "full")) {
					$user_col = "col4 col-boot-sm-4";
					$slider_number = 3;
				}else if ($theme_sidebar == "full") {
					$user_col = "col3 col-boot-sm-3";
					$slider_number = 4;
				}
				$user_k = 0;
				if ($users_slider == "on") {
					$out .= "<div class='slider-feed-wrap slider-user-wrap'><ul class='slider-owl'>";
				}
				foreach ($query as $user) {
					$user_k++;
					if ($users_slider == "on" && $user_k == 1) {
						$out .= "<li class='slider-item'>";
					}
					$user = (isset($user->ID)?$user->ID:$user);
					$owner_user = false;
					if (get_current_user_id() == $user) {
						$owner_user = true;
					}
					$out .= ("small_grid" == $user_style || $user_style == "grid" || $user_style == "small" || $user_style == "columns"?"<div class='col col-boot ".$user_col.($masonry_style == "on"?" user-masonry":"")."'>":"").
					wpqa_author($user,$user_style,$owner_user,($user_sort == "post_count" || $user_sort == "comments"?"post":$user_sort)).
					("small_grid" == $user_style || $user_style == "grid" || $user_style == "small" || $user_style == "columns"?"</div>":"");
					if ($users_slider == "on" && $user_k == $slider_number) {
						$out .= "</li>";
						$user_k = 0;
					}
				}
				if ($users_slider == "on") {
					$out .= "</ul></div>";
				}
			}else {
				$no_user = true;
			}
		$out .= "</div>
	</div>";
	
	return $out;
}?>