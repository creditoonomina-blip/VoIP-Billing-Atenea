<?php
/* 
* 		Veflat, C.A 
*
* Modulo: LiveCalls
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

//$this->Vista("stats"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here!
	
	if($this->isUser(1)){
		$gg = "all";
		$this->params ="provs=all&accs=all";
	}elseif($this->isUser(9)){
		$proveedores = $this->getData("SELECT id,nombre FROM proveedores WHERE 1");
		$gws = $this->getData("SELECT id, proveedor FROM `user_prov` WHERE usuario='".$this->sessionGet("id")."'");
		$gg = "";
		foreach ($gws as $key => $value) {
			$gg .= ($gg =="" ? '': ',').$proveedores[$value];	
		}
		$this->params = "provs=".$gg;

	}elseif($this->isUser(3,4)){

		$u = $this->sessionGet("id");
		$sql = "SELECT id, name FROM `pkg_sip` WHERE pkg_sip.id_user='".$this->sessionGet("id")."'";
		$gws = $this->getData($sql);
		$gg = "#null#";

		if(is_array($gws) AND count($gws)>0){
			$gg = "";	
			
			foreach ($gws as $key => $value) {
				$gg .= ($gg =="" ? '': ',').$value;	
			}	
		}	
			
		$this->params = "accs=".$gg;
	//	echo $this->params;
		$this->proveedores = $gg;
	}elseif($this->isUser(2)){

		$u = $this->sessionGet("id");

		$myList = $this->getData("SELECT id,nombre FROM usuarios WHERE superior = '".$u."'",FULLROWS);
		$finalList = $u."";
		foreach ($myList as  $listVal) {
			$finalList .= ",".$listVal['id'];
		}

		$gws = $this->getData("SELECT id, name FROM `pkg_sip` WHERE pkg_sip.id_user IN (".$finalList.")");
		$gg = "#null#";
		if(is_array($gws) AND count($gws)>0) {
			$gg = "";	
			
			foreach ($gws as $key => $value) {
				$gg .= ($gg =="" ? '': ',').$value;	
			}	
		}	
			
		$this->params = "accs=".$gg;
	//	echo $this->params;
		$this->proveedores = $gg;
	}
	else{
		$this->params = "accs=#null#&provs=#null#";
		$this->proveedores = "";

	}
	
}

?>