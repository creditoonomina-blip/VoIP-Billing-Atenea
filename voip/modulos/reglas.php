<?php
$this->Vista("default");
$this->nombreModulo = "Reglas de marcado";
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	
	if($this->isUser()){
		$this->contenido='

		<h1>Reglas de marcado</h1><br>
		<div class="box-typical box-typical-padding">


		';

		$usr = $_GET['id']; #$this->sessionGet("id"); <-- Cuando se llama desde el menu!
		
		$reglas = array(
			'tabla' => 'reglas_marcado',
			'form'=>'?reglas'.( isset($_GET['regla']) ? '&regla='.$_GET['regla'] : '' ),
			'Regla' => array('name' =>'prefix','id'=>'prefix'),
			'Reemplazo' => array('name' =>'reemplazo','id'=>'reemplazo'),
			'Usuario' => array('name' =>'usuario','id'=>'prefix','type'=>'hidden', 'value'=>$usr),

		);


		if ( isset($_GET['regla']) ) {

			$this->id = isset($_GET['regla']) ? $_GET['regla'].'&id='.$_GET['id']	 : '&id='.$_GET['id']	;
			$this->okRedir = "?".MODULO.'&regla='.$_GET['regla'];	
			$editQry = "SELECT * FROM reglas_marcado WHERE id='".$this->id."' LIMIT 1";
			$this->alienEdit($editQry);

		}
		
		$this->okRedir = "?".MODULO.'&id='.$_GET['id'];	


		if(isset($_GET['del']) AND $_GET['del'] != '' ) { 

			$id = $_GET['del'];
			$delQry = "DELETE FROM reglas_marcado WHERE id='".$id."' AND usuario='".$usr."' LIMIT 1;";
			echo $delQry;
			
			if($this->execMysql($delQry) == 1) {

				$this->mensaje="Se ha eliminado la regla correctamente.";

			}else {

				$this->mensaje=$this->mysql_error;
			}

			$this->redirect("?reglas&id=".$_GET['id']);

		}


		$this->contenido.= $this->makeAlienForm($reglas). "<br><br>";

	
		$r = $this->getData("SELECT prefix as Regla,reemplazo,activo,id FROM reglas_marcado WHERE usuario = '$usr'",true);

		$rules = array(
			'activo' => array(1=>'Activo',2=>'Inactivo'),
			'id' => array('titulo'=>'Acciones','formato'=>'<a href="?'.MODULO.'&id='.$_GET['id'].'&regla={field}" class="btn btn-xs btn-primary-outline btn-sm">Editar</a> &nbsp <a href="?'.MODULO.'&id='.$_GET['id'].'&del={field}" class="btn btn-xs btn-danger-outline btn-sm">Eliminar</a>')
			);

		$this->contenido .= $this->arrayTable($r,1,$rules,'table-hover table-striped'). "</div>";


	}
}


?>