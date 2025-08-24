<?php
/*
** ============================== 
**   nioland Header Mobile Menu
** ==============================
*/
add_action('nioland_custom_mobile_menu', 'nioland_mobile_menu'); 
function nioland_mobile_menu(){ 
$allowed_tags = wp_kses_allowed_html('post');
$panel_search_enable = get_nioland_option('panel_search_enable');
$contact_enable = get_nioland_option('contact_enable');
$mobile_phone_number = get_nioland_option('mobile_phone_number');
$mobile_mail_number = get_nioland_option('mobile_mail_number');
$mobile_button_enable = get_nioland_option('mobile_button_enable');
$mobile_button_text = get_nioland_option('mobile_button_text');
$mobile_button_link = get_nioland_option('mobile_button_link');
$mobile_button_text_two = get_nioland_option('mobile_button_text_two');
$mobile_button_link_two = get_nioland_option('mobile_button_link_two');
$mobile_social_media_enable = get_nioland_option('mobile_social_media_enable');
$social_media_text = get_nioland_option('social_media_text');
$social_media_link = get_nioland_option('social_media_link');
$social_media_text_two = get_nioland_option('social_media_text_two');
$social_media_link_two = get_nioland_option('social_media_link_two');
$social_media_text_three = get_nioland_option('social_media_text_three');
$social_media_link_three = get_nioland_option('social_media_link_three');
$social_media_text_four = get_nioland_option('social_media_text_four');
$social_media_link_four = get_nioland_option('social_media_link_four'); 
$social_media_text_five = get_nioland_option('social_media_text_five');
$social_media_link_five = get_nioland_option('social_media_link_five');
?>
<div class="mobile_menu_box">
    <div class="menu-backdrop"></div>
    <nav class="menu-box scrollbarcolor">
        <div class="close-btn"><i class="close ni ni-cross-c"></i></div>
            <?php if($panel_search_enable == true): ?>
                <?php do_action('nioland_custom_search_setup'); ?>
            <?php endif; ?>
        <div class="menu-outer">
            <div class="navigation_menu">
                <ul class="navbar_nav">

                </ul>
            </div>
        </div>
        <div class="mobile-header-info-wrap">
            <?php if($contact_enable == true): ?>
            <?php if(!empty($mobile_phone_number)): ?>
            <div class="single-mobile-header-info">
                <a href="tel:<?php echo esc_attr($mobile_phone_number); ?>" class="cnt"><i
                        class="ni-phone"></i><?php echo esc_attr($mobile_phone_number); ?></a>
            </div>
            <?php endif; ?> 
            <?php if(!empty($mobile_mail_number)): ?>
            <div class="single-mobile-header-info cont_over">
                <a href="mailto:<?php echo esc_attr($mobile_mail_number); ?>" class="cnt"><i
                        class="ni-mail"></i><?php echo esc_attr($mobile_mail_number); ?></a>
            </div>
            <?php endif; ?>
            <?php endif; ?>
            <?php if($mobile_button_enable == true): ?>
            <?php if(!empty($mobile_button_text)): ?>
            <div class="single-mobile-header-info">
                <a href="<?php echo esc_url($mobile_button_link); ?>"
                    class="theme_btn tp_one"><?php echo esc_attr($mobile_button_text); ?></a>
            </div>
            <?php endif; ?>
            <?php if(!empty($mobile_button_text_two)): ?>
            <div class="single-mobile-header-info">
                <a href="<?php echo esc_url($mobile_button_link_two); ?>"
                    class="theme_btn"><?php echo esc_attr($mobile_button_text_two); ?></a>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if($mobile_social_media_enable == true): ?>
        <div class="social-icons">
            <ul>
                <?php if(!empty($social_media_text)): ?>
                <li><a class="m_icon" href="<?php echo esc_url($social_media_link); ?>"><i
                            class="<?php echo esc_attr($social_media_text); ?>"></i></a></li>
                <?php endif; ?>
                <?php if(!empty($social_media_text_two)): ?>
                <li><a class="m_icon" href="<?php echo esc_url($social_media_link_two); ?>"><i
                            class="<?php echo esc_attr($social_media_text_two); ?>"></i></a></li>
                <?php endif; ?>
                <?php if(!empty($social_media_text_three)): ?>
                <li><a class="m_icon" href="<?php echo esc_url($social_media_link_three); ?>"><i
                            class="<?php echo esc_attr($social_media_text_three); ?>"></i></a></li>
                <?php endif; ?>
                <?php if(!empty($social_media_text_four)): ?>
                <li><a class="m_icon" href="<?php echo esc_url($social_media_link_four); ?>"><i
                            class="<?php echo esc_attr($social_media_text_four); ?>"></i></a></li>
                <?php endif; ?>
                <?php if(!empty($social_media_text_five)): ?>
                <li><a class="m_icon" href="<?php echo esc_url($social_media_link_five); ?>"><i
                            class="<?php echo esc_attr($social_media_text_five); ?>"></i></a></li>
                <?php endif; ?>
            </ul>
        </div>
        <?php endif; ?>
    </nav>
</div>
<?php }