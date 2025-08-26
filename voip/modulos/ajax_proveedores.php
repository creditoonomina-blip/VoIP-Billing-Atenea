<?php if($this->logeado() == true) {

require_once('/var/lib/asterisk/agi-bin/phpagi-2.20/phpagi-asmanager.php');
$this->vista("null");

	#Actualizamos las estadisticas de los proveedores
	$sql = "UPDATE proveedores SET asr = CONCAT(FORMAT((( llamadas_conectadas / llamadas_totales ) * 100),0),\"%\"), acd = CONCAT(FORMAT(( billsec / llamadas_conectadas ),0),\"s\")";
	$this->execMysql($sql);


function conversor( $billsec ) {

	$tiempo_en_segundos = $billsec;
	//$horas = floor( $tiempo_en_segundos / 3600 );
	//$minutos = floor( ( $tiempo_en_segundos - ( $horas * 3600 ) ) / 60);
	$minutos = floor( $tiempo_en_segundos / 60);
	$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
	$min = ceil( $tiempo_en_segundos / 60 );
	//$res = (($horas > 10 ) ? $horas : '0'.$horas) . ":" . (($minutos > 10 ) ? $minutos : '0'.$minutos) . ':' . (($segundos>10) ? $segundos : '0'.$segundos);
	$res = (($minutos > 10 ) ? $minutos : '0'.$minutos) . ':' . (($segundos>10) ? $segundos : '0'.$segundos);
	return $res;

}



function stringCodecs( $codecs ) {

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

    return $codec_data;

}


function escribirProveedor( $proveedores ) {

	$server = '127.0.0.1';
	$user = 'atenea';
	$pass = 'aTEneas0luti.n';
	$asm = new AGI_AsteriskManager();

	$c  = "";
	$addregister = "";

	for ($i=0; $i < count($proveedores); $i++) {

		if( $proveedores[$i]['modo'] == '3' ) { // SIP

			$c .= "\n[". $proveedores[$i]['nombre'] ."]\n";
			$c .= "host = ". $proveedores[$i]['host'] ."\n";
			$c .= "username = ". $proveedores[$i]['user'] ."\n";
			$c .= "user = ". $proveedores[$i]['user'] ."\n";
			$c .= "fromuser = ". $proveedores[$i]['user'] ."\n";
			$c .= "secret = ". $proveedores[$i]['secret'] ."\n";
			$c .= "disallow= all\n";
			$c .= "allow = ".$proveedores[$i]['codecs']."\n";
			$c .= "directmedia = no\n";
			$c .= "context = clickbilling\n";
			$c .= "dtmfmode=RFC2833\n";
			$c .= "insecure=port,invite\n";
			$c .= "nat = ". $proveedores[$i]['nat'] ."\n";
			$c .= "qualify = yes\n";
			$c .= "type = peer\n";
			$c .= "call-limit = ". $proveedores[$i]['calllimit'] ."\n";
			$c .= "description = Proveedor\n";
			$addregister .= "register => ". $proveedores[$i]['user'] .":". $proveedores[$i]['secret'] ."@". $proveedores[$i]['host'] ."\n";

		}

		if( $proveedores[$i]['modo'] == '2' ) { // GATEWAY

			$c .= "\n[". $proveedores[$i]['nombre'] ."]\n";
			$c .= "host = ". $proveedores[$i]['host'] ."\n";
			$c .= "username = ". $proveedores[$i]['nombre'] ."\n";
			$c .= "user = ". $proveedores[$i]['nombre'] ."\n";
			$c .= "fromuser = ". $proveedores[$i]['nombre'] ."\n";
			$c .= "secret = ". $proveedores[$i]['secret'] ."\n";
			$c .= "disallow= all\n";
			$c .= "allow = ".$proveedores[$i]['codecs']."\n";
			$c .= "directmedia = no\n";
			$c .= "context = clickbilling\n";
			$c .= "dtmfmode=RFC2833\n";
			$c .= "insecure=port,invite\n";
			$c .= "nat = ". $proveedores[$i]['nat'] ."\n";
			$c .= "qualify = yes\n";
			$c .= "type = peer\n";
			$c .= "call-limit = ". $proveedores[$i]['calllimit'] ."\n";
			$c .= "description = Proveedor\n";

		}

		if( $proveedores[$i]['modo'] == '1' ) { // IP

			$c .= "\n[". $proveedores[$i]['nombre'] ."]\n";
			$c .= "host = ". $proveedores[$i]['host'] ."\n";
			$c .= "username =\n";
			$c .= "user =\n";
			$c .= "fromuser =\n";
			$c .= "disallow= all\n";
			$c .= "allow = ".$proveedores[$i]['codecs']."\n";
			$c .= "directmedia = no\n";
			$c .= "context = clickbilling\n";
			$c .= "dtmfmode=RFC2833\n";
			$c .= "insecure=port,invite\n";
			$c .= "nat = ". $proveedores[$i]['nat'] ."\n";
			$c .= "qualify = yes\n";
			$c .= "type = peer\n";
			$c .= "call-limit = ". $proveedores[$i]['calllimit'] ."\n";
			$c .= "description = Proveedor\n";

		}
	}

	$writter = fopen("/etc/asterisk/sip_somosclick.conf",'w');
	if( fputs( $writter, ";Atenea 1.5\n". $c ) ) {}
	fclose($writter);

	$writter2 = fopen("/etc/asterisk/sip_somosclick_register.conf",'w');
	if( fputs($writter2, ";Atenea 1.5\n". $addregister ) ) {}
	fclose($writter2);

	if( $asm->connect($server,$user,$pass) )
	{
	      $cmd = $asm->command("sip reload");
	      $asm->disconnect();
	}

}

if( isset($_GET['get_prov']) ) {

	$sql = "SELECT id as clave, nombre, modo, calllimit, host, user, secret, nat, codecs, tarifa FROM proveedores WHERE id = " . $_GET['id'];
	$proveedor = $this->getData($sql, true)[0];
	echo json_encode($proveedor);

}

if( isset($_GET['add_prov']) ) {

	$str_codecs = stringCodecs($_GET);

	if( $_GET['id_m'] == '2' ) { $_GET['host'] = "dynamic"; }


	if( $_GET['id_prov'] != '' ) { // Editando el proveedor

		$sql = "UPDATE `asterisk`.`proveedores` SET `nombre` = '". $_GET['prov_name'] ."', `calllimit` = '". $_GET['call_lim'] ."', `host` = '". $_GET['host'] ."', `user` = '". $_GET['usr_name'] ."', `secret` = '". $_GET['usr_key'] ."', `nat` = '". $_GET['nat_prov'] ."', `codecs` = '". $str_codecs ."', `tarifa` = '". $_GET['tari_com'] ."' WHERE `proveedores`.`id` = " . $_GET['id_prov'];

	} else { // Creando nuevo proveedor

		$sql = "INSERT INTO `asterisk`.`proveedores` (`id`, `nombre`, `modo`, `calllimit`, `host`, `user`, `secret`, `nat`, `codecs`, `num_soporte`, `tipo_funcionamiento`, `tarifa`, `activo`, `iduser`) VALUES (NULL, '". $_GET['prov_name'] ."', '". $_GET['id_m'] ."', '". $_GET['call_lim'] ."', '". $_GET['host'] ."', '". $_GET['usr_name'] ."', '". $_GET['usr_key'] ."', '". $_GET['nat_prov'] ."', '". $str_codecs ."', '', '2', '". $_GET['tari_com'] ."', '1', '1')";
	}

	
	if( $this->execMysql($sql) ) {

		$sql = "SELECT nombre, modo, calllimit, host, user, secret, nat, codecs FROM proveedores";
		$proveedores = $this->getData($sql, true);
		escribirProveedor($proveedores);

		$res = array('mensaje' => 'Proveedor agregado con EXITO!');
		echo json_encode($res);

	} else {

		$res = array('mensaje' => 'Ocurrio un ERROR al ingresar el proveedor!');
		echo json_encode($res);
	} 

}

if( isset($_GET['stats_prov']) ) {

	$sql = "UPDATE proveedores SET llamadas_conectadas = 0, llamadas_totales = 0, billsec = 0, asr = '', acd = '' WHERE id = " . $_GET['id'];

	if( $this->execMysql($sql) ) {

		$res = array('mensaje' => 'Limpieza Exitosa!');
		echo json_encode($res);

	} else {

		$res = array('mensaje' => 'Ocurrio un ERROR al Actualizar Estadisticas!');
		echo json_encode($res);
	}

}

if( isset($_GET['del_prov']) ) {

	$sql = "DELETE FROM proveedores WHERE id = " . $_GET['id'];
	
	if( $this->execMysql($sql) ) {

		$sql = "SELECT nombre, modo, calllimit, host, user, secret, nat, codecs FROM proveedores";
		$proveedores = $this->getData($sql, true);
		escribirProveedor($proveedores);

		$res = array('mensaje' => 'Proveedor ELIMINADO con EXITO!');
		echo json_encode($res);

	} else {

		$res = array('mensaje' => 'Ocurrio un ERROR al elminar el proveedor!');
		echo json_encode($res);
	}

}


if( isset($_GET['activar_prov']) ) {

	$sql = "SELECT activo FROM proveedores WHERE id= " . $_GET['id'];
	$activo = $this->getData($sql, true)[0]['activo'];

	if( $activo == 1 ) { 

		$sql = "UPDATE proveedores set activo = 0 WHERE id=" . $_GET['id']; 
		$noticia = "Proveedor DESACTIVADO con exito!";

	} else { 

		$sql = "UPDATE proveedores set activo = 1 WHERE id=" . $_GET['id']; 
		$noticia = "Proveedor ACTIVADO con exito!";

	}

	if( $this->execMysql($sql) ) { $mensaje = $noticia; } 
	else { $mensaje = "ERROR al desactivar el proveedor!"; }

	$res = array('mensaje' => $mensaje, );
	echo json_encode($res);
}

if( isset($_GET['table_prov']) ) {


	include("getSIPS.php");
	$sql = "SELECT nombre, host, nat, nombre as ip, codecs, asr, acd, id as clave, activo, modo, CONCAT(llamadas_conectadas,'/',llamadas_totales) as conteo, billsec FROM proveedores order by nombre ASC";
	$prov = $this->getData($sql, true);

	for ($i=0; $i < count($prov); $i++) { 

		if(is_array($proveedoresT4)) {

	        $prov[$i]['nombre'] = $proveedoresT4[ $prov[$i]['nombre'] ];
	        $prov[$i]['ip'] = $ipT4[ $prov[$i]['ip'] ];

    	}

	}

	$table = "";
	if( is_array($prov) ) {

	  	for ($i=0; $i < count($prov); $i++) {

	    $table .= "<tr>";
		$table .= "<th scope=\"row\">". $prov[$i]['nombre'] ."</th>"; 
		$table .= "<td>". $prov[$i]['host'] ."</td>";
		$table .= "<td>". $prov[$i]['ip'] ."</td>";
		$table .= "<td>". $prov[$i]['conteo'] ."</td>";
		$table .= "<td><span style=\"font-weight: bold; color: ". ($prov[$i]['asr'] > 30  ? 'green' : 'orange') ."\">". $prov[$i]['asr'] ."</span></td>";
		$table .= "<td><span style=\"font-weight: bold; color: ". ($prov[$i]['acd'] > 100 ? 'green' : 'orange') ."\">". $prov[$i]['acd'] ."</span></b></td>";
		$table .= "<td>". conversor($prov[$i]['billsec']) ."</td>";
		$table .= "<td>". $prov[$i]['nat'] ."</td>";
		$table .="<td>". $prov[$i]['codecs'] ."</td>";
		$table .= "<td><button title=\"". ( $prov[$i]['activo'] == 1 ? 'Desactivar':'Activar') ."\" onclick=\"activeProv(".$prov[$i]['clave'].")\" class=\"btn btn-". ( $prov[$i]['activo'] == 1 ? 'success':'danger') ." btn-sm\"><i class=\"fa fa-". ( $prov[$i]['activo'] == 1 ? 'check':'times') ."\" aria-hidden=\"true\"></i></button> <button title=\"Reset Estadisticas\" onclick=\"delStats(".$prov[$i]['clave'].")\" class=\"btn btn-primary-outline btn-sm\"><i class=\"fa fa-repeat\" aria-hidden=\"true\"></i></button> <button title=\"Ajustes de proveedor\" onclick=\"editProv(".$prov[$i]['clave'].")\" class=\"btn btn-warning-outline btn-sm\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button> <button title=\"Elimniar Proveedor\" onclick=\"delProv(".$prov[$i]['clave'].")\" class=\"btn btn-danger-outline btn-sm\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i></button></td>";
		$table .= "</tr>";

	    }

	} else {

		$table .= "<label class=\"label label-danger\">Sin Proveedores</label>";

	}

    $res = array('table' => $table, );
    echo json_encode($res);

}


}?>