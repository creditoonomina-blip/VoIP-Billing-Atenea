<?php
/* Modulo de login creado por defecto - Veflat*/

if(isset($_POST)){
	if(isset($_POST['user']) AND isset($_POST['pass'])){
		if($this->login($_POST['user'],$_POST['pass'])){
			$this->sessionSet("mensaje","Hola <b>{$this->sessionGet('nombre')}</b>, Bienvenido de nuevo.");
			
			if($this->sessionGet("id_grupo")=="3"){
				$this->redirect("index.php?inicio");
			}else{
				$this->redirect("index.php?inicio");
			}

		}else {
			$this->sessionSet("mensaje",'<label class="label label-danger">Error: Usuario o clave invalida.</label><br><br>');
			$this->redirect(LOGIN);
		}
	}elseif(isset($_POST['user']) OR isset($_POST['pass'])){
		$this->sessionSet("mensaje",'<label class="label label-danger">Error: ingrese usuario y clave.</label><br><br>');
	}
}else
	$this->redirect(LOGIN);

if(!$this->logeado()){$this->redirect(LOGIN);}	


die();

?>