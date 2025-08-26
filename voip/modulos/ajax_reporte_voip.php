<?php 

$this->Vista("null");
if($this->logeado()){

#====================================================================
#						Totales de tabla de llamada
#====================================================================

	if(isset($_GET['totales'])) {

	$sql = "SELECT SUM(duracion), SUM(costo), SUM(precio), SUM(utilidad) FROM hi_admin WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$_GET['desde']}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$_GET['hasta']}','%m/%d/%Y') ORDER BY fecha DESC";

		echo $sql;

	}

#====================================================================
#						Tabla de Llamadas
#====================================================================

	if(isset($_GET['reporte'])) {

		$qryFilter  = "";
		$order="";

	function flags($destino, $row){

	}

	function conversor($tiempo_en_segundos,$row) {

	$horas = floor($tiempo_en_segundos / 3600);
	$minutos = floor(($tiempo_en_segundos - ($horas * 3600)) / 60);
	$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
	return (strlen($horas)==1?'0':'').$horas . ':' . (strlen($minutos)==1?'0':'').$minutos . ":" . (strlen($segundos)==1?'0':'').$segundos;

	}

	function formato($data, $row) {

		if($data <= 0) {

			return "<span style=\"color: red\">".number_format($data,2)."$</span>";

		} else {

			return number_format($data,2)."$";

		}

	}

		if(isset($_GET['filter']) AND !empty($_GET['filter'])){
			$qryFilter = "AND destino LIKE '%".$_GET['filter']."%' OR proveedor LIKE '%".$_GET['filter']."%'";
		}

		$sql = "SELECT fecha,prefijo,destino,proveedores.nombre,ip,usuarios.nombre as 'usuario',duracion,costo,precio,utilidad FROM hi_admin,proveedores,usuarios WHERE hi_admin.proveedor = proveedores.id AND hi_admin.acc = usuarios.id AND CAST(fecha AS DATE) >= STR_TO_DATE('{$_GET['desde']}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$_GET['hasta']}','%m/%d/%Y')".$qryFilter." ORDER BY fecha DESC";


		$reglas = array(

				'duracion'=>array('_callback'=>'conversor'),
				'costo'=>array('_callback'=>'formato'),
				'precio'=>array('_callback'=>'formato'),
				'utilidad'=>array('_callback'=>'formato'),

			);

		$filas = ( isset($_GET['filas']) ? $_GET['filas'] : DEFAULT_LIMIT_PAGINATION);
		$pagina = ( isset($_GET['pagina']) ? $_GET['pagina'] : 1);

		echo json_encode($this->paginar($sql,$reglas,$pagina,$order,$filas));

	}
}
?>