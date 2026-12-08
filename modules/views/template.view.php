<!doctype html>

<html xmlns="http://www.w3.org/1999/xhtml" xmlns:og="http://ogp.me/ns#" xmlns:fb="https://www.facebook.com/2008/fbml">

<head>

<?php

// $nama_folder = "http://localhost/ocanai2019";

// //$nama_folder = "http://www.ocanai.com";

// $url = explode("/",$_SERVER["REQUEST_URI"]);

?>

<!-- Basic Page Needs

  ================================================== -->



<meta property="og:image" content="http://ocanai.co.id/resources/images/banner/plain.png"/>

<meta property="og:title" content="Ocanai Indonesia"/>

<meta property="og:type" content="IT Compnay"/>

<meta property="og:url" content="http://ocanai.co.id"/>

<meta property="og:site_name" content="Ocanai Indonesia"/>

<meta property="fb:admins" content="info@ocanai.co.id"/>

<meta property="og:description" content="Ocanai Indonesia Web Design and Development Company offers professional web design solutions globally. Call us or Email us to make your online identity more creative and unique."/>



<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Web Design Company - Professional Web Development Service Provider</title>

<meta name="description" content="Ocanai Indonesia Web Design and Development Company offers professional web design solutions globally. Call us or Email us to make your online identity more creative and unique.">

<meta name="keywords" content="IT Consultant Batam, Software House Batam, Batam Application Developer, Batam Mobiel Developer, Batam Automation System, IT Support Batam, Web Design Services, Batam, Web Development Company, Web Solutions Provider, Software Solutions, Web Design Company, Web Design, Professional Web Development, Ocanai Indonesia Batam">

<!-- Mobile Specific Metas

  ================================================== -->

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<meta name="description" content="Ocanai Web Design, Call us to .">

<meta name="keywords" content="Web Design Services, Web Development Company, Web Solutions Provider, Software Solutions, Web Design Company, Web Design, Professional Web Development">

<!--<link rel="author" href="https://plus.google.com/116922272149225983971" />

<link href="https://plus.google.com/103369940897306337311" rel="publisher" />-->

<!-- CSS================================================== -->

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/Default.css">

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/Theme.css">

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/Structure.css">

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/jquery.bxslider.css">

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/jquery.fancybox.css">

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/tooltipster.css">

<!-- Favicons================================================== -->

<!-- For iPhone 4 -->

<link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?php echo PATH; ?>/resources/images/apple-touch-icon-114x114.png">

<!-- For iPad 1-->

<link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?php echo PATH; ?>/resources/images/apple-touch-icon-72x72.png">

<!-- For iPhone 3G, iPod Touch and Android -->

<link rel="apple-touch-icon-precomposed" href="<?php echo PATH; ?>/resources/images/apple-touch-icon.png">

<!-- For Nokia -->

<link rel="shortcut icon" href="<?php echo PATH; ?>/resources/images/apple-touch-icon.png">

<!-- For everything else -->

<link rel="icon" type="image/x-icon" href="<?php echo PATH; ?>/resources/images/favicon.ico">

<!-- jquery================================================== -->

<!--common js for all pages-->



<script src="<?php echo PATH; ?>/resources/js/jquery-1.9.1.min.js"></script>

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/jquery.alerts.js"></script>

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/js/css/jquery.alerts.css"/>

<script src="<?php echo PATH; ?>/resources/js/lazyload.js"></script>

<script src="<?php echo PATH; ?>/resources/js/ddsmoothmenu.js"></script>

<script src="<?php echo PATH; ?>/resources/js/jquery.jpanelmenu.js"></script>

<script src="<?php echo PATH; ?>/resources/js/jquery.polyglot.language.switcher.js"></script>

<script src="<?php echo PATH; ?>/resources/js/jquery.ui.totop.js"></script>

<script class="rs-file" src="<?php echo PATH; ?>/resources/js/jquery.royalslider.min.js"></script>

<script class="rs-file" src="<?php echo PATH; ?>/resources/js/master.js"></script>

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/ajaxfunctions.js"></script>

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/jquery.mousewheel.min.js"></script>

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/jquery.mCustomScrollbar.min.js"></script>





<script src="<?php echo PATH; ?>/resources/js/floating-1.12.js"></script>



<script src="<?php echo PATH; ?>/resources/js/scranimate.js"></script>

<script>

