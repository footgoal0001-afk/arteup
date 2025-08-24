<?php
/**
 * Template part for displaying posts
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Prime Beauty Salon
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div id="featured-posts" class="post-item ">
	    <?php
			// Get the post ID
			$post_id = get_the_ID();

			// Check if there are videos embedded in the post content
			$post = get_post($post_id);
			$content = do_shortcode(apply_filters('the_content', $post->post_content));
			$embeds = get_media_embedded_in_content($content);

			if (!empty($embeds)) {
			    // Loop through embedded media and display videos
			    foreach ($embeds as $embed) {
			        // Check if the embed code contains a video tag or specific video providers like YouTube or Vimeo
			        if (strpos($embed, 'video') !== false || strpos($embed, 'youtube') !== false || strpos($embed, 'vimeo') !== false || strpos($embed, 'dailymotion') !== false || strpos($embed, 'vine') !== false || strpos($embed, 'wordPress.tv') !== false || strpos($embed, 'hulu') !== false) {
			            ?>
			            <div class="custom-embedded-video">
			                <div class="video-container">
			                    <?php echo $embed; ?>
			                </div>
			                <div class="video-comments">
			                    <?php
			                    // Add your comments section here
			                    comments_template(); // This will include the default WordPress comments template
			                    ?>
			                </div>
			            </div>
			            <?php
			        }
			    }
			}
	    ?>
		<div class="entry-container">
			<header class="entry-header">
				<?php  
				$prime_beauty_salon_title_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_title_setting' );
				if ( $prime_beauty_salon_title_setting ){?>
					<h2 class="entry-title">
						<a href="<?php the_permalink();?>"><?php the_title();?></a>
				   </h2>
				<?php } ?>
			</header>
			<?php  
				$prime_beauty_salon_meta_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_meta_setting' );
				if ( $prime_beauty_salon_meta_setting ){?>
				<ul class="auther-comment">
					<li> <svg width="23" height="23" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg>
					<a href="<?php echo esc_url(get_author_posts_url( get_the_author_meta( 'ID' ) ));?>" class=""> <?php echo esc_html_e('By','prime-beauty-salon'); ?> <?php esc_html(the_author()); ?></a></li>
					<li><a href="javascript:void(0);" class=""><?php echo esc_html(get_comments_number($post->ID)); ?> comment</a></li>
				</ul>
			<?php } ?>
			<?php  
				$prime_beauty_salon_meta_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_content_setting' );
				if ( $prime_beauty_salon_meta_setting ){?>
				<div class="entry-content">
					<?php
						$prime_beauty_salon_excerpt_length = prime_beauty_salon_get_option('prime_beauty_salon_excerpt_length');
						    $content = get_the_content();
						    echo esc_html(wp_trim_words($content, $prime_beauty_salon_excerpt_length));
					?>
				</div><!-- .entry-content -->
			<?php } ?>
			<?php  
			 $prime_beauty_salon_button_setting  = prime_beauty_salon_get_option( 'prime_beauty_salon_post_button_setting' );
			 if ( $prime_beauty_salon_button_setting ){?>
				<?php $prime_beauty_salon_readmore_text = prime_beauty_salon_get_option( 'prime_beauty_salon_readmore_text' );?>
				<?php if (!empty($prime_beauty_salon_readmore_text) ) :?>
					<div class="read-more">
						<a href="<?php the_permalink();?>"><?php echo esc_html($prime_beauty_salon_readmore_text);?> <i class="fas fa-arrow-right"></i> </a>
					</div><!-- .read-more -->
				<?php endif; ?>
		    <?php } ?>
		</div><!-- .entry-container -->
	</div><!-- .post-item -->
</article><!-- #post-## -->
