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
				<section class="section_top"  >
					<div class="inner">
						<div id="logo">
							<!--SELECT:-->
							<select onchange="if (this.value) window.location.href=this.value" style="max-width:91%;" >
								<option value="">language</option>
								<option value="<?php echo $lang['MENU_LINK_FAQ_EN']; ?>"><?php echo $lang['LANG_EN']; ?></option>
								<option value="<?php echo $lang['MENU_LINK_FAQ_CS']; ?>"><?php echo $lang['LANG_CS']; ?></option>
							</select>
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

                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a>
                                </li>

                                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>
                            </ul>
                        </nav>
						
						<div class="clearboth"></div>
					</div>
				</section>
				
				<section class="section_title">
					<div class="inner">
						<div class="block_title"> <h1><?php echo $lang['TOPBAR_FAQ1']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_FAQ']; ?></span></p>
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
			<div class="inner" style="min-height:600px;">
				<div class="general_content">
					<div class="main_content">
						<div class="separator" style="height:35px;"></div>
						
              <div class="block_faq">
							<div id="faq_filter" class="filter">
								<ul>
									<li class="active"><a href="all"><?php echo $lang['TITLE_ALL']; ?></a></li>
									<li><a href="aris"><?php echo $lang['TITLE_ARIS']; ?></a></li>
									<li><a href="attis"><?php echo $lang['TITLE_ATTIS']; ?></a></li>
									<li><a href="general"><?php echo $lang['TITLE_GENERAL']; ?></a></li>
								<!--	<li class="last_item"><a href="general">General Questions</a></li>   -->
								</ul>
							</div>
					
							<div id="faq_container">
              
              	<div class="faq general">
									<div  id="que1" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Jste připraveni použít i jiné SW nástroje než Vámi dodávané, tj. naše vlastní, máme-li zájem o Vaše služby?</div>
									</div>
									<div id="ans1" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Zcela určitě ano. Žádný software nás nijak nelimituje v poskytování našich poradenských a konzultačních služeb. Pracujeme s nástrojem, který je nejlepší pro zákazníka. A jak víme, bývá to zpravidla ten, na který jsou již jeho uživatelé zvyklí a tudíž jej nehodlá měnit.</p>
										</div>
									</div>
								</div>  
        
              <!--aris and attis-->
        				<div class="faq aris attis">
									<div id="que2" class="question">
                 		<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Mohu získat k nástrojům ARIS a ATTIS demo?</div>
									</div>
									<div id="ans2" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Pro ATTIS ano, pro ARIS ne. Demoverze ATTIS je zdarma ke stažení na stránkách výrobce zde.Co se týče ARISu, můžeme pro Vás po dohodě zajistit zápůjčku časově omezené licence. Pro první seznámení jak s ARIS, tak ATTIS nástroji, velmi doporučujeme poptat si od nás prezentaci, kde Vám rádi příslušný produkt představíme. Nemusíte tak ztrácet cenný čas zkoumáním funkcionalit neznámého software a můžete s námi i rovnou konzultovat veškeré aspekty související se zamýšleným nasazením nástroje ve vašem prostředí. Toto platí pro ARIS dvojnásob neboť jeho záběr je již tak široký, že jej někteří po prvním zhlédnutí hodnotí jako “příliš složitý”.</p>
											<p>&nbsp;</p>
                      <p>Dle našich zkušeností je často daleko důležitější správně pochopit,  jak nástroj užít na konkrétním projektu ve specifickém prostředí konkrétního zákazníka, než jen odděleně zkoumat a hodnotit co umí nebo neumí ten který software.</p> 
                      <p>&nbsp;</p>
                      <p>Chcete-li se informovat na možnost nezávazné prezentace, klikněte <a href="contact.php"><span class="subtext">zde</span></a>.</p>
                      </div>
									</div>
								</div>
                
               	<div class="faq aris attis">
									<div id="que3" class="question">  
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">ARIS nebo ATTIS?</div>
									</div>
									<div id="ans3" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Bez znalosti Vašich současných potřeb, ale i budoucích záměrů v oblasti procesního řízení, nelze dát konkrétní doporučení. Obě řešení jsou pozicována trochu odlišně, takže si z našeho pohledu přímo nekonkurují. </p>
											<p>Obecně lze říci, že ATTIS lze spíše doporučit tam, kde je kladen větší důraz na oblasti měření a řízení výkonnosti s podporou Balanced Scorecard a s propojením na velmi komplexní a propracovaný systém hodnocení, motivace, odměňování a vzdělávání zaměstnanců. Investicí do ATTIS řešení dosáhnete také vynikajícího poměru cena/výkon.</p>
											<p>&nbsp;</p>
                      <p>ARIS má zase velmi dobrou pozici v projektech, kde je klíčová spolupráce byznysu a IT a to díky bezešvé integraci produktů platforem ARIS a webMethods. Poskytne Vám též komplexní podporu pro řízení podnikové architektury (Enterprise Architecture) s podporou mnoha uznávaných architektonických rámců (TOGAF, NAF, DoDAF, TEAF/FEAF, Archimate, Zachman,..). Nabízí specifické scénáře pro implementaci managementu finanční shody a řízení provozních rizik, jakož i pro řízení a bezpečnost IT. ARIS platforma dokáže širokou nabídkou svých nástrojů podpořit všechny DMAIC fáze v rámci Vaši Six Sigma projektů včetně integrace s MINITAB. ARIS je často také jasnou volbou pro SAP zákazníky díky bezkonkureční integraci s ERP systémem SAP.</p>
											<p>ARIS má celosvětovou podporu a mnoho jazykových mutací, takže může být zajímavý pro nadnárodní korporace, ale i pro české podniky s pobočkami v zahraničí.</p>
									    <p>&nbsp;</p>
                      <p>Stále neznáte odpověď? Obraťte se na nás. Společně najdeme řešení adekvátní jak Vašim potřebám, tak i Vašemu rozpočtu. Kontaktujte nás <a href="contact.php"><span class="subtext">zde</span></a>.</p>
                   </div>
									</div>
								</div>
                
                <!--aris-->
               	<div class="faq aris">
									<div id="que4" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Na internetu jsme našli řadu procesních nástrojů zdarma. Můžete nám některý z nich doporučit?</div>
									</div>
									<div id="ans4" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano. Konkrétně  ARIS Express, se kterým máme dobré zkušenosti. Jak již z názvu asi tušíte, tak očekávat můžete kompatibilitu s profesionálními nástroji ARIS Platform. Příjemným bonusem také je, že stažením nástroje se stáváte členem početné komunity dalších uživatelů, jež mezi sebou v diskusních skupinách ARIS Community sdílí znalosti a zkušenosti s použitím tohoto nástroje na svých projektech. Zdarma stahujte <a href="http://www.ariscommunity.com/aris-express/download" target="_blank"><span class="subtext">zde(pro Win &amp; Linux)</span></a>.</p>
											</div>
									</div>
								</div>
                
               	<div class="faq aris">
									<div id="que5" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Co pro nás nákladově znamená přechod z verze 7.1 na verzi 9? </div>
									</div>
									<div id="ans5" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Zákazníci s platnou servisní smlouvou zahrnující platbu údržby mohou získat upgrade na ARIS 9 (vyjma ARIS Connect) zdarma.</p>
										</div>
									</div>
								</div>
                
                <div class="faq aris">
									<div id="que6" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Je možné instalovat ARIS 9 zároveň s existující instalací ARIS 7.2?</div>
									</div>
									<div id="ans6" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>          
										<div class="text">
											<p>Ano, verze 7.2 a 9.0 mohou být instalovány vedle sebe na stejném PC.</p>
										</div>
									</div>
								</div> 
                
                <div class="faq aris">
									<div id="que7" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Připravující se pro zákazníky nějaká školení na ARIS 9?</div>
									</div>
									<div id="ans7" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano. IDS Advisory zajišťuje jak produktová školení pro nové zákazníky, tak rozdílová školení pro stávající zákazníky.</p>
										</div>
									</div>
								</div> 
                
               	<div class="faq aris">
									<div id="que8" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Bude ARIS Express k dispozici i poté, co bude uvolněn ARIS 9?</div>
									</div>
									<div id="ans8" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano, ARIS Express budeme nabízet i nadále. Je ale třeba počítat s tím, že stávající podoba této nabídky se může v budoucnu změnit s příchodem ARIS.com (veřejný cloud poskytující ARIS 9).</p>
											</div>
									</div>
								</div>
							
              	<div class="faq aris">
									<div id="que9" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Jak dlouho bude podporován ARIS 7 než bude třeba přejít na ARIS 9?</div>
									</div>
									<div id="ans9" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>ARIS 7.2 bude mít garantovanou plnou podporu do konce roku 2014. Do konce roku 2015 pak bude poskytována omezená podpora.</p>
											</div>
									</div>
								</div>
                
              	<div class="faq aris">
									<div id="que10" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Je možné provozovat ARIS 9 s lokální databází stejně, jako v ARIS 7? </div>
									</div>
									<div id="ans10" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano, tento režim zůstává podporován.</p>
											</div>
									</div>
								</div> 
               			                
								<div class="faq aris">
									<div id="que11" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Je ARIS 9 zpětně kompatibilní? </div>
									</div>
									<div id="ans11" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>ARIS 9 je zpětně kompatibilní, tzn., že můžete provést update i ze starších verzí 7.x.</p>
										</div>
									</div>
								</div> 
                
               	<div id="que12" class="faq aris">
									<div class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Budou nové funkcionality ARIS 9 k dispozici i pro Oracle BPA?</div>
									</div>
									<div id="ans12" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Nikoliv. Oracle BPA Suite již není společností Oracle poskytován.</p>
											</div>
									</div>
								</div>
                
               	<div class="faq aris">
									<div id="que13" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Jaké verze UML & XMI budou podporovány v ARIS 9?</div>
									</div>
									<div id="ans13" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>ARIS UML Designer 9.0 bude podporovat UML 2.4.1, XMI 2.1 a specifikaci UML Diagram Interchange.</p>
											</div>
									</div>
							 </div>
               
          			<div class="faq aris">
									<div id="que14" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Má ARIS 9 podporu pro ArchiMate2.0 specifikaci?</div>
									</div>
									<div id="ans14" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano, má.</p>
										</div>
									</div>
								</div>  
                
             	<div class="faq aris">
									<div id="que15" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Jaké typy výstupů poskytují nové analytické nástroje?</div>
									</div>
									<div id="ans15" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>K dispozici jsou následující typy výstupů: grafické (tzv. “views”), tabulky (podobné jako v Excelu) nebo text (jako např. MS Word).</p>
											</div>
									</div>
								</div>
                
            		<div class="faq aris">
									<div id="que16" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Bude možné provozovat klienta ARIS Architect na Mac OS X?</div>
									</div>
									<div id="ans16" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ne, podpora pro Mac OS X nebude ještě k dispozici.</p>
										</div>
									</div>
								</div>  
                                                          
           			<div class="faq aris">
									<div id="que17" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Jaký rozsah podpory (integrace) pro systémy DMS bude k dispozici v ARIS 9?</div>
									</div>
									<div id="ans17" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Nabídneme DMS adaptéry pro integraci se Sharepoint 2007 a 2010 a též pro EMC Documentum. Další DMS integrace boudou dostupné na vyžádání.</p>
										</div>
									</div>
								</div>  
                                                    
           			<div class="faq aris">
									<div id="que18" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Eliminuje ARIS 9 potřebu webMethods Designera?</div>
									</div>
									<div id="ans18" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ne, webMethods Designer je potřebný k doplnění procesního modelu o veškeré technické artefakty nutné pro automatizaci procesu.</p>
										</div>
									</div>
								 </div> 
    
       		     	<div class="faq aris">
									<div id="que19" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Nabízí ARIS 9 funkcionality pro analýzy - kteří uživatelé provedli jakou akci, kdy, atp. ?</div>
									</div>
									<div id="ans19" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ne, takováto funkcionalita nebude nabízena.</p>
										</div>
									</div>
								</div> 
                
               	<div class="faq aris">
  									<div id="que20" class="question">
  										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
  										<div class="text">Jak je řešena synchronizace ARIS 9 se SAP Solution Manager?</div>
  									</div>
  									<div id="ans20" class="answer">
  										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
  										<div class="text">
  											<p>Synchronizovány jsou následující objekty na základě tří-úrovňové procesní hierarchie v ARIS: <p>
                        <p>&nbsp;<p>
                        <ul class="list_6">
                          <li>Projekt</li>
                          <li>Scénář</li>
                          <li>Proces</li>
                          <li>Procesní kroky</li>
                          <li>Transakce</li>
                          <li>End-user role</li>
                          <li>NOVĚ! Dokumenty (Upload)</li>
                          <li>NOVĚ! Zákaznické a globální atributy</li>
                          <li>NOVĚ! Rozhraní</li>
                        </ul>
                      </div>
  								</div>
                  
                	<div class="faq aris">
									<div id="que21" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Nahrazuje ARIS Connect ARIS Business Publisher?</div>
									</div>
									<div id="ans21" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Nikoliv. ARIS Business Publisher zůstává v nabídce a bude i nadále podporován. I když ARIS Connect převzal řadu  funkcionalit ARIS Business Publishera, poskytuje zároveň  mnoho dalších navíc. Např. podpora pro procesní modelování, analýzy, dashboarding, řízení procesů, spolupráce s využitím sociálních sítí a mnoho dalších. Některé z těchto funkcionalit poskytují i stávající ARIS produkty avšak ARIS Connect poskytne plně integrovaný koncept s podporou nejnovějších webových technologií.</p>
									    <p>&nbsp;<p>
                      <p>Spousta nových funkcionalit mohla být implementována jen díky nové architektuře ARIS Connect, která je postavena na cloudu. Což by v případě ARIS Business Publisher, který je postaven na více než 5 let staré technologii, nebylo možné.<p>
                  	</div>
									</div>
								</div> 
                
                <div class="faq aris">
									<div id="que22" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Nahrazuje nebo doplňuje ARIS Connect  ARIS Designer/Server (v9)? </div>
									</div>
									<div id="ans22" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Nový ARIS Connect a stávající ARIS Design platforma (ARIS Architect/Designer, Server) mohou být konfigurovány v tzv. hybridním prostředí. V tomto módu je vyžadován ARIS Connect server s databázi sdílenou společně jak pro ARIS Connect, tak pro ARIS Architect/Designer.</p>
									    <p>&nbsp;<p>
                      <p>ARIS Connect je navržen spíše pro široký okruh byznys uživatelů, kteří většinou konzumují obsah nebo do něj občas přispívají, zatímco ARIS Architect/Designer využijí více procesní experti, kteří využijí např. kapacitních simulací, analytických nástrojů, aj. Jedná se tedy o koncept spolupráce, kdy se ARIS Connect doplňuje s ostatními nástroji ARIS Design platformy a společně tak poskytují optimální nástroje s ohledem na odlišné potřeby různých typů uživatelů<p>
                  	</div>
									</div>
								</div> 
                
              	<div class="faq aris">
									<div class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Lze modelovat procesy i na mobilních zařízeních typu tablet?</div>
									</div>
									<div id="que23" id="ans23" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano, s využitím ARIS Connect, který podporuje html5.</p>
										</div>
									</div>
								</div>  
                            
              	<div class="faq aris">
									<div id="que24" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Je možné instalovat ARIS Connect ve standalone režimu podobně, jako např. ARIS Business Architect?</div>
									</div>
									<div id="ans24" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Ano, standalone instalace je podporována.</p>
										</div>
									</div>
								</div>  
                                            
              	<div class="faq aris">
									<div id="que25" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Bude ARIS Connect dostupný pouze přes cloud nebo si jej můžeme instalovat i na našich serverech?</div>
									</div>
									<div id="ans25" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Můžete jej provozovat i na Vašem vlastním hardware.</p>
										</div>
									</div>
								</div>  
                                                            
              	<div class="faq aris">
									<div id="que26" class="question">
										<div class="icon"><img src="images/question.png" height="26" width="26" alt="otázka" title="otázka"></div>
										<div class="text">Lze ARIS Connect spustit na Mac OS X systémech? A na čem pak běží ARIS Connect Server ?</div>
									</div>
									<div id="ans26" class="answer">
										<div class="icon"><img src="images/answer.png" height="26" width="26" alt="odpověd" title="odpověd"></div>
										<div class="text">
											<p>Z licenčního pohledu je samotný ARIS Connect pouze klient (ARIS Connect Viewer, ARIS Connect Designer), který je provozován přes webový prohlížeč Chrome X nebo vyšší, Mozilla Firefox 17 nebo vyšší, IE 9 nebo vyšší, Safari 5 nebo vyšší. Tato webově založená aplikace může být tedy také provozována na Mac OS systému, byť není tento režim oficiálně podporován. ARIS Connect Server pak běží na Windows, Solaris nebo Linuxu.</p>
										</div>
									</div>
								</div>  
                
  	                                    

                
               <!--end of faq-->             
							</div>      	
              </div>
						</div>
					          
						<div class="clearboth"></div>
						 	
				  	
					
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