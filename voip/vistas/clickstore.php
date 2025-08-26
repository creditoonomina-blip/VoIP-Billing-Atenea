	<input type="hidden" id="cyberClick_id" value="<?php echo $this->sessionGet("id") ?>">
	<?php  if( $this->sessionGet("MEGAUSER") == "1" AND $this->sessionGet("clickstore") == "1" ) { ?>

		<div class="container-fluid">

			<div class="row">
				<div class="col-md-12">
					<div class="box-typical box-typical-padding">
						<b>Última Entrada: <?php echo $this->sessionGet("online"); ?> </b>
					</div>
				</div>
			</div>

		</div>

		<div class="container-fluid">
			
			<div class="row">
				
				<div class="col-md-12">
					<div class="box-typical box-typical-padding">

						<form action="?clickstore" method="post">
							<div class="row">
								<div class="col-md-5">
									<div class="form-group">
										<small class="text-center">Desde</small>
										<div class="input-group date">
											<input id="dateDesde" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
											<!--<span class="input-group-addon">
												<i class="font-icon font-icon-calend"></i>
											</span>-->
										</div>
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group">
										<small class="text-center">Hasta</small>
										<div class="input-group date">
											<input id="dateHasta" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
											<!--<span class="input-group-addon">
												<i class="font-icon font-icon-calend"></i>
											</span>-->
										</div>
									</div>
								</div>
								<div class="col-md-2 text-center" style="padding-top: 25px">
									<button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
								</div>
							</div>
						</form><br>

						<section class="card">
				            <header class="card-header">
				                Ventas del Mes
				            </header>
				            <div class="card-block">
				                <div id="spline-chart"></div>
				            </div>
				        </section> <br>

						<table class="table table-striped" cellspacing="0" id="datatable-clickstore" data-url="?ajax_click&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
							<thead>
								<tr>
									<th>Descripcion</th>
									<th>Internet</th>
									<th>Extras</th>
									<th>VoIP</th>
									<th>Recargas</th>
									<th>Giros</th>
									<th>Depositos</th>
									<th>Extracciones</th>
									<th>Saldo Caja</th>
									<th>Entrada</th>
									<th>Fecha</th>
								</tr>
							</thead>
							<tfoot>
				            <tr>
				               	<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
								<th>Totales: </th>
								<th></th>
								<th></th>
				            </tr>
				        	</tfoot>
							<tbody>
							</tbody>
						</table>

					</div>
				</div>

			</div>

		</div>

	<div class="container-fluid">
		<div class="box-typical box-typical-padding">
			<div class="row"><div class="col-md-12 text-center">Vista de vendedores ClickStore</div></div>
		</div>
	</div>

	<?php } ?>

		<div class="container-fluid">



			<div class="row">
				
				<div class="box-typical box-typical-padding">

					<header class="card-header"> Registro de ventas ClickStore </header> <br>

					<div class="row">

						<form enctype="multipart/form-data" action="?clickstore" method="POST">
							
							<div class="col-md-6">
								<input class="form-control" name="csv_internet" type="file" />
							</div>
							<div class="col-md-6">
								<button title="Subir CSV internet" type="submit" class="btn btn-success"> <i class="fa fa-upload"></i> </button>
							</div>

						</form>
						
					</div>

					<br><br>
					<form id="formventas">
						<div class="row">
						<input type="hidden" name="id_cyber" id="id_cyber" value="<?php echo $this->sessionGet("id") ?>">
						<?php if($this->getRegistro['reg'] == 0) { ?>

							<div class="col-md-7">

								<div class="col-md-3">

									<div class="form-control-wrapper form-control-icon-left">
										<input id="click_internet" name="internet" class="form-control" value="<?php echo $this->clickStoreInternet['internet'] ?>" type="text" readonly="">
										<i class="glyphicon glyphicon-globe color-blue"></i>
									</div>
									
								</div>
								<div class="col-md-3">

									<div class="form-control-wrapper form-control-icon-left">
										<input id="click_depositos" name="depositos" class="form-control" placeholder="Depositos" type="text">
										<i class="glyphicon glyphicon-save color-blue"></i>
									</div>
									
								</div>
								<div class="col-md-3">

									<div class="form-control-wrapper form-control-icon-left">
										<input id="click_extracciones" name="extracciones" class="form-control" placeholder="Extracciones" type="text">
										<i class="glyphicon glyphicon-open color-blue"></i>
									</div>
									
								</div>
								<div class="col-md-3">

									<div class="form-control-wrapper form-control-icon-left">
										<input id="click_caja" name="saldo_caja" class="form-control" placeholder="Saldo Caja" type="text">
										<i class="glyphicon glyphicon-usd color-blue"></i>
									</div>
									
								</div>
								
							</div>

							<div class="col-md-1 text-left">

							<?php if($this->getRegistro['reg'] == 0): ?>
								
								<button id="save-ventas" title="Guardar registro de ventas" class="btn btn-primary"><i class="fa fa-save"></i></button>

							<?php endif ?>

							</div>

							<div class="col-md-4">

							<section class="card card-green">
								<header class="card-header">
									Reporte de Ventas de ClickStore
								</header>
								<div class="card-block">

									<div class="row">
										
										<div class="col-md-12">
											
											<div class="form-group">
												<label class="form-label semibold" for="exampleInput">Internet</label>
												<div class="input-group">
													<div class="input-group-addon">$</div>
													<input style="font-weight: bold" class="form-control" id="exampleInputAmount" value="<?php echo  number_format($this->clickStoreInternet['internet'],0,',','.') ?>" type="text" readonly="">
													<div class="input-group-addon">.00</div>
												</div>
											</div>

										</div>

									</div>
									
									<div class="row">
										
										<div class="col-md-12">
											
											<div class="form-group">
												<label class="form-label semibold" for="exampleInput">VoIP</label>
												<div class="input-group">
													<div class="input-group-addon">$</div>
													<input style="font-weight: bold" class="form-control" id="exampleInputAmount" value="<?php echo  number_format($this->clickStoreVoip['venta_voip'],0,',','.') ?>" type="text" readonly="">
													<div class="input-group-addon">.00</div>
												</div>
											</div>

										</div>

									</div>
									<div class="row">

										<div class="col-md-12">
											
											<div class="form-group">
												<label class="form-label semibold" for="exampleInput">Recargas</label>
												<div class="input-group">
													<div class="input-group-addon">$</div>
													<input style="font-weight: bold" class="form-control" id="exampleInputAmount" value="<?php echo number_format($this->clickStoreRecargas['venta_recargas'],0,',','.') ?>" type="text" readonly="">
													<div class="input-group-addon">.00</div>
												</div>
											</div>

										</div>

									</div>
									<div class="row">

										<div class="col-md-12">
											
											<div class="form-group">
												<label class="form-label semibold" for="exampleInput">Extras</label>
												<div class="input-group">
													<div class="input-group-addon">$</div>
													<input style="font-weight: bold" class="form-control" id="exampleInputAmount" value="<?php echo number_format($this->clickStoreExtras['venta_extras'],0,',','.') ?>" type="text" readonly="">
													<div class="input-group-addon">.00</div>
												</div>
											</div>

										</div>
										
									</div>

								</div>
							</section>

							</div>
						<?php } else { ?>
						
						<div class="col-md-12">
							<section class="card card-green">
								<header class="card-header">
									Registros de ventas
									<button type="button" class="modal-close">
										<i class="font-icon-close-2"></i>
									</button>
								</header>
								<div class="card-block">
									<p class="card-text">El registro de ventas del dia de hoy fue exitosamente realizado</p>
								</div>
							</section>
						</div>

						<?php } ?>

						</div>
							

					</form>

				</div>
				
			</div>

			
		</div>

