<?php

$this->Vista("null"); //vista a cargar (null no carga nada)
if($this->logeado()){ // true para redireccionar a "?login" si no tiene sesion


	if(isset($_GET['prefix'])){
		$pref = $_GET['prefix'];
		if(strlen($pref) < 1){
			die("1");
		}

		if($this->isUser(1,2)){

			$tarifa = $this->sessionGet('tarifaConsulta');
			$data = $this->getData("SELECT descripcion , prefix, precio, id as Acciones,tarificacion,periodo_gracia FROM tarifas WHERE (prefix LIKE '$pref%' OR descripcion LIKE '$pref%') AND grupo_tarifa='".$tarifa."';",true);

		}elseif($this->sessionGet("id_grupo") == 3){
			$data = $this->getData("SELECT t.prefix, t.descripcion, t.precio,t.tarificacion,t.periodo_gracia,tc.precio as venta, t.id as Acciones FROM tarifas as t LEFT OUTER JOIN tarifas_callshop as tc ON tc.id = t.id AND tc.grupo_tarifa = '".$this->sessionGet("id")."' WHERE t.grupo_tarifa = '".$this->sessionGet("tarifa")."' AND (t.prefix LIKE '$pref%' OR t.descripcion LIKE '$pref%');",true);
			//echo "SELECT t.prefix, t.descripcion, t.precio,tc.precio as venta, t.id as Acciones FROM tarifas as t LEFT OUTER JOIN tarifas_callshop as tc ON tc.id = t.id AND tc.grupo_tarifa = '".$this->sessionGet("id")."' WHERE t.grupo_tarifa = '".$this->sessionGet("tarifa")."' AND t.prefix LIKE '$pref%';";
		}else{
			$data = $this->getData("SELECT descripcion , prefix, precio, id as Acciones,tarificacion,periodo_gracia FROM tarifas WHERE grupo_tarifa = '".$this->sessionGet("tarifa")."' AND (prefix LIKE '$pref%' OR descripcion LIKE '$pref%');",true);
		}


		$tarifasEspeciales = $this->getData("SELECT prefix, precio FROM tarifas_especiales WHERE usuario_tarifa = '".$this->sessionGet("id")."'");

		foreach ($data as $key => $row) {
			if(isset($tarifasEspeciales[$row['prefix']])){
				$data[$key]['precio'] = $tarifasEspeciales[$row['prefix']];
			}
		}


		if(is_array($data) AND count($data)>0){
			die(json_encode($data));
		}else{
			die("0");
		}
	}elseif(isset($_GET['prefixView'])){
		//echo "Aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa";
		$uid=$this->sessionGet("id");
		$tarif=$this->sessionGet('tarifa');
		$data = $this->getData("SELECT t.descripcion, t.prefix, t.precio as venta, t1.precio2 as precio, t.tarificacion,t.periodo_gracia, id as Acciones FROM `tarifas` as t LEFT OUTER JOIN (SELECT t2.precio as precio2,t2.prefix as prefix, u.tarifa as tea FROM `tarifas` as t2, usuarios as u WHERE u.id='$uid' AND t2.grupo_tarifa = u.tarifa) as t1 ON t1.prefix = t.prefix WHERE t.grupo_tarifa = '$tarif' AND t.prefix LIKE '".$_GET['prefixView']."%'",true);

		if(is_array($data) AND count($data)>0){
			die(json_encode($data));
		}else{
			die("0");
		}
	}else {
		die("null");
	}
}else{
	echo "Sesion expirada.";
}

?>
