<?php 

/*
 * Dashboard
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly	
 
?>
	
<div class="wrap">

	<h1 class="wpauto-seo-hidden"><?php esc_html_e( 'WPAuto SEO Dashboard', 'wpauto' ); ?></h1>
	
	<div class="wpauto-seo-wrap-inner">
	
	<?php
	
		$post_total = $post_processed = $page_total = $page_processed = $product_total = $product_processed = $all_processed = $all_total = 0;
	
		$site_data = get_option( 'wpauto_seo_site_data' );
		if( $site_data ) {
			$post_total = $site_data['post']['total'];
			$post_processed = $site_data['post']['processed'];
			$page_total = $site_data['page']['total'];
			$page_processed = $site_data['page']['processed'];
			$product_total = $site_data['product']['total'];
			$product_processed = $site_data['product']['processed'];
			$all_processed = absint( $post_processed ) + absint( $page_processed ) + absint( $product_processed );
			$all_total = absint( $post_total ) + absint( $page_total ) + absint( $product_total );
			wp_nonce_field( 'wpauto_seo-site-data)(*)(*&*', 'wpauto_seo_sd_nonce' );
		}
	?>
	
	<div class="wpauto-seo-welcome-wrap">
		<div class="wpauto-seo-gird-row">
			<div class="wpauto-seo-grid">
				<div class="wpauto-seo-col-xl-7">
					<div class="wpauto-seo-block wpauto-seo-processed">					
						<h2 class="wpauto-seo-heading"><?php esc_html_e( 'Processed', 'wpauto' ); ?></h2>
						<div class="wpauto-seo-flex flex-wrap">
							<div class="wpauto-seo-processed-wrap">
								<div class="wpauto-seo-post-processed">
									<h5><?php esc_html_e( 'Post', 'wpauto' ); ?></h5>
								</div>								
								<div class="wpauto-seo-post-total"><span><?php echo absint( $post_processed ); ?></span>/<span><?php echo absint( $post_total ); ?></span></div>
							</div>
							<div class="wpauto-seo-processed-wrap">
								<div class="wpauto-seo-post-processed">
									<h5><?php esc_html_e( 'Page', 'wpauto' ); ?></h5>
								</div>				
								<div class="wpauto-seo-post-total"><span><?php echo absint( $page_processed ); ?></span>/<span><?php echo absint( $page_total ); ?></span></div>				
							</div>
							<div class="wpauto-seo-processed-wrap">
								<div class="wpauto-seo-post-processed">
									<h5><?php esc_html_e( 'Products', 'wpauto' ); ?></h5>
								</div>				
								<div class="wpauto-seo-post-total"><span><?php echo absint( $product_processed ); ?></span>/<span><?php echo absint( $product_total ); ?></span></div>				
							</div>
							<div class="wpauto-seo-processed-wrap">
								<div class="wpauto-seo-post-processed">
									<h5><?php esc_html_e( 'Total', 'wpauto' ); ?></h5>
								</div>			
								<div class="wpauto-seo-post-total"><span><?php echo absint( $all_processed ); ?></span>/<span><?php echo absint( $all_total ); ?></span></div>					
							</div>
						</div>
					</div>					
					<div class="wpauto-seo-info-box wpauto-seo-block">
						<div class="wpauto-seo-row">
							<div class="wpauto-seo-col">
								<div class="wpauto-seo-heading-flex-wrap">
									<h4 class="wpauto-seo-col-title"><?php esc_html_e( 'WPAuto SEO Processed Table', 'wpauto' ); ?></h4>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-table' ) ); ?>" class="wpauto-seo-goto-link"><?php esc_html_e( 'Table', 'wpauto' ); ?></a>
								</div>	
								<?php
								$args = array(
									'post_type'			=> ['post', 'page'],
									'posts_per_page'	=> 3,
									'paged'				=> 1
								); 
	
								// the query
								$the_query = new WP_Query( $args ); 
								if ( $the_query->have_posts() ) :
								?>
									<table class="wpauto-seo-post-table plain-style">
										<thead>
											<tr>
												<th><?php esc_html_e( 'Title', 'wpauto' ); ?></th>
												<th><?php esc_html_e( 'AI Title', 'wpauto' ); ?></th>
												<th><?php esc_html_e( 'AI Description', 'wpauto' ); ?></th>			
											</tr>
										</thead>
										<tbody>
										<?php
											while ( $the_query->have_posts() ) : $the_query->the_post(); 
											$post_id = get_the_ID();
											$opt = get_post_meta( $post_id, 'wpauto_seo_data', true );
											$ai_title = isset( $opt['meta_title'] ) ? $opt['meta_title'] : '';
											$ai_desc = isset( $opt['meta_description'] ) ? $opt['meta_description'] : '';
											$ai_keywords = isset( $opt['meta_keywords'] ) ? $opt['meta_keywords'] : '';
											$ai_tags = isset( $opt['meta_tags'] ) ? $opt['meta_tags'] : '';
										?>
											<tr>
												<td><?php the_title(); ?></td>
												<td><?php if( $ai_title ) echo esc_html( $ai_title ); else echo '-'; ?></td>
												<td><?php if( $ai_desc ) echo esc_html( wp_trim_words( $ai_desc, 5 ) ); else echo '-'; ?></td>
											</tr>
										<?php
											endwhile;
										?>
										</tbody>
									</table>
								<?php
									wp_reset_postdata();
								endif;
							?>
							</div><!-- .wpauto-seo-col -->
						</div> <!-- .wpauto-seo-row -->
					</div>
				</div>
				<div class="wpauto-seo-col-xl-5">
					<div class="template-block wpauto-seo-block">
						<div class="wpauto-seo-row">
							<div class="wpauto-seo-col">		
								<div class="wpauto-seo-chart-header">
									<h2 class="wpauto-seo-chart-heading"><?php esc_html_e( 'AI Request per Day', 'wpauto' ); ?></h2>
								</div>	
								<div class="wpauto-seo-row mt-4">									
									<div class="wpauto-seo-col">
										<div class="wpauto-seo-post-chart-wrap">											
											<canvas id="wpauto-seo-post-chart"></canvas>
										</div>
									</div>
								</div><!-- .wpauto-seo-row -->
							</div><!-- .wpauto-seo-col -->
						</div><!-- .wpauto-seo-row -->
						<div class="wpauto-seo-row">
							
						</div><!-- .wpauto-seo-row -->
					</div>
					<div class="wpauto-seo-info-box wpauto-seo-block">
						<div class="wpauto-seo-row">
							<div class="wpauto-seo-col">
								<h4 class="wpauto-seo-col-title wpauto-seo-log-heading"><?php esc_html_e( 'WPAuto SEO Logs', 'wpauto' ); ?></h4>									
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-log' ) ); ?>" class="wpauto-seo-goto-link"><?php esc_html_e( 'Log Details', 'wpauto' ); ?></a>	
							</div> <!-- .wpauto-seo-col -->
						</div> <!-- .wpauto-seo-row -->
					</div>					
				</div>
			</div>
		</div>
	</div> <!-- .wpauto-seo-welcome-wrap -->
	
	</div> <!-- .wpauto-seo-wrap-inner -->
	
</div> <!-- .wrap -->
<?php 