<?php
	
$this->vista("null");

$desde = $_GET['desde'];
$hasta = $_GET['hasta'];
$tipo = $this->sessionGet("id_grupo");

if( isset($_GET['admin']) ) {

	$sql = "SELECT SUM(precio_admin) as precio, SUM(costo_admin) as costo, SUM(utilidad_admin) as utilidad FROM `cdr_clickbilling` WHERE id_reseller = ". $_GET['id'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";

} else if( isset($_GET['reseller']) ) {

	$sql = "SELECT SUM(precio_reseller) as precio, SUM(costo_reseller) as costo, SUM(utilidad_reseller) as utilidad FROM `cdr_clickbilling` WHERE id_reseller = ". $_GET['id'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";

} else {

	$sql = "SELECT SUM(precio_cliente) as precio, SUM(costo_cliente) as costo, SUM(util_cliente) as utilidad FROM `cdr_clickbilling` WHERE id_user = ". $_GET['id'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";

}

	$datos = $this->getData($sql, true)[0];
	$res = array('precio' => number_format($datos['precio'],2) , 'costo' => number_format($datos['costo'],2), 'utilidad' => number_format($datos['utilidad'],2), 'tipo' => $tipo );
	echo json_encode($res);
?>