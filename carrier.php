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
							<!--SELECT:-->
							<select onchange="if (this.value) window.location.href=this.value" style="max-width:91%;" >
								<option value="">language</option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['LANG_EN']; ?></option>
								<option value="<?php echo $lang['MENU_LINK_HOMEPAGE_CS']; ?>"><?php echo $lang['LANG_CS']; ?></option>
							</select>
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>
						<nav class="main_menu">
							<ul>
								<li><a href="http://www.idsa.cz/">Domů<span class="subtext">zde začněte</span></a>
								</li>
								<li><a href="services.html">Služby<span class="subtext">pro byznys & <span style="text-transform: uppercase">IT</span></span></a></a>
								</li>
	                            <li><a href="ARIS.html">Produkty<span class="subtext">software</span></a>
                                    <ul>
                                        <li><a href="ARIS.html">ARIS</a></li>
                                        <li><a href="ATTIS.html">ATTIS</a></li>
										<li><a href="DATALINK.html">DataLink</a></li>
                                    </ul>
                                </li>
								
                <li><a href="partners.html">Partneři<span class="subtext">spolupracujeme</span></a>							
								</li>
                
                <li class="current_page_item"><a href="people.html">Lidé<span class="subtext">náš tým</span></a>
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
							<p><a href="index.html">Domů</a> / <span>Kariéra</span></p>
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
						
			
            <h3>Nabídka pracovních míst</h3>
						<!--	<p>V současné době nehledáme žádné kandidáty na volné pozice.</p>  -->
            
           	<p> Chcete se stát součástí IDS týmu?</p>
            <p>Hledáme talentované profesionály na pozici procesního konzultanta.</p>
            <p>Stanete se naším kolegou právě Vy?</p>
	          <p>Musíte být samostatní, schopní významně přispívat k práci týmu, udržet krok se změnami a současně poskytovat našim klientům vynikající služby.</p>
            <p>Zašlete nám svůj profesní životopis na
               <span id="e34311139">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"EMOvrK@ox2GeWjJqflZ-Pd_bUHmhgD1tyz4s.FApI+SBcTQkCN6X50a3iw8nVRYu7L9\";var b=a.split(\"\").sort().join(\"\");var c=\"X+8NT8+jNcn+OB9\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e34311139\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script>
            <div class="line_2" style="margin:12px 0px 29px;"></div>
						 	
					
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