<?php
/*  
** ==============================
** Job Dashboard
** ==============================
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
if(!function_exists('wp_body_open')):
function wp_body_open(){
    do_action('wp_body_open');
}
endif; 
?>
<?php 
$borderoutput = ''; 
if(get_nioland_option('border_enable') == true):
    $borderoutput .= do_action('nioland_get_border_line');
endif;
if(get_post_meta(get_the_ID() , 'metaborder_enable', true)):
    $borderoutput .= do_action('nioland_get_border_line');
endif;
echo ! empty( $borderoutput ) ? $borderoutput : '';
?>
<div id="page" class="page_wapper hfeed site">
    <?php // page_wapper ?> 
    <?php // preloader ?>
    <?php if(get_nioland_option('preloader_enables') == true): do_action('nioland_get_preloaders'); endif; ?>
    <?php // preloader ?>
    <?php // header ?>
    <?php echo do_shortcode('[nioland_get_default_header]'); ?>
    <?php // header end ?>
    <?php // product / jobs singe pattern ?>
    <?php do_action('nioland_get_patterns'); ?>
    <?php // product / jobs singe pattern ?>
   
    <div id="wrapper_full" class="content_all_warpper">
        <?php // wrapper_full ?>
        <?php // page-header ?>
        <?php do_action('nioland_get_page_header_for_jobs'); ?>
        <?php // page-header end ?>
        <div id="content" class="site-content">
            <?php 
            $container = 'container';
            if( is_page_template('template-homepage.php') || is_page_template('template-empty.php') || is_page_template('template-fullwidth.php') || is_singular('header')  || is_singular('footer')  || is_singular('mega_menu')) {
                $container = 'no-container';
            }
            ?>
            <div class="<?php echo esc_attr($container); ?>">
                <?php
                $layout_row = nioland_get_layout();
                $row = 'row';
                if( is_page_template('template-homepage.php') || is_page_template('template-empty.php') || is_page_template('template-fullwidth.php') || is_singular('header') || is_singular('footer')  || is_singular('mega_menu')) {
                    $row = 'no-row';
                } else {
                    $row = 'row default_row';
                }
                ?>
                <div class="<?php echo esc_attr($row); ?>">
                    <?php
                    $job_layouts =  get_nioland_option('job_layouts') ;
					$column = 'no_column';
					if($job_layouts == 'left-sidebar'){
						$column = 'col-lg-9';
					} elseif($job_layouts == 'right-sidebar'){
						$column = 'col-lg-9';
					}  
					$sidebar = 'job-sidebar';
					$side_class_inner = 'job-sidebars side_bar'; 
					?>  
				<?php if($job_layouts == 'left-sidebar'): if(is_active_sidebar($sidebar)): ?>
					<aside  class="col-lg-3 col-md-12 primary-sidebar">
						<div class="widget-area"> 
							<div class="<?php echo esc_attr($side_class_inner); ?> ">
								<?php dynamic_sidebar( $sidebar ) ?>
							</div>
						</div>
					</aside>
					<?php endif; ?>
				<?php endif; ?>
                    <?php $clerfix = 'clearfix'; ?>
                    <div id="primary" class="content-area job-dashboard_nio <?php echo esc_attr($column); ?>">
                        <main id="main" class="site-main" role="main">
                            <div class="row">
                                <?php while ( have_posts() ) : the_post(); ?>
                                <article id="post-<?php the_ID(); ?>" <?php post_class($clerfix); ?>>
                                    <div class="entry-content clearfix">
                                        <?php the_content(); ?>
                                        <div class="clearfix"></div>
                                        <?php
                                        wp_link_pages( array(
                                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'nioland' ),
                                            'after'  => '</div>',
                                        ) );
                                        ?>
                                    </div><!-- .entry-content -->
                                </article><!-- #post-## -->
                                <?php endwhile; // end of the loop. ?>
                            </div>
                        </main><!-- #main -->
                    </div><!-- #primary -->
                    <?php if($job_layouts == 'right-sidebar'): 
						if(is_active_sidebar($sidebar)): ?>
						<aside  class="col-lg-3 col-md-12 primary-sidebar">
							<div class="widget-area"> 
								<div class="<?php echo esc_attr($side_class_inner); ?> ">
									<?php dynamic_sidebar( $sidebar ) ?>
								</div>
							</div>
						</aside>
						<?php endif; ?>
					<?php endif; ?>
                    <?php
                    /*
                    ** ==============================
                    **   Nioland Footer File
                    ** ==============================
                    */
                    ?>
                </div>
            </div>
        </div> 
    </div>
 
    <?php // mobile nav ?>
    <?php do_action('nioland_custom_mobile_menu'); ?>
    <?php // mobile nav ?>
    <?php // Popup Search  ?>
    <?php do_action('nioland_get_search_popup'); ?>
    <?php // Popup Search ?>
    <?php // option panel  ?>
    <?php do_action('nioland_get_option_panel'); ?>
    <?php // option panel ?>
    <?php do_action('get_nioland_cart_count'); ?>
    <?php if(get_nioland_option('bactotop_enable') == true):  
        do_action('get_nioland_back_to_top');
    endif; ?>
    <!-- page_wapper -->
</div> 
<?php // footer ?>
<?php do_action('nioland_get_footer'); ?>  
<?php // footer ?>
<?php if(get_nioland_option('disable_mini_cart') == true):  
if(class_exists('woocommerce')):
$items_counts = is_object(WC()->cart ) ? WC()->cart->get_cart_contents_count() : ''; ?>
    <div class="mini-cart-icon">
        <i class="ni-cart"></i>
            <span class="pro-count"> 
                <?php if(!empty($items_counts)): ?>
                    <?php echo esc_attr($items_counts) ? esc_attr($items_counts) : '&nbsp;'; else: echo esc_html('0'); ?>
                <?php endif; ?> 
            </span>
        </div>
<?php endif; endif; ?>
<?php // ================= CART NOTICE =================== ?>
<div class="cart_notice"></div>
<?php // ================= CART NOTICE END =================== ?>
<?php // ================= CART =================== ?>
<?php  if(get_nioland_option('disable_mini_cart') == true): if(class_exists('woocommerce')): global  $woocommerce;  
$cart = WC()->cart; ?>
<div class="cart_box"> 
<div class="overlay_box"></div>
    <div class="widget_shopping_carts">
        <div class="d-flex top_content alin-items-center"> 
            <div class="box-cart-close"><i class="fa fa-close"></i></div> 
            <?php  if(!empty($cart)) { do_action('nioland_get_empty_cart'); } ?>
            </div>
            <div class="widget_shopping_cart_content">
                <?php woocommerce_mini_cart(); ?>
            </div>
        </div>
    </div>
<?php endif; endif; ?>
<?php // ================= CART END =================== ?>

<?php wp_footer(); ?>
</body>
</html>
