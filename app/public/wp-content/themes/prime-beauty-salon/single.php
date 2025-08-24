<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package prime_beauty_salon
 */

get_header(); ?>

	<div class="row">
		<div class="col-lg-8 col-md-8">
			<div id="primary" class="content-area">
				<main id="main" class="site-main" role="main">
					<?php
					while ( have_posts() ) : the_post();

						get_template_part( 'template-parts/content', 'single' );

						$prime_beauty_salon_single_page_pagination_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_single_page_pagination_setting' );
			     		if ( $prime_beauty_salon_single_page_pagination_setting ){

							the_post_navigation();
					    }

						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					endwhile; // End of the loop.
					?>

				</main><!-- #main -->
			</div><!-- #primary -->
		</div>
		<div class="col-lg-4 col-md-4">
			<aside id="secondary">
	            <?php get_sidebar( 'right-sidebar' ); ?>
	        </aside>
		</div>
	</div>
<?php
get_footer();
