<?php
/*
**============================== 
**  nioland Header Mobile Menu
**==============================
*/
add_action('nioland_get_option_panel', 'nioland_option_panel'); 
function nioland_option_panel(){ 
$allowed_tags = wp_kses_allowed_html('post');
$panel_logo = get_nioland_option('panel_logo');
$company_logo_modals = get_nioland_option('company_logo_modals');
$about_company_modal = get_nioland_option('about_company_modal');
$post_enable_modal = get_nioland_option('post_enable_modal');
$post_title_modal = get_nioland_option('post_title_modal');
$post_style_modal = get_nioland_option('post_style_modal');
$form_enable = get_nioland_option('form_enable');
$form_title = get_nioland_option('form_title');
$modal_form_short_code = get_nioland_option('modal_form_short_code');
$contact_panel_enable = get_nioland_option('contact_panel_enable');
$mobile_phone_number = get_nioland_option('mobile_phone_number');
$mobile_mail_number = get_nioland_option('mobile_mail_number');
$working_hours_panels = get_nioland_option('working_hours_panels');
$copy_right_enable = get_nioland_option('copy_right_enable');
$copy_right_modal = get_nioland_option('copy_right_modal'); 
?>
<div class="option_panel-popup">
<div class="sdmenu_overlay"></div>
    <div class="option_boxed scrollbarcolor">
        <div class="close-option-pan">
            <i class="ni-cross1"></i>
        </div>
        <div class="option_content scrollbarcolor ">
            <?php if($panel_logo == true): ?>
                <div class="log_bx">
                    <?php if($company_logo_modals['url']): ?>
                        <a href="<?php  echo esc_url(home_url()); ?>" class="logo navbar-brand">
                            <img src="<?php echo esc_url($company_logo_modals['url']); ?>"  alt="<?php echo esc_html(get_bloginfo( 'name' )); ?>" class="logo_default">
                        </a>
                    <?php endif; ?>
                    <?php if(!empty($about_company_modal)): ?>
                        <div class="about_company">
                            <?php echo wp_kses($about_company_modal , $allowed_tags); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="contnet_box">
            <?php if($post_enable_modal == true): ?>
                  <div class="post_contet_modal">
                     <h2 class="title_no_a_28">  <?php echo wp_kses($post_title_modal , wp_kses_allowed_html('post'));   ?></h2>
                     <div class="post_enable">
                     <?php
                           $post_style_modal  =  '';
                           if(!empty($post_style_modal)):
                                $post_style_modal  =  $post_style_modal;
                           else:
                                   $post_style_modal =  'post';
                           endif;
                           $query_args = array( 
                              'post_type'      => 'post',
                              'posts_per_page'  => '5',
                              'orderby'        => 'date',
                           );
                           $modal_post = new WP_Query( $query_args );?>
                           <div class="theme_carousel owl-theme owl-carousel"
                           data-options='{"loop": true, "margin": 10,  "autoheight":true, "lazyload":true, "nav": false, "dots": false, "autoplay": false, "autoplayTimeout": 6000, "smartSpeed": 300, "responsive":{ "0" :{ "items": "1" }, "340" :{ "items" : "1" } , "550" :{ "items" : "2" } , "768" :{ "items" : "32" } , "992":{ "items" : "4" }, "1200":{ "items" : "2" }}}'>
                          <?php if($modal_post->have_posts()):
                           while($modal_post->have_posts()): $modal_post->the_post(); ?>
                              <?php if(has_post_thumbnail()): ?>
                                 <div class="modal_post_grid">
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php the_post_thumbnail('creote-grid-470-280', array('class' => 'main_img')); ?>   
                                    <?php the_title( '<h2 class="tit_ho title_no_a_18">', '</h2>' ); ?>
                                    </a>
                                 </div>
                              <?php endif; ?>
                            <?php endwhile;
                            // Restore original Post Data
                        wp_reset_postdata();?>
                     
                        <?php endif;?>
                        </div>
                     </div>
                  </div>
                  <?php endif; ?>
                <?php if($form_enable == true): ?>
                    <h2 class="title_no_a_28">  <?php echo wp_kses($form_title , wp_kses_allowed_html('post'));   ?></h2>
                    <?php if(!empty($modal_form_short_code)): ?>
                        <div class="form_short">
                            <?php  echo  do_shortcode(wp_kses($modal_form_short_code , wp_kses_allowed_html('post')));  ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if($contact_panel_enable == true): ?>
                    <div class="contact_panel">
                        <?php if(!empty($mobile_phone_number)): ?>
                            <div class="c_pan">
                                <a href="tel:<?php echo esc_attr($mobile_phone_number); ?>">
                                    <i class="ni-phone"></i> <?php echo esc_attr($mobile_phone_number); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($mobile_mail_number)): ?>
                            <div class="c_pan">
                                <a href="mailto:<?php echo esc_attr($mobile_mail_number); ?>">
                                    <i class="ni-mail"></i>    <?php echo esc_attr($mobile_mail_number); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($working_hours_panels)): ?>
                            <div class="c_pan">
                                <a class="wk_hours">
                                <i class="ni-clock"></i>  <?php echo wp_kses($working_hours_panels , $allowed_tags); ?>
                            </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if($copy_right_enable == true): ?>
                    <div class="c_pan coyrite">
                    <?php  echo wp_kses($copy_right_modal , wp_kses_allowed_html('post'));  ?> 
                    </div>
                <?php endif; ?>
            </div> 
        </div>  
    </div>
</div>
         
<?php }