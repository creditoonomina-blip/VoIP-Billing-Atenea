<?php
/*
* MODULO CONFIGURACION
*
*
*
*/

$this->logeado(true);
if($this->isUser(1)){


	if(isset($_POST['guardar'])){
		unset($_POST['guardar']);
		foreach ($_POST as $key => $value) {
			$name = str_replace("_"," ", $key);
			$qry = "UPDATE config SET value='$value' WHERE name = '$name'";
			
			$this->execMysql($qry); 
		}
	}elseif(isset($_POST['smsServer'])){
		foreach ($_POST as $key => $value) {
			$i=$_POST['ip'];
			$u=$_POST['usuario'];
			$c=$_POST['clave'];
			$qry = "UPDATE equipos SET ip='$i', usuario='$u', clave='$c' WHERE id=1;";

			$x = $this->execMysql($qry);
			$this->mensaje="Se ha actualizado el servidor de SMS";
			
		}
	}

	$this->myConfs['Asterisk'] = $this->getData("SELECT * FROM config WHERE tipo='Asterisk' ORDER BY name asc",FULLROWS);
	$this->myConfs['Atenea'] = $this->getData("SELECT * FROM config WHERE tipo='Atenea' ORDER BY name asc",FULLROWS);
	$this->myConfs['Etc'] = $this->getData("SELECT * FROM config WHERE tipo='Etc' ORDER BY name asc",FULLROWS);




}else{
	$this->redirect("?inicio");
}


?>