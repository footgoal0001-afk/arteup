<?php $follow_category = discy_options("follow_category");
if (is_page()) {
	$cat_sort  = discy_post_meta("cat_sort");
	$cat_order = discy_post_meta("cat_order");
	$cats_tax  = discy_post_meta("cats_tax");
	$number    = discy_post_meta("cats_per_page");
	$cat_style = discy_post_meta("cat_style_pages");
}else {
	$cat_sort  = (isset($_GET["cat_filter"]) && $_GET["cat_filter"] != ""?esc_html($_GET["cat_filter"]):"count");
	$cat_order = "DESC";
	$cats_tax  = (has_wpqa() && wpqa_is_search()?wpqa_search_type():"");
	$cat_style = discy_options("cat_style_pages");
}

if ($cats_tax == 'post' || $cats_tax == 'category') {
	$cat_type = 'category';
	$post_type_cats = 'post';
}else {
	$cat_type = wpqa_question_categories;
	$post_type_cats = wpqa_questions_type;
}

$cat_sort = (isset($_GET["cat_filter"]) && $_GET["cat_filter"] != ""?esc_html($_GET["cat_filter"]):(isset($cat_sort) && $cat_sort != ""?$cat_sort:"count"));
$cat_sort = ($cat_sort == "followers"?"meta_value_num":$cat_sort);

$search_value = (has_wpqa()?wpqa_search():"");
if ($search_value != "") {
	$search_args = array('search' => $search_value);
}else {
	$search_args = array();
}

$number = (isset($number) && $number > 0?$number:apply_filters('discy_cats_per_page',4*get_option('posts_per_page',10)));
$paged  = discy_paged();
$offset = ($paged-1)*$number;
$cat_order = (isset($_GET["cat_filter"]) && $_GET["cat_filter"] == "name"?"ASC":$cat_order);
$meta_query = ($cat_sort == "meta_value_num"?array('meta_query' => array("relation" => "or",array("key" => "cat_follow_count","compare" => "NOT EXISTS"),array("key" => "cat_follow_count","value" => 0,"compare" => ">="))):array());
$exclude = apply_filters('wpqa_exclude_question_category',array());
$cats  = get_terms($cat_type,array_merge($exclude,$search_args,$meta_query,array('hide_empty' => 0)));
$terms = get_terms($cat_type,array_merge($exclude,$search_args,$meta_query,array(
	'orderby'    => $cat_sort,
	'order'      => $cat_order,
	'number'     => $number,
	'offset'     => $offset,
	'hide_empty' => 0
)));

$all_cat_pages = ceil(count($cats)/$number);
if (!empty($terms) && !is_wp_error($terms)) {
	$out = '<div class="block-section-div">';
		if (isset($wp_page_template) && $wp_page_template == "template-categories.php" && has_wpqa()) {
			$return_title = true;
			include wpqa_get_template("title.php","theme-parts/");
			if (isset($out_title)) {
				$out .= $out_title;
			}
		}
		$out .= do_shortcode("[wpqa_categories type='".$cat_type."' post_type='".$post_type_cats."' style='".$cat_style."' sort='".$cat_sort."' number='".$number."' follow='".$follow_category."' categories='".base64_encode(serialize($terms))."']")
	.'</div>';
	echo stripcslashes($out);
	if ($all_cat_pages > 1) {
		$pagination_args = array(
			'current'   => max(1, $paged),
			'total'     => $all_cat_pages,
			'prev_text' => '<i class="icon-left-open"></i>',
			'next_text' => '<i class="icon-right-open"></i>',
		);
		if (!get_option('permalink_structure')) {
			$pagination_args['base'] = esc_url_raw(add_query_arg('paged','%#%'));
		}
		if (has_wpqa() && wpqa_is_search()) {
			$pagination_args['format'] = '?page=%#%';
		}
		echo '<div class="main-pagination"><div class="pagination">'.paginate_links($pagination_args).'</div></div>';
	}
}else {
	$no_cats = true;
}

if ($search_value != "" && isset($no_cats) && $no_cats == true && has_wpqa()) {
	include wpqa_get_template("search-none.php","theme-parts/");
}?>