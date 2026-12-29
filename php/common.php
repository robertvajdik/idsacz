<?php
session_start();
header('Cache-control: private'); // IE 6 FIX

if(isSet($_GET['lang']))
{
$lang = $_GET['lang'];

// register the session and set the cookie
$_SESSION['lang'] = $lang;

setcookie("lang", $lang, time() + (3600 * 24 * 30));
}
else if(isSet($_SESSION['lang']))
{
$lang = $_SESSION['lang'];
}
else if(isSet($_COOKIE['lang']))
{
$lang = $_COOKIE['lang'];
}
else
{
$lang = 'cs';
}

switch ($lang) {
  case 'cs':
  $lang_file = 'lang.cs.php';
  break;

  case 'en':
  $lang_file = 'lang.en.php';
  break;

  case 'de':
  $lang_file = 'lang.de.php';
  break;

  case 'es':
  $lang_file = 'lang.es.php';
  break;

  default:
  $lang_file = 'lang.cs.php';

}

include_once 'languages/'.$lang_file;
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/contact.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/career.php';

career_guard();

if (!SHORT_URLS) {
    ob_start('site_links'); // the test website: links must not lead to www.idsa.cz
}
?>