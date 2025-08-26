<?php
//error_reporting(E_ALL);
//ini_set("display_errors",1);
$this->vista("null");

$this->logeado(true);

if(isset($_POST)){

	$paquete = false;
	if(isset($_POST['n_claro'])){

		$_POST['numero'] = $_POST['n_claro'];
		$_POST['operador'] = '14';
		$paquete = true;

	}elseif(isset($_POST['n_tigo'])){

		$_POST['numero'] = $_POST['n_tigo'];
		$_POST['operador'] = '8';
		$paquete = true;


	}elseif(isset($_POST['n_movistar'])){

		$_POST['numero'] = $_POST['n_movistar'];
		$_POST['operador'] = '19';
		$paquete = true;

 	}else{

		$_POST['numero'] = $_POST['n_recarga'];
		unset($_POST['n_recarga']);	
		$_POST['monto'] = $_POST['monto_recarga'];
		unset($_POST['monto_recarga']);
	}

	if(!isset($_POST['numero'])){
		//die('Error.');
	}


		if($paquete==true){
			$paqueteData = $this->getData("SELECT * FROM paqueticos WHERE id = '".$_POST['paquete']."'",true);
			if(isset($paqueteData))foreach ($paqueteData as $key => $value){$paqueteData[0]=$paqueteData[$key];}
			$montoRecarga = $paqueteData[0]['precio'];
			$utildiadExtra = $paqueteData[0]['utilidad'];
			$paqueteCode = $paqueteData[0]['codigo'];
		}else{ 
			$montoRecarga = $_POST['monto'];
			$utildiadExtra = 0;
		}


	$userPercent = $this->getData("SELECT 'porcentaje',porcentaje FROM plan_recargas_electronicas WHERE id=".$this->sessionGet('plan_electronicas'))['porcentaje'];
	


	if($montoRecarga > $this->getData("SELECT 'be',balance_electronica FROM usuarios WHERE id=".$this->sessionGet('id'))['be']){
		die(json_encode(array('mensaje'=>"No tiene saldo suficiente para realizar esta recarga")));
	}
	
	$data = $_POST;
	$data['usuario'] = $this->sessionGet('id');
	$data['estado'] = "En proceso";

	if( $paquete == true ) {

		$sql = "INSERT INTO recargas (id, usuario, numero, monto, utilidad_admin, operador, fecha, estado, respuesta, ipclient, iduser) VALUES (NULL, '". $data['usuario'] ."', '". $_POST['numero'] ."', '". $montoRecarga ."', '". $utildiadExtra ."', '". $data['operador'] ."', CURRENT_TIMESTAMP, 'En proceso', '0', '', '". $data['usuario'] ."'); ";
		$this->execMysql($sql);

	} else { $this->insertData($data,'recargas'); }

	# Buscamos el último id de la recarga realizada
	$sql = "SELECT id as clave FROM `recargas` WHERE usuario = '". $this->sessionGet('id') ."' ORDER BY `id` DESC LIMIT 1";
	$last_id = $this->getData($sql, true)[0];

	if( $bemovil = new Bemovil() ) {

		$valorPorcentajeU = $montoRecarga * $userPercent; 
		$valorPorcentajeA = $montoRecarga * $bemovil->porcentaje;
		$respuesta['mensaje'] = " Sin respuesta.";
		$respuesta['result'] = "-1";
		
		if($paquete==true) { $respuesta = $bemovil->compraPaquete($this->sessionGet("id").'.'.$last_id['clave'],$_POST['numero'],$_POST['operador'],$paqueteCode); }
		else { $respuesta = $bemovil->recarga($this->sessionGet("id").'.'.$last_id['clave'],$_POST['numero'],$_POST['operador'],$_POST['monto']); }
 
		if($respuesta['result']!= "0" ) {

			$utilidad = $valorPorcentajeA - $valorPorcentajeU;
			$utilidad += $utildiadExtra;
			$this->execMysql("UPDATE usuarios SET balance_electronica = balance_electronica-$montoRecarga WHERE id =".$this->sessionGet("id"));

			$saldoActual = $bemovil->consultaSaldo();
			$this->execMysql("UPDATE config SET value = '$saldoActual' WHERE name='bolsa_bemovil'");

			$respuesta['mensaje'] = str_replace("'", "\"", $respuesta['mensaje']);

		} else { $utilidad = 0; }

		$sql = "UPDATE recargas SET estado = '{$respuesta['mensaje']}', respuesta='". $respuesta['result'] ."', utilidad_admin=$utilidad, ipclient = '". $this->getIp() ."' WHERE id = '". $last_id['clave'] ."' AND usuario = ". $this->sessionGet('id');
		$this->execMysql($sql);
		echo json_encode( array('mensaje'=>$respuesta['mensaje']) );

	} else {

		$this->execMysql("UPDATE recargas SET estado = 'El servicio de recargas no se encuentra disponible temporalmente.', utilidad_admin=0 WHERE id = '". $last_id['clave'] ."'");
		echo json_encode( array('mensaje'=>'El servicio de recargas no se encuentra disponible temporalmente.') );
	
	}

}

?>