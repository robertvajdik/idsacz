    <footer class="alternative">
        <div id="footer">
            <div class="section_top">
                <?php if (isset($lang['NEWSLETTER_LANG'])): ?>
                <?php
                    require_once __DIR__ . '/../admin/recaptcha.php';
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
                        <p><?php echo $lang['NEWSLETTER_NOTE']; ?> <a href="<?php echo privacy_link($lang['NEWSLETTER_LANG']); ?>"><?php echo $lang['PRIVACY_TITLE']; ?></a></p>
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
                        <p class="phone">&nbsp;&nbsp;<strong>M:</strong> <span class="num"><?php echo preg_replace('/^(\+\d+) (.+)$/', '$1 <span>$2</span>', htmlspecialchars(contact('phone'))); ?></span>
                        </p>
                        <p class="phone">&nbsp;&nbsp;<strong>A:</strong> <span class="num"><?php echo htmlspecialchars(contact_join(', ', contact('street'), contact('city'))); ?></span></p>
                        <p class="phone">&nbsp;&nbsp;<strong>E:</strong> <span class="num"> 
                <?php echo email_html(contact('email')); ?>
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
    <script>
        // E-mail links from email_html()
        document.querySelectorAll('[data-email]').forEach(function (place) {
            var link = document.createElement('a');
            link.textContent = atob(place.dataset.email);
            link.href = 'mailto:' + link.textContent;
            place.replaceChildren(link);
        });
    </script>
    
<!--google analytic -->
