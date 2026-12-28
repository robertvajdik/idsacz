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

  <!-- Produkty -->

  <div class="wrapper sticky_footer">
    <!-- HEADER BEGIN -->
    <header>
      <div id="header">
        <section class="section_top">
          <div class="inner">
            <div id="logo" style="padding-top: 0px;">

              <a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><img id="logoPicture" src="images/logo.svg" alt="IDS Advisory" title="IDS Advisory"></a>
            </div>

            <nav class="main_menu">
              <ul>
                <li><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a>
                </li>

                <li><a href="<?php echo $lang['MENU_LINK_SERVICES']; ?>"><?php echo $lang['MENU_SERVICES']; ?><span class="subtext"><?php echo $lang['MENU_SUB_SERVICES']; ?></span></a>
                </li>
                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><?php echo $lang['MENU_PRODUCTS']; ?><span class="subtext"><?php echo $lang['MENU_SUB_PRODUCTS']; ?></span></a>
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

                <li><a href="<?php echo $lang['MENU_LINK_CONTACTS']; ?>"><?php echo $lang['MENU_ABOUT_US']; ?><span class="subtext"><?php echo $lang['MENU_SUB_ABOUT_US']; ?></span></a></li>

                <li><a href="<?php echo $lang['MENU_LINK_HOMEPAGE_EN']; ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                </li>
              </ul>
            </nav>

            <div class="clearboth"></div>

          </div>
        </section>

        <section class="section_title">
          <div class="inner">
            <div class="block_title">
              <h1><?php echo $lang['TOPBAR_PRODUCTS']; ?></h1>
            </div>

            <div class="block_breadcrumbs">
              <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $lang['MENU_LINK_PRODUCTS']; ?>"><span><?php echo $lang['TOPBAR_PRODUCTS']; ?></span></a> / <span><?php echo $lang['TOPBAR_PRODUCTS_ZOTY']; ?></span></p>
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

            <div class="block_tabs_type_2">
              <div class="tabs">
                <ul>
                  <li class="icon_9"> <a class="mylink" href="<?php echo $lang['MENU_LINK_ARIS']; ?>"><span title="ARIS"><?php echo $lang['MENU_ARIS']; ?></span><b class="shadow"></b></a></li>
                  <!-- tab link -->
                  <li class="icon_10"><a class="current" class="mylink" href="<?php echo $lang['MENU_LINK_ZOTY']; ?>" class="current"><span title="ZOTY"><?php echo $lang['MENU_ZOTY']; ?></span><b class="shadow"></b></a></li>
                  <!-- tab link -->
                  <li class="icon_11"><a class="mylink" href="<?php echo $lang['MENU_LINK_DATALINK']; ?>"><span title="DataLink"><?php echo $lang['MENU_DATALINK']; ?></span><b class="shadow"></b></a></li>
                  <!-- tab link -->
                </ul>
              </div>

              <div class="tab_content">

                <div class="twenty last">
                  <img alt="ZOTY" src="images/pic_zoty.png" width="85%" height="85%">
                  <p>&nbsp;</p>
                </div>
                <?php echo $lang['ZOTY_TEXT']; ?>

                <div class="clearboth"></div>
              </div>
            </div>
          </div>

          <div class="clearboth"></div>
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

  <!-- Google Tag Manager -->
  <noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-PN6CTN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        '//www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-PN6CTN');
  </script>
  <!-- End Google Tag Manager -->
</body>

</html>