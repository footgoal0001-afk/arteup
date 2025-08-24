<?php 

/*
 * WPAuto SEO Table
 */
 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$logs = get_option ( 'wpauto_seo_log', [] );

$logs = array_reverse( $logs );
$i = 1;

?>

<div class="wrap">

	<span class="wpauto-pink-grad-bg"></span>
	<span class="wpauto-blue-grad-bg"></span>

	<h1 class="wpauto-seo-hidden"><?php esc_html_e( 'WPAuto SEO Dashboard', 'wpauto' ); ?></h1>
	
	<div class="wpauto-main-wrap">
	
	<?php
		/* WPAuto Admin Header  */
		require_once WPAUTO_DIR . "admin/parts/header.php";
	?>
	
	<div class="wpauto-parent-wrap">
	
		<div class="wpauto-group">
			<div class="wpauto-group-content">
				<h1 class="wpauto-heading"><?php esc_html_e( 'WPAuto SEO Log', 'wpauto' ) ?></h1>
			</div>
		</div>
		
		<div class="wpauto-seo-log-wrap">
				
			<div class="wpauto-seo-block">

				<table class="wpauto-post-table wpauto-seo-log-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Index', 'wpauto' ); ?></th>
							<th><?php esc_html_e( 'Details', 'wpauto' ); ?></th>
						</tr>
					</thead>
					<tbody>
				<!-- the loop -->
				<?php 
				if( !empty( $logs ) ) :
					foreach( $logs as $log ): ?>	
						<tr>
							<td><?php echo esc_html( $i++ ); ?></td>
							<td><?php echo wp_kses_post( $log ); ?></td>
						</tr>	
				<?php 
					endforeach;
				else: 
				?>
				<tr>
						<td>-</td><td>-</td>
					</tr>
				<?php
				endif;	
				?>
				<!-- end of the loop -->
					</tbody>
				</table>
				<?php if( empty( $logs ) ) :  ?>
				<div class="wpauto-meta wpauto-no-records">
					<div class="wpauto-alert-warning">
						<?php
						printf(
							wp_kses(
								// translators: %s is the link to the settings page
								__( 'There is no record stored yet. Run the prompt of WPAuto SEO from post/page/product. Before that, check settings properly -> WPAuto SEO Settings: %s', 'wpauto' ),
								[ 'a' => [ 'href' => [] ] ]
							),
							'<a href="' . esc_url( admin_url( 'admin.php?page=wpauto_seo' ) ) . '">' . esc_html__( 'Go to Settings', 'wpauto' ) . '</a>'
						);
						?>
					</div>

				</div>
				<?php endif; ?>
			</div> <!-- .wpauto-seo-block -->
			
		</div> <!-- .wpauto-seo-log-wrap -->
	
	</div> <!-- .wpauto-seo-wrap-inner -->
	
	</div> <!-- .wpauto-main-wrap -->
	
</div> <!-- .wrap -->
<?php 

