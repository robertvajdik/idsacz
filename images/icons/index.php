<?php
include_once 'php/common.php';
?>
<!DOCTYPE html>
<html>

 
<head>
    <title><?php echo $lang['TITLE_HOME']; ?></title>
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

						<div id="logo" style="padding-top: 0px;">
							<!--SELECT:-->
							<select onchange="if (this.value) window.location.href=this.value" style="max-width:91%;" >
								<option value="">language</option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['LANG_EN']; ?></option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_CS']; ?>"><?php echo $lang['LANG_CS']; ?></option>
							</select>
                            <a href="index.html"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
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
                                       <li><a href="<?php echo $lang['MENU_LINK_ATTIS']; ?>"><?php echo $lang['MENU_ATTIS']; ?></a></li>
                                       <li><a href="<?php echo $lang['MENU_LINK_DATALINK']; ?>"><?php echo $lang['MENU_DATALINK']; ?></a></li>
									</ul>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_PARTNERS']; ?>"><?php echo $lang['MENU_PARTNERS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PARTNERS']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['MENU_PEOPLE']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PEOPLE']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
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
						<p style="font-size: 16px; color:#959595; text-align: center;line-height:1.3; padding-top: 16px; padding-left: 0px;"><!--<?php echo $lang['TITLE_SLOGAN']; ?> :<br>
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


                    <div class="static_pic"><img src="images/pic1_slogan_mobile.png" alt="Slogan"></div>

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
                      
                        <!--
							<div id="container">
								
								<section class="left-column"><h1>Procesní poradenství</h1> <p>Proč v záplavě mnoha konzultačních firem zvolit právě nás? Protože my vám nechceme “prodávat ryby”, ale naučit vás je lovit. Ukážeme vám, že získat a rozvíjet vlastními silami potřebné know-how v oblasti procesního řízení je... <a class="read_more" href="#" style="margin-right: 250px;">více</a></p></section>
								<section class="right-column"><h1>Ingegrační plafroma DataLink</h1><p>Ucelená sada softwarových nástrojů pro řízení procesů, které v mnoha parametrech o celou třídu převyšují většinu konkurence. To není jen provokativní marketingový slogan výrobce. To je tvrzení opřené o dlouhodobá hodnocení...<a class="read_more" href="#" style="margin-right: 250px;">více</a></p></section>
								<section class="center-column"><h1>Procesní nástroje ARIS</h1><p>Typický představitel tzv. “quick win” řešení. Cenově dostupné a rychle nasaditelné řešení pro synchronizaci libovolných dat mezi více datovými zdroji. Zajímá vás, jaké konkrétní přínosy může mít pro vás? Podívejte se na možné scénáře...<a class="read_more" href="#" style="margin-right: 250px;">více</a></p></section>
							</div>-->
							
						
                        <div class="clearboth"></div> 
						 </div>
				
                        <!--Produkty  -->
						<div class="block_slogan_1">
						  <h1 style="display:inline-block;text-align: center;line-height:1.2;background-color:#ffffff;color:#000000; font-size:25px;font-weight:normal;"><span><?php echo $lang['TITLE_SLOGAN']; ?></span></h1>
                         </div>

                        <div id="filtered_container" class="block_portfolio_3 c_2">
                            <!--BPM-->	
                            <div class="item services" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>';">
                                <div class="image">
                                    <img src="images/icons/icon_procesni-poradenstvi_big.svg" alt="BPM" style="padding-left: 13px;">
                                    <!--
									<div class="icon"><img src="images/icons/idsa/procesni-poradenstvi.png" alt="" height="40" width=""></div>-->

                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE1_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE1_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE1_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_CHOISE1_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p>
                                </div>
                            </div>
							

                            <!--ARIS-->
                            <div class="item products" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>';">
                                <div class="image">
                                    <img src="images/icons/icon_aris_big.svg" alt="ARIS">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE2_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE2_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE2_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_CHOISE2_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p>
                                </div>
                            </div>

                            <!--DataLink-->
                            <div class="item products" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>';">
                                <div class="image">
                                    <img src="images/icons/icon_datalink_big.svg" alt="DataLink">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE3_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE3_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE3_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_CHOISE3_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p>
                                </div>

                            </div>
							<!--Development-->
                            <div class="item services" onclick="window.location='<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>';">
                                <div class="image">
                                    <img src="images/icons/icon_zakazkovereseni_big.svg" alt="Development">
                                </div>

                                <div class="description">
                                    <h1><span><a href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE4_HEADER']; ?></a></span></h1>
                                    <h2><span><a href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['HOMEPAGE_CHOISE4_HEADER_DESC']; ?></a></span></h2>
                                    <p class="tags"><?php echo $lang['HOMEPAGE_CHOISE4_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_CHOISE4_LINK_MORE']; ?>"><?php echo $lang['TITLE_MORE']; ?></a></p>
                                </div>
                            </div>
                        </div>

                      <p>&nbsp;</p>



                        <div class="clearboth"></div>


                        <div class="one_half">
						<h1><?php echo $lang['HOMEPAGE_LEFT_HEADER']; ?></h1>
						<div class="separator" style="height:16px;"></div>	 
                        <!-- Filtr
                        <div id="filter" class="block_filter_1">
                            <ul>
                                <li class="active"><a href="all"><?php echo $lang['TITLE_ALL']; ?></a></li>
                                <li><a href="products"><?php echo $lang['TITLE_PRODUCTS']; ?></a></li>
                                <li><a href="services"><?php echo $lang['TITLE_SERVICES']; ?></a></li>

                            </ul>
                        </div>-->
						
                            <div class="block_home_text_1">
                                <div class="oh">
                                    <div class="clearboth"></div>

                                    
                                    <blockquote class="full"><?php echo $lang['HOMEPAGE_LEFTBLOQUE']; ?>
                                    </blockquote>
                                    <div class="clearboth"></div>
                                    <div class="separator" style="height:8px;"></div>	 
                                    <div style="text-align: left;">
                                        <span class="pic w_frame aligncenter"><img src="images/pic_writing-idea_big.jpg"  alt="writing idea"></span>
                                    </div>

                                </div>
                                <div class="clearboth"></div>

                            </div>
                            <!--  <div class="line_2" style="margin:14px 0px 35px;"></div> 	 	-->
                            
                        </div>

                        <div class="one_half last" style="margin-left: -5px;">
                            <!--
                            <blockquote class="full"><strong>Procesní přístup nabízí dostatek významných měřitelných přínosů</strong> nejen komerčním podnikům, ale i státní správě, vzdělávacím institucím a všem těm organizacím, kde je<strong> management aktivní</strong> při vytváření konkurenceschopného podniku či efektivní státní správy<strong> a má vůli k týmové souhře napříč organizační strukturou.</strong>
                            </blockquote>
							-->
             
                                <h1 style="display: inline;"><?php echo $lang['HOMEPAGE_NEWS']; ?></h1>
								<div class="separator" style="height:33px;"></div>
                            <!--
						    <h1 style="display: inline;text-align:right">Novinky</h1>&nbsp; <a style="display: inline;" href="news.html" class="read_more">archív novinek</a> 
                            -->
                          
                            <div class="block_blog_type_8">

							     <article class="no_f_pic">
                                    <div class="info">
                                        <a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>" class="date"><span><?php echo $lang['HOMEPAGE_NEWS1_DATE1']; ?></span><?php echo $lang['HOMEPAGE_NEWS1_DATE2']; ?></a>
                                        <div class="clearboth"></div>
                                    </div>

                                    <div class="content">
                                       
                                            <h4><?php echo $lang['HOMEPAGE_NEWS1_TITTLE']; ?></h4>
                                        <div class="line_2" style="margin:1px 0px 0px;"></div>
                                        <p><?php echo $lang['HOMEPAGE_NEWS1_TEXT']; ?><a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK1']; ?>"><?php echo $lang['HOMEPAGE_NEWS1_TEXT2']; ?></a></p>

                                        <a href="<?php echo $lang['HOMEPAGE_NEWS1_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
                                    </div>

                                    <div class="clearboth"></div>

                                </article>
							
      				           <article class="no_f_pic">
                                    <div class="info">
                                        <a href="<?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>" class="date"><span><?php echo $lang['HOMEPAGE_NEWS2_DATE1']; ?></span><?php echo $lang['HOMEPAGE_NEWS2_DATE2']; ?></a>
                                        <div class="clearboth"></div>
                                    </div>

                                    <div class="content">
                                        
                                            <h4><?php echo $lang['HOMEPAGE_NEWS2_TITTLE']; ?></h4>
                                        <div class="line_2" style="margin:1px 0px 0px;"></div>
                                        <p><?php echo $lang['HOMEPAGE_NEWS2_TEXT']; ?></p>

                                        <a href="<?php echo $lang['HOMEPAGE_NEWS2_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
                                    </div>

                                    <div class="clearboth"></div>

                                </article>
   <!--
                                <article class="no_f_pic">
                                    <div class="info">
                                        <a href="news#news-datalink" class="date"><span>08</span>2015</a>
                                        <div class="clearboth"></div>
                                    </div>

                                    <div class="content">
                                        <a href="news#news-datalink"><h4>Nový DataLink 3</h4></a>
                                        <div class="line_2" style="margin:1px 0px 0px;"></div>
                                        <p>IDSA uvedla na trh novou generaci integrační platformy DataLink 3. Třetí generace přináší, vedle řady drobných vylepšení, i několik zásadních změn, které by neměly uniknout vaší pozornosti.</p>
                                        <a href="#" class="views">14</a>
                                        <a href="/DATALINK.html" class="read_more">Více zde..</a>
                                    </div>
                                    <div class="clearboth"></div>

                                </article>

                             						
								
							<article class="no_f_pic">
								<div class="info">
									<a href="#" class="date"><span>03</span>2015</a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
									<h4>Tisková zpráva</h4>
									<div class="line_2" style="margin:1px 0px 0px;"></div>
									<p>IDS Advisory s.r.o. ukončuje spolupráci se společností itelligence, a.s. v oblasti implementace a podpory produktů procesní platformy ARIS. </p>
									
									<a href="/news.html" class="read_more">Více zde..</a>
								</div>
					

								<div class="clearboth"></div>
							
							</article>	-->
							       
                             <a style="margin-right: 250px;" href="<?php echo $lang['HOMEPAGE_LINK_ARCHIVE']; ?>" class="read_more"><?php echo $lang['TITLE_NEWSARCHIVE']; ?></a>

                            </div>
                        </div>        
                    <p>&nbsp;</p>
                </div>
               


				<div class="separator" style="height:33px;"></div>
                       
                <!--our partners -->
                <div class="block_our_clients">
                    <h1><?php echo $lang['TITLE_OURPARTNERS']; ?></h1>
					
					<div class="block_latest_projects_1">
						
							<div class="project">
								<div class="image">
									    <a href="http://www.attis.cz/"><img alt=""  src="images/logo_attn_bw.png" onmouseover="this.src='images/logo_attn.png'" onmouseout="this.src='images/logo_attn_bw.png'" /></a>
								</div>
								
								<div class="description">
								
									<p class="tags"><a href="partners.html">ATTN Consulting s.r.o.</a></p>
								</div>
								
								<div class="line_2"></div>
							</div>
							
							
							<div class="project">
								<div class="image">
									    <a href="http://www.audiso.cz/"><img alt=""  src="images/logo_audiso_bw.png" onmouseover="this.src='images/logo_audiso.png'" onmouseout="this.src='images/logo_audiso_bw.png'" /></a>
								</div>
								
								<div class="description">
								
									<p class="tags"><a href="partners.html">AUDISO a.s.</a></p>
								</div>
								
								<div class="line_2"></div>
							</div>
							

							
							<div class="project">
								<div class="image">
									<a href="https://www.tacr.cz/index.php/cz/"><img alt=""  src="images/logo_tacr_bw.png" width="95%" onmouseover="this.src='images/logo_tacr.png'" onmouseout="this.src='images/logo_tacr_bw.png'" /></a>
							
								</div>
								
								<div class="description">
							
									<p class="tags"><a href="partners.html">Technologická agentura České republiky</a></p>
								</div>
								
								<div class="line_2"></div>
							</div>
					
						    <div class="project">
							 <div class="image">
								    <a href="http://www.softwareag.com/corporate/default.asp"><img alt=""  src="images/logo_sag_bw.png" onmouseover="this.src='images/logo_sag.png'" onmouseout="this.src='images/logo_sag_bw.png'" /></a>
								</div>
								
								<div class="description">
									
									<p class="tags"><a href="partners.html">SOFTWARE AG</a></p>
								</div>
								
								<div class="line_2"></div>
							</div>
							
							<div class="clearboth"></div>
						</div>
					
			

                        <div class="clearboth"></div>
                    </div>

                </div><!--our partners-->

                <div class="clearboth"></div>
            </div>
        </div>
    </div>
    <!-- CONTENT END -->

    <!-- FOOTER BEGIN -->
    <?php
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
    <noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-PN6CTN"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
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
            j.src =
                '//www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PN6CTN');
    </script>
    <!-- End Google Tag Manager -->

</body>

</html>