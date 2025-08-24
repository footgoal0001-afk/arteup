<?php
/*
**==============================   
** Nioland  sidebar File
**==============================
*/
if('no-sidebar' == nioland_get_layout()):
	return;
endif;
if(class_exists('woocommerce')):
	if(is_cart() || is_checkout() || is_account_page()):
		return false;
endif;
endif; 
$sidebar = 'sidebar-blog';
$side_class_inner = 'blog_siderbar side_bar';
if(is_singular('job_listing')){ 
	$sidebar = 'job-sidebar';
	$side_class_inner = 'job-sidebars side_bar';
}
 if(is_page()) {
	$sidebar = 'page-sidebar';
	$side_class_inner = 'page_siderbar side_bar';
}  
 if (is_post_type_archive('product') || is_tax('product_cat') || is_tax('brand')) {
	$sidebar = 'shop-sidebar';
	$side_class_inner = 'shop_siderbar side_bar';
}
 if(is_singular('product')) {
	$sidebar = 'shop-single-sidebar';
	$side_class_inner = 'shop_single_siderbar side_bar';
} 
?>
<?php if(is_active_sidebar($sidebar)): ?>
<aside  class="col-lg-3 col-md-12 primary-sidebar">
	<div class="widget-area"> 
		<div class="<?php echo esc_attr($side_class_inner); ?> ">
			<?php dynamic_sidebar( $sidebar ) ?>
		</div>
	</div>
</aside>
<?php endif; ?>