<?php

$this->nombreModulo = "Mi perfil";
$this->logeado(true);

$mmsje = "";
if($this->isUser()){

	$this->mode="Cambiar Clave";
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

			if($_POST['correo'] != "" OR $_POST['nombre'] != "" OR $_POST['usuario'] != ""){
				$correo = $_POST['correo'];
				$nombre = $_POST['nombre'];
				$usuario = $_POST['usuario'];
				
				$im = array_keys($_FILES)[0];

				if(isset($_FILES[$im]) && is_array($_FILES[$im]) && !empty($_FILES[$im]['tmp_name'])) {
					$this->procesarFiles(1);
					$_POST['imagen'] = $_POST['imagen_file'];

				}
				$imagen=$_POST['imagen'];

				$vls .= ",correo = '$correo',usuario = '$usuario',nombre = '$nombre', imagen='$imagen'";
			}



			$upQry = "UPDATE usuarios SET modificado = CURRENT_TIMESTAMP $vls WHERE id = '$userid' LIMIT 1";
			
			if($this->execMysql($upQry)){

				if(!$clave_no_coincide){
					$this->mensaje=$mmsje."Se ha actualizados sus datos correctamente";	
					$this->sessionSet("imagen",$_POST['imagen']);
					$this->sessionSet("nombre",$_POST['nombre']);
				}else{
					$this->mensaje=$mmsje."Claves no coinciden, verifique e intente de nuevo";	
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
	$this->usrData = $this->getData("SELECT * FROM usuarios WHERE id='".$userid."'",TRUE)[$userid];

}


?>