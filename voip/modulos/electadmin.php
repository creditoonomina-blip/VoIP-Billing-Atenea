<?php 

# MODULO: Electronicas ADMIN
if ($this->logeado(true)) {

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

}

?>