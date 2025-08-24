<?php
/*The Header for our theme.
**==============================   
** Nioland Header File
**==============================
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
if(!function_exists('wp_body_open')):
function wp_body_open(){
    do_action('wp_body_open');
}
endif; 
?>
<?php 
$borderoutput = '';
if(get_nioland_option('border_enable') == true):
	$borderoutput .= do_action('nioland_get_border_line');
endif;
if(get_post_meta(get_the_ID() , 'metaborder_enable', true)):
	$borderoutput .= do_action('nioland_get_border_line');
endif;
echo ! empty( $borderoutput ) ? $borderoutput : '';  
?>
<div id="page" class="page_wapper hfeed site">
<?php //page_wapper?> 
<?php  //preloader?>
	<?php if(get_nioland_option('preloader_enables') == true): do_action('nioland_get_preloaders'); endif;?>
<?php //preloader?>
	<?php  // header ?>
	<?php do_action('nioland_get_header'); ?>  	
	<?php  // header end ?>
	<?php // product / jobs singe pattern ?>
	<?php if(is_post_type_archive('product') || is_singular('product') || is_singular('job_listing')): ?>
		<?php do_action('nioland_get_patterns'); ?>
	<?php endif; ?> 
	<?php // product / jobs singe pattern ?>
	<div id="wrapper_full" class="content_all_warpper">
	<?php // wrapper_full ?>
	<?php // page-header ?>
	<?php if(!class_exists('Nioland_Addons')): do_action('nioland_dafalut_page_header_before_core'); endif; ?>
		<?php  do_action('nioland_dafalut_page_header'); ?> 
		<?php if(is_singular('post')): do_action('nioland_dafalut_page_header_blog'); endif; ?>
		 <?php  if(is_singular('job_listing')): do_action('nioland_get_page_header_for_jobs_single'); endif; ?> 
		<?php // page-header end ?>
			<div id="content" class="site-content <?php echo get_post_meta(get_the_ID() , 'blog_single_page_header' , true); ?>">
				<?php $container = 'container';
	                if( is_page_template('template-homepage.php') || is_page_template('template-empty.php') || is_page_template('template-fullwidth.php') || is_singular('header')  || is_singular('footer')  || is_singular('mega_menu')){
						$container = 'no-container';
					}
		        ?>
				<div class="<?php echo esc_attr($container); ?>">
					<?php
		                $layout_row = nioland_get_layout();
		                $row = 'row';
		                if( is_page_template('template-homepage.php') || is_page_template('template-empty.php') || is_page_template('template-fullwidth.php') || is_singular('header') || is_singular('footer')  || is_singular('mega_menu') || $layout_row == 'no-sidebar'):
			                $row = 'no-row';
                        else:
			                $row = 'row default_row';
                        endif;
		            ?>
				<div class="<?php echo esc_attr( $row ) ?>"> 

			 
			