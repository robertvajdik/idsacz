<?php
include_once 'php/common.php';
$language = ($lang['HTML_LANG'] ?? 'cs') === 'en' ? 'en' : 'cs';
$other = $language === 'en' ? 'cs' : 'en';
$otherLanguage = seo_is_live() ? seo_url('carrier', $other) : SITE_PATH . "/carrier.php?lang=$other";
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
                        <?php $menuPage = 'PEOPLE'; include 'php/menu.php'; ?>

						<div class="clearboth"></div>
					</div>
				</section>

				<section class="section_title">
					<div class="inner">
						<div class="block_title"><h1><?php echo $lang['MENU_CARRIER']; ?></h1></div>

						<div class="block_breadcrumbs">
							<p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $lang['MENU_LINK_PEOPLE']; ?>"><?php echo $lang['TOPBAR_PEOPLE']; ?></a> / <span><?php echo $lang['MENU_CARRIER']; ?></span></p>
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

						<h2 class="heading_w_icon"><?php echo $lang['CARRIER_TITLE']; ?></h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
						<?php echo $lang['CARRIER_TEXT']; ?>

						<p><?php echo $lang['CARRIER_CONTACT']; ?> <?php echo email_html(CAREER_EMAIL); ?></p>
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

	<?php include 'php/gtm.php'; ?>
</body>
</html>
