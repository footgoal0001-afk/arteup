<?php
/*
**==============================   
** nioland Blog
**==============================
*/
add_action('nioland_theme_blog_comments', 'nioland_comments');
add_action('nioland_theme_blog_time', 'nioland_blog_time');
add_action('nioland_theme_blog_category', 'nioland_blog_category');
add_action('nioland_theme_blog_tags_and_cat', 'nioland_tags_and_cat');
add_action('nioland_theme_blog_tags_and_catbefore', 'nioland_tags_and_cat_before_intsll_pg');
add_action('nioland_after_blogsetup_comment_timing', 'nioland_comment_timing');
  
/*
**=========================================
**Nioland get-comments
**=========================================
*/
function nioland_comments(){ 
?>
<small class="comments">
    <?php echo comments_popup_link( 
        esc_html__( 'Post a Comment', 'nioland' ), 
        esc_html__( '1 Comment', 'nioland' ),  
        esc_html__( '% Comments', 'nioland' ),
        esc_html__( 'Comments are Closed', 'nioland' )
    ); 
?>
</small>
<?php   
}   
/*
**==============================   
** Nioland nioland_blog_time
**==============================
*/
function nioland_blog_time(){
    $time_string = '<time class="date published updated" datetime="%1$s">%2$s</time>';
    if(get_the_time('U') !== get_the_modified_time('U')):
        $time_string = '<time class="date published" datetime="%1$s">%2$s</time>';
    endif;    
    $time_string = sprintf($time_string, esc_attr(get_the_date('c')) , esc_html(get_the_date(get_option('date_format'))));
    $posted_on = '<span class="date_tm">' . $time_string . '</span>';
    echo '' . $posted_on . '';
}   
/*
**===================================
** Nioland nioland_blog_category
**===================================
*/
function nioland_blog_category(){
$categories = get_the_category();
    if(!empty($categories)) {
        echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '" class="cat_gry">' . esc_html( $categories[0]->name ) . '</a>';
    }
}   

/*
**==================================
** Nioland tag category
** =================================
*/
function nioland_tags_and_cat(){
$tag_disable = get_nioland_option('tag_disable');
$category_enable = get_nioland_option('category_enable'); 
$get_the_categorys = get_the_category();
$tag_outputs = get_the_tags(); 
if($tag_disable == true || $category_enable == true): ?>
<div
    class="tags_and_cat<?php if(!empty($tag_outputs) && $tag_disable == true):?> yes_tags<?php endif; ?> <?php  if(!empty($get_the_categorys) && $category_enable == true):?>yes_share<?php endif; ?>">
    <div class="d-flex">
        <?php  if($tag_disable == true): ?>
            <?php if(!empty($tag_outputs)): ?>
        <div class="left_one d-flex">
            <div class="title"><?php echo esc_html__('Tags' , 'nioland'); ?></div>
            <?php foreach ($tag_outputs as $tag_output):?>
            <a class="tags" href="<?php echo get_term_link($tag_output); ?>"><?php echo esc_html__('#' , 'nioland');?>
                <?php echo esc_attr($tag_output->name); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <?php if($category_enable == true): ?>
        <?php if(!empty($get_the_categorys)): ?>
        <div class="right_one d-flex">
            <div class="title"><?php echo esc_html__('Posted in' , 'nioland'); ?></div>
            <?php foreach ($get_the_categorys as $get_the_category):?>
            <a class="cats"
                href="<?php echo get_term_link($get_the_category); ?>">
                <?php echo esc_attr($get_the_category->name); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php 
}   

/*
**==================================
**nioland tag cat before
** =================================
*/
function nioland_tags_and_cat_before_intsll_pg(){
$get_the_categorys = get_the_category();
$tag_outputs = get_the_tags(); ?>
<div
    class="tags_and_cat<?php if(!empty($tag_outputs)):?> yes_tags<?php endif; ?> <?php  if(!empty($get_the_categorys)):?>yes_share<?php endif; ?>">
    <div class="d-flex">
 
            <?php if(!empty($tag_outputs)): ?>
        <div class="left_one d-flex">
            <div class="title"><?php echo esc_html__('Tags' , 'nioland'); ?></div>
            <?php foreach ($tag_outputs as $tag_output):?>
            <a class="tags" href="<?php echo get_term_link($tag_output); ?>"><?php echo esc_html__('#' , 'nioland');?>
                <?php echo esc_attr($tag_output->name); ?></a>
            <?php endforeach; ?>
        </div>
    
        <?php endif; ?>
 
        <?php if(!empty($get_the_categorys)): ?>
        <div class="right_one d-flex">
            <div class="title"><?php echo esc_html__('Posted in' , 'nioland'); ?></div>
            <?php foreach ($get_the_categorys as $get_the_category):?>
            <a class="cats"
                href="<?php echo get_term_link($get_the_category); ?>">
                <?php echo esc_attr($get_the_category->name); ?></a>
            <?php endforeach; ?>
        </div>
      
        <?php endif; ?>
    </div>
</div>
 
<?php 
}  
/*
**================================   
**Nioland Comment Timing
**================================
*/
function nioland_comment_timing() {
    $comment_date = get_comment_time('U');
    $dayscomment = round((date('U') - get_comment_time('U')) / (60*60*24));

    $deltacomment = time() - $comment_date;
    
    if ($deltacomment < 60) {
        echo esc_html('Less than a minute ago', 'nioland');
    } elseif ($deltacomment > 60 && $deltacomment < 120) {
        echo esc_html('About a minute ago', 'nioland');
    } elseif ($deltacomment > 120 && $deltacomment < (60*60)) {
        echo strval(round(($deltacomment/60), 0)) . ' minutes ago';
    } elseif ($deltacomment > (60*60) && $deltacomment < (120*60)) {
        echo esc_html('About an hour ago', 'nioland');
    } elseif ($deltacomment > (120*60) && $deltacomment < (24*60*60)) {
        echo strval(round(($deltacomment/3600), 0)) . ' hours ago';
    } else {
        echo get_comment_date();
    }
} 
/*
**==============================   
**  Post Single Style
**==============================
*/
function nioland_get_post_single() {
	$post_single = isset($_GET['post_single']) ? $_GET['post_single'] : '';
	return esc_html($post_single);
} 