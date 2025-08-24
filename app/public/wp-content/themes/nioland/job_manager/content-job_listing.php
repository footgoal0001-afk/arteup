<?php
/**
 * Job listing in the loop.
 *
 * This template can be overridden by copying it to yourtheme/job_manager/content-job_listing.php.
 *
 * @see         https://wpjobmanager.com/document/template-overrides/
 * @author      Automattic
 * @package     wp-job-manager
 * @category    Template
 * @since       1.0.0
 * @version     1.34.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

global $post;
$job_listing_style = get_nioland_option('job_listing_style');
if ($job_listing_style == 'style_one') {
    $class = 'style_one';
} else {
    $class = 'style_two';
}
?>
<li <?php job_listing_class($class); ?> data-longitude="<?php echo esc_attr($post->geolocation_long); ?>" data-latitude="<?php echo esc_attr($post->geolocation_lat); ?>">
    <?php if ($job_listing_style == 'style_one'): ?>
        <?php do_action('nioland_get_job_card_one'); ?>
    <?php else: ?> 
        <?php do_action('nioland_get_job_card_two'); ?> 
    <?php endif; ?>
</li>
