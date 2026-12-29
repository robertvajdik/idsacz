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

                        <?php include 'php/menu.php'; ?>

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

	
	<?php include 'php/gtm.php'; ?>
	

 </body> 


</html>