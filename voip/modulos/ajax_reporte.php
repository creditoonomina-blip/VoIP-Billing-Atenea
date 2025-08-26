<?php
if( $this->logeado(true) ) {
$this->vista("null");


    if( isset($_GET['ventasInitc3']) AND $this->sessionGet('SUPERUSER') == 1 ) {

        // VoIP

        $sql = "SELECT Date_format(fecha,'%a %e/%c/%y') as fecha, SUM(precio_admin) as venta FROM cdr_clickbilling WHERE date(fecha) > date(date_sub(NOW(), INTERVAL 8 DAY)) group by DATE(fecha)";

        $datos = $this->getData($sql, true);

        for ($i=0; $i < count($datos) ; $i++) {

            $v[ $i ] = $datos[$i]['venta'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $f[ $i ] = $datos[$i]['fecha'];
        }


        // Recargas

        $sql = "SELECT Date_format(fecha,'%a %e/%c/%y') as fecha, SUM(monto) as venta FROM recargas WHERE respuesta = 1 AND date(fecha) > date(date_sub(NOW(), INTERVAL 8 DAY)) group by DATE(fecha)";

        $recargas = $this->getData($sql, true);

        for ($i=0; $i < count($recargas) ; $i++) {

            $r[ $i ] = $recargas[$i]['venta'];
        }

        // Giros

        $sql = "SELECT Date_format(fecha,'%a %e/%c/%y') as fecha, CEIL(SUM(venta_sc)) as venta FROM giros WHERE estado = 1 AND date(fecha) > date(date_sub(NOW(), INTERVAL 8 DAY)) group by DATE(fecha)";

        $giros = $this->getData($sql, true);

        for ($i=0; $i < count($giros) ; $i++) {

            $g[ $i ] = $giros[$i]['venta'];
        }

        $ventas = array( "VoIP" => $v, "Recargas" => $r, "Giros" => $g, "x" => $f );
        echo json_encode($ventas);

    }

    if(isset($_GET['ventasc3'])) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        // VoIP

        $sql = "SELECT Date_format(fecha,'%a %e/%c/%y') as fecha, SUM(precio_admin) as venta FROM cdr_clickbilling WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') group by DATE(fecha)";

        $datos = $this->getData($sql, true);

        for ($i=0; $i < count($datos) ; $i++) {

            $v[ $i ] = $datos[$i]['venta'];
        }

        for ($i=0; $i < count($datos) ; $i++) {

            $f[ $i ] = $datos[$i]['fecha'];
        }


        // Vzla


        $sql = "SELECT DATE(fecha) as fecha, SUM(precio_admin) as venta FROM cdr_clickbilling WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND prefix LIKE '58%' group by DATE(fecha)";

        $vzla = $this->getData($sql, true);

        for ($i=0; $i < count($vzla) ; $i++) {

            $r[ $i ] = $vzla[$i]['venta'];
        }

        // Col

        $sql = "SELECT DATE(fecha) as fecha, SUM(precio_admin) as venta FROM cdr_clickbilling WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND prefix LIKE '57%' group by DATE(fecha)";

        $col = $this->getData($sql, true);

        for ($i=0; $i < count($col) ; $i++) {

            $g[ $i ] = $col[$i]['venta'];
        }


        // Otros

        $sql = "SELECT DATE(fecha) as fecha, SUM(precio_admin) as venta FROM cdr_clickbilling WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND prefix NOT LIKE '58%' AND prefix NOT LIKE '57%' group by DATE(fecha)";

        $otros = $this->getData($sql, true);

        for ($i=0; $i < count($otros) ; $i++) {

            $o[ $i ] = $otros[$i]['venta'];
        }


        $ventas = array( "Total" => $v, "Vzla" => $r, "Col" => $g, "Otros" => $o ,"x" => $f );
        echo json_encode($ventas);

    }

    if(isset($_GET['tabla'])) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];

        if( $this->sessionGet("id") == 1 ) { // Si es el ADMIN

            $aColumns = array('fecha', 'LOWER(CONCAT(\'<span class="flag-icon flag-icon-\',(SELECT pais FROM prefijos WHERE prefijo = cdr_clickbilling.prefix LIMIT 1),\'"></span> \', pais )) as pais', 'destino','ip','proveedor','usuarios.nombre as usuario','billsec', 'IF(precio_admin<1,\'GRATIS\', CONCAT(FORMAT(precio_admin,2),\'$\') ) as precio_admin', 'IF(costo_admin<1,\'GRATIS\', CONCAT(FORMAT(costo_admin,2),\'$\') ) as costo_admin' ,'IF(utilidad_admin=0,\'GRATIS\', CONCAT(FORMAT(utilidad_admin,2),\'$\') ) as utilidad_admin');
            $aColumnsName = array('fecha','pais','destino','ip','proveedor','usuario','billsec','precio_admin','costo_admin','utilidad_admin');

        } else { // Si es un reseller


            $aColumns = array('fecha', 'LOWER(CONCAT(\'<span class="flag-icon flag-icon-\',(SELECT iso2 FROM paises WHERE nombre LIKE cdr_clickbilling.pais LIMIT 1),\'"></span> \', pais )) as pais', 'destino','ip','usuarios.nombre as usuario','billsec', 'IF(precio_reseller<1,\'GRATIS\', CONCAT(FORMAT(precio_reseller,2),\'$\') ) as precio_reseller', 'IF(costo_reseller<1,\'GRATIS\', CONCAT(FORMAT(costo_reseller,2),\'$\') ) as costo_reseller' ,'IF(utilidad_admin=0,\'GRATIS\', CONCAT(FORMAT(utilidad_reseller,2),\'$\') ) as utilidad_reseller');
            $aColumnsName = array('fecha','pais','destino','ip','usuario','billsec','precio_reseller','costo_reseller','utilidad_reseller');

        }

        $aColumnsSearch = array('fecha','pais','destino','ip', 'usuarios.nombre');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "cdr_clickbilling, usuarios";

         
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
        $sWhere = "WHERE id_reseller = ". $_GET['id_user'] ." AND cdr_clickbilling.billsec > 0 AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND usuarios.id = cdr_clickbilling.id_user ";
        if ( isset($_GET['sSearch']) && $_GET['sSearch'] != "" )
        {

            if( (strtoupper($_GET['sSearch']) == 'CABINA') OR (strtoupper($_GET['sSearch']) == 'RESELLER') OR (strtoupper($_GET['sSearch']) == 'TRONCAL') ) {


                switch (strtoupper($_GET['sSearch'])) {

                    case 'CABINA':
                        $sWhere .= 'AND (id_grupo = 3)';
                        break;

                    case 'TRONCAL':
                        $sWhere .= 'AND (id_grupo = 4)';
                        break;

                    case 'RESELLER':
                        $sWhere .= 'AND (id_grupo = 2)';
                        break;
                }

            } else {

                $sWhere .= "AND (";
                for ( $i=0 ; $i < count($aColumnsSearch) ; $i++ )
                {
                    if ( isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" )
                    {
                        $sWhere .= $aColumnsSearch[$i]." LIKE '%".$_GET['sSearch']."%' OR ";
                    }
                }
                $sWhere = substr_replace( $sWhere, "", -3 );
                $sWhere .= ')';

            }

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

            SELECT COUNT(*) FROM cdr_clickbilling WHERE id_reseller = ". $_GET['id_user'] ." AND cdr_clickbilling.billsec > 0 AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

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
} ?>