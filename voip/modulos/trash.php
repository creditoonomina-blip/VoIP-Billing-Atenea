<?php

$this->Vista("null");

#============================================================
# 			Eliminamos las llamadas de la cabina
#============================================================

if( isset($_GET['trash']) ) {

	$sip = $_GET['sip'];
	$sql = "DELETE FROM `cdr_cabina` WHERE estado = 0 AND cuenta_sip = '". $sip ."'";
	$del = $this->execMysql($sql);
	$res = array('res' => $del, );
	echo json_encode($res);
}

?>