<?php
/*
** ============================== 
**   nioland Header File
** ==============================
*/
add_action('nioland_get_header', 'nioland_default_header');

function nioland_default_header() {
    if (is_page_template('template-empty.php') || is_404() || is_singular('header') || is_singular('footer') || is_singular('mega_menu')) {
        return false;
    }  
    $header_custom_enables = get_nioland_option('header_custom_enables'); 
    if ($header_custom_enables) { 
        echo do_shortcode('[nioland_get_default_header]');
    } else {
        $blog_title = get_bloginfo('name');
        ?>
        <header class="default_header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3 col-md-8 col-sm-8 col-xs-8 logo_col">
                        <div class="logo_box">
                            <a href="<?php echo esc_url(home_url()); ?>" class="logo text">
                                <?php echo esc_attr($blog_title); ?>
                                <h2 class="site-description"><?php bloginfo('description'); ?></h2>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-4 col-sm-4 col-xs-4 men_col">
                        <div class="navbar_togglers hamburger_menu">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </div>
                        <div class="navbar_content">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'container' => false,
                                'menu_class' => 'navbar_nav',
                                'fallback_cb' => 'Nioland_navwalker::fallback',
                                'walker' => new \Nioland_navwalker(),
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <?php
    }
}
?>
