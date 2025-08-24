<?php
$class_header = 'col-sm-9 col-md-9';
$rit_enable_search_header = get_theme_mod('rit_enable_search_header', '0');
if(!is_404()){
    if(get_post_meta(get_the_ID(), 'rit_enable_search_header', true) != '0'){
        $rit_enable_search_header = get_post_meta(get_the_ID(), 'rit_enable_search_header', true);
    }
}
$rit_header_static = get_theme_mod('rit_header_static', '');
if(isset($rit_enable_search_header) && $rit_enable_search_header == '1' || $rit_header_static != ''){
    $class_header = 'col-sm-6 col-md-6';
}
?>
<?php if (get_theme_mod('rit_enable_sticky_header', '1')) {
    echo '<div id="sticker">';
} ?>
<div class="container">
    <div class="row">
        <div class="header-inner">
            <?php get_template_part('included/templates/search'); ?>
            <div class="site-branding col-sm-3 col-md-3">
                <div class="menu-mobile visible-xs"></div>
                <?php get_template_part('included/templates/logo'); ?>
            </div>
            <div id="main-navigation" class="horizontal-menu hidden-xs border-right pl0 pr0 <?php echo esc_attr($class_header); ?>">
                <?php
                if (class_exists('RIT_Walker_Nav_Menu')) {
                    wp_nav_menu(array('container_class' => 'main-menu', 'theme_location' => 'primary', 'walker' => new RIT_Walker_Nav_Menu()));
                } else {
                    wp_nav_menu(array('container_class' => 'main-menu', 'theme_location' => 'primary'));
                }
                ?>
            </div>
            <?php if(isset($rit_enable_search_header) && $rit_enable_search_header == '1' || $rit_header_static != '') { ?>
            <div class="header-action col-sm-3 col-md-3 hidden-xs">
                <div class="pull-right">
                    <?php if(isset($rit_enable_search_header) && $rit_enable_search_header == '1') { ?>
                        <div class="rit-search">
                            <a href="#" class="rit-button-search" id="rit-button-search"><i class="fa fa-search"></i></a>
                        </div>
                    <?php } ?>
                    <?php echo wp_kses($rit_header_static,
                        array(
                            'br' => array(),
                            'span' => array(
                                'class' => array(),
                            ),
                            'a' => array(
                                'href' => array(),
                                'class' => array()
                            ),
                            'i' => array(
                                'class' => array(),
                            ),
                            'ul' => array(
                                'class' => array(),
                            ),
                            'li' => array(
                                'class' => array(),
                            )
                        )); ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php if (get_theme_mod('rit_enable_sticky_header', '1')) {
    echo '</div>';
} ?>
