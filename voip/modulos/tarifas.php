<?php
/* 
* 		Veflat - 
*
* Modulo: Tarifas
* Autor: Jhoubert RIncon
* Framework v0.7
* 
*
*/

$this->no = false;
$this->edit = false;
$adm = false;
$usr = false;

if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 

	if($this->isUser(1,2)){
		$this->Vista("tarifas");
		$adm = true;


		for ($i=0; $i < 60; $i++) { 
			$ontos[$i+1] = ($i+1).'s';
		}

		$ontos[1] ="Segundo";
		$ontos[60] = "Minuto";

		if(!isset($_GET['tarifa'])){	
			$this->sessionSet("mensaje","Seleccione una tarifa para Gestionar");
			$this->redirect('?sTarifas');
		}

		$this->sessionSet('tarifaConsulta',$_GET['tarifa']);

		$enrutam_1 = array(
			'tabla' => 'tarifas',
			'form' => array('action'=> (isset($_GET['g']) ? "?".MODULO."&g=".$_GET['g'] : "?".MODULO).'&tarifa='.$_GET['tarifa'].(isset($_GET['ed']) ? '&ed='.$_GET['ed']:'')),

			'Descripcion' => 'descripcion',

			'Prefijo' => array('name' =>'prefix','id'=>'prefix'),
			'grupo' => array('type'=>'hidden', 'value'=>$_GET['tarifa'], 'name'=>'grupo_tarifa'),
			'Precio' => array('name'=>'precio','size'=>'3','type'=>'number','step'=>'0.0000001','min'=>'0'),	
			'Tarificacion' => array('name'=>'tarificacion','type'=>'select', 'data'=>$ontos),
			'Periodo de gracia' => array('name'=>'periodo_gracia','size'=>'3','type'=>'number','value'=>'0'),	
		);

		if(isset($_POST['precio'])){
			$_POST['precio'] = str_replace(",", ".",$_POST['precio']);
		}
	
		if(isset($_GET['ed']))
		{

			$this->id = isset($_GET['ed']) ? $_GET['ed'] : '';


			/*if($this->isUser(1)){
				$gp='';
			}
			else{
				$gp = "AND grupo_tarifa='".$this->sessionGet("grupo_tarifa")."'");
			}*/

			//$gp = ($this->isUser(1)?" ":" AND grupo_tarifa='".$this->sessionGet("grupo_tarifa")."'");
			$gp="";



			$this->okRedir = "?".MODULO.(isset($_GET['g']) ? "&g=".$_GET['g'] : '').'&tarifa='.$_GET['tarifa'].(isset($_GET['ed']) ? '&ed='.$_GET['ed']:'');	
			$editQry = "SELECT * FROM tarifas WHERE id='".$this->id."' $gp LIMIT 1";
			$this->alienEdit($editQry);
		}	

		if(isset($_GET['del'])){ 
			$id = isset($_GET['del']) ? $_GET['del'] : '#NULL#';

			//$delQry = "DELETE FROM tarifas WHERE id='".$id."' ".(!$this->isUser(1) ? "AND grupo_tarifa='".$this->sessionGet("tarifa")."'" : "")." LIMIT 1;";

			$delQry = "DELETE FROM tarifas WHERE id='".$id."' LIMIT 1;";
			
			
			if($this->execMysql($delQry) == 1){
				$this->mensaje="Se ha eliminado la tarifa correctamente.";
			}else{
				$this->mensaje="No se pudo eliminar la tarifa seleccionada.";
			}
		}

		$this->contenido = $this->makeAlienForm($enrutam_1);

		if($this->isUser(1)){
			$this->Qdata = $this->getData("SELECT descripcion,prefix,precio,tarificacion, periodo_gracia, id as Acciones FROM tarifas WHERE grupo_tarifa = '".$_GET['tarifa']."' LIMIT ".$this->Paginacion(500),true);
		
		}elseif($this->isUser(2)){
			$uid=$this->sessionGet("id");
			$tarif=$_GET['tarifa'];
			$this->Qdata = $this->getData("SELECT t.descripcion, t.prefix, t.precio as venta, t1.precio2 as precio, t.tarificacion,t.periodo_gracia, id as Acciones FROM `tarifas` as t LEFT OUTER JOIN (SELECT t2.precio as precio2,t2.prefix as prefix, u.tarifa as tea FROM `tarifas` as t2, usuarios as u WHERE u.id='$uid' AND t2.grupo_tarifa = u.tarifa) as t1 ON t1.prefix = t.prefix WHERE t.grupo_tarifa = '$tarif' LIMIT ".$this->Paginacion(500),true);
			//echo "SELECT t.descripcion, t.prefix, t.precio as venta, t1.precio2 as precio, t.tarificacion,t.periodo_gracia, id as Acciones FROM `tarifas` as t LEFT OUTER JOIN (SELECT t2.precio as precio2,t2.prefix as prefix, u.tarifa as tea FROM `tarifas` as t2, usuarios as u WHERE u.id='$uid' AND t2.grupo_tarifa = u.tarifa) as t1 ON t1.prefix = t.prefix WHERE t.grupo_tarifa = '$tarif'";
			$this->reseller=true; 
		}	

	}elseif($this->isUser(3)){
		$this->isCallshop = true;
		$this->Qdata = $this->getData("SELECT t.prefix, t.descripcion, t.precio, t.tarificacion,t.periodo_gracia,tc.precio as venta, t.id as Acciones FROM tarifas as t LEFT OUTER JOIN tarifas_callshop as tc ON tc.id = t.id AND tc.grupo_tarifa = '".$this->sessionGet("id")."' WHERE t.grupo_tarifa = '".$this->sessionGet("tarifa")."' LIMIT ".$this->Paginacion(500),true);
		
	}elseif($this->isUser(4)){
		$this->usr = true;
		$this->Qdata = $this->getData("SELECT prefix, descripcion, tarificacion,periodo_gracia, precio, id as Acciones FROM tarifas WHERE grupo_tarifa = '".$this->sessionGet("tarifa")."' LIMIT ".$this->Paginacion(500),true);

	}

	$this->tarifasEspeciales = $this->getData("SELECT prefix, precio FROM tarifas_especiales WHERE usuario_tarifa = '".$this->sessionGet("id")."'");

}

?> 