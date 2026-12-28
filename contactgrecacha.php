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
	<script src='<?php echo $lang['RECAPCHA']; ?>'></script>
    <!-- HEAD END -->
	
</head>


<body>
    <div class="wrapper sticky_footer">
        <!-- HEADER BEGIN -->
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
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_COMPANY']; ?>:</span> IDS Advisory s.r.o.</p>
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_ADDRESS']; ?>:</span> Otiskova 2823/30, Líšeň, 628 00 Brno</p>
									<div class="separator" style="height:14px;"></div>
                  
									<p><span class="text_subtitle_2"> <?php echo $lang['CONTACT_IDENTIFICATION']; ?>:</span> 01428861</p>
									<p><span class="text_subtitle_2"> <?php echo $lang['CONTACT_TAXIDENTIFICATION']; ?>:</span> CZ01428861</p>
									<p><span class="text_subtitle_2"> <?php echo $lang['CONTACT_DUNS']; ?>:</span> 361297035</p>
									<p><span class="text_subtitle_2"> <?php echo $lang['CONTACT_DATABOX']; ?>:</span> mr8rw2y</p>
								    <p><?php echo $lang['CONTACT_FILE']; ?></p>
									
								    <div class="separator" style="height:14px;"></div>
                  
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_BANK']; ?>:</span> Raiffeisenbank a.s.</p>
								    <p><span class="text_subtitle_2"><?php echo $lang['CONTACT_ACCOUNT']; ?>:</span> 7451254001/5500</p>  
									<?php echo $lang['IBAN']; ?>
									<?php echo $lang['SWIFT']; ?>
									
								    <div class="separator" style="height:28px;"></div>
									
									<h4><?php echo $lang['CONTACT_PRAGUE']; ?></h4>
									<p><span class="text_subtitle_2"></span>Mendíků 9</p>
								    <p><span class="text_subtitle_2"></span>140 00 Praha 4</p>  
									<p><span class="text_subtitle_2"></span><?php echo $lang['CONTACT_LOCATION']; ?></p>  
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_GPS']; ?>: </span>N 50° 3'31,8852"  E 14° 27'2,988"</p>  
									<div class="separator" style="height:28px;"></div>
									
									<h4><?php echo $lang['CONTACT_BRNO']; ?></h4>
									<p><span class="text_subtitle_2"></span>Výstaviště 405/1 <?php echo $lang['CONTACT_BRNO_DETAIL']; ?></p>
								    <p><span class="text_subtitle_2"></span>603 00 Brno</p>  
									<p><span class="text_subtitle_2"></span><?php echo $lang['CONTACT_LOCATION']; ?></p>  
									<p><span class="text_subtitle_2"><?php echo $lang['CONTACT_GPS']; ?>: </span>N 49°11′21.991" E 16°34′12.688"</p>  
									<div class="separator" style="height:14px;"></div>                                   
                  
									<p><span class="text_subtitle_2">M:</span> +420 774 175 446</p>
							  	    <p><span class="text_subtitle_2">E:</span> 
									<span id="e547905643">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"OZB6QUp+zoAxVKa7.u_CvJ4DeHS5wbyRhYk98nrWq-ls01TPEXjg2LicGI@mtfNM3Fd\";var b=a.split(\"\").sort().join(\"\");var c=\"XiTcKX0m-Bsd\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e547905643\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script>
								    </p>
								    <p><span class="text_subtitle_2">E:</span> 
									<span id="e528316466">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"KbBGU_iLINhyCXTwFaxOS3pPHDYdE1@gvz7-AQrk09jo8nZ+mR6fs.J4quW5MVtlec2\";var b=a.split(\"\").sort().join(\"\");var c=\"5Vqq4WMXR859Bo2\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e528316466\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script>
								    </p>
								    <p><span class="text_subtitle_2">W:</span> <a href="http://www.idsa.cz" target="_blank">www.idsa.cz</a></p>
								  
								    <div class="separator" style="height:14px;"></div>
								    <p><span class="text_subtitle_2"><?php echo $lang['CONTACT_QR']; ?></span></p>
                 
                  
                  <p>&nbsp;</p>
                  <!--QR from http://zxing.appspot.com/generator/ -->
                  <div class="image_carousel"><img src="images/qr.png" alt="QR kód IDS Advisory"/></div>
                   <div class="line_2" style="margin:32px 0px 35px;"></div>
              	</div>
							</div>
							
							<div class="send_message">
					    <h4><?php echo $lang['CONTACT_SENDUS_LABEL']; ?></h4>  

								<div class="form">
									<form id="contact_form" method="post" action="contact.php" >
							     
										<p class="label"><?php echo $lang['CONTACT_NAME']; ?> <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="field"><input type="text" name="Name" class="req"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_EMAIL']; ?> <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="field"><input type="text" name="Email" class="req"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_SUBJECT']; ?> </p>
										<div class="field"><input name="Subject" type="text" placeholder="<?php echo $_GET['subject'];?>"></div>
										
										<p class="label"><?php echo $lang['CONTACT_SENDUS_MESSAGE']; ?>  <span><?php echo $lang['CONTACT_SENDUS_REQUIRED']; ?></span></p>
										<div class="textarea"><textarea name="Message" cols="1" rows="1" class="req"></textarea></div>
					
	

										
										<p><b><?php echo $lang['CONTACT_WORKSHOP_RECAPCHA']; ?></b></p>
										
									<?php	
									$domain = $_SERVER["SERVER_NAME"];
										if($domain == "www.idsa.cz"){
											
											?>
											<div class="g-recaptcha" data-sitekey="6Le_mxgUAAAAAPfLQXb-KERx5mVWHkBqecrys_6N"></div>
											<?php	}
										if($domain == "www.idsa.eu"){
											?>
											 <div class="g-recaptcha" data-sitekey="6LfC05YUAAAAAP2xrkqAxH-W-UEYYZIPLxagmRQr"></div>
										<?php
										}
									 ?>
									 <p>&nbsp;</p>
									 <div class="button">&nbsp;<input type="submit" class="general_button" value="<?php echo $lang['CONTACT_SENDUS_SEND']; ?>" name="submit_quote"></div>
									
                  </form>
                  <?php
				     
                     		$email;$comment;$captcha;
							if (isset($_POST['submit_quote'])){
                    
								if(isset($_POST['email'])){
									$email=$_POST['email'];
								}
								if(isset($_POST['g-recaptcha-response'])){
								  $captcha=$_POST['g-recaptcha-response'];
								}
								if(!$captcha){
								  echo '<p>&nbsp;</p><p style="color:red">' . $lang['CONTACT_WORKSHOP_RECAPCHA_CHECK'] .'</p>';
								  exit;
								}
								$domain = $_SERVER["SERVER_NAME"];
								if($domain == "www.idsa.cz"){
								
									$secretKey = "6Le_mxgUAAAAAGqi4PgUO5Jy5I0G95y0uWvmkv78";
								}
								if($domain == "www.idsa.eu"){
									
									$secretKey = "6LfC05YUAAAAAEQxQfrd4fk_nEbYYmsO5gRrsZeS";
								}
								
								
								//$secretKey = "6Le_mxgUAAAAAGqi4PgUO5Jy5I0G95y0uWvmkv78";
								$ip = $_SERVER['REMOTE_ADDR'];
								$response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
								$responseKeys = json_decode($response,true);
								if(intval($responseKeys["success"]) !== 1) {
								  echo '<h2>You are spammer !</h2>';
								} else {
									   unset($_POST["g-recaptcha-response"]);        
									   unset($_POST["submit_quote"]);   
									
										$emailTo = "XXXinfo@idsa.cz"; 
										//$emailTo = "robert.vajdik@idsa.cz"; 
										
										$headers = "MIME-Version: 1.0\r\n";
										$headers .= "Content-type: text/html; charset=utf-8\r\n";
										
										if(isset($_POST['Email'])){
											$email=$_POST['Email'];
											$headers .= 'From: <'.$email.'>' . "\r\n";
										}else{
												$headers .= 'From: <info@idsa.cz>' . "\r\n";
										}
										
										//$headers .= 'From: <robert.vajdik@idsa.cz>' . "\r\n";
										/*$headers .= 'From: <' + $email + '>' . "\r\n";
										$headers .= 'Cc: bobanek@gmail.com' . "\r\n";*/

										if(!empty($_POST['Subject'])){
												$subject = $lang['CONTACT_ORDER_SUBJECT'].": ".$_POST['Subject']; // Enter your subject here
										}else{
												$subject = $lang['CONTACT_ORDER_SUBJECT']; 
										}
										
										$body = "";
									    $body .= "<h3>".$lang['CONTACT_ORDER_SUBJECT']."</h3> ";
										
										reset($_POST);
										while (list($key, $val) = each($_POST)) {
										 
											$title = ucwords(strtolower($key));
											$body .= "<b>$title:</b> ";
											$body .=  $val;
											$body .= "<br>";
										
										}
										
										//$body .= $_POST['Email'];
										
										
								  
								    $result = mail($emailTo, $subject, $body, $headers, $attachments);       
									?>
									 <p style="color: green";><?php echo $lang['MAIL_SEND']; ?></p>
									<?php
								    
								}
						}//if 
                  
              ?>
									<script type="text/javascript">
									/*	$(function () {
											$('#contact_form').ajaxForm({
												beforeSubmit : function() {return init_validation('#contact_form');},
												success : function() {
													alert('Zpráva byla odeslána!');
													$('#contact_form').resetForm();
												}
											});
										});  */
									</script>
								</div>
								   <div class="line_2" style="margin:283px 0px 35px;"></div>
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