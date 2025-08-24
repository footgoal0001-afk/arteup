(function( $ ) {

	
	$(document).ready(function(){
	
		if( $(".wpauto-tab").length ){
			
			var wpauto_tab = $( ".wpauto-tab" );

			wpauto_tab.find(".tablinks-list > .tablinks").click(function() {
				
				let cur_ele = $(this);
				
				if( cur_ele.data("id") == 'wpauto-pro' ) return false;
								
				var last_tab = ''; 
				last_tab = wpauto_get_cookie("wpauto_admin_tab");
				last_tab = last_tab ? last_tab : 'wpauto-api'; 
				
				//console.log( last_tab );
				
				$('li.tablinks[data-id="'+ last_tab +'"]').removeClass("active");
				$('li.tablinks[data-id="'+ last_tab +'"]').parents(".tablinks").removeClass("active");
				$('li.tablinks[data-id="'+ cur_ele.attr("data-id") +'"]').addClass("active");
				$('li.tablinks[data-id="'+ cur_ele.attr("data-id") +'"]').parents(".tablinks").addClass("active");
				
				$('li.tablinks[data-id="'+ last_tab +'"]').removeClass("active");
				$('li.tablinks[data-id="'+ cur_ele.attr("data-id") +'"]').addClass("active");

				$( '#' + last_tab ).fadeOut(0);
				$( '#' + cur_ele.attr("data-id") ).fadeIn(200);
				
				wpauto_set_cookie( "wpauto_admin_tab", cur_ele.attr("data-id"), 1 );			
			});
			
			// Auto trigger at first
			var last_tab = ''; 
			last_tab = wpauto_get_cookie("wpauto_admin_tab");
			last_tab = last_tab ? last_tab : 'wpauto-openai'; 
			if( last_tab ){
				$('.wpauto-tab-list li.tablinks[data-id="'+ last_tab +'"]').trigger("click");
			}else{
				$('ul.tablinks-list > li.tablinks:first-child').trigger("click");
			}
			
		}
		
		$(".wpauto-save-settings").unbind( "click" );
		$(".wpauto-save-settings").on( "click", function(e) {
			e.preventDefault();
			var _cur_ele = $(this);
			$("body").addClass("wpauto-loading");
			//_cur_ele.parent(".wpauto-submit-wrap").addClass("processing");
			let _settings_form = $(".wpauto-global-settings-form").length ? $(".wpauto-global-settings-form") : $(".wpauto-campaign-settings-form");
			$.ajax({
				type: "POST",
				dataType: 'json',
				url: ajaxurl,
				data: 'action=wpauto_save_settings&'+ _settings_form.serialize(),
				success: function (data) {
					$(document).find(".wpauto-save-complete-animation").remove();
					let _ani_svg = '<div class=wpauto-save-complete-animation><div class=wpauto-animation-ctn><div class="icon icon--order-success svg"><svg height=154px width=154px xmlns=http://www.w3.org/2000/svg><g fill=none stroke=#22AE73 stroke-width=2><circle cx=77 cy=77 r=72 style=stroke-dasharray:480px,480px;stroke-dashoffset:960px></circle><circle cx=77 cy=77 r=72 style=stroke-dasharray:480px,480px;stroke-dashoffset:960px fill=#22AE73 id=colored></circle><polyline class=st0 points="43.5,77.8 63.7,97.9 112.2,49.4 "stroke=#fff stroke-width=10 style=stroke-dasharray:100px,100px;stroke-dashoffset:200px /></g></svg></div></div></a>';
					$("body").append(_ani_svg);
					setTimeout( function(){ 
						$(document).find(".wpauto-save-complete-animation").fadeOut(350);
					}, 1500 );					
				},
				error: function(xhr, status, error) {
					$("body").removeClass("wpauto-loading");
					//$("body").removeClass("wpauto-loading wpauto-save-done");
				}, complete: function () {
					$("body").removeClass("wpauto-loading");
				}
			});
			return false;
		});
		
		/*$(document).click(function(event) { 
			var $target = $(event.target);
			if( !$target.hasClass('i-tooltip').length ) {
				$(document).find(".wpauto-desc-parent.active").removeClass("active");
			}        
		});*/
		
		$(".wpauto-desc-parent").mouseover( function(e) {
			let _cur_active_stat = $(this).hasClass("active") ? true : false;
			if( !_cur_active_stat ) {
				$(this).addClass("active");
			}
			return false;
		}).mouseout( function(e) {
			$(this).removeClass("active");
		});
		
		$(".wpauto-control .description-alert > i, .wpauto-camp-cron-wrap > i").on( "click", function(e) {
			let _ele = $(this);
			var $temp = $("<input>");
			$("body").append($temp);
			$temp.val(_ele.prev("span").text()).select();
			document.execCommand("copy");
			$temp.remove();
			
			_ele.addClass("copied");
			setTimeout( function(){ 
				_ele.removeClass("copied");
			}, 2000 );
			
			return false;
		});
		
		wpauto_framwork_functions();
		
	});
	
	function wpauto_framwork_functions() {
		
		wpauto_framwork_req_settings();
		
		//WP Color Picker
		if( $(document).find( ".wp-font-color-field" ).length ) $(document).find( ".wp-font-color-field" ).wpColorPicker();
		
		// WP Date Picker
		if( $(document).find( ".wpauto-customizer-date-field" ).length ) $(document).find('.wpauto-customizer-date-field').datepicker({ dateFormat : 'yy/mm/dd' });
						
		if( $(".wp-radio-image-list").length ){ 
			$('body').unbind( 'click', '.wp-radio-image-list input[type="radio"]' );
			$('body').on( 'click', '.wp-radio-image-list input[type="radio"]', function(e){ 
				$(this).parents(".radio-image-wrap").find(".wpauto-control-hidden-val").val($(this).val()); //console.log($(this).val());
				wpauto_framwork_req_settings();
			});
		}		
		
		if( $(".wpauto-hidden-control").length ){ 
			$('body').on( 'change', '.wpauto-hidden-control input', function(e){
				wpauto_framwork_req_settings();
			});
			$(document).find(".wpauto-hidden-control input").trigger("change");
		}		
		
		if( $(".wpauto-switch").length ){
			$('body').unbind( 'change', '.wpauto-switch input[type="checkbox"]' );
			$('body').on( 'change', '.wpauto-switch input[type="checkbox"]', function(e){ 
				var sel_val = $(this).is(":checked") ? 1 : 0;
				$(this).parents(".checkbox_switch").find(".wpauto-control-hidden-val").val(sel_val);
				wpauto_framwork_req_settings();
			});
		}
		
		if( $(".wpauto-checkbox").length ){
			$('body').unbind( 'change', '.wpauto-checkbox input[type="checkbox"]' );
			$('body').on( 'change', '.wpauto-checkbox input[type="checkbox"]', function(e){ 
				var sel_val = $(this).is(":checked") ? 1 : 0;
				$(this).parents(".wpauto-checkbox-wrap").find(".wpauto-control-hidden-val").val(sel_val);
				wpauto_framwork_req_settings();
			});
		}

		if( $(".wpauto-customizer-select-field").length ){
			$('body').unbind( 'change', '.wpauto-customizer-select-field' );
			$('body').on( 'change', '.wpauto-customizer-select-field', function(e){ 
				wpauto_framwork_req_settings();
			});
		}
		
		if( $(".wpauto-key-value-shortcodes").length ) {			
			$(".wpauto-key-value-shortcodes span").on("click", function(e){
				e.preventDefault();
				let _cur = $(this);
				_cur.addClass("clicked");
				
				$("body").append('<input type="text" value="'+ _cur.text() +'" id="wpauto-key-value-temp-field" />');
				$("body").find("#wpauto-key-value-temp-field").select();							
				document.execCommand('copy');
				$("body").find("#wpauto-key-value-temp-field").remove();
				
				setTimeout( function(){ _cur.removeClass("clicked"); }, 2000 );
				return false;
			});
		}
		
		if( $(".wpauto-custom-content-template").length ) {			
			$(".wpauto-custom-content-template .wpauto-textarea-shortcodes span").on("click", function(e){
				e.preventDefault();
				let _cur = $(this);
				let _srtcd = _cur.html(); console.log( _srtcd );
				let _txt_area = _cur.parents(".wpauto-custom-content-template").find("textarea");
				let _exis_val = $(_txt_area).val();
				if( _exis_val ) {
					$(_txt_area).val( $(_txt_area).val() +'\n'+ _srtcd );
				} else {
					$(_txt_area).val( _srtcd );
				}
				return false;
			});
		}
		
		// drag and drop
		if( $(document).find(".meta-drag-drop-multi-field").length ){
			wpauto_framwork_dd_settings();
		}
		
		//Background Field
		$(document).off( 'click', '.bg-upload-image-button');
		$(document).on( 'click', '.bg-upload-image-button', function(e){ 
			var custom_uploader;
			e.preventDefault();	 
			
			if ( custom_uploader ) {
				custom_uploader.open();
				return;
			}
			
			var _button = $(this);
			custom_uploader = wp.media({
				title: 'Insert Image',
				library : {
					type : 'image'
				},
				_button: {
					text: 'Use this image' // button label text
				},
				multiple: false
			});
			
			custom_uploader.on('select', function() { // it also has "open" and "close" events
				var attachment = custom_uploader.state().get('selection').first().toJSON();
				var _parent = $(_button).parents(".wpauto-image-upload-field");
				$(_parent).find(".wpauto-img-id").val(attachment.id);
				$(_parent).find(".wpauto-img-url").val(attachment.url);
				$(_parent).find(".img-place").html('<img src="'+ attachment.url +'" class="wpauto-bg-img"/>');
			});
			
			custom_uploader.on('open', function() {
				var _parent = $(_button).parents(".wpauto-image-upload-field");
				var _sel_media = $(_parent).find(".wpauto-img-id").val();				
				var selection = custom_uploader.state().get('selection');
				var imgIDs = _sel_media.split(',');
				if( imgIDs && imgIDs.length ){
					$.each( imgIDs, function( idx, val ){
						var attachment = wp.media.attachment(val);
						attachment.fetch();
						selection.add( attachment ? [ attachment ] : [] );
					});
				}
			});
			
			custom_uploader.open();
			
		});
			
		$(document).off( 'click', '.bg-remove-image-button');
		$(document).on( 'click', '.wpauto-image-upload-field .bg-remove-image-button', function(e){ 
			e.preventDefault();	 
			var _button = $(this);
			var _parent = $(_button).parents(".wpauto-image-upload-field");
			$(_parent).find(".wpauto-img-id").val('');
			$(_parent).find(".wpauto-img-url").val('');
			$(_parent).find(".img-place").html('');
		});
		
	}
	
	function wpauto_framwork_req_settings(){
		var find_ele = '.wpauto-control.wpauto-customize-required';
		var req_parent = $(document).find('.wpauto-controls');
		if( $(req_parent).find(find_ele).length ){ 
			$(req_parent).find(find_ele).each(function( index ) {
				wpauto_framwork_check_required( $(this) );
			});
		}
	}
	
	function wpauto_framwork_check_required( ele ){
		var req_parent_id = $(ele).attr("data-required");
		if( $('.wpauto-control[data-id="'+ req_parent_id +'"]').attr("data-stat") == "0" ){
			$(ele).attr("data-stat", "0");
			$(ele).fadeOut(0);
		}else{ 
			var req_parent = $('.wpauto-control[data-id="'+ req_parent_id +'"]');
			var sel_val = wpauto_framwork_get_parent_sel_val( req_parent );
			wpauto_framwork_show_hide_fields( sel_val, ele );
		}		
	}
	
	function wpauto_framwork_get_parent_sel_val( req_parent ){
		var field_type = $(req_parent).attr('data-field-type');
		var sel_val = '';
		if( field_type == 'checkbox' ){
			sel_val = $(req_parent).find(".wpauto-control-hidden-val").val() == '1' ? 'true' : 'false';
		}else if( field_type == 'select' ){
			sel_val = $(req_parent).find('select.wpauto-customizer-select-field').val();
		}else if( field_type == 'radio-image' ){
			sel_val = $(req_parent).find('.wpauto-control-hidden-val').val(); 
		}else if( field_type == 'hidden' ){ //console.log( req_parent );
			sel_val = $(req_parent).find('input').val();
		}
		return sel_val;
	}
	
	function wpauto_framwork_show_hide_fields( sel_val, field ){
		
		var req_val = $(field).attr("data-required-val");
		var req_cond = $(field).attr("data-required-cond");
		
		if( req_cond == '=' ){
			if( sel_val ){
				var req_val_arr = req_val.split(",");
				if( req_val_arr.indexOf( sel_val ) != -1 ){
					$(field).fadeIn(0); $(field).attr("data-stat", "1");
				}else{
					$(field).fadeOut(0); $(field).attr("data-stat", "0");
				}				
			}			
		}else if( req_cond == '!=' ){
			if( sel_val ){
				var req_val_arr = req_val.split(",");
				if( req_val_arr.indexOf( sel_val ) != -1 ){
					$(field).fadeOut(0); $(field).attr("data-stat", "0");
				}else{
					$(field).fadeIn(0); $(field).attr("data-stat", "1");
				}
			}
		}
	}
	
	function wpauto_framwork_dd_settings(){
		
		$(document).find( ".meta-drag-drop-multi-field" ).each(function() { 
			
			var cur_items = $(this).children( ".wpauto-dd-items" );
			var dd_parent = $( this );
			var auth = $(this).children( ".wpauto-dd-items" );
			var final_val = $( this ).parent('.wp-drag-drop-fields').prev( ".wpauto-customizer-ajax-hid-wrap" );
			
			$( cur_items ).each(function() {
				$( this ).sortable({
				  connectWith: auth,
				  receive: function (event, ui) {
					  var _ele = ui.item;
					  var _sender = ui.sender;
					  var _name = $(_ele).find("input.dd-input").attr("name");
					  var _part_to = $(this).attr("data-part");
					  var _part_from = $(_sender).attr("data-part");
					  var _ele_name = _name.replace( _part_from, _part_to );
					  $(_ele).find("input.dd-input").attr("name", _ele_name);
				  }
				});
			});
			
		}); //ul.meta-items each end

		if( $(document).find( ".meta-drag-drop-multi-field .wpauto-dd-items .drag-drop-custom-value" ).length ){
			$(document).find( ".meta-drag-drop-multi-field .wpauto-dd-items > li > i" ).on("click", function(){
				if( $(this).next(".drag-drop-custom-value").hasClass("active")){
					$(this).next(".drag-drop-custom-value").toggleClass("active");
				}else{
					$(this).parents(".wpauto-dd-items").find(".drag-drop-custom-value").removeClass("active");
					$(this).next(".drag-drop-custom-value").addClass("active");
					$(this).next(".drag-drop-custom-value").children("input").focus();
				}				
			});
		}

	}
	
})( jQuery );