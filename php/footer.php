    <footer class="alternative">
        <div id="footer">
            <div class="section_top">
                <?php if (isset($lang['NEWSLETTER_LANG'])): ?>
                <?php
                    require_once __DIR__ . '/../adm/recaptcha.php';
                    $newsletterCheck = recaptcha_config('recaptcha_newsletter');
                ?>
                <div class="inner">
                    <form class="block_newsletter" action="/subscribe.php" method="post"<?php if ($newsletterCheck): ?> data-sitekey="<?php echo htmlspecialchars($newsletterCheck['site_key']); ?>" data-script="<?php echo RECAPTCHA_SCRIPT_URL; ?>"<?php endif; ?>>
                        <input type="hidden" name="recaptcha_token">
                        <label for="newsletter_email"><?php echo $lang['NEWSLETTER_TITLE']; ?></label>
                        <input type="hidden" name="lang" value="<?php echo $lang['NEWSLETTER_LANG']; ?>">
                        <input type="text" name="website" class="newsletter_website" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input type="email" id="newsletter_email" name="email" maxlength="254" autocomplete="email" placeholder="<?php echo $lang['NEWSLETTER_EMAIL']; ?>" required>
                        <button type="submit"><?php echo $lang['NEWSLETTER_BUTTON']; ?></button>
                        <p class="newsletter_error" role="alert" hidden><?php echo $lang['NEWSLETTER_ERROR']; ?></p>
                        <p><?php echo $lang['NEWSLETTER_NOTE']; ?></p>
                    </form>
                    <?php if ($newsletterCheck): ?><script src="/layout/js/newsletter.js?v=1" defer></script><?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="inner">
                    <div class="block_to_top">
                        <a href="#">BACK TO TOP</a>
                    </div>

                    <div class="block_footer_menu">
                        <ul>
                            <li><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a></li>
                            <li><a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><?php echo $lang['MENU_SERVICES']; ?><span class="subtext"><?php echo $lang['MENU_SUB_SERVICES']; ?></span></a></li>
                            <li><a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><?php echo $lang['MENU_PRODUCTS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PRODUCTS']; ?></span></a></li>
                            <li><a href="<?php echo $lang['MENU_LINK_PARTNERS']; ?>"><?php echo $lang['MENU_PARTNERS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PARTNERS']; ?></span></a></li>
                            <li><a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['MENU_PEOPLE']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PEOPLE']; ?></span></a></li>
                          <!--  <li><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a></li>-->
                            <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                        </ul>
                    </div>

                    <div class="block_footer_contacts">
                        <p class="phone">&nbsp;&nbsp;<strong>M:</strong> <span class="num">+420 <span>774 175 446</span></span>
                        </p>
                        <p class="phone">&nbsp;&nbsp;<strong>A:</strong> <span class="num">Otiskova 2823/30, Brno</span></p>
                        <p class="phone">&nbsp;&nbsp;<strong>E:</strong> <span class="num"> 
                <!--http://www.maurits.vdschee.nl/php_hide_email-->
                    <span id="e558741677">[javascript protected email address]</span>
                            <script type="text/javascript">
                                /*<![CDATA[*/
                                eval("var a=\"qwnM_ZbYJTmyaWxIiVC1F08LeG2ozUk79+Ev3spdgXuB@c5Qr6-4hlPOD.NtjASKHfR\";var b=a.split(\"\").sort().join(\"\");var c=\"6P5OW6@tXnBR\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e558741677\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"") /*]]>*/
                            </script>
                            <!--google recaptcha inf<a href="http://www.google.com/recaptcha/mailhide/d?k=015spPG0t_s3xOJsDmAfgzHg==&amp;c=D8I9jvu0UmqUsBN0GMtfTkEJQuq2AFul2ec_4urbJv4=" onclick="window.open('http://www.google.com/recaptcha/mailhide/d?k\075015spPG0t_s3xOJsDmAfgzHg\75\75\46c\75D8I9jvu0UmqUsBN0GMtfTkEJQuq2AFul2ec_4urbJv4\075', '', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=0,resizable=0,width=500,height=300'); return false;" title="Reveal this e-mail address">...</a>@idsadvisory.cz -->
                            </span>
                        </p>
                    </div>

                    <div class="clearboth"></div>
                </div>
            </div>

            <section class="section_bottom">
                <div class="inner">
                    <div class="block_bottom_social">
                        <!-- <ul>
                                <li><a href="#" class="icon_1">Facebook</a></li>
                                <li><a href="skype:humpolicek?chat" class="icon_4">Skype</a></li>
                               
              	<li><a href="#" class="icon_2">Twitter</a></li>
								<li><a href="#" class="icon_3">Vimeo</a></li>
								<li><a href="#" class="icon_4">Skype</a></li>
								<li><a href="#" class="icon_5"></a></li>
								<li><a href="#" class="icon_6"></a></li>
								<li><a href="#" class="icon_7">YouTube</a></li> 
                            </ul> -->
                    </div>

                    <div class="block_copyrights">
                        <p> <?php echo $lang['FOOTER_COPYRIGHT1']; ?>
                            <script type="text/javascript">
                                document.write(new Date().getFullYear());
                            </script><?php echo $lang['FOOTER_COPYRIGHT2']; ?></p>
                    </div>

                    <div class="clearboth"></div>
                </div>
            </section>
        </div>
    </footer>
    
<!--google analytic -->
