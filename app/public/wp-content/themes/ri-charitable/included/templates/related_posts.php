<?php

$categories = get_the_category(get_the_ID());

	$category_ids = array();

	foreach($categories as $individual_category) $category_ids[] = $individual_category->term_id;
	$args = array(
		'post_type' => 'post',
		'post__not_in' => array(get_the_ID()),
		'showposts' => 3
	);


	$my_query = new wp_query( $args );
	if( $my_query->have_posts() ) { ?>
		<div class="post-related"><div class="post-box"><h5 class="post-box-title"><?php esc_html_e('Related Post', 'ri-charitable'); ?></h5></div>
        <div class="row">
		<?php while( $my_query->have_posts() ) {
			$my_query->the_post();?>
				<div class="item-related col-sm-4 col-md-4">
					
					<?php if ( (function_exists('has_post_thumbnail')) && (has_post_thumbnail()) ) : ?>
					<a href="<?php echo esc_url(get_permalink()); ?>"><?php the_post_thumbnail('medium'); ?></a>
					<?php endif; ?>
					<span class="date"><?php the_time( get_option('date_format') ); ?></span>
					<h5><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h5>
				</div>
		<?php
		}
		echo '</div></div>';
	}
wp_reset_postdata();

?>