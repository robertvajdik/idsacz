<?php
// Personal data on this website (GDPR): /cs/privacy, /en/privacy.
// Company, address and e-mail come from the admin (Contact). Keep the text true: when
// the forms, cookies or measuring change, change it here too.
include_once 'php/common.php';
require_once 'adm/recaptcha.php';

$language = $lang['HTML_LANG'] ?? 'cs';
$otherLanguage = privacy_link($language === 'en' ? 'cs' : 'en');
$recaptcha = recaptcha_config('recaptcha_newsletter');
$saved = seo_saved();
$analytics = seo_setting($saved, 'google_analytics_id') !== '';
$ads = seo_setting($saved, 'google_ads_id') !== '';
$company = htmlspecialchars(contact('company'));
$controller = htmlspecialchars(contact_join(', ', contact('company'), contact('street'), contact_join(' ', contact('zip'), contact('city')),
    contact('company_id') === '' ? '' : ($language === 'en' ? 'company ID ' : 'IČ ') . contact('company_id')));
$email = email_html(contact('email'));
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

                                <li><a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['MENU_PEOPLE']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PEOPLE']; ?></span></a>
                                </li>
<!--
                                <li><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a>
                                </li>
-->
                                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                            	
								<li><a href="<?php echo htmlspecialchars($otherLanguage); ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                                </li>
							
							
							</ul>
                        </nav>

                        <div class="clearboth"></div>

                    </div>
                </section>
				
				<section class="section_title">
					<div class="inner">
						<div class="block_title"><p class="band_title"><?php echo $lang['PRIVACY_TITLE']; ?></p></div>

						<div class="block_breadcrumbs">
							<p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['PRIVACY_TITLE']; ?></span></p>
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
				<div class="general_content news_article privacy">
				<?php if ($language === 'en'): ?>
					<h1>How we handle your personal data</h1>
					<p>What data <?php echo $company; ?> gets when you visit this website, write to us or subscribe to our news, and what you can ask of us.</p>

					<h2>Who is responsible for your data</h2>
					<p>The controller is <?php echo $controller; ?>. You can write to us about anything on this page at <?php echo $email; ?>.</p>

					<h2>When you write to us</h2>
					<p>The contact form sends us your name, e-mail address, subject and message by e-mail. The website does not store them in its database. We use them only to answer you and to deal with what you wrote about, and keep the e-mails for as long as that takes.</p>
					<p>The legal basis is our legitimate interest in answering you, Article 6(1)(f) of the GDPR, or steps before entering into a contract if you ask for an offer, Article 6(1)(b).</p>
					<p>Google reCAPTCHA protects the form against robots. It loads when you open the contact page and receives your IP address and data about your browser and behaviour on the page.</p>

					<h2>When you subscribe to our news</h2>
					<h3>What we store</h3>
					<ul>
						<li>your e-mail address and the language of the news,</li>
						<li>when you asked for the news and when you confirmed it, and the IP address the request came from,</li>
						<li>which articles we sent you and whether an e-mail could not be delivered,</li>
						<li>when you unsubscribed.</li>
					</ul>
					<p>If you gave us your consent in another way than on this website, we entered your address by hand and have no IP address. We do not track whether you open the e-mails or click the links in them.</p>

					<?php if ($recaptcha): ?><p>Google reCAPTCHA protects this form too. It loads when you start using the form.</p><?php endif; ?>

					<h3>Why, and on what legal basis</h3>
					<ul>
						<li><strong>Sending news:</strong> your consent, Article 6(1)(a) of the GDPR. We send nothing until you confirm your address with the link in our e-mail.</li>
						<li><strong>Proof of consent and protection of the form against abuse:</strong> our legitimate interest, Article 6(1)(f) of the GDPR. We need to be able to show that you agreed, and to stop robots from signing up other people.</li>
					</ul>
					<p>Giving us your address is voluntary. Without it we only cannot send you the news.</p>

					<h3>How long we keep it</h3>
					<ul>
						<li><strong>Request you have not confirmed:</strong> the link stops working after 7 days and we then delete the request automatically.</li>
						<li><strong>Subscription:</strong> until you unsubscribe.</li>
						<li><strong>After you unsubscribe:</strong> we send you nothing more. We keep the record of your subscription so that we can prove your consent and do not add you again by mistake. We delete it when you ask us to.</li>
					</ul>

					<h2>Cookies and measuring visits</h2>
					<ul>
						<li><strong>Necessary cookies:</strong> <code>PHPSESSID</code> (until you close the browser) and <code>lang</code> (30 days). They remember the language you chose.</li>
						<?php if ($analytics): ?><li><strong>Google Analytics:</strong> shows us how many people visit the website and which pages they read. It uses cookies whose names start with <code>_ga</code>, valid for up to 2 years.</li><?php endif; ?>
						<?php if ($ads): ?><li><strong>Google Ads:</strong> shows us which visits came from our advertisements. It uses cookies whose names start with <code>_gcl</code>, valid for up to 90 days.</li><?php endif; ?>
						<li><strong>Google Fonts and Google Tag Manager:</strong> your browser downloads the fonts and the measuring code from Google, which therefore receives your IP address.</li>
					</ul>
					<p>You can delete or block cookies in your browser settings. The website works without them.<?php if ($analytics): ?> You can switch off Google Analytics with <a href="https://tools.google.com/dlpage/gaoptout?hl=en" target="_blank" rel="noopener">Google’s browser add-on</a>.<?php endif; ?> Google describes what it does with the data on the page <a href="https://policies.google.com/technologies/partner-sites?hl=en" target="_blank" rel="noopener">How Google uses information from sites that use its services</a>.</p>

					<h2>Who else handles the data</h2>
					<p>We do not sell your data. What you send us in the forms we do not give to anyone for advertising. These providers handle data for us:</p>
					<ul>
						<li>the company hosting our website and its database,</li>
						<li>Cloudflare, which protects the website and passes the forms on to it,</li>
						<li>Microsoft, whose Microsoft 365 service handles our e-mail,</li>
						<li>Google, whose services check the forms, measure visits and supply the fonts.</li>
					</ul>
					<p>Some of them belong to groups based in the USA. If data is transferred outside the European Union, it is under the EU-U.S. Data Privacy Framework or the standard contractual clauses of the European Commission.</p>

					<h2>Your rights</h2>
					<p><strong>You can withdraw your consent to receiving news at any time</strong> with the “Unsubscribe” link in every news e-mail, or by writing to us. This does not affect the e-mails sent before.</p>
					<p>You can also ask us to:</p>
					<ul>
						<li>tell you what data we have about you and send you a copy,</li>
						<li>correct or delete it, or restrict its use,</li>
						<li>hand it over in a format that another service can read.</li>
					</ul>
					<p>You can object to processing based on our legitimate interest. We will reply within one month.</p>
					<p>If you think we handle your data wrongly, you can complain to the Czech Office for Personal Data Protection, Pplk. Sochora 27, 170 00 Praha 7, <a href="https://uoou.gov.cz/" target="_blank" rel="noopener">uoou.gov.cz</a>.</p>

					<p class="updated">Valid from 29 December 2026</p>
				<?php else: ?>
					<h1>Jak zacházíme s vašimi osobními údaji</h1>
					<p>Jaké údaje <?php echo $company; ?> získá, když navštívíte tento web, napíšete nám nebo odebíráte naše novinky, a co po nás můžete chtít.</p>

					<h2>Kdo za vaše údaje odpovídá</h2>
					<p>Správcem je <?php echo $controller; ?>. S čímkoli z této stránky se na nás můžete obrátit na <?php echo $email; ?>.</p>

					<h2>Když nám napíšete</h2>
					<p>Kontaktní formulář nám pošle e-mailem vaše jméno, e-mailovou adresu, telefon a zprávu. Do databáze webu se neukládají. Použijeme je jen k tomu, abychom vám odpověděli a vyřídili, s čím se na nás obracíte, a e-maily uchováme po dobu, po kterou je k tomu potřebujeme.</p>
					<p>Právním základem je náš oprávněný zájem odpovědět vám podle čl. 6 odst. 1 písm. f) GDPR, nebo jednání o smlouvě podle písm. b), pokud žádáte o nabídku.</p>
					<p>Formulář chrání před roboty služba Google reCAPTCHA. Načte se, když otevřete stránku s kontakty, a dostane vaši IP adresu a údaje o prohlížeči a chování na stránce.</p>

					<h2>Když odebíráte novinky</h2>
					<h3>Co ukládáme</h3>
					<ul>
						<li>vaši e-mailovou adresu a jazyk novinek,</li>
						<li>kdy jste o novinky požádali a kdy jste odběr potvrdili, a IP adresu, ze které žádost přišla,</li>
						<li>které články jsme vám poslali a zda se některý e-mail nepodařilo doručit,</li>
						<li>kdy jste odběr zrušili.</li>
					</ul>
					<p>Pokud jste nám souhlas dali jinak než na tomto webu, zapsali jsme vaši adresu ručně a IP adresu nemáme. Nesledujeme, zda e-maily otevíráte ani zda klikáte na odkazy v nich.</p>

					<?php if ($recaptcha): ?><p>Google reCAPTCHA chrání i tento formulář. Načte se, když ho začnete používat.</p><?php endif; ?>

					<h3>Proč a na jakém právním základě</h3>
					<ul>
						<li><strong>Zasílání novinek:</strong> váš souhlas podle čl. 6 odst. 1 písm. a) GDPR. Dokud adresu nepotvrdíte odkazem v našem e-mailu, žádné novinky vám nepošleme.</li>
						<li><strong>Doložení souhlasu a ochrana formuláře před zneužitím:</strong> náš oprávněný zájem podle čl. 6 odst. 1 písm. f) GDPR. Potřebujeme umět prokázat, že jste souhlasili, a zabránit robotům, aby přihlašovali cizí lidi.</li>
					</ul>
					<p>Adresu nám dáváte dobrovolně. Bez ní vám jen nemůžeme novinky posílat.</p>

					<h3>Jak dlouho údaje uchováváme</h3>
					<ul>
						<li><strong>Nepotvrzená žádost:</strong> odkaz přestane po 7 dnech platit a žádost pak automaticky smažeme.</li>
						<li><strong>Odběr:</strong> dokud ho nezrušíte.</li>
						<li><strong>Po zrušení odběru:</strong> nic dalšího vám nepošleme. Záznam o odběru si ponecháme, abychom mohli doložit váš souhlas a omylem vás nepřidali znovu. Když nás o to požádáte, smažeme ho.</li>
					</ul>

					<h2>Cookies a měření návštěvnosti</h2>
					<ul>
						<li><strong>Nezbytné cookies:</strong> <code>PHPSESSID</code> (do zavření prohlížeče) a <code>lang</code> (30 dní). Pamatují si zvolený jazyk.</li>
						<?php if ($analytics): ?><li><strong>Google Analytics:</strong> ukazuje nám, kolik lidí web navštíví a které stránky čtou. Používá cookies, jejichž název začíná <code>_ga</code>, s platností až 2 roky.</li><?php endif; ?>
						<?php if ($ads): ?><li><strong>Google Ads:</strong> ukazuje nám, které návštěvy přišly z našich reklam. Používá cookies, jejichž název začíná <code>_gcl</code>, s platností až 90 dní.</li><?php endif; ?>
						<li><strong>Google Fonts a Google Tag Manager:</strong> písma a měřicí kód stahuje váš prohlížeč od Googlu, který tak dostane vaši IP adresu.</li>
					</ul>
					<p>Cookies můžete smazat nebo zakázat v nastavení prohlížeče. Web funguje i bez nich.<?php if ($analytics): ?> Google Analytics vypnete <a href="https://tools.google.com/dlpage/gaoptout?hl=cs" target="_blank" rel="noopener">doplňkem prohlížeče od Googlu</a>.<?php endif; ?> Co Google s údaji dělá, popisuje na stránce <a href="https://policies.google.com/technologies/partner-sites?hl=cs" target="_blank" rel="noopener">Jak Google používá informace z webů, které využívají jeho služby</a>.</p>

					<h2>Kdo další s údaji pracuje</h2>
					<p>Vaše údaje neprodáváme. To, co nám pošlete ve formulářích, nikomu nedáváme pro reklamu. S údaji pro nás pracují tito dodavatelé:</p>
					<ul>
						<li>společnost, u které máme web a jeho databázi,</li>
						<li>Cloudflare, který web chrání a předává mu odeslané formuláře,</li>
						<li>Microsoft, jehož služba Microsoft 365 zajišťuje naše e-maily,</li>
						<li>Google, jehož služby kontrolují formuláře, měří návštěvnost a dodávají písma.</li>
					</ul>
					<p>Některé z nich patří do skupin se sídlem v USA. Pokud se údaje předávají mimo Evropskou unii, děje se to podle rámce ochrany soukromí mezi EU a USA (Data Privacy Framework) nebo podle standardních smluvních doložek Evropské komise.</p>

					<h2>Vaše práva</h2>
					<p><strong>Souhlas se zasíláním novinek můžete kdykoli odvolat</strong> odkazem „Odhlásit odběr“ v každém e-mailu s novinkami, nebo nám napište. Na dříve odeslané e-maily to nemá vliv.</p>
					<p>Můžete nás také požádat, abychom:</p>
					<ul>
						<li>vám sdělili, jaké údaje o vás máme, a poslali vám jejich kopii,</li>
						<li>údaje opravili, smazali nebo omezili jejich používání,</li>
						<li>vám je předali ve formátu, který umí načíst jiná služba.</li>
					</ul>
					<p>Proti zpracování na základě oprávněného zájmu můžete vznést námitku. Odpovíme do jednoho měsíce.</p>
					<p>Pokud si myslíte, že s údaji nakládáme špatně, můžete podat stížnost u Úřadu pro ochranu osobních údajů, Pplk. Sochora 27, 170 00 Praha 7, <a href="https://uoou.gov.cz/" target="_blank" rel="noopener">uoou.gov.cz</a>.</p>

					<p class="updated">Platí od 29. prosince 2026</p>
				<?php endif; ?>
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