<?php
include_once 'php/common.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang['HTML_LANG'] ?? 'en', ENT_QUOTES, 'UTF-8') ?>">
<head>
    <title><?php echo seo_title($lang['TITLE_PAGE_CYBERSECURITY']); ?></title>
    <?php include_once 'php/head.php'; ?>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PN6CTN"
                height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div class="wrapper sticky_footer">
        <!-- HEADER BEGIN -->
        <header id="header">
            <section class="section_top">
                <div class="inner flex justify-between items-center">
                    <div id="logo">
                        <a href="<?= htmlspecialchars($lang['MENU_LINK_HOME']) ?>">
                            <img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory">
                        </a>
                    </div>

                    <nav class="main_menu" aria-label="Main Navigation">
                        <ul>
                            <li><a href="<?= $lang['MENU_LINK_HOME'] ?>"><?= $lang['MENU_HOME'] ?><span class="subtext"><?= $lang['MENU_SUB_HOME'] ?></span></a></li>

                            <li class="current_page_item">
                                <a href="<?= $lang['MENU_LINK_SERVICES'] ?>"><?= $lang['MENU_SERVICES'] ?><span class="subtext"><?= $lang['MENU_SUB_SERVICES'] ?></span></a>
                            </li>

                            <li>
                                <a href="<?= $lang['MENU_LINK_PRODUCTS'] ?>"><?= $lang['MENU_PRODUCTS'] ?><span class="subtext"><?= $lang['MENU_SUB_PRODUCTS'] ?></span></a>
                                <ul>
                                    <li><a href="<?= $lang['MENU_LINK_ARIS'] ?>"><?= $lang['MENU_ARIS'] ?></a></li>
                                    <li><a href="<?= $lang['MENU_LINK_ZOTY'] ?>"><?= $lang['MENU_ZOTY'] ?></a></li>
                                    <li><a href="<?= $lang['MENU_LINK_DATALINK'] ?>"><?= $lang['MENU_DATALINK'] ?></a></li>
                                </ul>
                            </li>

                            <li><a href="<?= $lang['MENU_LINK_PARTNERS'] ?>"><?= $lang['MENU_PARTNERS'] ?><span class="subtext"><?= $lang['MENU_SUB_PARTNERS'] ?></span></a></li>
                            <li><a href="<?= $lang['MENU_LINK_PEOPLE'] ?>"><?= $lang['MENU_PEOPLE'] ?><span class="subtext"><?= $lang['MENU_SUB_PEOPLE'] ?></span></a></li>
                            <li><a href="<?= $lang['MENU_LINK_CONTACTS'] ?>"><?= $lang['MENU_ABOUT_US'] ?><span class="subtext"><?= $lang['MENU_SUB_ABOUT_US'] ?></span></a></li>
                            <li><a href="<?= $lang['MENU_LINK_HOMEPAGE_EN'] ?>"><?= $lang['MENU_LANG'] ?><span class="subtext"><?= $lang['MENU_SUB_LANG'] ?></span></a></li>
                        </ul>
                    </nav>
                </div>
            </section>

            <section class="section_title">
                <div class="inner">
                    <div class="block_title">
                        <h1><?= $lang['TOPBAR_SERVICES'] ?></h1>
                    </div>

                    <nav class="block_breadcrumbs" aria-label="Breadcrumb">
                        <p>
                            <a href="<?= $lang['MENU_LINK_HOME'] ?>"><?= $lang['TOPBAR_HOME'] ?></a> /
                            <a href="<?= $lang['MENU_LINK_SERVICES'] ?>"><?= $lang['TOPBAR_SERVICES'] ?></a> /
                            <span><?= $lang['SERVICES_CYBERSECURITY'] ?></span>
                        </p>
                    </nav>
                </div>
            </section>

            <div class="line_3"></div>
        </header>
        <!-- HEADER END -->

        <!-- MAIN CONTENT -->
        <main id="content">
            <div class="inner">
                <section class="general_content">
                    <div class="main_content">
                        <div class="block_tabs_type_2">
                            <div class="tabs">
                                <ul>
                                    <li class="icon_0"><a class="mylink" href="<?= $lang['SERVICES_LINK_PROSESS_DRIVEN'] ?>"><span><?= $lang['SERVICES_BPM'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_12"><a class="current" href="<?= $lang['SERVICES_LINK_CYBERSECURITY'] ?>"><span><?= $lang['SERVICES_CYBERSECURITY'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_13"><a class="mylink" href="<?= $lang['SERVICES_LINK_RISK_MANAGEMENT'] ?>"><span><?= $lang['SERVICES_RISK_MANAGEMENT'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_1"><a class="mylink" href="<?= $lang['SERVICES_LINK_OPTIMALIZATION'] ?>"><span><?= $lang['SERVICES_OPTIMALIZATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_2"><a class="mylink" href="<?= $lang['SERVICES_LINK_BUSINESS_ARCHITECTURE'] ?>"><span><?= $lang['SERVICES_ARCHITECTURE'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_3"><a class="mylink" href="<?= $lang['SERVICES_LINK_PROCESS_IMPLEMENATION'] ?>"><span><?= $lang['SERVICES_PROCESS_IMPLEMENTATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_4"><a class="mylink" href="<?= $lang['SERVICES_LINK_CERTIFITCATION'] ?>"><span><?= $lang['SERVICES_CERTIFICATION'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_5"><a class="mylink" href="<?= $lang['SERVICES_LINK_REFFERENCE_MOEDELS'] ?>"><span><?= $lang['SERVICES_REFERENCE_MODELS'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_10"><a class="mylink" href="<?= $lang['SERVICES_LINK_GDPR'] ?>"><span><?= $lang['SERVICES_GDPR'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_6"><a class="mylink" href="<?= $lang['SERVICES_LINK_WORKSHOP'] ?>"><span><?= $lang['SERVICES_WORKSHOP'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_7"><a class="mylink" href="<?= $lang['SERVICES_LINK_TECHNICAL_SUPPORT'] ?>"><span><?= $lang['SERVICES_SUPPORT'] ?></span><b class="shadow"></b></a></li>
                                    <li class="icon_8"><a class="mylink" href="<?= $lang['SERVICES_LINK_DEVELOPMENT'] ?>"><span><?= $lang['SERVICES_DEVELOPMENT'] ?></span><b class="shadow"></b></a></li>
                                 </ul>
                            </div>

                            <div class="tab_content">
                                <h2 class="heading_w_icon"><?= $lang['SERVICES_CYBERSECURITY'] ?></h2>
                                <div class="line_1" style="margin-bottom:31px;"></div>
                                <?= $lang['SERVICES_CYBERSECURITY_TEXT'] ?>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        <!-- END MAIN CONTENT -->

        <!-- FOOTER -->
        <?php include_once 'php/footer.php'; ?>
        <!-- END FOOTER -->
    </div>

    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){
            w[l]=w[l]||[];
            w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
            var f=d.getElementsByTagName(s)[0], j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
            j.async=true; j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
            f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-PN6CTN');
    </script>
</body>
</html>
