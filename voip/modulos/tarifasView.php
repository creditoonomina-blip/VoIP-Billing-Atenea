<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: Tarifas
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/


if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion

	if($this->isUser(1,2)){
		$this->Vista("tarifasView");
		$this->sessionSet('tarifaConsulta',$this->sessionGet('tarifa'));
		if($this->isUser(1,2)){
			$uid=$this->sessionGet("id");
			$tarif=$this->sessionGet('tarifa');
			$this->Qdata = $this->getData("SELECT t.descripcion, t.prefix, t.precio as venta, t1.precio2 as precio, t.tarificacion,t.periodo_gracia, id as Acciones FROM `tarifas` as t LEFT OUTER JOIN (SELECT t2.precio as precio2,t2.prefix as prefix, u.tarifa as tea FROM `tarifas` as t2, usuarios as u WHERE u.id='$uid' AND t2.grupo_tarifa = u.tarifa) as t1 ON t1.prefix = t.prefix WHERE t.grupo_tarifa = '$tarif' LIMIT ".$this->Paginacion(500),true);
			//echo "SELECT t.descripcion, t.prefix, t.precio as venta, t1.precio2 as precio, t.tarificacion,t.periodo_gracia, id as Acciones FROM `tarifas` as t LEFT OUTER JOIN (SELECT t2.precio as precio2,t2.prefix as prefix, u.tarifa as tea FROM `tarifas` as t2, usuarios as u WHERE u.id='$uid' AND t2.grupo_tarifa = u.tarifa) as t1 ON t1.prefix = t.prefix WHERE t.grupo_tarifa = '$tarif'";
			$this->reseller=true; 
		}	
 
	}
}

?> 