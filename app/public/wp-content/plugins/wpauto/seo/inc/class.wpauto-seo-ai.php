<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_AI {

	public static $instance = null;
	
	public $wpautoseo_bulk = [];
			
	public function __construct() {}
	
	public function api_call( $ind_args, $bulk_args = [] ) {
		
		global $wp_version;
		
		$body_args = [];
		
		if( empty( $bulk_args ) ) {
			$type = isset( $ind_args['type'] ) ? $ind_args['type'] : '';
			$front = isset( $ind_args['front'] ) ? $ind_args['front'] : '';
			$n_tags = isset( $ind_args['n_tags'] ) ? $ind_args['n_tags'] : '';
			$n_keywords = isset( $ind_args['n_keywords'] ) ? $ind_args['n_keywords'] : '';
			$site_title = isset( $ind_args['site_title'] ) ? $ind_args['site_title'] : '';
			$need = isset( $ind_args['need'] ) ? $ind_args['need'] : '';
			$title = isset( $ind_args['title'] ) ? $ind_args['title'] : '';
			
			$body_args = [
				'type' => $type,
				'front' => $front,
				'n_tags' => $n_tags,
				'n_keywords' => $n_keywords,
				'site_title' => $site_title,
				'need' => $need,
				'title' => $title
			];
			
		} else {
			$body_args['bulk'] = $bulk_args;
		}
				
		// check translator
		$translator = WPAuto_SEO_Init::get_option('enable_ai_translator');
		$lang = WPAuto_SEO_Init::get_option('lang');
		if( $translator == 1 && $lang != 'en' ) {
			$body_args['language'] = $lang;
		}
		
		$title_length = WPAuto_SEO_Init::get_option('meta_title_char');
		$desc_length = WPAuto_SEO_Init::get_option('meta_desc_char');
		
		//$body_args['api_key'] = $api_key;
		//$body_args['gpt_model'] = $gpt_model;
		$body_args['title_length'] = $title_length;
		$body_args['desc_length'] = $desc_length;
		
		require_once WPAUTO_SEO_DIR . "inc/wpauto-seo-server-toi-733b.php";
		$response = wpautoseo_server_toi_733b()->wpautoseo_process_ai( $body_args );
		
		return $response;
		
	}
		
	public function remove_quotes( $str = '' ) {
		$str = ltrim( $str, '"' );
		$str = rtrim( $str, '"' );
		return $str;
	}
	
	public function keywords_to_array( $content ) {
		
		$titles_arr = [];
		if( str_starts_with( $content, '1. "' ) ) {
			$titles = explode( "\n", $content );
			$re = '/. "(.*)"/';
			foreach( $titles as $title ) {	
				preg_match($re, $title, $matches, PREG_OFFSET_CAPTURE, 0);
				if( !empty( $matches ) && is_array( $matches ) && isset( $matches[1][0] ) ) $titles_arr[] = strtolower( $this->remove_quotes( $matches[1][0] ) );
			}
		} elseif( str_starts_with( $content, '1. ' ) ) {
			$titles = explode( "\n", $content );
			$re = '/. (.*)/';
			foreach( $titles as $title ) {	
				preg_match($re, $title, $matches, PREG_OFFSET_CAPTURE, 0);
				if( !empty( $matches ) && is_array( $matches ) && isset( $matches[1][0] ) ) $titles_arr[] = strtolower( $this->remove_quotes( $matches[1][0] ) );
			}
		} elseif( strpos( $content, ',' ) ) {
			$titles = explode( ",", $content );
			$re = '/. (.*)/';
			foreach( $titles as $title ) {	
				preg_match($re, $title, $matches, PREG_OFFSET_CAPTURE, 0);
				if( !empty( $matches ) && is_array( $matches ) && isset( $matches[1][0] ) ) $titles_arr[] = strtolower( $this->remove_quotes( $matches[1][0] ) );
			}
		}
		
		$multi_words = !empty( $titles_arr ) ? $titles_arr : '';
		
		return $multi_words;
	}
	
	public function response_to_keyword( $content ) {
		$re = '/"(.*?)"/m';
		preg_match_all( $re, $content, $matches, PREG_SET_ORDER, 0 );
		if( !empty( $matches ) && is_array( $matches ) && isset( $matches[1] ) ) {
			$keyword_match = $matches[1];
			return isset( $keyword_match[1] ) ? rtrim( $keyword_match[1], "." ) : '';
		}
		return '';
	}
		
	public function save_meta_info( $id, $seo_plugin = '', $meta_arr = [] ) {
		
		// save plugins meta informations
		require_once WPAUTO_SEO_DIR . "inc/class.wpauto-seo-meta-save.php";
		wpauto_seo_save_meta()->save_plugins_meta( $id, $seo_plugin, $meta_arr );
		
	}
	
	public function check_override_title_stat( $id ) {
		
		$title_stat = 0;
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
			
		if( $seo_plugin == 'squirrly-seo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/squirrly-seo.php";
			// set seo data
			wpauto_seo_squirrly_seo()->check_seo_data( $id );
			// check title status
			$title_stat = wpauto_seo_squirrly_seo()->check_title_status( $id );
		} elseif( $seo_plugin == 'slim-seo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/slim-seo.php";
			// set seo data
			wpauto_seo_slim_seo()->check_seo_data( $id );
			// check title status
			$title_stat = wpauto_seo_slim_seo()->check_title_status( $id );
		} elseif( $seo_plugin == 'aoseo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/all-in-one-seo.php";
			// set seo data
			wpauto_seo_aio_seo()->check_seo_data( $id );
			// check title status
			$title_stat = wpauto_seo_aio_seo()->check_title_status( $id );
		} else {
			$meta_fields = WPAuto_SEO_Init::get_plugins_meta_fields();
			$title_key = isset( $meta_fields[$seo_plugin]['title'] ) ? $meta_fields[$seo_plugin]['title'] : '';
			if( $title_key ) {
				$meta_value = get_post_meta( $id, $title_key, true );
				$override_title = WPAuto_SEO_Init::get_option('override_meta_title');
				if( $override_title || ( isset( $meta_value ) && empty( $meta_value ) ) ) { 
					$title_stat = 1; 
				}
			}
		}
		
		return $title_stat;
		
	}
	
	public function check_override_desc_stat( $id ) {
		
		$desc_stat = 0;
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
			
		if( $seo_plugin == 'squirrly-seo' ) {			
			require_once WPAUTO_SEO_DIR . "inc/support-seo/squirrly-seo.php";
			// set seo data
			wpauto_seo_squirrly_seo()->check_seo_data( $id );			
			// check title status
			$desc_stat = wpauto_seo_squirrly_seo()->check_desc_status( $id );
		} elseif( $seo_plugin == 'slim-seo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/slim-seo.php";
			// set seo data
			wpauto_seo_slim_seo()->check_seo_data( $id );
			// check description status
			$desc_stat = wpauto_seo_slim_seo()->check_desc_status( $id );
		} elseif( $seo_plugin == 'aoseo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/all-in-one-seo.php";
			// set seo data
			wpauto_seo_aio_seo()->check_seo_data( $id );
			// check title status
			$desc_stat = wpauto_seo_aio_seo()->check_desc_status( $id );
		} else {
			$meta_fields = WPAuto_SEO_Init::get_plugins_meta_fields();
			$desc_key = isset( $meta_fields[$seo_plugin]['description'] ) ? $meta_fields[$seo_plugin]['description'] : '';
			if( $desc_key ) {
				$meta_value = get_post_meta( $id, $desc_key, true );
				$override_desc = WPAuto_SEO_Init::get_option('override_meta_description');
				if( $override_desc || ( isset( $meta_value ) && empty( $meta_value ) ) ) { 
					$desc_stat = 1; 
				}
			}
		}
		
		return $desc_stat;
		
	}
	
	public function check_override_keyword_stat( $id ) {
		
		$keyword_stat = 0;
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
			
		if( $seo_plugin == 'squirrly-seo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/squirrly-seo.php";
			// set seo data
			wpauto_seo_squirrly_seo()->check_seo_data( $id );			
			// check title status
			$keyword_stat = wpauto_seo_squirrly_seo()->check_keyword_status( $id );
		} elseif( $seo_plugin == 'slim-seo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/slim-seo.php";
			// set seo data
			wpauto_seo_slim_seo()->check_seo_data( $id );
			// check keyword status
			$keyword_stat = wpauto_seo_slim_seo()->check_keyword_status( $id );
		} elseif( $seo_plugin == 'aoseo' ) {
			require_once WPAUTO_SEO_DIR . "inc/support-seo/all-in-one-seo.php";
			// set seo data
			wpauto_seo_aio_seo()->check_seo_data( $id );
			// check title status
			$keyword_stat = wpauto_seo_aio_seo()->check_keyword_status( $id );
		} else {
			$meta_fields = WPAuto_SEO_Init::get_plugins_meta_fields();
			$focus_key = isset( $meta_fields[$seo_plugin]['focus'] ) ? $meta_fields[$seo_plugin]['focus'] : '';
			if( $focus_key ) {
				$meta_value = get_post_meta( $id, $focus_key, true );
				$override_keyword = WPAuto_SEO_Init::get_option('override_meta_keyword');
				if( $override_keyword || ( isset( $meta_value ) && empty( $meta_value ) ) ) { 
					$keyword_stat = 1; 
				}
			}
		}
		
		return $keyword_stat;
		
	}
	
	public function check_override_tags_stat( $id ) {
		$tags_stat = 0; 
		$post_type = get_post_type( $id );
		$override_tags = WPAuto_SEO_Init::get_option('override_meta_tags');			
		$terms = [];
		if( $post_type == 'post' ) {
			$terms = get_the_terms( $id, 'post_tag' );			
		} elseif( $post_type == 'product' ) {
			$terms = get_the_terms( $id, 'product_tag' );
		}
		if( $override_tags || empty( $terms ) ) { 
			$tags_stat = 1; 
		}
		
		return $tags_stat;
	}
	
	public function generate_individual_prompt( $id, $key = '', $direct = false, $bulk = false ) {
		
		$post_title = get_the_title($id);
		
		if( empty( $post_title ) ) return false;
		
		$response = [ 'status' => 'failed' ];
		$args = [
			'title' => $post_title
		];
						
		$result = [];
		if( $key == 'title' ) {
			$args['need'] = 'title';
			$post_type = get_post_type( $id );
			if( $post_type == 'post' ) {
				$args['type'] = 'post';
			} else if( $post_type == 'product' ) {
				$args['type'] = 'product';
			} else {
				$front_page_id = get_option('page_on_front');
				$site_title = get_bloginfo( 'name' );
				$args['site_title'] = $site_title;
				if( $front_page_id == $id ) {
					$args['front'] = 1;					
				}				
				$args['type'] = 'page';
			}
						
			// new code
			$override_title = $this->check_override_title_stat( $id );		
			
			if( $override_title ) {
				if( $bulk ) {
					$this->wpautoseo_bulk['title'] = $args;
				} else {
					$result = $this->api_call($args);
				}
			} else {
				$response['status'] = 'failed';
				$response['filled'] = true;
				$response['error'] = esc_html__( 'Overwrite failed. Due to "Overwrite SEO Meta Title" option is disabled.', 'wpauto' );
			}
						
		} elseif( $key == 'description' ) {
			$args['need'] = 'description';
			
			$override_desc = $this->check_override_desc_stat( $id );
			
			if( $override_desc ) {
				if( $bulk ) {
					$this->wpautoseo_bulk['description'] = $args;
				} else {
					$result = $this->api_call($args);
				}
			} else {
				$response['status'] = 'failed';
				$response['filled'] = true;
				$response['error'] = esc_html__( 'Overwrite failed. Due to "Overwrite SEO Meta Description" option is disabled.', 'wpauto' );
			}			
			
		} elseif( $key == 'keyword' ) {
			$option_keywords_limit = WPAuto_SEO_Init::get_option('n_keywords');
			$n_keywords = $option_keywords_limit && $option_keywords_limit != 0 ? $option_keywords_limit : 1;
			$args['need'] = 'keyword';
			$args['n_keywords'] = absint( $n_keywords );
			
			$options = WPAuto_SEO_Init::$wpauto_seo_options;
			$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
			if( $seo_plugin == 'seoframework' ) {
				$response['status'] = 'failed';
				$response['filled'] = true;
				$plugin_names = WPAuto_SEO_Init::get_supported_plugins();
				$response['error'] = sprintf( 
					/* translators: %s is the SEO plugin name */
					__( 'Focus keyword option not available for %s', 'wpauto' ), 
					esc_html( $plugin_names['seoframework'] ) 
				);
			} else {
			
				$override_keyword = $this->check_override_keyword_stat( $id );
				
				if( $override_keyword ) {
					if( $bulk ) {
						$this->wpautoseo_bulk['keyword'] = $args;
					} else {
						$result = $this->api_call($args);
					}
				} else {
					$response['status'] = 'failed';
					$response['filled'] = true;
					$response['error'] = esc_html__( 'Overwrite failed. Due to "Overwrite SEO Meta Keyword" option is disabled.', 'wpauto' );
				}
				
			}
			
		} elseif( $key == 'tags' ) {
			
			$override_tags = $this->check_override_tags_stat( $id );
			
			if( $override_tags ) {
				$option_tags_limit = WPAuto_SEO_Init::get_option('n_tags');
				$n_tags = $option_tags_limit && $option_tags_limit != 0 ? $option_tags_limit : 5;
				$args['need'] = 'tags';
				$args['n_tags'] = absint( $n_tags );
				if( $bulk ) {
					$this->wpautoseo_bulk['tags'] = $args;
				} else {					
					$result = $this->api_call($args);
				}
			} else {
				$response['status'] = 'failed';
				$response['filled'] = true;
				$response['error'] = esc_html__( 'Overwrite failed. Due to "Overwrite SEO Meta Tags" option is disabled.', 'wpauto' );
			}	
			
		}
		
		// only works for single call
		if( !$bulk ) {				
		
			if( isset( $result['error'] ) ) {
				$response['status'] = 'failed';
				$response['error'] = $result['error'];
			} else {				
				
				if( isset( $result['ai'] ) ) {
					$response['status'] = 'success';
					$response['msg'] = sprintf( 
						/* translators: %s is the Meta key name */
						__( ' Meta %s information successfully added.', 'wpauto' ), 
						esc_html( ucfirst( str_replace( "_", " ", $key ) ) ) 
					);
					foreach( $result['ai'] as $key => $content ) {
						$this->arrange_meta_value( $id, $key, $content );
					}
				} else {
					if( !is_array( $result ) ) {
						$response['error'] = $result;
					}
				}
				
			}		
		
			return $response;
		
		}
		
	}
	
	public function arrange_meta_value( $id, $key, $content = '' ) {
		
		
		if( empty( $content ) ) return;
		$saved_seo_dat = get_post_meta( $id, 'wpauto_seo_data', true );
		if( $key == 'title' || $key == 'description' || $key == 'keyword' ) {
			$content = $this->remove_quotes( $content );
		} elseif( $key == 'tags' ) {			
			$meta_tags = $this->keywords_to_array( $content );
			if( !empty( $meta_tags ) && is_array( $meta_tags ) ) {
				$meta_tags = implode( ",", $meta_tags );
			} else {
				$meta_tags = isset( $saved_seo_dat['meta_tags'] ) ? $saved_seo_dat['meta_tags'] : '';
			}
			$content = $meta_tags;				
		}
							
		$meta_arr = []; $meta_key = '';
		
		if( $key == 'title' ) {
			$meta_arr['meta_title'] = $content; $meta_key = 'meta_title';
		} elseif( $key == 'description' ) {
			$meta_arr['meta_description'] = $content; $meta_key = 'meta_description';
		} elseif( $key == 'keyword' ) {
			$meta_arr['meta_keywords'] = $content; $meta_key = 'meta_keywords';
		} elseif( $key == 'tags' ) { 
			$meta_arr['meta_tags'] = $content; $meta_key = 'meta_tags';		
		}
				
		//pre save		
		if( !empty( $saved_seo_dat ) && is_array( $saved_seo_dat ) ) {
			$saved_seo_dat[$meta_key] = $meta_arr[$meta_key];
			update_post_meta( $id, 'wpauto_seo_data', $saved_seo_dat );
			$meta_arr = get_post_meta( $id, 'wpauto_seo_data', true );					
		} else {
			update_post_meta( $id, 'wpauto_seo_data', $meta_arr );
		}
		
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
		// save meta informations to seo
				
		$this->save_meta_info( $id, $seo_plugin, $meta_arr );
		
	}
		
	public function generate_with_ai( $id ) {
		
		$response = [ 'status' => 'failed' ];
				
		$options = WPAuto_SEO_Init::$wpauto_seo_options;
		$seo_plugin = isset( $options['plugin_name'] ) ? $options['plugin_name'] : '';
		$meta_arr = [];
		
		if( !empty( $seo_plugin ) ) {
			
			$ai_err = false;
			
			$title_stat = $desc_stat = $keyword_stat = $tags_stat = false;
			$post_type = get_post_type( $id );
			$post_meta_items = WPAuto_SEO_Init::get_option('enabled_'. $post_type .'_meta');
			
			// Step 1
			if( !empty( $post_meta_items ) && in_array( 'title', $post_meta_items ) ) {
				$this->generate_individual_prompt( $id, 'title', false, true );
			}
			
			// Step 2
			if( !empty( $post_meta_items ) && in_array( 'desc', $post_meta_items ) ) {
				$this->generate_individual_prompt( $id, 'description', false, true );
			}
			
			// Step 3
			if( !empty( $post_meta_items ) && in_array( 'keyword', $post_meta_items ) ) {
				$this->generate_individual_prompt( $id, 'keyword', false, true );
			}
			
			// Step 4
			if( !empty( $post_meta_items ) && in_array( 'tags', $post_meta_items ) ) {
				$this->generate_individual_prompt( $id, 'tags', false, true );
			}
			
			if( !empty( $this->wpautoseo_bulk ) ) {
				$response = $this->api_call( [], $this->wpautoseo_bulk );
				if( isset( $response['ai'] ) ) {
					$response['status'] = 'success';
					$response['msg'] = esc_html__( 'Meta information successfully added.', 'wpauto' );
					foreach( $response['ai'] as $key => $content ) {
						$this->arrange_meta_value( $id, $key, $content );
					}
				}
			} else {
				$response['status'] = 'failed';
				$response['filled'] = true;
				$response['error'] = esc_html__( 'All informations already exists. Please check "Overwrite SEO Meta" Options in Settings.', 'wpauto' );
			}				
						
		}
		
		if( isset( $response['error'] ) && !empty( $response['error'] ) ) {
			$response['status'] = 'failed';
		}
		
		return $response;
	
	}
		
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
}

function wpauto_seo_ai() {
	return WPAuto_SEO_AI::instance();
}