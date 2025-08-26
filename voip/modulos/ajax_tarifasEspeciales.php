<?php

$this->Vista("null");

if(!$this->isUser(1,2)){die("No tiene permisos para acceder");}


if(isset($_GET['del']) && $_GET['del']!=""){ 
	$id = $_GET['del'];
	if(strpos($id, ":") !== false){
		$delQry = "DELETE FROM tarifas_especiales WHERE concat(prefix,':',usuario_tarifa)='".$id."' LIMIT 1;";
	}else{
		$delQry = "DELETE FROM tarifas_especiales WHERE id='".$id."' LIMIT 1;";
	}

	if($this->execMysql($delQry) >0){
		die("ok");
	}else{
		die("error");
	}
}

if(isset($_POST['usuario_tarifa'])){
	
	if($_POST['prefix'] != '' && $_POST['precio'] != '' && is_numeric($_POST['prefix']) && is_numeric($_POST['precio'])){
		if($idTarifa = $this->getData("SELECT '0',id FROM tarifas_especiales WHERE prefix='{$_POST['prefix']}' AND usuario_tarifa='{$_POST['usuario_tarifa']}' LIMIT 1")){
			if($this->updateData($_POST,'tarifas_especiales',$idTarifa[0])){
				die("actualizado");
			}else{
				die("error");
			}
		}elseif($this->insertData($_POST,'tarifas_especiales')){
			die("ok");
		}else{
			die("error");
		}

	}else{die("error");}
}

if(isset($_GET['id']) && $_GET['id']!=""){

	$id = $_GET['id'];
	$tData = $this->getData("SELECT descripcion,prefix,precio,tarificacion,periodo_gracia as gracia,id FROM tarifas_especiales WHERE usuario_tarifa='$id'",FULLROWS);
	$uData = $this->getData("SELECT * FROM usuarios WHERE id = '$id' LIMIT 1",FULLROWS)[$id];
	


	$rep = array(
				'id' => array(
					'formato'=>' 
						<a href="#" onclick="editTarifa(this);return false;" id="xx{field}" class="btn btn-sm btn-inline btn-warning-outline">Editar</a> 
						<a href="#" onclick="return DeleteTarifa({field},this);" class="btn btn-sm btn-inline btn-danger-outline">Eliminar</a>',
					'titulo'=>'-', 
					),
				'tarificacion' => array(
					'1'=>'Segundos','60'=>'Minutos'),
			);


}else{
	die("Error");
}
?>

<style>
	.bgmodal{
		background-color: grey;
	}
</style>


<div class="container-fluid"><br><br>
	<div class="row">
		<div class="col-md-12 text-center">
			Tarifas especiales (<b><?php echo $uData['nombre']; ?>)</b>

			<div class="alert alert-success" role="alert" style="display:none" id="tesp_OK">
							
						</div>

			<div class="alert alert-danger" role="alert" style="display:none" id="tesp_ERROR">
							
						</div>
		</div>


		<div class="col-md-12">


