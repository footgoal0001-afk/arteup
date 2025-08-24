<?php 

/*
 * WPAuto SEO Table
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$post_types = [ 'post', 'page', 'product' ];
$options = WPAuto_SEO_Init::$wpauto_seo_options;
$enabled_pt = []; $enabled_post_types = [];
foreach( $post_types as $pt ) {
	if( isset( $options['enable_'.$pt] ) && $options['enable_'.$pt] == 1 ){
		$enabled_pt[] = $pt;
		$enabled_post_types[] = $pt;
	}
}

if( is_admin() && isset( $_POST['wpautoseo_table_post_type'] ) ) {
	$filter_post_type = sanitize_text_field( $_POST['wpautoseo_table_post_type'] );
} else {
	$filter_post_type = isset( $enabled_post_types[0] ) ? $enabled_post_types[0] : '';
}
		


?>


<?php wp_nonce_field( 'wpauto-seo-*&%#$^%*&(', 'wpauto_seo_meta_nonce' ); ?>

<div class="wrap">

	<span class="wpauto-pink-grad-bg"></span>
	<span class="wpauto-blue-grad-bg"></span>

	<h1 class="wpauto-seo-hidden"><?php esc_html_e( 'WPAuto SEO Dashboard', 'wpauto' ); ?></h1>
	
	<div class="wpauto-main-wrap">
	
	<?php
		/* WPAuto Admin Header  */
		require_once WPAUTO_DIR . "admin/parts/header.php";
	?>
	
	<div class="wpauto-seo-wrap-inner">
	
	<?php
	
		$page = isset( $_POST['wpautoseo_table_post_type_page'] ) && !empty( $_POST['wpautoseo_table_post_type_page'] ) ? sanitize_text_field( $_POST['wpautoseo_table_post_type_page'] ) : 1;
		$search_q = isset( $_POST['wpautoseo_table_post_type_search'] ) && !empty( $_POST['wpautoseo_table_post_type_search'] ) ? sanitize_text_field( $_POST['wpautoseo_table_post_type_search'] ) : '';

		$args = array(
			'post_type'			=> $filter_post_type,
			'posts_per_page'	=> 20,
			'post_status'		=> [ 'publish' ],
			'paged'				=> absint( $page ),
			's'					=> $search_q
		); 

		// the query
		$the_query = new WP_Query( $args );
	?>
		
		<form id="wpauto-seo-table-form" method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=wpauto-seo-table' ) ); ?>">
			<input type="hidden" id="wpauto-seo-selected-pt" name="wpautoseo_table_post_type" value="<?php echo esc_attr( $filter_post_type ); ?>" />
			<input type="hidden" id="wpauto-seo-selected-pt-search" name="wpautoseo_table_post_type_search" value="" />
			<input type="hidden" id="wpauto-seo-selected-pt-page" name="wpautoseo_table_post_type_page" value="" />
		</form>
		
		<div class="wpauto-seo-table-wrap">
			
			<div class="wpauto-seo-block">
			
				<div class="wpauto-seo-table-filters wpap-flex">
					<div class="wpauto-seo-table-filter">
						<label><?php esc_html_e( 'Select Type: ', 'wpauto' ) ?></label>
						<select class="wpauto-seo-filter-post-type">
						<?php
							$select_pt = [ 'post' => esc_html__( 'Post', 'wpauto' ), 'page' => esc_html__( 'Page', 'wpauto' ), 'product' => esc_html__( 'Product', 'wpauto' ) ];
							foreach( $enabled_pt as $pt ) {
								echo '<option value="'. esc_attr( $pt ) .'" '. selected( $filter_post_type, $pt ) .'>'. esc_html( $select_pt[$pt] ) .'</option>';
							}
						?>
						</select>
					</div>
					<div class="wpauto-seo-table-filter ml-30">
						<div class="wpauto-seo-input-group wpap-flex">
							<input type="text" class="wpauto-seo-table-search" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php esc_html_e( 'Search keyword', 'wpauto' ) ?>" />
							<span class="wpauto-seo-table-search-icon"><i class="aip-search"></i></span>
						</div>
					</div>
				</div>
				
				<?php if ( $the_query->have_posts() ) : ?>

				<p class="wpauto-seo-err"></p>
				<table class="wpauto-post-table wpauto-seo-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Title', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'AI Title', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'AI Description', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'AI Keywords', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'AI Tags', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'Edit', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'Regenerate', 'wpauto' ); ?></th>			
						</tr>
					</thead>
					<tbody>
				<!-- the loop -->
				<?php while ( $the_query->have_posts() ) : $the_query->the_post(); 
					$post_id = get_the_ID();
					$opt = get_post_meta( $post_id, 'wpauto_seo_data', true );
					$gen_text = !empty( $opt ) ? esc_html__( 'Regenerate', 'wpauto' ) : esc_html__( 'Generate', 'wpauto' );
					$ai_title = isset( $opt['meta_title'] ) ? $opt['meta_title'] : '';
					$ai_desc = isset( $opt['meta_description'] ) ? $opt['meta_description'] : '';
					$ai_keywords = isset( $opt['meta_keywords'] ) ? $opt['meta_keywords'] : '';
					$ai_tags = isset( $opt['meta_tags'] ) ? $opt['meta_tags'] : '';
				?>
					
						<tr>
							<td><?php the_title(); ?></td>
							<td><?php echo !empty( $ai_title ) ? esc_html( $ai_title ) : '-'; ?></td>
							<td><?php echo !empty( $ai_desc ) ? esc_html( $ai_desc ) : '-'; ?></td>
							<td><?php echo !empty( $ai_keywords ) ? esc_html( $ai_keywords ) : '-'; ?></td>
							<td><?php echo !empty( $ai_tags ) ? esc_html( $ai_tags ) : '-'; ?></td>
							<td><?php edit_post_link( esc_html__( 'Edit', 'wpauto' ) ); ?></td>
							<td><input type="button" class="wpauto-seo-regenerate-ai wpauto-seo-btn" value="<?php echo esc_html( $gen_text ); ?>" data-id="<?php echo esc_attr( $post_id ); ?>" /></td>	
						</tr>
					
				<?php endwhile; ?>
				<!-- end of the loop -->
					</tbody>
				</table>

				<div class="wpauto-seo-pt-pagination">
				<?php WPAuto_SEO_Admin_Menu::pagination($args, $the_query->max_num_pages); ?>
				</div>

				<?php wp_reset_postdata(); ?>

				<?php else : ?>
				<div class="wpauto-seo-alert-warning"><p><?php esc_html_e( 'Sorry, no posts matched your criteria.', 'wpauto' ); ?></p></div>
				<?php endif; ?>
			
			</div> <!-- .wpauto-seo-block -->
			
		</div> <!-- .wpauto-seo-table-wrap -->
		
	</div> <!-- .wpauto-seo-wrap-inner -->
	
	</div> <!-- .wpauto-main-wrap -->
	
</div> <!-- .wrap -->
