<?php 
# Modulo: Ajax Click
# Autor: Gianfranco Giordano
$this->Vista("null");
if( $this->logeado(true) ) {


    if( isset($_GET['venta_productos']) ) {

        $data = json_decode(str_replace("\\","",$_POST['json']), true);
        $id = $_POST['click_id'];
        $total = $_POST['total_venta'];

        $sql = "INSERT INTO `asterisk`.`click_store_factura` (`id`, `id_click_store`, `id_click_cliente`, `iva_total`, `valor_neto`, `descuento`, `valor_total`, `fecha`) VALUES ('', '". $id ."', '1', '0', '". $total ."', '0', '". $total ."', CURRENT_TIMESTAMP)";

        if( $this->execMysql($sql) ) { 

            $msn = "Venta Procesada con Exito!"; 
            $t = "success";
            $i = "font-icon font-icon-check-circle";

        } else { 

            $msn = "Ocurrio un ERROR! Venta no procesada!"; 
            $t = "danger";
            $i = "font-icon font-icon-warning";

        }

        $res = array('mensaje' => $msn, 'tipo' => $t, 'icono' => $i );
        echo json_encode($res);

        # ======================================================== #
        #				Cargando articulos de factura 			   #
        # ======================================================== #

        $sql = "SELECT id as clave, id_click_store FROM click_store_factura ORDER BY click_store_factura.id  DESC LIMIT 1";
        $factura_sc = $this->getData($sql, true)[0];

        for ($i=0; $i < count($data) ; $i++) { 
        	
        	$sql = "INSERT INTO asterisk.click_store_factura_x_producto (id_factura, id_click_producto, id_click_store, cantidad, iva, valor_unitario, valor_total) VALUES ('". $factura_sc['clave'] ."', '". $data[$i]['Codigo'] ."', '". $id ."', '". $data[$i]['Cantidad'] ."', '0', '0', '0');";
        	$this->execMysql($sql);

        }

    }

    if( isset($_GET['ventasc3']) ) {

        $id = $_GET['id'];
        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];
        
        $sql = "SELECT Date_format(fecha,'%e/%c') as fecha, internet, extras, voip, entrada from click_store WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND id_tienda = " . $id;

        $datos = $this->getData($sql, true);

        for ($i=0; $i < count($datos) ; $i++) {

            $v[ $i ] = $datos[$i]['entrada'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $voip[ $i ] = $datos[$i]['voip'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $extras[ $i ] = $datos[$i]['extras'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $inter[ $i ] = $datos[$i]['internet'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $f[ $i ] = $datos[$i]['fecha'];
        }


        $ventas = array( "Internet" => $inter , "Extras" => $extras , "VoIP" => $voip , "Total" => $v, "x" => $f );
        echo json_encode($ventas);
    }

	if( isset($_GET['reporteclick']) ) {


        $id = $_GET['id'];
		$desde = $_GET['desde'];
		$hasta = $_GET['hasta'];

        $sql = "SELECT FORMAT(SUM(internet),0) as internet, FORMAT(SUM(extras),0) as extras, FORMAT(SUM(voip),0) as voip, FORMAT(SUM(recargas_elec),0) as recargas, FORMAT(SUM(giros),0) as giros, FORMAT(SUM(depositos),0) as depositos, FORMAT(SUM(extracciones),0) as extracciones, FORMAT(SUM(saldo_caja),0) as saldo, FORMAT(SUM(entrada), 0) as entrada, FORMAT(SUM(salida),0) as salida, FORMAT((SUM(entrada) - SUM(salida)), 0) as total FROM click_store WHERE id_tienda = ". $id ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";

		$totales = $this->getData($sql, true);
		echo json_encode($totales);

	}

	if( isset($_GET['ventas']) ) {

        $id_cyber = $_POST['id_cyber'];

		function quitar( $variable ) {

			$sig[]='.';
			$sig[]=',';
			return str_replace($sig,'',$variable);

		}

		$sqlvoip = "SELECT SUM(precio_cliente) as venta_voip FROM `cdr_clickbilling` where id_user = ". $id_cyber ." and DATE(fecha) = DATE(now())";
		$voip = $this->getData($sqlvoip, true)[0];

		$sqlrecargas = "SELECT CEIL(SUM(monto) * 0.075) as venta_recargas FROM `recargas` where usuario = ". $id_cyber ." and respuesta = 1 and DATE(fecha) = DATE(now())";
		$recargas = $this->getData($sqlrecargas, true)[0];

        $sqlExtras = "SELECT sum(valor_total) as venta_extras FROM click_store_factura WHERE id_click_store = ". $id_cyber ." AND DATE(fecha) = DATE(now())";
        $productosExtra = $this->getData($sqlExtras, true)[0];

		$sql = "INSERT INTO `asterisk`.`click_store` (`id`, `id_tienda`, `descripcion`, `internet`, `extras`, `voip`, `recargas_elec`, `giros`, `depositos`, `extracciones`, `saldo_caja`, `entrada`, `salida`, `fecha`) VALUES (NULL, '". $id_cyber ."','Entrada del Dia [Sistema]','". quitar($_POST['internet']) ."', '". $productosExtra['venta_extras'] ."', '". $voip['venta_voip'] ."', '". $recargas['venta_recargas'] ."', '0', '". quitar($_POST['depositos']) ."', '". quitar($_POST['extracciones']) ."', '". quitar($_POST['saldo_caja']) ."', (internet + extras + voip), 0, CURRENT_TIMESTAMP)";

        // Registro en contable SomosClick S.A.S

        $m = (int)quitar($_POST['internet']) + (int)$productosExtra['venta_extras'] + (int)$voip['venta_voip'];
        $id = $id_cyber;

        $this->contable($m,$id, "Pago Contado");

        # --------------------------------------

		if( $this->execMysql($sql) ) { $msn = "Guardado con exito!"; } 
		else { $msn = "Error al procesar los datos!"; }
		$res = array('msn' => $msn, );
		echo json_encode($res);

	}

    if( isset($_GET['tabla']) ) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        $aColumns = array('descripcion','IF(internet = 0, \'-\', CONCAT(FORMAT(internet,0), \'$\')) as internet', 'IF(extras = 0, \'-\', CONCAT(FORMAT(extras,0),\'$\') ) as extras','IF(voip = 0, \'-\', CONCAT(FORMAT(voip,0),\'$\') ) as voip', 'IF(recargas_elec=0, \'-\', CONCAT(FORMAT(recargas_elec,0),\'$\')) as recargas', 'IF(giros = 0, \'-\', CONCAT(FORMAT(giros,0),\'$\') ) as giros','IF(depositos=0, \'-\', CONCAT(FORMAT(depositos,0),\'$\') ) as depositos', 'IF(extracciones=0,\'-\', CONCAT(FORMAT(extracciones,0),\'$\')) as extracciones', 'IF(saldo_caja=0, \'-\', CONCAT(FORMAT(saldo_caja,0),\'$\') ) as caja', 'IF(entrada=0, \'-\', CONCAT(FORMAT(entrada,0),\'$\')) as entrada','DATE(fecha) as fecha');

        $aColumnsName = array('descripcion','internet','extras','voip','recargas','giros','depositos','extracciones','caja','entrada','fecha');
        $aColumnsSearch = array('fecha');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "click_store";

         
        /*
         * Paging
         */
        $sLimit = "";
        if ( isset( $_GET['iDisplayStart'] ) && $_GET['iDisplayLength'] != '-1' )
        {
            $sLimit = "LIMIT ".intval( $_GET['iDisplayStart'] ).", ".
                intval( $_GET['iDisplayLength'] );
        }
         
        /*
         * Ordering
         */
        $sOrder = "ORDER BY fecha DESC";

        /*
         * Filtering
         */
        $sWhere = "WHERE id_tienda = ". $_GET['id_user'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') ";
        if ( isset($_GET['sSearch']) && $_GET['sSearch'] != "" )
        {

            $sWhere .= "AND (";
            for ( $i=0 ; $i < count($aColumnsSearch) ; $i++ )
            {
                if ( isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" )
                {
                    $sWhere .= $aColumnsSearch[$i]." LIKE '".$_GET['sSearch']."%' OR ";
                }
            }
            $sWhere = substr_replace( $sWhere, "", -3 );
            $sWhere .= ')';

        }
         
        /* Individual column filtering */
        for ( $i=0 ; $i<count($aColumnsSearch) ; $i++ )
        {
            if ( isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" && $_GET['sSearch_'.$i] != '' )
            {
                if ( $sWhere == "" )
                {
                    $sWhere = "WHERE ";
                }
                else
                {
                    $sWhere .= " AND ";
                }
                $sWhere .= $aColumnsSearch[$i]." LIKE '%".$_GET['sSearch_'.$i]."%' ";
            }
        }
         

        /*
         * SQL queries
         * Get data to display
         */
        $sQuery = "
            SELECT SQL_CALC_FOUND_ROWS ".str_replace(" , ", " ", implode(", ", $aColumns))."
            FROM   $sTable
            $sWhere
            $sOrder
            $sLimit
        ";
        //echo $sQuery;
        $rResult = $this->conexion->query($sQuery);
         
        /* Data set length after filtering */
        $sQuery = "
            SELECT FOUND_ROWS()
        ";
        $rResultFilterTotal = $this->conexion->query($sQuery);
        $aResultFilterTotal = mysqli_fetch_array($rResultFilterTotal);
        $iFilteredTotal = $aResultFilterTotal[0];
         
        /* Total data set length */
        $sQuery = "

            SELECT COUNT(*) FROM click_store WHERE id_tienda = ". $_GET['id_user'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

        ";
        $rResultTotal = $this->conexion->query($sQuery);
        $aResultTotal = mysqli_fetch_array($rResultTotal);
        $iTotal = $aResultTotal[0];
         
         
        /*
         * Output
         */
        $output = array(
            "sEcho" => intval($_GET['sEcho']),
            "iTotalRecords" => $iTotal,
            "iTotalDisplayRecords" => $iFilteredTotal,
            "aaData" => array()
        );
         
        while ( $aRow = mysqli_fetch_array( $rResult ) )
        {
            $row = array();
            for ( $i=0 ; $i<count($aColumnsName) ; $i++ )
            {
                if ( $aColumnsName[$i] == "version" )
                {
                    /* Special output formatting for 'version' column */
                    $row[] = ($aRow[ $aColumnsName[$i] ]=="0") ? '-' : $aRow[ $aColumnsName[$i] ];
                }
                else if ( $aColumnsName[$i] != ' ' )
                {
                    /* General output */
                    $row[] = $aRow[ $aColumnsName[$i] ];
                }
            }
            $output['aaData'][] = $row;
        }
         
        echo json_encode( $output );
    }

}

?>