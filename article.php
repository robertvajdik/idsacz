<?php
// One news article: /cs/article?id=19-title. The list of articles is news.php.
include_once 'php/common.php';
$conn = site_db();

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
$newsPage = seo_is_live() ? seo_url('news', $language) : SITE_PATH . "/news.php?lang=$language";
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['HTML_LANG'] ?? 'cs'; ?>">

 
<head>
    <title><?php echo seo_title($lang['TITLE_HOME']); ?></title>
    <!-- HEAD BEGIN -->
    <?php
      include_once 'php/head.php';
    ?>
    <?php if ($article) echo schema_json(schema_article($article, $language)); ?>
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

                        <?php $menuPage = 'HOME'; include 'php/menu.php'; ?>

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
					<p class="news_date"><time datetime="<?php echo htmlspecialchars($article['date']); ?>"><?php echo date($language === 'en' ? 'j F Y' : 'j. n. Y', strtotime($article['date'])); ?></time>
						<button type="button" class="copy_link" hidden data-link="<?php echo htmlspecialchars(news_link($article, $language)); ?>" data-copied="<?php echo $language === 'en' ? 'Link copied' : 'Odkaz zkopírován'; ?>" data-failed="<?php echo $language === 'en' ? 'Copying failed' : 'Kopírování se nezdařilo'; ?>"><?php echo $language === 'en' ? 'Copy link' : 'Kopírovat odkaz'; ?></button>
						<span class="copy_link_result" role="status"></span></p>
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

	<?php if ($article): ?>
	<script>
	(function () {
		var button = document.querySelector('.copy_link'), result = document.querySelector('.copy_link_result'), timer;
		var link = new URL(button.dataset.link, location.href).href;

		// For browsers without navigator.clipboard and for pages without https
		function copyOldWay() {
			var field = document.createElement('textarea');
			field.value = link;
			field.style.cssText = 'position:fixed;top:0;opacity:0';
			document.body.appendChild(field);
			field.select();
			var copied = document.execCommand('copy');
			field.remove();
			button.focus();
			return copied ? Promise.resolve() : Promise.reject();
		}

		function show(text) {
			clearTimeout(timer);
			result.textContent = text;
			timer = setTimeout(function () { result.textContent = ''; }, 3000);
		}

		button.addEventListener('click', function () {
			(navigator.clipboard ? navigator.clipboard.writeText(link).catch(copyOldWay) : copyOldWay()).then(
				function () { show(button.dataset.copied); },
				function () { show(button.dataset.failed); }
			);
		});
		button.hidden = false; // without JavaScript it stays hidden
	})();
	</script>
	<?php endif; ?>
	<?php include 'php/gtm.php'; ?>
</body> 


</html>