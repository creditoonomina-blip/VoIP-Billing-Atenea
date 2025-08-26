<?php  

# MODULO: GIROS 
# AUTOR: GIANFRANCO GIORDANO
# FECHA: 02/12/2018

if( $this->logeado(true) ) {

$this->Vista("giros");
if( $this->isUser(3) ) {

	$sql = "SELECT tasa_venta FROM `giros_admin` ORDER BY `giros_admin`.`id` DESC LIMIT 1";
	$tasa_cliente = $this->getData($sql, true)[0];

	$this->botonesBarra = "<button title=\"Tasa de venta\" class=\"btn btn-success\">Tasa del día: <b>". $tasa_cliente['tasa_venta'] ."</b></button>";
}

//=================================================================================
//								Fechas de Busqueda
//=================================================================================

	$this->desde = "";
	$this->hasta = "";

	if(isset($_POST['desde']))
	{
		$this->desde = $_POST['desde'];
		$this->hasta = $_POST['hasta'];

	}else{

		$this->desde = date("m", time())."/01/".date("Y", time()) ;
		$this->hasta = date("m/d/Y", time());

	}

}?>