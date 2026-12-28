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

                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_PARTNERS']; ?>"><?php echo $lang['MENU_PARTNERS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PARTNERS']; ?></span></a>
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
						<div class="block_title"> <h1><?php echo $lang['TOPBAR_PARTNERS']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_PARTNERS']; ?></span></p>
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
			<div class="inner" style="min-height:600px;">
				<div class="general_content">
					<div class="main_content">
					<div class="separator" ></div>
				 		
						<div id="filter" class="block_filter_1">
							<ul>
								<li class="active"><a href="all"><?php echo $lang['TITLE_ALL']; ?></a></li>
								<li><a href="cz"><?php echo $lang['TITLE_CZECH']; ?></a></li>
								<li><a href="internacional"><?php echo $lang['TITLE_INTERNACIONAL']; ?></a></li>

							</ul>
						</div>
					   
				
						<div id="filtered_container" class="block_portfolio_3 c_3">
							<!--
							<div class="item cz">
								<div class="image">
									<img src="images/partner_ATTIS.png" alt="ATTIS software s.r.o.">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="https://www.attis.cz/o-nas" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="https://www.attis.cz/o-nas" target="_blank">ATTIS software s.r.o.</a></span></h6>
									<p class="tags">Jsme certifikovaným partnerem společnosti "ATTIS software pro dodávky a podporu modulárního software ATTIS zaměřeného zejména na řízení a zvyšování výkonnosti organizace a hodnocení a motivaci zaměstnanců.</p> 
								</div>
							</div>
							-->



							<div class="item cz">
								<div class="image">
									<img src="images/partners_NRB.png" alt="Národní rozvojová banka, a.s.">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="https://www.nrb.cz/" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="https://www.idsa.cz/download/elektromobilita-nrb-idsa.pdf" target="_blank"><?php echo $lang['PARTNER_NRB_NAME']; ?></a></span></h6>
									<p class="tags"><?php echo $lang['PARTNER_NRB_DESC']; ?></p>
								</div>
							</div>

							<div class="item cz">
								<div class="image">
									<img src="images/partner_zoty1.png" alt="Zoty s.r.o">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="http://www.zoty.cz/" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="http://www.zoty.cz/" target="_blank"><?php echo $lang['PARTNER_ZOTY_NAME']; ?></a></span></h6>
									<p class="tags"><?php echo $lang['PARTNER_ZOTY_DESC']; ?></p>
								</div>
							</div>  
							

							<!--
							<div class="item internacional">
								<div class="image">
									<img src="images/partner_netia.png" alt="CONTRAST CONSULTING PRAHA, spol. s r.o.">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="http://www.controlling.cz" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="http://netia-it.cz/" target="_blank">NETIA s.r.o.</a></span></h6>
									<p class="tags">To nejlepší ze světa projektového řízení s podporou špičkových SW nástrojů Primavera. V kooperaci se společností Netia, která je Gold partnerem Oracle a certifikovaným resselerem pro produkty Oracle Primavera a Oracle PPM.</p>
                				</div>
							</div>
							-->
              

											
							<div class="item internacional">
								<div class="image">
									<img src="images/partner_ARIS.png" alt="SAG Aris GmbH">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="https://ariscommunity.com/partners/ids-advisory" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="https://ariscommunity.com/partners/ids-advisory" target="_blank"><?php echo $lang['PARTNER_SAG_NAME']; ?></a></span></h6>
									<p class="tags"><?php echo $lang['PARTNER_SAG_DESC']; ?></p>
								</div>
							</div>
              
													<div class="item cz" style="margin-top: 8px;">
								<div class="image">
									<img src="images/partners_TACR.png" alt="Technologická agentura České republiky">
									<div class="info">
										<div class="icons">
											<ul>
												<li><a href="https://tacr.gov.cz/" target="_blank" class="icon_link">Link</a></li>
											</ul>
										</div>
									</div>
								</div>
								
								<div class="description">
									<h6><span><a href="https://tacr.gov.cz/" target="_blank"><?php echo $lang['PARTNER_TACR_NAME']; ?></a></span></h6>
									<p class="tags"><?php echo $lang['PARTNER_TACR_DESC']; ?></p>
            					</div>
							</div>  


							
				
              
              
							
		        
				      
							
							<div class="clearboth"></div>
						</div>
						</div>		
			  
			
               	
					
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