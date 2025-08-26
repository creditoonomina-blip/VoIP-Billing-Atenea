<?php
$this->vista("null");
if( $this->logeado(true) ) {


	function quitar($variable)
	{
		$sig[]=',';
		return str_replace($sig,'',$variable);
	}

	#################################################################################################

    if(isset($_GET['totalesGiros'])) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        if(isset($_GET['histoAdmin'])) {

            $sql = "SELECT SUM(venta_sc) as precio, SUM(costo_sc) as costo, SUM(utilidad_sc) as utilidad FROM `giros` WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";

        } else {

            $sql = "SELECT SUM(venta_cliente) as precio, SUM(costo_cliente) as costo, SUM(utilidad_cliente) as utilidad FROM `giros` WHERE id_user = ". $_GET['id'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y')";
            
        }

        $datos = $this->getData($sql, true)[0];

        $res = array('precio' => number_format($datos['precio'],2) , 'costo' => number_format($datos['costo'],2), 'utilidad' => number_format($datos['utilidad'],2) );

        echo json_encode($res);

    }

    if( isset($_GET['rechazoGiroAdmin']) ) {

        $sql = "SELECT id_user, costo_cliente from giros WHERE id = " . $_GET['userGiro'];
        $id = $this->getData($sql, true)[0];

        $sql = "UPDATE usuarios SET deuda_giros = deuda_giros - ". $id['costo_cliente'] ." WHERE id=" . $id['id_user'];
        $this->execMysql($sql);

        $sql = "UPDATE giros SET comentario='". $_GET['coment_giros'] ."' ,costo_cliente = 0 ,venta_cliente = 0 ,utilidad_cliente = 0 ,costo_sc = 0 , venta_sc = 0 ,utilidad_sc = 0 ,estado = 2 WHERE id= " . $_GET['userGiro'];

        if( $this->execMysql($sql) ) { $msn = "Giro RECHAZADO con exito!"; } 
        else { $msn = "Error al RECHAZAR el GIRO, intentelo nuevamente!"; }

        $res = array('mensaje' => $msn );

        echo json_encode($res);

    }


    if( isset($_GET['newGiroAdmin']) ) {

        $this->procesarFiles(1,"images/girosimg/");

        //die($_POST['imagen_file']);
        
        $sql = "UPDATE giros SET n_comprobante = " . $_POST['referencia-admin'] . ", comentario='". $_POST['coment_giros'] ."', img='". $_POST['imagen_file'] ."' ,estado = 1 WHERE id= " . $_POST['userGiro'];
        
        //echo $sql;

        if( $this->execMysql($sql) ) { $msn = "Giro GESTIONADO con exito!"; } 
        else { $msn = "Error al GESTIONAR el GIRO, intentelo nuevamente!"; }

        $res = array('mensaje' => $msn );

        echo json_encode($res);

    }

    if(isset($_GET['girosGestion'])) {

        $id = $_GET['id'];
        $sql = "SELECT id as clave, (SELECT nombre FROM usuarios WHERE id = giros.id_user) as nombre_sc, estado, nombre_cliente, nombre_banco, tipo_cuenta, n_cuenta, ci_cuenta, correo, telefono, monto_bs, monto_t, tasa_venta_cliente, comentario, img FROM giros WHERE id=" . $id;
        $datos = $this->getData($sql, true)[0];
        echo json_encode($datos); 

    }


	if( isset($_GET['tasa_giro']) ) {

		$sql = "SELECT tasa_venta_cliente FROM giros_admin ORDER BY fecha DESC LIMIT 1";
		$act = $this->getData($sql, true)[0];
		echo json_encode($act);
	}

	if( isset($_GET['act']) ) {

		$sql = "SELECT tasa_compra, tasa_venta, tasa_venta_cliente, fecha FROM giros_admin ORDER BY fecha DESC LIMIT 1";
		$act = $this->getData($sql, true)[0];
		echo json_encode($act);
	}

	if( isset($_GET['setCompra']) ) {

		$tasa_venta_cliente = $_GET['tasaCliente'];
		$sql = "INSERT INTO asterisk.giros_admin (id, tasa_compra, tasa_venta, tasa_venta_cliente, fecha) VALUES (NULL, '". $_GET['tasaCompra'] ."', '". $_GET['tasaVenta'] ."', '". number_format($tasa_venta_cliente, 8, '.', '') ."', CURRENT_TIMESTAMP)";

		if( $this->execMysql($sql) ) {


			$msn = "Tasas Actualizadas con exito!";


		} else {

			$msn = "Error al actualizar tasas, intentelo nuevamente!";

		}

		$res = array('mensaje' => $msn);
		echo json_encode($res);

	}

	if( isset($_GET['newGiro']) ) {

        $bloqueo_giros = $this->getData("SELECT * FROM `bloqueo_giros` where id_cliente = '". $this->sessionGet("id") ."'", true);

        if( !is_array($bloqueo_giros) ) {

    		$sql = "SELECT tasa_compra, tasa_venta, tasa_venta_cliente FROM giros_admin ORDER BY fecha DESC LIMIT 1";
    		$tasa_sc = $this->getData($sql, true)[0];

    		# CLIENTE

    		$monto_pesos = (double)quitar($_GET['monto_pesos']); // 50.000 Pesos
    		$tasa_compra_cliente = (double)$tasa_sc['tasa_venta']; // 0.0136
    		$tasa_venta_cliente = (double)$_GET['t_cambio']; // 0.0156
    		$monto_venta_cliente = (double)quitar($_GET['cambio_bs']); // 3.205.128 BsF
    		$costo_cliente = (double)$monto_venta_cliente * (double)$tasa_sc['tasa_venta']; // 43.589,74 Pesos
    		$utilidad_cliente = quitar($monto_pesos) - $costo_cliente; // 6.410,26 Pesos

    		# ADMIN

    		$tasa_compra_sc = (double)$tasa_sc['tasa_compra']; // 0.0116
    		$tasa_venta_sc = (double)$tasa_sc['tasa_venta']; // 0.0136
    		$venta_sc_bs = (double)quitar($_GET['cambio_bs']); // 3.205.128 BsF
    		$costo_sc = (double)$venta_sc_bs * (double)$tasa_sc['tasa_compra']; // 37.179 Pesos
    		$venta_sc_pesos = (double)quitar($_GET['cambio_bs']) * (double)$tasa_sc['tasa_venta']; // 43.589,74 Pesos
    		$utilidad_sc = (double)$venta_sc_pesos - (double)$costo_sc; // 6.410,74 Pesos

            $prueba = array(

                'tasa_compra_sc' => $tasa_compra_sc, 
                'tasa_venta_sc' => $tasa_venta_sc, 
                'venta_sc_bs' => $venta_sc_bs, 
                'costo_sc' => $costo_sc, 
                'venta_sc_pesos' => $venta_sc_pesos, 
                'utilidad_sc' => $utilidad_sc,

            );

    		$sql = "INSERT INTO `asterisk`.`giros` (`id`, `id_user`, `estado`, `nombre_cliente`, `nombre_banco`, `tipo_cuenta`, `n_cuenta`, `ci_cuenta`, `correo`, `telefono`, `monto_bs`, `monto_t`, `tasa_compra_cliente`, `tasa_venta_cliente`, `costo_cliente`, `venta_cliente`, `utilidad_cliente`, `tasa_compra_sc`, `tasa_venta_sc`, `costo_sc`, `venta_sc`, `utilidad_sc`, `img`, `fecha`) VALUES (NULL, '". $_GET['userData'] ."', '0', '". $_GET['name_giro'] ."', '". $_GET['banco_giro'] ."', '". $_GET['t_cuenta'] ."', '". $_GET['n_cuenta'] ."', '". $_GET['ci_giro'] ."', '". $_GET['correo_giro'] ."', '". $_GET['telf_giro'] ."', '". $_GET['cambio_bs'] ."','". $_GET['monto_pesos'] ."', '". $tasa_compra_cliente ."', '". $tasa_venta_cliente ."', '". $costo_cliente ."', '". $monto_pesos ."', '". $utilidad_cliente ."', '". $tasa_compra_sc ."', '". $tasa_venta_sc ."', '". $costo_sc ."', '". $venta_sc_pesos ."', '". $utilidad_sc ."', 'images/girosimg/Imagen_no_disponible.png', CURRENT_TIMESTAMP)";

    		if( $this->execMysql($sql) ) {

                $msn = "Giro enviado con exito!";
                $acDeuda = "UPDATE asterisk.usuarios SET deuda_giros = deuda_giros + ". $costo_cliente ." WHERE usuarios.id =". $_GET['userData'];
                $this->execMysql($acDeuda);

                $sql = "SELECT FORMAT(deuda_giros,2) as deuda_giros FROM usuarios WHERE id=" . $_GET['userData'];
                $deuda = $this->getData($sql, true)[0];



    		} else { $msn = "Error al procesar su giro, porfavor intentelo nuevamente!"; }
    		$res = array('mensaje' => $msn, 'deudaGiros' => $deuda['deuda_giros'], 'resultados' => $prueba);
    		echo json_encode($res);
        }

	}

	if(isset($_GET['tabla'])) {

		$desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        $aColumns = array( 'fecha', 'estado', 'nombre_cliente', 'CONCAT(monto_bs, \' Bs.\') as monto_bs', 'CONCAT( FORMAT(venta_cliente,\'2\') ,\' $\') as venta_cliente', 'CONCAT(FORMAT(costo_cliente,\'0\'),\' $\') as costo_cliente', 'CONCAT(FORMAT(utilidad_cliente,\'2\'),\' $\') as utilidad_cliente', 'id as clave');

        $aColumnsName = array( 'fecha', 'estado', 'nombre_cliente', 'monto_bs', 'venta_cliente', 'costo_cliente', 'utilidad_cliente', 'clave');
        $aColumnsSearch = array('fecha');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "giros";

         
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
        $sWhere = "WHERE id_user = ". $_GET['id_user'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') ";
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

            SELECT COUNT(*) FROM giros WHERE id_user = ". $_GET['id_user'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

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

    if( isset($_GET['tablaAdmin']) ) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        $aColumns = array( 'fecha', 'estado', 'nombre_cliente', 'ci_cuenta', 'nombre_banco', 'tipo_cuenta', 'n_cuenta', 'monto_bs', 'id as clave');
        $aColumnsName = array( 'fecha', 'estado', 'nombre_cliente', 'ci_cuenta','nombre_banco', 'tipo_cuenta', 'n_cuenta', 'monto_bs', 'clave');
        $aColumnsSearch = array('fecha');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "giros";

         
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
        $sWhere = "WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND estado = 0";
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

            SELECT COUNT(*) FROM giros WHERE id_user = ". $_GET['id_user'] ." AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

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

     if( isset($_GET['tablaHistoAdmin']) ) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        $aColumns = array( 'fecha', 'estado', '(SELECT nombre FROM usuarios WHERE id = giros.id_user) as cliente_click', 'nombre_cliente', 'CONCAT(monto_bs, \' Bs.\') as monto_bs', 'CONCAT( FORMAT(venta_sc,\'2\') ,\' $\') as venta_sc', 'CONCAT(FORMAT(costo_sc,\'0\'),\' $\') as costo_sc', 'CONCAT(FORMAT(utilidad_sc,\'2\'),\' $\') as utilidad_sc', 'id as clave');

        $aColumnsName = array( 'fecha', 'estado', 'cliente_click', 'nombre_cliente', 'monto_bs', 'venta_sc', 'costo_sc', 'utilidad_sc', 'clave');
        $aColumnsSearch = array('fecha');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "giros";

         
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
        $sWhere = "WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') ";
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

            SELECT COUNT(*) FROM giros WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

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


}?>
