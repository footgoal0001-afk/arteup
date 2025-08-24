<?php
/*
**==============================   
**   nioland Footer File
**==============================
*/ 
?>
                        </div>
                    </div>
                </div> 
            </div>
            <?php if ( is_singular('product') || is_post_type_archive('product') || is_tax('product_cat') ) { do_action('nioland_get_recent_pro'); }?> 
            <?php // mobile nav ?>
                <?php do_action('nioland_custom_mobile_menu'); ?>
            <?php // mobile nav ?>
            <?php // Popup Search  ?>
                <?php do_action('nioland_get_search_popup'); ?>
            <?php // Popup Search ?>
            <?php // option panel  ?>
                <?php do_action('nioland_get_option_panel'); ?>
            <?php // option panel ?> 
            <?php if(get_nioland_option('bactotop_enable') == true):  
                do_action('get_nioland_back_to_top');
            endif; ?>
            <!--page_wapper-->
            </div>  
            <?php // footer ?>
                <?php do_action('nioland_get_footer'); ?>  
            <?php // footer ?>
            <?php // cookies ?>
              <?php do_action('nioland_cookies_get'); ?>  
            <?php // cookies ?>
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