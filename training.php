<?php
include_once 'php/common.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

 
<head>
    <title><?php echo seo_title($lang['TITLE_PAGE_WORKSHOP']); ?></title>
    <!-- HEAD BEGIN -->
    <?php
      include_once 'php/head.php';
    ?>
    <!-- HEAD END -->	
</head>

<body>
<!--Sub Menu begin -->

<!--Sub Menu end -->

    <div class="wrapper sticky_footer">
        <!-- HEADER BEGIN -->
        <header>
            <div id="header">
                <section class="section_top">
                    <div class="inner">
						<div id="logo" style="padding-top: 0px;">
							
                            <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
                        </div>

                        <?php $menuPage = 'SERVICES'; include 'php/menu.php'; ?>

                        <div class="clearboth"></div>
                    </div>
                </section>

                <section class="section_title">
                    <div class="inner">
                        <div class="block_title">
                            <h1><?php echo $lang['TOPBAR_SERVICES']; ?></h1></div>

                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><span><?php echo $lang['TOPBAR_SERVICES']; ?></span></a> / <a href="<?php echo $lang['SERVICES_LINK_WORKSHOP']; ?>"> <span><?php echo $lang['SERVICES_WORKSHOP']; ?></span></a></p>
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
                                    <li class="icon_0"><a class="mylink" href="<?= $lang['SERVICES_LINK_PROSESS_DRIVEN'] ?>"><span><?= $lang['SERVICES_BPM'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_12"><a class="mylink" href="<?= $lang['SERVICES_LINK_CYBERSECURITY'] ?>"><span><?= $lang['SERVICES_CYBERSECURITY'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_13"><a class="mylink" href="<?= $lang['SERVICES_LINK_RISK_MANAGEMENT'] ?>"><span><?= $lang['SERVICES_RISK_MANAGEMENT'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_1"><a class="mylink" href="<?= $lang['SERVICES_LINK_OPTIMALIZATION'] ?>"><span><?= $lang['SERVICES_OPTIMALIZATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_2"><a class="mylink" href="<?= $lang['SERVICES_LINK_BUSINESS_ARCHITECTURE'] ?>"><span><?= $lang['SERVICES_ARCHITECTURE'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_3"><a class="mylink" href="<?= $lang['SERVICES_LINK_PROCESS_IMPLEMENATION'] ?>"><span><?= $lang['SERVICES_PROCESS_IMPLEMENTATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_4"><a class="mylink" href="<?= $lang['SERVICES_LINK_CERTIFITCATION'] ?>"><span><?= $lang['SERVICES_CERTIFICATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_5"><a class="mylink" href="<?= $lang['SERVICES_LINK_REFFERENCE_MOEDELS'] ?>"><span><?= $lang['SERVICES_REFERENCE_MODELS'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_10"><a class="mylink" href="<?= $lang['SERVICES_LINK_GDPR'] ?>"><span><?= $lang['SERVICES_GDPR'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_6"><a class="current" href="<?= $lang['SERVICES_LINK_WORKSHOP'] ?>"><span><?= $lang['SERVICES_WORKSHOP'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_7"><a class="mylink" href="<?= $lang['SERVICES_LINK_TECHNICAL_SUPPORT'] ?>"><span><?= $lang['SERVICES_SUPPORT'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_8"><a class="mylink" href="<?= $lang['SERVICES_LINK_DEVELOPMENT'] ?>"><span><?= $lang['SERVICES_DEVELOPMENT'] ?></span><b class="shadow"></b></a></li>
                                 </ul>
                            </div>

                            <div class="tab_content">
                                <!-- tab content goes here -->
                                <p>&nbsp;</p>
                                <h2 class="heading_w_icon"><?php echo $lang['SERVICES_WORKSHOP']; ?></h2>
                                <div class="line_1" style="margin:0px 0px 31px;"></div>
						<?php echo $lang['BPM_WORKSHOP_TEXT']; ?>

								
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
						    <h2 class="heading_w_icon">ZOTY</h2>
						    <div class="line_1" style="margin:0px 0px 31px;"></div>
						    <blockquote class="full">Sada softwarových nástrojů pro podporu procesního řízení orientovaná zejména na měření výkonnosti společnosti s propojením na hodnocení a motivaci zaměstnanců.</blockquote>
								<p>&nbsp;</p>
       	  		</div>	-->

                    
                            <div class="clearboth"></div>
                                                        <!--
							<script type="text/javascript">
                                $(window).load(function() {
                                    var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1); //url parametrs
                                    var numOfTab = assignNum(hashParam);
                                    // console.log(numOfTab);
                                    //set tab  
                                    $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
                                        initialIndex: parseInt(numOfTab)
                                    });
                                }); //load of content

                                $(window).on('hashchange', function() {
                                    // alert("hash changed");
                                    var hashParam = window.location.href.slice(window.location.href.indexOf('#') + 1); //url parametrs
                                    var numOfTab = assignNum(hashParam);
                                    console.log(numOfTab);
                                    //set tab  
                                    $('.block_tabs_type_2 .tabs').tabs('.block_tabs_type_2 .tab_content', {
                                        initialIndex: parseInt(numOfTab)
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
									   case 'trenink-procesnich-specialistu':
                                            retVal = 6;
                                            break;
							           case 'inovacni-firma':
                                            retVal = 6;
                                            break;
							          case 'zaklady-projektoveho-rizeni':
                                            retVal = 6;
                                            break;												
                                        case 'technicka-podpora':
                                            retVal = 10;
                                            break;
                                        case 'reseni-na-miru':
                                            retVal = 11;
                                            break;
                                        default:
                                            return 0;
                                    }
                                    return retVal;
                                }
                            </script>-->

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
</body>

	<?php include 'php/gtm.php'; ?>




</html>