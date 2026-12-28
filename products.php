<?php
include_once 'php/common.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

 
<head>
    <title><?php echo seo_title($lang['TITLE_HOME']); ?></title>
    <!-- HEAD BEGIN -->
    <?php
      include_once 'php/head.php';
    ?>
    <!-- HEAD END -->	
</head>

<body>
<!-- Produkty -->

<!-- Google Code for Produkty 1 Link [ARIS] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
<script type="text/javascript">
  /* <![CDATA[ */
  goog_snippet_vars_aris = function() {
    var w = window;
    w.google_conversion_id = 969277407;
    w.google_conversion_label = "vCfmCKiomnMQ3_-XzgM";
    w.google_remarketing_only = false;
  }
  // DO NOT CHANGE THE CODE BELOW.
  goog_report_conversion_aris = function(url) {
    goog_snippet_vars_aris();
    window.google_conversion_format = "3";
    var opt = new Object();
    opt.onload_callback = function() {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  }
  var conv_handler = window['google_trackConversion'];
  if (typeof(conv_handler) == 'function') {
    conv_handler(opt);
  }
}
/* ]]> */
</script>
<script type="text/javascript"
  src="//www.googleadservices.com/pagead/conversion_async.js">
</script>


<!-- Google Code for Produkty 2 Link [ATTIS] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
<script type="text/javascript">
  /* <![CDATA[ */
  goog_snippet_vars_attis = function() {
    var w = window;
    w.google_conversion_id = 969277407;
    w.google_conversion_label = "HFNVCNC1mnMQ3_-XzgM";
    w.google_remarketing_only = false;
  }
  // DO NOT CHANGE THE CODE BELOW.
  goog_report_conversion_attis = function(url) {
    goog_snippet_vars_attis();
    window.google_conversion_format = "3";
    var opt = new Object();
    opt.onload_callback = function() {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  }
  var conv_handler = window['google_trackConversion'];
  if (typeof(conv_handler) == 'function') {
    conv_handler(opt);
  }
}
/* ]]> */
</script>
<script type="text/javascript"
  src="//www.googleadservices.com/pagead/conversion_async.js">
</script>


<!-- Google Code for Produkty 3 DataLink [Link] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
<script type="text/javascript">
  /* <![CDATA[ */
  goog_snippet_vars_datalink = function() {
    var w = window;
    w.google_conversion_id = 969277407;
    w.google_conversion_label = "rTwLCKTZrHMQ3_-XzgM";
    w.google_remarketing_only = false;
  }
  // DO NOT CHANGE THE CODE BELOW.
  goog_report_conversion_datalink = function(url) {
    goog_snippet_vars_datalink();
    window.google_conversion_format = "3";
    var opt = new Object();
    opt.onload_callback = function() {
    if (typeof(url) != 'undefined') {
      window.location = url;
    }
  }
  var conv_handler = window['google_trackConversion'];
  if (typeof(conv_handler) == 'function') {
    conv_handler(opt);
  }
}
/* ]]> */
</script>
<script type="text/javascript"
  src="//www.googleadservices.com/pagead/conversion_async.js">
</script>

<!-- Produkty -->

    <div class="wrapper sticky_footer">
        <!-- HEADER BEGIN -->
        <header>
            <div id="header">
                <section class="section_top">
                    <div class="inner">
						<div id="logo" style="padding-top: 0px;">
							
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>

                        <nav class="main_menu">
                            <ul>
                                <li><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><?php echo $lang['MENU_SERVICES']; ?><span class="subtext"><?php echo $lang['MENU_SUB_SERVICES']; ?></span></a>
                                </li>
                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><?php echo $lang['MENU_PRODUCTS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PRODUCTS']; ?></span></a>
                                    <ul>
									   <li><a href="<?php echo $lang['MENU_LINK_ARIS']; ?>"><?php echo $lang['MENU_ARIS']; ?></a></li>
                                       <li><a href="<?php echo $lang['MENU_LINK_ZOTY']; ?>"><?php echo $lang['MENU_ZOTY']; ?></a></li>
                                       <li><a href="<?php echo $lang['MENU_LINK_DATALINK']; ?>"><?php echo $lang['MENU_DATALINK']; ?></a></li>
									</ul>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_PARTNERS']; ?>"><?php echo $lang['MENU_PARTNERS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PARTNERS']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['MENU_PEOPLE']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PEOPLE']; ?></span></a>
                                </li>

<!--
                                <li><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a>
                                </li>
