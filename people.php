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
	<div class="wrapper sticky_footer">
				<!-- HEADER BEGIN -->
		<header>
			<div id="header">
				<section class="section_top">
					<div class="inner">
						<div id="logo">
							
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>
                        <nav class="main_menu">
                            <ul>
                                <li><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a>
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

                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['MENU_PEOPLE']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PEOPLE']; ?></span></a>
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
						<div class="block_title"> <h1><?php echo $lang['TOPBAR_PEOPLE']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_PEOPLE']; ?></span></p>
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
						
						<div id="offsetForMobile">
							<div class="block_testimonials_1">
								<?php echo $lang['PEOPLE_GENERAL']; ?>
							<p>&nbsp;</p>
							</div>
						</div>
						
					<h2 class="heading_w_icon"><?php echo $lang['TOPBAR_PEOPLE']; ?></h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								
								<?php echo $lang['PEOPLE_UMLAUF']; ?>
								
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
						        
						
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/umlauf.jpg" alt=""></a></div>
								<div class="content">
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
									<div class="author"><p>Vilém Umlauf</a> </br><span class="position">BPM Consultant</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 606 722 449 <br>
							  	    <span class="text_subtitle_2">E:</span> <span id="e338162316">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"F8@IcfMSimsRdX62t5H490rnjp-GYQxz3JhPWOEA+oVakCNy7wKeLUBqDlbuv_Tg1Z.\";var b=a.split(\"\").sort().join(\"\");var c=\"TwLCU@_ULo_NXwkuo@a.\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e338162316\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W:</span> <a target="_blank" href="http://linkedin.com/in/vilemumlauf">linkedin.com/in/vilemumlauf</a>
									
								   
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					
						
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								
								<?php echo $lang['PEOPLE_KOCOUREK']; ?>
																		

									<!--
									<div class="text">
										<p>“”</p>
										
										<div class="tail"></div>
									</div>-->
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
	
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/kocourek.jpg" alt=""></a></div>
								<div class="content">
							
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
									<div class="author"><p>Zdeněk Kocourek</a> </br><span class="position">BPM & EA Consultant</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 724 328 498 <br>
							  	    <span class="text_subtitle_2">E: </span> <span id="e446832141">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"CeFnLRy05Y2hx@37PXEUl8Hu_kqrTzvpojS.mB9JsgDaWfZG4MIiVQ-cbAdOt6KN1+w\";var b=a.split(\"\").sort().join(\"\");var c=\"wWf-fiFicac6dfi@MWOgFaw\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e446832141\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W: </span><a target="_blank" href="http://linkedin.com/in/zdenekkocourek">linkedin.com/in/zdenekkocourek</a>
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
						<div class="clearboth"></div>
						
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								<?php echo $lang['PEOPLE_VAJDIK']; ?>	
																		

									<!--
									<div class="text">
										<p>“”</p>
										
										<div class="tail"></div>
									</div>-->
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
	
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/vajdik.jpg" alt=""></a></div>
								<div class="content">
							
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
									<div class="author"><p>Robert Vajdík</a> </br><span class="position">Solution Architect | Application Support Specialist</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 776 297 898 <br>
							  	    <span class="text_subtitle_2">E: </span> <span id="e435983467">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"wexyVU70gjaC3Y5vNS9.Wu+6nR_rlfFMi1qkd@L4EZsHTczoXAbIGmJBQK2-hP8DptO\";var b=a.split(\"\").sort().join(\"\");var c=\"2Bsc2hx8ZbTAIYAT-ZxHO\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e435983467\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W: </span><a target="_blank" href="http://linkedin.com/in/robertvajdik">linkedin.com/in/robertvajdik</a>
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
						<div class="clearboth"></div>
						<!--
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								<?php echo $lang['PEOPLE_MARES']; ?>		
																		

									<!--
									<div class="text">
										<p>“”</p>
										
										<div class="tail"></div>
									</div>-->
									
									<!--
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
	
		
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/anonymous_profile.jpg" alt=""></a></div>
								<div class="content">
							
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
										<!--
									<div class="author"><p>Jiří Mareš</a> </br><span class="position">Solution Architect | BPM Consultant</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 604 904 364<br>
							  	    <span class="text_subtitle_2">E: </span> <span id="e159969122">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"_48mIHNRxcSZLJ3arpfGyFU5P@K2k6nVCjDsOMEo.A1u-XW7QdThvYe9tBlib+gzw0q\";var b=a.split(\"\").sort().join(\"\");var c=\"Tdld8YAlXiJd-iA8uq\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e159969122\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W: </span><a target="_blank" href="http://linkedin.com/in/maresjiri">linkedin.com/in/maresjiri</a>
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
						<div class="clearboth"></div>-->
													
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					  <!--http://www.maurits.vdschee.nl/php_hide_email/-->
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								<?php echo $lang['PAVEL_GAJDUSEK']; ?>	
																		

									<!--
									<div class="text">
										<p>“”</p>
										
										<div class="tail"></div>
									</div>-->
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
	
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/pavelgajdusek.jpg" alt=""></a></div>
								<div class="content">
							
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
									<div class="author"><p>Pavel Gajdůšek </a> </br><span class="position">Software Developer | IT Consultant</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 731 834 342<br>
							  	    <span class="text_subtitle_2">E: </span> <span id="e932340227">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"vLSe07Eb6c4xr3Uhi@XTOp+gMo9kJldNCnADwFyV1WsjQaKItZH2u5BPGf_mq8YR.-z\";var b=a.split(\"\").sort().join(\"\");var c=\"GWYauSIWHQ8ma23ZQmWSjz\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e932340227\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W: </span><a target="_blank" href="http://linkedin.com/in/pavelgajdusek">linkedin.com/in/pavelgajdusek</a>
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						
												<div class="clearboth"></div>
													
						<div class="line_1" style="margin:0px 0px 31px;"></div>
					
						<div class="two_third">
							<div class="block_testimonials_1">
								<div class="content">
								<?php echo $lang['PEOPLE_KOCOURKOVA']; ?>	
																		

									<!--
									<div class="text">
										<p>“”</p>
										
										<div class="tail"></div>
									</div>-->
									
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
	
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><a href="#"><img src="images/kocourkova.png" alt=""></a></div>
								<div class="content">
							
									<!--
									<div class="text">
										<p></p>
										
										<div class="tail"></div>
									</div>-->
									
									<div class="author"><p>Lenka Kocourková</a> </br><span class="position">ARIS Support | BPM Consultant</span></p></div>
									<br>
									<span class="text_subtitle_2">M:</span> +420 774 175 446<br>
							  	    <span class="text_subtitle_2">E: </span><span id="e50077670">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"62e_3SGqQsuyMfxkwi-pFENO9j4XW1UtYCI8mAglc0DPRdvBLZoh.z+5T7abJHr@nVK\";var b=a.split(\"\").sort().join(\"\");var c=\".d+h0eh5P5Hah5r0fZRb0ePK\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e50077670\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
								    <span class="text_subtitle_2">W: </span><a target="_blank" href="http://linkedin.com/in/kocourkova">linkedin.com/in/kocourkova</a>
								
								</div>
								<div class="clearboth"></div>
							</div>
						</div>

						
						
						
					
						<div class="clearboth"></div>
													
													
						

			<!--
			<div class="line_2" style="margin:12px 0px 29px;"></div>
			<br>	
			
				<h2 class="heading_w_icon">Kariéra - Nabídka pracovních míst</h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
						
		
							<p>V současné době nehledáme žádné kandidáty na volné pozice.</p> 
            
           	<p> Chcete se stát součástí IDS týmu?</p>
            <p>Hledáme talentované profesionály na pozici procesního konzultanta.</p>
            <p>Stanete se naším kolegou právě Vy?</p>
	          <p>Musíte být samostatní, schopní významně přispívat k práci týmu, udržet krok se změnami a současně poskytovat našim klientům vynikající služby.</p>
            <p>Zašlete nám svůj profesní životopis na
               <span id="e34311139">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"EMOvrK@ox2GeWjJqflZ-Pd_bUHmhgD1tyz4s.FApI+SBcTQkCN6X50a3iw8nVRYu7L9\";var b=a.split(\"\").sort().join(\"\");var c=\"X+8NT8+jNcn+OB9\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e34311139\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script>
            <div class="line_2" style="margin:12px 0px 29px;"></div>
				 -->		 	
				<div class="line_2" style="margin:12px 0px 29px;"></div>
				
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