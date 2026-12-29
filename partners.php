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

                        <?php $menuPage = 'PARTNERS'; include 'php/menu.php'; ?>
						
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
									<img src="images/partner_attis.png" alt="ATTIS software s.r.o.">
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
									<img src="images/partners_nrb.png" alt="Národní rozvojová banka, a.s.">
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
									<img src="images/partner_aris.png" alt="SAG Aris GmbH">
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
									<img src="images/partners_tacr.png" alt="Technologická agentura České republiky">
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

	<?php include 'php/gtm.php'; ?>
</body>


</html>