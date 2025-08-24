<?php 

/*
 * Plugin Options
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
?>
	
<div class="wrap">

	<span class="wpauto-pink-grad-bg"></span>
	<span class="wpauto-blue-grad-bg"></span>

	<h1 class="wpauto-hidden"><?php esc_html_e( 'New Campaign', 'wpauto' ); ?></h1>
	
	<div class="wpauto-main-wrap">
	
	<?php do_action( 'wpauto_campaign_import_form_before' ); ?>
	
	<?php
		/* WPAuto Admin Header  */
		require_once WPAUTO_DIR . "admin/parts/header.php";
	?>
	
	<div class="wpap-container">
	
		<div class="wpap-grid">		
			<div class="wpap-col-6 mb-20">
				<div class="wputo-info-box mb-30">
					<div class="wpauto-row">
						<div class="wpauto-col">								
							<h2><?php esc_html_e( 'Last processed 7 days records.', 'wpauto' ); ?></h2>
							<div class="wpauto-row">									
								<div class="wpauto-col">
									<a href="#" class="wpauto-btn wpauto-pro-popup wpauto-abs-btn"><i class="aip-crown"></i>  <?php esc_html_e( 'Get Pro', 'wpauto' ); ?></a>
									<div class="wpauto-post-chart-wrap wpauto-blurred">
										<canvas id="wpauto-post-chart"></canvas>
									</div>
								</div>
							</div><!-- .wpaseo-row -->
						</div><!-- .wpaseo-col -->
					</div><!-- .wpaseo-row -->
				</div>
				<div class="wputo-info-box mb-30">
					<div class="wpauto-row">
						<div class="wpauto-col">
							<div class="wpauto-title-wrap">
								<h4 class="wpauto-col-title"><?php esc_html_e( 'WPAuto Logs', 'wpauto' ); ?></h4>								
							</div>	
							<?php 
								$short_logs = [
									[ 'camp_id' => 123, 'title' => 'The Evolution of Earth', 'log' => [ 'Process Initiated' ] ],
									[ 'camp_id' => 123, 'title' => 'The Evolution of Mars', 'log' => [ 'Process Initiated' ] ],
									[ 'camp_id' => 123, 'title' => 'The Evolution of WPAuto', 'log' => [ 'Process Initiated' ] ],
									[ 'camp_id' => 123, 'title' => 'The Evolution of WPAuto', 'log' => [ 'Process Initiated' ] ],
									[ 'camp_id' => 123, 'title' => 'The Evolution of Pro', 'log' => [ 'Process Initiated' ] ],
								];						
							?>
							<a href="#" class="wpauto-btn wpauto-abs-btn wpauto-pro-popup"><i class="aip-crown"></i>  <?php esc_html_e( 'Get Pro', 'wpauto' ); ?></a>
							<table class="wpauto-post-table wpauto-blurred">
								<tr>
									<th><?php esc_html_e( 'ID', 'wpauto' ); ?></th>
									<th><?php esc_html_e( 'Campaign Name', 'wpauto' ); ?></th>
									<th><?php esc_html_e( 'Initial Log', 'wpauto' ); ?></th>
								</tr>
							<?php
							if( !empty( $short_logs ) ) {
								$i = 1;
								foreach( $short_logs as $l ) { ?>
								<tr>
									<td><?php echo esc_html( $i++ ); ?></td>
									<td><?php echo '[#'. esc_html( $l['camp_id'] ) .'] - '. esc_html( $l['title'] ); ?></td>
									<td><?php echo wp_kses_post( $l['log'][0] ); ?></td>
								</tr>
								<?php											
								}
							}
							?>
							</table>
						</div> <!-- .wpauto-col -->
					</div> <!-- .wpauto-row -->
				</div>
				
				<div class="wputo-info-box mb-30">
					<div class="wpauto-row">
						<div class="wpauto-col">
							<h4 class="wpauto-col-title mb-20"><?php esc_html_e( 'Blogs/Tutorial', 'wpauto' ); ?></h4>
							<ol class="wpauto-links">
								<li><a href="https://aipublish.com/how-to-auto-post-articles-or-content-using-wpauto-pro/" target="_blank"><?php esc_html_e( 'How to Auto Post Articles or Content using WPAuto Pro?', 'wpauto' ); ?></a></li>
								<li><a href="https://aipublish.com/how-to-generate-seo-meta-automatically-using-wpauto/" target="_blank"><?php esc_html_e( 'How to generate SEO Meta Automatically Using WPAuto?', 'wpauto' ); ?></a></li>
								<li><a href="https://aipublish.com/how-to-generate-or-get-the-openai-chatgpt-api-key/" target="_blank"><?php esc_html_e( 'How to generate or get the OpenAI ChatGPT API Key?', 'wpauto' ); ?></a></li>
								<li><a href="https://aipublish.com/how-to-generate-or-get-the-openrouter-api-key/" target="_blank"><?php esc_html_e( 'How to generate or get the OpenRouter API Key?', 'wpauto' ); ?></a></li>
							</ol>
							<a href="https://aipublish.com/category/tutorials/" class="wpauto-btn view-all-btn" target="_blank"><?php esc_html_e( 'View All', 'wpauto' ); ?></a>
						</div> <!-- .wpauto-col -->
					</div> <!-- .wpauto-row -->
				</div>
				
				<div class="wpap-grid">
					<div class="wpap-col-12">
						<h4 class="wpauto-seo-col-title"><?php esc_html_e( 'Review Us', 'wpauto' ); ?></h4>
					</div>
					<div class="wpap-grid">
						<div class="wpap-col-6">
							<div class="wputo-info-box wpauto-btn-box">
								<?php printf( '<h4>%s <a href="%s" class="wpauto-btn" target="_blank">%s</a></h4>', esc_html__( 'WordPress.org', 'wpauto' ), esc_url( 'https://wordpress.org/support/plugin/wpauto/reviews/' ), '<i class="aip-arrow-right"></i>' ); ?>
							</div>
						</div>
						<div class="wpap-col-6">
							<div class="wputo-info-box wpauto-btn-box">
								<?php printf( '<h4>%s <a href="%s" class="wpauto-btn" target="_blank">%s</a></h4>', esc_html__( 'Trustpilot', 'wpauto' ), esc_url( 'https://www.trustpilot.com/review/wpautomatic.com' ), '<i class="aip-arrow-right"></i>' ); ?>
							</div>
						</div>
					</div>			
				</div>
			</div>
			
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
		
			<div class="wpap-col-6 mb-20">
				
				<div class="wpauto-seo-block wpauto-seo-processed">
					<h2 class="wpauto-seo-heading"><?php esc_html_e( 'WPAuto SEO Overview', 'wpauto' ); ?></h2>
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
								<h4 class="wpauto-seo-col-title"><?php esc_html_e( 'WPAuto SEO Table', 'wpauto' ); ?></h4>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-table' ) ); ?>" class="wpauto-btn"><?php esc_html_e( 'Go To Table', 'wpauto' ); ?></a>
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
										$post_title = get_the_title();
									?>
										<tr>
											<td><?php if( $post_title ) echo esc_html( wp_trim_words( $post_title, 3, '...' ) ); else '#'. esc_html( $post_id ); ?></td>
											<td><?php if( $ai_title ) echo esc_html( wp_trim_words( $ai_title, 3, '...' ) ); else echo '-'; ?></td>
											<td><?php if( $ai_desc ) echo esc_html( wp_trim_words( $ai_desc, 3, '...' ) ); else echo '-'; ?></td>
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
				
				<div class="wputo-info-box mb-30">
					<div class="wpauto-row">
						<div class="wpauto-col">
							<div class="wpauto-title-wrap">
								<h4 class="wpauto-col-title mb-20"><?php esc_html_e( 'WPAuto SEO Logs', 'wpauto' ); ?></h4>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-log' ) ); ?>" class="wpauto-btn"><?php esc_html_e( 'Go to SEO Log', 'wpauto' ); ?></a>
							</div>
							<?php 
								$short_logs = [];
								$logs = get_option ( 'wpauto_seo_log', [] );
								if( !empty( $logs ) ) {
									$logs = array_reverse( $logs );
									$short_logs = array_slice( $logs, 0, 5 ); //print_r( $logs );
								}
							?>
							<table class="wpauto-post-table">
								<tr>
									<th><?php esc_html_e( 'ID', 'wpauto' ); ?></th>
									<th><?php esc_html_e( 'Log Details', 'wpauto' ); ?></th>
								</tr>
							<?php
							if( !empty( $short_logs ) ) {
								$i = 1;
								foreach( $short_logs as $l ) { ?>
								<tr>
									<td><?php echo esc_html( $i++ ); ?></td>
									<td><?php if( $l ) echo esc_html( wp_trim_words( $l, 10, '...' ) ); ?></td>
								</tr>
								<?php											
								}
							}
							?>
							</table>
						</div> <!-- .wpauto-col -->
					</div> <!-- .wpauto-row -->
				</div>
				<div class="wpap-grid">
					<div class="wpap-col-6">
						<div class="wputo-info-box wpauto-btn-box">
							<?php printf( '<h4>%s <a href="%s" class="wpauto-btn" target="_blank">%s</a></h4>', esc_html__( 'Documentation', 'wpauto' ), esc_url( 'https://aipublish.com/documentation' ), '<i class="aip-arrow-right"></i>' ); ?>
						</div>
					</div>
					<div class="wpap-col-6">
						<div class="wputo-info-box wpauto-btn-box">
							<?php printf( '<h4>%s <a href="%s" class="wpauto-btn" target="_blank">%s</a></h4>', esc_html__( 'Help Center', 'wpauto' ), esc_url( 'https://aipublish.com/support/' ), '<i class="aip-arrow-right"></i>' ); ?>
						</div>
					</div>
				</div>
		
			</div>
			
		</div>
		
	</div>	
	
	</div> <!-- .wpauto-main-wrap -->
	
</div> <!-- .wrap -->
<?php 