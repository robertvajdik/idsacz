<?php
include_once 'php/common.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

 
<head>
    <title><?php echo seo_title($lang['TITLE_PAGE_SUPPORT']); ?></title>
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
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><span><?php echo $lang['TOPBAR_SERVICES']; ?></span></a> / <a href="<?php echo $lang['SERVICES_LINK_TECHNICAL_SUPPORT']; ?>"> <span><?php echo $lang['SERVICES_SUPPORT']; ?></span></a></p>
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
                                    <li class="icon_6"><a class="mylink" href="<?= $lang['SERVICES_LINK_WORKSHOP'] ?>"><span><?= $lang['SERVICES_WORKSHOP'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_7"><a class="current" href="<?= $lang['SERVICES_LINK_TECHNICAL_SUPPORT'] ?>"><span><?= $lang['SERVICES_SUPPORT'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_8"><a class="mylink" href="<?= $lang['SERVICES_LINK_DEVELOPMENT'] ?>"><span><?= $lang['SERVICES_DEVELOPMENT'] ?></span><b class="shadow"></b></a></li>
                                 </ul>
                            </div>


                            <div class="tab_content">
                                <!-- tab content goes here -->
                                <p>&nbsp;</p>
                                <h2 class="heading_w_icon"><?php echo $lang['SERVICES_SUPPORT']; ?></h2>
                                <div class="line_1" style="margin:0px 0px 31px;"></div>
                                <?php echo $lang['BPM_TECHNICAL_SUPPORT_TEXT']; ?>
								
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