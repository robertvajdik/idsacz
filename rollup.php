<!DOCTYPE html>
<html>
<head>
<title>Roll Up</title>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-52593800-1"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'UA-52593800-1');
	</script>

	<!-- Global site tag (gtag.js) - Google Ads: 969277407 -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=AW-969277407"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'AW-969277407');
</script>


<?php	

if(isset($_GET['lang'])) {
    if($_GET['lang']=="cs")
	{
		echo "<script> location.href='https://www.idsa.cz/cs/index.php'; </script>";
        exit;
	}	
    else	
	{
		echo "<script> location.href='https://www.idsa.cz/en/index.php'; </script>";
        exit;
	}
}
?>
	
</head>
<body>


</body>
</html>