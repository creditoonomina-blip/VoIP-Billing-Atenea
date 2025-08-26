<?php

# MODULO: usuarios
# AUTOR: Gianfranco Giordano & Jhoubert Rincon
# FECHA: 30/12/2016 - 09/05/2017

$this->nombreModulo = "Usuarios";
$this->botonesBarra = "<button title=\"Agregar Usuario\" id=\"newUser\" class=\"btn btn-success\"><i class=\"fa fa-plus\" aria-hidden=\"true\"></i></button>";

$this->Vista("user");
if( $this->logeado() == true ){

#==========================================================================
#				Limite: reseller -> reseller -> callShop
#==========================================================================

	$reseller_limit = 'id_grupo >';

#==========================================================================
#							Recargando usuarios
#==========================================================================

/*if( isset($_POST['recarga']) && $_POST['recarga'] != '' ) {

		function quitar( $variable ){

			$sig[]='.';
			$sig[]=',';
			return str_replace($sig,'',$variable);

		}

		$nota = ( isset($_POST['notarecarga']) ? $_POST['notarecarga'] : 'S/N' );
		$m = quitar($_POST['recarga']);
		$id = $_POST['idrecarga'];
		$auxCredit = "";
		$auxBalance = "";
		$pagoBalance = "";
		$s = 0;

		switch ($_POST['detailed']) {

			case '1':

				$s = $m;
				$pagoBalance = "saldo, pagos";
				$modPago = "contado";
				$auxBalance = "balance = balance+$m";
				(($this->sessionGet('id') == 1) ? $this->contable($m,$id, "Pago Contado") : ''); // Actualiza la informacion al sistema contable de SomosClick S.A.S

				break;

			case '2':

				$s = $m;
				$pagoBalance = "saldo, credito";
				$auxBalance="balance = balance+$m, credito=credito+$m";
				$modPago = "Credito";

				break;

			case '3':

				$pagoBalance = "saldo, pagos";
				$modPago = "pagoCredito";
				$auxBalance = "credito = credito-$m";
				(($this->sessionGet('id') == 1) ? $this->contable($m,$id,"Pago Credito") : ''); // Actualiza la informacion al sistema contable de SomosClick S.A.S

				break;
		}


		$sqlUpdate = "UPDATE usuarios SET ultimo_saldo=balance+$m, saldo_notificado=0, $auxBalance WHERE id=$id LIMIT 1";
		

		if($this->execMysql($sqlUpdate)) {

			$name = $this->sessionGet("nombre");
			if($this->execMysql("INSERT INTO reporte_pagos (banco,monto,fecha,transaccion,iduser,estado) VALUES ('Manual ($modPago)','$m',CURRENT_TIMESTAMP,'[$name]','$id',1);")){

				$sqlBalance = "INSERT INTO balance_pago($pagoBalance, estado, nota, iduser) VALUES($s, $m, 1, '$nota', $id)";

				if($this->execMysql($sqlBalance)) {

					$usr = $this->getData("SELECT 'n', nombre FROM usuarios WHERE id = '$id' LIMIT 1")['n'];

					switch ($modPago) {
						case 'pagoCredito':
							$this->sessionSet("mensaje","Se ha registrado un pago de credito a <b>$usr</b> de $<b>".number_format($m,2)."</b>");
							break;
						case 'Credito':
							$this->sessionSet("mensaje","Se ha generado un credito a <b>$usr</b> de $<b>".number_format($m,2)."</b>");
							break;
						case 'contado':
							$this->sessionSet("mensaje","Se ha registrado una recarga de contado a <b>$usr</b> de $<b>".number_format($m,2)."</b>");
							break;
						
						default:
							# code...
							break;
					}
					$this->redirect("?".MODULO);die();
				}

			} else {

				$this->execMysql("UPDATE usuarios SET balance=balance-$m WHERE id=$id $nAux LIMIT 1;");
				$this->sessionSet("mensaje","Error al recargar saldo. 1");
				$this->redirect("?".MODULO);die();
			}

		} else {

			$this->sessionSet("mensaje","Error al recargar saldo. 2");
			$this->redirect("?".MODULO);die();

		}

	unset($_POST['recarga']);
	unset($_POST['idrecarga']);



	} */

#==========================================================================
#					Minutos Libres de clientes 
#==========================================================================

if( isset($_POST['min_free'])  AND $_POST['min_free'] != "" ) {

	$sql = "UPDATE asterisk.usuarios SET min_free = '". $_POST['min_free'] ."', id_min_free = '". $_POST['free_plan'] ."' WHERE usuarios.id = '". $_POST['id_user_free'] ."' ";

	if( $this->execMysql( $sql ) == true ) {

		$this->sessionSet("mensaje", "Usuario actualizado exitosamente!");

	} else {

		$this->sessionSet("mensaje", "No se ha actualizado al usuario!");
	}

}

#==========================================================================
#					Editando usuarios en el sistema
#==========================================================================

if( isset($_POST['idEdit']) AND $_POST['idEdit'] != 0 && $this->isUser(1,6)) {

	if( isset($_FILES['avatar']) AND $_FILES['avatar'] != '' ) {

		((isset($_POST['dominio'])) ? $_FILES['avatar']['name'] = 'images/avatar/'.$_POST['dominio'].'.png' : $_FILES['avatar']['name'] = 'images/avatar/'.$_FILES['avatar']['name'].'.png' );

		if($_FILES['avatar']['type'] == "image/png") {

			if(copy($_FILES['avatar']['tmp_name'], $_FILES['avatar']['name']) == false) {

				unset($_FILES);
				unset($_POST['dominio']);
			}

		} else {

			unset($_FILES);
			unset($_POST['dominio']);

		}
	}

	# Editamos a los clientes del Reseller
	if( $_POST['tipo'] == 2 ) {

		$this->execMysql( "UPDATE usuarios SET enrutamiento = '".$_POST['ruta']."', activo = '".$_POST['estado']."' WHERE superior = ".$_POST['idEdit'] );

	}

	

	# Editamos el usuario
	$query = "UPDATE `asterisk`.`usuarios` SET ". ((isset($_POST["tipo"])) ? "`id_grupo` = '".$_POST["tipo"]."'" : '' ) ." ".( (isset($_POST['nombre'])) ? ", `nombre` = '".$_POST["nombre"]."'" : '' )." ".( (isset($_POST['usuarioEdit'])) ? ", `usuario` = '".$_POST['usuarioEdit']."'" : '' )." ".( (isset($_POST['passEdit']) AND $_POST['passEdit'] != '') ? ", `clave` = '".md5( SECURITY_SALT . $_POST['passEdit'] )."'" : '' )." ".( (isset($_POST['mail'])) ? ", `correo` = '".$_POST["mail"]."'" : '' )." ".( (isset($_POST['phone'])) ? ", `tlf` = '".$_POST["phone"]."'" : '' )." ".( (isset($_POST['direccion'])) ? ", `direccion` = '".$_POST["direccion"]."'" : '' )." ".( (isset($_POST['plan_electronicas'])) ? ", `plan_electronicas` = '".$_POST["plan_electronicas"]."'" : '' )." ". ((isset($_POST['estado'])) ? ", `activo` = '".$_POST['estado']."'" : '') ." ".( (isset($_POST['tarifa'])) ? ", `tarifa` = '".$_POST["tarifa"]."'" : '' )." ".( (isset($_POST['ruta'])) ? ", `enrutamiento` = '".$_POST["ruta"]."'" : '' )." ".( (isset($_FILES['avatar'])) ? ", `imagen` = '".$_FILES['avatar']['name']."'" : "'images/sc.png'" )." ". ( (isset($_POST['dominio'])) ? ", `domino` = '".$_POST["dominio"]."'" : '' ) ." WHERE `usuarios`.`id` = '{$_POST['idEdit']}';";

	if( $this->execMysql( $query ) == true ) {

		$this->sessionSet("mensaje", "Se a actualizado exitosamente a <b>". $_POST['nombre'] ."</b>");

	} else {

		$this->sessionSet("mensaje", "No se actualizó a <b>". $_POST['nombre'] .".</b>");
	}
	$this->redirect("?".MODULO);die();
}

#==========================================================================
#				Llenando los Selects de agregar usuarios
#==========================================================================

# TIPO USUARIO

	$tipoUsuarios  = $this->getData("SELECT id_grupo, nombre FROM `tipo_usuarios` WHERE ".$reseller_limit." ".$this->sessionGet("id_grupo")." ORDER BY `tipo_usuarios`.`nombre` ASC", FULLROWS);

	$this->tipo = '';
	for ($i=0; $i < count($tipoUsuarios) ; $i++) {

		$this->tipo .= "<option value=".$tipoUsuarios[$i]["id_grupo"].">".$tipoUsuarios[$i]["nombre"]."</option>";
	}

	if($this->isUser(6)){
		$this->tipo .= "<option value=\"3\">Cabinas</option>";
	}

# ENRUTAMIENTO

	$enrrutamiento = $this->getData("SELECT id as 'clave', nombre FROM `grupos_enrutamiento` ORDER BY `nombre` ASC", FULLROWS);

	$this->ruta = '';
	for ($i=0; $i < count($enrrutamiento) ; $i++) {

		$this->ruta .= "<option value=".$enrrutamiento[$i]["clave"].">".$enrrutamiento[$i]["nombre"]."</option>";
	}

# TARIFAS

	$tarifasUsuarios = $this->getData("SELECT id as 'clave', nombre FROM `grupos_tarifa` WHERE modo = 1 AND iduser =".$this->sessionGet("id"), FULLROWS);

	$this->tarifas = '';
	for ($i=0; $i < count($tarifasUsuarios) ; $i++) {

		$this->tarifas .= "<option value=".$tarifasUsuarios[$i]["clave"].">".$tarifasUsuarios[$i]["nombre"]."</option>";
	}

# PLAN RECARGAS ELECTRONICAS

	$planelect = $this->getData("SELECT id as 'clave', descripcion FROM `plan_recargas_electronicas` ORDER BY `plan_recargas_electronicas`.`porcentaje` ASC", FULLROWS);

	$this->electronicas = '';
	for ($i=0; $i < count($planelect) ; $i++) {

		$this->electronicas .= "<option value=".$planelect[$i]["clave"].">".$planelect[$i]["descripcion"]."</option>";
	}

}else{

	$this->redirect(LOGIN);
}

?>