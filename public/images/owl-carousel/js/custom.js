jQuery(document).ready(function(e) {

	
	/*-----------------------------------------------------------------------------------*/
	/*	Flex Slider 
	/*-----------------------------------------------------------------------------------*/
    if(jQuery().flexslider)
    {

        // Flex Slider for Homepage
		$('.flexslider').flexslider({
							animation: "fade",
							slideshowSpeed: 7000,
							animationSpeed:	1500,
							directionNav: true,
							controlNav: false,			
							keyboardNav: true				
						});


        // Remove Flex Slider Navigation for Smaller Screens Like IPhone Portrait
		$('.slider-wrapper').hover(function(){
										var mobile = $('body').hasClass('probably-mobile');
										if(!mobile)
										{
											$('.flex-direction-nav').stop(true,true).fadeIn('slow');
										}
									},function(){
										    $('.flex-direction-nav').stop(true,true).fadeOut('slow');
									});
    }




});







