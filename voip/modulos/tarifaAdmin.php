<?php

$this->logeado(true);

if($this->isUser(3)){
	$this->redirect("?tarifas");
}

	if($this->isUser(1,2)){
		
		if(isset($_GET['del'])){

			$id = isset($_GET['del']) ? $_GET['del'] : '#NULL#';
			$delQry = "DELETE FROM grupos_tarifa WHERE id='".$id."' LIMIT 1;";
						$idTarifa = $_GET['del'];
			$this->modoTarifa = $this->getData("SELECT '0',modo FROM grupos_tarifa WHERE id = '$idTarifa';")['0'];

			$delQry2 = "DELETE FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE grupo_tarifa='".$id."';";

			if($this->execMysql($delQry)){
				if($tEliminadas = $this->execMysql($delQry2)){
					$this->mensaje="Se ha eliminado el grupo correctamente. <br> Se han eliminado todas ($tEliminadas) las tarifas asociadas.";
				}else{
					$this->mensaje="Se ha eliminado el grupo correctamente. <br> No se han encontrado tarifas asociadas.";
				}
			}else{
				$this->mensaje="Error al eliminar el grupo!";
			}
		}elseif(isset($_GET['clear'])){
			$idTarifa = $_GET['clear'];
			$this->modoTarifa = $this->getData("SELECT '0',modo FROM grupos_tarifa WHERE id = '$idTarifa';")['0'];
			$id = isset($_GET['clear']) ? $_GET['clear'] : '#NULL#';
			$clearQry = "DELETE FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE grupo_tarifa='".$id."';";

			if($this->execMysql($clearQry)){
				$this->mensaje="Se ha limpiado el grupo correctamente";
			}else{
				$this->mensaje="Error al limpiar el grupo!";
			}
		}

		if(isset($_POST['nuevaTarifaVenta'])){
			unset($_POST['nuevaTarifaVenta']);
			$_POST['modo']=1;
			if($this->insertData($_POST,"grupos_tarifa")){
				$this->mensaje="Tarifa agregada con exito!";
			}else{
				
				$this->mensaje="Error al agregar tarifa!".$this->conexion->errno.' - - '.$this->conexion->error;
			}
		}elseif(isset($_POST['nuevaTarifaCompra'])){
			unset($_POST['nuevaTarifaCompra']);
			$_POST['modo']=2;
			if($this->insertData($_POST,"grupos_tarifa")){
				$this->mensaje="Tarifa agregada con exito!";
			}else{
				$this->mensaje="Error al agregar tarifa!".$this->conexion->errno.' - - '.$this->conexion->error;
			}
		}
	}

	if(isset($_GET['exportarCsv'])){
						$idTarifa = $_GET['exportarCsv'];
			$this->modoTarifa = $this->getData("SELECT '0',modo FROM grupos_tarifa WHERE id = '$idTarifa';")['0'];

			$this->vista("null");
		$arrayResult = $this->getData("SELECT prefix,descripcion,precio,tarificacion,periodo_gracia FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE grupo_tarifa = '".$_GET['exportarCsv']."'",FULLROWS); 
		
		$nFile = "files/".time().'.csv'; 
		if( is_array($arrayResult) && $this->arrayToCsv($nFile, $arrayResult,';') ){
			$this->redirect($nFile);
		}
	}


	$rep = array(
		'id' => array(
			'formato'=>'<a href="?'.MODULO.'&exportarCsv={field}" title="Descargar CSV" class="btn btn-sm btn-inline btn-primary-outline"><span class="fa fa-download"></span></a><a href="javascript:editarNombre(\'rowEd{id}\');" class="btn btn-sm btn-inline btn-primary-outline"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Editar nombre</a> <a href="?verTarifas&tarifa={field}" class="btn btn-sm btn-inline btn-success-outline"><i class="fa fa-server" aria-hidden="true"></i> Gestionar Tarifas</a> <a href="?'.MODULO.'&clear={field}" Onclick="return ClearTarifa();" class="btn btn-sm btn-inline btn-warning-outline"><i class="fa fa-eraser" aria-hidden="true"></i> Limpiar</a> <a href="?'.MODULO.'&del={field}" Onclick="return DeleteTarifa();" title="Eliminar Grupo" class="btn btn-sm btn-inline btn-danger-outline"><i class="fa fa-trash" aria-hidden="true"></i></a>',
			'titulo'=>'Acciones',
			),

		'nombre' => array('formato'=>'<div id="rowEd{id}">{field}</div>'),
	);

$iduser = $this->sessionGet('id');
$this->ventaTbl = $this->arrayTable($this->getData("SELECT nombre,moneda,id FROM grupos_tarifa WHERE modo=1 AND iduser=$iduser ",FULLROWS),0,$rep);

if($this->isUser(2)){
	$this->compraTbl=$this->arrayTable($this->getData("SELECT t.prefix, t.descripcion, t.precio, t.tarificacion, t.periodo_gracia as gracia FROM tarifas as t, usuarios as u WHERE t.grupo_tarifa = u.tarifa AND u.id ='$iduser'",FULLROWS),1,NULL,NULL,"datatable");

}elseif($this->isUser(3,4)){
	$this->compraTbl=$this->arrayTable($this->getData("SELECT t.prefix, t.descripcion, t.precio, t.tarificacion, t.periodo_gracia as gracia FROM tarifas as t, usuarios as u WHERE t.grupo_tarifa = u.tarifa AND u.id ='$iduser'",FULLROWS),1);
}else{
	
	$this->compraTbl = $this->arrayTable($this->getData("SELECT nombre,moneda,id FROM grupos_tarifa WHERE modo=2 AND iduser=$iduser ",FULLROWS),0,$rep);
}
?>