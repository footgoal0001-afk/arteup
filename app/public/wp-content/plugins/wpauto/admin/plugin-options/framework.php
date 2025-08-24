<?php 

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class WPAuto_Options {
	
	private static $_instance = null;
	
	public static $opt_name;
	
	public static $tab_list = '';
	
	public static $tab_content = '';
	
	public static $parent_tab_count = 1;
	
	public static $tab_count = 1;
	
	public static $wpauto_options = array();
	
	public function __construct() {}
		
	public static function wp_as_set_section( $settings ){
		$tab_item_class = ''; //self::$parent_tab_count <= 1 ? ' active' : '';
		self::$tab_list .= '<li class="tablinks'. esc_attr( $tab_item_class ) .'" data-id="'. esc_attr( $settings['id'] ) .'"><span class="tab-title">'. esc_html( $settings['title'] ) .'</span>';
		self::$tab_list .= '<ul class="tablinks-sub-list">';
		self::$parent_tab_count++;
	}
	
	public static function wp_as_set_sub_section( $settings ){
		$tab_item_class = ''; //self::$tab_count <= 1 ? ' active' : '';
		self::$tab_list .= '<li class="tablinks'. esc_attr( $tab_item_class ) .'" data-id="'. esc_attr( $settings['id'] ) .'">';
		self::$tab_list .= '<span class="tab-title">';
		if( isset( $settings['icon_class'] ) && !empty( $settings['icon_class'] ) ) self::$tab_list .= '<i class="'. esc_attr( $settings['icon_class'] ) .'"></i>';
		self::$tab_list .= esc_html( $settings['title'] ) . '</span>';
		if( $settings['id'] == 'wpauto-pro' ) self::$tab_list .= '<span class="wpauto-pro-tag">Pro</span>';
		self::$tab_list .= '</li>';
		$tab_class = ' tab-hide'; //self::$tab_count != 1 ? ' tab-hide' : '';
		self::$tab_content .= '<div id="'. esc_attr( $settings['id'] ) .'" class="tabcontent'. esc_attr( $tab_class ) .'">'. self::wp_as_set_field( $settings['id'], $settings['fields'] ) .'</div>';
		self::$tab_count++;
	}
	
	public static function wp_as_set_end_section( $settings ){
		self::$tab_list .= '</ul></li>';
	}
	
	public static function wp_as_set_field( $id = '', $fields = array() ){
	
		$wpauto_options = self::$wpauto_options;
	
		$field_element = '';
		$field_title = '';
		$field_out = '';
		foreach( $fields as $config ){
		
			$description = isset( $config['desc'] ) ? $config['desc'] : '';
			ob_start();
			switch( $config['type'] ){
				case "label":
					self::wp_as_label_field( $config );
				break;
				case "text":
					self::wp_as_text_field( $config );
				break;
				case "range":
					self::wp_as_range_field( $config );
				break;
				case "hidden":
					self::wp_as_hidden_field( $config );
				break;
				case "multi_text":
					self::wp_as_multi_text_field( $config );
				break;
				case "multi_link_text":
					self::wp_as_multi_link_text_field( $config );
				break;
				case "key_value":
					self::wp_as_key_value_field( $config );
				break;
				case "visual":
					self::wp_as_visual_selction_field( $config );
				break;
				case "number":
					self::wp_as_number_field( $config );
				break;
				case "textarea":
					self::wp_as_textarea_field( $config );
				break;
				case "checkbox":
					self::wp_as_checkbox_field( $config );
				break;
				case "toggle":
					self::wp_as_toggle_switch_field( $config );
				break;				
				case "html":
					self::wp_as_html_field( $config );
				break;
				case "editor":
					self::wp_as_editor_field( $config );
				break;
				case "select":
					self::wp_as_select_field( $config );
				break;
				case "translator":
					self::wp_as_translator_field( $config );
				break;
				case "color":
					self::wp_as_color_field( $config );
				break;	
				case "image":
					self::wp_as_image_field( $config );
				break;
				case "multicheck":
					self::wp_as_multi_check_field( $config );
				break;
				case "radioimage":
					self::wp_as_radio_image_field( $config );
				break;
				case "search":
					self::wp_as_search_field( $config );
				break;
				case "dd":
					self::wp_as_drag_drop_field( $config );
				break;
				case "date":
					self::wp_as_date_field( $config );
				break;
				case "time":
					self::wp_as_time_field( $config );
				break;
				case "cron_time":
					self::wp_as_cron_time_field( $config );
				break;
				case "pro":
					self::wp_as_pro_field( $config );
				break;
			}
			$field_out .= ob_get_clean();
			
		}
	
		return $field_out;
	}
	
	public static function wp_as_pro_field( $config ){ 		
	?>
		<div class="wpauto-pro-content">
			<div class="wpauto-pro-alert">
				WPAuto Pro - Create Content Like a Pro!	
			</div>
		</div>
	<?php
	}
	
	public static function wp_as_label_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		$html_tag = isset( $config['html_tag'] ) && !empty( $config['html_tag'] ) ? $config['html_tag'] : 'label';
		$custom_img = isset( $config['custom_img'] ) ? $config['custom_img'] : '';
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] ) ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$seperator = isset( $config['seperator'] ) ? $config['seperator'] : '';
		
	?>
		<div class="wpauto-control label-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( !empty( $seperator ) && ( $seperator == 'before' || $seperator == 'both' ) ): ?><span class="field-seperator seperator-before"></span><?php endif; ?>
			<?php if( !empty( $custom_img ) ) : ?>
				<img src="<?php echo esc_url( $custom_img ); ?>" alt="<?php echo esc_attr( $config['title'] ); ?>" class="label-img"/>
			<?php endif; ?>
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><<?php echo esc_attr( $html_tag ); ?> class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></<?php echo esc_attr( $html_tag ); ?>><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span><?php endif; ?>
			<?php if( isset( $config['alert'] ) && !empty( $config['alert'] ) ): ?><div class="description-alert"><span><?php echo wp_kses_post( $config['alert'] ); ?></span><i class="aip-document"></i></div><?php endif; ?>
			<?php if( !empty( $seperator ) && ( $seperator == 'after' || $seperator == 'both' ) ): ?><span class="field-seperator seperator-after"></span><?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_search_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$placeholder = isset( $config['placeholder'] ) && !empty( $config['placeholder'] ) ? $config['placeholder'] : esc_html__( 'Search new keyword...', 'wpauto' );
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>
			
			<input type="text" autocomplete="off" class="wpauto-customizer-text-field wpauto-key-search" onfocus="if (this.value == '<?php echo esc_attr( $placeholder ); ?>') {this.value = '';}" value="<?php echo esc_attr( $placeholder ); ?>" onblur="if (this.value == '') {this.value = '<?php echo esc_attr( $placeholder ); ?>';}" />
			<div class="wpauto-key-results-wrap">
				<textarea class="wpauto-customizer-textarea-field wpauto-key-results" placeholder="<?php esc_html_e( 'Bulk keyword box', 'wpauto' ); ?>" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_textarea( $saved_val ); ?></textarea>
				<span class="wpauto-keywords-all-desc"><?php esc_html_e( 'All Keywords', 'wpauto' ); ?></span>
			</div>
			
		</div>
	<?php
	}
	
	public static function wp_as_visual_selction_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$multi = isset( $config['multi'] ) && $config['multi'] == true ? true : false;
		
		$saved_val = [];
		if( $multi ) {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = is_array( $wpauto_options[$field_id] ) ? $wpauto_options[$field_id] : [ "" ];
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : [ "" ];
			}
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		
		$add_more_text = isset( $config['add_more_text'] ) ? $config['add_more_text'] : esc_html__( 'Add more', 'wpauto' );
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
		$field_id = $multi ? 'wpauto_options['. esc_attr( $field_id ) .'][]' : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$n = 0;
				
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			
			<?php if( $multi ) : ?>
			
				<div class="wpauto-mutli-vs-wrap">
				<?php foreach( $saved_val as $sv ) {  ?>
					<div class="wpauto-visual-selection">
						<input type="text" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $sv ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
						<button class="wpauto-visual-trigger"><span class="dashicons dashicons-welcome-view-site"></span></button>
						<?php if( $n ) { ?>
						<span class="wpauto-vsmt-remove"><i class="dashicons dashicons-no-alt"></i></span>
						<?php } ?>
					</div>
					<?php $n++; } ?>
				</div>
				
				<span class="wpauto-add-mvs-one-more-field"><?php echo wp_kses_post( $add_more_text ); ?></span>
				
			<?php else : ?>
			
				<div class="wpauto-visual-selection">
					<input type="text" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $saved_val ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
					<button class="wpauto-visual-trigger"><span class="dashicons dashicons-welcome-view-site"></span></button>
				</div>
			
			<?php endif; ?>
							
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_text_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) && is_array( $wpauto_options[$field_id] ) ){
				$saved_val = !empty( $wpauto_options[$field_id] ) ? stripslashes( $wpauto_options[$field_id][0] ) : '';
			} elseif( isset( $wpauto_options[$field_id] ) ) {
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			} else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>
			
			<input type="text" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $saved_val ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_date_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			<input type="text" class="wpauto-customizer-date-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $saved_val ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_cron_time_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = $wpauto_options[$field_id];
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] ) ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$shour = isset( $saved_val['shour'] ) ? $saved_val['shour'] : '1';
		$sseconds = isset( $saved_val['sseconds'] ) ? $saved_val['sseconds'] : '00';
		$sampm = isset( $saved_val['sampm'] ) ? $saved_val['sampm'] : 'am';
		$ehour = isset( $saved_val['ehour'] ) ? $saved_val['ehour'] : '1';
		$eseconds = isset( $saved_val['eseconds'] ) ? $saved_val['eseconds'] : '00';
		$eampm = isset( $saved_val['eampm'] ) ? $saved_val['eampm'] : 'am';
		
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			<div class="wpauto-time-field-wrap">
				<div class="wpauto-time-field">
					<label class="customize-control-sublabel"><?php esc_html_e( 'Starting post time:', 'wpauto' ); ?></label>
					<select name="<?php echo esc_attr( $field_id ); ?>[shour]" value="<?php echo absint( $shour ); ?>">
					<?php for( $i = 1; $i <= 12; $i++ ) { ?>
						<option <?php selected( $shour, $i ); ?>><?php echo esc_html( $i ); ?></option>
					<?php }	?>
					</select>					
					<select name="<?php echo esc_attr( $field_id ); ?>[sseconds]" value="<?php echo absint( $sseconds ); ?>">
					<?php for( $i = 0; $i <= 59; $i++ ) { ?>
						<option <?php selected( $sseconds, esc_attr( $i ) ); ?>><?php echo sprintf( "%02d", esc_html( $i ) ); ?></option>
					<?php }	?>
					</select>
					<select name="<?php echo esc_attr( $field_id ); ?>[sampm]" value="<?php echo absint( $sampm ); ?>">
						<option <?php selected( $sampm, 'am' ); ?>>am</option>
						<option <?php selected( $sampm, 'pm' ); ?>>pm</option>
					</select>
				</div>
				<div class="wpauto-time-field">
					<label class="customize-control-sublabel"><?php esc_html_e( 'Ending post time:', 'wpauto' ); ?></label>
					<select name="<?php echo esc_attr( $field_id ); ?>[ehour]" value="<?php echo absint( $ehour ); ?>">
					<?php for( $i = 1; $i <= 12; $i++ ) { ?>
						<option <?php selected( $ehour, esc_attr( $i ) ); ?>><?php echo esc_html( $i ); ?></option>
					<?php }	?>
					</select>
					<select name="<?php echo esc_attr( $field_id ); ?>[eseconds]" value="<?php echo absint( $eseconds ); ?>">
					<?php for( $i = 0; $i <= 59; $i++ ) { ?>
						<option <?php selected( $eseconds, esc_attr( $i ) ); ?>><?php echo sprintf( "%02d", esc_html( $i ) ); ?></option>
					<?php }	?>
					</select>
					<select name="<?php echo esc_attr( $field_id ); ?>[eampm]" value="<?php echo absint( $eampm ); ?>">
						<option <?php selected( $eampm, 'am' ); ?>>am</option>
						<option <?php selected( $eampm, 'pm' ); ?>>pm</option>
					</select>
				</div>
			</div>
			
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_time_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = $wpauto_options[$field_id];
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] ) ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$hour = isset( $saved_val['hour'] ) ? $saved_val['hour'] : '2';
		$seconds = isset( $saved_val['seconds'] ) ? $saved_val['seconds'] : '00';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			<div class="wpauto-time-field-wrap">
				<div class="wpauto-time-field">
					<label class="customize-control-sublabel"><?php esc_html_e( 'Choose custom hours:minutes', 'wpauto' ); ?></label>
					<select name="<?php echo esc_attr( $field_id ); ?>[hour]" value="<?php echo absint( $hour ); ?>">
					<?php for( $i = 0; $i <= 12; $i++ ) { ?>
						<option <?php selected( $hour, esc_attr( $i ) ); ?>><?php echo esc_html( $i ); ?></option>
					<?php }	?>
					</select>					
					<select name="<?php echo esc_attr( $field_id ); ?>[seconds]" value="<?php echo absint( $seconds ); ?>">
					<?php for( $i = 0; $i <= 59; $i++ ) { ?>
						<option <?php selected( $seconds, esc_attr( $i ) ); ?>><?php echo sprintf( "%02d", esc_html( $i ) ); ?></option>
					<?php }	?>
					</select>
				</div>
			</div>
			
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_range_field( $config ) {
		
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$separator_text = isset( $config['separator_text'] ) ? $config['separator_text'] : '';
		
		$saved_val = [ 'from' => '', 'to' => '' ];
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = $wpauto_options[$field_id];
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : [ 'from' => '', 'to' => '' ];
			}
		}
		
		$input_type = isset( $config['input_type'] ) ? $config['input_type'] : 'text';
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			<div class="wpauto-range-wrap">
				<input type="<?php echo esc_attr( $input_type ); ?>" class="wpauto-customizer-range-from" name="<?php echo esc_attr( $field_id ); ?>[from]" value="<?php echo esc_attr( $saved_val['from'] ); ?>">
				<?php if( $separator_text ) : ?><span class="wpauto-range-separator"><?php echo esc_html( $separator_text ); ?></span><?php endif; ?>
				<input type="<?php echo esc_attr( $input_type ); ?>" class="wpauto-customizer-range-to" name="<?php echo esc_attr( $field_id ); ?>[to]" value="<?php echo esc_attr( $saved_val['to'] ); ?>" >
			</div>
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
		
	}
	
	public static function wp_as_hidden_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = stripslashes( $wpauto_options[$field_id] );
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = ' wpauto-hidden-control';
		$required_class .= isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $config['id'] ); ?>" data-field-type="hidden">
			<input type="hidden" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $saved_val ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
		</div>
	<?php
	}
	
	public static function wp_as_key_value_field( $config ){
		
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$add_more_text = isset( $config['add_more_text'] ) ? $config['add_more_text'] : esc_html__( 'Add more', 'wpauto' );
		
		$saved_val = [[ 'key' => '', 'value' => '' ]];
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : [[ 'key' => '', 'value' => '' ]];
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$n = 0;
		$field_id = 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$t_saved = $saved_val;
		if( !empty( $saved_val ) ) {
			$i = 0;
			foreach( $saved_val as $sv ) {
				$t_saved[$i++] = $sv;
			}
		}
		
		$shortcodes = isset( $config['shortcodes'] ) ? wp_kses_post( $config['shortcodes'] ) : false;
				
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			
			<div class="wpauto-key-value-wrap">
			<?php foreach( $t_saved as $sv ) { ?>
				<div class="wpauto-key-value-item">
					<div class="wpauto-key-value-item-inner">
						<span><?php esc_html_e( 'Meta Key', 'wpauto' ); ?></span>
						<input type="text" class="wpauto-customizer-text-field wpauto-link-text-0" name="<?php echo esc_attr( $field_id ); ?>[<?php echo absint( $n ); ?>][key]" value="<?php echo esc_attr( $t_saved[$n]['key'] ); ?>" >
					</div>
					<div class="wpauto-key-value-item-inner">
						<span>=</span>
					</div>
					<div class="wpauto-key-value-item-inner">
						<span><?php esc_html_e( 'Value/Shortcode', 'wpauto' ); ?></span>
						<input type="text" class="wpauto-customizer-text-field wpauto-link-text-2" name="<?php echo esc_attr( $field_id ); ?>[<?php echo absint( $n ); ?>][value]" value="<?php echo esc_attr( $t_saved[$n]['value'] ); ?>">
					</div>
					<?php if( $n ) { ?>
					<span class="wpauto-kv-remove"><i class="dashicons dashicons-no-alt"></i></span>
					<?php } ?>
				</div>
			<?php $n++; } ?>
			</div>
			
			<span class="wpauto-add-kv-one-more-field"><?php echo wp_kses_post( $add_more_text ); ?></span>
			
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
			
			<?php if( $shortcodes ) : ?>
				<div class="wpauto-key-value-shortcodes"><?php echo wp_kses_post( $shortcodes ) ?></div>
			<?php endif; ?>
			
		</div>
	<?php
	}
	
	public static function wp_as_multi_link_text_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$add_more_text = isset( $config['add_more_text'] ) ? $config['add_more_text'] : esc_html__( 'Add more', 'wpauto' );
		
		$saved_val = [[ 'text' => '', 'url' => '', 'count' => '-1' ]];
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : [[ 'text' => '', 'url' => '', 'count' => '-1' ]];
		}
		
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$n = 0;
		$field_id = 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$t_saved = $saved_val;
		if( !empty( $saved_val ) ) {
			$i = 0;
			foreach( $saved_val as $sv ) {
				$t_saved[$i++] = $sv;
			}
		}
				
	?>
		<div class="wpauto-control wpauto-mlt-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			
			<div class="wpauto-link-txt-wrap">
			<?php foreach( $t_saved as $sv ) { ?>
				<div class="wpauto-link-txt-item">
					<div class="wpauto-link-txt-item-inner">
						<span><?php esc_html_e( 'Text', 'wpauto' ); ?></span>
						<input type="text" class="wpauto-customizer-text-field wpauto-link-text-0" name="<?php echo esc_attr( $field_id ); ?>[<?php echo absint( $n ); ?>][text]" value="<?php echo esc_attr( $t_saved[$n]['text'] ); ?>" >
					</div>
					<div class="wpauto-link-txt-item-inner">
						<span><?php esc_html_e( 'Link', 'wpauto' ); ?></span>
						<input type="text" class="wpauto-customizer-text-field wpauto-link-text-1" name="<?php echo esc_attr( $field_id ); ?>[<?php echo absint( $n ); ?>][url]" value="<?php echo esc_attr( $t_saved[$n]['url'] ); ?>" >
					</div>
					<div class="wpauto-link-txt-item-inner">
						<span><?php esc_html_e( 'Number of Changes', 'wpauto' ); ?></span>
						<input type="number" class="wpauto-customizer-text-field wpauto-link-text-2" name="<?php echo esc_attr( $field_id ); ?>[<?php echo absint( $n ); ?>][count]" value="<?php echo esc_attr( $t_saved[$n]['count'] ); ?>" min="-1" >
					</div>
					<?php if( $n ) { ?>
					<span class="wpauto-ml-remove"><i class="dashicons dashicons-no-alt"></i></span>
					<?php } ?>
				</div>
			<?php $n++; } ?>
			</div>
			
			<span class="wpauto-add-ml-one-more-field"><?php echo wp_kses_post( $add_more_text ); ?></span>
			
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_multi_text_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$saved_val = [];
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = is_array( $wpauto_options[$field_id] ) ? $wpauto_options[$field_id] : [ "" ];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : [ "" ];
		}
		
		$add_more_text = isset( $config['add_more_text'] ) ? $config['add_more_text'] : esc_html__( 'Add more', 'wpauto' );
				
		$placeholder = isset( $config['placeholder'] ) ? $config['placeholder'] : '';
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
		$field_id = 'wpauto_options['. esc_attr( $field_id ) .'][]';
		
		$n = 0;
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			
			<div class="wpauto-mutli-text-wrap">
			<?php foreach( $saved_val as $sv ) { ?>		
				<div class="wpauto-mutli-text-item">
					<input type="text" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $sv ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
					<?php if( $n ) { ?>
					<span class="wpauto-mt-remove"><i class="dashicons dashicons-no-alt"></i></span>
					<?php } ?>
				</div>
				<?php $n++; } ?>
			</div>
			
			<span class="wpauto-add-one-more-field"><?php echo wp_kses_post( $add_more_text ); ?></span>
			
			<?php if( isset( $config['details'] ) ) : ?>
			<div class="wpauto-details"><?php echo wp_kses_post( $config['details'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php
	}

	public static function wp_as_number_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';		
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$step = isset( $config['step'] ) ? $config['step'] : 1;
		$min = isset( $config['min'] ) ? $config['min'] : '';
		$max = isset( $config['max'] ) ? $config['max'] : '';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>
			
			<input type="number" step="<?php echo esc_attr( $step ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" class="wpauto-customizer-text-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" value="<?php echo esc_attr( $saved_val ); ?>">
		</div>
	<?php
	}
	
	public static function wp_as_textarea_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
		$shortcodes = isset( $config['shortcodes'] ) ? $config['shortcodes'] : false;
		$custom_html = isset( $config['custom_html'] ) ? $config['custom_html'] : false;
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			</label><?php endif; ?>
			
			<textarea class="wpauto-customizer-textarea-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_textarea( $saved_val ); ?></textarea>
			<?php if( $custom_html ) : ?>
				<div class="wpauto-textarea-custom-html"><?php echo wp_kses_post( $custom_html ) ?></div>
			<?php endif; ?>
			<?php if( $shortcodes ) : ?>
				<div class="wpauto-textarea-shortcodes"><?php echo wp_kses_post( $shortcodes ) ?></div>
			<?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_html_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$rows = isset( $config['rows'] ) ? $config['rows'] : 5;
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			<textarea class="wpauto-customizer-textarea-field" data-key="<?php echo esc_attr( $field_id ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_id ); ?>" rows="<?php echo esc_attr( $rows ); ?>"><?php echo is_null( $saved_val ) ? esc_html( $saved_val ) : ''; ?></textarea>
		</div>
	<?php
	}
	
	public static function wp_as_editor_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];		
		$args = isset( $config['args'] ) ? $config['args'] : '';
		$editor_key = isset( $config['editor_key'] ) ? $config['editor_key'] : '';
		$sepcific_field = isset( $config['sepcific_field'] ) ? $config['sepcific_field'] : false;
		
		$saved_val = '';
		if( $sepcific_field ) {
			$saved_val = get_post_meta( get_the_ID(), $field_id, 1 );
		} else {
			if( isset( $wpauto_options[$field_id] ) ){
				$saved_val = stripslashes( $wpauto_options[$field_id] );
			}else{
				$saved_val = isset( $config['default'] ) ? $config['default'] : '';
			}
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		$field_id = $sepcific_field ? $field_id : 'wpauto_options['. esc_attr( $field_id ) .']';
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			<?php wp_editor( $saved_val, $editor_key, $args ); ?>
		</div>
	<?php
	}
	
	public static function wp_as_translator_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$choices = isset( $config['choices'] ) ? $config['choices'] : '';
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$from_lang = isset( $wpauto_options[$field_id]['from'] ) ? $wpauto_options[$field_id]['from'] : 'auto';
			$to_lang = isset( $wpauto_options[$field_id]['to'] ) ? $wpauto_options[$field_id]['to'] : 'auto';
		}else{
			$from_lang = $to_lang = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control wpauto-translator-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-field-type="select" data-id="<?php echo esc_attr( $field_id ); ?>" data-id="<?php echo esc_attr( $field_id ); ?>">
			
			<div class="wpauto-inline-childs">
				<div>
					<label class="customize-control-title"><?php echo esc_html_e( 'From Language', 'wpauto' ); ?></label>
					<select class="wpauto-customizer-select-field" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>][from]">
					<?php 
						if( !empty( $choices ) ){
							foreach( $choices as $key => $value ){
								echo '<option value="'. esc_attr( $key ) .'" '. selected( $from_lang, $key ) .'>'. esc_html( $value ) .'</option>';
							}
						}
					?>
					</select>
				</div>
				<div>
					<label class="customize-control-title"><?php echo esc_html_e( 'To Language', 'wpauto' ); ?></label>
					<select class="wpauto-customizer-select-field" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>][to]">
					<?php 
						if( !empty( $choices ) ){
							foreach( $choices as $key => $value ){
								echo '<option value="'. esc_attr( $key ) .'" '. selected( $to_lang, $key ) .'>'. esc_html( $value ) .'</option>';
							}
						}
					?>
					</select>
				</div>
			</div>
			
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
		</div>
	<?php
	}
	
	public static function wp_as_select_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$choices = isset( $config['choices'] ) ? $config['choices'] : '';
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$select2 = isset( $config['select2'] ) && $config['select2'] == true ? true : false;
		$extra_class = '';
		if( $select2 ) {
			$extra_class = ' wpauto-select2';
		}
		
		$multiple = isset( $config['multiple'] ) && $config['multiple'] == true ? true : false;
		
		$placeholder = isset( $config['placeholder'] ) && $config['placeholder'] != '' ? $config['placeholder'] : '';
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-field-type="select"  data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>
			
			<select class="wpauto-customizer-select-field<?php echo esc_attr( $extra_class ); ?>" <?php echo boolval( $multiple ) ? 'multiple="multiple"' : ''; ?> name="wpauto_options[<?php echo esc_attr( $field_id ); ?>]<?php echo boolval( $multiple ) ? '[]' : ''; ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" data-select-2="<?php if( $multiple && !empty( $saved_val ) && is_array( $saved_val ) ) echo esc_attr( json_encode( $saved_val ) ); else echo esc_attr( $saved_val );?>">
			<?php 
				if( !empty( $choices ) ){
					foreach( $choices as $key => $value ){
						if( !empty( $value ) && is_array( $value ) ) {
							echo '<option class="'. ( isset( $value['class'] ) ? esc_attr( $value['class'] ) : '' ) .'" value="'. esc_attr( $key ) .'" '. ( ( $multiple && !empty( $saved_val ) && is_array( $saved_val ) ) ? '' : selected( $saved_val, $key ) ) .'>'. esc_html( $value['label'] ) .'</option>';
						} else {
							echo '<option value="'. esc_attr( $key ) .'" '. ( ( $multiple && !empty( $saved_val ) && is_array( $saved_val ) ) ? '' : selected( $saved_val, $key ) ) .'>'. esc_html( $value ) .'</option>';
						}
					}
				}
			?>
			</select>
		</div>
	<?php
	}
	
	public static function wp_as_color_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$saved_val = '';
		$default_color =  isset( $config['default'] ) ? $config['default'] : '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = stripslashes( $wpauto_options[$field_id] );
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		$alpha = isset( $config['alpha'] ) ? $config['alpha'] : false;
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			<div class="color-control-wrap">
				<input type="text" class="wp-font-field wp-font-color-field" value="<?php echo esc_attr( $saved_val ); ?>" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>]" data-alpha-enabled="<?php echo esc_attr( $alpha ); ?>" />
			</div><!-- .alpha-wrap -->
		</div>
	<?php
	}
	
	public static function wp_as_image_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$wp_as_media = $wp_as_media_id = $wp_as_media_url = '';
		$wp_as_media = isset( $saved_val['image'] ) ? $saved_val['image'] : '';				
		if( !empty( $wp_as_media ) && is_array( $wp_as_media ) ){
			$wp_as_media_id = isset( $wp_as_media['id'] ) ? $wp_as_media['id'] : '';
			if ( wp_attachment_is_image( $wp_as_media_id ) ) {
				$wp_as_media_url = isset( $wp_as_media['url'] ) ? wp_get_attachment_url( $wp_as_media_id ) : '';
			}
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
			<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
			
			<div class="wpauto-customizer-image-btn-wrap">
				<div class="wpauto-image-upload-field">
					<input type="hidden" class="wpauto-img-id" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>][image][id]" value="<?php echo esc_attr( $wp_as_media_id ); ?>" />
					<input type="hidden" class="wpauto-img-url" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>][image][url]" value="<?php echo esc_attr( $wp_as_media_url ); ?>" />						
					<div class="img-btn-controls">
						<input type="button" class="wp-background-field bg-upload-image-button" value="<?php esc_html_e( 'Upload Image', 'wpauto' ); ?>" />
						<input type="button" class="bg-remove-image-button" value="<?php esc_html_e( 'Remove Image', 'wpauto' ); ?>" />
					</div>
					<div class="img-place">
						<?php
							if( !empty( $wp_as_media_url ) ) :
								$media_alt = $wp_as_media_id ? get_post_meta( $wp_as_media_id, '_wp_attachment_image_alt', true ) : '';
						?>
							<img src="<?php echo esc_url( $wp_as_media_url ); ?>" alt="<?php echo esc_attr( $media_alt ); ?>" class="wpauto-bg-img">
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	<?php
	}
		
	public static function wp_as_multi_check_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id];
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$mc_ele = $saved_val; 
		$mc_items = isset( $config['items'] ) ? $config['items'] : '';;
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
	
		?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<div class="multi-check-wrap">
				
				<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
				<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
				
				<div class="multi-check-inner">
					<ul class="wp-multi-check-list">
					<?php
						if( $mc_items ){
							foreach( $mc_items as $key => $value ){
								$checked = !empty( $mc_ele ) && is_array( $mc_ele ) && in_array( $key, $mc_ele ) ? " checked" : "";
								//echo '<li><input type="checkbox" name="wpauto_options['. esc_attr( $field_id ) .'][]" value="'. esc_attr( $key ) .'" '. esc_attr( $checked ) .' /><label>'. esc_html( $value ) .'</label></li>';
								
								echo '<li>';
								echo '<div class="wpauto-checkbox-wrap">
				
									<div class="wpauto-checkbox multi-checkbox path">
										<input type="checkbox" '. checked( $checked, true, false ) .' value="'. esc_attr( $key ) .'">
										<svg viewBox="0 0 21 21">
											<path d="M5,10.75 L8.5,14.25 L19.4,2.3 C18.8333333,1.43333333 18.0333333,1 17,1 L4,1 C2.35,1 1,2.35 1,4 L1,17 C1,18.65 2.35,20 4,20 L17,20 C18.65,20 20,18.65 20,17 L20,7.99769186"></path>
										</svg>
									</div>
									<label class="customize-control-title">'. esc_html( $value ) .'</label>							
									<input type="hidden" class="wpauto-control-hidden-val" name="wpauto_options['. esc_attr( $field_id ) .'][]" value="'. ( $checked ? esc_attr( $key ) : '' ) .'">
								</div>';
								echo '</li>';
							}
						}
					?>
					</ul>					
				</div>
			</div>
		</div>
	<?php
	}
	
	public static function wp_as_radio_image_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = stripslashes( $wpauto_options[$field_id] );
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : '';
		}
		
		$ri_ele = $saved_val; 
		$ri_items = isset( $config['items'] ) ? $config['items'] : '';;
		$classes = isset( $config['cols'] ) && !empty( $config['cols'] ) ? ' image-col-'. $config['cols'] : ' image-col-3';
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" data-field-type="radio-image" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>" data-id="<?php echo esc_attr( $field_id ); ?>">
			<div class="radio-image-wrap<?php echo esc_attr( $classes ); ?>">
				
				<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
				<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
				
				<div class="radio-image-inner">
					<ul class="wp-radio-image-list">
					<?php
						if( $ri_items ){
							foreach( $ri_items as $key => $img ){
								$checked = !empty( $ri_ele ) && $key == $ri_ele ? " checked" : "";
								if( isset( $img['url'] ) ) {
									echo '<li><input type="radio" name="wpauto_options['. esc_attr( $field_id ) .']" value="'. esc_attr( $key ) .'" '. esc_attr( $checked ) .' /><span class="wp-radio-image-field"><img alt="'. esc_attr( $key ) .'" src="'. esc_url( $img['url'] ) .'" /></span><span class="wp-color-info">'. esc_html( $img['title'] ) .'</span></li>';
								} else {
									echo '<li><input type="radio" name="wpauto_options['. esc_attr( $field_id ) .']" value="'. esc_attr( $key ) .'" '. esc_attr( $checked ) .' /><span class="wp-radio-image-field"><i class="'. esc_attr( $img['class'] ) .'"></i></span><span class="wp-color-info">'. esc_html( $img['title'] ) .'</span></li>';
								}
							}
						}
					?>
					</ul>					
				</div>
				<input type="hidden" class="wpauto-control-hidden-val" value="<?php echo esc_attr( $ri_ele ); ?>" />
			</div>
		</div>
	<?php
	}
	
	public static function wp_as_checkbox_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id] == 1 ? true : false;
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : 0;
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';	
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : 0;
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-field-type="checkbox" data-id="<?php echo esc_attr( $field_id ); ?>" data-id="<?php echo esc_attr( $field_id ); ?>">
			<div class="wpauto-checkbox-wrap">
				
				<div class="wpauto-checkbox path">
					<input type="checkbox" <?php checked( $saved_val ); ?>>
					<svg viewBox="0 0 21 21">
						<path d="M5,10.75 L8.5,14.25 L19.4,2.3 C18.8333333,1.43333333 18.0333333,1 17,1 L4,1 C2.35,1 1,2.35 1,4 L1,17 C1,18.65 2.35,20 4,20 L17,20 C18.65,20 20,18.65 20,17 L20,7.99769186"></path>
					</svg>
				</div>
				
				<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
				<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>				
				
				<input type="hidden" class="wpauto-control-hidden-val" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>]" value="<?php echo esc_attr( $saved_val ); ?>">
				
			</div>
			
		</div>
	<?php
	}
		
	public static function wp_as_toggle_switch_field( $config ){ 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		
		$saved_val = '';
		if( isset( $wpauto_options[$field_id] ) ){
			$saved_val = $wpauto_options[$field_id] == 1 ? true : false;
		}else{
			$saved_val = isset( $config['default'] ) ? $config['default'] : 0;
		}
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		$required_class = isset( $config['custom_class'] ) ? ' '. $config['custom_class'] : '';	
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : 0;
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-field-type="checkbox" data-id="<?php echo esc_attr( $field_id ); ?>" data-id="<?php echo esc_attr( $field_id ); ?>">
			<div class="checkbox_switch">
				<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?></label><?php endif; ?>
				<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo wp_kses_post( $config['description'] ); ?></span></div><?php endif; ?>
				<div class="wpauto-switch">
					<input type="checkbox" class="onoffswitch-checkbox" <?php checked( $saved_val ); ?>>
					<span class="slider round"></span>
				</div>
				<input type="hidden" class="wpauto-control-hidden-val" name="wpauto_options[<?php echo esc_attr( $field_id ); ?>]" value="<?php echo esc_attr( $saved_val ); ?>">
			</div>
		</div>
	<?php
	}
	
	public static function check_dd_field_values( $dd_fields, $dd_default ) {
		
		if( empty( $dd_fields ) ) return $dd_default;
						
		$dd_default_new = array(); $dd_fields_recreate = array();
		foreach( $dd_default as $key => $value ){
			if( !isset( $dd_fields[$key] ) ){
				$dd_fields_recreate[$key] = array();
			}else{
				$dd_fields_recreate[$key] = $dd_fields[$key];
			}
			foreach( $value as $field_key => $field_value ) $dd_default_new[$field_key] = $field_value;
		}

		$dd_fields_new = array();
		foreach( $dd_fields_recreate as $key => $value ){
			foreach( $value as $field_key => $field_value ) $dd_fields_new[$field_key] = $field_value;
		}
		
		//Additional part start for checking if any item removed
		$result = '';
		if( count( $dd_default_new ) < count( $dd_fields_new ) ) { 
			$result = array_diff_key( $dd_fields_new, $dd_default_new );
			foreach( $dd_fields_recreate as $key => $value ){ 
				foreach( $value as $field_key => $field_value ) {
					if( !empty( $dd_fields_recreate[$key] ) && array_key_exists( $field_key, $result ) ) {
						unset( $dd_fields_recreate[$key][$field_key] );
					}
				}
			}					
		}		
		//Additional part end
		
		$result = array_diff_key( $dd_default_new, $dd_fields_new );
		if( !empty( $result ) ){			
			if( isset( $dd_fields_recreate['disabled'] ) ){
				foreach( $result as $key => $value ) {
					$dd_fields_recreate['disabled'][$key] = $value;
				}
			}
		}
		
		$label_diff = array_diff_assoc( $dd_fields_new, $dd_default_new );
		$dd_labels_new = array();
		if( $label_diff ) {
			foreach( $dd_default as $key => $value ){
				foreach( $value as $field_key => $field_value ) $dd_labels_new[$field_key] = $field_value;
			}
			foreach( $dd_fields_recreate as $key => $value ) {
				foreach( $value as $field_key => $field_value ) $dd_fields_recreate[$key][$field_key] = $dd_labels_new[$field_key];
			}
		}
		
		return $dd_fields_recreate;
	}
	
	public static function wpauto_dd_formation( $field_id, $part, $post_items, $html = false, $icons_only = false ) {
		if( $html ) $t_wpauto_options = get_option( 'wpauto_options' );
		$output = '<ul class="wpauto-dd-items ui-sortable" data-part="'. esc_attr( $part ) .'">';
		if( !empty( $post_items ) ){
			foreach( $post_items as $key => $value ){
				$html_val = $value;
				if( $icons_only ){
					$html_val = '<i class="'. $value .'"></i>';
				}elseif( $html ){
					$custom_val = isset( $t_wpauto_options[$field_id]['url'][$key] ) ? $t_wpauto_options[$field_id]['url'][$key] : '';
					$html_val = '<i class="'. $value .'"></i>';
					$html_val .= '<div class="drag-drop-custom-value"><input type="text" name="wpauto_options['. esc_attr( $field_id ) .'][url]['. esc_attr( $key ) .']" value="'. $custom_val .'" placeholder="'. esc_html__( 'Enter url', 'wpauto' ) .'" /></div>';					
				}else{
					$html_val = esc_attr( $value );
				}
				$output .= '<li data-id="'. esc_attr( $key ) .'" data-val="'. esc_attr( $key ) .'">'. $html_val .'<input type="hidden" class="dd-input" name="wpauto_options['. esc_attr( $field_id ) .']['. esc_attr( $part ) .']['. esc_attr( $key ) .']" value="'. esc_attr( $value ) .'" /></li>';
			}
		}
		$output .= '</ul>';
		return $output;
	}
	
	public static function wpauto_theme_option_strings( $key ){
		$string_array = array(
			'visible' => esc_html__( 'Visible', 'wpauto' ),
			'disabled' => esc_html__( 'Disabled', 'wpauto' ),
			'left' => esc_html__( 'Left', 'wpauto' ),
			'center' => esc_html__( 'Center', 'wpauto' ),
			'right' => esc_html__( 'Right', 'wpauto' ),
			'normal' => esc_html__( 'Normal', 'wpauto' ),
			'sticky' => esc_html__( 'Sticky', 'wpauto' )	
		);
		return isset( $string_array[$key] ) ? $string_array[$key] : '';
	}

	public static function wp_as_drag_drop_field( $config ) { 
		$wpauto_options = self::$wpauto_options;
		$field_id = $config['id'];
		$dd_parts = isset( $config['default'] ) ? $config['default'] : '';
		
		$dd_fields = '';
		if( isset( $wpauto_options[$field_id] ) && !empty( $wpauto_options[$field_id] ) ){
			$dd_fields = $wpauto_options[$field_id];
		}else{
			$dd_fields = $dd_parts;
		}
		
		$dd_fields = self::check_dd_field_values( $dd_fields, $config['default'] );
		
		$required = isset( $config['required'] ) ? $config['required'] : '';
		$required_out = $required_class = '';
		if( $required ){
			$required_class .= ' wpauto-customize-required';
			$req_value = is_array( $required ) && isset( $required[2] ) && !empty( $required[2] )  ? implode( ",", $required[2] ) : '';
			$required_out .= 'data-required="'. $required[0] .'" data-required-cond="'. $required[1] .'"  data-required-val="'. $req_value .'" ';
		}
		
	?>
		<div class="wpauto-control<?php echo esc_attr( $required_class ); ?>" <?php echo !empty( $required_out ) ? wp_kses_post( $required_out ) : ''; ?> data-id="<?php echo esc_attr( $field_id ); ?>">
			<div class="wp-drag-drop-wrap">
				<?php if( isset( $config['title'] ) && !empty( $config['title'] ) ): ?><label class="customize-control-title"><?php echo esc_html( $config['title'] ); ?>
				<?php if( isset( $config['description'] ) && !empty( $config['description'] ) ): ?><div class="wpauto-desc-parent"><i class="aip-letter-i"></i><span class="description customize-control-description"><?php echo esc_html( $config['description'] ); ?></span></div><?php endif; ?></label><?php endif; ?>
				
				<div class="wp-drag-drop-inner">
					<div class="wp-drag-drop-fields">
					<?php
						$part_array = $dd_fields;
						$t_part_array = array();
						$html = isset( $config['html'] ) ? $config['html'] : false;
						$icons_only = isset( $config['icons_only'] ) ? $config['icons_only'] : false;
						
						if( !empty( $part_array ) && is_array( $part_array ) ){
							foreach( $part_array as $key => $value ){
								$t_part_array[$key] = !empty( $dd_fields[$key] ) ? self::wpauto_dd_formation( $field_id, $key, $dd_fields[$key], $html, $icons_only ) : '<ul class="wpauto-dd-items ui-sortable" data-part="'. esc_attr( $key ) .'"></ul>';
							}
				
							echo '<div class="meta-drag-drop-multi-field">';
							foreach( $t_part_array as $key => $value ){
								echo '<h4>'. esc_html( self::wpauto_theme_option_strings( $key ) ) .'</h4>';
								echo wp_kses_post( $value );
							}						
							echo '</div>';
						}
					?>
					</div>					
				</div>
			</div>
		</div>
	<?php
	}
	
	public static function wp_as_put_section(){
		return self::$tab_list;
	}
	
	public static function wp_as_put_field(){
		return self::$tab_content;
	}
	
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}
	
}
WPAuto_Options::instance();