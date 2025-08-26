<?php
$this->Vista("null");

$cid = $_GET['id'];
$qry = "SELECT user,host,secret,codecs,modo,calllimit,usuario FROM cuentas WHERE id='$cid';";

$res = $this->getData($qry,1);

echo json_encode($res);

?>
