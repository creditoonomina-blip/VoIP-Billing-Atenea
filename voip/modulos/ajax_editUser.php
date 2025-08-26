<?php 
$this->Vista("null");

if( $this->logeado() == true ) {

#==========================================================================
#					Buscamos los datos del usuario
#==========================================================================

	$id = $_GET['id'];
	$userEdit = $this->getData("SELECT * FROM usuarios WHERE id={$id}", FULLROWS)[$id];

#==========================================================================
#				Limite: reseller -> reseller -> callShop
#==========================================================================

	$reseller_limit = 'id_grupo >';

#==========================================================================
#		Llenamos los select de tipo, enrutamiento, tarifa, activo
#==========================================================================

# TIPO USUARIO


	if( $userEdit['id_grupo'] == 2) {

		$tipoUsuarios  = $this->getData("SELECT id_grupo, nombre FROM `tipo_usuarios` WHERE ".$reseller_limit." ".$this->sessionGet("id_grupo")." ORDER BY `tipo_usuarios`.`nombre` ASC", FULLROWS);

		$tipo = '';
		for ($i=0; $i < count($tipoUsuarios) ; $i++) {

			if( isset($userEdit) AND ( $userEdit['id_grupo'] == $tipoUsuarios[$i]["id_grupo"] )) {
				
				$tipo .= "<option class=\"bg-primary\" value=".$tipoUsuarios[$i]["id_grupo"]." selected>".$tipoUsuarios[$i]["nombre"]."</option>";
			}
		}

	} else {

		$tipoUsuarios  = $this->getData("SELECT id_grupo, nombre FROM `tipo_usuarios` WHERE ".$reseller_limit." ".$this->sessionGet("id_grupo")." ORDER BY `tipo_usuarios`.`nombre` ASC", FULLROWS);

		$tipo = '';
		for ($i=0; $i < count($tipoUsuarios) ; $i++) {

			if( isset($userEdit) AND ( $userEdit['id_grupo'] == $tipoUsuarios[$i]["id_grupo"] )) {

				$tipo .= "<option class=\"bg-primary\" value=".$tipoUsuarios[$i]["id_grupo"]." selected>".$tipoUsuarios[$i]["nombre"]."</option>";
			}
		}

	}


# ENRUTAMIENTO

	$enrrutamiento = $this->getData("SELECT id as 'clave', nombre FROM `grupos_enrutamiento` ORDER BY `nombre` ASC", FULLROWS);

	$ruta = '';
	for ($i=0; $i < count($enrrutamiento) ; $i++) {

		if( isset($userEdit) AND ( $userEdit['enrutamiento'] == $enrrutamiento[$i]["clave"] )) {

			$ruta .= "<option class=\"bg-primary\" value=".$enrrutamiento[$i]["clave"]." selected>".$enrrutamiento[$i]["nombre"]."</option>";

		} else {

			$ruta .= "<option value=".$enrrutamiento[$i]["clave"].">".$enrrutamiento[$i]["nombre"]."</option>";

		}
	}

# TARIFAS

	$tarifasUsuarios = $this->getData("SELECT id as 'clave', nombre FROM `grupos_tarifa` WHERE modo = 1 AND iduser =".$this->sessionGet("id"), FULLROWS);

	$tarifas = '';
	for ($i=0; $i < count($tarifasUsuarios) ; $i++) {

		if( isset($userEdit) AND ( $userEdit['tarifa'] == $tarifasUsuarios[$i]["clave"] )) {

			$tarifas .= "<option class=\"bg-primary\" value=".$tarifasUsuarios[$i]["clave"]." selected>".$tarifasUsuarios[$i]["nombre"]."</option>";

		} else {

			$tarifas .= "<option value=".$tarifasUsuarios[$i]["clave"].">".$tarifasUsuarios[$i]["nombre"]."</option>";

		}

	}

# PLAN RECARGAS ELECTRONICAS

	$planelect = $this->getData("SELECT id as 'clave', descripcion FROM `plan_recargas_electronicas` ORDER BY `plan_recargas_electronicas`.`porcentaje` ASC", FULLROWS);

	$electronicas = '';
	for ($i=0; $i < count($planelect) ; $i++) {

		if( isset($userEdit) AND ( $userEdit['plan_electronicas'] == $planelect[$i]["clave"] )) {

			$electronicas .= "<option class=\"bg-primary\" value=".$planelect[$i]["clave"]." selected>".$planelect[$i]["descripcion"]."</option>";

		} else {

			$electronicas .= "<option value=".$planelect[$i]["clave"].">".$planelect[$i]["descripcion"]."</option>";

		}

	}


# ESTADO

	$estado='';

	if( $userEdit['activo'] == 1 ){

		$estado .= "<option class=\"bg-primary\" value=\"1\" selected> Activo </option>";
		$estado .= "<option value=\"0\"> Inactivo </option>";

	} else {

		$estado .= "<option class=\"bg-primary\" value=\"0\" selected> Inactivo </option>";
		$estado .= "<option value=\"1\"> Activo </option>";

	}
	


}else{

	$this->rediret(LOGIN);

}
?>

