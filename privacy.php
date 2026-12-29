<?php
// What happens with the data of news subscribers (GDPR): /cs/privacy, /en/privacy.
// Company, address and e-mail come from the admin (Contact). Keep the text true: when
// subscribe.php or adm/newsletter.php start to store something else, change it here too.
include_once 'php/common.php';
require_once 'adm/recaptcha.php';

$language = $lang['HTML_LANG'] ?? 'cs';
$otherLanguage = privacy_link($language === 'en' ? 'cs' : 'en');
$recaptcha = recaptcha_config('recaptcha_newsletter');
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
					<h1>Personal data and our news by e-mail</h1>
					<p>What we do with your data when you subscribe to the news of <?php echo $company; ?>, and what you can ask of us.</p>

					<h2>Who is responsible for your data</h2>
					<p>The controller is <?php echo $controller; ?>. You can write to us about anything on this page at <?php echo $email; ?>.</p>

					<h2>What we store</h2>
					<ul>
						<li>your e-mail address and the language of the news,</li>
						<li>when you asked for the news and when you confirmed it, and the IP address the request came from,</li>
						<li>which articles we sent you and whether an e-mail could not be delivered,</li>
						<li>when you unsubscribed.</li>
					</ul>
					<p>If you gave us your consent in another way than on this website, we entered your address by hand and have no IP address. We do not track whether you open the e-mails or click the links in them.</p>

					<h2>Why, and on what legal basis</h2>
					<ul>
						<li><strong>Sending news:</strong> your consent, Article 6(1)(a) of the GDPR. We send nothing until you confirm your address with the link in our e-mail.</li>
						<li><strong>Proof of consent and protection of the form against abuse:</strong> our legitimate interest, Article 6(1)(f) of the GDPR. We need to be able to show that you agreed, and to stop robots from signing up other people.</li>
					</ul>
					<p>Giving us your address is voluntary. Without it we only cannot send you the news.</p>

					<h2>How long we keep it</h2>
					<ul>
						<li><strong>Request you have not confirmed:</strong> the link stops working after 7 days and we then delete the request automatically.</li>
						<li><strong>Subscription:</strong> until you unsubscribe.</li>
						<li><strong>After you unsubscribe:</strong> we send you nothing more. We keep the record of your subscription so that we can prove your consent and do not add you again by mistake. We delete it when you ask us to.</li>
					</ul>

					<h2>Who else handles the data</h2>
					<p>We do not sell your data or give it to anyone for their own advertising. These providers process it for us:</p>
					<ul>
						<li>the company hosting our website and its database,</li>
						<li>Cloudflare, which protects the website and passes the form on to it,</li>
						<li>Microsoft, whose Microsoft 365 service sends our e-mails<?php echo $recaptcha ? ',' : '.'; ?></li>
						<?php if ($recaptcha): ?><li>Google, whose reCAPTCHA service checks that the form is not being filled in by a robot. It loads when you start using the form and receives your IP address and data about your browser and behaviour on the page. See <a href="https://policies.google.com/privacy?hl=en" target="_blank" rel="noopener">Google’s privacy policy</a>.</li><?php endif; ?>
					</ul>
					<p>Some of them belong to groups based in the USA. If data is transferred outside the European Union, it is under the EU-U.S. Data Privacy Framework or the standard contractual clauses of the European Commission.</p>

					<h2>Your rights</h2>
					<p><strong>You can withdraw your consent at any time</strong> with the “Unsubscribe” link in every news e-mail, or by writing to us. This does not affect the e-mails sent before.</p>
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
					<h1>Osobní údaje a zasílání novinek</h1>
					<p>Co děláme s vašimi údaji, když odebíráte novinky společnosti <?php echo $company; ?>, a co po nás můžete chtít.</p>

					<h2>Kdo za vaše údaje odpovídá</h2>
					<p>Správcem je <?php echo $controller; ?>. S čímkoli z této stránky se na nás můžete obrátit na <?php echo $email; ?>.</p>

					<h2>Co ukládáme</h2>
					<ul>
						<li>vaši e-mailovou adresu a jazyk novinek,</li>
						<li>kdy jste o novinky požádali a kdy jste odběr potvrdili, a IP adresu, ze které žádost přišla,</li>
						<li>které články jsme vám poslali a zda se některý e-mail nepodařilo doručit,</li>
						<li>kdy jste odběr zrušili.</li>
					</ul>
					<p>Pokud jste nám souhlas dali jinak než na tomto webu, zapsali jsme vaši adresu ručně a IP adresu nemáme. Nesledujeme, zda e-maily otevíráte ani zda klikáte na odkazy v nich.</p>

					<h2>Proč a na jakém právním základě</h2>
					<ul>
						<li><strong>Zasílání novinek:</strong> váš souhlas podle čl. 6 odst. 1 písm. a) GDPR. Dokud adresu nepotvrdíte odkazem v našem e-mailu, žádné novinky vám nepošleme.</li>
						<li><strong>Doložení souhlasu a ochrana formuláře před zneužitím:</strong> náš oprávněný zájem podle čl. 6 odst. 1 písm. f) GDPR. Potřebujeme umět prokázat, že jste souhlasili, a zabránit robotům, aby přihlašovali cizí lidi.</li>
					</ul>
					<p>Adresu nám dáváte dobrovolně. Bez ní vám jen nemůžeme novinky posílat.</p>

					<h2>Jak dlouho údaje uchováváme</h2>
					<ul>
						<li><strong>Nepotvrzená žádost:</strong> odkaz přestane po 7 dnech platit a žádost pak automaticky smažeme.</li>
						<li><strong>Odběr:</strong> dokud ho nezrušíte.</li>
						<li><strong>Po zrušení odběru:</strong> nic dalšího vám nepošleme. Záznam o odběru si ponecháme, abychom mohli doložit váš souhlas a omylem vás nepřidali znovu. Když nás o to požádáte, smažeme ho.</li>
					</ul>

					<h2>Kdo další s údaji pracuje</h2>
					<p>Vaše údaje neprodáváme ani je nikomu nedáváme pro jeho vlastní reklamu. Zpracovávají je pro nás tito dodavatelé:</p>
					<ul>
						<li>společnost, u které máme web a jeho databázi,</li>
						<li>Cloudflare, který web chrání a předává mu odeslaný formulář,</li>
						<li>Microsoft, přes jehož službu Microsoft 365 e-maily odesíláme<?php echo $recaptcha ? ',' : '.'; ?></li>
						<?php if ($recaptcha): ?><li>Google, jehož služba reCAPTCHA ověřuje, že formulář nevyplňuje robot. Načte se, když formulář začnete používat, a dostane vaši IP adresu a údaje o prohlížeči a chování na stránce. Více v <a href="https://policies.google.com/privacy?hl=cs" target="_blank" rel="noopener">zásadách ochrany soukromí Googlu</a>.</li><?php endif; ?>
					</ul>
					<p>Některé z nich patří do skupin se sídlem v USA. Pokud se údaje předávají mimo Evropskou unii, děje se to podle rámce ochrany soukromí mezi EU a USA (Data Privacy Framework) nebo podle standardních smluvních doložek Evropské komise.</p>

					<h2>Vaše práva</h2>
					<p><strong>Souhlas můžete kdykoli odvolat</strong> odkazem „Odhlásit odběr“ v každém e-mailu s novinkami, nebo nám napište. Na dříve odeslané e-maily to nemá vliv.</p>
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