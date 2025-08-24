/*
 * WPAuto SEO Options Script
 */ 

(function( $ ) {

	"use strict";
			  
	$( document ).ready(function() {
		
		if( $(".wpauto-seo-generate").length ) {
			
			$(".wpauto-seo-generate").on("click", function(e){
				
				e.preventDefault();
				
				let _cur_ele = $(this);
				$(_cur_ele).attr("disabled","disabled");
				$(".wpauto-seo-meta").addClass("processing");
				$(".wpauto-seo-meta .wpauto-seo-err").removeClass("active err success");
				
				$.ajax({
					type: "POST",
					url: ajaxurl,
					data: {
						action: 'wpauto_seo_generate',
						nonce: $("#wpauto_seo_meta_nonce").val(),
						id: $("#wpauto-seo-post-id").val()
					},
					success: function (data) {
						//console.log( data );
						if( data.status == 'success' ){
							
							/*if( data.meta.meta_description ) {
								$(".wpauto-seo-customize-fields .wpauto-seo-field-seo-description").val(data.meta.meta_description);
							}
							if( data.meta.meta_keywords ) {
								$(".wpauto-seo-customize-fields .wpauto-seo-field-seo-keywords").val(data.meta.meta_keywords);
							}
							if( data.meta.meta_tags ) {
								$(".wpauto-seo-customize-fields .wpauto-seo-field-seo-tags").val(data.meta.meta_tags);
							}*/
							
							$(_cur_ele).removeAttr("disabled");
							$(".wpauto-seo-meta .wpauto-seo-err").html(data.msg);
							$(".wpauto-seo-meta .wpauto-seo-err").addClass("active success");
							
							setTimeout( function() {
								location.reload();
								//$("#publish" ).trigger("click");
							}, 1000 );
							
						} else if( data.status == 'failed' ){
							$(_cur_ele).removeAttr("disabled");
							$(".wpauto-seo-meta .wpauto-seo-err").html(data.error);
							$(".wpauto-seo-meta .wpauto-seo-err").addClass("active err");
						}
					},error: function(xhr, status, error) {
						console.log("failed");
						$(_cur_ele).removeAttr("disabled");						
					}, complete: function () {
						$(_cur_ele).removeAttr("disabled");
						$(".wpauto-seo-meta").removeClass("processing");
					}
				});
				
				return false;
				
			});
			
			/* Individual ai trigger */
			$(".wpauto-seo-generate-indv").on("click", function(e){
				
				e.preventDefault();
				
				let _cur_ele = $(this);
				$(".wpauto-seo-generate").attr("disabled","disabled");
				$(_cur_ele).addClass("processing");
				$(".wpauto-seo-meta .wpauto-seo-err").removeClass("active err success");
				let _key = $(_cur_ele).data("id");
				$.ajax({
					type: "POST",
					url: ajaxurl,
					data: {
						action: 'wpauto_seo_generate',
						nonce: $("#wpauto_seo_meta_nonce").val(),
						id: $("#wpauto-seo-post-id").val(),
						key: _key
					},
					success: function (data) {
						if( data.status == 'success' ){
							
							$(".wpauto-seo-generate").removeAttr("disabled");
							$(".wpauto-seo-meta .wpauto-seo-err").html(data.msg);
							$(".wpauto-seo-meta .wpauto-seo-err").addClass("active success");
							
							setTimeout( function() {
								location.reload();
								//$("#publish" ).trigger("click");
							}, 1000 );
							
						} else if( data.status == 'failed' ){
							$(".wpauto-seo-generate").removeAttr("disabled");
							$(".wpauto-seo-meta .wpauto-seo-err").html(data.error);
							$(".wpauto-seo-meta .wpauto-seo-err").addClass("active err");
						}
					},error: function(xhr, status, error) {
						console.log("failed");
						$(".wpauto-seo-generate").removeAttr("disabled");						
					}, complete: function () {
						$(".wpauto-seo-generate").removeAttr("disabled");
						$(_cur_ele).removeClass("processing");
					}
				});
				
				return false;
				
			});
			
		}
		
		/*if( $('#titlediv input[name="post_title"]').length && $('#titlediv input[name="post_title"]').val() == '' ) {
			$(".wpauto-seo-field-seo-title").val("");
			$(".wpauto-seo-field-seo-title").trigger("input");
			$('#titlediv input[name="post_title"]').on( "input", function(e){
				$(".wpauto-seo-field-seo-title").val($(this).val());
				$(".wpauto-seo-field-seo-title").trigger("input");
			});
		} else if( $('#titlediv input[name="post_title"]').length ) {
			$('#titlediv input[name="post_title"]').on( "input", function(e){
				$(".wpauto-seo-field-seo-title").val($(this).val());
				$(".wpauto-seo-field-seo-title").trigger("input");
			});
		}*/
		
		// meta slug override
		/*if( $(".wpauto-seo-field-seo-slug").length ) {
			
			$(".wpauto-seo-field-seo-slug").on( "input", function(e){
				$("#editable-post-name").text( $(this).val() );
				$("#wpauto-seo-editable-slug").text( $(this).val() );
			});
			
		}*/
		
		// meta title override
		if( $(".wpauto-seo-field-seo-title").length ) {
			
			$(".wpauto-seo-field-seo-title").on( "input", function(e){
				$(".wpauto-seo-serp-title > span").text( $(this).val() );
			});
			
		}
		
		// meta description override
		if( $(".wpauto-seo-field-seo-description").length ) {
			
			$(".wpauto-seo-field-seo-description").on( "input", function(e){
				
				let _description = $(this).val();
				if( _description.length ) {
					const _description_arr = _description.split(" ");
					let _final_desc = wpautoseo_get_final_str(_description_arr);					
					$(".wpauto-seo-serp-description > span").text( _final_desc );
				}
				
				//$(".wpauto-seo-serp-description > span").text( $(this).val() );
			});
			
		}
		
		/*if( $(".wpauto-seo-customize-trigger").length ) {
			$(".wpauto-seo-customize-trigger").on( "click", function(e){
				e.preventDefault();
				$(".wpauto-seo-meta .wpauto-seo-customize-part").slideToggle(350);
				return false;
			});
		}*/
						
	});
	
function wpautoseo_get_final_str(myArray) {
	let final_str = '';
	if( myArray.length ) {
		for (let i = 0; i < myArray.length; i++) {
			if( final_str.length < 150 ) final_str += myArray[i] + ' ';
		}
	}
	return final_str;
}
		
})( jQuery );