<form enctype="multipart/form-data" action="?user" method="post">
	<div class="row"><br>
	<input type="hidden" name="idEdit" value="<?php echo $id ?>">
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Nombre y Apellido</label>
			<div class="input-group">
				<div class="input-group-addon">
					<span class="fa fa-male"></span>
				</div>
				<input name="nombre" class="form-control" type="text" required="" value="<?php echo $userEdit['nombre'] ?>">
			</div>
		</div>
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Usuario</label>
			<div class="input-group">
				<div id="usuario_repetido">
					<!-- usuario repetido AJAX -->
				</div>
				<div class="input-group-addon">
					<span class="fa fa-user"></span>
				</div>
				<input name="usuarioEdit" class="form-control" id="usuario" type="text" required="" value="<?php echo $userEdit['usuario'] ?>">
			</div>
		</div>
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Clave</label>
			<div class="input-group">
				<div class="input-group-addon">
					<span class="fa fa-user-secret"></span>
				</div>
				<input name="passEdit" class="form-control" type="password">
			</div>
		</div>
	</div>
	<div class="row"><br>
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Correo</label>
			<div class="input-group">
			<div id="mail_repetido">
				<!-- mail repetido AJAX -->
			</div>
				<div class="input-group-addon">
					<span class="fa fa-envelope"></span>
				</div>
				<input id="mail" name="mail" class="form-control" type="email" required="" value="<?php echo $userEdit['correo'] ?>">
			</div>
		</div>
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Telefono</label>
			<div class="input-group">
				<div class="input-group-addon">
					<span class="fa fa-phone"></span>
				</div>
				<input name="phone" class="form-control" title="Solo se permiten números" pattern="[0-9]{1,15}" required="" type="text" value="<?php echo $userEdit['tlf'] ?>">
			</div>
		</div>
		<div class="col-md-4">
		<label class="form-label semibold" for="exampleInput">Dirección</label>
			<div class="input-group">
				<div class="input-group-addon">
					<span class="fa fa-map-marker"></span>
				</div>
				<input name="direccion" required="" class="form-control" type="text" value="<?php echo $userEdit['direccion'] ?>">
			</div>
		</div>

	</div>

	<div class="row"><br>
		<div class="col-md-4">
			<label class="form-label semibold" for="exampleInput">Departamento</label>
			<input name="departamento_user" readonly="" class="form-control" type="text" value="<?php echo $userEdit['departamento'] ?>">
			
		</div>
		<div class="col-md-4">
			
		<label class="form-label semibold" for="exampleInput">Municipio o Ciudad</label>
			<div class="input-group">
				<div class="input-group-addon">
					<span class="fa fa-map-marker"></span>
				</div>
				<input name="municipio_user" readonly="" class="form-control" type="text" value="<?php echo $userEdit['Municipio'] ?>">
			</div>

		</div>
		<div class="col-md-4">
			
			<label class="form-label semibold" for="exampleInput">Plan Electronicas</label>
			<select name="plan_electronicas" id="plan_electronicas" class="form-control">
				<?php echo $electronicas; ?>
			</select>

		</div>
	</div>

	<div class="row"><br><br>
		<div class= <?php echo ( $this->isUser(1) ? '"col-md-6"' : '"col-md-12"' ) ?> >
			<div class="form-group row">
				<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Tarifa</label>
				<div class="col-sm-10">
					<select name="tarifa" id="exampleSelect" class="form-control">
						<?php echo $tarifas; ?>
					</select>
				</div>
			</div>
		</div>
		<?php if( $this->isUser(1) ) { ?>
		<div class="col-md-6">
			<div class="form-group row">
				<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Ruta</label>
				<div class="col-sm-10">
					<select name="ruta" id="exampleSelect" class="form-control">
						<?php echo $ruta; ?>
					</select>
				</div>
			</div>
		</div>
		<?php } ?>
	</div>
	<div class="row"><br>
		<div class="col-md-6">
			<div class="form-group row">
				<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Estado</label>
				<div class="col-sm-10">
					<select name="estado" id="exampleSelect" class="form-control">
					<?php echo $estado; ?>
					</select>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group row">
				<label for="exampleSelect" class="col-sm-2 form-control-label semibold">Tipo</label>
				<div class="col-sm-10">
					<select name="tipo" id="tipocliente" class="form-control">
						<?php echo $tipo; ?>
					</select>
				</div>
			</div>
		</div>
		<br><br><div class="container-fluid">
			<div class="row">
				<div class="col-md-7">
				<label class="form-label semibold" for="exampleInput">Avatar</label>
					<div class="input-group">
						<div class="input-group-addon">
							<span class="fa fa-user"></span>
						</div>
						<input name="avatar" class="form-control" type="file">
					</div>
				</div>
				<div class="col-md-5">
					<div id="dominio_reseller">
						
					<?php if( $userEdit['id_grupo'] == 2): ?>

						<label class="form-label semibold" for="exampleInput">Dominio del revendedor</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-internet-explorer"></span>
							</div>
							<input name="dominio" class="form-control" type="text" value="<?php echo $userEdit['domino'] ?>">
						</div>

					<?php endif ?>

					</div>
				</div>
			</div><br>

			<div class="row">
				<div class="col-md-12 text-right">
					<button type="submit" class="btn btn-primary"><i class="fa fa-save" aria-hidden="true"></i></button>
			        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times" aria-hidden="true"></i></button>
				</div>
			</div>
		</div>
	</form>	
	<br>