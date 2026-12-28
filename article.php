<?php
// One news article: /cs/article?id=19-title. The list of articles is news.php.
include 'adm/configNews.php';
include_once 'php/common.php';

$language = $lang['HTML_LANG'] ?? 'cs';
$requested = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$stmt = $conn->prepare('SELECT * FROM news WHERE id = ?');
$id = (int)$requested;
$stmt->bind_param('i', $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$urls = $article ? news_urls($article) : [];

if (!$urls) {
    $article = null;
    http_response_code(404);
    seo_article([
        'title' => $language === 'en' ? 'Article not found | IDS Advisory' : 'Článek nenalezen | IDS Advisory',
        'description' => '',
        'hidden' => true,
    ]);
} else {
    // The article is not translated, or its title has changed since the link was made
    $written = isset($urls[$language]) ? $language : array_key_first($urls);
    if ($written !== $language || $requested !== news_slug($article, $written)) {
        header('Location: ' . news_link($article, $written), true, $written === $language ? 301 : 302);
        exit;
    }
    $title = $article['message_title' . NEWS_COLUMNS[$language]];
    seo_article([
        'title' => mb_strlen($title) <= 45 ? "$title | IDS Advisory" : $title,
        'description' => news_summary($article, $language, 160),
        'hidden' => false,
        'lang' => $language,
        'urls' => $urls,
        'image' => news_image($article),
    ]);
    $text = trim((string)$article['message_long' . NEWS_COLUMNS[$language]]) ?: news_summary($article, $language);
    $link = trim((string)$article['html_link' . NEWS_COLUMNS[$language]]);
}

$other = $language === 'en' ? 'cs' : 'en';
$otherLanguage = isset($urls[$other]) ? news_link($article, $other) : $lang['MENU_LINK_HOMEPAGE_EN'];
$newsPage = seo_is_live() ? seo_url('news', $language) : "/news.php?lang=$language";
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

 
<head>
    <title><?php echo seo_title($lang['TITLE_HOME']); ?></title>
    <!-- HEAD BEGIN -->
    <?php
      include_once 'php/head.php';
    ?>
    <?php if ($article) echo news_schema($article, $language); ?>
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
                            	
								<li><a href="<?php echo htmlspecialchars($otherLanguage); ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a>
                                </li>
							
							
							</ul>
                        </nav>

                        <div class="clearboth"></div>

                    </div>
                </section>
				
				<section class="section_title">
					<div class="inner">
						<div class="block_title"><p class="band_title"><?php echo $lang['NEWS_TITLE']; ?></p></div>
						
						<div class="block_breadcrumbs">
							<p><a href="<?php echo $lang['MENU_LINK_HOME']; ?>"><?php echo $lang['TOPBAR_HOME']; ?></a> / <a href="<?php echo $newsPage; ?>"><?php echo $lang['NEWS_TITLE']; ?></a></p>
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
				<div class="general_content news_article">
				<?php if ($article): ?>
					<h1><?php echo htmlspecialchars($title); ?></h1>
					<p class="news_date"><time datetime="<?php echo htmlspecialchars($article['date']); ?>"><?php echo date($language === 'en' ? 'j F Y' : 'j. n. Y', strtotime($article['date'])); ?></time></p>
					<?php if ($article['image_path']): ?>
						<img src="<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($title); ?>">
					<?php endif; ?>
					<p><?php echo nl2br(htmlspecialchars($text)); ?></p>
					<?php if (preg_match('~^https?://~i', $link) && !str_contains($link, '/news#')): ?>
						<p><a href="<?php echo htmlspecialchars($link); ?>" target="_blank" rel="noopener"><?php echo $language === 'en' ? 'More information' : 'Další informace'; ?></a></p>
					<?php endif; ?>
				<?php else: ?>
					<h1><?php echo $language === 'en' ? 'Article not found' : 'Článek nenalezen'; ?></h1>
					<p><?php echo $language === 'en' ? 'It may have been removed. The other articles are in the news.' : 'Možná byl odstraněn. Ostatní články najdete v novinkách.'; ?></p>
				<?php endif; ?>
					<p class="news_back"><a href="<?php echo $newsPage; ?>"><?php echo $language === 'en' ? 'All news' : 'Všechny novinky'; ?></a></p>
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