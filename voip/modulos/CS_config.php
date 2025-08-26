<?php

$this->Vista("configuraciones");
$this->nombreModulo = "Config CallShop";
$x = $this->logeado(true);

if($this->isUser(3)){

	$this->mode="Configuraciones de CallShop";
	$userid = $this->sessionGet("id");

	if(isset($_POST)){
		$clave_no_coincide = false;
		if(isset($_POST['clave'])){
			$vls = "";
			if($_POST['clave'] != ""){
				$newpw = md5(SECURITY_SALT.$_POST['clave']);

				if($_POST['clave'] == $_POST['clave2']){
					$vls .= ",clave = '$newpw'";
				}else{
					$clave_no_coincide=true;
				}
			}

			if($_POST['correo'] != ""){
				$correo = $_POST['correo'];
				$vls .= ",correo = '$correo'";
			}

			$upQry = "UPDATE usuarios SET modificado = CURRENT_TIMESTAMP $vls WHERE id = '$userid' LIMIT 1";
			//echo $upQry;
			if($this->execMysql($upQry)){

				if(!$clave_no_coincide){
					$this->mensaje="Se ha actualizados sus datos correctamente";	
				}else{
					$this->mensaje="CLAVE NO ACTUALIZADA.";	
				}
				
			}else{
				$this->mensaje="Error al actualzar datos, cotacte al administrador.";
			}


		}else{

			foreach ($_POST as $nombre => $valor) {
				if($r = $this->getData("SELECT 'id',id FROM config_user WHERE usuario='$userid' AND nombre='$nombre'")){
					if($this->execMysql("UPDATE config_user SET valor = '$valor' WHERE id = '".$r['id']."'")){
						$this->upok=1;
					}
				}else{
					if($this->execMysql("INSERT INTO config_user (nombre, valor, usuario, iduser) VALUES ('$nombre','$valor','$userid','$userid');")){
						$this->upok=1;
					}
				}
			}
		}
	}


	$data = $this->getData("SELECT nombre,valor FROM config_user WHERE usuario='".$userid."'",true);
	$this->usrCorreo = $this->getData("SELECT 'correo',correo FROM usuarios WHERE id='".$userid."'")['correo'];


	if(is_array($data)) foreach ($data as $idConfig => $row) {
		$fields[$row['nombre']] = $row['valor'];
	}

	$c_tarifica = "<select name=\"tarificacion\" class=\"form-control\">";
	for ($i=1; $i < 61; $i++) {
		$c_tarifica .= "<option value=\"".$i."\" ".((isset($fields['tarificacion']) AND $fields['tarificacion'] == $i) ? 'selected="selected"' :'').">".($i==60?'Minuto':($i==1?'Segundo':$i))."s</option>";
	}
	$c_tarifica .="</select>";

	$this->configFields[] = "Tipo de tarificación<br>$c_tarifica<br><br>";
	
	$c_percent = "<select name=\"porcentaje\" class=\"form-control\">";
	for ($i=100; $i < 251; $i=$i+10) {
		$c_percent .= "<option value=\"".$i."\" ".((isset($fields['porcentaje']) AND $fields['porcentaje'] == $i) ? 'selected="selected"' :'').">".$i."%</option>";
	}
	$c_percent .="</select>";

	$this->configFields[] = "Porcentaje de ganancia por defecto<br>$c_percent<br><br>";
	
}


?>
