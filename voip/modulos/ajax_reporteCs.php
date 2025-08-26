<?php
$this->vista("null");

    if(isset($_GET['tabla'])) {

        $desde = $_GET['desde'];
        $hasta = $_GET['hasta'];
        $tipo = $_GET['tipo'];


        $aColumns = array('fecha', 'LOWER(CONCAT(\'<span class="flag-icon flag-icon-\',(SELECT pais FROM prefijos WHERE prefijo = cdr_clickbilling.prefix LIMIT 1),\'"></span> \', pais )) as pais', 'destino', 'billsec', 'IF(precio_cliente<1,\'GRATIS\', CONCAT(FORMAT(precio_cliente,2),\'$\') ) as precio_cliente', 'IF(costo_cliente<1,\'GRATIS\', CONCAT(FORMAT(costo_cliente,2),\'$\') ) as costo_cliente' ,'IF(util_cliente=0,\'GRATIS\', CONCAT(FORMAT(util_cliente,2),\'$\') ) as util_cliente','CONCAT(FORMAT(ult_saldo_cliente,2),\'$\') as balance');

        $aColumnsName = array('fecha','pais','destino','billsec','precio_cliente','costo_cliente','util_cliente','balance');
        $aColumnsSearch = array('fecha');

        if( $tipo ==  4 ) {

        $aColumns = array('fecha', 'LOWER(CONCAT(\'<span class="flag-icon flag-icon-\',(SELECT pais FROM prefijos WHERE prefijo = cdr_clickbilling.prefix LIMIT 1),\'"></span> \', pais )) as pais', 'destino', 'billsec', 'IF(costo_cliente<1,\'GRATIS\', CONCAT(FORMAT(costo_cliente,2),\'$\') ) as costo_cliente','CONCAT(FORMAT(ult_saldo_cliente,2),\'$\') as balance');

        $aColumnsName = array('fecha','pais','destino','billsec','costo_cliente','balance');
        $aColumnsSearch = array('fecha');

        }

         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "cdr_clickbilling";

         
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
        $sWhere = "WHERE id_user = ". $_GET['id_user'] ." AND cdr_clickbilling.billsec > 0 AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') ";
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
                        $sWhere .= $aColumnsSearch[$i]." LIKE '".$_GET['sSearch']."%' OR ";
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

            SELECT COUNT(*) FROM cdr_clickbilling WHERE id_user = ". $_GET['id_user'] ." AND cdr_clickbilling.billsec > 0 AND CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y');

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
?>