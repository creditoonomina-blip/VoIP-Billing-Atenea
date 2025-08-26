<?php 

# Autor: Gianfranco Giordano
# Modulo: Reportes Voip
# Fecha: 19 Nobiembre 2017
# Atenea 1.5

if ($this->logeado(true)) {
$this->Vista("reportes");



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


//=================================================================================
//									Ventas del mes
//=================================================================================


	if( $this->sessionGet("id") == '1' ) {

		$sql = "SELECT CONCAT(FORMAT(SUM(precio_admin),2),'$') as ventas, CONCAT(FORMAT(SUM(costo_admin),2),'$') as costo, CONCAT(FORMAT(SUM(utilidad_admin),2),'$') as utilidad FROM `cdr_clickbilling` WHERE MONTH(fecha) = MONTH(now()) ";

	} if( $this->isUser(2) ) {

		$sql = "SELECT CONCAT(FORMAT(SUM(precio_reseller),2),'$') as ventas, CONCAT(FORMAT(SUM(costo_reseller),2),'$') as costo, CONCAT(FORMAT(SUM(utilidad_reseller),2),'$') as utilidad FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND id_reseller = " . $this->sessionGet('id');

	}

	$this->datos = $this->getData($sql, true)[0];


	if( $this->sessionGet("id") == 1 ) {

		//=================================================================================
		//									Proveedores
		//=================================================================================

		$sql ="SELECT proveedor, CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\" ) as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') GROUP BY proveedor, prefix ORDER BY SUM(billsec) DESC";

		$this->proveedores = $this->getData($sql, true);


		//=================================================================================
		//									Destino
		//=================================================================================

		$sql ="SELECT CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\" ) as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') GROUP BY prefix ORDER BY SUM(billsec) DESC ";

		$this->destino = $this->getData($sql, true);


		//=================================================================================
		//									Clientes
		//=================================================================================

		$sql ="SELECT (SELECT nombre from usuarios WHERE usuarios.id = cdr_clickbilling.id_user) as usuario, CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\") as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') GROUP BY id_user, prefix ORDER BY SUM(billsec) DESC";

		$this->clientes = $this->getData($sql, true);

	}

	if( $this->isUser(2) ) {

		//=================================================================================
		//									Destino
		//=================================================================================

		$sql ="SELECT CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\" ) as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND id_reseller = " . $this->sessionGet('id') ." GROUP BY prefix ORDER BY SUM(billsec) DESC ";

		$this->destino = $this->getData($sql, true);


		//=================================================================================
		//									Clientes
		//=================================================================================

		$sql ="SELECT (SELECT nombre from usuarios WHERE usuarios.id = cdr_clickbilling.id_user) as usuario, CONCAT(pais,\" - \",prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), \" Min\") as min, CONCAT( SUM( ceil( (billsec/60) ) ), \" Min\") as minred FROM `cdr_clickbilling` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND id_reseller = " . $this->sessionGet('id') . " GROUP BY id_user, prefix ORDER BY SUM(billsec) DESC";

		$this->clientes = $this->getData($sql, true);


	}

}

?>