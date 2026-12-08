jQuery(document).ready(function($) {
	var testimonialdatastart='<div id="tool_tip" class="TooltipBg"><span class="CloseBtn"><a href="javascript:;" onclick="$(\'.circuldiv\').tooltipster(\'hide\');"><i class="icon-cancel"></i></a></span>';
                        var testimonialdataend='<div class="clear"></div></div>';
                        var testimonial;
        $(".circuldiv").tooltipster({
        content: '<div>Loading...</div>',
        contentAsHTML:true,
        animation:'fade',
        onlyOne:true,
        position:'bottom',
        interactive: true,
        functionBefore:function(origin, continueTooltip) {
        continueTooltip();
        
        if(origin.attr('id') == "" || origin.attr('id') == undefined){
             $('.circuldiv').tooltipster('hide', function() {
        
      });
        } else
        {
            
            var page_url=site_path+"index.php?action=gettooltipdata&clientid="+origin.attr('id');
        
            if (origin.data('ajax') !== 'cached') {
                $.ajax({
                    type: 'POST',
                    url: page_url,
                    success: function(data) {
                      
                        data = testimonialdatastart+data+testimonialdataend;
                        origin.tooltipster('content',data).data('ajax', 'cached');
                    }
                });
            }
        }
        
	

        }
    });
    
    
     
	
// tabs
$('ul.tabs').each(function(){
					// For each set of tabs, we want to keep track of
					// which tab is active and it's associated content
					var $active, $content, $links = $(this).find('a');

					// If the location.hash matches one of the links, use that as the active tab.
					// If no match is found, use the first link as the initial active tab.
					$active = $($links.filter('[href="'+location.hash+'"]')[0] || $links[0]);
					$active.addClass('active');
					$content = $($active.attr('href'));

					// Hide the remaining content
					$links.not($active).each(function () {
						$($(this).attr('href')).hide();
					});

					// Bind the click event handler
					$(this).on('click', 'a', function(e){
						// Make the old tab inactive.
						$active.removeClass('active');
						$content.hide();

						// Update the variables with the new link and content
						$active = $(this);
						$content = $($(this).attr('href'));

						// Make the tab active.
						$active.addClass('active');
						$content.show();

						// Prevent the anchor's default click action
						e.preventDefault();
					});
					
					
});



	
//recent work slider start	
  var si = $('#RecentWork').royalSlider({
    addActiveClass: true,
    arrowsNav: true,
    controlNavigation: 'none',
    autoScaleSlider: true, 
	autoScaleSliderWidth:1160,     
    autoScaleSliderHeight:590, //625
	imageScalePadding: 0,	
    loop: true,
    fadeinLoadedSlide: false,
    globalCaption: false,
    keyboardNavEnabled: true,
    globalCaptionInside: false,
	arrowsNavAutoHide:true,
	sliderDrag:false,
	visibleNearby: {
      enabled: true,
      center: true,
	  centerArea: 0.685,
      navigateByCenterClick: true,
	  breakpoint:0,
      breakpointCenterArea:0.9,
    }	
   }).data('royalSlider');

// in the press slider
 $('#Newsroom').royalSlider({
	 addActiveClass: true,
	 sliderDrag:false,
	autoHeight: true,
    arrowsNav: true,
    fadeinLoadedSlide: false,
    controlNavigationSpacing: 0,
    controlNavigation: 'tabs',
    imageScaleMode: 'none',
    imageAlignCenter:false,
    loop: true,
    loopRewind: true,
    numImagesToPreload: 6,
    keyboardNavEnabled: true,
    usePreloader: false
	});

  
// scroll to top
//if ($().UItoTop) {
//
//        $().UItoTop({
//            scrollSpeed:900
//        });
//
//    }


//language Switcher
$('#polyglotLanguageSwitcher').polyglotLanguageSwitcher({effect:'fade',testMode:true,onChange:function(evt){}})

if(!/Android|iPhone|iPad|BlackBerry/i.test(navigator.userAgent))
{
    $("#call_1").attr("href", "javascript:;");
    $("#call_11").attr("href", "javascript:;");
}
else
{
    $("#call_1").attr("href", "tel:"+$("#call_1").text());
    $("#call_11").attr("href", "tel:"+$("#call_11").text());
}

var isiPad = navigator.userAgent.match(/iPad/i);	

// accordion

				
$(window).resize(function() {
        // This will fire each time the window is resized:
	
	
		 
			
        if($(window).width() <=767) {
            // if small or equal
			
$('.circuldiv').tooltipster('disable');
			  <!--for home page location in mobile-->

			$('.LocDetail').css('display','none');
			$('.LocOpen').css('display','block');
			
			
			$('#Location h3').click(function(e){
					e.preventDefault();
					$('.LocDetail').css('display','none');
					$(this).closest('li').find('.LocDetail').slideToggle();
					$(this).closest('li').find('.LocDetail').not(':animated').slideToggle();
				});

				
         }
		 else{
			 $('.LocDetail').css('display','block');
			 $('.circuldiv').tooltipster('enable');
		 }

    }).resize(); // This will simulate a resize to trigger the initial run.
	

 $(".SubLink3").click(function(){
	$(".SubLinkTxt3").slideToggle('slow');
	if($(".SubLink3").hasClass("Open")){
		$(".SubLink3") .removeClass('Open');
	}
	else{$(".SubLink3").addClass('Open');}

});
	
 $(".SubLink2").click(function(){
	$(".SubLinkTxt2").slideToggle('slow');
	if($(".SubLink2").hasClass("Open")){
		$(".SubLink2") .removeClass('Open');
	}
	else{$(".SubLink2").addClass('Open');}

});

 $(".SubLink1").click(function(){
	$(".SubLinkTxt1").slideToggle('slow');
	if($(".SubLink1").hasClass("Open")){
		$(".SubLink1") .removeClass('Open');
	}
	else{$(".SubLink1").addClass('Open');}

});
	
$(".SubLink5").click(function(){
	$(".SubLinkTxt5").slideToggle('slow');
	if($(".SubLink5").hasClass("Open")){
		$(".SubLink5") .removeClass('Open');
	}
	else{$(".SubLink5").addClass('Open');}

});

});


		


 ddsmoothmenu.init({
                mainmenuid: "smoothmenu1", //menu DIV id
                orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
                classname: 'ddsmoothmenu', //class added to menu's outer DIV
                //customtheme: ["#1c5a80", "#18374a"],
                contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
            })
			
		  /*----------------------------------------------------*/
            /*	Mobile Navigation
        /*----------------------------------------------------*/
            
            var jPanelMenu = {};
            
            
            
            $(document).ready(function(){
                     
                $('pre').each(function(i, e) {hljs.highlightBlock(e)});

                jPanelMenu = $.jPanelMenu({
                    menu: '#responsive',
                    animated: false,
                    keyboardShortcuts: true
                    
                });
                jPanelMenu.on();

                $(document).on('click',jPanelMenu.menu + ' li a',function(e){
                    
                    if ( jPanelMenu.isOpen() && $(e.target).attr('href').substring(0,1) == '#' ) { jPanelMenu.close(); }
                    
                });
                
                $(document).on('touchend','.menu-trigger',function(e){
                    jPanelMenu.triggerMenu();
                    e.preventDefault();
                    return false;
                });
                $('.BackButton').click(function(e) {
                    jPanelMenu.close();
                    
                });
				
                $(window).resize(function(e){
                   
                    if($(window).width()>1000){
                      jPanelMenu.close();  
                    };
                   
                    
                });
                $('#jPanelMenu-menu').removeClass('sf-menu');
                $('#jPanelMenu-menu ul').removeAttr('style');
                
            });

    

        <!--MOBILE NAVIGATION END-->
		