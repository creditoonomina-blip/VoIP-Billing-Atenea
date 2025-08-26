<?php
error_reporting(E_ALL);
echo "<pre>";

$url="http://bolivarcucuta.com/";

// FIND THE DESIRED DIV
$htm = file_get_contents($url);
$str = '<div id="bsftv">';
$arr = explode($str, $htm);
$arr = explode('</div', $arr[1]);

// RECONSTRUCT THE DIV WITH HTML TAGS
$new = $str . $arr[0] . '</div>';

echo htmlentities($new);
echo "<pre>";
echo "COMPRA DE BOLIVAR CUCUTA: " . $arr[0];

?>