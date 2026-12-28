<?php

$langSuffix = '_CZ';
if (strpos($_SERVER['REQUEST_URI'], '/en/') !== false) {
    $langSuffix = '_EN';
} 

// Database Connection
include 'adm/configNews.php';
include_once 'php/common.php';
$langSuffix = ($lang['HTML_LANG'] ?? 'cs') === 'en' ? '_EN' : '_CZ'; // the language chosen in common.php

			// Fetch all news
			$stmtAll = $conn->prepare("SELECT * FROM news ORDER BY date DESC");
            $stmtAll->execute();
            $resultAll = $stmtAll->get_result();

			$news= [];
            while ($row = $resultAll->fetch_assoc()) {
                $news[] = $row;
            }
			
			// Fetch the last two news articles
			$stmt = $conn->prepare("SELECT * FROM news ORDER BY date DESC LIMIT 2");
            $stmt->execute();
            $result = $stmt->get_result();

            $newsArticles = [];
            while ($row = $result->fetch_assoc()) {
                $newsArticles[] = $row;
            }

            // Check if we have at least one article
            if (count($newsArticles) > 0):
                $firstNews = $newsArticles[0];
                $dateObj = new DateTime($firstNews['date']);
                $formattedDate1 = $dateObj->format('Y-m-d');
			
			endif;
			 // Second news article (if exists)
            if (count($newsArticles) > 1):
                $secondNews = $newsArticles[1];
                $dateObj2 = new DateTime($secondNews['date']);
                $formattedDate2 = $dateObj2->format('Y-m-d');
			endif;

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
	 <link rel="stylesheet" href="layout/style.css" type="text/css">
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

                        <nav class="main_menu">
                            <ul>
                                <li class="current_page_item"><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['MENU_HOME']; ?><span class="subtext"><?php echo $lang['MENU_SUB_HOME']; ?></span></a>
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
<!--
                                <li><a href="<?php echo $lang['MENU_LINK_FAQ']; ?>"><?php echo $lang['MENU_FAQ']; ?><span class="subtext"><?php echo $lang['MENU_SUB_FAQ']; ?></span></a>
                                </li>
