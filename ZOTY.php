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

            <?php $menuPage = 'PRODUCTS'; include 'php/menu.php'; ?>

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

  <?php include 'php/gtm.php'; ?>
</body>

</html>