<?php
class Bemovil{

		private $usuario = 'ggp-admin'; // USUARIO BEMOVIL
		private $contrasena = '20AdH5DzG1W'; // CLAVE BEMOVIL
		public $soap = null;
		public $debug = false;
		public $porcentaje = 0.075;


#-----------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------
		/*
			PERSONALIZAR MENSAJES DE ERROR.
		*/
		public $errorCodes = array(    
			'100'=>'Rechazo del operador',
			//'101'=>'Credenciales inválidas',
			'101'=>'Error del sistema, por favor intente de nuevo más tarde',
			'104'=>'Valor/Paquete no valido',
			'110'=>'Opción no valido',
			'112'=>'Móvil invalido',
			'114'=>'Operador no valido',
			'115'=>'Usuario/Operador inactivo',
			//'116'=>'Saldo insuficiente para la transacción',
			'116'=>'Por Favor llamar al proveedor del servicio',
			'116'=>'Transacción no disponible por el momento',
			'117'=>'Solo se permite vender a la misma línea después de 30 segundos'
		);

#-----------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------
		/*

		PARAMETROS PARA MENSAJES

			$estado = (1) indica que la recarga fue exitosa (0) es error
			$cantidad =  cantidad de transacciones realizadas 
			$fecha =  Fecha
			$hora =  Hora
			$idRef =  Id de transacción de bemovil
			$numero =  Móvil
			$monto =  monto 


			$operador =  Operador SOLO PARA RECARGAS
			$producto =  Operador SOLO PARA PAQUETES
		*/
#-----------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------
		# Personalizar mensaje de recarga exitosa                  ¡¡¡USAR COMILLAS SIMPLES!!!
		#private $msjeRecarga = 'Recarga por $monto realizada exitosamente. REF:$idRef';
#-----------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------
		# Personalizar mensaje de compra de paquete exitosa        ¡¡¡USAR COMILLAS SIMPLES!!!
		#private $msjePaquete = 'Compra de $producto por $monto realizada exitosamente. REF:$idRef';
#-----------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------
	
	function  __construct(){

		try {
			ini_set('default_socket_timeout', 25);

    		$this->soap = new SoapClient('http://10.255.255.2:7072/wsbemovil?wsdl', array("timeout" => 15,"connecttimeout" => 15,"timeout" => 15));
    		ini_set('default_socket_timeout', 60);
		} catch ( SoapFault $e ) { // Do NOT try and catch "Exception" here
		    	return false;
		}
		$this->soap->sendRequest = false;
		$this->soap->formatXML = true;
	}

	function consulta($param) {

		$res = $this->soap->consulta(
			array(
			   'opcion' => $param,
			   'usuario' => $this->usuario,
			   'contrasena' => $this->contrasena
			)
		);

		if(isset($res->result)) {

			//if($param=="21"){$this->printDebug($res);}
			//if($param=="22"){$this->printDebug($res);}
			$result = explode("|", $res->result);
			if(isset($result[1]) && isset($this->errorCodes[$result[1]])){
				$this->printDebug($res);
				return $this->errorCodes[$result[1]];	
			}else 
				return $result[count($result)-1];
		} else {

			//$this->printDebug($res);	
		} 
	}


	function recarga($internalID,$num,$operador,$monto) {

		
		$res = $this->soap->recarga(
			array(
				'operador' => $operador,
				'movil' => $num,
				'valor' => $monto,
				'usuario' => $this->usuario,
				'contrasena' => $this->contrasena,
				'transactionId' => $internalID
			)
		);

		$res = $this->procesarResultado($res,'recarga');
		return $res;

	}

	function compraPaquete($internalID,$num,$operador,$paquete) {

		if($operador == '8' || $operador == 'tigo') { // TIGO

			$metodo="paquetigo";
			$operador = '8';

		}elseif($operador == '14' || $operador == 'claro') { // CLARO

			$metodo="paqueclaro";
			$operador = '14';

		}elseif($operador == '19' || $operador == 'movistar') { // MOVISTAR

			$metodo="paquetes";
			$operador = '19';

		} else {
			
			return "Error al encontrar el paquete";
		}

		$res = $this->soap->$metodo(

			array(
				'operador' => $operador,
				'movil' => $num,
				'paquete' => $paquete,
				'usuario' => $this->usuario,
				'contrasena' => $this->contrasena,
				'transactionId' => $internalID
			)

		);

		return $this->procesarResultado($res,'paquete');
	}

	function procesarResultado($res,$tipo){

		if(isset($res->result)){
			$result = explode("|", $res->result);
			if(isset($result[0]) && $result[0]=="0"){
			
				//$this->printDebug($res);

					return array(
						'result'=>'0',
						'mensaje'=>$this->errorCodes[$result[1]].($result[1]=='100' ? ' - '.$result[count($result)-1] : '')
					);	
			
			} else {

				/*
					Los valores de la cadena se describen a continuación: 

						COLUMNA 0: (1) indica que la venta del paquetigo fue exitosa
						COLUMNA 1: cantidad de transacciones realizadas 
						COLUMNA 2: Fecha
						COLUMNA 3: Hora
						COLUMNA 4: Id de transacción de bemovil
						COLUMNA 5: Móvil
						COLUMNA 6: Valor
						COLUMNA 7: Producto
				*/

				$estado=$result[0];
				$cantidad=$result[1];
				$fecha=$result[2];
				$hora=$result[3];
				$idRef=$result[4];
				$numero=$result[5];
				$monto=$result[6];

				if( $tipo == 'paquete' ) {

					$producto=$result[7];
					return array(
									'result'=>$estado,
									'mensaje'=>"Compra de $producto fue realizada exitosamente. REF:$idRef"
									//'mensaje'=>"Compra de $producto por " . number_format( (int)$monto ,0) . "$ fue realizada exitosamente. REF:$idRef"
								);

					//eval("$rsa = \"".$this->msjePaquete."\";"); return $rsa;
				
				} else {

					$operador = $result[7];	
					return array(
									'result'=>$estado,
									'mensaje'=>"Recarga por ". number_format( (int)$monto, 0) . "$ fue realizada exitosamente. REF:$idRef"
								);

					//eval("$rsa = \"".$this->msjeRecarga."\";"); return $rsa;
				
				}
			}

		} else {

			//$this->printDebug($res);	
		}
	}

	function consultaUltimaRecarga(){
		return $this->consulta("21");
	}

	function consultaSaldo(){
		if($saldo = $this->consulta("20")){
			return $saldo;
		}
	}

	function printDebug($var){
		if($this->debug){
			print("<br>");
			var_dump($var);
			print("<br>");
		}
	}
}
