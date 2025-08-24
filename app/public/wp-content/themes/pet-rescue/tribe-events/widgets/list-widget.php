<?php
/**
 * Events List Widget Template
 * This is the template for the output of the events list widget.
 * All the items are turned on and off through the widget admin.
 * There is currently no default styling, which is needed.
 *
 * This view contains the filters required to create an effective events list widget view.
 *
 * You can recreate an ENTIRELY new events list widget view by doing a template override,
 * and placing a list-widget.php file in a tribe-events/widgets/ directory
 * within your theme directory, which will override the /views/widgets/list-widget.php.
 *
 * You can use any or all filters included in this file or create your own filters in
 * your functions.php. In order to modify or extend a single filter, please see our
 * readme on templates hooks and filters (TO-DO)
 *
 * @return string
 *
 * @package TribeEventsCalendar
 * 
 * 
 * @cmsms_package 	Pet Rescue
 * @cmsms_version 	1.3.1
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
	die( '-1' );
}

$events_label_plural = tribe_get_event_label_plural();
$events_label_plural_lowercase = tribe_get_event_label_plural_lowercase();

$posts = tribe_get_list_widget_events();

// Check if any event posts are found.
if ( $posts ) : ?>

	<ol class="tribe-list-widget vcalendar">
		<?php
		// Setup the post data for each event.
		foreach ( $posts as $post ) :
			setup_postdata( $post );
			?>
			<li class="tribe-events-list-widget-events vevent <?php tribe_events_event_classes() ?>">

				<?php do_action( 'tribe_events_list_widget_before_the_event_title' ); ?>
				<!-- Event Title -->
				<h3 class="tribe-event-title entry-title">
					<a href="<?php echo esc_url( tribe_get_event_link() ); ?>" rel="bookmark"><?php the_title(); ?></a>
				</h3>

				<?php do_action( 'tribe_events_list_widget_after_the_event_title' ); ?>
				<!-- Event Time -->

				<?php do_action( 'tribe_events_list_widget_before_the_meta' ) ?>

				<div class="cmsms_widget_event_info">
					<div class="duration">
						<?php echo tribe_events_event_schedule_details(); ?>
					</div>
				</div>

				<?php do_action( 'tribe_events_list_widget_after_the_meta' ) ?>

				<?php
				echo cmsms_divpdel('<div class="cmsms_event_widget_content entry-content">' . "\n" . 
					wpautop(theme_excerpt(20, false)) . 
				'</div>' . "\n");
				?>

				<a href="<?php echo esc_url( tribe_get_event_link() ); ?>" rel="bookmark" class="cmsms_read_more">
					<?php esc_html_e('Read More', 'pet-rescue'); ?>
					<span class="cmsms_wrap_arrow">
						<span class="cmsms_next_arrow">
							<span></span>
						</span>
					</span>
				</a>
			</li>
		<?php
		endforeach;
		?>
	</ol><!-- .tribe-list-widget -->

	<p class="tribe-events-widget-link">
		<a href="<?php echo esc_url( tribe_get_events_link() ); ?>" rel="bookmark">
			<?php esc_html_e( 'View More&hellip;', 'pet-rescue' ) ?>
		</a>
	</p>

<?php
// No events were found.
else : ?>
	<p><?php printf( esc_html__( 'There are no upcoming %s at this time.', 'pet-rescue' ), $events_label_plural_lowercase ); ?></p>
<?php
endif;
