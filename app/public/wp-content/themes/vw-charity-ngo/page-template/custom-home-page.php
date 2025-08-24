<?php
/**
 * Template Name: Custom Home
 */

get_header(); ?>

<main id="maincontent" role="main">
  <?php do_action( 'vw_charity_ngo_before_slider' ); ?>

  <?php if( get_theme_mod( 'vw_charity_ngo_slider_hide_show', true) == 1 || get_theme_mod( 'vw_charity_ngo_resp_slider_hide_show', true) == 1) { ?>
    <section id="slider">
      <?php if(get_theme_mod('vw_charity_ngo_slider_type', 'Default slider') == 'Default slider' ){ ?>
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="<?php echo esc_attr(get_theme_mod( 'vw_charity_ngo_slider_speed',4000)) ?>">
        <?php $vw_charity_ngo_slider_pages = array();
          for ( $count = 1; $count <= 3; $count++ ) {
            $mod = intval( get_theme_mod( 'vw_charity_ngo_slider_page' . $count ));
            if ( 'page-none-selected' != $mod ) {
              $vw_charity_ngo_slider_pages[] = $mod;
            }
          }
          if( !empty($vw_charity_ngo_slider_pages) ) :
            $args = array(
              'post_type' => 'page',
              'post__in' => $vw_charity_ngo_slider_pages,
              'orderby' => 'post__in'
            );
            $query = new WP_Query( $args );
            if ( $query->have_posts() ) :
              $i = 1;
        ?>     
        <div class="carousel-inner" role="listbox">
          <?php  while ( $query->have_posts() ) : $query->the_post(); ?>
            <div <?php if($i == 1){echo 'class="carousel-item active"';} else{ echo 'class="carousel-item"';}?>>
              <?php if(has_post_thumbnail()){
                the_post_thumbnail();
              } else{?>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/block-patterns/images/slider.png" alt="" />
              <?php } ?>
              <div class="carousel-caption">
                <div class="inner_carousel">
                  <h1 class=" wow zoomInUp delay-1000" data-wow-duration="2s"><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php echo the_title_attribute(); ?>"><?php the_title(); ?></a></h1>
                  <hr class="head-line wow zoomInUp" data-wow-duration="2s">
                  <p class="wow zoomInUp delay-1000" data-wow-duration="2s"><?php $vw_charity_ngo_excerpt = get_the_excerpt(); echo esc_html( vw_charity_ngo_string_limit_words( $vw_charity_ngo_excerpt, esc_attr(get_theme_mod('vw_charity_ngo_slider_excerpt_number','30')))); ?></p>
                  <?php if( get_theme_mod('vw_charity_ngo_slider_button_text','READ MORE') != ''){ ?>
                      <div class=" more-btn wow zoomInUp delay-1000" data-wow-duration="2s">
                       <a href="<?php echo esc_url(get_theme_mod('vw_charity_ngo_top_button_url',false));?>"><?php echo esc_html(get_theme_mod('vw_charity_ngo_slider_button_text',__('READ MORE','vw-charity-ngo')));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('vw_charity_ngo_slider_button_text',__('READ MORE','vw-charity-ngo')));?></span></a>
                      </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          <?php $i++; endwhile; 
          wp_reset_postdata();?>
        </div>
        <?php else : ?>
            <div class="no-postfound"></div>
          <?php endif;
        endif;?>
        <a class="carousel-control-prev" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev" role="button">
          <span class="carousel-control-prev-icon w-auto h-auto" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
          <span class="screen-reader-text"><?php esc_html_e( 'Previous','vw-charity-ngo' );?></span>
        </a>
        <a class="carousel-control-next" data-bs-target="#carouselExampleCaptions" data-bs-slide="next" role="button">
          <span class="carousel-control-next-icon w-auto h-auto" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
          <span class="screen-reader-text"><?php esc_html_e( 'Next','vw-charity-ngo' );?></span>
        </a>
      </div>  
      <div class="clearfix"></div>
        <?php } else if(get_theme_mod('vw_charity_ngo_slider_type', 'Advance slider') == 'Advance slider'){?>
          <?php echo do_shortcode(get_theme_mod('vw_charity_ngo_advance_slider_shortcode')); ?>
        <?php } ?>
    </section> 
  <?php }?>

  <?php do_action( 'vw_charity_ngo_after_slider' ); ?>

  <section id="scholarship" class=" wow slideInRight delay-1000" data-wow-duration="2s">
    <div class="container">
      <?php $vw_charity_ngo_scholarship_pages = array();
        for ( $count = 1; $count <= 3; $count++ ) {
          $mod = intval( get_theme_mod( 'vw_charity_ngo_scholarship_page' . $count ));
          if ( 'page-none-selected' != $mod ) {
            $vw_charity_ngo_scholarship_pages[] = $mod;
          }
        }
        if( !empty($vw_charity_ngo_scholarship_pages) ) :
          $args = array(
            'post_type' => 'page',
            'post__in' => $vw_charity_ngo_scholarship_pages,
            'orderby' => 'post__in'
          );
        $query = new WP_Query( $args );
        if ( $query->have_posts() ) : ?>
        <div class="row scholarship-box"> 
          <?php
            $count = 1;
            while ( $query->have_posts() ) : $query->the_post(); ?>
              <div class="col-lg-4 col-md-4">
                <div class="scholarship-text">
                  <div class="row">
                    <div class="col-lg-3 col-md-4 p-0">
                      <?php the_post_thumbnail(); ?>
                    </div>
                    <div class="col-lg-9 col-md-8">
                      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?><span class="screen-reader-text"><?php the_title(); ?></span></a></h2>
                      <hr class="scholar">
                      <p><?php $vw_charity_ngo_excerpt = get_the_excerpt(); echo esc_html( vw_charity_ngo_string_limit_words( $vw_charity_ngo_excerpt, esc_attr(get_theme_mod('vw_charity_ngo_scholarship_excerpt_number','30')))); ?></p>
                    </div>
                  </div>
                </div>
              </div>
            <?php $count++; endwhile; 
            wp_reset_postdata();?>
          <?php else : ?>
            <div class="no-postfound"></div>
          <?php endif;
          endif;?>
          <div class="clearfix"></div>
        </div>
    </div> 
  </section>

  <?php do_action( 'vw_charity_ngo_after_scholarship' ); ?>

  <?php if( get_theme_mod('vw_charity_ngo_what_title') != ''){ ?>
    <section id="what-do" class=" wow slideInLeft delay-1000" data-wow-duration="2s">
      <div class="container">
        <?php if( get_theme_mod('vw_charity_ngo_what_title') != ''){ ?>
          <h3><?php echo esc_html(get_theme_mod('vw_charity_ngo_what_title','')); ?></h3>
          <hr class="title">
        <?php }?>
        <div class="row">
          <?php $vw_charity_ngo_what_do_pages = array();
            for ( $count = 1; $count <= 3; $count++ ) {
              $mod = intval( get_theme_mod( 'vw_charity_ngo_what_do_page' . $count ));
              if ( 'page-none-selected' != $mod ) {
                $vw_charity_ngo_what_do_pages[] = $mod;
              }
            }
            if( !empty($vw_charity_ngo_what_do_pages) ) :
              $args = array(
                'post_type' => 'page',
                'post__in' => $vw_charity_ngo_what_do_pages,
                'orderby' => 'post__in'
              );
              $query = new WP_Query( $args );
              if ( $query->have_posts() ) :
                $count = 1;
                while ( $query->have_posts() ) : $query->the_post(); ?>
                    <div class="col-lg-4 col-md-4">
                      <div class="what_do_text">
                        <?php the_post_thumbnail(); ?>
                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?><span class="screen-reader-text"><?php the_title(); ?></span></a></h4>
                        <hr class="what_do">
                        <p><?php $vw_charity_ngo_excerpt = get_the_excerpt(); echo esc_html( vw_charity_ngo_string_limit_words( $vw_charity_ngo_excerpt, esc_attr(get_theme_mod('vw_charity_ngo_what_we_do_excerpt_number','30')))); ?></p>
                      </div>
                    </div>
                <?php $count++; endwhile; 
                wp_reset_postdata();?>
              <?php else : ?>
                <div class="no-postfound"></div>
            <?php endif;
          endif;?>
            <div class="clearfix"></div>
        </div>
      </div> 
    </section>
  <?php }?>

  <?php do_action( 'vw_charity_ngo_after_what_we_do' ); ?>

  <div class="container">
    <?php while ( have_posts() ) : the_post(); ?>
      <?php the_content(); ?>
    <?php endwhile; // end of the loop. ?>
  </div>
</main>

<?php get_footer(); ?>