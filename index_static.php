<?php

$domain = $_SERVER["SERVER_NAME"];
$requri = $_SERVER['REQUEST_URI'];

if ($domain == "www.idsa.eu" && $requri != "/en/index.php" )  { 
   Header( "HTTP/1.1 301 Moved Permanently" ); 
   header("location: http://www.idsa.eu/en/index.php"); 
}


include_once 'php/common.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

<head>
    <title><?php echo seo_title($lang['TITLE_HOME']); ?></title>
    <!-- HEAD BEGIN --> <?php
      include_once 'php/head.php';
    ?>
    <meta name="google-site-verification" content="7tv9Fl7uGDHG6WZdu3twPsQGq9sFeby9JRJ7QZ9Cyjo" />
    <!-- HEAD END -->
</head>

<body>
    <!--Sub Menu begin -->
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
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion_async.js">
    </script>
    <!-- Google Code for Sluzby 1 Link [Implementace BPM] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
    <script type="text/javascript">
        /* <![CDATA[ */
        goog_snippet_vars_bpm_0 = function() {
            var w = window;
            w.google_conversion_id = 969277407;
            w.google_conversion_label = "-iylCMCDmXMQ3_-XzgM";
            w.google_remarketing_only = false;
        }
        // DO NOT CHANGE THE CODE BELOW.
        goog_report_conversion_bpm_0 = function(url) {
            goog_snippet_vars_bpm_0();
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
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion_async.js">
    </script>
    <!-- Google Code for Sluzby 2 Link [GDPR] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
    <script type="text/javascript">
        /* <![CDATA[ */
        goog_snippet_vars_gdpr_0 = function() {
            var w = window;
            w.google_conversion_id = 969277407;
            w.google_conversion_label = "g-7WCMfLsnMQ3_-XzgM";
            w.google_remarketing_only = false;
        }
        // DO NOT CHANGE THE CODE BELOW.
        goog_report_conversion_gdpr_0 = function(url) {
            goog_snippet_vars_gdpr_0();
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
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion_async.js">
    </script>
    <!-- Google Code for Sluzby 3 Link [Rizeni rizik] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
    <script type="text/javascript">
        /* <![CDATA[ */
        goog_snippet_vars_rizika_0 = function() {
            var w = window;
            w.google_conversion_id = 969277407;
            w.google_conversion_label = "mS1-CMHOq3MQ3_-XzgM";
            w.google_remarketing_only = false;
        }
        // DO NOT CHANGE THE CODE BELOW.
        goog_report_conversion_rizika_0 = function(url) {
            goog_snippet_vars_rizika_0();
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
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion_async.js">
    </script>
    <!-- Google Code for Novinky 1.12  [Novy software pro rizeni rizik] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
    <script type="text/javascript">
        /* <![CDATA[ */
        goog_snippet_vars_news12 = function() {
            var w = window;
            w.google_conversion_id = 969277407;
            w.google_conversion_label = "4lwZCO2U_HUQ3_-XzgM";
            w.google_remarketing_only = false;
        }
        // DO NOT CHANGE THE CODE BELOW.
        goog_report_conversion_news12 = function(url) {
            goog_snippet_vars_news12();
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
    <!-- Google Code for Novinky 1.11 [IDSA se meni] Conversion Page
In your html page, add the snippet and call
goog_report_conversion when someone clicks on the
chosen link or button. -->
    <script type="text/javascript">
        /* <![CDATA[ */
        goog_snippet_vars_news11 = function() {
            var w = window;
            w.google_conversion_id = 969277407;
            w.google_conversion_label = "lHpbCOOW_HUQ3_-XzgM";
            w.google_remarketing_only = false;
        }
        // DO NOT CHANGE THE CODE BELOW.
        goog_report_conversion_news11 = function(url) {
            goog_snippet_vars_news11();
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
    <!--Sub Menu end -->
    <div class="wrapper sticky_footer">
        <!-- HEADER BEGIN -->
        <header>
            <div id="header">
                <section class="section_top">
                    <div class="inner">
                        <div id="logo" style="padding-top: 0px;">
                            <!--SELECT
							<select onchange="if (this.value) window.location.href=this.value" style="max-width:91%;" >
								<option value="">language</option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['LANG_EN']; ?></option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_CS']; ?>"><?php echo $lang['LANG_CS']; ?></option>
							</select>-->
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>
                        <nav class="main_menu">
                            <ul>
                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a>
                                </li>
                                <li><a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><?php echo $lang['MENU_SERVICES']; ?><span class="subtext"><?php echo $lang['MENU_SUB_SERVICES']; ?></span></a>
                                </li>
                                <li><a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><?php echo $lang['MENU_PRODUCTS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PRODUCTS']; ?></span></a>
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
                                </li>-->
                                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                                <li><a href="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                                </li>
                            </ul>
                        </nav>
                        <div class="clearboth"></div>
                    </div>
                </section>
                <div class="section_slider_1">
                    <div class="slider_line_1">
                    </div>
                    <div class="slider_line_2"></div>
                    <div id="slider" class="slider">
                        <div class="oneByOne_item">
                            <img src="images/slogan2.png" alt="" class="pic_2_1" data-ease-type="fadeInRight">
                            <!--
						<p style="font-size: 16px; color:#959595; text-align: center;line-height:1.3; padding-top: 16px; padding-left: 0px;"><!--<?php echo $lang['TITLE_SLOGAN']; ?> <br><?php echo $lang['TITLE_DELIVERY']; ?>:<br>
					    </p> 
						-->
                        </div>
                        <!--       
							<div class="oneByOne_item">
							<img src="images/pic_slider_1_2_1.png" alt="" class="pic_2_1" data-ease-type="fadeInRight">
							<img src="images/pic_slider_1_2_2.png" alt="" class="pic_2_2" data-ease-type="fadeInRight">
		        
							<div class="text_3_1" data-ease-type="fadeInLeft">ATTIS</div>
							<div class="text_3_2" data-ease-type="fadeInLeft">Řízení společnosti pomocí manažerských nástrojů zvýší váš zisk</div>
							<div class="text_3_3" data-ease-type="fadeInLeft">Pomůžeme vám s efektivní organizací a zvyšováním výkonnosti procesů a lidí ve firmě. ATTIS je sada softwarových nástrojů vyvinutých na základě zkušeností z mnoha úspěšných poradenských projektů.</div>
							<div class="text_3_4" data-ease-type="fadeInLeft"></div>
							<div class="text_3_5" data-ease-type="fadeInLeft"><a href="http://www.attis.cz/" class="general_button big arrow_right"><span>Více zde</span></a></div>
						</div> -->
                        <!--
                        <div class="oneByOne_item">
                            <div class="block_slogan_1">
                         
							  <p style="font-size:125%;text-align: center;">Dodáváme chytrá řešení, která s podporou ICT<br>umožňují automatizovat, měřit a optimalizovat<br>procesy a trvale tak zlepšovat jejich výkonnost.<br></p>
                            </div>
							
							<div data-ease-type="fadeInLast" class="text_2_5 animate5 fadeInLast">Získáte univerzální řešení použitelné nejen pro prezentaci měřitelných procesních ukazatelů, ale zcela libovolných dat. Ať jsou uložena kdekoliv.</div>

                        </div>-->
                    </div>
                    <div class="static_pic"><img src="<?php echo $lang['HOMEPAGE_MOBILE_SLOGAN']; ?>" alt="Slogan"></div>
                    <script type="text/javascript">
                        $(function() {
                            $('#slider').oneByOne({
                                width: 2000,
                                className: 'oneByOne1',
                                easeType: 'bounceInRight',
                                slideShow: false,
                                showArrow: false,
                                showButton: false
                            });
                        });
                    </script>
                </div>
                <div class="line_3"></div>
            </div>
        </header>
        <!-- HEADER END -->
        <!-- CONTENT BEGIN -->
        <div id="content" class="">
            <div class="inner">
                <div class="general_content">
                    <div class="main_content">
                        <!--	<div class="block_slogan_1">
						<p class="text_1"></p>
						                   	<div class="line_2" style="margin:0px 0px 35px;"></div>
						</div>         -->

                        <div class="clearboth"></div>
                        <!--Produkty  -->
                        <div class="block_slogan_1">
                            <h1 style="display:inline-block;text-align: center;line-height:1.2;background-color:#ffffff;color:#000000; font-size:25px;font-weight:normal;"><span><?php echo $lang['TITLE_SLOGAN']; ?></span></h1>
                        </div>
                        
                        <div id="filtered_container" class="block_portfolio_3 c_3">
                            <!--1-->
                            <div class="item 1">
                                <div class="separator" style="height:4px;"></div>
								<div class="image">
										  <img src="images/icons/new/1.svg" alt="Option 1" onerror="this.src='icon_aris_big.png'; this.onerror=null;">
									
								</div>
								<div class="separator" style="height:26px;"></div>
                                <div class="description">
                                    <p class="tags"><?php echo $lang['WHATWEDELIVER1']; ?></p>
                                </div>
								<div class="separator" style="height:16px;"></div>
                            </div>

                            <!--2-->
                            <div class="item 2" >
                                <div class="separator" style="height:6px;"></div>
								<div class="image">
										  <img src="images/icons/new/2.svg" alt="Option 2" onerror="this.src='icon_aris_big.png'; this.onerror=null;">
                                  
							   </div>
							   <div class="separator" style="height:6px;"></div> 
                                <div class="description">
                                    <p class="tags"><?php echo $lang['WHATWEDELIVER2']; ?></p>
                                </div>
                            </div>

                            <!--3-->
                            <div class="item 3" onclick="window.location='<?php echo $lang['MENU_LINK_DATALINK']; ?>';goog_report_conversion_datalink (&#39;<?php echo $lang['MENU_LINK_DATALINK']; ?>&#39;)">
                                <div class="separator" style="height:30px;"></div>
								<div class=" image">
                                    <img style="padding-bottom: 0px" src="images/icons/new/icon_datalink.svg" alt="DataLink" onerror="this.src='icon_datalink_big.png'; this.onerror=null;">
                                </div>
								<div class="separator" style="height:36px;"></div>
                                <div class="description">
                                     <p class="tags"><?php echo $lang['WHATWEDELIVER3']; ?>.</p>
                                </div>
                            </div>
                        </div>


                        <div class="separator" style="height:26px;"></div>
                        <div class="clearboth"></div> <?php echo $lang['WHATWEDELIVER']; ?> <div class="clearboth"></div>
                        <div class="separator" style="height:13px;"></div>
                        <div class="clearboth"></div>
                        <div id="filtered_container1" class="block_portfolio_3 c_2">
                            <!--BPM-->
                            <div class="item_MainPage services" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>';goog_report_conversion_bpm_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>&#39;);">
                                <div class="image">
                                    <img src="images/icons/icon_procesni-poradenstvi_big.svg" alt="BPM" style="padding-left: 13px;" onerror="this.src='images/icons/icon_procesni-poradenstvi_big.png'; this.onerror=null;">
                                    <!--
									<div class="icon"><img src="images/icons/idsa/procesni-poradenstvi.png" alt="" height="40" width=""></div>-->
                                </div>
                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE1_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE1_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE1_TEXT']; ?><a onclick="goog_report_conversion_bpm_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>&#39;)" href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p>
                                </div>
                            </div>
                            <!--ARIS-->
                            <div class="item_MainPage products" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>';goog_report_conversion_aris_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>&#39;);">
                                <div class="image">
                                    <img src="images/icons/icon_aris_big.svg" alt="ARIS" onerror="this.src='images/icons/icon_aris_big.png'; this.onerror=null;">
                                </div>
                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE2_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE2_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE2_TEXT']; ?><a onclick="goog_report_conversion_aris_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>&#39;)" href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a><br>&nbsp;</p>
                                </div>
                            </div>
                            <!--Risk Management-->
                            <div class="item_MainPage products" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>';goog_report_conversion_rizika_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>&#39;);">
                                <div class="image">
                                    <img src="images/icons/rizeni-rizik_big.svg" alt="DataLink" onerror="this.src='images/icons/rizeni-rizik_big.svg'; this.onerror=null;">
                                </div>
                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE3_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE3_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE3_TEXT']; ?><a onclick="goog_report_conversion_rizika_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>&#39;)" href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a>  &nbsp;&nbsp;&nbsp;&nbsp;</p>
                                </div>
                            </div>
                            <!--GDPR-->
                            <div class="item_MainPage services" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>';goog_report_conversion_gdpr_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>&#39;);">
                                <div class="image">
                                    <img src="images/icons/gdpr_big.svg" alt="Development" onerror="this.src='images/icons/gdpr_big.png'; this.onerror=null;">
                                </div>
                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE4_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE4_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE4_TEXT']; ?><a onclick="goog_report_conversion_gdpr_0 (&#39;<?php echo $lang['HOMEPAGE_CHOISE4_TEXT']; ?>&#39;)" href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p> <?php echo $lang['HOMEPAGE_CHOISE4_SPACEINSERT']; ?>
                                </div>
                            </div>
                        </div>


                      
                        <div class="clearboth"></div>
                        <div class="one_half">
						  <div class="separator" style="height:13px;"></div>
                            <h1><?php echo $lang['HOMEPAGE_LEFT_HEADER']; ?></h1>
                            <div class="block_home_text_1">
                                <div class="oh">
                                    <div class="clearboth"></div>
                                    <blockquote class="half"><?php echo $lang['HOMEPAGE_LEFTBLOQUE']; ?> </blockquote>
                                    <div class="clearboth"></div>
                                    <div class="separator" style="height:8px;"></div>
                                </div>
                                <div class="clearboth"></div>
                            </div>
                            <!--  <div class="line_2" style="margin:14px 0px 35px;"></div> 	 	-->
                        </div>
                        <div class="one_half last" style="margin-left: 0px;">
                             
                            <div class="separator" style="height:66px;"></div> <?php echo $lang['HOMEPAGE_RIGHT_BLOG']; ?>
                        </div>
                    </div>
                    <div class="clearboth"></div>
                    <div style="text-align: left;">
                        <span class="pic w_frame aligncenter"><img src="images/BPM-schema.png" alt="writing idea"></span>
                    </div>
                    <div class="separator" style="height:90px;"></div>	
					<div class="clearboth"></div>
					
                    <div class="one_half">
                        <h1><?php echo $lang['HOMEPAGE_IMPORANTTOKNOW_HEADER']; ?></h1>
                        <div class="block_home_text_1">
                            <div class="oh">
                                <div class="clearboth"></div> <?php echo $lang['HOMEPAGE_IMPORANTTOKNOW_BLOG']; ?> <div class="clearboth"></div>
                            </div>
                            <div class="clearboth"></div>
                        </div>

                    </div>
                    <div class="one_half last" style="margin-left: 0px;">
                        <h1><?php echo $lang['HOMEPAGE_WHYWEDOINGTHIS_HEADER']; ?></h1>
                        <div class="block_home_text_1">
                            <div class="oh">
                                <div class="clearboth"></div> <?php echo $lang['HOMEPAGE_WHYWEDOINGTHIS_BLOG']; ?> <div class="clearboth"></div>
                            </div>
                            <div class="clearboth"></div>
                        </div> 
                    
                    </div>
					
				<div class="clearboth"></div>	
				<div class="separator" style="height:66px;"></div>	
				
				<div ><h1 style="display: inline;"><?php echo $lang['HOMEPAGE_NEWS']; ?></h1> <a style="margin-right: 19px;" href="<?php echo $lang['HOMEPAGE_LINK_ARCHIVE']; ?>" class="read_more"><?php  echo $lang['TITLE_NEWSARCHIVE']; ?></a></div>
				
                     
                <div class="separator" style="height:16px;"></div>
				
				<div class="one_half">
				    <div class="block_blog_type_8">
                            <!--news1  -->
                            <article class="no_f_pic">
                                <div class="info">
                                    <a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>" class="date"><span><?php echo $lang['HOMEPAGE_NEWS1_DATE1']; ?></span><?php echo $lang['HOMEPAGE_NEWS1_DATE2']; ?></a>
                                    <div class="clearboth"></div>
                                </div>
                                <div class="content">
                                    <h4><?php echo $lang['HOMEPAGE_NEWS1_TITTLE']; ?></h4>
                                    <div class="line_2" style="margin:1px 0px 0px;"></div>
                                    <p><?php echo $lang['HOMEPAGE_NEWS1_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK1']; ?>"><?php echo $lang['HOMEPAGE_NEWS1_TEXT2']; ?></a></p>
                                    <div class="clearboth"></div>
                                    <a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>" target="_blank" class="read_more" onclick="goog_report_conversion_news11(&#39;<?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>&#39;);window.open(" <?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>", "_blank" );"><?php echo $lang['TITLE_NEWSMORE']; ?></a> 
                                </div>
                                <div class="clearboth"></div>
                            </article>
                    </div>
                </div>
               
			   <div class="one_half last" style="margin-left: 0px;">
                           <div class="block_blog_type_8">
                         
                            <!--news2  -->
                            <article class="no_f_pic">
                                <div class="info">
                                    <a href="<?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>" class="date"><span><?php echo $lang['HOMEPAGE_NEWS2_DATE1']; ?></span><?php echo $lang['HOMEPAGE_NEWS2_DATE2']; ?></a>
                                    <div class="clearboth"></div>
                                </div>
                                <div class="content">
                                    <h4>&nbsp;<?php echo $lang['HOMEPAGE_NEWS2_TITTLE']; ?></h4>
                                    <div class="line_2" style="margin:1px 0px 0px;"></div>
                                    <p><?php echo $lang['HOMEPAGE_NEWS2_TEXT']; ?></p>
                                    <a href="<?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>" target="_blank" class="read_more" onclick="goog_report_conversion_news11(&#39;<?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>&#39;);window.open(" <?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>", "_blank" );"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
                                </div>
                                <div class="clearboth"></div>
                            </article>
                            <div class="clearboth"></div>
                          </div>
               </div>
				   
				<div class="clearboth"></div>	
                <div class="separator" style="height:33px;"></div>
				
                <!--our partners -->
                <div class="block_our_clients">
                    <h1 style="margin-left: 5px;"><?php echo $lang['TITLE_OURPARTNERS']; ?></h1>
                    <div class="block_latest_projects_1">
                        <div class="project">
                            <div class="image">
                                <a href="http://www.zoty.cz/"><img alt="" src="images/logo_zoty_bw1.png" onmouseover="this.src='images/logo_zoty1.png'" onmouseout="this.src='images/logo_zoty_bw1.png'" /></a>
                            </div>
                            <div class="description">
                                <p class="tags"><a href="partners.php">Zoty s.r.o.</a></p>
                            </div>
                            <div class="line_2"></div>
                        </div>
                        <div class="project">
                            <div class="image">
                                <a href="http://www.audiso.cz/"><img alt="" src="images/logo_audiso_bw.png" onmouseover="this.src='images/logo_audiso.png'" onmouseout="this.src='images/logo_audiso_bw.png'" /></a>
                            </div>
                            <div class="description">
                                <p class="tags"><a href="partners.php">AUDISO a.s.</a></p>
                            </div>
                            <div class="line_2"></div>
                        </div>
                        <div class="project">
                            <div class="image">
                                <a href="https://www.tacr.cz/index.php/cz/"><img alt="" src="images/logo_tacr_bw.png" onmouseover="this.src='images/logo_tacr.png'" onmouseout="this.src='images/logo_tacr_bw.png'" /></a>
                            </div>
                            <div class="description">
                                <p class="tags"><a href="partners.php">Technologická agentura České republiky</a></p>
                            </div>
                            <div class="line_2"></div>
                        </div>
                        <div class="project">
                            <div class="image">
                                <a href="https://www.softwareag.com/en_corporate.html"><img alt="" src="images/logo_sag_bw.png" onmouseover="this.src='images/logo_sag.png'" onmouseout="this.src='images/logo_sag_bw.png'" /></a>
                            </div>
                            <div class="description">
                                <p class="tags"><a href="partners.php">SOFTWARE AG</a></p>
                            </div>
                            <div class="line_2"></div>
                        </div>
                        <div class="clearboth"></div>
                    </div>
                    <div class="clearboth"></div>
                </div>
            </div>
        </div>
        <!--our partners-->
        <div class="clearboth"></div>
  
    </div>
    <!-- CONTENT END -->
    <!-- FOOTER BEGIN --> <?php
      include_once 'php/footer.php';
    ?>
    <!-- FOOTER END -->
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
    <noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-PN6CTN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = '//www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PN6CTN');
    </script>
    <!-- End Google Tag Manager -->
</body>

</html>