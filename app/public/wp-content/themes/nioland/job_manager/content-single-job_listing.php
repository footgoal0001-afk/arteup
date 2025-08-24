<?php
/**
 * Single job listing.
 *
 * This template can be overridden by copying it to yourtheme/job_manager/content-single-job_listing.php.
 *
 * @see         https://wpjobmanager.com/document/template-overrides/
 * @author      Automattic
 * @package     wp-job-manager
 * @category    Template
 * @since       1.0.0
 * @version     1.37.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
global $post;
$job_listing_single_style =  get_nioland_option('job_listing_single_style'); 
if($job_listing_single_style == 'style_two'  || nioland_get_job_single_style() == 'style_two'){
	$class = 'style_two';
}else{
	$class = 'style_one';
}

if ( job_manager_user_can_view_job_listing( $post->ID ) ) : ?>
	<div class="single_job_listing blog_single_content job_singled <?php echo esc_attr($class); ?>"> 
		<div class="row">
			<div class="col-lg-9 col-md-9 col-sm-12">
			<?php if ( get_option( 'job_manager_hide_expired_content', 1 ) && 'expired' === $post->post_status ) : ?>
				<div class="job-manager-info">
					<?php echo _e( 'This listing has expired.', 'nioland' ); ?>
				</div>
			<?php else : ?>
				<div class="single_content_upper">
					<div class="job_description">
						<?php the_content(); ?>
					</div> 
				</div>
			<?php
				/**
				 * single_job_listing_end hook
				 */
				do_action( 'single_job_listing_end' );
			?>
			<?php endif; ?>
			</div>	
			<?php if ( get_option( 'job_manager_hide_expired_content', 1 ) && 'expired' === $post->post_status ) : ?>

			<?php else: ?>
				<div class="col-lg-3 col-md-3 col-sm-12">
					<div class="right_box_job_single">
				<?php
					/**
					 * single_job_listing_start hook
					 *
					 * @hooked job_listing_meta_display - 20
					 * @hooked job_listing_company_display - 30
					 */
					
					job_listing_company_display();
				?>
				<?php if ( candidates_can_apply() ) : ?>  
							<?php get_job_manager_template( 'job-application.php' ); ?>
				<?php endif; ?> 
				</div>
			</div>
			<?php endif; ?>
		
			<?php //do_action('nioland_get_related_job'); ?>
		</div>
	</div>
<?php else : ?>

	<?php get_job_manager_template_part( 'access-denied', 'single-job_listing' ); ?>

<?php endif; ?>
