<?php 
# Modulo: ClickStore
# Autor: Gianfranco Giordano
$this->vista("clickstore");
if( $this->logeado(true) ) {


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
	//				subimos archivo de internet y procesamos lo datos
	//=================================================================================


	if( isset($_FILES['csv_internet']) AND $_FILES['csv_internet'] != '' ) {

		$csv_mimetypes = array('text/csv','text/plain','application/csv','text/comma-separated-values','application/excel','application/vnd.ms-excel','application/vnd.msexcel','text/anytext','application/octet-stream','application/txt');
		if( in_array( $_FILES['csv_internet']['type'], $csv_mimetypes ) ) {

			$archivo = date('ymd') . '.log';
			$id_clickstore = $this->sessionGet("id"); # id de la tienda que esta haciendo el registro

			$sql = "SELECT * FROM `click_store_internet` WHERE id_click_store = ". $id_clickstore ." AND DATE(fecha) = DATE(now()) LIMIT 1";
			$duplicado = $this->getData($sql, true );

			if( !is_array( $duplicado ) ) {

				$_FILES['csv_internet']['name'] = 'detallecsv/' . date('d_m_y') . '_' . $id_clickstore . '_' . $_FILES['csv_internet']['name'];
			 	if( copy($_FILES['csv_internet']['tmp_name'], $_FILES['csv_internet']['name']) == true ) {

					$archivoCsv = $_FILES['csv_internet']['name'];
					$delimitadorCsv = ',';

					$data = $this->csv_clickstore( $archivoCsv , $delimitadorCsv );
					if( $data[3]['Origen'] === $archivo ) { // Comparativa de las fechas del archivo

						for ($i=0; $i < count($data); $i++) {

							$sql = "INSERT INTO `click_store_internet` (`id`, `registro`, `origen`, `hora`, `descripcion`, `pc`, `hora_inicio`, `hora_fin`, `tiempo_total`, `internet`, `cobrar`, `cobrado`, `descuento`, `com`, `nota`, `id_click_store`, `fecha`) VALUES (NULL, '". $data[$i]['Registro'] ."', '". $data[$i]['Origen'] ."', '". $data[$i]['Hora'] ."', 'Cobro de PC', '". $data[$i]['PC'] ."', '". $data[$i]['Hora Inicio'] ."', '". $data[$i]['Hora Fin'] ."', '". $data[$i]['Tiempo Total'] ."', '". $data[$i]['Internet'] ."', '". $data[$i]['Cobrar'] ."', '". $data[$i]['Cobrado'] ."', '". $data[$i]['Dto.'] ."', '0', '', '". $id_clickstore ."', CURRENT_TIMESTAMP)";
							$this->execMysql($sql);
						}

					} else {$this->mensaje = "<b>La FECHA del archivo de Cyber-Control no corresponde la a fecha de hoy</b>. Vuelta a Cyber-Control y genere de nuevo el reporte.";}

				}


			} else { $this->mensaje = "<b>Ya hay registros de ventas por el dia de hoy.</b> Si hay un error, comuniquese con el adminstrador del sistema";}


		} else { $this->mensaje = "<b>Tipo de archivo no permitido</b> Si hay un error, comuniquese con el adminstrador del sistema"; }

	}


	//=================================================================================
	//				Venta de Extras, VoIP y Recargas para encargados
	//=================================================================================

		$id_cyber = $this->sessionGet("id");

		$sqlvoip = "SELECT SUM(precio_cliente) as venta_voip FROM `cdr_clickbilling` where id_user = ". $id_cyber ." and DATE(fecha) = DATE(now())";
		$this->clickStoreVoip = $this->getData($sqlvoip, true)[0];

		$sqlrecargas = "SELECT CEIL(SUM(monto)) as venta_recargas FROM `recargas` where usuario = ". $id_cyber ." and respuesta = 1 and DATE(fecha) = DATE(now())";
		$this->clickStoreRecargas = $this->getData($sqlrecargas, true)[0];

        $sqlExtras = "SELECT sum(valor_total) as venta_extras FROM click_store_factura WHERE id_click_store = ". $id_cyber ." AND DATE(fecha) = DATE(now())";
        $this->clickStoreExtras = $this->getData($sqlExtras, true)[0];

        $sqlInternet = "SELECT SUM(internet) as internet FROM `click_store_internet` WHERE id_click_store = ". $id_cyber ." AND DATE(fecha) = DATE(NOW()) ";
        $this->clickStoreInternet = $this->getData($sqlInternet, true)[0];


	//=================================================================================
	//				 Validamos que solo que realice un registro al dia
	//=================================================================================

	$sql = "SELECT count(*) as reg FROM `click_store` WHERE DATE(fecha) = DATE(now()) AND id_tienda = " . $this->sessionGet('id');
	$this->getRegistro = $this->getData($sql, true)[0];

}

?>