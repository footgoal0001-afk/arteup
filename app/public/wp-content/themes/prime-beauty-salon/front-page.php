<?php
/**
 * The template for displaying home page.
 * @package Prime Beauty Salon
 */

if ( 'posts' != get_option( 'show_on_front' ) ) { 
    get_header(); ?>
    <?php $prime_beauty_salon_enabled_sections = prime_beauty_salon_get_sections();
    if( is_array( $prime_beauty_salon_enabled_sections ) ) { ?>
        <div id="content" class="site-content">
            <?php foreach( $prime_beauty_salon_enabled_sections as $section ) {

                if( $section['id'] == 'featured-slider' ) { ?>
                    <?php $prime_beauty_salon_enable_featured_slider_section = prime_beauty_salon_get_option( 'prime_beauty_salon_enable_featured_slider_section' );
                    if(true ==$prime_beauty_salon_enable_featured_slider_section): ?>
                        <section id="<?php echo esc_attr( $section['id'] ); ?>">  
                            <?php get_template_part( 'sections/section', esc_attr( $section['id'] ) ); ?>
                        </section>
                    <?php endif; ?>

                <?php } 
                
            } ?> 
            <?php
            foreach( $prime_beauty_salon_enabled_sections as $section ) {

                if( $section['id'] == 'featured-mission' ) { ?>
                    <?php $prime_beauty_salon_enable_featured_mission_section = prime_beauty_salon_get_option( 'prime_beauty_salon_enable_featured_mission_section' );
                    if(true ==$prime_beauty_salon_enable_featured_mission_section): ?>
                        <section id="<?php echo esc_attr( $section['id'] ); ?>" class="section-gap">  
                            <div class="wrapper">
                                <?php get_template_part( 'sections/section', esc_attr( $section['id'] ) ); ?>
                            </div>
                        </section>
                    <?php endif; ?>
            
                <?php }
                
            } ?>
        </div> 
    <?php }
    get_footer();
} ?>