<?php
$ed = false;

?>


<script type="text/javascript">
/*
$(document).ready(function(){
		$(".pwWW").keyup(function(){
		if($("#pw").val()==""){
			$(".pwWW").removeAttr("required");
		}else{
			$(".pwWW").attr("required","required");
		}
	});

});
*/
</script>



<section class="box-typical">
	<header class="box-typical-header">
		<div class="tbl-row">
			<div class="tbl-cell tbl-cell-title">
				<h3>Datos de usuarios - Perfil</h3>
			</div>
		</div>
	</header>
	<div class="box-typical-body">	
		<form action="?perfil" method="post" enctype="multipart/form-data">
			<div class="col-md-2">Nombre</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-envelope"></span>
					</div>
					<input id="nombre" name="nombre" class="form-control" type="text" value="<?=$this->usrData['nombre'];?>">
				</div>
			</div><br><br>
			

			<div class="col-md-2">Usuario</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-user"></span>
					</div>
					<input id="usuario" name="usuario" class="form-control" type="text" value="<?=$this->usrData['usuario'];?>">
				</div>
			</div><br><br>
			

			<div class="col-md-2">Correo</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-envelope"></span>
					</div>
					<input id="correo" name="correo" class="form-control" type="email" value="<?=$this->usrData['correo'];?>">
				</div>
			</div><br><br>
			

			<div class="col-md-2">Avatar</div>
			<div class="col-md-4">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-link"></span>
					</div>
					<input id="imagen" name="imagen" class="form-control" type="text" value="<?=$this->usrData['imagen'];?>">
				</div>
			</div>
			<div class="col-md-6">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-file-image-o"></span>
					</div>
					<input id="imagen_file" name="imagen_file" class="form-control" type="file">
				</div>
			</div>

			<br><br><br>
			

			<!--<div class="col-md-2">Clave actual</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-asterisk"></span>
					</div>
					<input type="password" id="pw" class="form-control" name="claveActual" value="" placeholder="Actual">
				</div>
			</div><br><br>-->
			
			

			<div class="col-md-2">Nueva clave</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-asterisk"></span>
					</div>
					<input type="password" id="pw" class="form-control" name="clave" value="" placeholder="Nueva">
				</div>
			</div><br><br>
			

			<div class="col-md-2">Repetir nueva clave</div>
			<div class="col-md-10">
				<div class="input-group">
					<div class="input-group-addon">
						<span class="fa fa-asterisk"></span>
					</div>
					<input type="password" id="pw" class="form-control" name="clave2" value="" placeholder="Repetir">
				</div>
			</div><br><br>

<br>
			<div align="center"><input value="Guardar" class="btn btn-primary-outline" type="submit"></div><br><br>
		</form>

	</div>
</section>




