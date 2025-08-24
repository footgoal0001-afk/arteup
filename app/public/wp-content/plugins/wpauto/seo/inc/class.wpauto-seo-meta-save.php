<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Save_Meta {

	public static $instance = null;
	
	public function __construct() {}
	
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
	public function join_n_keywords( $n = 1, $keywords = '' ) {
		
		$final_keyword = '';
		if( !empty( $keywords ) && is_array( $keywords ) ) {
			$i = 0;
			while( $n > $i ) {
				$final_keyword .= isset( $keywords[$i] ) ? $keywords[$i] .',' : '';
				$i++;
			}
			$final_keyword = rtrim( $final_keyword, ',' );
		}
		
		return $final_keyword;
		
	}
	
	public function update_aoseo_plugins_data( $id, $meta_arr ) {
		
		require_once WPAUTO_SEO_DIR . "inc/support-seo/all-in-one-seo.php";
		
		$seo_data = wpauto_seo_aio_seo()->get_seo_data();
		$title_process_stat = wpauto_seo_aio_seo()->get_title_status();
		$desc_process_stat = wpauto_seo_aio_seo()->get_desc_status();
		$keyword_process_stat = wpauto_seo_aio_seo()->get_keyword_status();
		
		$keyphrases = wpauto_seo_aio_seo()->get_keyphrases();
		$keyphrases = !empty( $keyphrases ) ? $keyphrases : [];
		
		if( empty( $seo_data ) ) $seo_data = [];
		$meta_title = isset( $meta_arr['meta_title'] ) ? $meta_arr['meta_title'] : '';
		$meta_description = isset( $meta_arr['meta_description'] ) ? $meta_arr['meta_description'] : '';
		$meta_keywords = isset( $meta_arr['meta_keywords'] ) ? $meta_arr['meta_keywords'] : '';
				
		if( !empty( $seo_data ) && is_array( $seo_data ) ) {
			if( $title_process_stat ) $seo_data['title'] = sanitize_text_field( $meta_title );
			if( $desc_process_stat ) $seo_data['description'] = $meta_description;
			if( $keyword_process_stat ) {
				if( !empty( $keyphrases ) && isset( $keyphrases['focus'] ) ) {
					$keyphrases['focus']['keyphrase'] = $meta_keywords;
				}				
				$seo_data['keyphrases'] = json_encode( $keyphrases );
			}
		} else {
			$seo_data = [ 'title' => sanitize_text_field( $meta_arr['meta_title'] ), 'description' => $meta_description, 'keyphrases' => json_encode( $keyphrases ) ];
		}
		
		global $wpdb;
		
		$results = $wpdb->get_results( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}aioseo_posts WHERE post_id=". $id ) );
		if( !empty( $results ) ) {
			$wpdb->update( $wpdb->prefix.'aioseo_posts', $seo_data, array( 'post_id' => $id ) );
		} else {
			$seo_data['post_id'] = $id;
			$wpdb->insert( $wpdb->prefix.'aioseo_posts', $seo_data );
		}
		
		
		
	}
	
	public function update_slim_seo_plugin_data( $id, $meta_arr ) {
		
		require_once WPAUTO_SEO_DIR . "inc/support-seo/slim-seo.php";
		
		$seo_data = wpauto_seo_slim_seo()->get_seo_data();
		$title_process_stat = wpauto_seo_slim_seo()->get_title_status();
		$desc_process_stat = wpauto_seo_slim_seo()->get_desc_status();
		$keyword_process_stat = wpauto_seo_slim_seo()->get_keyword_status();		
		
		if( empty( $seo_data ) ) $seo_data = [];
		$meta_title = isset( $meta_arr['meta_title'] ) ? $meta_arr['meta_title'] : '';
		$meta_description = isset( $meta_arr['meta_description'] ) ? $meta_arr['meta_description'] : '';
		$meta_keywords = isset( $meta_arr['meta_keywords'] ) ? $meta_arr['meta_keywords'] : '';
		if( !empty( $seo_data ) && is_array( $seo_data ) ) {
			if( $title_process_stat ) $seo_data['title'] = $meta_title;
			if( $desc_process_stat ) $seo_data['description'] = $meta_description;
			if( $keyword_process_stat ) $seo_data['keywords'] = $meta_keywords;
		} else {
			$seo_data = [ 'title' => $meta_title, 'description' => $meta_description, 'keywords' => $meta_keywords ];
		}	
		
		update_post_meta( $id, 'slim_seo', $seo_data );
		
	}
		
	public function update_squirrly_seo_plugin_data( $id, $meta_arr ) {
		
		require_once WPAUTO_SEO_DIR . "inc/support-seo/squirrly-seo.php";
		
		$title_process_stat = wpauto_seo_squirrly_seo()->get_title_status();
		$desc_process_stat = wpauto_seo_squirrly_seo()->get_desc_status();
		$keyword_process_stat = wpauto_seo_squirrly_seo()->get_keyword_status();
		
		global $wpdb;		
	
		$seo_data = wpauto_seo_squirrly_seo()->get_seo_data();
		if( empty( $seo_data ) ) $seo_data = [];
		$meta_title = isset( $meta_arr['meta_title'] ) ? $meta_arr['meta_title'] : '';
		$meta_description = isset( $meta_arr['meta_description'] ) ? $meta_arr['meta_description'] : '';
		$meta_keywords = isset( $meta_arr['meta_keywords'] ) ? $meta_arr['meta_keywords'] : '';
		if( !empty( $seo_data ) && is_array( $seo_data ) ) {
			if( $title_process_stat ) $seo_data['title'] = $meta_title;
			if( $desc_process_stat ) $seo_data['description'] = $meta_description;
			if( $keyword_process_stat ) $seo_data['keywords'] = $meta_keywords;
		} else {
			$seo_data = [ 'title' => $meta_title, 'description' => $meta_description, 'keywords' => $meta_keywords ];
		}			
		
		$serialize_seo_data = maybe_serialize( $seo_data );
		$results = $wpdb->get_results( $wpdb->prepare( "SELECT ID FROM {$wpdb->prefix}qss WHERE url_hash='". md5($id) ."'" ) );
		if( !empty( $results ) ) {
			$wpdb->update( $wpdb->prefix.'qss', [ 'seo' => $serialize_seo_data ], [ 'url_hash' => md5($id) ] );
		} else {
			$wpdb->insert( $wpdb->prefix.'qss', [ 'blog_id' => get_current_blog_id(), 'URL' => get_the_permalink($id), 'seo' => $serialize_seo_data, 'url_hash' => md5($id) ] );
		}
		
	}
	
	public function save_plugins_meta( $id, $seo_plugin = '', $meta_arr = [] ) {
		
		$meta_arr = get_post_meta( $id, 'wpauto_seo_data', true );
		
		$empty_stat = true;
		if( !empty( $meta_arr ) ) {
			foreach( $meta_arr as $field => $value ) {
				if( $value ) $empty_stat = false;
			}
		}
						
		if( $seo_plugin && !$empty_stat ) {
			
			$meta_fields = WPAuto_SEO_Init::get_plugins_meta_fields();
			$plugin_fields = isset( $meta_fields[$seo_plugin] ) ? $meta_fields[$seo_plugin] : [];
			
			//foreach( $meta_fields as $key => $plugin_fields ) {
				// set title
				if( isset( $meta_arr['meta_title'] ) && !empty( $meta_arr['meta_title'] ) ) {
					if( isset( $plugin_fields['title'] ) && !empty( $plugin_fields['title'] ) ) {
						$post_title = get_the_title( $id );
						if( $post_title != $meta_arr['meta_title'] ) {
							
							$override_title = WPAuto_SEO_Init::get_option('override_meta_title');
							if( $override_title ) {
								update_post_meta( $id, $plugin_fields['title'], $meta_arr['meta_title'] );								
							} else {							
								$meta_title = get_post_meta( $id, $plugin_fields['title'], true );
								if( empty( $meta_title ) ) update_post_meta( $id, $plugin_fields['title'], $meta_arr['meta_title'] );
							}
							
						}
					}
				}
				
				// set keywords
				if( isset( $meta_arr['meta_keywords'] ) && !empty( $meta_arr['meta_keywords'] ) ) {
					if( isset( $plugin_fields['focus'] ) && !empty( $plugin_fields['focus'] ) ) {
						
						$override_title = WPAuto_SEO_Init::get_option('override_meta_keyword');
						if( $override_title ) {
							update_post_meta( $id, $plugin_fields['focus'], $meta_arr['meta_keywords'] );
						} else {							
							$meta_keywords = get_post_meta( $id, $plugin_fields['focus'], true );
							if( empty( $meta_keywords ) ) update_post_meta( $id, $plugin_fields['focus'], $meta_arr['meta_keywords'] );
						}
												
					}
				}
				
				// set description
				if( isset( $meta_arr['meta_description'] ) && !empty( $meta_arr['meta_description'] ) ) {
					if( isset( $plugin_fields['description'] ) && !empty( $plugin_fields['description'] ) ) {
						
						$override_title = WPAuto_SEO_Init::get_option('override_meta_description');
						if( $override_title ) {
							update_post_meta( $id, $plugin_fields['description'], $meta_arr['meta_description'] );
						} else {							
							$meta_description = get_post_meta( $id, $plugin_fields['focus'], true );
							if( empty( $meta_description ) ) update_post_meta( $id, $plugin_fields['description'], $meta_arr['meta_description'] );
						}
												
					}
				}
			//}
						
			// extra save data
			if( $seo_plugin == 'aoseo' ) {
				// update all in one seo table values
				$this->update_aoseo_plugins_data( $id, $meta_arr );
			} elseif( $seo_plugin == 'slim-seo' ) {
				$this->update_slim_seo_plugin_data( $id, $meta_arr );
			} elseif( $seo_plugin == 'squirrly-seo' ) {
				$this->update_squirrly_seo_plugin_data( $id, $meta_arr );
			}
		
		}
		
		
		if( isset( $meta_arr['meta_tags'] ) && !empty( $meta_arr['meta_tags'] ) ) {
			$post_type = get_post_type( $id );
			$override_tags = WPAuto_SEO_Init::get_option('override_meta_tags');			
			$tags = explode( ",", $meta_arr['meta_tags'] );

			if( !empty( $tags ) ) {
				if( $post_type == 'post' ) {				
					if( $override_tags ) {			
						$this->set_terms( $id, $tags, 'post_tag' );			
					} else {
						$this->check_n_set_terms( $id, $tags, 'post_tag' );	
					}					
				} elseif( $post_type == 'product' ) {					
					if( $override_tags ) {					
						$this->set_terms( $id, $tags, 'product_tag' );
					} else { 
						$this->check_n_set_terms( $id, $tags, 'product_tag' );						
					}
				}
			}
		}
		
		// save site data
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-data.php";
		$post_type = get_post_type( $id );
		wpauto_seo_site_data()->set_post_process_counts($post_type);
		
	}
	
	public function check_n_set_terms( $id, $tags, $taxonomy ) {
		$terms = get_the_terms( $id, $taxonomy );
		if( !is_wp_error( $terms ) ) {
			if( empty( $terms ) ) {
				$this->set_terms( $id, $tags, $taxonomy );
			}
		}
	}
	
	public function set_terms( $id, $tags, $taxonomy ) {
		$term_ids = [];
		foreach( $tags as $tag ) {
			$term = $this->check_n_create_term( $tag, $taxonomy ); 
			if( !empty( $term ) && !is_wp_error( $term ) && isset( $term['term_id'] ) ) $term_ids[] = absint( $term['term_id'] );
		}
		
		if( !empty( $term_ids ) ) {
			wp_set_post_terms( $id, $term_ids, $taxonomy );
		}
	}
	
	public function check_n_create_term( $term_name, $taxonomy ) {
		$term = term_exists( $term_name, $taxonomy );
		if ( $term !== 0 && $term !== null ) {
			return $term;
		} else {
			$term = wp_insert_term( $term_name, $taxonomy );
			return $term;
		}
	}
	
}

function wpauto_seo_save_meta() {
	return WPAuto_SEO_Save_Meta::instance();
}