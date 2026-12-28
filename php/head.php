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
	<meta name="keywords" content="<?php echo $lang['KEYWORDS_INDEX']; ?>">	
	<meta name="description" content="<?php echo $lang['DESCRIPTION_INDEX']; ?>"> 
	<meta name="google-site-verification" content="7tv9Fl7uGDHG6WZdu3twPsQGq9sFeby9JRJ7QZ9Cyjo" />
  <meta name="msvalidate.01" content="9CC95E1FCCD47D2A48204AE5CE443003" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
	
    <!--Bing-->
    <meta name="author" content="Ing. Robert Vajdík">

    <meta name="robots" content="all,follow">

    <link href="/images/favicon.ico" rel="icon" type="image/x-icon" />

    <!--[if lt IE 9]>
<script type="text/javascript" src="layout/plugins/html5.js"></script>
<![endif]-->

    <link rel="stylesheet" href="layout/style.css" type="text/css">
	
    <link href="https://fonts.googleapis.com/css?family=PT+Sans:400,400italic,700,700italic" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400italic,600,600italic,700,700italic,800,800italic" rel="stylesheet">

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

    <!-- FlexSlider start -->
    <link rel="stylesheet" href="layout/plugins/flexslider/flexslider.css" type="text/css" />
    <script type="text/javascript" src="layout/plugins/flexslider/jquery.flexslider-min.js"></script>
    <!-- FlexSlider end -->

    <!-- jQuery Form Plugin start -->
    <script type="text/javascript" src="layout/plugins/ajaxform/jquery.form.js"></script>
    <!-- jQuery Form Plugin end -->

    <!-- jQuery Sort Plugin start -->
    <script type="text/javascript" src="layout/plugins/sort/jquery.sort.min.js"></script>
    <!-- jQuery Sort Plugin end -->

    <!-- Roundabout Plugin start -->
    <script type="text/javascript" src="layout/plugins/roundabout/jquery.roundabout.min.js"></script>
    <!-- Roundabout Plugin end -->

    <!-- Nivo Slider Plugin start -->
    <link rel="stylesheet" href="layout/plugins/nivo/nivo-slider.css" type="text/css">
    <script type="text/javascript" src="layout/plugins/nivo/jquery.nivo.slider.pack.js"></script>
    <!-- Nivo Slider Plugin end -->

    <!-- OneByOne start -->
    <link rel="stylesheet" href="layout/plugins/onebyone/css/jquery.onebyone.css" type="text/css" />
    <link rel="stylesheet" href="layout/plugins/onebyone/css/animate.css" type="text/css" />
    <script type="text/javascript" src="layout/plugins/onebyone/jquery.onebyone.min.js"></script>
    <!-- OneByOne end -->

    <script type="text/javascript" src="layout/js/main.js"></script>

    <script src="layout/plugins/jsSnowfall.js?v=1" type="text/javascript"></script>
	
	<!-- Google Konversion -->
	<script type="text/javascript"
	  src="//www.googleadservices.com/pagead/conversion_async.js">
	</script>

	<!-- Google tag (gtag.js) - GA4 + Google Ads -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-HDV6SNMBWJ"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-HDV6SNMBWJ');
	  gtag('config', 'AW-969277407');
	</script>