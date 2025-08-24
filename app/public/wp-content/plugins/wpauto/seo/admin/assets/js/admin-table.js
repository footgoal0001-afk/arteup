/*
 * WPAuto SEO Options Script
 */ 

(function( $ ) {

	"use strict";
			  
	$( document ).ready(function() {
		
		if( $(".wpauto-seo-table-wrap").length ) {
			
			$(document).find(".wpauto-seo-filter-post-type").on("change", function(e){
				$("#wpauto-seo-selected-pt").val($(this).val());
				$("#wpauto-seo-table-form").submit();
			});
			
			/*$(document).find(".wpauto-seo-table-search").on("input", function(e){
				$("#wpauto-seo-selected-pt-search").val($(this).val());
			});*/
			
			$(document).find(".wpauto-seo-table-search-icon").on("click", function(e){
				if( $(".wpauto-seo-table-search").val() != '' ) {
					$("#wpauto-seo-selected-pt-search").val($(".wpauto-seo-table-search").val());
					$("#wpauto-seo-table-form").submit();
				}
			});
			
			$(document).find(".wpauto-seo-pagination-wrap a").on("click", function(e){
				e.preventDefault();
				let _page = $(this).data("page");
				$("#wpauto-seo-selected-pt").val($(".wpauto-seo-filter-post-type").val());
				$("#wpauto-seo-selected-pt-page").val(_page);
				$("#wpauto-seo-table-form").submit();
				return false;
			});
			
			/*$(document).find(".wpauto-seo-show-more-less").on("click", function(e){
				e.preventDefault();
				if( $(this).parents("tr").hasClass("view-full") ) {
					$(this).parents("tr").find(".wpauto-seo-tbl-full").fadeOut(0);
					$(this).parents("tr").find(".wpauto-seo-tbl-half").fadeIn(350);
					$(this).parents("tr").removeClass("view-full");
				} else {
					$(this).parents("tr").find(".wpauto-seo-tbl-half").fadeOut(0);
					$(this).parents("tr").find(".wpauto-seo-tbl-full").fadeIn(350);
					$(this).parents("tr").addClass("view-full");
				}
				return false;
			});*/
			
			$(document).find(".wpauto-seo-regenerate-ai").on("click", function(e){

				e.preventDefault(); 
				
				let _cur_ele = $(this);
								
				$(".wpauto-seo-post-table .wpauto-seo-regenerate-ai").attr("disabled","disabled");
				_cur_ele.parent("td").addClass("loader-td");
				$(".wpauto-seo-err").removeClass("active err success");
						
				$.ajax({
					type: "POST",
					url: ajaxurl,
					data: {
						action: 'wpauto_seo_generate',
						nonce: $("#wpauto_seo_meta_nonce").val(),
						id: _cur_ele.data("id"),
						table: true
					},
					success: function (data) {
						if( data.status == 'success' ){	
							
							$(".wpauto-seo-post-table .wpauto-seo-regenerate-ai").removeAttr("disabled","disabled");
							_cur_ele.parent("td").removeClass("loader-td");
							
							let _tr = _cur_ele.parents("tr");							
							$(_tr).find("td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(4), td:nth-child(5)").remove();
							
							//$(_tr).find("td:not(:last-child)").remove();
							$(_tr).prepend(data.tr);
							
							$(".wpauto-seo-err").html(data.msg);
							$(".wpauto-seo-err").addClass("active success");
							
						} else if( data.status == 'failed' ){
							$(_cur_ele).removeAttr("disabled");
							$(".wpauto-seo-err").html(data.error);
							$(".wpauto-seo-err").addClass("active err");
							
							if( data.tr ) {
								let _tr = _cur_ele.parents("tr");							
								$(_tr).find("td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(4), td:nth-child(5)").remove();
								
								//$(_tr).find("td:not(:last-child)").remove();
								$(_tr).prepend(data.tr);
							}
							
						}
						
						/*setTimeout( function() {
							$(".wpauto-seo-err").removeClass("active");
						}, 2000 );*/
						
					},error: function(xhr, status, error) {
						console.log("failed");
						$(".wpauto-seo-post-table .wpauto-seo-regenerate-ai").removeAttr("disabled","disabled");
						_cur_ele.parent("td").removeClass("loader-td");
					}, complete: function () {
						$(".wpauto-seo-post-table .wpauto-seo-regenerate-ai").removeAttr("disabled","disabled");
						_cur_ele.parent("td").removeClass("loader-td");
					}
				});
				
				return false;
				
			});
						
		}		
						
	});
		
})( jQuery );