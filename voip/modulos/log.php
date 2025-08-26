<?php
/* 
* 		Veflat, C.A
*
* Modulo: log
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

$this->no = false;
$this->edit = false;
$this->nombreModulo = "Monitor";
if($this->logeado(true)){ 

	$proveedores = $this->getData("SELECT id,nombre FROM proveedores WHERE 1");

	if($this->isUser(1)){
		$gg = "all";
		$this->params ="provs=all&accs=all";
	}elseif($this->sessionGet("id_grupo") == 9){
		$gws = $this->getData("SELECT id, proveedor FROM `user_prov` WHERE usuario='".$this->sessionGet("id")."'");
		$gg = "";
		foreach ($gws as $key => $value) {
			$gg .= ($gg =="" ? '': ',').$proveedores[$value];	
		}
		$this->params = "provs=".$gg;
	}elseif($this->isUser(3,4)){
		$gws = $this->getData("SELECT id, user FROM `cuentas` WHERE usuario='".$this->sessionGet("id")."'");
		$gg = "#null#";
		if(is_array($gws) AND count($gws)>0){$gg = "";
			foreach ($gws as $key => $value) {
				$gg .= ($gg =="" ? '': ',').$proveedores[$value];	
			}	
		}	
			
		$this->params = "accs=".$gg;
		$this->proveedores = $gg;
	}
	else{
		$this->params = "accs=#null#&provs=#null#";
		$this->proveedores = "";

	}
	
}

?> 