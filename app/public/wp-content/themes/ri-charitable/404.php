<?php

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">

		<section class="error-404 not-found">
			<h1 class="page-title"><?php echo esc_html__('404', 'ri-charitable'); ?></h1>
			<?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'ri-charitable' ); ?>
			<div class="entry-action">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__('Go To Home', 'ri-charitable'); ?></a>
			</div>
		</section><!-- .error-404 -->

	</main><!-- .site-main -->
</div><!-- .content-area -->

<?php get_footer(); ?>
