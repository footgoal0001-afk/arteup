<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_SEO_Server_TOI_733b {

	public static $instance = null;
	
	public $wpauto_options = '';
	
	public $seo_options = '';
	
	public function __construct() {
		
		// global options
		$this->wpauto_options = WPAuto_Init::$wpauto_options;
		
		// seo options
		$this->seo_options = WPAuto_SEO_Init::$wpauto_seo_options;
		
	}
	
	public function get_ai_label( $ai = 'gpt' ) {
		
		switch( $ai ) {
			case "openrouter":
				return esc_html__( 'OpenRouter', 'wpauto' );
			break;
			default:
				return esc_html__( 'OpenAI GPT', 'wpauto' );
			break;			
		}			
		
	}
	
	public function get_ai_type() {
		
		$seo_options = $this->seo_options;
		
		$ai_type = isset( $seo_options['ai_type'] ) ? $seo_options['ai_type'] : 'gpt';
		
		return $ai_type;
		
	}
	
	public function get_api_key( $type = 'gpt' ) {
		
		$api_key = ''; $wpauto_options = $this->wpauto_options;
		
		if( $type == 'gpt' ) {
			$api_key = isset( $wpauto_options['openai_api'] ) ? $wpauto_options['openai_api'] : '';
		} elseif( $type == 'openrouter' ) {
			$api_key = isset( $wpauto_options['openrouter_api'] ) ? $wpauto_options['openrouter_api'] : '';
		}
		
		return $api_key;
		
	}
		
	public function get_ai_global_model( $type = 'gpt' ) {		
		
		$global_model = ''; $wpauto_options = $this->wpauto_options;
		
		if( $type == 'gpt' ) {
			$global_model = isset( $wpauto_options['openai_model'] ) ? $wpauto_options['openai_model'] : 'gpt-4o-mini';
		} elseif( $type == 'openrouter' ) {
			$global_model = isset( $wpauto_options['openrouter_model'] ) ? $wpauto_options['openrouter_model'] : 'qwen/qwen-vl-plus:free';
		}
		
		return $global_model;
		
	}
	
	public function get_ai_model( $type = 'gpt' ) {
		
		$model = ''; $seo_options = $this->seo_options;
		
		$global_model = $this->get_ai_global_model( $type ); 
		
		if( $type == 'gpt' ) {
			$model = isset( $seo_options['gpt_model'] ) && $seo_options['gpt_model'] ? $seo_options['gpt_model'] : $global_model;
		} elseif( $type == 'openrouter' ) {
			$model = isset( $seo_options['openrouter_model'] ) && $seo_options['openrouter_model'] ? $seo_options['openrouter_model'] : $global_model;
		}

		return $model;
		
	}
	
	public function get_api_url( $type = 'gpt' ) {		
		
		$api_url = ''; $seo_options = $this->seo_options;
		
		if( $type == 'gpt' ) {
			$api_url = 'https://api.openai.com/v1/chat/completions';
		} elseif( $type == 'openrouter' ) {
			$api_url = 'https://openrouter.ai/api/v1/chat/completions';
		}
		
		return $api_url;
		
	}
		
	public function wpautoseo_process_ai( $request ) {
		
		$response_arr = []; $success_res = [];
		
		$ai_type = $this->get_ai_type(); 
		$api_key = $this->get_api_key( $ai_type );				
		if( empty( trim( $api_key ) ) ) {
			return [ 'error' => sprintf( 
				/* translators: %s is AI Type */
				__( '%s AI API key is missing..', 'wpauto' ), 
				$this->get_ai_label( $ai_type ) 
			) ];
		}
		
		$bulk = isset( $request['bulk'] ) ? $request['bulk'] : [];
		$trans_language = isset( $request['language'] ) ? esc_attr( $request['language'] ) : '';
		
		$indv_args = [];
		
		if( empty( $bulk ) ) {
			
			$need = isset( $request['need'] ) ? esc_attr( $request['need'] ) : 'title';
			$indv_args[$need]['need'] = $need;
			$indv_args[$need]['type'] = isset( $request['type'] ) ? esc_attr( $request['type'] ) : '';
			$indv_args[$need]['title'] = isset( $request['title'] ) ? esc_attr( $request['title'] ) : '';
			$indv_args[$need]['site_title'] = isset( $request['site_title'] ) ? esc_attr( $request['site_title'] ) : '';
			$indv_args[$need]['front'] = isset( $request['front'] ) && $request['front'] == 1 ? true : false;
			$indv_args[$need]['n_keywords'] = isset( $request['n_keywords'] ) ? esc_attr( $request['n_keywords'] ) : '1';
			$indv_args[$need]['n_tags'] = isset( $request['n_tags'] ) ? esc_attr( $request['n_tags'] ) : '2';
						
		} else {
			
			$indv_args = $bulk;
			
		}
		
		$title_length = isset( $request['title_length'] ) && is_numeric( $request['title_length'] ) ? $request['title_length'] : '50';
		$desc_length = isset( $request['desc_length'] ) && is_numeric( $request['desc_length'] ) ? $request['desc_length'] : '145';
		
		if( !empty( $indv_args ) && is_array( $indv_args ) ) {
			
			foreach( $indv_args as $key => $ai_args ) {
				
				$title = isset( $ai_args['title'] ) ? $ai_args['title'] : '';
				if( $key == 'title' ) {					
					$type = isset( $ai_args['type'] ) ? $ai_args['type'] : '';
					$site_title = isset( $ai_args['site_title'] ) ? $ai_args['site_title'] : '';
					$is_front = isset( $ai_args['front'] ) && $ai_args['front'] == 1 ? true : false;
					if( $type == 'post' ) {
						$prompt = 'write a '. absint( $title_length ) .' characters of meta title for post title '. sanitize_text_field( $title );
					} elseif( $type == 'product' ) {
						$prompt = 'write a '. absint( $title_length ) .' characters of meta title for product title '. sanitize_text_field( $title );
					} elseif( $type == 'page' ) {
						if( $is_front ) {
							$prompt = 'write a '. absint( $title_length ) .' characters of meta title for '. sanitize_text_field( $site_title );
						} else {
							$prompt = 'write a '. absint( $title_length ) .' characters of meta title for page title '. sanitize_text_field( $title ) .' - '. sanitize_text_field( $site_title );
						}
					}
				} elseif( $key == 'description' ) {
					$prompt = 'write a '. absint( $desc_length ) .' characters of meta description(characters should not exists more than '. absint( $desc_length ) .' characters) for the title '. sanitize_text_field( $title );
				} elseif( $key == 'keyword' ) {
					$n_keywords = isset( $ai_args['n_keywords'] ) ? esc_attr( $ai_args['n_keywords'] ) : '';
					$prompt = 'generate '. absint( $n_keywords ) .' focus keywords for the title "'. sanitize_text_field( $title ) .'" and keywords should separated by comma';
				} elseif( $key == 'tags' ) {
					$n_tags = isset( $ai_args['n_tags'] ) ? esc_attr( $ai_args['n_tags'] ) : '';
					$prompt = 'generate '. absint( $n_tags ) .' number of tags for the title "'. sanitize_text_field( $title ) .'" and return only the tags, comma-separated, with no additional text or explanation.';
				}
				
				if( !empty( $trans_language ) && $trans_language != 'en' ) {
					if( !empty( $prompt ) ) $prompt = $prompt .' (language code '. esc_attr( $trans_language ) .')';
				}
												
				// make api call
				//$gpt_model = isset( $request['gpt_model'] ) ? $request['gpt_model'] : 'gpt-3.5-turbo';
				$ai_params = [
					//'api_key' => $api_key,
					//'gpt_model' => $gpt_model,
					'prompt' => $prompt
				];
				
				$response = $this->wpautoseo_generate_ai( $ai_params );
				
				if( isset( $response['error'] ) ) {
					$response_arr['error'] = 'Error while generating '. ucfirst( $key ) .". ". $response['error'];
				} else {
					$success_res[$key] = isset( $response['response'] ) ? $response['response'] : '';
				}
				
			}
			
			$response_arr['ai'] = $success_res;
			
		}
		
		return $response_arr;
		
	}
	
	public function wpautoseo_generate_ai( $ai_params ) {
		
		$ai_type = $this->get_ai_type(); 
		$api_key = $this->get_api_key( $ai_type );
				
		if( empty( trim( $api_key ) ) ) {
			return [ 'error' => sprintf( 
				/* translators: %s is AI Type */
				__( '%s AI API key is missing..', 'wpauto' ), 
				$this->get_ai_label( $ai_type ) 
			) ];
		}
		
		$ai_model = $this->get_ai_model( $ai_type );
		$api_url = $this->get_api_url( $ai_type );
		
		$prompt = $ai_params['prompt'];
		
		
		$wpautoseo_args = [];
		$wpautoseo_args['model'] = $ai_model;
		$wpautoseo_args['messages'] = array( array( "role" => "user", "content" => addslashes( $prompt ) ) );
	
		$openwpautoseo_json_args = json_encode( $wpautoseo_args );
		
		$args = array(
			'method'	=> 'POST',
			'timeout'	=> 600,
			'sslverify'	=> false,
			'headers'	=> array( 
				'Authorization' => 'Bearer '. esc_attr( $api_key ),
				'Content-Type' => 'application/json'
			),
			'body'		=> $openwpautoseo_json_args,
		);
		$response = wp_remote_post( $api_url, $args	);			
		$server_output = json_decode( wp_remote_retrieve_body( $response ), true );
		$result = [];
		if( isset( $server_output['error'] ) ) {
			$result['error'] = 'WP WPAuto SEO AI error: '. ( isset( $server_output['error']['message'] ) ? $server_output['error']['message'] : esc_html__( '!Try after sometime..', 'wpauto' ) );
		} else {
			if( isset( $server_output['choices'] ) ) {
				$choices = $server_output['choices'];
				if( !empty( $choices ) && isset( $choices[0] ) ) {
					$choices_arr = $choices[0];
					if( !empty( $choices_arr ) && isset( $choices_arr['message'] ) ) {
						$content_arr = $choices_arr['message'];
						if( !empty( $content_arr ) && is_array( $content_arr ) && isset( $content_arr['content'] ) ) {
							$result['response'] = $content_arr['content'];								
						}
					}
				}
			} else {
				$result['error'] = '!Try after sometime..';
			}
		}
				
		return $result;
		
	}
		
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
} 

function wpautoseo_server_toi_733b() {
	return WPAuto_SEO_Server_TOI_733b::instance();
}
