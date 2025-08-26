<?php

$this->nombreModulo = "Pagos";
if ($this->logeado(true)) {

	if($this->isUser(1,2)){

		$this->Vista("pagos_admin");


		//========================================================================
		//		Aprueba las recargas y recarga a los usuarios
		//========================================================================

		if (isset($_GET['ap'])) {

			$campos = "";
			$datos=explode("|", $_GET['ap']);
			$validarRec = $this->getData("SELECT id, saldo, credito, pagos, iduser from `asterisk`.`balance_pago` where `balance_pago`.`id` = '{$datos[0]}'",FULLROWS);
			
			if ( $validarRec[$datos[0]]['saldo'] != '0' && $validarRec[$datos[0]]['credito'] != '0' ) { // Aprobamos un Credito

				$campos = "balance=(balance + '{$validarRec[$datos[0]]['saldo']}'), credito = (credito + '{$validarRec[$datos[0]]['credito']}'), ultimo_saldo = (balance + '{$validarRec[$datos[0]]['saldo']}'), saldo_notificado=0";

			} /* if ( $validarRec[$datos[0]]['saldo'] != '0' && $validarRec[$datos[0]]['pagos'] != '0' ) { // Aprobamos un Pago Contado

				$campos = "balance=(balance + '{$validarRec[$datos[0]]['saldo']}')";

				// Actualiza contabilidad SomosClick (contable)
				(($this->sessionGet('id') == 1) ? $this->contable($validarRec[$datos[0]]['saldo'],$validarRec[$datos[0]]['iduser'],"Pago Contado") : '');
			} */

			//die("UPDATE usuarios SET $campos WHERE id='{$validarRec[$datos[0]]['iduser']}'");

			$this->execMysql("UPDATE usuarios SET $campos WHERE id='{$validarRec[$datos[0]]['iduser']}'");
			$this->execMysql("UPDATE `asterisk`.`balance_pago` SET estado ='1' WHERE `balance_pago`.`id` = '{$datos[0]}'");


            $d = $this->getData("SELECT 0 as id,balance,credito,tlf,nombre,correo FROM usuarios WHERE id='{$validarRec[$datos[0]]['iduser']}';",true)[0];


	        $saldo = number_format($d['balance'],2);
	        $credito = number_format($d['credito'],2);
	        $value = number_format($validarRec[$datos[0]]['saldo'],2);
	        $nombre = $d['nombre'];

	        $headMsj = "Estimado, <b>$nombre</b>";


	        $mensaje = "SomosClick le informa que se ha aprobado un credito de $value\$, Su saldo:$saldo\$ con un credito de:$credito\$";
	        $numero = $d['tlf'];

       		$this->sendSMS($numero,$mensaje);
       		$this->email_simple($d['correo'],$mensaje,$headMsj,"Credito aprobado","info@somosclick.com");
       		//$this->redirect("?pagos_admin");
		}

		//========================================================================
		//		Elimina las entradas no aprobadas por el Administrador
		//========================================================================

		if (isset($_GET['re'])) { 

			$datos=explode("|", $_GET['re']);

			$this->execMysql("UPDATE `asterisk`.`balance_pago` SET estado ='-1' WHERE `balance_pago`.`id` = '{$datos[0]}'");
			$this->redirect("?pagos_admin");
		}

		//========================================================================
		//					Mostrar Registros Al sistema (ADMIN)
		//========================================================================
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

				if(isset($_GET['filter']) AND !empty($_GET['filter'])){
					$filtr = $_GET['filter'];
				}
				
				# Total VoIP
				$sql = "SELECT FORMAT(SUM(balance_pago.pagos),2) as 'total' FROM balance_pago,usuarios WHERE tipo_servicio = 1 AND balance_pago.iduser = usuarios.id AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND estado='1' AND usuarios.superior = '{$this->sessionGet('id')}'";
				$this->totalVoIP = $this->getData($sql, true);

				# Total Electronicas
				$sql = "SELECT FORMAT(SUM(balance_pago.pagos),2) as 'total' FROM balance_pago,usuarios WHERE tipo_servicio = 2 AND balance_pago.iduser = usuarios.id AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND estado='1' AND usuarios.superior = '{$this->sessionGet('id')}'";
				$this->totalElectronicas = $this->getData($sql, true);

				# Total Giros
				$sql = "SELECT FORMAT(SUM(balance_pago.pagos),2) as 'total' FROM balance_pago,usuarios WHERE tipo_servicio = 3 AND balance_pago.iduser = usuarios.id AND CAST(fecha AS DATE) >= STR_TO_DATE('{$this->desde}','%m/%d/%Y') AND CAST(fecha AS DATE) <= STR_TO_DATE('{$this->hasta}','%m/%d/%Y') AND estado='1' AND usuarios.superior = '{$this->sessionGet('id')}'";
				$this->totalGiros = $this->getData($sql, true);


		}

	}

?>
