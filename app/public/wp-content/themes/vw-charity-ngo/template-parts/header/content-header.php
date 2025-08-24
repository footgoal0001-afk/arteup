<?php if( get_theme_mod( 'vw_charity_ngo_topbar_hide_show', true) == 1 || get_theme_mod( 'vw_charity_ngo_resp_topbar_hide_show', true) == 1) { ?>
  <div id="top-bar">
    <div class="container">
      <div class="row m-0">
        <div class="col-lg-9 col-md-9 p-0">
          <div class="row m-0">        
            <div class="col-lg-4 col-md-4">
              <?php if ( get_theme_mod('vw_charity_ngo_address','') != "" ) {?>
                <span class="email"><i class="<?php echo esc_attr(get_theme_mod('vw_charity_ngo_topbar_location_icon','fas fa-map-marker-alt')); ?>"></i><?php echo esc_html( get_theme_mod('vw_charity_ngo_address','') ); ?></span>
              <?php }?>
            </div>
            <div class="col-lg-4 col-md-4">
              <?php if ( get_theme_mod('vw_charity_ngo_contact','') != "" ) {?>
                <span class="call"><i class="<?php echo esc_attr(get_theme_mod('vw_charity_ngo_contact_no_icon','fas fa-mobile-alt')); ?>"></i><a href="tel:<?php echo esc_attr( get_theme_mod('vw_charity_ngo_contact','') ); ?>"><?php echo esc_html(get_theme_mod('vw_charity_ngo_contact',''));?></a></span>
              <?php }?>
            </div>
            <div class="col-lg-4 col-md-4">
              <?php if ( get_theme_mod('vw_charity_ngo_email','') != "" ) {?>
                <span class="email"><i class="<?php echo esc_attr(get_theme_mod('vw_charity_ngo_email_address_icon','fa fa-envelope')); ?>"></i><a href="mailto:<?php echo esc_attr(get_theme_mod('vw_charity_ngo_email',''));?>"><?php echo esc_html(get_theme_mod('vw_charity_ngo_email',''));?></a></span>
              <?php }?>
            </div>        
          </div>
        </div>
        <div class="col-lg-3 col-md-3 p-0">
          <?php if (is_active_sidebar('social-icon')) : ?> 
            <?php dynamic_sidebar('social-icon') ?>
          <?php else : ?>
            <!-- Default Social Icons Widgets -->
              <div class="widget">
                  <ul class="custom-social-icons" >
                    <li><a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a></li> 
                    <li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li> 
                    <li><a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a></li>
                    <li><a href="https://pinterest.com" target="_blank"><i class="fab fa-pinterest"></i></a></li> 
                  </ul>
              </div>
          <?php endif; ?>    
        </div>
      </div>
    </div>
  </div>
<?php }?>