<?php
include_once 'php/common.php';
require_once 'php/people.php';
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
						<div class="block_title"> <h1><?php echo $lang['TOPBAR_PEOPLE']; ?></h1></div>
						
                        <div class="block_breadcrumbs">
                            <p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_PEOPLE']; ?></span></p>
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
						
						<div id="offsetForMobile">
							<div class="block_testimonials_1">
								<?php echo $lang['PEOPLE_GENERAL']; ?>
							<p>&nbsp;</p>
							</div>
						</div>
						
					<h2 class="heading_w_icon"><?php echo $lang['TOPBAR_PEOPLE']; ?></h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
<?php
foreach (people_visible() as $person) {
    echo person_html($person, $lang['HTML_LANG'] ?? 'cs');
}
?>

			<!--
			<div class="line_2" style="margin:12px 0px 29px;"></div>
			<br>	
			
				<h2 class="heading_w_icon">Kariéra - Nabídka pracovních míst</h2>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
						
		
							<p>V současné době nehledáme žádné kandidáty na volné pozice.</p> 
            
           	<p> Chcete se stát součástí IDS týmu?</p>
            <p>Hledáme talentované profesionály na pozici procesního konzultanta.</p>
            <p>Stanete se naším kolegou právě Vy?</p>
	          <p>Musíte být samostatní, schopní významně přispívat k práci týmu, udržet krok se změnami a současně poskytovat našim klientům vynikající služby.</p>
            <p>Zašlete nám svůj profesní životopis na
               <span id="e34311139">[javascript protected email address]</span><script type="text/javascript">/*<![CDATA[*/eval("var a=\"EMOvrK@ox2GeWjJqflZ-Pd_bUHmhgD1tyz4s.FApI+SBcTQkCN6X50a3iw8nVRYu7L9\";var b=a.split(\"\").sort().join(\"\");var c=\"X+8NT8+jNcn+OB9\";var d=\"\";for(var e=0;e<c.length;e++)d+=b.charAt(a.indexOf(c.charAt(e)));document.getElementById(\"e34311139\").innerHTML=\"<a href=\\\"mailto:\"+d+\"\\\">\"+d+\"</a>\"")/*]]>*/</script>
            <div class="line_2" style="margin:12px 0px 29px;"></div>
				 -->		 	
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