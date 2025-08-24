
function wpauto_get_cookie(cname) {
	let name = cname + "=";
	let decodedCookie = decodeURIComponent(document.cookie);
	let ca = decodedCookie.split(';');
	for(let i = 0; i <ca.length; i++) {
		let c = ca[i];
		while (c.charAt(0) == ' ') {
			c = c.substring(1);
		}
		if (c.indexOf(name) == 0) {
			return c.substring(name.length, c.length);
		}
	}
	return "";
}	
function wpauto_set_cookie(cname, cvalue, exdays) {
	const d = new Date();
	d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
	let expires = "expires="+d.toUTCString();
	document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function get_ai_timer_loader() {
	return '<svg enable-background="new 0 0 100 100"id=L2 version=1.1 viewBox="0 0 100 100"x=0px xml:space=preserve xmlns=http://www.w3.org/2000/svg xmlns:xlink=http://www.w3.org/1999/xlink y=0px><circle cx=50 cy=50 fill=none r=48 stroke=#fff stroke-miterlimit=10 stroke-width=4></circle><line fill=none stroke=#fff stroke-linecap=round stroke-miterlimit=10 stroke-width=4 x1=50 x2=85 y1=50 y2=50.5><animateTransform attributeName=transform dur=2s from="0 50 50"repeatCount=indefinite to="360 50 50"type=rotate></animateTransform></line><line fill=none stroke=#fff stroke-linecap=round stroke-miterlimit=10 stroke-width=4 x1=50 x2=49.5 y1=50 y2=74><animateTransform attributeName=transform dur=15s from="0 50 50"repeatCount=indefinite to="360 50 50"type=rotate></animateTransform></line></svg>';
}

(function( $ ) {
	
	var wpauto_getUrlParameter = function wpauto_getUrlParameter(sParam) {
		var sPageURL = window.location.search.substring(1),
			sURLVariables = sPageURL.split('&'),
			sParameterName,
			i;

		for (i = 0; i < sURLVariables.length; i++) {
			sParameterName = sURLVariables[i].split('=');

			if (sParameterName[0] === sParam) {
				return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
			}
		}
		return false;
	};
	
	$(document).ready(function(){
		
		// pro popup
		wpauto_pro_popup();
		
		$(document).find('.wpauto-create-campaign, a[href="#wpauto-new-campaign"]').on("click", function(e){
			e.preventDefault();
			$(document).find(".wpauto-campaign-selection").addClass("active");
			return false;
		});
		
		// sticky menu
		$(document).find(".wpauto-seo-admin-content-wrap .wpauto-sticky-tab a").on( "click", function(event) {
			event.preventDefault();
			let _menu_id = $(this).data("id");
			
			if( $(this).hasClass("wpauto-seo-save-settings") ) {
				$("body").addClass("wpauto-loading");
				$.ajax({
					type: "POST",
					url: ajaxurl,
					data: $("#wpauto-seo-settings-form").serialize(),
					success: function (data) {
						/*if( data.status == 'success' ){
							$("body").removeClass("wpauto-loading");
						}*/
						$(document).find(".wpauto-save-complete-animation").remove();
						let _ani_svg = '<div class=wpauto-save-complete-animation><div class=wpauto-animation-ctn><div class="icon icon--order-success svg"><svg height=154px width=154px xmlns=http://www.w3.org/2000/svg><g fill=none stroke=#22AE73 stroke-width=2><circle cx=77 cy=77 r=72 style=stroke-dasharray:480px,480px;stroke-dashoffset:960px></circle><circle cx=77 cy=77 r=72 style=stroke-dasharray:480px,480px;stroke-dashoffset:960px fill=#22AE73 id=colored></circle><polyline class=st0 points="43.5,77.8 63.7,97.9 112.2,49.4 "stroke=#fff stroke-width=10 style=stroke-dasharray:100px,100px;stroke-dashoffset:200px /></g></svg></div></div></a>';
						$("body").append(_ani_svg);
						setTimeout( function(){ 
							$(document).find(".wpauto-save-complete-animation").fadeOut(350);
						}, 1500 );	
					},error: function(xhr, status, error) {
						console.log("failed");						
					}, complete: function () {
						$("body").removeClass("wpauto-loading");
					}
				});
			} 
			if( _menu_id ) {
				//$(document).find("#wpauto-"+ _menu_id +"-settings").scrollTop( 50 );
				$('html, body').animate({
					scrollTop: $(document).find("#wpauto-seo-"+ _menu_id +"-settings").offset().top - 50
				}, 'slow');
				return false;
			}
		});	
		
		$(document).find(".wpauto-close-campaign-window").on("click", function(e){
			e.preventDefault();
			$(document).find(".wpauto-campaign-selection").removeClass("active");
			return false;
		});
		
		$(document).find(".wpauto-campaign-selection li.wpauto-type-grid").on("click", function(){
			
			let _ctype = $(this).data("campaign"); console.log(_ctype);
			let _loader_svg = get_ai_timer_loader();
			
			$(document).find(".wpauto-campaign-selection-inner").addClass("processing");
			$(document).find(".wpauto-campaign-selection-inner").html(_loader_svg);
			
			$.ajax({
				type: "POST",
				dataType: 'json',
				url: ajaxurl,
				data: {
					action: 'wpauto_create_campaign',
					nonce: aip_gen_obj.nonce,
					type: _ctype
				},
				success: function (data) {
					if( data.status == 'success' ) {
						window.location.href = data.redirect;
					}
				},
				error: function(xhr, status, error) {
				}
			});
			
		});
				
	});
	
	$(window).load(function(){
		var aip_campaign = wpauto_getUrlParameter('aip_campaign');
		if( aip_campaign ) {
			$(document).find(".wp-has-current-submenu li.current").removeClass("current");
			$(document).find('a[href="#wpauto-new-campaign"]').parent("li").addClass("current");
		}
	});

	function wpauto_pro_popup() {
		
		$(document).find('.wpauto-pro-popup, #toplevel_page_wpauto ul.wp-submenu li:last-child a, #toplevel_page_wpauto ul.wp-submenu li:nth-child(3) a, li[data-id="wpauto-pro"], a.wpauto-row-meta-pro-link').on("click", function( e ){
			
			e.preventDefault();
		
			$.confirm({
				title: 'WPAuto Pro - Create Content Like a Pro!',
				content: '<p>With WPAuto Pro, automate high-quality content using ChatGPT, OpenRouter’s 300+ AI models, Gemini, Claude, Grok, Amazon AI, RSS feeds, or from almost any website.</p><div class="wpauto-popup-row"><div class="wpauto-media"><img src="'+ aip_gen_obj.assets +'images/gift.png" /><div class="wpauto-media-body"><h4>Special Offer:</h4>Get <strong>20%</strong> Discount today!</div></div><div class="wpauto-media"><img src="'+ aip_gen_obj.assets +'images/tag.png" /><div class="wpauto-media-body"><h4>Use Coupon Code:</h4><strong class="wpauto-coupon-code">20OFF <span class="wpauto-copy-coupon" style="cursor:pointer;display:inline-flex;align-items:center;margin-left:6px;position:relative;">'
+ '<svg class="wpauto-copy-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>'
+ '<svg class="wpauto-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><polyline points="20 6 9 17 4 12"></polyline></svg>'
+ '<span class="wpauto-tooltip" style="display:none;position:absolute;bottom:125%;left:50%;transform:translateX(-50%);background:#222;color:#fff;padding:3px 8px;border-radius:4px;font-size:12px;white-space:nowrap;z-index:10;">Copy coupon code</span>'
+ '</span></strong></div></div></div><p>Upgrade now to unlock the full power of AI.</p><p class="wpauto-upgrade-blk-a"><a href="http://aipublish.com/" target="_blank" class="wpauto-popup-btn"><img src="'+ aip_gen_obj.assets +'images/crown.png" />Upgrade Today!</a><a href="https://aipublish.com/features/" target="_blank" class="wpauto-popup-btn">View All Features</a></p>',
				columnClass: 'wpauto-pro-popup-col wpauto-pro-popup-alert wide',
				closeIcon: true,
				buttons: {
					pro: {
						btnClass: 'wpauto-btn',
						text: '<i class="aip-crown"></i> Get Pro',
						action: function () {
							window.location.redirect = 'http://aipublish.com/';
						},
						isHidden: true						
					},
					cancel: {
						btnClass: 'wpauto-btn',
						text: 'Close',
						action: function () {},
						isHidden: true
					},
				}
			});
			
			return false;
			
		});
		
	}
	
	// Tooltip logic for copy icon
	$(document).on('mouseenter', '.wpauto-copy-coupon', function() {
    $(this).find('.wpauto-tooltip').fadeIn(100);
});
$(document).on('mouseleave', '.wpauto-copy-coupon', function() {
    var $tooltip = $(this).find('.wpauto-tooltip');
    $tooltip.text('Copy coupon code');
    $tooltip.fadeOut(100);
});

$(document).on('click', '.wpauto-copy-coupon', function() {
    var $strong = $(this).closest('.wpauto-coupon-code');
    var code = $strong.contents().filter(function(){ return this.nodeType === 3; }).text().trim();
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code);
    } else {
        var temp = $('<input>');
        $('body').append(temp);
        temp.val(code).select();
        document.execCommand('copy');
        temp.remove();
    }
    // Visual feedback: swap icons
    var $copyIcon = $(this).find('.wpauto-copy-icon');
    var $checkIcon = $(this).find('.wpauto-check-icon');
    $copyIcon.hide();
    $checkIcon.show();
    var $tooltip = $(this).find('.wpauto-tooltip');
    $tooltip.text('Copied!').show();
    $(this).attr('aria-label', 'Copied!');
    setTimeout(() => {
        $copyIcon.show();
        $checkIcon.hide();
        $tooltip.text('Copy coupon code').fadeOut(100);
        $(this).attr('aria-label', 'Copy coupon code');
    }, 1500);
});
	
})( jQuery );