-->

                                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                           
								<li><a href="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                                </li>
						   </ul>
                        </nav>

                        <div class="clearboth"></div>

                    </div>
                </section>

                <section class="section_title">
                    <div class="inner">
                        <div class="block_title">
                            <h1><?php echo $lang['TOPBAR_PRODUCTS']; ?></h1></div>

                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><span><?php echo $lang['TOPBAR_PRODUCTS']; ?></span></p></a>
                        </div>

                        <div class="clearboth"></div>
                    </div>
                </section>
                <div class="line_3"></div>
            </div>
        </header>
        <!-- HEADER END -->

        <!-- CONTENT BEGIN -->
        <div id="content" class="">
            <div class="inner">
                <div class="general_content">
                    <div class="main_content">
                        <div class="separator" style="height:35px;"></div>


                        <div class="block_tabs_type_2">
						    <div id="offsetForMobile">
								 <span class="pic w_frame alignleft">
									<img alt="" src="images/products.svg">
									
								 </span>
								  <span class="freetext">
									<?php echo $lang['PRODUCTS_PAGE_TEXT']; ?>
								  </span>
								  <div class="separator" style="height:16px;"></div>	 
								  <div class="line_2" style="margin:0px 0px 31px;"></div>
								 
								<div class="clearboth"></div>
							</div>	 
						    </div>	
							<div id="filtered_container" class="block_portfolio_3 c_3">
                            <!--BPM<a href="procesni-rizeni.html"></a>-->
							
                    

                            <!--ARIS-->
                            <div class="item ARIS" onclick="window.location='<?php echo $lang['MENU_LINK_ARIS']; ?>';goog_report_conversion_aris (&#39;<?php echo $lang['MENU_LINK_ARIS']; ?>&#39;)">
                                <div class="image">
                                    <img src="images/icons/icon_aris_2.svg" alt="ARIS" onerror="this.src='icon_aris_big.png'; this.onerror=null;">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['MENU_LINK_ARIS']; ?>">&nbsp;ARIS&nbsp;</a></span></h1>
                                     <p class="tags"><?php echo $lang['PRODUCTS_PAGE_ARIS']; ?></p>

                                </div>
                            </div>

							<!--ZOTY-->             
                            <div class="item ATTIS" onclick="window.location='<?php echo $lang['MENU_LINK_ZOTY']; ?>';goog_report_conversion_attis(&#39;<?php echo $lang['MENU_LINK_ZOTY']; ?>&#39;)"">
                                <div class="image">
                                    <img src="images/icons/rizeni-rizik_big.svg" alt="ATTIS"  onerror="this.src='rizeni-rizik_big.svg'; this.onerror=null;">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['MENU_LINK_ZOTY']; ?>">&nbsp;ZOTY&nbsp;</a></span></h1>
                                    <p class="tags"><?php echo $lang['PRODUCTS_PAGE_ZOTY']; ?></p>

                                </div>
                            </div>
							
                            <!--DataLink-->
                            <div class="item DATALINK" onclick="window.location='<?php echo $lang['MENU_LINK_DATALINK']; ?>';goog_report_conversion_datalink (&#39;<?php echo $lang['MENU_LINK_DATALINK']; ?>&#39;)"">
                                <div class="image">
                                    <img src="images/icons/icon_datalink_2.svg" alt="DataLink"  onerror="this.src='icon_datalink_big.png'; this.onerror=null;">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['MENU_LINK_DATALINK']; ?>">&nbsp;DataLink&nbsp;</a></span></h1>
                                    <p class="tags"><?php echo $lang['PRODUCTS_PAGE_DATALINK']; ?></p>
                                </div>

                            </div>

                        </div>

                      <p>&nbsp;</p>



                        <div class="clearboth"></div>


                        <div class="one_half">
                        <!---
						
                        <div id="filter" class="block_filter_1">
                            <ul>
                                <li class="active"><a href="all">všechny</a></li>
                                <li><a href="ARIS">ARIS</a></li>
                                <li><a href="ATTIS">ATTIS</a></li>
								<li><a href="DATALINK">DATALINK</a></li>
                            </ul>
                        </div>-->
							
							
                         </div>
													



                                
                      
							

                        </div>

                             



                        <script type="text/javascript">
						 /*        $(window).load( function(){
								 var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1);  //url parametrs
								 var numOfTab = assignNum(hashParam);    
								 // console.log(numOfTab);
								   //set tab  
								   $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
										initialIndex : parseInt(numOfTab)
								  }); 
								});//load of content
						 
								$(window).on('hashchange', function() {
								  // alert("hash changed");
								  var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1);  //url parametrs
								   var numOfTab = assignNum(hashParam);
									console.log(numOfTab);
									 //set tab  
									 $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
										initialIndex : parseInt(numOfTab)
									}); 
							  });
						
							  //a href    
								$('.mylink').live('click', function() {
								 var thelink = $(this);
								 //alert ( thelink.html() );
								 //console.log( thelink.attr('href') );
								 location.hash = thelink.attr('href'); 
								 return false;
							  });;
				   
								   function assignNum(hashParam) {
							
									  var retVal = "";
										  switch (hashParam) {                      
											case 'ARIS': 
												retVal = 0;
												break;
											case 'ATTIS': 
												retVal = 1;
												break;
											case 'DATALINK': 
												retVal = 2;
												break;         
										  default: return 0;      
										}
										return retVal;                   
								  } */
                        </script>
                    </div>



                    <div class="clearboth"></div>
                    <!--   	<h2 class="heading_w_icon">Reference</h2>
						  <div class="line_2" style="margin:12px 0px 30px;"></div>
							-->
                    <div class="clearboth"></div>
                    <div class="clearboth"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT END -->

    <!-- FOOTER BEGIN -->
    <?php
      include_once 'php/footer.php';
    ?>
    <!-- FOOTER END -->
</div>


    <!-- Customized Google Analytics tracking code by H1.cz
    <script type="text/javascript" src="layout/js/analytics.js"></script>

    <script>
        (function(i, s, o, g, r, a, m) {
            i['GoogleAnalyticsObject'] = r;
            i[r] = i[r] || function() {
                (i[r].q = i[r].q || []).push(arguments)
            }, i[r].l = 1 * new Date();
            a = s.createElement(o),
                m = s.getElementsByTagName(o)[0];
            a.async = 1;
            a.src = g;
            m.parentNode.insertBefore(a, m)
        })(window, document, 'script', '//www.google-analytics.com/analytics.js', 'ga');

        ga('create', 'UA-52593800-1', 'auto');
        ga('send', 'pageview');
    </script>
	-->
	
	<!-- Google Tag Manager -->
	<noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-PN6CTN"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'//www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-PN6CTN');</script>
	<!-- End Google Tag Manager -->
</body>



</html>