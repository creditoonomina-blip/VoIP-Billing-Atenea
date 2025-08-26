<?php
$this->Vista("verTarifas");
$this->editarTarifa = "0";

if(!isset($_GET['tarifa'])){
	$this->sessionSet("mensaje","Seleccione una tarifa para gestionar.");
	$this->redirect("?tarifaAdmin");
	die();
}


if($this->logeado(true)){
	$idTarifa = $_GET['tarifa'];
	$this->modoTarifa = $this->getData("SELECT '0',modo FROM grupos_tarifa WHERE id = '$idTarifa';")['0'];
	
	if(!isset($_GET['tarifa'])){
		$this->sessionSet("mensaje","Seleccione una tarifa para gestionar.");
		$this->redirect("?tarifaAdmin");
		die();
	}elseif(isset($_POST['prefixGrupo']) AND isset($_POST['newPriceR'])){
		$prefijo = str_replace(array('x','X','*'), '%', $_POST['prefixGrupo']);
		$grupoTarifa = $_GET['tarifa'];
		$qryUpdate = "UPDATE ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." SET precio = '".$_POST['newPriceR']."' WHERE grupo_tarifa='$grupoTarifa' AND prefix LIKE '$prefijo'";
		if($tarifas_actualizadas = $this->execMysql($qryUpdate)){
			$this->sessionSet("mensaje","Se han actualizado $tarifas_actualizadas correctamente.");
		}else{
			$this->sessionSet("mensaje","No se ha actualizado ninguna tarifa.");
		}
	}

	
	
	if(isset($_POST['prefix'])){
		$_POST['grupo_tarifa'] = $idTarifa;
		if($this->insertData($_POST, ($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra'))){
			$this->mensaje="Tarifa agregada correctamente ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra');
		}else{
			if($this->conexion->errno == 1062){ // SI ESTA DUPLICADO.
				$editId = $this->getData("SELECT 'id',id FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE grupo_tarifa='$idTarifa' AND prefix='".$_POST['prefix']."'");
				if($this->updateData($_POST,($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra'),$editId['id'])){
					$this->mensaje="Se ha actualizado la tarifa ".$_POST['prefix'].".";
				}else{
					$this->mensaje="No se pudo procesar el requerimiento".$this->conexion->error;
				}
			}else{
				$this->mensaje="Error al agregar la tarifa.";
			}
			
		}
	}elseif(isset($_GET['ed'])){
		$this->editarTarifa = "1";
		$this->editValues = $this->getData("SELECT * FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE id='".$_GET['ed']."'",FULLROWS)[$_GET['ed']];
	}elseif(isset($_GET['del'])){ 
		$id = isset($_GET['del']) ? $_GET['del'] : '#NULL#';
		$delQry = "DELETE FROM ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." WHERE id='".$id.' '.($this->isUser(1) ? '' : 'AND iduser="'.$this->sessionGet("id").'"')."' LIMIT 1;";
		if($this->execMysql($delQry) == 1){
			$this->mensaje="Se ha eliminado la tarifa ".$_GET['del']." correctamente.";
		}else{
			$this->mensaje="No se pudo eliminar la tarifa seleccionada.";
		}
	}elseif(isset($_FILES['csvTarifa'])){

		if(!$_FILES['csvTarifa']['error']){

			$file_handle = fopen($_FILES['csvTarifa']['tmp_name'], "r");

			$ok = 0;
			$error = 0;
			$detected = false;
			$delimitador = ";";
			while (!feof($file_handle) ) {
				
				$line_of_text22 = fgets($file_handle);
				
				if(!$detected){
					$detected=true;
					
					$test1 = count(explode(";", preg_replace("/\"(.*?)\"/i", "",$line_of_text22)));
					$test2 = count(explode(",", preg_replace("/\"(.*?)\"/i", "",$line_of_text22)));
					
					if($test1>$test2){
						$delimitador = ";";
					}else{
						$delimitador = ",";
					}
				}

				$line_of_text = explode($delimitador, $line_of_text22);
				$sqlValues = '\''.$_GET['tarifa'].'\'';
				$auxUPD = "";
				if(count($line_of_text) == 5){

					$campos = array('','descripcion','precio','tarificacion','periodo_gracia');

					for ($i = 0; $i <= 4; $i++) {
					    $sqlValues .= ",'".str_replace("'", "\'", ($line_of_text[$i]))."'";
					    $auxUPD .= ($i == 0 ? '' : $campos[$i]."='".str_replace("'", "\'", ($line_of_text[$i]))."' ,");
					}

					$auxUPD = substr($auxUPD, 0,-1);

					$insert = "INSERT INTO ".($this->modoTarifa == '1' ? 'tarifas' : 'tarifas_compra')." (grupo_tarifa, prefix,descripcion,precio,tarificacion,periodo_gracia) VALUES ($sqlValues)
					ON DUPLICATE KEY UPDATE $auxUPD;";

					//echo $insert.'<br>';

					if($this->execMysql($insert)){
						$ok++;
					}else{
						$error++;
					}
				}else $error++;
			}

			$this->mensaje="Se han guardado <b>$ok</b> registros correctamente".($error>0?'<br><b>'.$error.'<b/> registros no se guardaron o contienen errores':'');

			fclose($file_handle);

				//move_uploaded_file($_FILES['csvTarifa']['tmp_name'], $_FILES['csvTarifa']['name']);
				//$csvTarifa = $_FILES['csvTarifa']['name'];
		}
	unset($_POST);
	unset($_FILE);
	}

	$rep = array(
					'id' => array(
						'formato'=>' 
							<a href="?'.MODULO.'&tarifa='.$_GET['tarifa'].'&ed={field}" class="btn btn-sm btn-inline btn-warning-outline">Editar</a> 
							<a href="?'.MODULO.'&tarifa='.$_GET['tarifa'].'&del={field}" Onclick="return DeleteTarifa();" class="btn btn-sm btn-inline btn-danger-outline">Eliminar</a>',
						'titulo'=>'-',
						),

					#'nombre' => array('formato'=>'<a href="?tarifas&tarifa={id}">{field}</a>'),

					'tarificacion' => array(
						'1'=>'Segundos','60'=>'Minutos'),

				);

	$this->list=$this->arrayTable($this->getData("SELECT prefix, descripcion, precio, tarificacion, periodo_gracia as gracia,id FROM tarifas".($this->modoTarifa == '1' ? '' : '_compra')." WHERE grupo_tarifa = $idTarifa",FULLROWS),1,$rep);

}

?>