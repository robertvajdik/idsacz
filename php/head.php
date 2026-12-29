<?php
/*
 * Security headers
 * Works only if nothing has been sent to the browser yet
 * (or if output_buffering is enabled in php.ini).
 * If headers_sent() is true here, move this block to the top of index.php
 * or set the headers in .htaccess instead.
 */
if (!headers_sent()) {
	$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
		|| (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

	if ($isHttps) {
		header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
	}
	header('Referrer-Policy: strict-origin-when-cross-origin');
	header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()');
}
?>
  <meta charset="UTF-8">
	<meta name="referrer" content="strict-origin-when-cross-origin">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
	
    <meta name="author" content="Ing. Robert Vajdík">

<?php echo seo_head($lang['DESCRIPTION_INDEX']); ?>

    <link href="/images/favicon.ico" rel="icon" type="image/x-icon" />

    <link rel="stylesheet" href="layout/style.css?v=<?php echo filemtime(__DIR__ . '/../layout/style.css'); // browsers load a changed file at once ?>" type="text/css">
	
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400italic,600,600italic,700,700italic,800,800italic&amp;display=swap" rel="stylesheet">

    <script type="text/javascript" src="layout/js/jquery.js"></script>

    <!-- PrettyPhoto start -->
    <link rel="stylesheet" href="layout/plugins/prettyphoto/css/prettyPhoto.css" type="text/css">
    <script type="text/javascript" src="layout/plugins/prettyphoto/jquery.prettyPhoto.js"></script>
    <!-- PrettyPhoto end -->

    <!-- jQuery tools start -->
    <script type="text/javascript" src="layout/plugins/tools/jquery.tools.min.js"></script>
    <!-- jQuery tools end -->

    <!-- ScrollTo start -->
    <script type="text/javascript" src="layout/plugins/scrollto/jquery.scroll.to.min.js"></script>
    <!-- ScrollTo end -->

    <!-- jQuery Sort Plugin start -->
    <script type="text/javascript" src="layout/plugins/sort/jquery.sort.min.js"></script>
    <!-- jQuery Sort Plugin end -->

    <script type="text/javascript" src="layout/js/main.js"></script>

	
	<!-- Google Konversion -->
	<script type="text/javascript"
	  src="//www.googleadservices.com/pagead/conversion_async.js">
	</script>

	<!-- Google tag (gtag.js) - GA4 + Google Ads. The IDs are set in the admin under SEO. -->
<?php echo analytics_head(); ?>