<?php
$this->vista("null");

function getCodecs( $codecs ) {

    if( $codecs == 'ulaw;alaw;gsm;g723;g726;g729' OR $codecs == 'g729;g723;g726;gsm;ulaw;alaw') {

        return 'Todos';

    } else {

        return $codecs;

    }

}

function getLast( $ms ) {

    if( $ms <= 0 ){

        return '<i title="'. $ms .'ms" style="color: red;" class="fa fa-rss" aria-hidden="true"></i>';
    }
    if( $ms > 0 && $ms < 500 ){

        return '<i title="'. $ms .'ms" style="color: #35CE25;" class="fa fa-rss" aria-hidden="true"></i>';
    }
    if( $ms > 500 ){

        return '<i title="'. $ms .'ms" style="color: orange;" class="fa fa-rss" aria-hidden="true"></i>';

    }

}

function actionButtons( $id ) {

    $button = "<button title=\"Editar\" onclick=\"sipEdit(". $id .");\" id=\"sipEdit\" class=\"btn btn-warning-outline btn-sm\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button>&nbsp";
    $button .= "<button title=\"Eliminar\" onclick=\"sipDel(". $id .");\" id=\"sipDel\" class=\"btn btn-danger-outline btn-sm\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i></button>";

    return $button;

}


    if( isset($_GET['info']) ) {

        $sql = "SELECT (SELECT nombre FROM tipo_usuarios WHERE tipo_usuarios.id_grupo = usuarios.id_grupo) as tipo, nombre, usuario, correo, tlf, direccion, departamento, municipio, activo, fecha_registro, ultima_vez, modificado, online, balance, credito, balance_electronica, credito_electronica, deuda_giros, min_free, (SELECT nombre FROM grupos_tarifa WHERE id = usuarios.tarifa) as tarifa, (SELECT nombre from grupos_enrutamiento WHERE id = usuarios.enrutamiento) as ruta, (SELECT descripcion FROM plan_recargas_electronicas WHERE id = usuarios.plan_electronicas) as plan_elec, datos_actuales, robot_detect, imagen FROM usuarios WHERE id = " . $_GET['id'];
        $data = $this->getData($sql, true)[0];

        $sql = "SELECT CONCAT('900',id) as callsip, name, ipaddr, port, host, secret, `call-limit` FROM pkg_sip WHERE id_user = " . $_GET['id'];
        $sip = $this->getData($sql, true);

        $res = array('user' => $data, 'sip' => $sip );
        echo json_encode($res);

    }

    if( isset($_GET['rec_elect']) ) {

        $nota = ( isset($_GET['notarecargaelect']) ? $_GET['notarecargaelect'] : 'S/N' );
        $id = $_GET['idrecarga'];
        $auxCredit = "";
        $auxBalance = "";
        $pagoBalance = "";
        $s = 0;
        $sqlProcentaje = "SELECT plan_recargas_electronicas.porcentaje FROM usuarios, plan_recargas_electronicas WHERE usuarios.plan_electronicas = plan_recargas_electronicas.id AND usuarios.id =" . $id;
        $porElect = $this->getData($sqlProcentaje, true)[0];
        $m = $_GET['recarga_elec'];
        $e = ($_GET['recarga_elec'] * $porElect['porcentaje']) + $_GET['recarga_elec'];


        switch ($_GET['detailed']) {

            case '1':

                $s = $m;
                $pagoBalance = "saldo, pagos";
                $modPago = "contado";
                $auxBalance = "balance_electronica = balance_electronica+$e";

                break;

            case '2':

                $s = $m;
                $pagoBalance = "saldo, credito";
                $auxBalance="balance_electronica = balance_electronica+$e, credito_electronica=credito_electronica+$m";
                $modPago = "Credito";

                break;

            case '3':

                $pagoBalance = "saldo, pagos";
                $modPago = "pagoCredito";
                $auxBalance = "credito_electronica = credito_electronica-$m";

                break;
        }


        $sql = "UPDATE usuarios SET $auxBalance WHERE id=$id LIMIT 1";
        if( $this->execMysql($sql) ) {

            $sql = "INSERT INTO balance_pago($pagoBalance, estado, nota, tipo_servicio, iduser) VALUES($s, $m, '1', '$nota', 2, $id)";
            if( $this->execMysql($sql) ) {

                $usr = $this->getData("SELECT 'n', nombre FROM usuarios WHERE id = '$id' LIMIT 1")['n'];

                switch ( $modPago ) {

                    case 'pagoCredito':
                        $msn = "Se ha registrado un pago de Recarga Electronica a credito a <b>$usr</b> de $<b>".number_format($m,2)."</b>";
                        break;

                    case 'Credito':
                        $msn = "Se ha generado un credito para Recarga Electronica a <b>$usr</b> de $<b>".number_format($e,2)."</b>";
                        break;

                    case 'contado':
                       $msn = "Se ha registrado una Recarga Electronica de contado a <b>$usr</b> de $<b>".number_format($e,2)."</b>";
                        break;
                    
                }


            }

        }

        $res = array('mensaje' => $msn, );
        echo json_encode($res);


    }

    if( isset($_GET['editSipSave']) ) {

        //Creamos el string de los codecs
        $codecs = array(0 => 'g729', 1 => 'g723', 2 => 'g726', 3 => 'gsm', 4 => 'ulaw', 5 => 'alaw');
        $codec_data = "";
        $res="";

        for ($i=0; $i < count($codecs) ; $i++) { if( isset($_GET[ $codecs[$i] ]) ) $codec_data .= $codecs[$i].";"; }
        $codec_data = trim($codec_data, ";");

        if( $_GET['iphost'] == '' ) $host = 'dynamic';
        else $host = $_GET['iphost'];
        
        $sql = "UPDATE `asterisk`.`pkg_sip` SET `host` = '". $host ."', `nat` = '". $_GET['edit_nat_sip'] ."', `secret` = '". $_GET['secret_sip'] ."', `allow` = '". $codec_data ."', `call-limit` = '". $_GET['edit_call_limit'] ."' WHERE `pkg_sip`.`id` = " . $_GET['id_sip_edit'];

        if( $this->execMysql($sql) ) $res = array('mensaje' => 'Sip Editado Con Exito!'); 
        else $res = array('mensaje' => 'Error al EDITAR el SIP');


    }

    if( isset($_GET['sipEditar']) ) {

        $edit_sip = false;
        $sql = "SELECT id as clave, name as sip, secret, nat, allow, `call-limit` as llamada, host FROM `pkg_sip` where id = " . $_GET['idEdit'];
        $sip = $this->getData($sql, true)[0];

        if( $sip['host'] == 'dynamic' ) { $edit_sip = true; }

        $res = array('res' => $sip, 'edit' => $edit_sip );
        echo json_encode($res);

    }

    if( isset($_GET['rec_voip']) ) {

        if( isset($_GET['recarga']) && $_GET['recarga'] != "" ) {


            function quitar( $variable ) {

                $sig[]='.';
                $sig[]=',';
                return str_replace($sig,'',$variable);

            }

            $nota = ( isset($_GET['notarecarga']) ? $_GET['notarecarga'] : 'S/N' );
            $m = quitar($_GET['recarga']);
            $id = $_GET['idrecarga'];
            $auxCredit = "";
            $auxBalance = "";
            $pagoBalance = "";
            $s = 0;

            switch ($_GET['detailed']) {

                case '1':

                    $s = $m;
                    $pagoBalance = "saldo, pagos";
                    $modPago = "contado";
                    $auxBalance = "balance = balance+$m";

                    if( $_GET['id_contable'] == 1 ) {

                    	$this->contable($m,$id, "Pago Contado"); } // Actualiza la informacion al sistema contable de SomosClick S.A.S

                    break;

                case '2':

                    $s = $m;
                    $pagoBalance = "saldo, credito";
                    $auxBalance="balance = balance+$m, credito=credito+$m";
                    $modPago = "Credito";

                    break;

                case '3':

                    $pagoBalance = "saldo, pagos";
                    $modPago = "pagoCredito";
                    $auxBalance = "credito = credito-$m";

                    if( $_GET['id_contable'] == 1 ) {
                    	
                    $this->contable($m,$id,"Pago Credito"); } // Actualiza la informacion al sistema contable de SomosClick S.A.S

                    break;
            }


            $sql = "UPDATE usuarios SET ultimo_saldo=balance+$m, saldo_notificado=0, $auxBalance WHERE id=$id LIMIT 1";
            if( $this->execMysql($sql) ) {

                $sql = "INSERT INTO balance_pago($pagoBalance, estado, nota, tipo_servicio, iduser) VALUES($s, $m, '1', '$nota', 1, $id)";
                if( $this->execMysql($sql) ) {

                    $usr = $this->getData("SELECT 'n', nombre FROM usuarios WHERE id = '$id' LIMIT 1")['n'];

                    switch ( $modPago ) {

                        case 'pagoCredito':
                            $msn = "Se ha registrado un pago de credito a <b>$usr</b> de $<b>".number_format($m,2)."</b>";
                            break;

                        case 'Credito':
                            $msn = "Se ha generado un credito a <b>$usr</b> de $<b>".number_format($m,2)."</b>";
                            break;

                        case 'contado':
                           $msn = "Se ha registrado una recarga de contado a <b>$usr</b> de $<b>".number_format($m,2)."</b>";
                            break;
                        
                    }


                }

            }

            $res = array('mensaje' => $msn, );
            echo json_encode($res);

        }
        
    }


    if( isset($_GET['rep_giros']) ) {


        $sql = "UPDATE usuarios SET deuda_giros = deuda_giros - " . $_GET['pago_giro'] . " WHERE id=" . $_GET['id_user_giro'];
        if( $this->execMysql($sql) ) {

            $sql = "INSERT INTO `asterisk`.`balance_pago` (`id`, `saldo`, `credito`, `pagos`, `estado`, `nota`, `tipo_servicio`,`fecha`, `iduser`) VALUES (NULL, '0', '0', '". $_GET['pago_giro'] ."', '1', 'Pago de giros y/o transferencias vzla', 3, CURRENT_TIMESTAMP, '". $_GET['id_user_giro'] ."')";
            if( $this->execMysql($sql) ){ $msn = "Giro descargado!"; }

            $res = array('mensaje' => $msn );
            
        }

        echo json_encode($res);

    }


	//Datos del cliente
	if( isset($_GET['recdata']) ) {

		$sql = "SELECT id as clave, nombre, balance, credito, balance_electronica, credito_electronica, ROUND(deuda_giros) as deuda_giros FROM usuarios WHERE id = " . $_GET['id'];
		$user = $this->getData($sql, true)[0];
        $sql = "SELECT saldo, DATE(fecha) as fecha, TIMESTAMPDIFF(DAY, fecha, CURDATE()) AS tiempo FROM balance_pago WHERE saldo > 0 AND iduser = ". $_GET['id'] ." ORDER BY fecha DESC LIMIT 1";
        $saldo = $this->getData($sql, true)[0];
        $res = array('user' => $user, 'saldo' => $saldo);
        echo json_encode($res);
	}
    //creamos el nuevo SIP
    if( isset($_GET['sip']) ) {

        //Creamos el string de los codecs
        $codecs = array(0 => 'g729', 1 => 'g723', 2 => 'g726', 3 => 'gsm', 4 => 'ulaw', 5 => 'alaw');
        $codec_data = "";
        $res="";
        for ($i=0; $i < count($codecs) ; $i++) { 

            if( isset($_GET[ $codecs[$i] ]) ) {
                $codec_data .= $codecs[$i].";";
            }
        }
        $codec_data = trim($codec_data, ";");

        $sql = "SELECT nombre FROM usuarios WHERE id=" . $_GET['id'];
        $name = $this->getData($sql, true)[0]['nombre'];

        $secret = (isset($_GET['secret_sip']) ? $_GET['secret_sip'] : '');
        $host = (isset($_GET['iphost']) ? $_GET['iphost'] : 'dynamic');

        $sql = "INSERT INTO `pkg_sip` (`id`, `id_user`, `name`, `ipaddr`, `port`, `regseconds`, `defaultuser`, `fullcontact`, `regserver`, `useragent`, `lastms`, `host`, `type`, `context`, `permit`, `deny`, `secret`, `md5secret`, `remotesecret`, `transport`, `dtmfmode`, `directmedia`, `nat`, `callgroup`, `pickupgroup`, `language`, `disallow`, `allow`, `insecure`, `trustrpid`, `progressinband`, `promiscredir`, `useclientcode`, `accountcode`, `setvar`, `callerid`, `amaflags`, `callcounter`, `busylevel`, `allowoverlap`, `allowsubscribe`, `videosupport`, `maxcallbitrate`, `rfc2833compensate`, `mailbox`, `session-timers`, `session-expires`, `session-minse`, `session-refresher`, `t38pt_usertpsource`, `regexten`, `fromdomain`, `fromuser`, `qualify`, `defaultip`, `rtptimeout`, `rtpholdtimeout`, `sendrpid`, `outboundproxy`, `callbackextension`, `timert1`, `timerb`, `qualifyfreq`, `constantssrc`, `contactpermit`, `contactdeny`, `usereqphone`, `textsupport`, `faxdetect`, `buggymwi`, `auth`, `fullname`, `trunkname`, `cid_number`, `callingpres`, `mohinterpret`, `mohsuggest`, `parkinglot`, `hasvoicemail`, `subscribemwi`, `vmexten`, `autoframing`, `rtpkeepalive`, `call-limit`, `g726nonstandard`, `ignoresdpversion`, `allowtransfer`, `dynamic`) VALUES (NULL,".$_GET['id'].", '".$_GET['name_sip']."', '', 0, NULL, '".$_GET['name_sip']."', NULL, NULL, NULL, 0, '".$host."', 'friend', 'clickbilling', NULL, NULL, '".$secret."', NULL, NULL, NULL, 'rfc2833', 'yes', '".$_GET['nat_sip']."', NULL, NULL, 'es', 'all', '".$codec_data."', 'port,invite', NULL, NULL, NULL, NULL, NULL, NULL, '\"". $name ."\" <".$_GET['name_sip'].">', NULL, NULL, NULL, NULL, 'yes', 'no', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dynamic', '".$_GET['name_sip']."', 'yes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ".$_GET['demo3'].", NULL, NULL, NULL, 'yes');";

        if( $this->execMysql($sql) ) {
            $res = array('mensaje' => 'Sip Creado Con Exito!');
        } else { $res = array('mensaje' => 'Error al crear el SIP!'); }

    }

    //Eliminamos el SIP
    if( isset($_GET['DelSip']) ) {

        $id = $_GET['id'];
        $sql = "DELETE FROM pkg_sip WHERE id= " . $id;

        if($this->execMysql($sql)) {
            $res = array('mensaje' => 'Sip elimnado con exito!');
        } else { $res = array('mensaje' => 'Error al eliminar la cuenta!'); }

        echo json_encode($res);

    }

    if( isset($_GET['sipid']) ) {

        //Buscamos el id del SIP
        $sql = "SELECT (id + 1) as sip FROM pkg_sip ORDER BY id DESC LIMIT 1";
        $id = $this->getData($sql, true)[0];
        $sip = SIP_STRING . intval($id['sip']);

        $userId = $_GET['id'];
        $sql = "SELECT lastms, name, secret, ipaddr, port, useragent, allow, host, id as clave FROM `pkg_sip` WHERE id_user =".$userId;
        $sipData = $this->getData($sql, true);

        if( is_array($sipData) ) {

            $html = "<table class=\"table table-condensed\"><thead><tr><th> </th> <th>Cuenta</th> <th>Clave</th> <th>IP</th> <th>Host</th> <th>Equipo</th> <th>Codecs</th> <th>-</th> </tr></thead><tbody>";

            for ($i=0; $i < count($sipData) ; $i++) {
            
            $html .= "<tr> <td>".getLast($sipData[$i]['lastms'])."</td> <td>".$sipData[$i]['name']."</td> <td>".$sipData[$i]['secret']."</td> <td>".$sipData[$i]['ipaddr']."</td> <td>".$sipData[$i]['host']."</td> <td>".$sipData[$i]['useragent']."</td> <td>".getCodecs($sipData[$i]['allow'])."</td> <td>".actionButtons($sipData[$i]['clave'])."</td> </tr>";
            }

            $html.= "</tbody></table>";

        } else $html = "<label class=\"label label-danger\"> El ususario no tiene cuentas asociadas </label>";

        $sql = "SELECT nombre FROM usuarios WHERE id=" . $userId;
        $name = $this->getData($sql, true)[0]['nombre'];

        $links = array(
            'count'=>count($sipData),
            'user'=>md5($userId."ATASECUREsc01"),
        );

        $res = array('sip' => $sip, 'tabla' => $html, 'name' => $name,'links'=>$links);
        echo json_encode($res);

    }

    # Nuevo usuario
    if( isset($_GET['add']) ) {

        if( isset($_GET['usuario'] ) AND isset($_GET['pass']) ) {

            if( isset($_FILES['avatar']) AND $_FILES['avatar'] != '' ) {

                ((isset($_GET['dominio'])) ? $_FILES['avatar']['name'] = 'images/avatar/'.$_GET['dominio'].'.png' : $_FILES['avatar']['name'] = 'images/avatar/'.$_FILES['avatar']['name'].'.png' );

                if($_FILES['avatar']['type'] == "image/png") {

                    if(copy($_FILES['avatar']['tmp_name'], $_FILES['avatar']['name']) == false) {

                        unset($_FILES);
                        unset($_GET['dominio']);
                    }

                } else {

                    unset($_FILES);
                    unset($_GET['dominio']);
                }
            }

            $clave = md5( SECURITY_SALT . $_GET['pass'] );
            $queryInsert = "INSERT INTO `asterisk`.`usuarios` (`id`, `id_grupo`, `nombre`, `usuario`, `clave`, `correo`, `tlf`, `direccion`, `departamento`, `Municipio`,`activo`, `fecha_registro`, `ultima_vez`, `modificado`, `key_activa`, `online`, `moneda`, `tarifa`, `enrutamiento`, `plan_electronicas`,`superior`, `SUPERUSER`, `iduser`, `credito_activo`, `imagen`, `domino`) VALUES (NULL, '{$_GET['tipo']}', '{$_GET['nombre']}', '{$_GET['usuario']}', '{$clave}', '{$_GET['mail']}', '{$_GET['phone']}', '{$_GET['direccion']}', '{$_GET['departamento_user']}', '{$_GET['municipio_user']}', '{$_GET['estado']}', CURRENT_TIMESTAMP, NULL, '', '', '', '', '{$_GET['tarifa']}', '".( $this->isUser(2) ? $this->sessionGet('enrutamiento') : $_GET['ruta'] )."', '". $_GET['plan_electronicas'] ."' , '{$this->sessionGet('id')}', '0', '{$this->sessionGet('id')}', '0', ".( (isset($_FILES['avatar'])) ? "'".$_FILES['avatar']['name']."'" : "'images/sc.png'" )." , " . ((isset( $_GET['dominio'] )) ? "'{$_GET['dominio']}'" : "'N/A'") . ");";

            
            if( $this->execMysql($queryInsert) ) {
                $res = array('mensaje' => 'Usuario creado con exito!');
            } else $res = array('mensaje' => 'Error al crear usuario, revisar los datos!');
            echo json_encode($res);
        }
    }

    # Eliminamos al usuario
    if( isset($_GET['del']) ) {

        $id = $_GET['id'];
        $ux = ($this->isUser(1) ? "1" : "'".$this->sessionGet("id")."'");
        $delQry = "DELETE FROM usuarios WHERE id='".$id."' AND $ux;";
        $delQrySup = "DELETE FROM usuarios WHERE superior='".$id."';";
        $countQSup = $this->getData("SELECT * FROM usuarios WHERE superior='".$id."'", true);
        $tipoUserDel = $this->getData("SELECT id_grupo as 'n' FROM usuarios WHERE id='".$id."'",FULLROWS);

        # ELIMINO LAS CUENTAS SIP
        $sql = "DELETE FROM pkg_sip WHERE id_user = " . $id;
        $this->execMysql( $sql );


        # ELIMINO LOS CLIENTES DEL RESELLER (REVISAR!!!!!!!!!!)
        if(is_array( $countQSup['u'] )) {

            if ($this->execMysql($delQrySup)){
                $res = array('mensaje' => 'Usuario elimnado con exito!');
            }else { $res = array('mensaje' => 'Error al eliminar el Usuario!'); }

        }

        # ELIMINO EL CLIENTE
        if($this->execMysql($delQry)){
            $res = array('mensaje' => 'Usuario elimnado con exito!');
        }else { $res = array('mensaje' => 'Error al eliminar el Usuario!'); }

        echo json_encode($res);
        
    }

    if( isset($_GET['magic'])) {

        $id = $_GET['id'];
        $tabla = "";
        $sql = "SELECT prefix as regla, reemplazo, id as clave FROM `reglas_marcado` where iduser = " . $id;
        $datos = $this->getData($sql, true);


        if( is_array($datos)) {

            for ($i=0; $i < count($datos); $i++) {

            $tabla .= "<tr> 
                        <th scope=\"row\">". $datos[$i]['regla'] ."</th> 
                        <td><i class=\"fa fa-long-arrow-right\" aria-hidden=\"true\"></i></td>
                        <td>". $datos[$i]['reemplazo'] ."</td>
                        <td><button title=\"Eliminar\" onclick=\"magicDel(". $datos[$i]['clave'] .");\" id=\"magicDel\" class=\"btn btn-danger-outline btn-sm\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i></button></td>
                    </tr>";

            }

        } else { $tabla .= "Sin Datos"; }

        $res = array('tabla' => $tabla, 'res' => 'ok');
        echo json_encode($res);

    }

    if( isset($_GET['magicAdd'])) {

        if( isset($_GET['magic_regla']) AND isset($_GET['magic_rem']) ) {

            $id = $_GET['id'];
            $sql = "INSERT INTO `asterisk`.`reglas_marcado` (`id`, `usuario`, `prefix`, `reemplazo`, `activo`, `iduser`) VALUES (NULL, '".$id."', '".$_GET['magic_regla']."', '".$_GET['magic_rem']."', '1', '".$id."')";
            if( $this->execMysql($sql) ) {

                $res = array('mensaje' => 'Regla agregada con exito!');

            } else {

                $res = array('mensaje' => 'Ocurrio un ERROR al agregar la regla!');
            }

            echo json_encode($res);

        }
    }

    if( isset($_GET['magicDel'])) {


        $id = $_GET['id'];
        $sql = "DELETE FROM `asterisk`.`reglas_marcado` WHERE `reglas_marcado`.`id` = ". $id;
        if($this->execMysql($sql)) {

            $res = array('mensaje' => 'Regla agregada con exito!');

        } else { $res = array('mensaje' => 'Ocurrio un ERROR al ELIMINAR la regla!'); }

        echo json_encode($res);

    }

