
<?php
ini_set('memory_limit', '40000M');
set_time_limit(0);
/*
* 		Veflat, C.A
*
* Modulo: sTarifa
* Autor: Jhoubert Rincon
* Framework v0.7
*
*
*/

$this->Vista("default"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;

$this->logeado(true); // true para redireccionar a "?login" si no tiene sesion
if($this->isUser(1,2)){

	if(isset($_GET['del'])){

		$id = isset($_GET['del']) ? $_GET['del'] : '#NULL#';
		$delQry = "DELETE FROM grupos_tarifa WHERE id='".$id."' LIMIT 1;";
		$delQry2 = "DELETE FROM tarifas WHERE grupo_tarifa='".$id."';";

		if($this->execMysql($delQry) && $this->execMysql($delQry2)){
			$this->mensaje="Se ha eliminado la tarifa correctamente.";
			$this->sessionSet("mensaje","Se ha eliminado la tarifa correctamente.");
			$this->sessionSet("mensajeFLAG",0);
		}else{
			$this->mensaje="Error al eliminar la tarifa!";
			$this->sessionSet("mensaje","Error al eliminar la tarifa!");
			$this->sessionSet("mensajeFLAG",0);
		}
	}

	if(isset($_GET['clear'])){

		$id = isset($_GET['clear']) ? $_GET['clear'] : '#NULL#';
		$clearQry = "DELETE FROM tarifas WHERE grupo_tarifa='".$id."';";

		if($this->execMysql($clearQry)){
			$this->mensaje="Se ha limpiado el grupo correctamente";
			$this->sessionSet("mensaje","Se ha limpiado el grupo correctamente");
			$this->sessionSet("mensajeFLAG",0);
		}else{
			$this->mensaje="Error al limpiar el grupo!";
			$this->sessionSet("mensaje","Error al limpiar el grupo!");
			$this->sessionSet("mensajeFLAG",0);
		}
	}



	if(isset($_FILES['csv']))
	{

		if(!$_FILES['csv']['error'])
		{

			$file_handle = fopen($_FILES['csv']['tmp_name'], "r");

			$ok = 0;
			$error = 0;

			while (!feof($file_handle) ) {
				$line_of_text22 = fgets($file_handle);
				$line_of_text = explode(";", $line_of_text22);
				$sqlValues = '\''.$_POST['grupo_tarifa'].'\'';
				$auxUPD = "";
				if(count($line_of_text) == 5){

					$campos = array('','descripcion','precio','tarificacion','periodo_gracia');

					for ($i = 0; $i <= 4; $i++) {
					    $sqlValues .= ",'".str_replace("'", "\'", ($line_of_text[$i]))."'";
					    $auxUPD .= ($i == 0 ? '' : $campos[$i]."='".str_replace("'", "\'", ($line_of_text[$i]))."' ,");
					}

					$auxUPD = substr($auxUPD, 0,-1);

					$insert = "INSERT INTO tarifas (grupo_tarifa, prefix,descripcion,precio,tarificacion,periodo_gracia) VALUES ($sqlValues)
					ON DUPLICATE KEY UPDATE $auxUPD;";

					echo $insert.'<br>';

					if($this->execMysql($insert)){
						$ok++;
					}else{
						$error++;
					}
				}else $error++;
			}

			$this->mensaje="Se han guardado <b>$ok</b> registros correctamente".($error>0?'<br><b>'.$error.'<b/> registros no se guardaron o contienen errores':'');

			fclose($file_handle);

				//move_uploaded_file($_FILES['csv']['tmp_name'], $_FILES['csv']['name']);
				//$csv = $_FILES['csv']['name'];
		}
	unset($_POST);
	unset($_FILE);
	}



		$this->contenido = '
			
			<section class="tabs-section">
		<div class="tabs-section-nav tabs-section-nav-icons">
			<div class="tbl">
				<ul class="nav" role="tablist">
					<li class="nav-item">
						<a class="nav-link '.(!isset($_GET['ed']) ? 'active' : '').'" href="#tabs-1-tab-1" role="tab" data-toggle="tab">
							<span class="nav-link-in">
								<i class="glyphicon glyphicon-th-list"></i>
								Ver mis tarifas
							</span>
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="?tarifasView">
							<span class="nav-link-in">
								<span class="glyphicon glyphicon-list-alt"></span>
								Ver tarifas de compra
							</span>
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link '.(isset($_GET['ed']) ? 'active' : '').'" href="#tabs-1-tab-2" role="tab" data-toggle="tab">
							<span class="nav-link-in">
								<span class="glyphicon glyphicon-plus"></span>
								Agregar tarifas
							</span>
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#tabs-1-tab-3" role="tab" data-toggle="tab">
							<span class="nav-link-in">
								<span class="glyphicon glyphicon-file"></span>
								Cargar CSV
							</span>
						</a>
					</li>
				</ul>
			</div>
		</div><!--.tabs-section-nav-->';




			$tarifa = array(
				'tabla' => 'grupos_tarifa',
				'form' => array('action'=>(isset($_GET['g']) ? "?".MODULO."&g=".$_GET['g'] : "?".MODULO).(isset($_GET['ed']) ? '&ed='.$_GET['ed']:'')),

				'Tarifa' => 'nombre',
				'Moneda' =>  array('name'=>'moneda','type'=>'select', 'data'=>array('CoP'=>'CoP','USD'=>'USD')),
			);



			if(isset($_GET['ed'])){
				$this->id = isset($_GET['ed']) ? $_GET['ed'] : '';
				$editQry = "SELECT * FROM grupos_tarifa WHERE id='".$this->id."' LIMIT 1";
				//echo $editQry;
				$this->alienEdit($editQry);
			}


			$crearTar .= ''.$this->makeAlienForm($tarifa).'';
			$Qdata = $this->getData("SELECT nombre, moneda,id FROM grupos_tarifa WHERE id != '1' AND iduser='".$this->sessionGet('id')."' LIMIT ".$this->paginacion(100),true);



			if(isset($Qdata) AND count($Qdata)>0){
				$rep = array(
					'id' => array(
						'formato'=>'<a href="?'.MODULO.'&ed={field}" class="btn btn-sm btn-inline btn-primary-outline">Editar nombre</a> <a href="?tarifas&tarifa={field}" class="btn btn-sm btn-inline btn-success-outline">Gestionar Tarifas</a> <a href="?'.MODULO.'&clear={field}" Onclick="return ClearTarifa();" class="btn btn-sm btn-inline btn-warning-outline">Limpiar</a> <a href="?'.MODULO.'&del={field}" Onclick="return DeleteTarifa();" class="btn btn-sm btn-inline btn-danger-outline">Eliminar</a>',
						'titulo'=>'Acciones',
						),

					'nombre' => array('formato'=>'<a href="?tarifas&tarifa={id}">{field}</a>'),

					'tarificacion' => array(
						'1'=>'Segundos','60'=>'Minutos'),

				);


				$opts = "";
				if(is_array($Qdata))foreach ($Qdata as $key => $value) {
					$opts .=  '<option value="'.$value['id'].'">'.$value['nombre'].'</option>';
				}


				$this->contenido .= '

			<div class="tab-content">
				<div role="tabpanel" class="tab-pane fade in '.(!isset($_GET['ed']) ? 'active' : '').'" id="tabs-1-tab-1">
					'.$this->arrayTable($Qdata,true,$rep,'table table-bordered table-striped table-condensed cf').'
				</div>
				<div role="tabpanel" class="tab-pane fade in '.(isset($_GET['ed']) ? 'active' : '').'" id="tabs-1-tab-2">
					
					'.$crearTar.'
				</div>
				<div role="tabpanel" class="tab-pane fade in" id="tabs-1-tab-3">
					<form action="" method="POST" enctype="multipart/form-data">
						<table class="table">
							<tr><td>Seleccionar Tarifa:</td><td><select name="grupo_tarifa">'.$opts.'</select> </td></tr>
							<tr><td>Archivo:</td><td><input type="file" placeholder="" name="csv"> </td></tr>
							<tr><td colspan="2" align="center"><input type="submit" value="Guardar" class="btn btn-primary-outline"></td></tr>

						</table>
						<br>
					<b> <h4>Formato: prefijo;descripcion;precio;tarificacion;periodo_gracia</b></h4>

					</form>
				</div>
		</div>
	</section>';


			}
		}

?>

<script>
function ClearTarifa()
    {
      var x = confirm("SE ELIMINARAN LAS TARIFAS DE ESTE GRUPO DE TARIFAS, ESTAS SEGURO?");
      if (x)
          return true;
      else
        return false;
    }

function DeleteTarifa()
    {
      var x = confirm("SE VA A ELIMINAR ESTA TARIFA, ESTAS SEGURO?");
      if (x)
          return true;
      else
        return false;
    }

</script>
