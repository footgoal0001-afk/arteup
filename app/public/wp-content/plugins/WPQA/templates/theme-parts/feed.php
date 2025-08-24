<?php if (is_array($home_feed) && !empty($home_feed)) {
	echo "<div class='feed-sections'>";
		foreach ($home_feed as $key => $value) {
			if ($key == "users" && isset($home_feed["users"]["value"]) && $home_feed["users"]["value"] == "users") {
				echo "<div class='feed-section feed-section-".$key."'>";
					echo "<div class='feed-title'><h4><i class='icon-users'></i>".esc_html__("Discover Popular Users","wpqa")."</h4></div>";
					if (($number_of_users-$user_count_already) > 0 && ($number_of_users > 0 || $user_following_if != "yes")) {
						echo '<div class="alert-message alert-message-warning"><i class="icon-flag"></i><p>'.sprintf(esc_html__("Choose %s or more users to continue.","wpqa"),($number_of_users-$user_count_already)).'</p></div>';
					}
					if ($user_sort == "points" || $user_sort == "followers" || $user_sort == "the_best_answer" || $user_sort == "post_count" || $user_sort == "question_count" || $user_sort == "answers" || $user_sort == "comments") {
						if ($user_sort == "the_best_answer") {
							$user_sort = "wpqa_count_best_answers";
						}else if ($user_sort == "post_count") {
							$user_sort = "wpqa_posts_count";
						}else if ($user_sort == "question_count") {
							$user_sort = "wpqa_questions_count";
						}else if ($user_sort == "answers") {
							$user_sort = "wpqa_answers_count";
						}else if ($user_sort == "comments") {
							$user_sort = "wpqa_comments_count";
						}else if ($user_sort == "followers") {
							$user_sort = "count_following_you";
						}
						$meta_query = array('meta_query' => array("relation" => "or",array("key" => $user_sort,"compare" => "NOT EXISTS"),array("key" => $user_sort,"value" => 0,"compare" => ">=")));
						$args = array(
							'orderby'      => 'meta_value_num',
							'order'        => $order_feed,
							'number'       => $users_per,
							'fields'       => 'ID',
							'role__not_in' => array("wpqa_under_review","activation","ban_group"),
							'exclude'      => array($get_current_user_id),
						);
						$get_results = true;
					}
					$query = new WP_User_Query(array_merge($meta_query,$args));
					$total_query = (int)$query->get_total();
					$total_pages = ceil($total_query/$users_per);
					echo "<div class='block-user-div'>";
						$query = $query->get_results();
						if (isset($query) && !empty($query)) {
							echo do_shortcode("[wpqa_users sort='".$user_sort."' style='".$user_style."' masonry='".$masonry_style."' slider='".$users_slider."' order='".$order_feed."' number='".$users_per."' users='".base64_encode(serialize($query))."']");
						}
					echo "</div>";
					if ($users_more == "on") {
						if ($custom_link_users == "") {
							$pages = get_pages(array('meta_key' => '_wp_page_template','meta_value' => 'template-users.php'));
						}
						$count_users = count_users();
						$count_all = 0;
						foreach ($count_users["avail_roles"] as $role => $count) {
							if ($role != "wpqa_under_review" && $role != "activation" && $role != "ban_group") {
								$count_all += $count;
							}
						}
						$count_all = (int)($count_all-1);
						
						if ($user_sort == "points" || $user_sort == "followers") {
							$total_query = $total_query;
						}else {
							$count_not_users = count_users();
							$total_query = 0;
							foreach ($count_not_users["avail_roles"] as $role => $count_not) {
								if ($role == "wpqa_under_review" || $role == "activation" || $role == "ban_group") {
									$total_query += $count_not;
								}
							}
						}
						if (($custom_link_users != "" || (isset($pages) && isset($pages[0]) && isset($pages[0]->ID))) && $count_all > $users_per) {
							echo "<div class='clearfix'></div><div class='load-more feed-show-more'><a class='btn btn__primary btn__block' href='".($custom_link_users != ""?$custom_link_users:get_the_permalink($pages[0]->ID))."'>".esc_html__("More Users","wpqa")."</a></div>";
						}
					}
				echo "</div>";
			}else if ($key == "cats" && isset($home_feed["cats"]["value"]) && $home_feed["cats"]["value"] == "cats") {
				echo "<div class='feed-section feed-section-".$key."'>
					<div class='feed-title'><h4><i class='icon-folder'></i>".esc_html__("Discover Popular Categories","wpqa")."</h4></div>";
					if (($number_of_categories-$cat_count_already) > 0 && ($number_of_categories > 0 || $cat_following_if != "yes")) {
						echo "<div class='alert-message alert-message-warning'><i class='icon-flag'></i><p>".sprintf(esc_html__("Choose %s or more categories to continue.","wpqa"),($number_of_categories-$cat_count_already))."</p></div>";
					}
					$cats_tax = array(wpqa_question_categories);
					$cats_tax = apply_filters("wpqa_category_tax_on_feed",$cats_tax);
					$meta_query = ($cat_sort == "meta_value_num"?array('meta_query' => array("relation" => "or",array("key" => "cat_follow_count","compare" => "NOT EXISTS"),array("key" => "cat_follow_count","value" => 0,"compare" => ">="))):array());
					$exclude = apply_filters('wpqa_exclude_question_category',array());
					$terms = get_terms(array_merge($exclude,$meta_query,array(
						'taxonomy'   => $cats_tax,
						'orderby'    => $cat_sort,
						'order'      => $order_feed,
						'number'     => $cat_per,
						'hide_empty' => 0,
					)));
					if (!empty($terms) && !is_wp_error($terms)) {
						echo do_shortcode("[wpqa_categories type='".base64_encode(serialize($cats_tax))."' style='".$cat_style."' sort='".$cat_sort."' number='".$cat_per."' slider='".$cats_slider."' follow='".$follow_category."' categories='".base64_encode(serialize($terms))."']");
						if ($cats_more == "on") {
							if ($custom_link_cats == "") {
								$pages = get_pages(array('meta_key' => '_wp_page_template','meta_value' => 'template-categories.php'));
							}
							$terms_all = get_terms(array_merge($exclude,array('taxonomy' => $cats_tax,'hide_empty' => 0)));
							if (($custom_link_cats != "" || (isset($pages) && isset($pages[0]) && isset($pages[0]->ID))) && count($terms_all) > count($terms)) {
								echo "<div class='clearfix'></div><div class='load-more feed-show-more'><a class='btn btn__primary btn__block' href='".($custom_link_cats != ""?$custom_link_cats:get_the_permalink($pages[0]->ID))."'>".esc_html__("More Categories","wpqa")."</a></div>";
							}
						}
					}
				echo "</div>";
			}else if ($key == "tags" && isset($home_feed["tags"]["value"]) && $home_feed["tags"]["value"] == "tags") {
				$tag_style = "simple_follow";
				$not_found_message = esc_html__('View all questions under %s','knowly');
				echo "<div class='feed-section feed-section-".$key."'>
					<div class='feed-title'><h4><i class='icon-tag'></i>".esc_html__("Discover Popular Tags","wpqa")."</h4></div>";
					if (($number_of_tags-$tag_count_already) > 0 && ($number_of_tags > 0 || $tag_following_if != "yes")) {
						echo '<div class="alert-message alert-message-warning"><i class="icon-flag"></i><p>'.sprintf(esc_html__("Choose %s or more tags to continue.","wpqa"),($number_of_tags-$tag_count_already)).'</p></div>';
					}
					$tags_tax = array(wpqa_question_tags);
					$tags_tax = apply_filters("wpqa_tag_tax_on_feed",$tags_tax);
					$meta_query = ($tag_sort == "meta_value_num"?array('meta_query' => array("relation" => "or",array("key" => "tag_follow_count","compare" => "NOT EXISTS"),array("key" => "tag_follow_count","value" => 0,"compare" => ">="))):array());
					$exclude = apply_filters('wpqa_exclude_question_tag',array());
					$terms = get_terms(array_merge($exclude,$meta_query,array(
						'taxonomy'   => $tags_tax,
						'orderby'    => $tag_sort,
						'order'      => $order_feed,
						'number'     => $tag_per,
						'hide_empty' => 0,
					)));
					if (!empty($terms) && !is_wp_error($terms)) {
						echo do_shortcode("[wpqa_tags type='".base64_encode(serialize($tags_tax))."' style='".$tag_style."' sort='".$tag_sort."' number='".$tag_per."' slider='".$tags_slider."' follow='".$follow_category."' tags='".base64_encode(serialize($terms))."']");
						if ($tags_more == "on") {
							if ($custom_link_tags == "") {
								$pages = get_pages(array('meta_key' => '_wp_page_template','meta_value' => 'template-tags.php'));
							}
							$terms_all = get_terms(array_merge($exclude,array('taxonomy' => $tags_tax,'hide_empty' => 0)));
							if (($custom_link_tags != "" || (isset($pages) && isset($pages[0]) && isset($pages[0]->ID))) && count($terms_all) > count($terms)) {
								echo "<div class='clearfix'></div><div class='load-more feed-show-more'><a class='btn btn__primary btn__block' href='".($custom_link_tags != ""?$custom_link_tags:get_the_permalink($pages[0]->ID))."'>".esc_html__("More tags","wpqa")."</a></div>";
							}
						}
					}
				echo "</div>";
			}
		}
	echo "</div>
	<div class='load-more finish-follow".($user_following_if == "yes" && $cat_following_if == "yes" && $tag_following_if == "yes" && ($all_following != "" || $user_following != "")?"":" not-finish-follow")."'>
		<div></div>
		<a class='btn btn__white btn__no__animation btn__block my-3' href='' data-post='".$post_id_main."'>".($user_following_if == "yes" && $cat_following_if == "yes" && $tag_following_if == "yes" && ($all_following != "" || $user_following != "")?esc_html__("Click here to continue.","wpqa"):esc_html__("Complete your following above to continue.","wpqa"))."</a>
	</div>";
}?>