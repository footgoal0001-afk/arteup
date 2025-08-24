<?php
/*
**==============================   
** nioland  Single File
**==============================
*/
get_header(); 
if(is_singular('header') || is_singular('sticky_header') || is_singular('footer') || is_singular('mega_menu') ):
?>
<div class="content-area"> 
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/content', 'blocks' ); ?>
	<?php endwhile; // end of the loop. ?>
</div><!-- #primary --> 
<?php else: ?>
<div id="primary" class="content-area <?php  nioland_column_for_blog(); ?>">
	<main id="main" class="site-main">
		<?php while ( have_posts() ) : the_post(); ?>
		    <?php get_template_part( 'template-parts/content', 'single' ); ?>
		<?php endwhile; // end of the loop. ?>
	</main><!-- #main -->
</div><!-- #primary -->
<?php get_sidebar(); ?>
</div> 
<?php endif; ?>
<?php get_footer(); ?>