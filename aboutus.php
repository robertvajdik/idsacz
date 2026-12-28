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
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>
						<nav class="main_menu">
							<ul>
								<li><a href="http://www.idsa.cz/">Domů<span class="subtext">zde začněte</span></a>
								</li>
								
								<li class="current_page_item"><a href="services.html">Služby<span class="subtext">pro byznys &</span>IT</a>
								</li>
                                <li><a href="products.html">Produkty<span class="subtext">software</span></a>
                                    <ul>
                                        <li><a href="ARIS.html">ARIS</a></li>
                                        <li><a href="ATTIS.html">ATTIS</a></li>
										<li><a href="DATALINK.html">DataLink</a></li>
                                    </ul>
                                </li>
                </li>
								
                <li><a href="partners.html">Partneři<span class="subtext">spolupracujeme</span></a>							
								</li>
                
                <li><a href="people.html">Lidé<span class="subtext">náš tým</span></a>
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
						<div class="block_title"><h1>Služby</h1></div>
						
						<div class="block_breadcrumbs">
							<p><a href="index.html">Domů</a> / <span>Služby</span></p>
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
          		<p>&nbsp;</p>
	
						<div class="block_tabs_type_2">
          			<div class="tabs">
								<ul>
									<li class="icon_0"><a class="mylink" href="#procesni-rizeni" class="current"><span>Procesní řízení</span><b class="shadow"></b></a></li><!-- tab link -->								
                	<li class="icon_1"><a class="mylink" href="#optimalizace-procesu"><span>Optimalizace procesů</span><b class="shadow"></b></a></li><!-- tab link -->
									<li class="icon_2"><a class="mylink" href="#podnikova-architektura"><span>Podniková architektura</span><b class="shadow"></b></a></li><!-- tab link -->
									<li class="icon_3"><a class="mylink" href="#procesni-implementace"><span>Procesní implementace IS</span><b class="shadow"></b></a></li><!-- tab link -->
							<!--		<li class="icon_4"><a href="#4"><span>Lean Six Sigma</span><b class="shadow"></b></a></li>-->
									<li class="icon_5"><a class="mylink" href="#certifikace"><span>Certifikace ISO</span><b class="shadow"></b></a></li><!-- tab link -->
                 	<li class="icon_6"><a class="mylink" href="#referenci-modely"><span>Referenční modely</span><b class="shadow"></b></a></li><!-- tab link -->
          	      <li class="icon_7"><a class="mylink" href="#skoleni"><span>Školení</span><b class="shadow"></b></a></li><!-- tab link -->
          	  <!--<li class="icon_8"><a href="#8"><span>ARIS</span><b class="shadow"></b></a></li>
          		    <li class="icon_9"><a href="#9"><span>ATTIS</span><b class="shadow"></b></a></li>tab link -->
            		  <li class="icon_10"><a class="mylink" href="#technicka-podpora"><span>Technická podpora</span><b class="shadow"></b></a></li><!-- tab link -->
          		    <li class="icon_11"><a class="mylink" href="#reseni-na-miru"><span>Zakázková řešení</span><b class="shadow"></b></a></li><!-- tab link -->
          		
								</ul>
							</div>
							
              <div class="tab_content">
								<!-- tab content goes here -->
							  	<p>&nbsp;</p>
							    <h2 class="heading_w_icon">Procesní řízení</h2>
  						    <div class="line_1" style="margin:0px 0px 31px;"></div>
  						    <p>Pomůžeme Vám rychleji si osvojit a účinněji prosazovat principy procesního řízení a využít je <strong> pro rozvoj a optimalizaci chodu organizace tak, aby efektivně, účelně a hospodárně reagovala na požadavky zákazníka nebo občana.</strong></p>
  								<p>&nbsp;</p>
                  
            
               	<div class="one_half">
  							<h5>PRO MANAGERY</h5>
  					
             		<div class="one">
    							<ul class="list_4">
    								<li>Zamýšlíte se nad změnami v přístupu k řízení Vaší organizace?</li>
    								<li>Láká Vás změna funkčního (liniového) přístupu k řízení na procesní, ale obáváte se kroku do neznáma?</li>
    						   	<li>Zavedení procesního řízení již plánujete či realizujete a potřebujete si ověřit, zda jdete správným směrem</li>
    						   	<li>Nebo chcete jen pomoci s konkrétním procesním projektem v určité oblasti?</li> 
                    <li>Chybí Vám k úspěšné realizaci Vašeho projektu kapacity, know-how, či vhodné procesní nástroje a metodiky?</li>
                  </ul>
    						</div>
            </div>
						
						<div class="one_half last">
						    <div style="text-align: center;">           
                  <p>&nbsp;</p>
                  <p>&nbsp;</p>      
                 		 <span class="pic w_frame aligncenter"><img src="images/pic_hands-water-circle_square2.jpg" alt=""></span> 
                     <p>&nbsp;</p>                
                 </div>                   
        		</div>
						<div class="clearboth"></div>
						
            <p>Ve všech těchto případech nám bude ctí být Vaším poradcem či koučem Vašemu týmu. Jsme připraveni sdílet s Vámi mnoho praktických zkušeností z podobných projektů, inspirovat Vás a předat Vám naše letité know-how. Doporučíme Vám též vhodné procesní nástroje a metodiky s jejichž pomocí budete rychleji postupovat vpřed.</p>
            <p>&nbsp;</p> 
            <div class="line_2" style="margin:14px 0px 35px;"></div>  
            <p><strong>Jakých významných přínosů a v jakých oblastech můžeme s využitím procesního řízení společně dosáhnout?</strong></p>
            <p>&nbsp;</p>   
            <p>Přínosy procesního řízení se pozitivně projevují ve všech oblastech organizace. Velikost přínosů v jednotlivých oblastech se může různit v závislosti na charakteru, vnitřním členění a velikosti organizace. V každém případě pak v součtu tyto dílčí přínosy vytváří předpoklady pro zvýšení celkové výkonnosti organizace se současným snížením potřeb zdrojů.</p>
                  
            <div class="clearboth"></div>  
            <p>&nbsp;</p> 
               
           	<div class="one_half">
  							<h5>V oblasti řízení společnosti dosáhneme:</h5>
  					    <div class="one">
    							<ul class="list_4">
    								<li>Prostředí pro trvalý monitoring dosahovaných cílů organizace.</li>
    								<li>Schopnosti snadné odhalitelnosti příčiny stavu plnění, případně neplnění cílových ukazatelů.</li>
    						   	<li>Současně s tím schopnosti trvalého zlepšování procesů na základě průběžného sledování výkonnosti procesů.</li>
    						   	<li>Jasné definice strategie podpůrných činností organizace, určení konkrétních a měřitelných cílů pro její naplnění.</li>
                    <li>Jednoduché a rychlé řízení změn, případně reakce na změny v požadavcích zákazníka.</li>
                  </ul>
    						</div>        
                
                <h5>V oblasti personálních zdrojů organizace dosáhneme:</h5>
  					    <div class="one">
    							<ul class="list_4">
    								<li>Trvalého monitoringu výkonnosti dílčích procesů a činností s propojením na motivační nástroj v rámci řízení lidských zdrojů.</li>
    								<li>Možnost jednoduché, přehledné a jasné definice pracovních pozic, příslušných profesiogramů a pracovních rolí v procesním modelu.</li>
    						  </ul>
    						</div>
                
                <h5>V oblasti finančního plánování dosáhneme:</h5>
  					    <div class="one">
    							<ul class="list_4">
    								<li>Detailního popisu procesů a jejich parametrizace (přiřazení zdrojů), které dává možnost nákladového plánování na úrovni hlavních procesů v organizaci a využití metody ABC (Activity Based Costing).</li>
    								<li>Ocenění hlavních procesů organizace, což umožňuje využití benchmarkingu.</li>
    						  </ul>
    						</div>
         		</div>
						
						<div class="one_half last">
               <h5>  V oblasti provozu odborných útvarů dosáhneme:</h5>
  			
              <div class="one">
    							<ul class="list_4">
                      		  <li>Vygenerování celého procesního modelu na Vaši intranetovou síť, kde je dále umožněno aktivní dynamické procházení všech struktur modelu.</li>
                            <li>Významného zvýšení informovanosti pracovníků na všech organizačních úrovních.</li>
                            <li>Možnosti vyhledávání a připomínkování jednotlivých procesů vytvoření platformy pro zapojení všech pracovníků do procesu neustálého zlepšování procesů.</li>
                            <li>Možnosti připojení a provázání jakýchkoliv již existujících podnikových směrnic a dokumentů v elektronické podobě, včetně možnosti jejich otevření přímo z modelu, což výrazně zrychlí a zkvalitní práci v celé organizaci.</li>
          				</ul>
    						</div>                 
           	</div>  
             
       			<div class="one_half last">
               <h5>V oblasti logistiky dosáhneme:</h5>
  			
              <div class="one">
    							<ul class="list_4">
                      		  <li>Existence pravidel pro řízení a organizaci materiálových toků.</li>
                            <li>Odhalení a odstranění úzkých míst v procesech zásobování, nákupu materiálu a služeb a udržování zásob materiálu.</li>
                            <li>Schopnosti provádět ve vytvořeném procesním modelu analýzy a simulace vedoucí k optimalizaci logistických procesů.</li>
                            <li>Možnost vytvořit na základě provedené procesní analýzy základní podklad pro rozhodnutí o optimální koncepci zásobování.</li>
          				</ul>
    						</div>                 
           	</div>   
             
             
        		<div class="one_half last">
               <h5>V oblasti IT dosáhneme:</h5>
  			
              <div class="one">
    							<ul class="list_4">
                           <li>Snadného a rychlého definování požadavků na funkcionalitu informačních systémů, především ve vazbě na obsluhu hlavních procesů organizace.</li>
            			</ul>
    						</div>                 
           	</div>                
              
						<div class="clearboth"></div>
          
            <div class="line_2" style="margin:14px 0px 35px;"></div>  
           
            <p>Protože oblast procesů a procesního řízení jsou pro mnohé příliš obecné pojmy, za kterými si jen obtížně představují praktické využití a přínosy, připravili jsme pro Vás příklady konkrétních situací, které lze řešit zavedením procesního řízení.</p>     
            <p>&nbsp;</p> 
              
                  <div id="buttonA" class="general_button"><span>Více zde..</span></div> 
          		  	<div class="separator" style="height:15px;"></div>    
          	            
                      		 <ul id="panelA" class="list_4">
            									<li>Celofiremní strategie popisuje daleké zítřky, ale nedává podklad pro každodenní řízení.</li>
            									<li>Nelze určit, jaké procesy a jakou měrou přispívají k měřeným cílům organizace.</li>
            									<li>Neumíme zdůvodnit priority pro vedení.</li>
            									<li>Chaos v lidských zdrojích, relativně dostatek pracovníků, ale přesto malá produktivita.</li>
                           		<li>Nejednoznačně určené odpovědnosti a pravomoci způsobují stálý nesoulad mezi útvary.</li>
            						      <li>Dokumentace není aktuální a není pracovníkům k dispozici v okamžiku potřeby.</li>
            						    	<li>Procesy jsou málo výkonné.</li>
            						    	<li>Různé procesy nebo útvary soupeří o stejné zdroje, soupeření je stálou příčinou konfliktů, vznikají dlouhé fronty a prostoje..</li>
            							    <li>Velký počet nepropojených SW aplikací špatně podporuje proces.</li>
            							    <li>Výpadek IT způsobil vážné potíže ve službách, nikdo neví, kam racionálně směřovat investice do zvýšení bezpečnosti a dostupnosti IT.</li>
            						      <li>Důležitým aktivem společnosti jsou znalosti uplatňované v procesech, firma je na znalostech závislá a dostává se do problémů neřízenými odchody pracovníků a ztrátou nedokumentovaných znalostí.</li>
            					       	<li>Pracovníci se neřídí procesy, nejsou motivováni k jednání v souladu s cíli procesů.</li>
            						    	<li>Firma se rozhodla (re)implementovat ISO.</li>					
            								</ul>	
                     
          				         <script>
                            $(document).ready(function(){
                                $("#panelA").hide()
                              $("#buttonA").click(function(){
                                $("#panelA").slideToggle();
                              });
                            });
                            </script>  		
                   
                <p>&nbsp;</p>   
                <blockquote class="full">Klíčovým faktorem úspěchu je důslednost nasazení a prosazování procesního přístupu za jednoznačné a trvalé podpory vrcholového managementu.</blockquote>	
                <p>&nbsp;</p>           
                <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM</u></a>. JE TO TAK SNADNÉ.</p>
                      			
          					  
						 </div>
              
							<div class="tab_content">
								<!-- tab content goes here -->
               	<p>&nbsp;</p>
                <h2 class="heading_w_icon">Optimalizace procesů</h2>
						    	  <ul class="list_1">
      								<li style="margin-left: 13px;"><a href="#lean-six-sigma">Lean Six Sigma</a></li>
                      <li style="margin-left: 13px;"><a href="#optimalizace-nakladu">Optimalizace nákladů</a></li>
                      <li style="margin-left: 13px;"><a href="#standartizace-procesu">Standardizace procesů</a></li>
                     </ul>
              
                <div class="oh">
                <div class="line_1" style="margin:0px 0px 31px;"></div>
            
                <p>Procesní analýzy a optimalizace představují v našem pojetí projektově založenou metodu transformace procesů cílenou na zlepšování konkrétních měřitelných ukazatelů, jakými jsou obvykle náklady, čas nebo kvalita. Takto koncipovaná transformace podnikových procesů pak poskytuje kvalitní základ pro:</p>
      	         
                <div class="clearboth"></div>  
                
                <p>&nbsp;</p>
                	  <ul class="list_4">
      								<li>Účtování nákladů na produkty a procesy,</li>
                      <li>Rozhodování v oblasti integrace/outsourcingu,</li>
                      <li>Identifikaci nedostatečných kapacit zdrojů a úzkých míst procesu pro potřeby kapacitního plánování a benchmarkingu, </li>
                      <li>Sledování úrovně služeb na základě dohod o úrovni služby (Service Level Agreement - SLA), </li>
                      <li>Řízení business pravidel,</li>
                      <li>Lean Six Sigma projekty,</li>
                      <li>Projekty řízení jakosti,</li>
                      <li>Standardizaci procesů.</li>
                    </ul>
                <p>&nbsp;</p>       
                <h5><a name="lean-six-sigma" href="services#lean-six-sigma">Lean Six Sigma</a></h5>
      					<p>Trvalý tlak na kvalitu produktů i zákaznických služeb spolu s cílem snižování nákladů vytváří zároveň silný tlak na optimalizaci a zeštíhlení procesů. Účinným přístupem, jak optimalizovat procesy a dosahovat vysokých finančních přínosů, je Lean a Six Sigma. Výhody Lean Six Sigma přístupu jsou především v rychlém dosažení měřitelných přínosů a snadná použitelnost.</p>
                <p>&nbsp;</p>           
                <p>Hlavní přínosy, které oslovují naše zákazníky bez rozdílu odvětví, veřejný sektor nevyjímaje, jsou především:</p> 
                  <p>&nbsp;</p>    
                   <ul class="list_4">
      								<li>Zkrácení času,</li>
                      <li>Odstranění plýtvání,</li>
                      <li>Odstranění činností, které nepřidávají hodnotu z pohledu zákazníka,</li>
                      <li>Eliminování neshod dříve, než se objeví.</li>
                    </ul>
                 <p>&nbsp;</p>
                 <p>Základem úspěšné implementace Lean Six Sigma je kvalifikace lidí. Ve spolupráci s certifikovanými Six Sigma specialisty a lektory partnerské společnosti <a href="http://www.scacp.cz/" target="_blank"> SC&amp;C Partner</a> vám vyškolíme zaměstnance i management. Naši konzultanti vám společně pomohou nastavit a implementovat vhodnou strategii a řídit a koučovat procesní projekty tak, aby tato úspěšná manažerská strategie a filozofie byla úspěšně přijata i ve vaší organizaci.</p>
                 <p>&nbsp;</p>  
              	 <blockquote class="full">Dle zkušeností z praxe přinese každý realizovaný Lean Six Sigma projekt průměrně 3,2 mil. Kč a razantně zvedne kvalitu a spokojenost zákazníků. </blockquote>
                 <p>&nbsp;</p>  
                
                
                
                <h5><a name="optimalizace-nakladu" href="services#optimalizace-nakladu">Optimalizace nákladů</a></h5>
      
                <p>Transparentní náklady na plánování procesů a fungující controlling jsou předpokladem úspěšných strategických rozhodnutí založených na optimálním využití zdrojů a na snížení nákladů. Aby bylo možno vydávat rozhodnutí, která danou situaci změní a zoptimalizují, musí být též možné velmi operativně srovnávat různé alternativy, např. pomocí what-if analýz pro strategické rozhodování.</p>
                <p>Poskytne vám takovou konzultační i aplikační podporu, aby byl pro vás tento cíl dosažitelný a trvale udržitelný</p>
                   <p>&nbsp;</p> 
                    <ul class="list_4">
      								<li>V oblasti konzultační a metodické spolupracujeme v této oblasti se specialisty společnosti <a href="http://www.scacp.cz/" target="_blank">CONTRAST CONSULTING PRAHA.</a></li>
                      <li>V oblasti aplikační podpory využíváme softwarovou podporu nástroje ARIS Business Optimizer.</li>
                     </ul> 
                 
                <p>&nbsp;</p>
               
               	<div class="two_thirdORG">
					       <p>ARIS Business Optimizer vám poskytne nástroj pro strategické firemní plánování, který můžete použít jako pomůcku pro rozhodování a nástroj řízení celé řady scénářů:</p>            
                  <p>&nbsp;</p>
              	    <ul class="list_6">
                     <li><strong>Kalkulace plánovaných nákladů</strong><br>Jaké musí být náklady na můj výrobek nebo službu, aby ho bylo možné se ziskem prodat na trhu?</li>
                     <li><strong>Rozhodování o outsourcingu </strong><br>Má smysl vytěsnit některé naše interní procesy externím poskytovatelům služeb?</li>
                     <li><strong>Plánování personálních kapacit  </strong><br>Kolik a jakých zaměstnanců je kde třeba k optimálnímu běhu podniku či úřadu?</li>
                     <li><strong>Benchmarking  </strong><br>Na kterých pracovištích, resp. lokalitách, se pracuje nejefektivněji? A jak lze nejlepší praktiky z těchto pracovišť přenést i na ostatní pracoviště?</li>
                    </ul>
                   <p>&nbsp;</p>        
                  
                 <p>Další scénáře možného využití&nbsp; ARIS Business Optimizer zahrnují:</p>
                 <p>&nbsp;</p>
                
        					    <ul class="list_6">
                         <li>fúze či akvizice firem,</li>
                         <li>průběžný controlling zlepšování procesů v projektech procesního reinženýringu,</li>
                         <li>Procesní dokumentace umožňuje snadnější údržbu ovaného IS a jeho nastavení implementovaného IS a jeho nastavení,</li>
                         <li>vyhodnocování alternativ ve výběru standardního software,</li>
                         <li>controlling režijních nákladů,</li>
                         <li>controlling nákladů na podnikové procesy podporované informačními systémy,,</li>
                         <li>administrace a průběžné vyhodnocování systémů strategického řízení, jakým je například Balanced Scorecard.</li>
                      </ul>
                   <p>&nbsp;</p> 
                 
                 <!--konec leveho bloku-->
                </div>
  						
  						<div class="two_thirdORG lastORG">
                <p  style="min-height:160px;">&nbsp;</p> 
               <blockquote class="fullS">Mnoho otázek..<br>jedno řešení!</blockquote>
  			        
              <p>&nbsp;</p>  
              <p>&nbsp;</p>  
             
            	
              <p>&nbsp;</p>  
              <p  style="min-height:180px;">&nbsp;</p>    
               
                  <div  class="block_gallery c_3">
      							<div class="item web">
      								<div class="image"><img src="images/ARIS-BUSINESS-OPTIMIZER.jpg" alt=""></div>
      								<div class="info">
      									<div class="icons">
      										<ul>
                            <li><p>&nbsp;</p></li> 
      											<li><a href="images/ARIS-BUSINESS-OPTIMIZER_big.jpg" data-rel="prettyPhoto" class="icon_zoom" title="">"ARIS Business Optimizer</a></li>
      										</ul>
      									</div>
      									<h6>Zoomovat?</h6>
      								</div>
      							</div>
                    
      						</div>
                 <!--konec praveho bloku-->
              </div>
             	<div class="clearboth"></div>
    
      				  <p>&nbsp;</p>
               
                <h5><a name="standartizace-procesu" href="services#standartizace-procesu">Standardizace procesů</a></h5>
      
                <p>Standardizace procesů napříč společně řízenými organizačními útvary či pobočkami je předpokladem průhledného věcného i finančního řízení a rovněž i pro sdílení dobré praxe napříč různými částmi organizace. Umožňuje dosáhnout úspory při zavádění a provozu informačních systémů. Dává poklad pro objektivní porovnávání výsledků mezi útvary a tím pro jejich řízení.</p>
                 <p>&nbsp;</p>
                
                 <p>Bez sjednocených pracovních postupů nemohou vedoucí pracovníci objektivně:</p>
        				  <p>&nbsp;</p> 
                	    <ul class="list_6">
                         <li>fúze či akvizice firem,</li>
                         <li>průběžný controlling zlepšování procesů v projektech procesního reinženýringu,</li>
                         <li>Procesní dokumentace umožňuje snadnější údržbu ovaného IS a jeho nastavení implementovaného IS a jeho nastavení,</li>
                         <li>vyhodnocování alternativ ve výběru standardního software,</li>
                         <li>controlling režijních nákladů,</li>
                         <li>controlling nákladů na podnikové procesy podporované informačními systémy,</li>
                         <li>administrace a průběžné vyhodnocování systémů strategického řízení, jakým je například Balanced Scorecard.</li>
                      </ul>
                   <p>&nbsp;</p> 
                
                   <p>Standardizaci procesů řešíme zpravidla ve třech úrovních:</p>
        			     <p>&nbsp;</p>
              		    <ul class="list_6">
                         <li><strong>Úroveň celé organizace</strong><br>definuje strategii, cíle organizace, očekávání od standardu a přístup k jeho řízení, vybírá oblasti procesů vhodné pro standardizaci.</li>
                         <li><strong>Úroveň procesů</strong><br>definuje cíle procesů, vytváří procesní standard, měřené parametry a požadované hodnoty, povoluje odchylky od standardu, vyhodnocuje kvalitu standardu, podporuje šíření dobré praxe.</li>
                         <li><strong>Úroveň výkonu procesů a činností</strong><br>v lokalitách definuje organizaci práce a odpovědnost v procesech pro místní podmínky, přiřazuje a řídí zdroje v procesech, navrhuje zlepšení.</li>
                       </ul>
                   <p>&nbsp;</p>   
                  
                    <h6>Přínosy</h6>
      				     	 <ul class="list_4">
                         <li>Transparentnost regionálních organizačních jednotek až na úroveň činnosti v procesu.</li>
                         <li>Základ pro účinné a rychlé sdílení „dobré praxe“.</li>
                         <li>Umožnění jednotného nastavení informačních systémů, tj. efektivnější implementace, upgrade a údržba.</li>
                         <li>Interní benchmarking na bázi srovnatelných ukazatelů.</li>
                         <li>Jednotná definice řídících pravomocí a odpovědností (řízení kompetencí).</li>
                         <li>Jednotné nastavení workflow díky jednotnému podpisovému a schvalovacímu řádu </li>
                         <li>Podpora expanze – budování nových poboček a provozů s osvědčenými postupy.</li>
                     </ul>
                   <p>&nbsp;</p> 
                   
                   <p>Nabízíme vytvoření celistvého systému správy procesů a s nimi spojeného know-how vaší společnosti.</p>
                 
                 <p>&nbsp;</p>
                 <p>&nbsp;</p>             
                 <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM</u></a>. JE TO TAK SNADNÉ.</p>
             
                </div>
							</div>
             	
							<div class="tab_content">
								<!-- tab content goes here -->
							  <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Podniková architektura</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    <p>Podnikové IT zdroje tvoří složitý systém. Podniková architektura (Enterprise Architecture - EA) tento systém popisuje a vytváří standardy pro jeho tvorbu a další vývoj. Porozumět celému systému tak, abychom jej byli schopni efektivně plánovat a řídit, znamená obsáhnout řadu pohledů - podnikové procesy, organizační strukturu, aplikace, data, rozhraní a technologie.</p>
      	        <p>&nbsp;</p>
                <p>Správným způsobem praktikovaná podniková architektura vám <strong>přináší finanční úspory a snižuje rizika podnikání</strong> tím, že:</p>
							  
                <div class="clearboth"></div>  
               
           	    <div class="two_thirdORG">
                 <p>&nbsp;</p>
                	  <ul class="list_4">
      								<li>Definuje vazby mezi podnikovými procesy a IT architekturou, čímž pomáhá <strong> efektivněji naplňovat strategii podniku.</strong> </li>
                      <li>Poskytuje podporu pro strategické rozhodování, čímž <strong> snižuje rizika a urychluje změny, např. při akvizicích.</strong> </li>
                      <li>Pomáhá porozumět dopadům změn, čímž <strong> snižuje náklady na vývoj IT.</strong> </li>
                      <li>Standardizuje a zjednodušuje prostředí, přináší všeobecné povědomí o řízení IT napříč organizací a <strong> snižuje náklady na provoz IT.</strong> </li>
                      <li>Zjednodušuje, zprůhledňuje a urychluje nákup díky standardizaci IT a jasným pravidlům, čímž <strong>snižuje investice</strong> do IT.</li>
                      <li>Celkově zvyšuje transparentnost podniku, je komunikačním kanálem na podnikové úrovni, snižuje rizika spojená se změnami v „neznámém prostředí“ a tím <strong>optimalizuje využití zdrojů.</strong></li>
                    </ul>
      				    <p>&nbsp;</p>        
                  
					       <p>&nbsp;</p>
                 
                <div class="block_testimonials_2">
  								<div class="content">
  									<div class="text">
  										<p>“ Manažerský pohled ”</p>
  										
  										<div class="tail"></div>
  									</div>
  									
  									<div class="author">
                    <p><strong>Proč EA sponzorovat?</strong></p></div>
  								</div>
  								<div class="clearboth"></div>
  							</div>
                   
                
      					    <div class="one">
        							<ul class="list_4">
        								<li>Protože potřebujete automatizovat vaše procesy.</li>
        								<li>Protože se chcete zbavit všech zbytečných „hraček“ v IT.</li>
        								<li>Protože chcete optimalizovat využití lidských zdrojů.</li>
        								<li>Protože máte spoustu dat avšak stále málo informací.</li>
        								<li>Protože nerozumíte tomu, proč si business a IT stále nerozumí.</li>
        								<li>Protože nelze postavit a řídit letadlo bez pořádných plánů a návodů.</li>
        						  </ul>
        						</div>
                <p>&nbsp;</p>        
                 
              <h5>Protože musíte řídit váš podnik,</h5>
        			<p>potřebujete vědět, KDE jste, PROČ a KAM kráčíte, KUDY tam vede cesta a JAK je dlouhá, a CO  vše na cestě budete potřebovat.</p>
							<p>&nbsp;</p>
              <h5>Jak začít?</h5>
              <p>&nbsp;</p>
              <p>Před započetím prací na projektu doporučujeme nejprve provést hodnocení zralosti podniku v oblasti EA. Hodnocení provádíme ve stupnici zralosti dle CMM (Capability Maturity Model) v deseti rozličných oblastech.</p>
              <p>&nbsp;</p>
              <p>Hodnocení pak doporučujeme provádět pravidelně, optimálně v ročních intervalech, abyste viděli, kam jste se posunuli za předchozí rok a na jaké oblasti by bylo dobré zaměřit se v letech následujících.</p>           
              <!--konec leveho bloku-->
              </div>
  						
  						<div class="two_thirdORG lastORG">
              
          
							
              
                <p  style="min-height:25px;"></p> 
               <!--  <div style="text-align: center;">    
                   <span class="pic w_frame aligncenter"><img src="images/pic_EA.jpg" alt=""></span> 
                </div>-->
          
               		 <div  class="block_gallery c_3">
      							<div class="item web">
      								<div class="image"><img src="images/pic_EA.jpg" alt=""></div>
      								<div class="info">
      									<div class="icons">
      										<ul>
                            <li><p>&nbsp;</p></li> 
      											<li><a href="images/pic_EA_big.jpg" data-rel="prettyPhoto" class="icon_zoom" title="">Zoom</a></li>
      										</ul>
      									</div>
      									<h6>Zlepšit podnikovou architekturu?</h6>
      								</div>
      							</div>
      						</div>
                  	<div class="clearboth"></div>
              
                <p>&nbsp;</p>  
                <blockquote class="fullS">Zachovejte si ucelený pohled na věc. Poznejte přínosy podnikové architektury.</blockquote>
  						  <p>&nbsp;</p>  
             
                <p  style="min-height:395px;">&nbsp;</p> 
                <p>&nbsp;</p>
                <blockquote class="fullS">PODNIKOVÁ ARCHITEKTURA DÁVÁ ODPOVĚDI a tak přináší finanční úspory a snižuje rizika podnikání </blockquote>
  				
 
            	
              <p>&nbsp;</p>  
              <p  style="min-height:20px;">&nbsp;</p> 
              <!--
               <span class="pic w_frame aligncenter"><img src="images/pic_EADiagram.png" alt=""></span> 
                  -->
                  		 <div  class="block_gallery c_3">
      							<div class="item web">
      								<div class="image"><img src="images/pic_EADiagram.png" alt=""></div>
      								<div class="info">
      									<div class="icons">
      										<ul>
                            <li><p>&nbsp;</p></li> 
      											<li><a href="images/pic_EADiagram_big.png" data-rel="prettyPhoto" class="icon_zoom" title="">Zoom</a></li>
      										</ul>
      									</div>
      									<h6>EA Maturity Level Attained</h6>
      								</div>
      							</div>
      						</div>
                  	<div class="clearboth"></div>
               
               
              <!--konec praveho bloku-->
              </div>
             	<div class="clearboth"></div>
           
              <p>&nbsp;</p>        
                <p>&nbsp;</p>
          	    <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
            </div> 
        
          
          		<div class="tab_content">
								<!-- tab content goes here -->
							  	<p>&nbsp;</p>
							    <h2 class="heading_w_icon">Procesní implementace IS</h2>
  						    <div class="line_1" style="margin:0px 0px 31px;"></div>
                  <p>S procesně koncipovanou definicí požadavků na informační systém významně omezíte rizika plynoucí z nedodržení termínů a rozpočtu Vašeho IT projektu.</p>
                  <p>&nbsp;</p>
  						    <blockquote class="full">Nevhodná implementace jakéhokoliv systému je stejně problematická, jako když je systém implementován správně, ale na špatné procesy.</blockquote>
  							  <p>V obou případech následuje poměrně brzy potřeba revidovat procesy i implementovaný systém. Eliminace tohoto rizika je jedním z významných přínosů  provedení optimalizace procesů <strong> nezávislou expertní firmou.</strong> To znamená  ještě předtím, než je implementace zahájena. A zdaleka nejlépe ještě předtím, než je zahájen výběr dodavatele IS.</p>
						      <p>&nbsp;</p>
						      <p>Naše praxe opakovaně potvrzuje, že <strong> pokud je procesní analýza součástí implementace informačního systému, přináší to nečekané a často velmi citelné zvýšení nákladů </strong> na jeho implementaci. Tyto vícenáklady pak zpravidla výrazně převýší náklady na nezávislou procesní analýzu.</p>
						      <p>&nbsp;</p>
						      <h5>Proč s námi?</h5>
  						    <p>Vzhledem k tomu, že se můžeme plně soustředit na samotný popis, analýzu a následnou optimalizaci procesu, bez ohledu na to, jak funguje budoucí systém, nehrozí riziko (typické pro procesní analýzy realizované dodavatelem software), že proces bude "optimalizován" podle toho, jaké standardní funkcionality software nabízí.</p>
						      <p>&nbsp;</p>
                  <p><strong>Přínosy procesní analýzy</strong> lze využít nejen pro samotnou implementaci, ale pro podporu řízení všech fází životního cyklu informačních systémů:</p>
						      <p>&nbsp;</p>
                  <ul class="list_6">
                     <li>strategie a plánování</li>
                     <li>návrh</li>
                     <li>výběr</li>
                     <li>implementace</li>
                    <li>rozvoj a monitoring</li>
                  </ul>
             	     <p>&nbsp;</p>
                 <blockquote class="full">Dobře navržený a optimalizovaný procesní model nedělá o mnoho víc, než že uvolní cesty, kterými mohou informace volně proudit s podporou informačního systému.
  						   Firma si přitom zároveň uvědomí, co všechno vlastně ví. A začne to poprvé za celou dobu své existence skutečně naplno používat.
                 </blockquote>
						    
                 <p>&nbsp;</p>           
                 <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
               
							</div>
							  	<!--
							<div class="tab_content">
							 tab content goes here
                 	<p>&nbsp;</p>
							    <h2 class="heading_w_icon">Lean Six Sigma</h2>
  						    <div class="line_1" style="margin:0px 0px 31px;"></div>
  						    <blockquote class="full">Posviťe si na kvalitu a náklady s procesní a aplikační podporou pro Lean Six Sigma iniciativy.</blockquote>
  							  <p>&nbsp;</p>           
                  <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
             
							</div>
							  -->
                
							<div class="tab_content">
								<!-- tab content goes here -->
                <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Certifikace ISO</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
                
                <p>Připravíme vaši organizaci na hladkou certifikaci nebo recertifikaci podle mezinárodních standardů řady ISO 9001, ISO 14001, ISO/TS 16949.</p>
                <p>Pokud vám nejde pouze o formální naplnění podmínek a požadavků, ale o skutečné dosažení přínosů a konkurenčních výhod prostřednictvím efektivního zavedení požadavků těchto standardů do praxe, jste tu správně a čtěte dál.</p>
                <p>Naše řešení je obzvlášť efektivní v případě, že požadujete certifikaci podle více standardů. Jsme schopni ve spolupráci s vámi vytvořit integrovaný systém řízení vaší organizace.</p>
                
                <p>&nbsp;</p>
                <h5>Rámcový postup řešení</h5>
        				<p>&nbsp;</p>
                  <ul class="list_6">
                     <li>Stanovení základního rámce strategie organizace.</li>
                     <li>Vytvoření základní struktury procesů organizace a to na úrovni řídicích, hlavních a podpůrných procesů.</li>
                     <li>Popis a analýza procesů.</li>
                     <li>Vytvoření budoucí struktury procesů a jejich podrobný popis, zakomponování požadavků vámi zvoleného standardu pro certifikaci.</li>
                     <li>Vytvoření / úprava organizační struktury, odpovědností a pravomocí a popisů pracovních míst v souladu s novou strukturou procesů.</li>
                     <li>Implementace upravených / nových procesů a organizačních změn v souladu s požadavky standardu, řízení změn.</li>
                     <li>Vytvoření systému metrik pro měření, vyhodnocování a zlepšování procesů.</li>
                     <li>Finální revize a validace dokumentace.</li>
                     <li>Školení zaměstnanců.</li>
                     <li>Provedení předauditu jako přípravy na certifikační / recertifikační audit třetí stranou.</li>
                  </ul>
             	  <p>&nbsp;</p>
                
                 <p>Samotný certifikační / recertifikační audit je pak již plně v režii příslušné certifikační společnosti. Pokud nemáte svého dodavatele nebo nejste s tím stávajícím spokojeni, můžete se spolehnout na naše doporučení. V této oblasti spolupracujeme se společností <a href="http://www.audiso.cz/" target="_blank">AUDISO</a>. Auditoři této společnosti znají náš přístup a dokáží pracovat s výstupy ve formě procesních modelů, které vám dodáme a které jsou jedním z nezbytných vstupů pro audit. Součinnost vašich zaměstnanců pro potřeby vlastního auditu je tak omezena na nezbytné minimum.</p>
                
                <p>&nbsp;</p>
                <p><ins class="the_ins_3">&nbsp;TIP&nbsp;</ins>&nbsp; Ve fázi předauditu je dobré již zapojit do spolupráce třetí stranu, která pak bude realizovat vlastní audit. Společně realizovaný předaudit vám pomůže<p>
                 <ul class="list_6">
                     <li>Nanečisto ověřit, zda plníte požadavky daného standardu a</li>
                     <li>zjistit úroveň připravenosti k certifikačnímu auditu.</li>
                 </ul> 
                 <p>&nbsp;</p>
                 <h5>Přínosy</h5>
                <p>Systém splňující všechny podmínky pro certifikaci podle jednoho či více standardů, a to s možností dalšího rozvoje např. podle metodologie Six Sigma.</p>
                <p>Jasně definovaná, přehledná a vzájemně provázaná struktura procesů, které naplňují strategii organizace. </p>
                <p>Organizační struktura podporující realizaci, výkonnost a efektivitu procesů, jednoznačně nastavená odpovědnost a pravomoc každého zaměstnance.</p>
                <p>Výrazné zvýšení úrovně kultury organizace. Nastavený motivační systém razantně zvyšuje zapojení všech zaměstnanců.</p>
                <p>Optimální struktura dokumentů a záznamů v aktuálním stavu.</p>
                <p>Využití možností elektronické podoby dokumentů a záznamů k jejich efektivnímu využití a správě.</p>
                <p>Jasně definované interní a externí produkty na rozhraních procesů, snížení procesních ztrát, zvyšování výkonnosti a efektivity.</p>
                <p>Optimalizovaná podpora informačními systémy, zvýšení efektivity využití IS/IT.</p>
                <p>Nastavený systém pro měření, vyhodnocování a analýzy procesů s cílem neustálého zlepšování a zvyšování kvality produktů, zkracování průběžných dob a snižování nákladů, tj. výchozích faktorů pro podstatné zvýšení konkurenceschopnosti.</p>
                <p>&nbsp;</p>  
                                             
                <p><ins class="the_ins_3">&nbsp;TIP&nbsp;</ins>&nbsp; Projekty tohoto typu je velmi výhodné spojit s optimalizačními projekty cílenými na zvyšování výkonnosti organizace.<p>
                
                
                <p>&nbsp;</p>  
                <blockquote class="full">Naplňte požadavky jednoho nebo více standardů s využitím procesní analýzy a současně dosáhněte hmatatelného zlepšení ve fungování a výsledcích vaší organizace.</blockquote>
                <p>&nbsp;</p>  
							  <p>&nbsp;</p>           
                <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
             
						</div>
                         	             
             	<div class="tab_content">
								<!-- tab content goes here -->
                <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Referenční modely</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    
                    
           
             		<div class="two_thirdORG">
                 <p>&nbsp;</p>
					       <h5>K čemu je to dobré?</h5>
      				   <p >Referenční modely nabízí cennou inspiraci poskytnutím referenčního obsahu. Ten zahrnuje osvědčené postupy a poznatky nejlepší praxe v konkrétních odvětvích (telekomunikace, zdravotnictví, farmacie, armáda,..) nebo v určitých oblastech či typech projektů (standardizace IT služeb, řízení dodavatelských řetězců, řízení rizik,..). Nemusíte tak vymýšlet již vymyšlené. Jednoduše využijete příslušný referenční obsah a pouze si jej přizpůsobíte tam, kde je to účelné s ohledem na Vaše specifické podmínky a konkrétní potřeby. </p>
               
                 <p>&nbsp;</p>
      			 	   <h5>Jak jsou přínosy realizovány?</h5>
      				   <p>Referenční obsah můžete mít ihned k dispozici ve formátu hotových procesních modelů v databázi procesního nástroje, který Vám dodáme. Zde jej můžete libovolně modifikovat a využít ke zlepšování Vašich procesů, nejčastěji jako podporu implementace informačních systémů. Ve stejném procesním nástroji totiž popisujete i Vaše stávající (AS-IS) procesy, takže provedení rozdílové analýzy mezi nimi a příslušným referenčním obsahem, je pak dílem okamžiku. Velmi rychle se takto dostanete k potřebným výstupům představujícím návrh optimalizovaného budoucího (TO-BE) stavu. Tím je dosahováno výrazné časové úspory ve srovnání s návrhem stavěným “na zelené louce”.</p>
                 <p>&nbsp;</p>   
               
                  <p>&nbsp;</p>
                  <h5>Jaké referenční modely jsou k dispozici?</h5>
      					    <ul class="list_6">
                     <li><strong>ITIL</strong> (Information Technology Infrastructure Library) je nezávislá sada pravidel pro standardizaci IT procesů ve verzi&nbsp;3.</li>
                     <li><strong>SCOR </strong>(Supply Chain Operations Reference Model) zahrnuje best practice procesy pro dodavatelský řetězec na základě standardů definovaných organizací Supply-Chain Council.</li>
                     <li><strong>PCF  </strong>(Process Classification Framework) je vyvinutý společností APQC, která analyzuje výkonnost, optimalizaci procesů a management znalostí. Je používán k identifikaci a zlepšování všech podnikových workflow včetně návrhu produktů, řízení výroby, přepravy a poskytování podpory.</li>
                     <li><strong>eTOM  </strong>(Enhanced Telecom Operations Map) je referenční model a framework pro telekomunikace</li>
                     <li><strong>Healthcare  </strong> je komplexní referenční model pro procesy zdravotní péče a napojených struktur napříč různými úrovněmi procesů.</li>
                      <li><strong>Solvency II  </strong> poskytuje procesní modely pro oblast pojišťovnictví namapované na plnění příslušných požadavků této Evropské direktivy, takže mohou být ihned implementovány a to včetně procesů řízení a hodnocení rizik, jejich kontroly a předpřipravených reportů.</li>
                    
                     </ul>
                   <p>&nbsp;</p>        
                  <p>Ne všechny nabízené referenční modely Vám umíme nabídnout včetně poradenské a konzultační podpory. To se týká zejména těch odvětvových řešení (např. Healthcare pro zdravotnictví), která vyžadují velmi specifické kompetence. Neumíme vše. Přesto se na nás můžete i v takovém případě s důvěrou obracet. Doporučíme Vám spolehlivé a zkušené dodavatele, kteří Vám budou umět pomoci.</p>
                  
                  
                 <p>&nbsp;</p>  
                 <p>Specifickou kapitolou jsou referenční modely pro konkrétní informační systémy. Ty kombinují (často velmi detailně zpracované) procesní modely s propojením na příslušný ERP systém, např. SAP, předkonfigurovaný pro určitá odvětví. Pro SAP (ale i např. pro webMethods) máme k dispozici řešení <strong>Industry.PerformanceREADY</strong> prokrývající řadu odvětví, jako jsou maloobchod, výroba a zpracování kovů, diskrétní výroba, logistika, chemie, farmacie, utility.</p>
                 <p>&nbsp;</p>
                    <h5>Hlavní přínosy Industry.PerformanceREADY:</h5>
        					    <ul class="list_6">
                         <li>Zrychlení a zlevnění implementačního projektu,</li>
                         <li>Zvýšení kvality implementace díky systémové podpoře pro řízené testování,</li>
                         <li>Procesní dokumentace umožňuje snadnější údržbu implementovaného IS a jeho nastavení,</li>
                         <li>Účinné školení uživatelů na základě jejich procesních rolí,</li>
                         <li>Automatický monitoring výkonnosti procesů.</li>
                        </ul>
                   <p>&nbsp;</p> 
                  <p> Více informací naleznete na stránkách výrobce <a href="http://www.softwareag.com/corporate/service/industry_expertise/industry_perf_ready/overview" target="_blank"><u class="color_accent">ZDE</u></a></p>  
                 
                 <!--konec leveho bloku-->
                </div>
  						
  						<div class="two_thirdORG lastORG">
                <p  style="min-height:80px;">&nbsp;</p> 
               <blockquote class="fullS">Účelné použití vhodného referenčního modelu je jedním z významných akcelerátorů úspěšného řízení podnikových procesů.</blockquote>
  			        
              <p>&nbsp;</p>  
              <p>&nbsp;</p>  
             
            	
              <p>&nbsp;</p>  
              <p  style="min-height:85px;">&nbsp;</p>    
                 <blockquote class="fullS">Zkušenosti ukazují, že použití referenčního modelu může vést až k  <strong>70%</strong> úsporám.</blockquote>  
  					
            
                <p  style="min-height:800px;">&nbsp;</p>    
                 <img src="images/pic_industryPerformanceReady.png" alt="Industry Performance Ready" title="Industry Performance READY">
  				
                 <!--konec praveho bloku-->
              </div>   
             	<div class="clearboth"></div>
              
              

              <p>&nbsp;</p>        
                <p>&nbsp;</p>
          	    <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
            </div> 
                
                
              
            	<div class="tab_content">
								<!-- tab content goes here -->
                <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Školení</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						   
               
               	<div class="one_half">
  					    <h5>Trénink procesních specialistů</h5>
        		    <p>&nbsp;</p>
                <p>Seminář je určen pro všechny pracovníky podílející se na zlepšování organizace práce a rozvoji řízení. V průběhu semináře poznáte principy, souvislosti a techniky práce tak, abyste samostatně mohli posoudit jejich použití ve své organizaci. V tréninku vám ukážeme, jakým způsobem zavést řízení procesů odvozené od strategických cílů a jaké přínosy lze takto získat. </p>
                
                <p>&nbsp;</p>
                <p><strong>Cílem tréninku </strong> je poskytnout účastníkům strukturované znalosti o cestě ke strategicky orientovanému zvyšování výkonnosti společnosti a aplikaci moderních metod řízení. Cílem tréninku je rovněž připravit procesní specialisty být partnery pro vrcholové vedení podniku. </p>
                
                </div>
    						
    						<div class="one_half last">
                <p style="min-height:40px;"></p> 
    					
                 <p>&nbsp;</p>
                     <ul class="list_6">
                          <li>Potřebujete získat ucelený přehled o procesním přístupu k řízení?</li>
                          <li>Jaké jsou jeho přínosy, náklady, souvislosti, terminologie?</li>
                          <li>Chcete posoudit, zda je procesní přístup pro vaši společnost vhodný?</li>
                          <li>Plánujete zlepšování procesů a potřebujete vytvořit tým s jednotným přístupem a chápáním procesního přístupu?u</li>
                          <li>Chcete rozšířit kapacitu interních specialistů na organizaci a řízení práce?</li>
                       </ul>
                   
                   <p>&nbsp;</p>
                
                   <div style="text-align: center;">    
                       <blockquote class="full">UČÍME VÁS, JAK JÍT DÁL.</blockquote>
                   </div>
                 </div>
                 
    						<div class="clearboth"></div>
                
                <div class="line_2" style="margin:12px 0px 30px;"></div>
	              <div style="padding-left: 22px;">
                
                <p>&nbsp;</p>           
                       
                <div class="block_accordeon_type_1">
  						  <p>Mezi typické role, které seminář oslovuje, patří:</p>
              		<div class="button_outer first"><div class="button_inner">Procesní specialista</div></div><!-- accordeon trigger -->
  								<div class="accordeon_content">
  									<!-- accordeon content goes here -->
  								 <p>Procesní specialista je metodickým rádcem a vůdcem při zlepšování výkonnosti procesů. Je oporou vlastníkům procesů a procesním týmům. Komunikuje s vedením společnosti při návrhu a řízení programu zlepšování procesů. Koordinuje jednotlivé procesní týmy, jejich cíle a úsilí. Koordinuje řízení procesů s ostatními aktivitami a programy na úrovni celé organizace jako například řízení kvality, bezpečnost, ochrana životního prostředí, aj. rocesní specialista plní roli interního konzultanta organizace, jejímž záměrem je stát se procesně řízenou společností. Úkolem role procesního specialisty je koučování vlastníků procesů a členů procesních týmů.</p>           
                	</div>
  								
  								<div class="button_outer"><div class="button_inner">Vlastník procesu</div></div><!-- accordeon trigger -->
  								<div class="accordeon_content">
  									<!-- accordeon content goes here -->
  						     <p>Vlastník procesů je jedna z klíčových rolí v procesně řízené společnosti. Mezi hlavní úlohy vlastníka patří zajištění průběžného zlepšování výkonnosti procesu. Aby mohl vlastník procesů svoji roli účinně vykonávat, musí být nejenom schopen používat principy procesního přístupu v praxi, ale také nakládat s pravomocemi, které roli vlastníka přísluší. Trénink seznamuje s technikami a postupy používanými při výkonu správy procesu.;</p>           
              	   </div>
  								
  								<div class="button_outer"><div class="button_inner">Člen procesního týmu</div></div><!-- accordeon trigger -->
  								<div class="accordeon_content">
  									<!-- accordeon content goes here -->
  						      	<p>Procesní tým je skupina pracovníků spravujících pod vedením vlastníka proces. Procesní tým je odpovědný za sledování, vyhodnocování, návrh a zlepšování procesu.Mezi klíčové úlohy členů procesních týmů patří analýza příležitostí ke zvýšení výkonnosti procesu, návrh a zavádění zlepšování procesů. Seminář seznamuje účastníky s prací procesního týmu, jeho organizací a stylem práce.</p>           
                	</div>
              	</div>
               
               	<script type="text/javascript">
									$('.block_accordeon_type_1').tabs('.block_accordeon_type_1 div.accordeon_content', {
										tabs : '.button_outer',
										effect : 'fade',
										currentClose: false,
										initialIndex : 0
									});
								</script>
        
                 
                <p>&nbsp;</p>           
                <h5>Trénink vám umožní</h5>
        		     <ul class="list_6">
                    <li>Zažít principy technik zlepšování procesů</li>
                    <li>Osvojit si postupy zlepšování výkonnosti podnikových procesů podporující strategické cíle</li>
                    <li>Poznat náplň jednotlivých rolí v procesním přístupu k řízení</li>
                    <li>Porozumět rolím vlastníka procesu a člena procesního týmu</li>
                    <li>Pracovat s procesním modelem jako nástrojem pro zvýšení efektivity procesů</li>
                    <li>Vyzkoušet si postupy procesní analýzy</li>
                    <li>Procvičit si techniky efektivní komunikace</li>
                    <li>Naučit se aplikovat metody vedoucí ke zvyšování výkonnosti společnosti </li>
                 </ul>
                <p>&nbsp;</p>           
               
                <p> Dvoudenní trénink je interaktivní a obsahuje řadu příkladů, cvičení a diskuzí.</p>
                <p>V případě zájmu trénování skupiny pracovníků z jedné společnosti je možné trénink přizpůsobit potřebám skupiny účastníků.</p>
               
                <p>&nbsp;</p>           
  						  <p>&nbsp;</p>           
                <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
              	</div>
       	  		</div>
          <!--    
            	<div class="tab_content">
					      <p>&nbsp;</p>
						    <h2 class="heading_w_icon">ARIS</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    <blockquote class="full">Komplexní procesní platforma pro popis procesů, jejich analýzu, optimalizaci, implementaci v IT prostředí, automatické monitorování a měření. </blockquote>
								<p>&nbsp;</p>
       	  		</div>
                             
            	<div class="tab_content">
							  <p>&nbsp;</p>
						    <h2 class="heading_w_icon">ATTIS</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    <blockquote class="full">Sada softwarových nástrojů pro podporu procesního řízení orientovaná zejména na měření výkonnosti společnosti s propojením na hodnocení a motivaci zaměstnanců.</blockquote>
								<p>&nbsp;</p>
       	  		</div>	-->
                                            
            	<div class="tab_content">
								<!-- tab content goes here -->
                <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Technická podpora</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
                <p>Pro všechny dodávané produkty zajišťujeme komplexní technickou podporu od instalace, údržby, upgrade, přes tvorbu či úpravu reportů a skriptů až po rozsáhlé zakázkové úpravy software dle specifických požadavků zákazníka.</p>
                <p>&nbsp;</p>
						    <p><strong>Instalace</strong></p>
                <p>&nbsp;</p> 
                <p>Nasazení jakéhokoliv software, procesní nástroje nevyjímaje, může ve velké a komplexní organizaci přinášet vašemu IT určitá úskalí. Využijte našich zkušeností s rozsáhlými implementacemi, abyste si zajistili optimální výkonnost a škálovatelnost vaší moderní IT infrastruktury tak, aby poskytovala spolehlivou softwarovou podporu i pro procesní řízení.</p>
                <p>&nbsp;</p>
                <p><strong>Upgrade</strong></p>
                <p>&nbsp;</p>
                <p>S každou novou verzí získáváte nové funkcionality a vylepšení, které představují přidanou konkurenční hodnotu pro vaše podnikání. Aktualizační a migrační služby vám pomohou udržet vaše softwarové nástroje vždy aktuální a zhodnocují tak vaši počáteční investici. Zároveň nám pravidelná aktualizace umožňuje zajistit vám servisní podporu, jež je smluvně garantována pouze pro aktuální verze příslušných softwarových produktů.</p>
                <p>&nbsp;</p>
						    <p><strong>Výstupní sestavy</strong></p>
                <p>&nbsp;</p>
						    <p>Pokročilé funkcionality pro reporting umožňují v procesních nástrojích generovat nespočet standardně dodávaných sestav, např. procesní příručky, organigramy, atp. Tyto sestavy lze upravovat nebo si vytvářet zcela nové. Pomůžeme vám zanalyzovat, nadefinovat a zavést takové reporty, které pro vás budou nejlépe využitelné a efektivní.</p>
                <p>&nbsp;</p>
						    <p><strong>Zakázkové úpravy</strong></p>
                <p>&nbsp;</p>
						    <p>Typické zakázkové práce drobného rozsahu souvisejí často s integrací procesních informací do vašeho publikačního systému a jejich vizuálnímu sladění s designem vašich intranetových stránek (barvy, logo, atp.). Vhodnou implementací adresářových služeb LDAP podpoříme snadnou a transparentní administraci libovolného počtu uživatelů, čímž zajistíme, že vaše procesy budou velmi snadno dostupné pro kohokoli.</p>
                <p>&nbsp;</p>
						    <p><strong>Datová integrace</strong></p>
                <p>&nbsp;</p>
						    <p> V organizaci často existuje celá řada procesních dat, jako například data spravovaná v databázi informačního systému nebo uložená v různých souborech a dokumentech. Pomůžeme vám napojit a synchronizovat zdroje procesních dat s procesními modely a eliminovat tak duplicity a nadbytečnou ruční správu dat. </p>
                <p>&nbsp;</p>           
                <p>&nbsp;</p>           
                <p class="toUpperCase">ZAUJALO VÁS TOTO TÉMA? POTŘEBUJETE VÍCE INFORMACÍ? <a href="contact.php"><u class="color_accent">NAPIŠTE NÁM.</u></a> JE TO TAK SNADNÉ.</p>
             
       	  		</div>
                                            
            	<div class="tab_content">
								<!-- tab content goes here -->
                <p>&nbsp;</p>
						    <h2 class="heading_w_icon">Zakázková řešení</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    <blockquote class="full">Nevidíte zde Vaše řešení? <a href="contact.php"><u class="color_accent">Napište&nbsp;nám.</u></a> Je to tak snadné.</blockquote>
								<p>&nbsp;</p>
                  <img src="images/pic_puzzle.png" alt="">
          					
                
       	  		</div>						
							<div class="clearboth"></div>
        			<script type="text/javascript">
               $(window).load( function(){
                 var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1);  //url parametrs
                 var numOfTab = assignNum(hashParam);    
                 // console.log(numOfTab);
                   //set tab  
                   $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
                    	initialIndex : parseInt(numOfTab)
                  }); 
                });//load of content
         
                $(window).on('hashchange', function() {
                  // alert("hash changed");
                  var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1);  //url parametrs
                   var numOfTab = assignNum(hashParam);
                    console.log(numOfTab);
                     //set tab  
                     $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
                      	initialIndex : parseInt(numOfTab)
                    }); 
              });
        
              //a href    
                $('.mylink').live('click', function() {
                 var thelink = $(this);
                 //alert ( thelink.html() );
                 //console.log( thelink.attr('href') );
                 location.hash = thelink.attr('href'); 
                 return false;
              });;
   
                   function assignNum(hashParam) {
            
                      var retVal = "";
                          switch (hashParam) {                      
                            case 'procesni-rizeni': 
                                retVal = 0;
                                break;
                            case 'optimalizace-procesu': 
                                retVal = 1;
                                break;
                            
                            //--jump
                            case 'lean-six-sigma': 
                                retVal = 1;
                                break;
                             case 'optimalizace-nakladu': 
                                retVal = 1;
                                break;
                              case 'standartizace-procesu': 
                                retVal = 1;
                                break;            
                            //--jump
                                    
                            case 'podnikova-architektura': 
                                retVal = 2;
                                break;
                            case 'procesni-implementace': 
                                retVal = 3;
                                break;
                            case 'certifikace': 
                                retVal = 4;
                                break;
                            case 'referenci-modely': 
                                retVal = 5;
                                break;
                           case 'skoleni': 
                                retVal = 6;
                                break;
                            case 'technicka-podpora': 
                                retVal = 10;
                                break;
                            case 'reseni-na-miru': 
                                retVal = 11;
                                break;     
                          default: return 0;      
                        }
                        return retVal;                   
                  }                  
							</script>
              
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