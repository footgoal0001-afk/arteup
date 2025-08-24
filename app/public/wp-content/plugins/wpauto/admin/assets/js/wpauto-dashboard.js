(function( $ ) {
	
	$(document).ready(function(){
		
		$(document).find(".wpauto-cam-list").on("click", function(){
			window.location.href = $(this).children("a.wpauto-quick-edit-campaign").attr("href");
		});
				
		// campaign chart
		if( $(document).find("#wpauto-post-chart").length ) {
			wpauto_chart_ready();
		}
				
		// seo chart
		//wpautoseo_chart_ready();
		
	});
	
	$(window).load(function(){
		
		if( $(document).find(".wpauto-import-successs-wrap").length ) {
			setTimeout(function(){
				$(document).find(".wpauto-import-successs-wrap").remove();
			}, 2000 );
		}
		
	});
	
	function wpauto_chart_ready() {
		
		if( !Chart ) return;

		const ctx = document.getElementById('wpauto-post-chart');
		Chart.defaults.color = "#3c3c3c";
		new Chart(ctx, {
			type: 'line',
			options: {
				plugins: {
					legend: {
						display: false
					}
				},
				scales: {
				  x: {
					grid: {
					  display: false
					}
				  },
				  y: {
					grid: {
					  display: false
					}
				  }
				},
			},
			data: {				
				datasets: [{
					fill: false,
					tension: 0.3,
					//backgroundColor: '#5c2df9',
					borderColor: '#1845e8',
					//color: '#6a737e',
					data: JSON.parse( wpauto_chart_obj.chart_data )
				}],
			},
		});
		
	}
	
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
					backgroundColor: '#1644EB',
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