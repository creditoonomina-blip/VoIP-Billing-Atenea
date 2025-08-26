<?php
$this->vista("null");
if( $this->logeado(true) ) {

	if( $_GET['act'] ) {

		$id = $_GET['userData'];
		$tlf = $_GET['tlf'];
		$mail = $_GET['mail'];
		$add = $_GET['direccion'];

		$msn = "";
		$sql = "UPDATE usuarios SET correo = '". $mail ."', tlf = '". $tlf ."', direccion = '". $add ."', datos_actuales = 1 WHERE usuarios.id =" . $id;

		if( $this->execMysql($sql) ) { $msn = "Datos actualizados con EXITO!"; }
		else { $msn = "Ocurrio un ERROR, intentelo más tarde"; }

		$res = array('msn' => $msn );
		echo json_encode($res);

	}
}
?>