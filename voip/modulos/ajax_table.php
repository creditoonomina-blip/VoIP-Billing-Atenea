<?php
$this->vista("null");


$qryFilter  = "";

$order="";

if(isset($_GET['table'])){
	switch ($_GET['table']) {

		case 'user':
			$order = "nombre ASC";
			if( !$this->isUser(1) ){
				$nAux = "AND superior='".$this->sessionGet('id')."'";
			}else{
				$nAux ="AND superior <= 1";
			}

			$auxSQL = "";

			if( isset( $_GET['filter'] ) ){
				$auxSQL = "AND (u.nombre LIKE '%".$_GET['filter']."%' OR u.usuario LIKE '%".$_GET['filter']."%' OR (SELECT GROUP_CONCAT(c.user SEPARATOR ',') FROM cuentas as c WHERE usuario = u.id) LIKE '%".$_GET['filter']."%')";
			}

			$auxRev = ( ($this->sessionGet("id_grupo") != 2) ? "IFNULL((SELECT nombre FROM grupos_enrutamiento WHERE id = enrutamiento),'SIN RUTA') as 'Ruta'," : "" );

			$sql="SELECT u.nombre, (SELECT GROUP_CONCAT(c.user SEPARATOR ',') FROM cuentas as c WHERE usuario = u.id) AS cuentas, u.activo as A, FORMAT(u.balance,2) as balance, FORMAT(u.credito,2) as Credito, $auxRev t.nombre as tipo, u.id as Acciones FROM usuarios as u, tipo_usuarios as t WHERE t.id_grupo = u.id_grupo $nAux $auxSQL";


			$formato = '<a href="?reglas&id={field}" title="Reglas de marcado" class="btn btn-default-outline btn-sm"><i class="fa fa-magic" aria-hidden="true"></i></a> <a href="javascript:tarifasEspeciales(\'{field}\');" title="Tarifas especiales" class="btn btn-success-outline btn-sm"><i class="fa fa-dollar" aria-hidden="true"></i></a>  <a href="javascript:verInfo(\'{field}\');" title="Ver info usuario" class="btn btn-primary-outline btn-sm"><i class="fa fa-info" aria-hidden="true"></i></a> <a href="javascript:userRecarga(\'{field}\');" title="Pagos y Recargas" class="btn btn-success-outline btn-sm"><i class="fa fa-battery-quarter" aria-hidden="true"></i></a> <a href="javascript:editarUsuario(\'{field}\');" title="Editar" class="btn btn-warning-outline btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a> <a href="?user&del={field}" onclick="return confirmDelete(\'{field}\');" title="Eliminar" class="btn btn-danger-outline btn-sm"><i class="fa fa-trash-o" aria-hidden="true"></i></a>'.($this->isUser(1,2) ? ' <a href="?inout&id={field}" title="Logear" class="btn btn-primary-outline btn-sm"><i class="fa fa-sign-in" aria-hidden="true"></i></a>':'');
				


				Jhou::$qwerty['t_e'] = $this->getData("SELECT `usuario_tarifa`, COUNT(*) FROM `tarifas_especiales` WHERE 1 GROUP BY `usuario_tarifa`");
				

				function tieneTarifa($elm,$row){
					if(isset(Jhou::$qwerty['t_e'][$row['Acciones']]))
						return str_replace('title="Tarifas especiales" class="btn btn-success-outline', 'title="Tarifas especiales" class="btn btn-success', $elm);
					else
						return $elm;

				}


			$reglas = array(

			'Acciones' => array(
				'formato'=>$formato,
				'titulo'=>'-',
				'_callback'=>'tieneTarifa'),

			'usuario' => array(
				'formato'=>'{field}'),

			'nombre' => array(
				'formato'=>'<b>{field}</b>'),

			'A' => array(
				'0'=>'<span class="fa fa-times" style="color:red"></span>',
				'1'=>'<span class="fa fa-check" style="color:green"></span>',
				'titulo' => ' '),

			'Ruta' => array('_callback'=>'cutTo16'),

			'tipo' => array(
				'Reseller'=>'<span style="color:blue;">Reseller</style>',
				'Cabina Telefónica' => '<span style="color:#DF7401;">Cabina</style>',
				'Trunk' => '<span style="color:green;">Trunk</style>'),

			'cuentas' => array('_callback'=>'checkOnline'),

			);

			
			include("getSIPS.php");
			Jhou::$qwerty['t4'] = $proveedoresT4;

			function checkOnline($accounts,$row){

				$allicons = "";
				$allAccounts = explode(',', $accounts);
				foreach ($allAccounts as $acc) {		
					if(isset(Jhou::$qwerty['t4'][$acc])){
						$allicons .= "<span data-toggle='toggle' title='$acc'>".str_replace($acc, "", Jhou::$qwerty['t4'][$acc]).'</span>';
					}
				}
				return ($allicons == "" ? "N/A" : $allicons);
			}

			function cutTo16($e,$r){
				if($e == 'SIN RUTA') return '<b><span style="color:red;">* SIN RUTA *</span></b>';
				return substr($e, 0,16);
			}

		break;
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/

		case 'pagos_admin':
		$order = "fecha DESC";

			//========================================================================
			//					Elimina los 0.00$ del query
			//========================================================================

			function llenarCeros($elemento,$row)
			{
				if($elemento == '0.00 $'){

					return '---';

				}else{

					return $elemento;
				}
			}

			//========================================================================
			//					Validacion del estado de la recarga
			//========================================================================

			function validarEstado($elemento,$row){

				if($row['Estado'] == 0){

					return '<a class="btn btn-success" href="?pagos_admin&ap='.$row['Opción'].'"><i class="fa fa-check" aria-hidden="true"></i></a> <a class="btn btn-danger" href="?pagos_admin&re='.$row['Opción'].'"><i class="fa fa-times" aria-hidden="true"></i></a>';

				}else{

					return '<span class="label label-success">Aprobado</span>'; 
				}

			}

			function cambioEstado($elemento,$row){

				if($elemento == 0){

					return '&nbsp&nbsp&nbsp&nbsp <i style="color: orange" class="fa fa-exclamation-triangle" title="En proceso" aria-hidden="true"></i>';

				}elseif($elemento == 1){

					return '&nbsp&nbsp&nbsp&nbsp <i style="color: green" class="fa fa-check-circle" title="Aprobado" aria-hidden="true"></i>';

				}else{
					return '&nbsp&nbsp&nbsp&nbsp <i style="color: red" class="fa fa-times" title="Rechazado" aria-hidden="true"></i>';
				}

			}

			if($this->isUser(1,2)){
				//========================================================================
				//					Fechas de Busqueda
				//========================================================================

				$this->desde = "";
				$this->hasta = "";

				if(isset($_GET['dateDesde']))
				{
					$this->desde = $_GET['dateDesde'];
					$this->hasta = $_GET['dateHasta'];


				}else{

					$this->desde = date("m", time())."/01/".date("Y", time()) ;
					$this->hasta = date("m/d/Y", time());

				}

				if(isset($_GET['filter']) AND !empty($_GET['filter'])){
					$filtr = $_GET['filter'];
				}

				//========================================================================
				//					Mostrar Registros Al sistema (ADMIN)
				//========================================================================

			/*reglas*/
			$reglas = array(

				'Cliente' => array(
				'formato'=>'<span style=";font-weight:bold;">{field}</span>'),
				'Monto de Recarga' => array('_callback'=>'llenarCeros'),
				'Recargas a credito' => array('_callback'=>'llenarCeros'),
				'Pagos Realizados' => array('_callback'=>'llenarCeros'),
				'Opción' => array('_callback'=>'validarEstado'),
				'Estado' => array('_callback' => 'cambioEstado'),

				);


				/*Query que trae la informacion que se muestra en la tabla de los clientes*/
				$sql = "SELECT balance_pago.fecha as 'Fecha transacción', usuarios.nombre as 'Cliente', CONCAT(FORMAT(balance_pago.saldo,2),' $') as 'Monto de Recarga', CONCAT(FORMAT(balance_pago.credito,2),' $') as 'Recargas a credito', CONCAT(FORMAT(balance_pago.pagos,2),' $') as 'Pagos Realizados', estado as 'Estado', balance_pago.id as 'Opción' FROM balance_pago,usuarios WHERE balance_pago.iduser = usuarios.id AND estado='0' AND balance_pago.pagos = 0 AND usuarios.superior = '{$this->sessionGet('id')}'";



				$aprobar = $this->getData($sql, FULLROWS);

				if(is_array($aprobar)){

					//$this->listaPagosRecargas = $this->json($aprobar,true,$rep,"table-striped table-hover");

				}else{

				if(!isset($filtr))$filtr="";
				$sql = "SELECT balance_pago.fecha as 'Fecha transacción', usuarios.nombre as 'Cliente', CONCAT(FORMAT(balance_pago.saldo,2),' $') as 'Monto de Recarga', CONCAT(FORMAT(balance_pago.credito,2),' $') as 'Recargas a credito', CONCAT(FORMAT(balance_pago.pagos,2),' $') as 'Pagos Realizados', case tipo_servicio when 1 then 'VoIP' when 2 then 'Electronicas' when 3 then 'Giros' end as servicio, nota as 'Notas', estado as 'Estado' FROM balance_pago,usuarios WHERE balance_pago.iduser = usuarios.id AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND usuarios.superior = '{$this->sessionGet('id')}' AND (usuarios.nombre LIKE '%$filtr%' OR balance_pago.nota LIKE '%$filtr%' OR balance_pago.pagos LIKE '$filtr' OR balance_pago.saldo LIKE '$filtr' OR balance_pago.credito LIKE '$filtr')";
			
//die($sql);
				}

			}

			break;
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		case 'x':














			break;
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		/*******************************************************************************************/
		default:
			if(isset($_GET['filter']) AND !empty($_GET['filter'])){
				$qryFilter = "WHERE nombre LIKE '%".$_GET['filter']."%' OR prefijo LIKE '%".$_GET['filter']."%' OR iso2 LIKE '%".$_GET['filter']."%'";
			}
			$sql = "SELECT nombre, iso2, prefijo FROM paises ".$qryFilter;
			$reglas = array('iso2'=>array('formato'=>'[{field}]'));

		break;
	}


}



//echo $sql;



$filas = ( isset($_GET['filas']) ? $_GET['filas'] : DEFAULT_LIMIT_PAGINATION);
$pagina = ( isset($_GET['pagina']) ? $_GET['pagina'] : 1);


echo json_encode($this->paginar($sql,$reglas,$pagina,$order,$filas));


?>
