/**
 * Javascript to handle AJAX based Pagination in open street map for Listing & Archive pages
 */
(function ($) {
	"use strict";

	$(document).on('click', '#properties-listing .rh_pagination > a', function (event) {
		event.preventDefault();

		$.ajax({

			url: ajaxurl,
			type: 'post',
			data: {
				action: 'inspiry_render_properties_on_google_map',
			},

			success: function ( propertiesData ) {
				var propertiesData = JSON.parse( propertiesData );
				inspiry_update_google_map( propertiesData );
			}
			
		});

	});

})(jQuery);