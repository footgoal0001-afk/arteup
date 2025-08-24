<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you (the theme developer).
 * will need to copy the new files to your theme to maintain compatibility. We try to do this.
 * as little as possible, but it does happen. When this occurs the version of the template file will.
 * be bumped and the readme will list any important changes.
 *
 * @see 	    http://docs.woothemes.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>

<?php
$class_main = 'col-sm-9 col-md-9';
$shop_style = '';
$rit_banner_woo_single = get_theme_mod('rit_banner_woo_single', '');
if($rit_banner_woo_single){
	$shop_style = $rit_banner_woo_single;
}
$rit_woo_layout_single = get_theme_mod('rit_woo_layout_single', 'right-sidebar');
if(isset($_GET['single_layout'])){
	$rit_woo_layout_single = $_GET['single_layout'];
}
if($rit_woo_layout_single == 'both-sidebar'){
	$class_main = 'col-sm-6 col-md-6';
} elseif($rit_woo_layout_single == 'no-sidebar'){
	$class_main = 'col-sm-12 col-md-12';
}

?>
<div class="rit-cover-wrap rit-cover-shop alt-bg" <?php echo ($rit_banner_woo_single) ? 'style="background-image: url('. esc_url($shop_style) .')"' : ''; ?>>
	<div class="container">
		<div class="rit-cover-title al-center">
			<?php if(get_theme_mod('rit_title_shop_single', 'Charitable Shop')) {
				echo '<h2 class="h1">'. esc_html(get_theme_mod('rit_title_shop_single', 'Charitable Shop')) .'</h2>';
			} else {
				echo '<h2 class="h1">'. esc_html(get_the_title(get_the_ID())) .'</h2>';
			} ?>
			<?php if(get_theme_mod('rit_des_shop_single', 'Buys product to charity.')){ ?>
				<p class="mb0"><?php echo wp_kses(get_theme_mod('rit_des_shop_single', 'Buys product to charity.'), array('p'=>array(),'span'=>array())); ?></p>
			<?php } ?>
		</div>
	</div>
</div>

<?php
/**
 * woocommerce_before_main_content hook.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 */
do_action( 'woocommerce_before_main_content' );
?>
<div class="row">
	<?php if($rit_woo_layout_single == 'left-sidebar' || $rit_woo_layout_single == 'both-sidebar') { ?>
		<div class="col-sm-3 col-md-3" id="sidebar-left">
			<?php
				if(is_active_sidebar('shop-widget')){
					dynamic_sidebar('shop-widget');
				}
			?>
		</div>
	<?php } ?>
	<!-- Shop Page Main Content -->
	<main id="main" class="site-main <?php echo esc_attr($class_main); ?>">
		<?php while ( have_posts() ) : the_post(); ?>

			<?php wc_get_template_part( 'content', 'single-product' ); ?>

		<?php endwhile; // end of the loop. ?>
	</main>
	<?php
	/**
	 * woocommerce_after_main_content hook.
	 *
	 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
	 */
	do_action( 'woocommerce_after_main_content' );
	?>

	<?php if($rit_woo_layout_single == 'right-sidebar' || $rit_woo_layout_single == 'both-sidebar') { ?>
		<div class="col-sm-3 col-md-3" id="sidebar-right">
			<?php
				if(is_active_sidebar('shop-widget')){
					dynamic_sidebar('shop-widget');
				}
			?>
		</div>
	<?php } ?>
</div>

<?php get_footer( 'shop' ); ?>
