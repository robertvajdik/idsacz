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
						<div class="block_title"> <h1><?php echo $lang['EVENTS_PLAN']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_EVENTS']; ?></span></p>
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
						
						<div class="block_contact_us_type_1">
					
					<div class="send_message">

					    <h4><?php echo $lang['EVENTS_TITLE']; ?></h4>  

								<div class="form">
										<form id="contact_form" method="post" action="https://www.idsa.cz/php/events_form.php">

											<p class="label"><?php echo $lang['EVENTS_COMPANY']; ?></p>
											<div class="field">
												<input type="text" name="company" value="<?php echo htmlspecialchars($_GET['company'] ?? ''); ?>">
											</div>

											<p class="label"><?php echo $lang['EVENTS_NAME']; ?> <span><?php echo $lang['EVENTS_REQUIRED']; ?></span></p>
											<div class="field">
												<input type="text" name="name" class="req" value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>">
											</div>

											<p class="label"><?php echo $lang['EVENTS_EMAIL']; ?> <span><?php echo $lang['EVENTS_REQUIRED']; ?></span></p>
											<div class="field">
												<input type="text" name="email" class="req" value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>">
											</div>

											<p class="label"><?php echo $lang['EVENTS_MOBILE']; ?> <span><?php echo $lang['EVENTS_NOREQUIRED']; ?></span></p>
											<div class="field">
												<input type="text" name="mobile" value="<?php echo htmlspecialchars($_GET['mobile'] ?? ''); ?>">
											</div>

											<p class="label"><?php echo $lang['EVENTS_AMOUNT']; ?> <span><?php echo $lang['EVENTS_AMOUNT_NUMBER']; ?></span></p>
											<div class="field">
												<input type="text" name="amount" value="<?php echo htmlspecialchars($_GET['amount'] ?? '1'); ?>">
											</div>

											<p class="label"><?php echo $lang['EVENTS_TOPIC']; ?></p>
											<div class="field_checkbox">
												<label><input type="checkbox" name="ARIS" value="ARIS" <?php echo !empty($_GET['ARIS']) ? 'checked' : ''; ?>> <?php echo $lang['EVENTS_TOPIC_OPT1']; ?></label><br>
												<label><input type="checkbox" name="AI" value="AI" <?php echo !empty($_GET['AI']) ? 'checked' : ''; ?>> <?php echo $lang['EVENTS_TOPIC_OPT2']; ?></label><br>
												<label><input type="checkbox" name="GRC" value="GRC" <?php echo !empty($_GET['GRC']) ? 'checked' : ''; ?>> <?php echo $lang['EVENTS_TOPIC_OPT3']; ?></label><br>
											</div>

											<p class="label"><?php echo $lang['EVENTS_MORETIPS']; ?></p>
											<div class="textarea">
												<textarea name="message" cols="50" rows="5"><?php echo htmlspecialchars($_GET['message'] ?? ''); ?></textarea>
											</div>

											<input type="hidden" name="recaptcha_token" id="recaptchaToken">

											<div class="button">
												<input type="submit" class="general_button" value="<?php echo $lang['EVENTS_SENDUS_SEND']; ?>" name="submit_quote">
											</div>                                              
										</form>
									</div>


                  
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