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
	<script src="https://www.w3counter.com/tracker.js?id=108735"></script>

</head>

<body>
	<div class="wrapper sticky_footer">
				<!-- HEADER BEGIN -->
		<header>
			<div id="header">
				<section class="section_top">
					<div class="inner">
						<div id="logo">
							<!--SELECT:-->
							<select onchange="if (this.value) window.location.href=this.value" style="max-width:91%;" >
								<option value="">language</option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['LANG_EN']; ?></option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_CS']; ?>"><?php echo $lang['LANG_CS']; ?></option>
							</select>
                            <a href="index.html"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>
						<nav class="main_menu">
							<ul>
								<li><a href="http://www.idsa.cz/">Domů<span class="subtext">zde začněte</span></a>
								</li>
								<li><a href="services.html">Služby<span class="subtext">pro byznys & <span style="text-transform: uppercase">IT</span></span></a>
								</li>
	                            <li><a href="products.html">Produkty<span class="subtext">software</span></a>
                                    <ul>
                                        <li><a href="ARIS.html">ARIS</a></li>
                                        <li><a href="ATTIS.html">ATTIS</a></li>
										<li><a href="DATALINK.html">DataLink</a></li>
                                    </ul>
                                </li>
								
                <li><a href="partners.html">Partneři<span class="subtext">spolupracujeme</span></a>							
								</li>
                
                <li class="current_page_item"><a href="people.html">Lidé<span class="subtext">náš tým</span></a>
						  <ul>
                              <li><a href="carrier.html">Kariéra</a></li>
                          </ul>
			    </li>
								
                
                <li><a href="faq.html">FAQ<span class="subtext">vaše dotazy</span></a>
								</li>
                
								<li><a href="contact.php">Kontakt<span class="subtext">napište nám</span></a></li>
							</ul>
						</nav>
						
						<div class="clearboth"></div>
					</div>
				</section>
				
				<section class="section_title">
					<div class="inner">
						<div class="block_title"><h1>Kariéra</h1></div>
						
						<div class="block_breadcrumbs">
							<p><a href="index.html">Domů</a> / <span>Lidé</span> / <span>Kariéra</span></p>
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
			<div class="inner" style="padding-bottom: 61px;">
				<div class="general_content">
					<div class="main_content">
						<div class="separator" style="height:20px;"></div>
						 
						<div class="block_testimonials_1">		
						<p>Hledáme zkušeného <strong style="font-size: 25px">​FULL-STACK DEVELOPERA / ARCHITEKTA</strong>.<br> 
						   Partnera do společného byznysu s novým projektem. Technologického nadšence, který by sdílel společnou vizi a měl odvahu přijmout nemalou výzvu. Tj. pustit se do vývoje komplexního řešení většího rozsahu. Bez zázemí velké globální korporace.</p>
						<div class="clearboth"></div>
						</p>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
						<h1>Proč mám číst dál?</h1>
							<ul class="list_IDSA">
                                    <li>Protože se dozvíš o zajímavé práci na nových produktech, které můžeš spoluvytvářet od samého zrodu.</li>
                                    <li>Protože příležitost profitovat z komerčního úspěchu produktu s globální ambicí se nenabízí každý den.</li>
                                    <li>Budeš mít možnost stát se jedním z klíčových členů SW development týmu.</li>
									<li>Celý tým bude později i s produktem převeden do nové IT firmy.<strong> Klíčovým členům týmu bude umožněno realizovat opci na získání podílu</strong> v této firmě. Tvojí investicí bude „pouze“ tvůj čas a tvoje zkušenosti a know-how.</li>
							</ul>
						
						<div class="separator" style="height:32px;"></div>
						<div class="separator" style="height:32px;"></div>
						
						<h1 class="heading_w_icon">O projektu</h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
						<div class="separator" style="height:5px;"></div>
						<h2>Cíl</h2>
						<p>Vývoj modulární SW platformy, která bude postupně nabízet schopnosti:</p>
							<ul class="list_IDSA">
                                    <li><strong>řídit</strong> (tj. dokumentovat, analyzovat, měřit, optimalizovat) a <strong> automatizovat procesy</strong> </li>
                                    <li><strong>řídit rizika a audity</strong> a postupně celou oblast GRC (Governance, Risk and Compliance)</li>
                                    <li><strong>integrovat</strong>  tyto aplikace s externími systémy na straně zákazníka</li>
									<li><strong>budovat referenční bázi</strong> aktualizovaných a komentovaných právních a jiných požadavků, katalogu rizik (dle oborů a činností) vč. opatření a best practices postupů / procesů</li>
							</ul>
						
						<div class="separator" style="height:32px;"></div>
						
						<h2>Tržní zacílení</h2>
						<p>S připraveným obchodním a distribučním modelem oslovujeme většinu tržních segmentů, jak co do velikosti organizací, tak oborového zaměření. Od komerčních firem, až po veřejný sektor. Někteří významní zákazníci z „CZECH TOP 100“ firem již nyní potvrdili zájem o budoucí řešení.</p>
						<div class="separator" style="height:32px;"></div>
						
						<h2>Financování</h2>
						<p>Projekt má v dlouhodobé perspektivě (v tuto chvíli na více než 5 let) zajištěno financování. Na financování se podílí i grant poskytovaný Technologickou agenturou ČR.</p>
						<div class="separator" style="height:32px;"></div>
						
						<h2>Architektura</h2>
							
							<div class="one_half">
								<ul class="list_1">
									<li><h3 style="padding-bottom: 0px;font-size: 18px">Frontend</h3><li>
								</ul>
								<div class="clearboth"></div>
								
									  <ul class="list_6">
												<li>Komponentový přístup</li>
												<li>HTML5  + JavaScript / React</li>
												<li>WebSockets pro on-line změny</li>
												<li>Komunikace s backendem přes REST API</li>
												<li>Jsme ve fázi realizace funkčního prototypu</li>
									  </ul>
								<div class="separator" style="height:32px;"></div>
								<div class="clearboth"></div>
							</div>						
							<div class="one_half last">
							
								<ul class="list_1">
									<li><h3 style="padding-bottom: 0px;font-size: 18px">Backend (ve fázi návrhu)</h3><li>
								</ul>
								<div class="clearboth"></div>
								
								Požadavky vyplynou z prototypu na straně frontendu (nyní se realizuje)
								</br></br>
								Předpokládáme
								
									  <ul class="list_6" >
												<li>.NET technologie</li>
												<li>služby (microservices)</li>
												<li>interní rychlý messaging (RabbitMQ)</li>
												<li>skriptování (NodeJS)</li>
												<li>REST API (ASP.NET Web API)</li>
									  </ul>
								<div class="separator" style="height:15px;"></div>
									  
								<p>Finální návrh bude na tobě!</p>
								
								<div class="separator" style="height:32px;"></div>
								
							</div>	
												
						<div class="line_1" style="margin:0px 0px 32px;"></div>
						
						<h1>Režim práce</h1>
						<p>Pracovat je možné v kancelářích v Praze nebo v Brně nebo vzdáleně odkudkoliv. Vše je o dohodě.
						Povaha projektu vyžaduje pravidelné týmové meetingy.</p>
						<div class="separator" style="height:32px;"></div>
						
						<h1>Proč se přidat zrovna k nám?</h1>
						<div class="three_fourth">
						
						<ul class="list_IDSA">
							<li>Protože u nás najdeš neformální atmosféru bez svazujících pravidel velkých korporací. A především partu nadšených a pohodových lidí, kterým jde hlavně o to, hledat co nejlepší řešení pro naše zákazníky.</li>
							<li>Protože nezahodíš příležitost, jak udělat ve své profesní kariéře zásadní změnu.</li>
							<li>Protože i kdyby nic nevyšlo dle tvých představ, tak nic neriskuješ. Budeš mít pouze další záznam ve svém profesním CV.</li>
						</ul>
						</div>
						<div class="separator" style="height:32px;"></div>
						<div class="separator" style="height:32px;"></div>
						
						
						<h1>Chci se dozvědět více. Jak dál?</h1>
						<p>Preferován je osobní kontakt.
						Pro schůzku lze využít buď našich kanceláří na brněnském výstavišti (u 9. brány) nebo na Praze 4, Mendíků 9. Nebo kdekoliv jinde dle tvých preferencí.</p>
						<div class="separator" style="height:32px;"></div>
						
						<h1>Kontakt</h1>
						<p>Petr Humpolíček<br>
						<span id="e942347887">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"ktqcvUA+jwSgdo-7KMaDNWBy_0I8Z6Ylr3imfzHLb1xXhTO9P.@5eV4RCuFGnpEJ2sQ\";var b=a.split(\"\").sort().join(\"\");var c=\"CTnFqPpVCRe.XT5o.hG1qXQ\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e942347887\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script><br>
						+420 606 723 105</p>
						

					
								
						<div class="clearboth"></div>
						</div>
						<div class="clearboth"></div>
										
						</div>							
						

	 	
			    	<div class="line_2" style="margin:12px 0px 29px;"></div>
				
					<div class="clearboth"></div>
				</div>
			</div>
		</div>
    </div>
		<!-- CONTENT END -->
		
    <!-- FOOTER BEGIN -->
	<a href="https://www.toplist.cz/stat/1767921"><script language="JavaScript" type="text/javascript">
	<!--
	document.write('<img src="https://toplist.cz/count.asp?id=1767921&amp;logo=s&amp;http='+escape(document.referrer)+'&amp;t='+escape(document.title)+
	'" width="14" height="14" border=0 alt="TOPlist" />');
	//--></script></a><noscript><img src="https://toplist.cz/count.asp?id=1767921&amp;logo=s" border="0"
	alt="TOPlist" width="14" height="14" /></noscript> 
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