<div class="box-typical box-typical-padding text-center">
   <form id="tarifasEsp" method="post">
      <div class="row text-center">
         <div class="col-lg-2">
            <fieldset class="form-group"><label class="form-label semibold" for="exampleInput">Prefijo</label><input class="form-control" required="required" name="prefix" value="" id="te_prefix" placeholder="57" type="text"></fieldset>
         </div>
         <div class="col-lg-2">
            <fieldset class="form-group"><label class="form-label semibold" for="exampleInput">Descripción</label><input class="form-control" required="required" name="descripcion" value="" id="te_descripcion" placeholder="Colombia" type="text"></fieldset>
         </div>
         <div class="col-lg-2">
            <fieldset class="form-group"><label class="form-label semibold" for="exampleInput">Precio</label><input class="form-control" required="required" name="precio" value="" id="te_precio" placeholder="100" type="text"></fieldset>
         </div>
         <div class="col-lg-2">
            <fieldset class="form-group">
               <label class="form-label semibold" for="exampleInput">Cobro</label>
               <select name="tarificacion" id="tarificacionSelect" class="form-control">
                  <option value="1">Segundos</option>
                  <option value="2">2 seg</option>
                  <option value="3">3 seg</option>
                  <option value="4">4 seg</option>
                  <option value="5">5 seg</option>
                  <option value="6">6 seg</option>
                  <option value="7">7 seg</option>
                  <option value="8">8 seg</option>
                  <option value="9">9 seg</option>
                  <option value="10">10 seg</option>
                  <option value="11">11 seg</option>
                  <option value="12">12 seg</option>
                  <option value="13">13 seg</option>
                  <option value="14">14 seg</option>
                  <option value="15">15 seg</option>
                  <option value="16">16 seg</option>
                  <option value="17">17 seg</option>
                  <option value="18">18 seg</option>
                  <option value="19">19 seg</option>
                  <option value="20">20 seg</option>
                  <option value="21">21 seg</option>
                  <option value="22">22 seg</option>
                  <option value="23">23 seg</option>
                  <option value="24">24 seg</option>
                  <option value="25">25 seg</option>
                  <option value="26">26 seg</option>
                  <option value="27">27 seg</option>
                  <option value="28">28 seg</option>
                  <option value="29">29 seg</option>
                  <option value="30">30 seg</option>
                  <option value="31">31 seg</option>
                  <option value="32">32 seg</option>
                  <option value="33">33 seg</option>
                  <option value="34">34 seg</option>
                  <option value="35">35 seg</option>
                  <option value="36">36 seg</option>
                  <option value="37">37 seg</option>
                  <option value="38">38 seg</option>
                  <option value="39">39 seg</option>
                  <option value="40">40 seg</option>
                  <option value="41">41 seg</option>
                  <option value="42">42 seg</option>
                  <option value="43">43 seg</option>
                  <option value="44">44 seg</option>
                  <option value="45">45 seg</option>
                  <option value="46">46 seg</option>
                  <option value="47">47 seg</option>
                  <option value="48">48 seg</option>
                  <option value="49">49 seg</option>
                  <option value="50">50 seg</option>
                  <option value="51">51 seg</option>
                  <option value="52">52 seg</option>
                  <option value="53">53 seg</option>
                  <option value="54">54 seg</option>
                  <option value="55">55 seg</option>
                  <option value="56">56 seg</option>
                  <option value="57">57 seg</option>
                  <option value="58">58 seg</option>
                  <option value="59">59 seg</option>
                  <option value="60">Minutos</option>
               </select>
            </fieldset>
         </div>
         <div class="col-lg-2">
            <fieldset class="form-group"><label class="form-label semibold" for="exampleInput">Gracia</label><input class="form-control" required="required" name="periodo_gracia" value="" id="te_gracia" placeholder="10" type="text"></fieldset>
         </div>
         <div class="col-lg-2 text-left"><label class="form-label semibold" for="exampleInput">&nbsp;&nbsp;&nbsp;&nbsp;</label><button onclick="addTarifaEsp(<?=$id?>);return false;" class="btn btn-success-outline"><i class="fa fa-check" aria-hidden="true"></i></button>&nbsp;&nbsp;<button onclick="clearTarifas();return false;" class="btn btn-danger-outline"><i class="fa fa-times" aria-hidden="true"></i></button></div>
      </div>
      <input type="hidden" name="usuario_tarifa" value="<?=$id?>">
   </form>
</div>


		</div>

		<div class="col-md-12">
			<h4>Tarifas asignadas <span class="resp" id="respI" style="display:none"></span></h4><span  class="resp" id="respT" style="display:none"></span>
			<?php echo (is_array($tData)?$this->arrayTable($tData,1,$rep,"","tbl_tEspeciales"):'<table id="tbl_tEspeciales"><tr id="noTarif">No posee tarifas asignadas</tr></table><br><br>'); ?>
			<br>

		</div>
	</div>
	
</div>