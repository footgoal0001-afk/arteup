<div class="tags-link-wrap clearfix">
    <?php if (has_tag()) { ?>
        <div class="tags-wrap"><h6 class="pull-left"><?php echo esc_html(__('Tags: ', 'ri-charitable')); ?></h6><span class="tags"><?php the_tags('', ', ', ''); ?></span></div>
    <?php } ?>
</div>