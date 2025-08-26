<?php
/* 
* 		SomosClick S.A.S
*
* Modulo: Usuarios
* Autor: Gianfranco Giordano
* 
* 
*
*/

$this->Vista("reporteCS"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
$this->nombreModulo = "Reportes";
$this->contenido = "";
$tbl ="callshop";
if( $this->logeado(true) ) { // true para redireccionar a "?login" si no tiene sesion


//=================================================================================
//					Fechas de Busqueda
//=================================================================================

	$this->desde = "";
	$this->hasta = "";

	if(isset($_POST['desde']))
	{
		$this->desde = $_POST['desde'];
		$this->hasta = $_POST['hasta'];


	}else{

		$this->desde = date("m/d/Y", time());
		$this->hasta = date("m/d/Y", time());

	}


//=================================================================================
//							Reporte de troncales
//=================================================================================

	if( $this->isUser(4) ) {

		$sql = "SELECT CONCAT(FORMAT(SUM(precio_cliente),2),'$') as ventas, CONCAT(FORMAT(SUM(costo_cliente),2),'$') as costo, CONCAT(FORMAT(SUM(util_cliente),2),'$') as utilidad FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND id_user = " . $this->sessionGet('id');

		$this->datos = $this->getData($sql, true)[0];


		$sql ="SELECT CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\" ) as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND billsec > 10 AND id_user = " . $this->sessionGet('id') . " GROUP BY prefix ORDER BY SUM(billsec) DESC";

		$this->destino = $this->getData($sql, true);


	}


}

?>