jQuery(document).ready(function($) {

$('.animate, .scranimate, .triggerAnimation').scranimate();

});

</script>

<!--ie script start-->

<script src="<?php echo PATH; ?>/resources/js/jquery.bxslider.min.js"></script>

<script type="text/javascript">

var isiPad = navigator.userAgent.match(/iPad/i);

	var ie = /MSIE (\d+)/.exec(navigator.userAgent);

        ie = ie? ie[1] : null;

        if(ie && ie <= 9){

		var script = document.createElement( 'script' );

		script.type = 'text/javascript';

		script.src = '<?php echo PATH; ?>/resources/js/html5.js';

		$("head").append(script);

}

</script>

<script type="text/javascript">

$(document).ready(function(){

	var ie = /MSIE (\d+)/.exec(navigator.userAgent);

ie = ie? ie[1] : null;

if(ie && ie == 9){

		//alert("ie9");

		$('head').append("<link href='<?php echo PATH; ?>/resources/css/ie9.css' rel='stylesheet' type='text/css' />");

}

if(ie && ie == 8){

		//alert("ie8");

		$('head').append("<link href='<?php echo PATH; ?>/resources/css/ie8.css' rel='stylesheet' type='text/css' />");

}

if(ie && ie == 7){



		//alert("ie7");

		$('head').append("<link href='<?php echo PATH; ?>/resources/css/ie7.css' rel='stylesheet' type='text/css' /><style type='text/css'>.buorg{display:block}</style>");

		$('head').append("<link href='<?php echo PATH; ?>/resources/css/fontello-ie7.css' rel='stylesheet' type='text/css' />");

}



$('.RightFixBanner a.HelpBtn').on({

        click: function(e) {

            e.preventDefault();

            var RightFixBanner = $(this).closest('.RightFixBanner');



            if (RightFixBanner.hasClass('open')) {

                RightFixBanner.animate({'right': '0'}, 300, function() {

                    RightFixBanner.removeClass('open');

                });

            } else {

                RightFixBanner.animate({'right': '-215'}, 300, function() {

                    RightFixBanner.addClass('open');

                });

            }

        }

 });



});

</script>

<!--ie script close-->

<!--common js for all pages-->

<script src="<?php echo PATH; ?>/resources/js/OcanaiFunction.js"></script>

<!-- Start for popup -->

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/popup/dragme.js"></script>

<script type="text/javascript" src="<?php echo PATH; ?>/resources/js/popup/popup.js"></script>

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/js/popup/general.css" />

<!-- End for popup -->

<!--for client section tooltip-->

<script src="<?php echo PATH; ?>/resources/js/jquery.tooltipster.js"></script>

<!--banner slider/layer slider start-->

<script src="<?php echo PATH; ?>/resources/js/greensock.js" type="text/javascript"></script>

<script src="<?php echo PATH; ?>/resources/js/layerslider.transitions.js" type="text/javascript"></script>

<script src="<?php echo PATH; ?>/resources/js/layerslider.kreaturamedia.jquery.js" type="text/javascript"></script>

<!--for intro section start-->

<script src="<?php echo PATH; ?>/resources/js/waypoints.js"></script>

<script>

function getCookie(cname)

