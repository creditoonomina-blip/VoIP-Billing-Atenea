<?php 
$this->vista("null");
# =====================================
#            Tabla Historial
# =====================================

    if(isset($_GET['tabla'])) {

    	$desde = $_GET['desde'];
    	$hasta = $_GET['hasta'];

        $tUser = $_GET['grupo_usuario'];

        $aColumns = array('IF( saldo = 0, \'---\', CONCAT(FORMAT(saldo,2),\'$\')) as saldo', ' IF(credito = 0, \'---\', CONCAT(FORMAT(credito,2),\'$\') ) as credito',' IF( pagos = 0, \'---\', CONCAT(FORMAT(pagos,2),\'$\')) as pagos','case tipo_servicio when 1 then \'VoIP\' when 2 then \'Rec. Electronica\' when 3 then \'Giros Vzla\' end as servicio', 'fecha');

        $aColumnsName = array('saldo','credito','pagos','servicio', 'fecha');

        $aColumnsSearch = array('servicio');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "fecha";
         
        /* DB table to use */
        $sTable = "balance_pago";

         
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
        $sOrder = "ORDER BY `balance_pago`.`fecha` DESC";

        /*
         * Filtering
         */
        $sWhere = "WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND iduser = " . $_GET['userpre'];
        if ( isset($_GET['sSearch']) && $_GET['sSearch'] != "" )
        {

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

            SELECT COUNT(*) FROM balance_pago WHERE CAST(fecha AS DATE) >= STR_TO_DATE('{$desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$hasta}','%m/%d/%Y') AND iduser = " . $_GET['userpre'] . "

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