-->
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
						<div class="block_title"><h1><?php echo $lang['NEWS_TITLE']; ?></h1></div>
						
						<div class="block_breadcrumbs">
							<p><a href="index.html"><?php echo $lang['TOPBAR_HOME']; ?></a> / <span><?php echo $lang['TOPBAR_ACTUAL']; ?></span></p>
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
					</div>
					 
					<div class="block_my_type">
					<!--<h2 class="heading_w_icon"><?php echo $lang['NEWS_TITLE']; ?></h2>-->
					
					<ul class="list_1">		
							<li style="margin-left: 13px;"><a href="<?php echo htmlspecialchars(news_link($firstNews, $langSuffix === '_EN' ? 'en' : 'cs'))?>"><?php echo htmlspecialchars($firstNews['message_title' . $langSuffix] . " [". $formattedDate1 ."]"); ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo htmlspecialchars(news_link($secondNews, $langSuffix === '_EN' ? 'en' : 'cs'))?>"><?php echo htmlspecialchars($secondNews['message_title' . $langSuffix]. " [". $formattedDate2 ."]"); ?></a></li>							
					</ul>
					<div style="margin:0px 0px 31px;" class="line_1"></div>
				    
					<a name="<?php echo $lang['NEWS_ARCHIVE_SHORTCUT']; ?>"></a><h2 class="heading_w_icon"><?php echo $lang['NEWS_ARCHIV']; ?></h2>
					<ul class="list_1"> 
						
							<?php		
							for ($i = 2; $i < count($news); $i++) {
								$dateObj = new DateTime($news[$i]['date']);
								$formattedDate = $dateObj->format('m/Y');
								$title = htmlspecialchars($news[$i]['message_title' . $langSuffix] . " [" . $formattedDate . "]");
								$link = htmlspecialchars(news_link($news[$i], $langSuffix === '_EN' ? 'en' : 'cs'));
								echo "<li style='margin-left: 13px;'><a href='$link'>$title</a></li>";
							}
							?>
					
						<!--
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG28_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG28_SHORT']; ?></a></li>
						-->
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG27_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG27_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG26_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG26_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG25_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG25_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG24_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG24_SHORT']; ?></a></li>				
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG23_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG23_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG22_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG22_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG21_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG21_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG20_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG20_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG19c_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG19c_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG19b_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG19b_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG19a_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG19a_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG19_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG19_SHORT']; ?></a></li>	
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG18_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG18_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG17_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG17_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG16_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG16_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG15_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG15_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG14_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG14_SHORT']; ?></a></li>
            				<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG13_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG13_SHORT']; ?></a></li>
            				<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG12_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG12_SHORT']; ?></a></li>
            				<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG11_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG11_SHORT']; ?></a></li>					
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG10_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG10_SHORT']; ?></a></li>                          
                    		<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG9_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG9_SHORT']; ?></a></li>                          
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG8_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG8_SHORT']; ?></a></li>                          
                    		<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG7_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG7_SHORT']; ?></a></li>                          
                    		<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG6_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG6_SHORT']; ?></a></li>
                    	      <!--sem pridat dalsi-->                  
						 
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG1_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG1_SHORT']; ?></a></li>
                            <li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG2_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG2_SHORT']; ?></a></li>
							<li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG5_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG5_SHORT']; ?></a></li>
                            <li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG3_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG3_SHORT']; ?></a></li>
                            <li style="margin-left: 13px;"><a href="<?php echo $lang['NEWS_MSG4_SHORT_LINK']; ?>"><?php echo $lang['NEWS_MSG4_SHORT']; ?></a></li>
                         
					</ul>
				    
					
					<div style="margin:0px 0px 31px;" class="line_1"></div>
					
					<a name="news-charita">&nbsp; </a>	
                    
			
					<div class="block_my_type">

					<?php
						for ($i = 0; $i < count($news); $i++) {
							$shortcut = $news[$i]['shortcut'];
							$dateObj = new DateTime($news[$i]['date']);
							$month = $dateObj->format('m');
							$year = $dateObj->format('Y');
							
							$title = htmlspecialchars($news[$i]['message_title' . $langSuffix]);
							$message = htmlspecialchars(news_summary($news[$i], $langSuffix === '_EN' ? 'en' : 'cs'));
							$link = htmlspecialchars(news_link($news[$i], $langSuffix === '_EN' ? 'en' : 'cs'));
							$readMore = $lang['TITLE_NEWSMORE'];
							$image = $news[$i]['image_path'];
							?>

							<a name="<?= $shortcut ?>"></a>
							<article class='no_f_pic'>
								<div class='info'>
									<a href="<?= $link ?>" class='date'><span><?= $month ?></br><?= $year ?></span></a>
									<div class='clearboth'></div>
								</div>

								<div class='content'>
									<h4><a href="<?= $link ?>"><?= $title ?></a></h4>
									<div class='line_2' style='margin:1px 0px 6px;'></div>
									<p><?= $message ?></p>

									<?php if (!empty($image)): ?>
												<div class="block_gallery c_3">
													<div class="item web">
														<div class="image"><img src="<?= $image ?>" alt="<?=$title?>"></div>
															<div class="info">
																<div class="icons">
																	<ul>
																		<li>
																			<p>&nbsp;</p>
																		</li>
																		<li><a href="<?= $image ?>" data-rel="prettyPhoto" class="icon_zoom" title="<?=$title?>"><?=$title?></a></li>
																	</ul>
																</div>
																<h6>Zoom</h6>
														</div>
													</div>
												</div>
									<?php endif; ?>
									<div class='clearboth'></div>
																		
									<?php if ($link): ?>
										<a href="<?= $link ?>" class='read_more'><?= $readMore ?></a>&nbsp;
									<?php endif; ?>
								</div>
							</article>

						<?php
						}
						?>


						<!--NIS2 2024 -->
							<a name="<?php echo $lang['NEWS_MSG27_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG27_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG27_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG27_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG27_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG27_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG27_LINK']; ?>"><?php echo $lang['NEWS_MSG27_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--ARIS Leader! -->
							<a name="<?php echo $lang['NEWS_MSG26_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG26_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG26_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG26_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG26_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG26_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG26_LINK']; ?>"><?php echo $lang['NEWS_MSG26_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
					
							<!--IUG Conference 2024 -->
							<a name="<?php echo $lang['NEWS_MSG25_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG25_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG25_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG25_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG25_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG25_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG25_LINK']; ?>"><?php echo $lang['NEWS_MSG25_TEXT1']; ?></a></p>
									<a href="<?php echo $lang['NEWS_MSG25_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>&nbsp;<?php echo $lang['TITLE_MSG25_EXTEND']; ?>
							
								</div>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--AI, ARIS and... Beatles?! -->
							<a name="<?php echo $lang['NEWS_MSG24_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG24_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG24_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG24_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG24_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG24_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG24_LINK']; ?>"><?php echo $lang['NEWS_MSG24_TEXT1']; ?></a></p>
									<a href="<?php echo $lang['NEWS_MSG24_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
							
								</div>
		
								<div class="clearboth"></div>
							</article>
							
		
							<a name="<?php echo $lang['NEWS_MSG23_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG23_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG23_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG23_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG23_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG23_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG23_LINK']; ?>"><?php echo $lang['NEWS_MSG23_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
		
							<a name="<?php echo $lang['NEWS_MSG22_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG22_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG22_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG22_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG22_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG22_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG22_LINK']; ?>"><?php echo $lang['NEWS_MSG22_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--Extended variant management in ARIS 10 SR20 -->
							<a name="<?php echo $lang['NEWS_MSG21_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG21_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG21_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG21_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG21_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG21_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG21_LINK']; ?>"><?php echo $lang['NEWS_MSG21_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--New integration with Microsoft Teams in ARIS -->
							<a name="<?php echo $lang['NEWS_MSG20_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG20_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG20_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG20_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG20_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG20_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG20_LINK']; ?>"><?php echo $lang['NEWS_MSG20_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>


							<!--New AI-enabled translation service of your ARIS content -->
							<a name="<?php echo $lang['NEWS_MSG19c_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG19c_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG19c_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG19c_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG19c_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG19c_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG19c_LINK']; ?>"><?php echo $lang['NEWS_MSG19c_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>


							<!--ARIS Elements became ARIS Basic -->
							<a name="<?php echo $lang['NEWS_MSG19b_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG19b_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG19b_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG19b_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG19b_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG19b_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG19b_LINK']; ?>"><?php echo $lang['NEWS_MSG19b_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>

							
							<!--Zoty App dev is being taken over by the company Zoty Ltd -->
							<a name="<?php echo $lang['NEWS_MSG19a_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG19a_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG19a_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG19a_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG19a_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG19a_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG19a_LINK']; ?>"><?php echo $lang['NEWS_MSG19a_TEXT1']; ?></a></p>
									
								</div>
		
								<div class="clearboth"></div>
							</article>

							<!--ARIS elements -->
							<a name="<?php echo $lang['NEWS_MSG19_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG19_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG19_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG19_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG19_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG19_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG19_LINK']; ?>"><?php echo $lang['NEWS_MSG19_TEXT1']; ?></a></p>
									
								<a href="<?php echo $lang['NEWS_MSG19_LINK2']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>	
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							
							<!--50 years -->
							<a name="<?php echo $lang['NEWS_MSG18_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG18_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG18_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG18_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG18_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG18_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG18_LINK']; ?>"><?php echo $lang['NEWS_MSG18_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
							<!--gdproneyearafter -->
							<a name="<?php echo $lang['NEWS_MSG17_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG17_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG17_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG17_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG17_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG17_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG17_LINK']; ?>"><?php echo $lang['NEWS_MSG17_TEXT1']; ?></a></p>
											<a href="<?php echo $lang['NEWS_MSG17_LINK2']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
							
								</div>
								<div class="clearboth"></div>
							</article>
							
							
							
							<!--zpotyrisks -->
							<a name="<?php echo $lang['NEWS_MSG16_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG16_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG16_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG16_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG16_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG16_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG16_LINK']; ?>"><?php echo $lang['NEWS_MSG16_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
					
					
							<!--GDPR book-->
							<a name="<?php echo $lang['NEWS_MSG15_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG15_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG15_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG15_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG15_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG15_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG15_LINK']; ?>"><?php echo $lang['NEWS_MSG15_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
							<!--A new partnership with Netia-->
							<a name="<?php echo $lang['NEWS_MSG14_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG14_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG14_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG14_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG14_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG14_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG14_LINK']; ?>"><?php echo $lang['NEWS_MSG14_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
							<!--GDPR worskhop with OHK-->
							<a name="<?php echo $lang['NEWS_MSG13_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG13_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG13_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG13_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG13_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG13_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG13_LINK']; ?>"><?php echo $lang['NEWS_MSG13_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
							<!--New Risk Management software-->
							<a name="<?php echo $lang['NEWS_MSG12_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG12_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG12_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG12_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG12_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG12_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG12_LINK']; ?>"><?php echo $lang['NEWS_MSG12_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
	
							<!--IDSA is changing-->
							<a name="<?php echo $lang['NEWS_MSG11_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG11_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG11_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG11_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG11_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG11_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG11_LINK']; ?>"><?php echo $lang['NEWS_MSG11_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
					
	
							<!--GDPR-->
							<a name="<?php echo $lang['NEWS_MSG10_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG10_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG10_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG10_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG10_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG10_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG10_LINK']; ?>"><?php echo $lang['NEWS_MSG10_TEXT1']; ?></a></p>
									
									<a href="<?php echo $lang['NEWS_MSG10_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
								</div>
		
								<div class="clearboth"></div>
							</article>
	
							<!--Technology Agency of the Czech Republic decided to support-->
							<a name="<?php echo $lang['NEWS_MSG9_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG9_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG9_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG9_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG9_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG9_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG9_LINK']; ?>"><?php echo $lang['NEWS_MSG9_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--czech-stability-award'-->
							<a name="<?php echo $lang['NEWS_MSG8_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG8_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG8_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG8_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG8_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG8_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG8_LINK']; ?>"><?php echo $lang['NEWS_MSG8_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
														
							<!--SDK training-->
							<a name="<?php echo $lang['NEWS_MSG7_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG7_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG7_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG7_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG7_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG7_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG7_LINK']; ?>"><?php echo $lang['NEWS_MSG7_TEXT1']; ?></a></p>
									
									<a href="<?php echo $lang['NEWS_MSG7_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
								</div>
		
								<div class="clearboth"></div>
							</article>
										
							<!--partnership greek-->
							<a name="<?php echo $lang['NEWS_MSG6_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG6_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG6_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG6_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG6_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG6_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG6_LINK']; ?>"><?php echo $lang['NEWS_MSG6_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--charita-->
							<a name="<?php echo $lang['NEWS_MSG1_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG1_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG1_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG1_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG1_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG1_TEXT_1']; ?><a href="<?php echo $lang['NEWS_MSG1_LINK']; ?>"><?php echo $lang['NEWS_MSG1_TEXT_2']; ?></a></p>
									
									<a href="<?php echo $lang['NEWS_MSG1_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							
							<!--jic-->
							<a name="<?php echo $lang['NEWS_MSG2_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG2_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG2_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG2_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG2_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG2_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG2_LINK']; ?>"><?php echo $lang['NEWS_MSG2_TEXT1']; ?></a></p>
									
									<a href="<?php echo $lang['NEWS_MSG2_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--partnership turkey-->
							<a name="<?php echo $lang['NEWS_MSG5_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG5_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG5_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG5_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG5_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG5_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG5_LINK']; ?>"><?php echo $lang['NEWS_MSG5_TEXT1']; ?></a></p>
									
								
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							
							<!--datalink-->
							<a name="<?php echo $lang['NEWS_MSG3_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG3_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG3_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG3_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG3_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG3_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG3_LINK']; ?>"><?php echo $lang['NEWS_MSG3_TEXT1']; ?></a></p>
									
									<a href="<?php echo $lang['NEWS_MSG3_LINK']; ?>" target="_blank" class="read_more"><?php echo $lang['TITLE_NEWSMORE']; ?></a>
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<!--tiskova-zprava-->
							<a name="<?php echo $lang['NEWS_MSG4_SHORTCUT']; ?>"></a>
							<article class="no_f_pic">
								<div class="info">
									<a href="<?php echo $lang['NEWS_MSG4_LINK']; ?>" class="date"><span><?php echo $lang['NEWS_MSG4_MOUNTH']; ?></span><?php echo $lang['NEWS_MSG4_YEAR']; ?></a>
									<div class="clearboth"></div>
								</div>
								
								<div class="content">
								  <h4><?php echo $lang['NEWS_MSG4_TITLE']; ?></h4>
									<div class="line_2" style="margin:1px 0px 6px;"></div>
									<p><?php echo $lang['NEWS_MSG4_TEXT']; ?><a href="<?php echo $lang['NEWS_MSG4_LINK']; ?>"><?php echo $lang['NEWS_MSG4_TEXT1']; ?></a></p>
									
									
								</div>
		
								<div class="clearboth"></div>
							</article>
							
							<div class="clearboth"></div>
							<div class="line_2" style="margin:12px 0px 29px;"></div>
										
				    </div>
					

				</div>	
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