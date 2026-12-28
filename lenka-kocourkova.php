<?php
$host = $_SERVER['HTTP_HOST']; 
$langVar = $_GET['lang'];
$employee = "lenka-kocourkova";

	
	if($host == "idsa.cz"  || $host == "www.idsa.cz"){
		if (isset($langVar)) {
			if ($langVar == "cs") { /*Redirect from http://www.idsa.cz/cs/vilem-umlauf*/
				header('Location: http://www.idsa.cz/cs/people#'.$employee);
				die;
			}
			if ($langVar == "en") { /*Redirect from http://www.idsa.cz/en/vilem-umlauf*/
				header('Location: http://www.idsa.cz/en/people#'.$employee);
				die;
		    }
			if ($langVar != "cs") { /* Redirect from http://idsa.cz/vilem-umlauf*/
				header('Location: http://www.idsa.cz/cs/people#'.$employee);
				die;
			}
		}
	}
	
	/* Redirect from http://idsa.eu/vilem-umlauf*/
	if($host == "idsa.eu" || $host == "www.idsa.eu"){
				header('Location: http://www.idsa.eu/en/people#'.$employee);	
			    die;				
	}

?>