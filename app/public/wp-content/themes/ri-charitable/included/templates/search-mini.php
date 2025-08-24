<div class="search-mini rit-search hidden-sm hidden-xs">
    <form method="get" class="ajax-search-form clearfix" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="text" class="search-field" name="s"
               onblur="this.placeholder = '<?php echo esc_html(__('Search...', 'ri-charitable')); ?>'" 
               onfocus="this.placeholder = ''"
               placeholder="<?php echo esc_html(__('Search...', 'ri-charitable')); ?>" autocomplete="off"/>
        <span class="fa-search fa"></span>


    </form>
</div>