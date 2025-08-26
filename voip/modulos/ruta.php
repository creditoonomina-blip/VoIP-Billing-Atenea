<?php
/* 
* 		Veflat, C.A
*
* Modulo: Reglas de ruta
* Autor: Jhoubert Rincon
* Framework v1
* 
*
*/

$this->nombreModulo = "Ruta";
$this->logeado(true);

$this->botonesBarra = '<button title="Gestionar Prefijos" class="btn btn-success" onclick="showPrfs();"><i class="fa fa-edit" aria-hidden="true"></i></button>';

if(!isset($_GET['g'])){
	$this->redirect("?grupos");
}

if(!$this->isUser(1)){
	$this->redirect("?inicio");
	die();
}

	if(isset($_GET['deli']) AND $_GET['deli'] != ""){	
		if($this->execMysql("DELETE FROM enrutamiento WHERE id = '{$_GET['deli']}' LIMIT 1;")){
			$this->mensaje ="Se ha eliminado el enrutamiento correctamente.";
		}else{
			$this->mensaje ="ERROR!";
		}
	}


$this->proveedores = $this->getData("SELECT id,nombre FROM proveedores WHERE 1 ORDER BY nombre ASC;");

$grupo = $_GET['g'];
$this->ruta = $this->getData("SELECT '0',nombre FROM grupos_enrutamiento WHERE id='$grupo'")[0];
 

 if(isset($_POST['prefix'])){
 	$iData = $_POST;
 	unset($iData['prefix']);
 	
 	foreach ($_POST['prefix'] as $key => $value) {
 		$iData['prefix'] = $value;
 		$iData['grupo'] = $grupo;
 		if(!$this->insertData($iData,'enrutamiento')){
 			echo "error:" . $this->mysql_error;
 		}else{
	 		//echo $value.' - ';
 		}
 	}
 }
 		

		$this->enrutamiento = "";

		$Qdata = $this->getData("SELECT e.prefix,e.quitar,e.agregar,p.nombre,e.tipo,e.no_saltar,e.id as iid,e.id, IF(e.activo=1,'Desactivar', 'Activar') as actdes, IF(e.activo=1,'warning', 'success') as btn FROM enrutamiento as e, proveedores as p WHERE e.grupo = ".$grupo." AND e.proveedor = p.id ORDER BY  prefix ASC,LENGTH(prefix) ASC,tipo ASC",true);

		$modo = array('1'=>'Prioridad','2'=>'Porcentaje');
		$x = $this->getData("SELECT 'modo', tipo FROM grupos_enrutamiento WHERE id='$grupo' LIMIT 1");
	if(isset($Qdata) AND count($Qdata)>0){

		$rep = array(
			'iid' => array(
				'formato'=>'<a href="javascript:activarDesactivar({id},\'adid_{id}\');" id="adid_{id}" class="btn btn-{btn}-outline btn-sm">{actdes}<a/> <a href="javascript:deleteRuta('.$_GET["g"].',{id},\'dr_{id}\');" id="dr_{id}" class="btn btn-danger-outline btn-sm">Eliminar<a/>',
				'titulo'=>'Acciones'),
			'id' => array('formato'=>'','titulo'=>''),
			'tipo' => array(
				'formato'=>'<a class="btn btn-sm btn-default-outline" href="javascript:ePrior({id},\'minus\');"><i class="fa fa-minus"></i></a> <b id="prior_{id}">{field}</b> <a class="btn btn-sm btn-default-outline" href="javascript:ePrior({id},\'plus\');"><i class="fa fa-plus"></i></a>',
				'titulo'=>$modo[$x['modo']]),
			'actdes' => array(
				'formato'=>'',
				'titulo'=>''),
			'no_saltar' => array(
				'1' => 'checked="checked"',
				'0' => '',
				'formato'=>'<input type="checkbox" {field} id="{id}" class="typCheck" onClick="no_saltar({id})">',
				'titulo'=>'No saltar'),
			'btn' => array(
				'formato'=>'',
				'titulo'=>''),

		);

		$this->enrutamiento.=str_replace("id=\"examplNOe\"", "", $this->arrayTable($Qdata,true,$rep));

	}





?>
