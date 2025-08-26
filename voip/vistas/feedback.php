<section class="card">
	<form enctype="multipart/form-data" method="post" action="?feedback">
		<div class="card-block">
		<h5 class="with-border">Nuevo ticket de soporte</h5>
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-6">
						<input type="text" name="titulo" class="form-control" placeholder="Asunto" required="">
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12"><br>
						<fieldset class="form-group">
							<textarea rows="2" class="form-control maxlength-simple" placeholder="Maxímo 200 caracteres" maxlength="200" required=""></textarea>
						</fieldset>
					</div>
				</div>
				<h6 class="with-border">Archivo adjunto</h6>
				<div class="row">
					<div class="col-xs-6">
						<input type="file" name="adjunto" class="form-control">
					</div>
				</div>
				<div class="row">
					<div class="col-xs-6"></div>
					<div class="col-xs-6 text-center">
						<fieldset class="form-group">
							<br><input type="submit" name="enviar" class="btn btn-primary" value="Enviar Ticket">
						</fieldset>
					</div>
					<div class="col-lg-6"></div>
				</div>
			</div>
		</div>
	</form>
</section>