<?php
/**
 * Page Stats for Search templates
 *
 * @package    realhomes
 * @subpackage modern
 * @since 3.20.0
 */

global $paged, $search_query;

$found_properties = $search_query->found_posts;
$per_page = $search_query->query_vars['posts_per_page'];
$state_first = ( $per_page * $paged ) - $per_page + 1;
$state_last  = min( $found_properties, $per_page * $paged );
?>
<p class="rh_pagination__stats">
	<?php
	if (
		$found_properties > 0
		&& ( $found_properties >= $per_page || -1 !== $per_page )
	) {
		?>
		<span><?php echo intval( $state_first ); ?></span>
		<?php esc_html_e( 'to', 'framework' ); ?>
		<span><?php echo intval( $state_last ); ?></span>
		<?php esc_html_e( 'out of ', 'framework' ); ?>
		<span><?php echo intval( $found_properties ); ?></span>
		<?php esc_html_e( 'properties', 'framework' ); ?>
		<?php
	}
	?>
</p><!-- /.rh_pagination__stats -->