{

var name = cname + "=";

var ca = document.cookie.split(';');

for(var i=0; i<ca.length; i++)

  {

  var c = ca[i].trim();

  if (c.indexOf(name)==0) return c.substring(name.length,c.length);

}

return "";

}

    jQuery(document).ready(function($) {

if(getCookie("scroll_show") == "false")

{

     $('.Intro').css('display','none') ;

     $('#top').addClass('iHeader');

} else {

     $('.Intro').css('display','block') ;

}

//lazy load

$('img.lazy').lazyload();

 // Set and Stop Intro Interval

    var nInterval = setInterval(function () {

        $('#scrollTrigger').click();

    }, 25000);

    function stopNInterval() {

        clearInterval(nInterval);

    }

    // Set Intro Height Width

    var setIntroHeightWidth = (function (e) {

        var w = $(window).width();

        var h = $(window).height();

        // alert(w + " , " + h);

        $('#netcluesIntro,#netcluesIntro .introText,#netcluesIntro_b').width(w).height(h);



    });

	// Set Intro Height Width on Resize

    $(window).resize(function (e) {

        setIntroHeightWidth();



    });

	setIntroHeightWidth();

        $('#netcluesIntro_b').waypoint(function (direction) {

            $("#netcluesIntro_b, #netcluesIntro_b .introText, #netcluesIntro_c").toggleClass("scroll", direction === "down");

            $("#netcluesIntro_b, #netcluesIntro_b .introText, #netcluesIntro_c").toggleClass("fixed", direction === "up");

		});



		$('#netcluesIntro_c').waypoint(function (direction) {

		$("#top.omnipresent").toggleClass("filled-in", direction === "down")

		}, { offset: 80});



		$('#netcluesIntro').waypoint(function (direction) {

            $("#scrollTrigger").toggleClass("stFilledOut", direction === "down")

			if (nInterval != null) {stopNInterval();}

        }, { offset: - 105});

	// Set Intro Height Width on Resize

    $('#scrollTrigger').click(function () {

      document.cookie="scroll_show=false";

// For Request Cookie

if(getCookie("show_popup")!='false'){

    var nIntervalpop = setInterval(function () {

        request_proposal_popup("auto");

        clearInterval(nIntervalpop);

    }, 3000);

}



var date = new Date();

date.setTime(date.getTime()+(1*24*60*60*1000));

var expires = "; expires="+date.toGMTString();

document.cookie = "show_popup=false"+expires+"; path=/";

// For Request Cookie

        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {

            var target = $(this.hash);

            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');

            if (target.length) {

                $('html,body').animate({

                    scrollTop: target.offset().top

                }, 2500);

                if (nInterval != null) {

                    stopNInterval();

                }

                    return false;

            }

        }

    });

//close intro section



jQuery("#BannerSlider").layerSlider({

			pauseOnHover: false,

			autoPlayVideos: false,

			touchNav: true,

			navPrevNext: true,

			thumbnailNavigation: "disabled"

});

if(getCookie("show_popup") != 'false'){



}

//Start for get screen resolution

$(function() {



});



$('.MakeOver').bxSlider({



  minSlides: 2,

  maxSlides:4,

  slideWidth:277,

  slideMargin: 20,

  infiniteLoop:false,

  pager:false,

  hideControlOnEnd:true,

  moveSlides:1



});



});

</script>

<script type="text/javascript">

    function hide_countrypanel(){

        $('.toppopup').slideUp('slow');

        $('.top-brd-bg').slideUp('slow');

        $('.Banner').css('padding-top','100px');

    }



    // Start for open message popup

    function OpenMessagePopup(){

        var var_hight=426;

        var var_width=536;

        jQuery('#popupContact').load("http://www.ocanai.com/fronthome/message_popup",after_load_complete(var_hight,var_width));

    }

    function specification_popup(){

        var var_hight=426;

        var var_width=536;

        jQuery('#popupContact').load("http://www.ocanai.com/services/specification_popup",after_load_complete(var_hight,var_width));

    }

    function templates_popup(){

        var var_hight=426;

        var var_width=536;

        jQuery('#popupContact').load("http://www.ocanai.com/services/templates_popup",after_load_complete(var_hight,var_width));

    }

        </script>



<script src="<?php echo PATH; ?>/resources/js/jquery.royalslider.min.js"></script>

<script>



//for befor after page

floatingMenu.add('floatdiv',

    {

        targetTop:100,

        prohibitXMovement: true,

        snap: true

    });





</script>

</head>

<body>



<div id="wrapper">

        <div id="popupContact" style="z-index:999999;" class="dragme"></div>

        <div id="backgroundPopup" style="z-index: 9999999; height:100%;"></div>

        <div id="backgroundloader" style="z-index:999999;display:none;left:100px;top:100px;"></div>

        <div id="dvprocessing" style="z-index:999999;display:none;opacity: .7;background: #000;position: fixed;">

            <div class="UpdateProgress123" id="loadertext">

             <div class="load" style="margin: 28% 0 0 50%;">

                <img alt="Loading" src="<?php echo PATH; ?>/resources/images/loader.gif" style="max-width:100%;"/>

             </div>

            </div>

        </div>

        <div id="dimmer" class="dimmer" style="z-index:13;display:none"> </div>

        <script>

jQuery(document).ready(function($) {



   // scroll to top

if ($().UItoTop) {



        $().UItoTop({

            scrollSpeed:900

        });



    }

});

</script>

<div>

<!--for ie7 and 8 note start-->

