<?php
/*
 *=================================
 * The Template for displaying all single job Posts.
 * @package Nioland WordPress Theme
 *==================================
*/
get_header(); ?> 
<div id="primary" class="content-area job <?php nioland_column_for_job(); ?>">
	<main id="main" class="site-main" role="main">
		<div class="row">
			<?php while ( have_posts() ) : the_post(); ?> 
				<?php get_template_part( 'template-parts/content', 'job-single' ); ?>
			<?php endwhile; // end of the loop. ?>
		</div>
		<div class="row">
			<div class="col-lg-12 p-0">
			<?php do_action('nioland_get_related_job'); ?>
			</div>
		</div>
	</main><!-- #main -->
</div><!-- #primary -->
<?php get_sidebar(); ?>
<?php get_footer(); ?>