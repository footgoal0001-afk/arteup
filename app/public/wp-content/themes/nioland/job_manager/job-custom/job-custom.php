<?php
/*
**==============================   
**  Job Category
**==============================
*/
add_action('get_nioland_current_job_category', 'nioland_get_current_job_category'); 
function nioland_get_current_job_category() {
    $categories = get_terms(array(
        'taxonomy' => 'job_listing_category',
        'hide_empty' => false,
    ));
    if (!empty($categories) && !is_wp_error($categories)) {
        $first_category = reset($categories); // Get the first category
        echo '<li> ';
        echo '<a class="job-category" href="' . esc_url(get_term_link($first_category)) . '">' . esc_attr($first_category->name) . '</a>';
        echo '</li>';
    }
} 
/*
**==============================   
**  Job Single Style
**==============================
*/
function nioland_get_job_single_style() {
	$job_single = isset($_GET['job_single']) ? $_GET['job_single'] : '';
	return esc_html($job_single);
}
 
/*
**==============================   
**  Job Single Style
**==============================
*/
function nioland_get_jon_pageheader_align() {
	$alignment = isset($_GET['alignment']) ? $_GET['alignment'] : '';
	return esc_html($alignment);
} 
 
/*
**==============================   
**  Job Single Style
**==============================
*/
function nioland_get_job_layout() {
	$job_layout = isset($_GET['job_layout']) ? $_GET['job_layout'] : '';
	return esc_html($job_layout);
}

add_action('nioland_get_job_card_two' , 'nioland_job_card_two');
function nioland_job_card_two(){
    ?>
<div class="content_box">
				<div class="top_content d-flex align-items-center">
					<div class="l_side">
						<?php the_company_name( '<div class="title_no_a_16">', '</div> ' ); ?>
						<div class="title_20"><a href="<?php the_job_permalink(); ?>"><?php wpjm_the_job_title(); ?></a></div>
						<ul class="job_meta_custom">
							<?php do_action('get_nioland_current_job_category'); ?>
								<li><?php the_job_location( false ); ?></li>
								<?php do_action( 'job_listing_meta_start' ); ?>
								<?php if ( get_option( 'job_manager_enable_types' ) ) { ?>
									<?php $types = wpjm_get_the_job_types(); ?>
									<?php if ( ! empty( $types ) ) : foreach ( $types as $type ) : ?>
										<li class="job-type <?php echo esc_attr( sanitize_title( $type->slug ) ); ?>"><?php echo esc_html( $type->name ); ?></li>
									<?php endforeach; endif; ?>
								<?php } ?>
								<li class="date"><?php the_job_publish_date(); ?></li>
								<?php do_action( 'job_listing_meta_end' ); ?>
							</ul>
					</div>
					<div class="r_side">
					<div class="button_box">
							<a href="<?php the_job_permalink(); ?>"><?php echo esc_html__('Apply Now' , 'nioland') ?></a>
						</div>
					</div>
				</div>
				<div class="tagline">
					<?php the_company_tagline( '<p>', '</p>' ); ?>
				</div>
			</div>
    <?php
}

add_action('nioland_get_job_card_one' , 'nioland_job_card_one');
function nioland_job_card_one(){
    ?>
	<div class ="row">
				<div class="col-lg-3 col-md-3 col-sm-12"> 
					<?php the_company_name( '<div class="title_no_a_20">', '</div> ' ); ?>
				</div>
				<div class="col-lg-9 col-md-9 col-sm-12">
					<div class="box-content"> 
					<div class="row align-items-center">
					<div class="col-lg-8 col-md-8 col-sm-12">
						<div class="content_box">
							<div class="title_20"><a href="<?php the_job_permalink(); ?>"><?php wpjm_the_job_title(); ?></a></div>
							<ul class="job_meta_custom">
							<?php do_action('get_nioland_current_job_category'); ?>
								<li><?php the_job_location( false ); ?></li>
								<?php do_action( 'job_listing_meta_start' ); ?>
								<?php if ( get_option( 'job_manager_enable_types' ) ) { ?>
									<?php $types = wpjm_get_the_job_types(); ?>
									<?php if ( ! empty( $types ) ) : foreach ( $types as $type ) : ?>
										<li class="job-type <?php echo esc_attr( sanitize_title( $type->slug ) ); ?>"><?php echo esc_html( $type->name ); ?></li>
									<?php endforeach; endif; ?>
								<?php } ?>
								<li class="date"><?php the_job_publish_date(); ?></li>
								<?php do_action( 'job_listing_meta_end' ); ?>
							</ul>
							<?php the_company_tagline( '<span class="tagline">', '</span>' ); ?>
						</div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-12">
						<div class="button_box">
							<a href="<?php the_job_permalink(); ?>"><?php echo esc_html__('Apply Now' , 'nioland') ?></a>
						</div>
					</div>
					</div>
					</div>
				</div>
			</div>
    <?php
}

add_action('nioland_get_related_job' , 'nioland_related_job');
function nioland_related_job(){ 
    global $post; 
	$class = 'col-lg-6 col-md-6 co-sm-12';
	$tax = 'job_listing_type';
	$listtype = get_the_terms( $post->ID, $tax ); 
	if ( ! $listtype || is_wp_error( $listtype ) || ! is_array( $listtype ) ) {
		return;
	} 
	$listtype = wp_list_pluck( $listtype, 'term_id' ); 
	$related_args = array(
		'post_type' => 'job_listing',
		'orderby'   => 'rand',
		'posts_per_page' => 4,
		'post_status' => 'publish',
		'post__not_in' => array( $post->ID ),
		'tax_query' => array(
			array(
				'taxonomy' => $tax,
				'field'    => 'id',
				'terms'    => $listtype,
			),
		),
	); 
	$related =  new WP_Query($related_args); 
	if ( ! $related->have_posts() ) {
		return;
	}
	?> 
	<div class="related_jobs"> 
		<div class="title_no_a_26"><?php _e( 'Related Jobs', 'nioland' ); ?></div> 
		<div class="row job_listings related"> 
			<?php while ( $related->have_posts() ) : $related->the_post(); ?>
			<div class="<?php echo esc_attr($class); ?>">
				<div <?php job_listing_class('style_two'); ?> data-longitude="<?php echo esc_attr($post->geolocation_long); ?>" data-latitude="<?php echo esc_attr($post->geolocation_lat); ?>">
					<?php do_action( 'nioland_get_job_card_two' ); ?>
				</div>
			</div>
			<?php endwhile; ?> 
		</div> 
	</div> 
	<?php wp_reset_query();  
 
}
?>
