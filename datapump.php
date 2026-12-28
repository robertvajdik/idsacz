<html>
<head>
  <title>Get Latest XML</title>
   <meta name="author" content="Ing. Robert Vajdík">
  <meta charset="utf-8">
</head>
<body>

<p>Get Latest XML </p>

<?php

$pathFile = null;
$timestamp = null;

infoPHP();
$pathDIR = getcwd() . "/moneys3/";
echo "Cesta k XML: " . $pathDIR . "<br />";

$XMLfile = getLatestXMLfromDIR($pathDIR);	
readXML($pathDIR . $XMLfile);
	
function infoPHP(){
	// prints e.g. 'Current PHP version: 4.1.1'
	echo 'Current PHP version: ' . phpversion();
	// prints e.g. '2.0' or nothing if the extension isn't enabled
	echo phpversion('tidy') . "<br />";
}

function getLatestXMLfromDIR($pathDIR){
	
	$files = scandir($pathDIR, SCANDIR_SORT_DESCENDING);
	$newest_file = $files[0];

	//echo "Latest File: " . $newest_file . "<br />";
	return $newest_file;

}

function readXML($xmlstr){
	$reader = new XMLReader();

	echo 'XML Path + File: '. $xmlstr . "<br />";

$xml = file_get_contents($xmlstr);
$sxml = simplexml_load_string($xml);

$i = 0;
$j = 0;

echo "<table><tr><th>No</th> <th>Doklad/Inovice ID</th><th>Činnost/ID</th><th>Popis/Inovice</th><th>Celkem/Amount CZK</th><th>ObchNazev/Sale</th><th>Vystaveno/Due Date</th></tr>";
		
foreach($sxml->children() as $item) {
        // echo  $i++ ." " .$item .  "<br />"; // 3 childy	  
		foreach($item->children() as $item) {  
			  echo "<tr>";  
			  echo "<td>" .$j++ ."</td>".
				   "<td>" .$item->Doklad ."</td>". 
				   "<td>" .$item->SeznamPolozek->Polozka->Cinnost."</td>". 
				   "<td>" .$item->Popis  ."</td>".
				  
				   "<td>10000 </td>".  /*.$item->Celkem .*/
				   "<td>" .$item->DodOdb->ObchNazev  ."</td>".
				   "<td>" .$item->Vystaveno ."</td>";
			 echo "</tr>";
		}	
}
 echo "</table>";
//print_r($sxml);
}
?>

</body>