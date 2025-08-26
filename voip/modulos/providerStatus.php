<?php
/* 
* 		Veflat, C.A
*
* Modulo: Usuarios
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

$this->Vista("null");
$peer = base64_decode($_GET["providerStatus"]);
$output = shell_exec("sudo /usr/sbin/asterisk -rx \"sip show peer $peer\" | grep Status");
echo $output;
	$spl = explode(":",$output);
	$index=trim(str_replace(array(" ","\t"),"", $spl[0]));
	$spl[1]=trim($spl[1]);	

	if($index=="Status")
		die("$peer:".trim($spl[1]));
	else 
		die("$peer: NOT FOUND");

?>