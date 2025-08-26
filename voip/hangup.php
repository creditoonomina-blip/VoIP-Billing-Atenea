<?php

ini_set("display_errors",false);
$wrets = "";

if(!isset($_REQUEST['colgar'])) {
	die("No");
}

$chan = trim($_REQUEST['colgar']);

$socket = fsockopen("127.0.0.1","5038", $errno, $errstr, 10);
fputs($socket, "Action: Login\r\n");
fputs($socket, "UserName: atenea\r\n");
fputs($socket, "Secret: aTEneas0luti.n\r\n\r\n");

fputs($socket, "Action: Hangup\r\n");
fputs($socket, "channel: $chan\r\n\r\n");
fputs($socket, "Action: Logoff\r\n\r\n");
while (!feof($socket)) {
$wrets .= fread($socket, 8192);
}
fclose($socket);

//echo $wrets;
echo "ok";

?>

