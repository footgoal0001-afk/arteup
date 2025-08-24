/*
 * WPAuto SEO License Script
 */
 
(function( $ ) {
	
	"use strict";
	
	$( document ).ready(function() {
		
		// chart
		wpautoseo_chart_ready();
		
		/*if( $(".wpauto-seo-admin-wrap").length ) {
			
			$(".wpauto-seo-site-date-update").on("click", function(e){
				e.preventDefault();
				
				$(".wpauto-seo-site-date-update-wrap").addClass("active");

				$.ajax({
					type: "POST",
					url: ajaxurl,
					data: {
						action: 'wpauto_seo_site_data',
						nonce: $("#wpauto_seo_sd_nonce").val()
					},
					success: function (data) {
						location.reload();
					},error: function(xhr, status, error) {
						console.log("failed");
					}, complete: function () {
						$(".wpauto-seo-site-date-update-wrap").removeClass("active");
					}
				});
				
				return false;
			});
			
		}*/
		
	}); // document ready end
	
	//Window Load
	$(window).on('load', function() { 
		
		
		
	}); // window load end
	
function wpautoseo_chart_ready() {
	if( !Chart ) return;
	//console.log( JSON.parse( wpauto_seo_chart_obj.chart_data ) );
	const ctx = document.getElementById('wpauto-seo-post-chart');
	Chart.defaults.color = "#6a737e";
	new Chart(ctx, {
		type: 'bar',
		options: {
			plugins: {
				legend: {
					display: false
				}
			}
		},
		data: {
			
			datasets: [{
				barThickness: 20,
				backgroundColor: '#5c2df9',
				color: '#6a737e',
				data: JSON.parse( wpauto_seo_chart_obj.chart_data ) /*[
					{
						x: '06/09',
						y: 34
					},{
						x: '07/09',
						y: 36
					},{
						x: '08/09',
						y: 38
					},{
						x: '09/09',
						y: 32
					},{
						x: '10/09',
						y: 98
					},{
						x: '11/09',
						y: 70
					},{
						x: '12/09',
						y: 32
					}
				],*/
			}],
		},
	});
}
			
})( jQuery );

