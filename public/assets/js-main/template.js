
(function($) { "use strict";


	//Navigation	

	$('ul.slimmenu').on('click',function(){
		var width = $(window).width(); 
		if ((width <= 959)){ 
			$(this).slideToggle();}	
	});	
	
	$('ul.slimmenu').slimmenu(
	{
		resizeWidth: '959',
		collapserTitle: '',
		easingEffect:'easeInOutQuint',
		animSpeed:'medium',
		indentChildren: true,
		childrenIndenter: '&raquo;'
	});


	//Full Page Scroll
	
		$(document).ready(function() {
			$('#fullpage').fullpage({
				sectionsColor: [],
				anchors: ['#home', '#work', '#about', '#blog', '#contact'],
				menu: '#menu-wrap',
				easing: 'easeInQuart',
				onLeave: function(index, nextIndex, direction){
					
					if(index == '1' && direction =='down'){
						$('#section1').find('.menu-background').delay(1000).animate({
							left: '0%'
						}, 800, 'easeOutExpo');
					}

					else if(index == '2' && direction == 'up'){
						$('#section1').find('.menu-background').delay(0).animate({
							left: '-100%'
						}, 800, 'easeOutExpo');
					}
					
					if(index == '2' && direction =='down'){
						$('#section1').find('.menu-background').delay(0).animate({
							left: '-100%'
						}, 800, 'easeOutExpo');
					}

					else if(direction == 'up'){
						$('#section1').find('.menu-background').delay(1000).animate({
							left: '0%'
						}, 800, 'easeOutExpo');
					}
				}
			});

		});	


		
			//Slider Revolution
			
				jQuery(document).ready(function() {
				
					
								
					jQuery('.tp-banner').show().revolution(
					{
						dottedOverlay:"none",
						delay:8000,
						startwidth:1260,
						startheight:700,
						hideThumbs:false,
						hideTimerBar:"on",
						
						navigationType:"bullet",
						navigationArrows:"none",
						
						touchenabled:"on",
						onHoverStop:"off",
						
						swipe_velocity: 0.7,
						swipe_min_touches: 1,
						swipe_max_touches: 1,
						drag_block_vertical: false,
												
						keyboardNavigation:"off",
						
						navigationHAlign:"center",
						navigationVAlign:"bottom",
						navigationHOffset:0,
						navigationVOffset:60,
								
						shadow:0,
						fullWidth:"off",
						fullScreen:"on",

						spinner:"spinner4",
						
						stopLoop:"off",
						stopAfterLoops:-1,
						stopAtSlide:-1,

						shuffle:"off",
						
						autoHeight:"off",						
						forceFullWidth:"off",		
					});
					
					
					
									
				});	//ready		
		
		
		
		

	/* Portfolio Sorting */


	jQuery(document).ready(function () { 
		(function ($) { 
		
		
			var container = $('#projects-grid');
			
			
			function getNumbColumns() { 
				var winWidth = $(window).width(), 
					columnNumb = 1;
				
				
				if (winWidth > 1500) {
					columnNumb = 3;
				} else if (winWidth > 1200) {
					columnNumb = 3;
				} else if (winWidth > 900) {
					columnNumb = 2;
				} else if (winWidth > 600) {
					columnNumb = 2;
				} else if (winWidth > 300) {
					columnNumb = 1;
				}
				
				return columnNumb;
			}
			
			
			function setColumnWidth() { 
				var winWidth = $(window).width(), 
					columnNumb = getNumbColumns(), 
					postWidth = Math.floor(winWidth / columnNumb);

			}
			
			$('#portfolio-filter #filter a').click(function () { 
				var selector = $(this).attr('data-filter');
				
				$(this).parent().parent().find('a').removeClass('current');
				$(this).addClass('current');
				
				container.isotope( { 
					filter : selector 
				});
				
				setTimeout(function () { 
					reArrangeProjects();
				}, 300);
				
				
				return false;
			});
			
			function reArrangeProjects() { 
				setColumnWidth();
				container.isotope('reLayout');
			}
			
			
			container.imagesLoaded(function () { 
				setColumnWidth();
				
				
				container.isotope( { 
					itemSelector : '.project-box', 
					layoutMode : 'masonry', 
					resizable : false 
				} );
			} );
			
			
		
			
		
			$(window).on('debouncedresize', function () { 
				reArrangeProjects();
				
			} );
			
		
		} )(jQuery);
	} );





	/* DebouncedResize Function */
		(function ($) { 
			var $event = $.event, 
				$special, 
				resizeTimeout;
			
			
			$special = $event.special.debouncedresize = { 
				setup : function () { 
					$(this).on('resize', $special.handler);
				}, 
				teardown : function () { 
					$(this).off('resize', $special.handler);
				}, 
				handler : function (event, execAsap) { 
					var context = this, 
						args = arguments, 
						dispatch = function () { 
							event.type = 'debouncedresize';
							
							$event.dispatch.apply(context, args);
						};
					
					
					if (resizeTimeout) {
						clearTimeout(resizeTimeout);
					}
					
					
					execAsap ? dispatch() : resizeTimeout = setTimeout(dispatch, $special.threshold);
				}, 
				threshold : 150 
			};
		} )(jQuery);

	
	/* Team Carousel */

	$(document).ready(function() {
	 
	  $("#owl-team").owlCarousel({
	 
		  navigation : false,
		  slideSpeed : 800,
		  paginationSpeed : 800,
		  singleItem:true
	 
	  });
	 
	});	

	
	/* Facts Carousel */
	
	$(document).ready(function() {
	 
	  $("#owl-facts").owlCarousel({
	 
		  navigation : false,
		  slideSpeed : 800,
		  paginationSpeed : 800,
		  singleItem:true
	 
	  });
	 
	});


	//Google map	
		
	/*global $:false */
		var map;
		$(document).ready(function(){"use strict";
		  map = new GMaps({
		disableDefaultUI: true,
		scrollwheel: false,
			el: '#map',
			lat: 44.8079692,
			lng: 20.4814703,
			zoom:14,
			draggableCursor: 'move', 
			draggingCursor: 'move'
		  });	  
		  map.drawOverlay({
			lat: map.getCenter().lat(),
			lng: map.getCenter().lng(),
			layer: 'overlayLayer',
			content: '<div class="overlay"></div>',
			verticalAlign: 'center',
			horizontalAlign: 'center'
		  });
			var styles = [
	  {
		
	"featureType": "landscape",
    "stylers": [
      { "visibility": "simplified" },
      { "color": "#f7f7f7" }
    ]
  },{
    "featureType": "poi",
    "stylers": [
      { "visibility": "simplified" },
      { "color": "#dbdbda" }
    ]
  },{
    "featureType": "road.highway",
    "stylers": [
      { "lightness": -68 },
      { "saturation": 100 },
      { "weight": 0.4 },
      { "color": "#808080" },
      { "visibility": "off" }
    ]
  },{
    "featureType": "road.arterial",
    "stylers": [
      { "visibility": "off" }
    ]
  },{
    "featureType": "transit.station",
    "stylers": [
      { "color": "#808080" },
      { "visibility": "off" }
    ]
  },{
    "featureType": "water",
    "stylers": [
      { "color": "#c2c2c2" }
    ]
  }
	];
			
			map.addStyle({
				styledMapName:"Styled Map",
				styles: styles,
				mapTypeId: "map_style"  
			});
			
			map.setStyle("map_style");	
	
	
		});	

		
	
})(jQuery);