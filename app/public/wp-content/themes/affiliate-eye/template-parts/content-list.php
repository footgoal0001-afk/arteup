<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Affiliate Eye
 */
$affiliate_eye_categories = get_the_category();
if ($affiliate_eye_categories) {
	$affiliate_eye_category = $affiliate_eye_categories[mt_rand(0, count($affiliate_eye_categories) - 1)];
} else {
	$affiliate_eye_category = '';
}
if (has_post_thumbnail()) {
	$affiliate_eye_imgclass = 'nx-has-img';
} else {
	$affiliate_eye_imgclass = 'nx-no-img';
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('nx-list-item'); ?>>
	<div class="single-nx-list-item <?php echo esc_attr($affiliate_eye_imgclass); ?>">
		<?php if (has_post_thumbnail()) : ?>
			<div class="nx-single-list-img">
				<a href="<?php the_permalink(); ?>">
					<?php the_post_thumbnail('medium_large'); ?>
				</a>
			</div>
		<?php endif; ?>
		<div class="nx-single-list-details">
			<?php if ($affiliate_eye_category) : ?>
				<a href="<?php echo esc_url(get_category_link($affiliate_eye_category)); ?>" class="nx-list-categories"><?php echo esc_html($affiliate_eye_category->name); ?></a>
			<?php endif; ?>
			<?php the_title('<h2 class="nx-list-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>
			<?php the_excerpt(); ?>
			<a class="affiliate-eye-readmore" href="<?php the_permalink(); ?>"><?php esc_html_e('READ MORE', 'affiliate-eye'); ?> <i class="fas fa-long-arrow-alt-right"></i></a>

		</div>
	</div>
</article><!-- #post-<?php the_ID(); ?> -->