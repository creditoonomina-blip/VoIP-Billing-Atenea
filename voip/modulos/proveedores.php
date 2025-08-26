<?php
/* 
* 		SomosClick S.A.S
*
* Modulo: Proveedores
* Autor: Gianfranco Giordano
* 
*
*/
$this->no = false;
$this->edit = false;
$this->nombreModulo = "Proveedores";

$reload = false;

if( $this->logeado(true) ) {

#==========================================================================================
#					Buscamos las tarifas de compra para los proveedores
#==========================================================================================

	$sql = "SELECT id as clave, nombre FROM `grupos_tarifa` where modo = 2 and iduser = 1";
	$tarifa_compra = $this->getData($sql, true);
	$this->tarifaCom = "";

	$sql = "UPDATE proveedores SET asr = CONCAT(FORMAT((( llamadas_conectadas / llamadas_totales ) * 100),0),\"%\"), acd = CONCAT(FORMAT(( billsec / llamadas_conectadas ),0),\"s\")";
	$this->execMysql($sql);

	for ($i=0; $i < count($tarifa_compra); $i++) {
		
		$this->tarifaCom .= "<option value=\"". $tarifa_compra[$i]['clave'] ."\">". $tarifa_compra[$i]['nombre'] ."</option>";
	}	

}

?>