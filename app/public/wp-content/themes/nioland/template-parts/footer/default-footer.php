<?php
/*
** ============================== 
**   nioland footer File
** ==============================
*/
add_action('nioland_get_footer', 'nioland_default_footer');

function nioland_default_footer() {
  if (is_page_template('template-empty.php') || is_404() || is_singular('header') || is_singular('footer') || is_singular('mega_menu')) {
      return false;
  } 
  $footer_id = get_nioland_option('footer_custom_style');  
  if (!empty($$footer_id)) {
      $footer_id = $footer_id;
  }
  if (get_post_meta(get_the_ID(), 'custom_footer', true)) {
      $footer_id = get_post_meta(get_the_ID(), 'footer_settings_meta', true);
  } 
$footer_custom_enables = get_nioland_option('footer_custom_enables');   
  if ($footer_custom_enables == true) {
    
      ?>
         <div class="footer_area" id="footer_contents">
          <?php  echo do_shortcode('[nioland_get_default_footer]'); ?>
        </div>
      <?php
 
  } else {
 
      ?> 
      <footer class="footer before_plugin_installation_footer footer_default  footer-bottom text-center">
          <div class="auto-container">
              <div class="row">
                  <div class="col-lg-12">
                      <div class="copyright">
                          <?php echo esc_html('© 2023 Steelthemes. All Right Reseved', 'nioland'); ?>
                      </div>
                  </div>
              </div>
          </div>
      </footer>
      <?php
   
  }
}