<div id="buorg" class="buorg">

  <div class="buorg01"> <img src="<?php echo PATH; ?>/resources/images/dialog-warning.gif" class="buorg-img" alt="Warning">&nbsp;

    <div class="buorg02"> <strong>For a better experience on <i>Ocanai,</i></strong> <a href="http://www.ocanai.com/update-your-browser" class="buorg03"  style="cursor:pointer" ><strong>&nbsp;update your browser.</strong></a> </div>

  </div>

</div>

<!--for ie7 and 8 note end-->



<div class="omnipresent ">

  <div id="top" class="omnipresent">

 <script type="text/javascript">

//<![CDATA[

$(document).ready(function(){

setTimeout(function () {

        $('.toppopup').slideUp('slow');

        $('.top-brd-bg').slideUp('slow');

        $('.Banner').css('padding-top','100px');

    },20000);

});

//]]>

</script>



<header>

<div id="nav_items">

<div class="TopBlackBox">

<div class="top-brd-bg" style="display:none;">

<div class="topPopupBox iphone row">

<div class="toggle02" onclick="javascript:hide_countrypanel();">Close <i class="icon-cancel"></i></div>

<div class="toppopup">

You've selected the Global Region. Would you like to make this your default Region?   <a title="Yes" onclick="setCountryId('Y','117');">Yes</a> | <a title="No" onclick="hide_countrypanel();">No</a>

</div>

<div class="clear"></div>

</div>

<div class="clear"></div>

</div>

<div class="container">

<section class="row">

<div class="region iphone">Batam - Kepulauan Riau</div>

<ul>

<li class="phone first">

	<!--<a id="call_1"><i class="icon-phone"></i><span>+62 81318575651</span></a>-->

</li>



<li class="country-combo">

<div id="polyglotLanguageSwitcher">

        <form action="get">

            <select id="polyglot-language-options" class="iphone">

							<option id="us" selected="selected" value="1" >English</option>

            	<option id="ca" value="2" >Indonesia</option>

            </select>

        </form>

</div>

</li>

</ul>

</section>

</div>

<div class="clear"></div>

</div>





<div class="TopGlowBg">

<div class="container">

<section class="row">

<span itemscope="">

<a title="Ocanai - Best Partner" class="HeaderLogo" href="<?php echo PATH; ?>/" itemprop="url">

<img alt="Ocanai - Best Partner" src="<?php echo PATH; ?>/resources/images/logo.png" itemprop="logo">

<meta  itemprop="name" content="Ocanai - Best Partner">

</a>

</span>

<div id="mobile-navigation"> <a href="#menu" class="menu-trigger"><i class="icon-menu"></i></a> </div>



<nav id="smoothmenu1" class="ddsmoothmenu" role="navigation">

        <ul id="responsive">

<!-- BEGIN MENU CONTAINER -->

        <!-- BEGIN MENU -->

<li class="">

<a class="Blue" title="Services"><span>Services</span> </a>

    <ul class="mega-menu Blue">

      <li><a href="<?php echo PATH; ?>/web" title="Web" >Web Development</a></li>

      <li><a href="<?php echo PATH; ?>/mobile" title="Mobile" >Mobile Development</a><li>

			<li><a href="<?php echo PATH; ?>/software" title="Software" >Software Development</a></li>

			<li><a href="<?php echo PATH; ?>/webhost" title="Web Hosting & Maintanance">Hosting & Maintanance</a></li>

      <li><a href="<?php echo PATH; ?>/itconsultan" title="IT Consultan" >IT Consultan</a></li>

      <!-- <li><a href="<?php echo PATH; ?>/itsupport" title="IT Support" >IT Support</a></li> -->

    </ul>

  </li>

  <li class="">

    <a href="<?php echo PATH; ?>/client" class="Yellow" title="Clients"><span>Clients</span></a>

  </li>

  <!-- <li class="">

   <a class="LightGreen" href="<?php echo PATH; ?>/company" title="Company"><span>Company</span></a>

			  <ul class="mega-menu LightGreen">

			    <li><a href="<?php echo PATH; ?>/about-us" title="About Us" >About Us</a></li>

			    <li><a href="<?php echo PATH; ?>/our-team" title="Our Team" >Our Team</a></li>

			  </ul>

	</li> -->

                        <li class="">



                                <a href="<?php echo PATH; ?>/contact" class="Green" title="Contact"><span>Contact</span>

                                </a>

                        </li>

 <!-- END MENU -->

        </ul>

    </nav>

