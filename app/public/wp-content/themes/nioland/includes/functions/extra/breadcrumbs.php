<?php
/*
** ============================== 
** Nioland Breadcrumb File
** ==============================
*/
add_action('nioland_custom_breadcrumb',  'nioland_breadcrumb'); 
function nioland_breadcrumb() { 
global $post;
$showOnHome = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
$delimiter = ''; // delimiter between crumbs
$showCurrent = 1; // 1 - show current post/page title in breadcrumbs, 0 - don't show
$before = '<li class="active">'; // tag before the current crumb
$after = '</li>'; // tag after the current crumb
$wp_the_query   = $GLOBALS['wp_the_query'];
$queried_object = $wp_the_query->get_queried_object();
$allowed_tags = wp_kses_allowed_html('post');
$homeLink = esc_url( home_url());
$bdhome= 'Home'; 
$bdhome =  get_nioland_option('bdhomes');
if(!empty($bdhome)){
  $$bdhome = $bdhome;
}  
if (is_home() || is_front_page()) {
    if ($showOnHome == 1) echo '<ul class="bread-crumb"><li><a href="' . $homeLink . '">' . esc_attr($bdhome) . '</a></li></ul>';
  } 
  if (!is_front_page()) {
    echo '<ul class="breadcrumb m-auto"><li><a href="' . $homeLink . '">' . esc_attr($bdhome)  . '</a> </li>';
    if(is_category()){
        global $wp_query;
        $cat_obj = $wp_query->get_queried_object();
        $thisCat = $cat_obj->term_id;
        $thisCat = get_category($thisCat);
        $parentCat = get_category($thisCat->parent);
        if ($thisCat->parent != 0) echo html_entity_decode( esc_html($before . get_category_parents($parentCat, TRUE, ' ' . $delimiter . ' '). $after));
        echo html_entity_decode( esc_html( $before . ' ' . single_cat_title('', false) . '' . $after) );
    }
    elseif ( is_search() ) {
        echo html_entity_decode( $before . esc_html__('Search results for "' , 'nioland') . get_search_query() . '"' . $after);
    } 
    elseif ( is_day() ) {
      echo '<li><a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a></li> ' . $delimiter . ' ';
      echo '<li><a href="' . get_month_link(get_the_time('Y'),get_the_time('m')) . '">' . get_the_time('F') . '</a></li> ' . $delimiter . ' ';
      echo html_entity_decode( esc_html( $before . get_the_time('d') . $after));
    } 
    elseif ( is_month() ) {
      echo '<li><a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a></li> ' . $delimiter . ' ';
      echo html_entity_decode( esc_html( $before . get_the_time('F') . $after));
    } 
    elseif ( is_year() ) {
        echo html_entity_decode( esc_html( $before . get_the_time('Y') . $after));
    }
    elseif(is_singular('post')) {
      $cat = get_the_category(); $cat = $cat[0];
      $cats = get_category_parents($cat, TRUE, ' ' . $delimiter . ' ');
      if($showCurrent == 0) $cats = preg_replace("/^(.+)\s$delimiter\s$/", "$1", $cats);
      echo '<li>'.$cats.'</li> ';
      if($showCurrent == 1) echo html_entity_decode( esc_html( $before . get_the_title() . $after));
    }
    elseif(is_post_type_archive('product')) {
      $shop_page_id = wc_get_page_id('shop');
      $shop_page_name = get_the_title($shop_page_id); 
      
      echo '<li>' . $shop_page_name . '</li>'; 
    }
    elseif(is_tax('product_cat')  || is_tax('product_tag')  || is_tax('brand')){
      $queried_object = get_queried_object();
      $term_id = $queried_object->term_id;
      $taxonomy = $queried_object->taxonomy;
      $term_parents = get_ancestors($term_id, $taxonomy);
      $term_parents = array_reverse($term_parents);
  
      foreach ($term_parents as $parent_id) {
          $parent_term = get_term($parent_id, $taxonomy);
          echo '<li class="active"><a href="' . get_term_link($parent_term) . '">' . $parent_term->name . '</a></li>';
      } 
      echo '<li class="active">' . single_term_title('', false) . '</li>';
  }
  elseif (is_singular('product')) {
    $categories = get_the_terms($post->ID, 'product_cat');
    if (!is_wp_error($categories) && $categories) {
        $category = $categories[0];
        $category_parents = get_ancestors($category->term_id, 'product_cat');

        if (!is_wp_error($category_parents) && $category_parents) {
            $category_parents = array_reverse($category_parents);
            foreach ($category_parents as $parent_id) {
                $parent = get_term($parent_id, 'product_cat');
                if (!is_wp_error($parent)) {
                    echo '<li class="active"><a href="' . get_term_link($parent) . '">' . $parent->name . '</a></li>';
                }
            }
        } 
        echo '<li class="active"><a href="' . get_term_link($category) . '">' . $category->name . '</a></li>'; 
    } 
    echo '<li class="active">' . esc_html(get_the_title()) . '</li>';
}
elseif (is_singular('job_listing')) {
  $categories = get_the_terms($post->ID, 'job_listing_category');
  if (!is_wp_error($categories) && $categories) {
        $category = $categories[0];
        $category_parents = get_ancestors($category->term_id, 'job_listing_category');
        if ($category_parents && !is_wp_error($category_parents)) {
            $category_parents = array_reverse($category_parents);
            foreach ($category_parents as $parent_id) {
                $parent = get_term($parent_id, 'job_listing_category');
                if (!is_wp_error($parent)) {
                  echo '<li class="active"><a href="' . get_term_link($parent) . '">' . $parent->name . '</a></li>';
                }
            }
        }
        echo '<li class="active"><a href="' . get_term_link($category) . '">' . $category->name . '</a></li>';
    }
    echo '<li class="active">' . esc_html(get_the_title()) . '</li>';
}
elseif (is_tax('job_listing_category') || is_tax('job_listing_tag')) {
    $queried_object = get_queried_object();
    $term_id = $queried_object->term_id;
    $taxonomy = $queried_object->taxonomy;
    $term_parents = get_ancestors($term_id, $taxonomy);
    $term_parents = array_reverse($term_parents);
    foreach ($term_parents as $parent_id) {
        $parent_term = get_term($parent_id, $taxonomy); 
        echo '<li class="active"><a href="' . get_term_link($parent_term) . '">' . $parent_term->name . '</a></li>';
    }
    echo '<li class="active">' . single_term_title('', false) . '</li>';
}
elseif(is_attachment()){
      $parent = get_post($post->post_parent);
      $cat = get_the_category($parent->ID); $cat = $cat;
      echo '<li><a href="' . get_permalink($parent) . '">' . $parent->post_title . '</a></li> ' . $delimiter . ' ';
      if ($showCurrent == 1) echo html_entity_decode( esc_html( $before . get_the_title() . $after));
    } 
    elseif ( is_page() && !$post->post_parent ) {
      if ($showCurrent == 1) echo html_entity_decode( esc_html( $before . get_the_title() . $after));
 
    } 
    elseif ( is_page() && $post->post_parent ) {
      $parent_id  = $post->post_parent;
      $breadcrumbs = array();
      while ($parent_id) {
        $page = get_page($parent_id);
        $breadcrumbs[] = '<li><a href="' . get_permalink($page->ID) . '">' . get_the_title($page->ID) . '</a></li>';
        $parent_id  = $page->post_parent;
      }
      $breadcrumbs = array_reverse($breadcrumbs);
      foreach ($breadcrumbs as $crumb)  echo html_entity_decode( esc_html( $crumb . ' ' . $delimiter . ' '));
      if ($showCurrent == 1) echo html_entity_decode( esc_html( $before . get_the_title() . $after));
 
    } 
    elseif ( is_tag() ) {
        echo html_entity_decode( esc_html( $before . '"' . single_tag_title('', false) . '"' . $after));
 
    } 
    elseif ( is_author() ) {
       global $author;
      $userdata = get_userdata($author);
      echo html_entity_decode( esc_html( $before . '"' . $userdata->display_name . '"' . $after));
 
    } 
    elseif ( is_404() ) {
        echo html_entity_decode($before . esc_html__( 'Error 404' , 'nioland') . $after);
    }
    if (is_home()){
      global $post;
      $page_for_posts_id = get_option('page_for_posts');
      echo '<li>';
      if ( $page_for_posts_id ) { 

          $post = get_page($page_for_posts_id);

          setup_postdata($post);
          the_title();
          rewind_posts();

      }
      echo '</li>';
  }
  if(get_query_var('paged')){
      if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() ){
      echo '<li>'.esc_html__('Page', 'nioland') . ''.get_query_var('paged').'</li> ';
    }
  }
    
    echo '</ul>';
 
  }
} 