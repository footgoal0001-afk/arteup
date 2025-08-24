<?php
/**
 * The template for displaying search results pages.
 *
 * @package WordPress
 * @subpackage ri-charitable
 * @since ri-charitable 1.0
 */

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<h1 class="page-title"><?php printf( esc_html(__( 'Search Results for: %s', 'ri-charitable' )), get_search_query() ); ?></h1>
			</header><!-- .page-header -->
			<?php if(get_theme_mod('rit_default_layout', 'full') == 'full') {
				echo '<div class="rit-blog-large-layout content-grid row">';
			} ?>
			<?php
			// Start the loop.
			while ( have_posts() ) : the_post(); ?>

				<?php
				/*
				 * Run the loop for the search to output the results.
				 * If you want to overload this in a child theme then include a file
				 * called content-search.php and that will be used instead.
				 */
                get_template_part( 'content', get_theme_mod('rit_default_layout', 'full') );

			// End the loop.
			endwhile;

		// If no content, include the "No posts found" template.
		else :
			get_template_part( 'content', 'none' );

		endif;
		?>
		<?php if(get_theme_mod('rit_default_layout', 'full') == 'full') {
			echo '</div">';
		} ?>
		<?php
		// Previous/next page navigation.
		echo '<div class="clearfix"></div>';
		echo '<div class="rit-pagination"><div class="rit-pagination-left pull-left">';
		previous_posts_link ( '<i class="fa fa-long-arrow-left"></i>' . esc_html(__('NEWER POST', 'ri-charitable')) );
		echo '</div><div class="rit-pagination-right pull-right">';
		next_posts_link ( esc_html(__('OLDER POST', 'ri-charitable')) . '<i class="fa fa-long-arrow-right"></i>' );
		echo '</div></div>';
		?>
		</main><!-- .site-main -->
	</section><!-- .content-area -->

<?php get_footer(); ?>