</section>

<div class="clear"></div>

</div>

</div>

</div>

</header> </div>

</div>



<?php

		$view = new View($viewName);

		$view->bind('data', $data);

		$view->forceRender();

?>



<div id="pagingprocessing" style="z-index:999999;display:none; margin: 0 0 0 47%;">

                <img alt="Loading" src="<?php echo PATH; ?>/resources/images/loader-new.GIF" style="max-width:100%;"/>

                <img alt="Loading" src="<?php echo PATH; ?>/resources/images/loading-text-1.png"/>

</div>







<footer>

<section class="footer_bg">

	<section class="container section">

    		<!-- Left start -->



            <div class="ftr_left">

            	<h5 class="F-Title">Services</h5>

            	<ul class="services_nav">

                <li class=""><a href="<?php echo PATH; ?>/web" title="Web"><span class="WebDIcon"></span><h6>Web</h6></a></li>

                <li class=""><a href="<?php echo PATH; ?>/mobile" title="Mobile"><span class="MobIcon"></span><h6>Mobile</h6></a></li>

                <li class=""><a href="<?php echo PATH; ?>/software" title="Software"><span class="SoftIcon"></span><h6>Software</h6></a></li>

                </ul><ul class="services_nav">

                <li class=""><a href="<?php echo PATH; ?>/itconsultan" title="Open CMS"><span class="OCMSIcon"></span><h6>IT Consultan</h6></a></li>

                <li class=""><a href="<?php echo PATH; ?>/webhost" title="e-Commerce"><span class="DomainIcon"></span><h6>Web Hosting & Maintanance</h6></a></li>

                <!-- <li class=""><a href="<?php echo PATH; ?>/itsupport" title="Graphic"><span class="GrpahicsIcon"></span><h6>IT Support</h6></a></li></ul>                 <div class="clear"></div> -->

                <!--<form id="footer_newslatter" method="post" onsubmit="return insert_newslatterleads('http://www.netclues.com');">

                    <div>

                        <div class="F-Sub-Title">SIGN UP FOR NEWSLETTER</div>

                        <div class="search_bg">

                            <a class="footer_mail_icn"><i class="icon-mail"></i></a>

                            <input type="text" id="var_newslatterleads" class="inp_serch"  name="var_newslatterleads" value="" placeholder="enter your email address">



                            <button class="inp_go">Go</button>

                        </div>

                    </div>

                </form>-->

            </div>



            <!-- Left End -->



            <!-- Right start -->

            <div class="ftr_right">

                            	<div class="CallUs">

            	<div class="F-Sub-Title">Questions?</div>

                <div class="Got_title">Got a question or comment?</div>

                                <!--<a class="ph_icn" id="call_11"><i class="icon-phone"></i><h5 class="ph_footer">+62 81318575651</h5></a>-->
																<span class="sale_emil"></span>
																<span class="sale_emil" style="color:#09F;">info@ocanai.com</span>

									</div>



                   <div class="clear"></div>



            </div>

            <!-- Right End -->

            <div class="clear"></div>

            <div class="fotter_brd"></div>

            <div class="clear"></div>

            <div class="footer_last_part">

            	<div class="copy_part">

              Copyright  &copy; 2014 - <?php echo date("Y"); ?> Ocanai - Web Design, Development, Maintanance, Consultan

                    <div class="clear"></div>

							Location: <a href="<?php echo PATH; ?>/ky">Batam City</a>

                 </ul>

                </div>

            </div>

<script type="text/javascript">

    next_data_url = '';

    prev_data_url = '';

</script>

    </section>

</section>

</footer>





</div><!--close wrapper-->





</div>

<script type="text/javascript">



var _gaq = _gaq || [];

_gaq.push(['_setAccount', 'UA-15773480-6']);

_gaq.push(['_trackPageview']);



(function() {

var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;

ga.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'stats.g.doubleclick.net/dc.js';

var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);

})();



</script>

<script type="text/javascript">

  (function() {

    var po = document.createElement("script"); po.type = "text/javascript"; po.async = true;

    po.src = "https://apis.google.com/js/plusone.js?publisherid=103369940897306337311";

    var s = document.getElementsByTagName("script")[0]; s.parentNode.insertBefore(po, s);

  })();

</script>

</body>

</html>
