<?php 
$this->Vista("null");
if($this->logeado() == true){


if(isset($_GET['id']) && $_GET['id'] != '') {

	$id = $_GET['id'];
	$datos = $this->getData("SELECT id as 'clave', nombre, CONCAT(FORMAT(balance,2),'$') as 'balance', CONCAT(FORMAT(credito,2),'$') as 'credito' FROM usuarios WHERE id='{$id}'", FULLROWS);

}

}else{

	$this->redirect(LOGIN);
}
?>
<label class="label label-primary">Usuario: </label><?php echo " ".$datos[0]['nombre']; ?>&nbsp&nbsp&nbsp&nbsp
<label class="label label-success">Balance: </label><?php echo " ".$datos[0]['balance']; ?>&nbsp&nbsp&nbsp&nbsp
<label class="label label-danger">Credito: </label><?php echo " ".$datos[0]['credito']; ?>&nbsp&nbsp&nbsp&nbsp
<input type="text" name="idrecarga" value="<?php echo $datos[0]['clave'] ?>" hidden="">