<?php


$this->Vista("null"); //vista a cargar (null no carga nada)
if($this->logeado(false)){ // true para redireccionar a "?login" si no tiene sesion
	
	if(isset($_GET['idp'])){
		$idp = $_GET['idp'];
		$split = explode("_", $idp);
		$prov = $split[0];
		$port = $split[1];
		if($this->execMysql("UPDATE puertos SET error = 0, low_acd = 0, congestion = 0, lastclear = CURRENT_TIMESTAMP WHERE proveedor = '$prov' AND numero = '$port' LIMIT 1;")){
			echo "Ok";

		}else{
			echo "Error";
		}

	}else{
		echo "";
	}
}


?>