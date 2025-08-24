<?php
    $logo_url = get_theme_mod('rit_logo', '');
    $logo_sticky = get_theme_mod('rit_logo_sticky', '');
    $logo_retina = get_theme_mod('rit_logo_retina', '');
    if(get_post_meta(get_the_ID(), 'rit_logo_image', true) != '' && get_post_meta(get_the_ID(), 'rit_logo_image', true) != '0'){
        $logo_url_attachments = get_attached_file( get_post_meta(get_the_ID(), 'rit_logo_image', true) );
        if($logo_url_attachments){
            $logo_url = wp_get_attachment_url(get_post_meta(get_the_ID(), 'rit_logo_image', true), 'full');
        }
    }
    if(get_post_meta(get_the_ID(), 'rit_logo_sticky_image', true) != '' && get_post_meta(get_the_ID(), 'rit_logo_sticky_image', true) != '0'){
        $logo_sticky_attachments = get_attached_file( get_post_meta(get_the_ID(), 'rit_logo_sticky_image', true) );
        if($logo_sticky_attachments) {
            $logo_sticky = wp_get_attachment_url(get_post_meta(get_the_ID(), 'rit_logo_sticky_image', true), 'full');
        }
    }
    if($logo_sticky == ''){
        $logo_sticky = $logo_url;
    }
    if($logo_retina == ''){
        $logo_retina = $logo_url;
    }
?>

<?php if($logo_url == '') { ?>
    <div class="site-info">
        <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
    <?php
    $description = get_bloginfo( 'description' );
    if ( $description) { ?>
        <p class="site-description"><?php echo esc_html($description); ?></p>
    <?php } ?>
    </div>
<?php } else { ?>
    <p class="site-logo" id="logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo( 'name' ); ?>" />
            <img class="logo-sticky" src="<?php echo esc_url($logo_sticky); ?>" alt="<?php bloginfo( 'name' ); ?>" />
        </a>
    </p>
    <p class="site-logo" id="logo-retina"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url($logo_retina); ?>" alt="<?php bloginfo( 'name' ); ?>" /></a></p>
<?php } ?>