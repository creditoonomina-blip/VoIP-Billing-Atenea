<?php
$this->Vista("historial");
if($this->logeado(true)){

// NUEVO SISTEMA DE RECARGAS Y PAGOS

//========================================================================
//					Pedir saldo al administrador
//========================================================================

if(isset($_POST['solRec'])) {

	function quitar($variable)
	{
		$sig[]='.';
		$sig[]=',';
		return str_replace($sig,'',$variable);
	}

	$monto = quitar($_POST['solRec']);
	$campos = "";
	$id = $this->sessionGet('id');

	if ($_POST['optionsRadios'] == 'contado') {


		// COLOCAR PAYU AQUI !!!!!!!!!




	}else{

		$campos = "(NULL, '$monto', '$monto', '0', '0', CURRENT_TIMESTAMP, '{$id}')";
		$this->execMysql("INSERT INTO `asterisk`.`balance_pago` (`id`, `saldo`, `credito`, `pagos`, `estado`, `fecha`, `iduser`) VALUES $campos");
	}

}

//========================================================================
//					Fechas de Busqueda
//========================================================================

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

//========================================================================
//					Mostrar Registros Al sistema
//========================================================================

//Buscar totales de los registros
$this->totalVentas = $this->getData("SELECT 'totalVentas', FORMAT(sum(saldo),2) from balance_pago WHERE balance_pago.iduser = '{$this->sessionGet('id')}' AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND estado='1'");

$this->totalCredito = $this->getData("SELECT 'totalCredito', FORMAT(sum(credito),2) from balance_pago WHERE balance_pago.iduser = '{$this->sessionGet('id')}' AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND estado='1'");

$this->totalPagado = $this->getData("SELECT 'totalPagado', FORMAT(SUM(pagos),2) from balance_pago WHERE balance_pago.iduser = '{$this->sessionGet('id')}' AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y')  AND estado='1'");


		function llenarCeros($elemento,$row)
		{
			if($elemento == '0.00 $'){

				return '---';

			}else{

				return $elemento;
			}
		}

		function estado($elemento,$row){

			if($elemento == '0'){

				return '<span class="label label-warning"><i class="fa fa-exclamation-triangle"></i></span>';

			}elseif($elemento == '-1'){

				return '<span class="label label-danger"><i class="fa fa-times"></i></span>';

			}else{

				return '<span class="label label-success"><i class="fa fa-check"></i></span>';

			} 
		}

		/*reglas*/
		$rep = array(

			'Cliente' => array(
			'formato'=>'<span style=";font-weight:bold;">{field}</span>'),
			'Monto de la recarga' => array('_callback'=>'llenarCeros'),
			'Credito' => array('_callback'=>'llenarCeros'),
			'Pagos realizados' => array('_callback'=>'llenarCeros'),
			'Estado' => array('_callback' => 'estado'),

			);


		/*Query que trae la informacion que se muestra en la tabla de los clientes*/
		$sqlDatos = "SELECT CONCAT(FORMAT(balance_pago.saldo,2), ' $') as 'Monto de la recarga', CONCAT(FORMAT(balance_pago.credito,2),' $') as 'Credito', CONCAT(FORMAT(balance_pago.pagos,2), ' $') as 'Pagos realizados', balance_pago.fecha as 'Fecha de la transacción', estado as 'Estado' FROM balance_pago WHERE balance_pago.iduser = '{$this->sessionGet('id')}' AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y')";

		$Qdata = $this->getData($sqlDatos,FULLROWS);
		
		if(is_array($Qdata))
		{	
			$this->listaHistorial = $this->arrayTable($Qdata,true,$rep,"table-striped table-hover");

		}else{

			$this->listaHistorial = '<label class="label label-pill label-success">Sin Registros para mostrar</label>';
		}

	}
?>