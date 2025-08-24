<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you (the theme developer).
 * will need to copy the new files to your theme to maintain compatibility. We try to do this.
 * as little as possible, but it does happen. When this occurs the version of the template file will.
 * be bumped and the readme will list any important changes.
 *
 * @see 	    http://docs.woothemes.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>
	<?php
		$class_main = 'col-sm-9 col-md-9';
		$shop_style = '';
		$rit_shop_image = get_theme_mod('rit_banner_woo', '');
		if($rit_shop_image){
			$shop_style = $rit_shop_image;
		}
		$rit_woo_layout = get_theme_mod('rit_woo_layout', 'left-sidebar');
		if(isset($_GET['woo_layout'])){
			$rit_woo_layout = $_GET['woo_layout'];
		}
		if($rit_woo_layout == 'both-sidebar'){
			$class_main = 'col-sm-6 col-md-6';
		} elseif($rit_woo_layout == 'no-sidebar'){
			$class_main = 'col-sm-12 col-md-12';
		}

	?>
	<div class="rit-cover-wrap rit-cover-shop alt-bg" <?php echo ($rit_shop_image) ? 'style="background-image: url('. esc_url($shop_style) .')"' : ''; ?>>
		<div class="container">
			<div class="rit-cover-title al-center">
				<?php if(get_theme_mod('rit_title_shop', 'Charitable Shop')) {
					echo '<h2 class="h1">'. esc_html(get_theme_mod('rit_title_shop', 'Charitable Shop')) .'</h2>';
				} else {
					echo '<h2 class="h1">'. esc_html(get_the_title(get_the_ID())) .'</h2>';
				} ?>
				<?php if(get_theme_mod('rit_des_shop', 'Buys product to charity.')){ ?>
					<p class="mb0"><?php echo wp_kses(get_theme_mod('rit_des_shop', 'Buys product to charity.'), array('p'=>array(),'span'=>array())); ?></p>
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

<!--		--><?php //if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
<!---->
<!--			<h1 class="page-title">--><?php //woocommerce_page_title(); ?><!--</h1>-->
<!---->
<!--		--><?php //endif; ?>

		<?php
			/**
			 * woocommerce_archive_description hook.
			 *
			 * @hooked woocommerce_taxonomy_archive_description - 10
			 * @hooked woocommerce_product_archive_description - 10
			 */
			do_action( 'woocommerce_archive_description' );
		?>
		<div class="row">
		<?php if($rit_woo_layout == 'left-sidebar' || $rit_woo_layout == 'both-sidebar') { ?>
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
		<?php if ( have_posts() ) : ?>

			<?php
				/**
				 * woocommerce_before_shop_loop hook.
				 *
				 * @hooked woocommerce_result_count - 20
				 * @hooked woocommerce_catalog_ordering - 30
				 */
				do_action( 'woocommerce_before_shop_loop' );
			?>

			<?php woocommerce_product_loop_start(); ?>

				<?php woocommerce_product_subcategories(); ?>

				<?php while ( have_posts() ) : the_post(); ?>

					<?php wc_get_template_part( 'content', 'product' ); ?>

				<?php endwhile; // end of the loop. ?>

			<?php woocommerce_product_loop_end(); ?>

			<?php
				/**
				 * woocommerce_after_shop_loop hook.
				 *
				 * @hooked woocommerce_pagination - 10
				 */
				do_action( 'woocommerce_after_shop_loop' );
			?>

		<?php elseif ( ! woocommerce_product_subcategories( array( 'before' => woocommerce_product_loop_start( false ), 'after' => woocommerce_product_loop_end( false ) ) ) ) : ?>

			<?php wc_get_template( 'loop/no-products-found.php' ); ?>

		<?php endif; ?>
		</main>
	<?php
		/**
		 * woocommerce_after_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action( 'woocommerce_after_main_content' );
	?>

		<?php if($rit_woo_layout == 'right-sidebar' || $rit_woo_layout == 'both-sidebar') { ?>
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
