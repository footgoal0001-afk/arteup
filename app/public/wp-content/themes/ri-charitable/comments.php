<?php

/* SETUP THE COMMENTS SECTION
================================================== */
?>
<div id="comments">
	<?php
	$cookie_pass = $_COOKIE['wp-postpass_' . COOKIEHASH] = '';
	$req = get_option('require_name_email'); // Checks if fields are required.
	if ( 'comments.php' == basename($_SERVER['SCRIPT_FILENAME']) ) {
		echo(esc_html__('Please do not load this page directly. Thanks!', 'ri-charitable'));
		die();
	}
	if (ri_charitable_post_pass()) :
	if ( $cookie_pass != ri_charitable_post_pass() ) :
	?>
	<div class="nopassword"><?php esc_html_e("This post is password protected. Enter the password to view any comments.", "ri-charitable"); ?></div>
</div><!-- .comments -->
<?php
return;
endif;
endif;


/* DISPLAY THE COMMENTS
================================================== */
?>

<div id="comments-list" class="comments">
	<h5><?php comments_number(esc_html(__('0 Comments', "ri-charitable")), esc_html(__('1 Comment', "ri-charitable")), esc_html(__('% Comments', "ri-charitable")) ); ?></h5>
	<?php if ( have_comments() ) :

		$ping_count = $comment_count = 0;
		foreach ( $comments as $comment )
			get_comment_type() == "comment" ? ++$comment_count : ++$ping_count;
		if ( ! empty($comments_by_type['comment']) ) : ?>
			<?php $total_pages = get_comment_pages_count(); if ( $total_pages > 1 ) : ?>
				<div id="comments-nav-above" class="comments-navigation">
					<div class="paginated-comments-links clearfix"><?php paginate_comments_links(array('type'=>'list','prev_text'=> wp_kses(__('<i class="ss-navigateleft"></i> Previous', 'ri-charitable'), array('i'=>array('class'))),
							'next_text'    => wp_kses(__('Next <i class="ss-navigateright"></i>', 'ri-charitable'), array('i'=>array('class'=>array()))))); ?></div>
				</div><!-- #comments-nav-above -->
			<?php endif; ?>
			<ol>
				<?php wp_list_comments('type=comment&callback=rit_charitable_custom_comments'); ?>
			</ol>
			<?php $total_pages = get_comment_pages_count(); if ( $total_pages > 1 ) : ?>
				<div id="comments-nav-below" class="comments-navigation">
					<div class="paginated-comments-links comments-links-after clearfix"><?php paginate_comments_links(array('type'=>'list','prev_text'=> wp_kses(__('<i class="ss-navigateleft"></i> Previous', 'ri-charitable'), array('i'=>array('class'))),
							'next_text'    => wp_kses(__('Next <i class="ss-navigateright"></i>', 'ri-charitable'), array('i'=>array('class'))))); ?></div>
				</div><!-- #comments-nav-below -->
			<?php endif; ?>
		<?php endif; /* if ( $comment_count ) */ ?>

	<?php endif /* if ( $comments ) */ ?>


</div><!-- #comments-list .comments -->

<?php


/* COMMENT ENTRY FORM
================================================== */
?>

<?php if ( 'open' == ri_charitable_comment_status() ) : ?>
	<div id="respond-wrap">
		<?php
		$commenter = wp_get_current_commenter();
		$req = get_option( 'require_name_email' );
		$aria_req = ( $req ? " aria-required='true'" : '' );
		$fields =  array(
			'author' => '<p class="comment-form-author"><input placeholder="'. esc_html(__('Your name', 'ri-charitable')) .'" id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . esc_attr($aria_req) . ' /></p>',
			'email' => '<p class="comment-form-email"><input placeholder="'. esc_html(__('Your Email', 'ri-charitable')) .'" id="email" name="email" type="text" value="' . esc_attr(  $commenter['comment_author_email'] ) . '" size="30"' . esc_attr($aria_req) . ' /></p>',
			'url' => '<p class="comment-form-url"><input placeholder="'. esc_html(__('Website', 'ri-charitable')) .'" id="url" name="url" type="text" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" /></p>'
		);
		$comments_args = array(
			'fields'               => apply_filters( 'comment_form_default_fields', $fields ),
			'logged_in_as'		   => '<p class="logged-in-as">' . sprintf( wp_kses(__( 'Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>', 'ri-charitable' ), array('a'=>array('href'=>array()))), admin_url( 'profile.php' ), $user_identity, wp_logout_url( apply_filters( 'the_permalink', esc_url(get_permalink( )) ) ) ) . '</p>',
			'comment_notes_before' => '',
			'title_reply'          => esc_html(__( 'leave a comment', 'ri-charitable' )),
			'title_reply_to'       => esc_html(__( 'Leave a reply to %s', 'ri-charitable' )),
			'cancel_reply_link'    => esc_html(__( 'Click here to cancel the reply', 'ri-charitable' )),
			'label_submit'         => esc_html(__( 'Post Message', 'ri-charitable' )),
			'comment_field'		   => '<p class="comment-form-comment"><textarea placeholder="'. esc_html(__('Your comment', 'ri-charitable')) .'" id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></p>',
			'must_log_in'		   => '<p class="must-log-in">' .  sprintf( wp_kses(__( 'You must be <a href="%s">logged in</a> to post a comment.', 'ri-charitable' ), array('a'=>array('href'))), wp_login_url( apply_filters( 'the_permalink', esc_url(get_permalink( )) ) ) ) . '</p>',
		);
		?>

		<?php comment_form($comments_args); ?>
	</div>
<?php endif /* if ( 'open' == $post->comment_status ) */ ?>
</div><!-- #comments -->