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

	<script src="https://www.google.com/recaptcha/api.js?render=6LegBq4oAAAAAJa1uBoVIHb4PQ-Wr0b2q9-AvivK"></script>
	<script>
	grecaptcha.ready(function() {
		grecaptcha.execute('6LegBq4oAAAAAJa1uBoVIHb4PQ-Wr0b2q9-AvivK', {action: 'submit'}).then(function(token) {
			document.getElementById('recaptchaToken').value = token;
		});
	});
	</script>
	
</head>

<body>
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
                                </li>
-->

                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                            
								<li><a href="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                                </li>
							</ul>
                        </nav>

                        <div class="clearboth"></div>
                    </div>
                </section>

				<section class="section_title">
					<div class="inner">
						<div class="block_title"> <h1><?php echo $lang['TOPBAR_CONTATS']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_CONTATS']; ?></span></p>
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
						
						<div class="block_contact_us_type_2">
							<div class="col_left">
						     
								<div class="address">
									<h4><?php echo $lang['CONTACT_LABEL']; ?></h4>
									<div class="separator" style="height:7px;"></div>                  
									<?php echo contact_line($lang['CONTACT_COMPANY'], contact('company')); ?>
									<?php echo contact_line($lang['CONTACT_ADDRESS'], contact_join(', ', contact('street'), contact('district'), contact_join(' ', contact('zip'), contact('city')))); ?>
									<div class="separator" style="height:14px;"></div>

									<?php echo contact_line($lang['CONTACT_IDENTIFICATION'], contact('company_id')); ?>
									<?php echo contact_line($lang['CONTACT_TAXIDENTIFICATION'], contact('vat_id')); ?>
									<?php echo contact_line($lang['CONTACT_DUNS'], contact('duns')); ?>
									<?php echo contact_line($lang['CONTACT_DATABOX'], contact('databox')); ?>
									<div class="separator" style="height:7px;"></div>
									<p style="font-size: 12px;"><?php echo htmlspecialchars(contact(($lang['HTML_LANG'] ?? 'cs') === 'en' ? 'register_en' : 'register_cs')); ?></p>

									<div class="separator" style="height:14px;"></div>

									<?php echo contact_line($lang['CONTACT_BANK'], contact('bank')); ?>
									<?php echo contact_line($lang['CONTACT_ACCOUNT'], contact('account')); ?>
									<?php echo contact_line('IBAN', contact('iban')); ?>
									<?php echo contact_line('SWIFT', contact('swift')); ?>

								    <div class="separator" style="height:28px;"></div>
									<!-- RV comment out offices
									<h4><?php echo $lang['CONTACT_PRAGUE']; ?></h4>
									<p><span class="text_subtitle_2"></span>Mendíků 9</p>
								    <p><span class="text_subtitle_2"></span>140 00Praha 4</p>  
									<p><span class="text_subtitle_2"></span><?php echo $lang['CONTACT_LOCATION']; ?></p>  
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_GPS']; ?>: </span>N50° 3'31,8852"  E14° 27'2,988"</p>  
									<div class="separator" style="height:28px;"></div>
									
									<h4><?php echo $lang['CONTACT_BRNO']; ?></h4>
									<p><span class="text_subtitle_2"></span>Výstaviště 405/1 <?php echo $lang['CONTACT_BRNO_DETAIL']; ?></p>
								    <p><span class="text_subtitle_2"></span>603 00 Brno</p>  
									<p><span class="text_subtitle_2"></span><?php echo $lang['CONTACT_LOCATION']; ?></p>  
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_GPS']; ?>: </span>N 49°11′21.991" E 16°34′12.688"</p>  
									<div class="separator" style="height:14px;"></div>                                   
									-->

									<?php echo contact_line('M', contact('phone')); ?>
									<?php foreach (array_filter([contact('email'), contact('email2')]) as $email): ?>
									<p><span class="text_subtitle_2">E:</span> <?php echo email_html($email); ?></p>
									<?php endforeach; ?>
								    <p><span class="text_subtitle_2">W:</span> <a href="http://www.idsa.cz" target="_blank">www.idsa.cz</a></p>
								  
									<?php if (contact('qr_image') !== ''): ?>
									<div class="separator" style="height:14px;"></div>
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_QR']; ?></span></p>
									<p>&nbsp;</p>
									<img class="qr_code" src="<?php echo htmlspecialchars(contact('qr_image')); ?>" width="200" height="200" alt="QR kód IDS Advisory">
									<?php endif; ?>
                   <div class="line_2" style="margin:32px 0px 35px;"></div>
              	</div>
					</div>	
					<div class="send_message">

					    <h4><?php echo $lang['CONTACT_SENDUS_LABEL']; ?></h4>  

								<div class="form">
									<form id="contact_form" method="post" action="https://www.idsa.cz/php/contact_form.php" >   <!-- echo $lang['CONTACT_FORM']; ?> -->
							     
										<p class="label"><?php echo $lang['CONTACT_NAME']; ?> <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="field"><input type="text" name="name" class="req"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_EMAIL']; ?> <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="field"><input type="text" name="email" class="req"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_SUBJECT']; ?> </p>
										<div class="field"><input name="subject" type="text" placeholder="<?php echo htmlspecialchars(is_string($_GET['subject'] ?? null) ? $_GET['subject'] : ''); ?>"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_MESSAGE']; ?>  <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="textarea"><textarea name="message" cols="1" rows="1" class="req"></textarea></div>

									<p class="form_privacy"><?php echo $lang['PRIVACY_CONTACT']; ?> <a href="<?php echo privacy_link($lang['HTML_LANG'] ?? 'cs'); ?>"><?php echo $lang['PRIVACY_TITLE']; ?></a></p>
									<input type="hidden" name="recaptcha_token" id="recaptchaToken">
									<div class="button">&nbsp;<input type="submit" class="general_button"  value="<?php echo $lang['CONTACT_SENDUS_SEND']; ?>" name="submit_quote"></div>
											
                  					</form>
                  
								</div>
								   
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