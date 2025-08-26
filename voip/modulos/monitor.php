<?php
/* 
* 		Veflat, C.A
*
* Modulo: AlienMonitor
* Autor: Jhoubert Rincon
* Alien Framework custom v0.7
* 
*
*/

$this->Vista("null"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(false)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 
if($this->sessionGet("id_grupo") != 1 AND $this->sessionGet("id_grupo") != 9){
	die("Sin Permisos para monitorear.");
}

	$normal1 = false;
	$normal2 = false;

$provExt = '';

		if(isset($_GET['provs']) AND $_GET['provs'] != 'all'){
			$provExt = ' AND prov.id IN('.$_GET['provs'].')';
		}

	
	$qdata = $this->getData("SELECT p.id as id, concat(p.numero,' : ',prov.nombre) as pnname, prov.id as provid FROM puertos as p, proveedores as prov WHERE p.proveedor = prov.id AND p.low_acd > 2 $provExt",true);
	$qdataAsr = $this->getData("SELECT p.id as id, concat(p.numero,' : ',prov.nombre) as pnname, prov.id as provid FROM puertos as p, proveedores as prov WHERE p.proveedor = prov.id AND p.low_asr > 4 $provExt",true);

	

	if(is_array($qdata) AND count($qdata)>0){
		

		foreach ($qdata as $key => $value) {
			$ft = explode(' : ', $value['pnname']);
			if(count($ft)>1){
				if(isset($ftext[$value['provid']])){
					$ftext[$value['provid']] = $ftext[$value['provid']].', '.$ft[0];
				}else{
					$ftext[$value['provid']] = '<a href="?puertos&s='.$value['provid'].'" style="color:red;font-weight: bold;">'.$ft[1].'</a> : '.$ft[0];
				}
			}
		}

		foreach ($ftext as $key => $value) {
			$normal1 = true;
				echo '<div class="dropdown-menu-notif-item-J"">
				            <div class="dot"></div>
				            <a href="#">'.$value.'</a> Verifique la ruta <a href="#">Ver</a>
				        </div>
				        ';
		}
	}

unset($ftext);


	if(is_array($qdataAsr) AND count($qdataAsr)>0){
		

		foreach ($qdataAsr as $key => $value) {
			$ft = explode(' : ', $value['pnname']);
			if(count($ft)>1){
				if(isset($ftext[$value['provid']])){
					$ftext[$value['provid']] = $ftext[$value['provid']].', '.$ft[0];
				}else{
					$ftext[$value['provid']] = '<a href="?puertos&s='.$value['provid'].'" style="color:red;font-weight: bold;">'.$ft[1].'</a> : '.$ft[0];
				}
			}
		}

		foreach ($ftext as $key => $value) {
			$normal1 = true;
			echo ' <div class="dropdown-menu-notif-item-J"">
                                        <div class="dot blue"></div>
                                        <a href="#">'.$value.'</a> Verifique la ruta <a href="#">Ver</a>
                                    </div>';
		}
	}

unset($ftext);

	$qdata2 = $this->getData("SELECT p.id as id, concat(p.numero,' : ',prov.nombre) as pnname, prov.id as provid FROM puertos as p, proveedores as prov WHERE p.proveedor = prov.id AND p.activo=1 AND p.segundos<10 AND prov.tipo_funcionamiento=1 $provExt ORDER BY p.numero",true);

	if(is_array($qdata2) AND count($qdata2)>0){
		
		foreach ($qdata2 as $key => $value) {
			$ft = explode(' : ', $value['pnname']);
			if(count($ft)>1){
				if(isset($ftext[$value['provid']])){
					$ftext[$value['provid']] = $ftext[$value['provid']].', '.$ft[0];
				}else{
					$ftext[$value['provid']] = '<a href="?puertos&s='.$value['provid'].'" style="color:orange;font-weight: bold;">'.$ft[1].'</a> : '.$ft[0];
				}
			}

			
		}

		foreach ($ftext as $key => $value) {
			$normal2 = true;
			echo '
                    <div class="dropdown-menu-notif-item-J"">
                        <div class="dot"></div>
                        <a href="#">'.$value.'</a> presenta ACD bajo <a href="#">Ver</a>
                    </div>
                   ';
		}
	}

	if(!$normal1 AND !$normal2){
			echo 'Ok';
	}


}else{
	echo 'Sesion Expirada';
}


?>