# =====================================
#            Tabla de usuarios
# =====================================

    if(isset($_GET['tabla'])) {

        $tUser = $_GET['grupo_usuario'];

        $aColumns = array('(SELECT lastms from pkg_sip WHERE pkg_sip.id_user = usuarios.id ORDER BY lastms DESC LIMIT 1) as sip', 'usuarios.nombre as nombre', 'usuarios.id as id', 'balance', 'credito', 'deuda_giros as giros','balance_electronica as b_elec', 'credito_electronica as c_elec','tipo_usuarios.nombre as tipo', '(SELECT nombre FROM `grupos_enrutamiento` WHERE grupos_enrutamiento.id = usuarios.enrutamiento) as ruta','CONCAT(departamento,\' - \',municipio) as departamento', 'activo');

        $aColumnsName = array('sip','nombre','id','balance', 'credito', 'b_elec', 'c_elec','giros', 'ruta','tipo','departamento','activo');
        $aColumnsSearch = array('usuarios.nombre', 'tipo_usuarios.nombre', 'departamento');
         
        /* Indexed column (used for fast and accurate table cardinality) */
        $sIndexColumn = "nombre";
         
        /* DB table to use */
        $sTable = "usuarios, tipo_usuarios";

         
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
        $sOrder = "ORDER BY usuarios.nombre ASC";

        /*
         * Filtering
         */
        $sWhere = "WHERE usuarios.superior = ". $tUser ." AND usuarios.id != 1 AND usuarios.id_grupo != 5 AND tipo_usuarios.id_grupo = usuarios.id_grupo ";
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

            SELECT COUNT(*) FROM usuarios WHERE superior = ". $tUser ." AND SUPERUSER != 1 AND usuarios.id_grupo != 5;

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