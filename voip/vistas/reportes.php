	<?php if( $this->sessionGet("id") == 1 ): ?>
		
			<input type="hidden" id="isReseller" name="reseller" value="0">
			<section class="tabs-section">
				<div class="tabs-section-nav tabs-section-nav-inline">
					<ul class="nav" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" href="#tabs-res-all" role="tab" data-toggle="tab">
								Resumen Total
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-res-pro" role="tab" data-toggle="tab">
								Reporte por Proveedores
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-res-des" role="tab" data-toggle="tab">
								Reporte por Destino
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-res-ven" role="tab" data-toggle="tab">
								Reporte por Clientes
							</a>
						</li>
					</ul>
				</div><!--.tabs-section-nav-->

				<div class="tab-content">
					<div role="tabpanel" class="tab-pane fade in active" id="tabs-res-all">

						<div class="container-fluid">
							<div class="row">

								<div class="col-md-12">

									<section class="card">
							            <header class="card-header">
							                Ventas mes
							            </header>
							            <div class="card-block">
							                <div id="ventas-mes-sc"></div>
							            </div>
							        </section>

								</div>

							</div>
						</div>

					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-res-pro">

						<table class="table table-striped" cellspacing="0">
							<thead>
								<tr>
									<th>Proveedor</th>
									<th>Destino</th>
									<th>Minutos</th>
									<th>Min. Redondeados</th>
								</tr>
							</thead>
							<tbody>

								<?php for ($i=0; $i < count($this->proveedores); $i++) { ?>

							 	<tr> 
							 		<th scope="row"><?php echo $this->proveedores[$i]['proveedor'] ?></th> 
							 		<td><?php echo $this->proveedores[$i]['destino'] ?></td> 
							 		<td><?php echo $this->proveedores[$i]['min'] ?></td> 
							 		<td><?php echo $this->proveedores[$i]['minred'] ?></td>
							 	</tr> 

								<?php } ?>

							</tbody>
						</table>

					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-res-des">

						<table class="table table-striped" cellspacing="0">
							<thead>
								<tr>
									<th>Destino</th>
									<th>Minutos</th>
									<th>Min. Redondeados</th>
								</tr>
							</thead>
							<tbody>

								<?php for ($i=0; $i < count($this->destino); $i++) { ?>

							 	<tr> 
							 		<th scope="row"><?php echo $this->destino[$i]['destino'] ?></th> 
							 		<td><?php echo $this->destino[$i]['min'] ?></td> 
							 		<td><?php echo $this->destino[$i]['minred'] ?></td>
							 	</tr> 

								<?php } ?>



							</tbody>
						</table>

					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-res-ven">
						
						<table class="table table-striped" cellspacing="0">
							<thead>
								<tr>
									<th>Nombre Usuario</th>
									<th>Destino</th>
									<th>Minutos</th>
									<th>Min. Redondeados</th>
								</tr>
							</thead>
							<tbody>

								<?php for ($i=0; $i < count($this->clientes); $i++) { ?>

							 	<tr> 
							 		<th scope="row"><?php echo $this->clientes[$i]['usuario'] ?></th> 
							 		<td><?php echo $this->clientes[$i]['destino'] ?></td> 
							 		<td><?php echo $this->clientes[$i]['min'] ?></td> 
							 		<td><?php echo $this->clientes[$i]['minred'] ?></td>
							 	</tr> 

								<?php } ?>



							</tbody>
						</table>

					</div><!--.tab-pane-->
				</div><!--.tab-content-->
			</section><!--.tabs-section-->

			<input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
				<div class="box-typical box-typical-padding">
					<form action="?reportes" method="post">
						<div class="row">
							<div class="col-md-5">
								<div class="form-group">
									<small class="text-center">Desde</small>
									<div class="input-group date">
										<input id="dateDesde" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
									</div>
								</div>
							</div>
							<div class="col-md-5">
								<div class="form-group">
									<small class="text-center">Hasta</small>
									<div class="input-group date">
										<input id="dateHasta" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
									</div>
								</div>
							</div>
							<div class="col-md-2 text-center" style="padding-top: 25px">
								<button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
							</div>
						</div>
					</form><br>

					<table class="table table-striped" cellspacing="0" id="datatable-reporte" data-url="?ajax_reporte&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
						<thead>
							<tr>
								<th>Fecha</th>
								<th>Pais</th>
								<th>Destino</th>
								<th>IP</th>
								<th>Proveedor</th>
								<th>Usuario</th>
								<th>Duración</th>
								<th>Precio</th>
								<th>Costo</th>
								<th>Utilidad</th>
							</tr>
						</thead>
						<tfoot>
			            <tr>
			               	<th> </th>
							<th> </th>
							<th> </th>
							<th> </th>
							<th> </th>
							<th> </th>
							<th style="text-align:center"> Totales: </th>
							<th> </th>
							<th> </th>
							<th> </th>

			            </tr>
			        	</tfoot>
						<tbody>
						</tbody>
					</table>
				</div>

	<?php endif ?>
	<?php if( $this->isUser(2) ): ?>

	<input type="hidden" id="isReseller" name="reseller" value="1">
	<section class="tabs-section">
				<div class="tabs-section-nav tabs-section-nav-inline">
					<ul class="nav" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" href="#tabs-res-all" role="tab" data-toggle="tab">
								Resumen Total
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-res-des" role="tab" data-toggle="tab">
								Reporte por Destino
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#tabs-res-ven" role="tab" data-toggle="tab">
								Reporte por Clientes
							</a>
						</li>
					</ul>
				</div><!--.tabs-section-nav-->

				<div class="tab-content">
					<div role="tabpanel" class="tab-pane fade in active" id="tabs-res-all">

						<div class="container-fluid">
							<div class="row">
								<div class="col-md-3"></div>
								<div class="col-md-6">
									
									<div class="col-md-4">
										
										<section title="Ventas" class="widget widget-simple-sm-fill">
											<div class="widget-simple-sm-icon">
												<i class="font-icon font-icon-zigzag"></i>
											</div>
											<div class="widget-simple-sm-fill-caption"><?php echo $this->datos['ventas'] ?></div>
										</section>

									</div>
									<div class="col-md-4">

										<section title="Costos" class="widget widget-simple-sm-fill red">
											<div class="widget-simple-sm-icon">
												<i class="font-icon font-icon-dots"></i>
											</div>
											<div class="widget-simple-sm-fill-caption"><?php echo $this->datos['costo'] ?></div>
										</section>
										
									</div>
									<div class="col-md-4">

										<section title="Utilidad" class="widget widget-simple-sm-fill green">
											<div class="widget-simple-sm-icon">
												<i class="font-icon font-icon-ok"></i>
											</div>
											<div class="widget-simple-sm-fill-caption"><?php echo $this->datos['utilidad'] ?></div>
										</section>
										
									</div>




								</div>
							</div>
						</div>

					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-res-des">

						<table class="table table-striped" cellspacing="0">
							<thead>
								<tr>
									<th>Destino</th>
									<th>Minutos</th>
									<th>Min. Redondeados</th>
								</tr>
							</thead>
							<tbody>

								<?php for ($i=0; $i < count($this->destino); $i++) { ?>

							 	<tr> 
							 		<th scope="row"><?php echo $this->destino[$i]['destino'] ?></th> 
							 		<td><?php echo $this->destino[$i]['min'] ?></td> 
							 		<td><?php echo $this->destino[$i]['minred'] ?></td>
							 	</tr> 

								<?php } ?>



							</tbody>
						</table>

					</div><!--.tab-pane-->
					<div role="tabpanel" class="tab-pane fade" id="tabs-res-ven">
						
						<table class="table table-striped" cellspacing="0">
							<thead>
								<tr>
									<th>Nombre Usuario</th>
									<th>Destino</th>
									<th>Minutos</th>
									<th>Min. Redondeados</th>
								</tr>
							</thead>
							<tbody>

								<?php for ($i=0; $i < count($this->clientes); $i++) { ?>

							 	<tr> 
							 		<th scope="row"><?php echo $this->clientes[$i]['usuario'] ?></th> 
							 		<td><?php echo $this->clientes[$i]['destino'] ?></td> 
							 		<td><?php echo $this->clientes[$i]['min'] ?></td> 
							 		<td><?php echo $this->clientes[$i]['minred'] ?></td>
							 	</tr> 

								<?php } ?>



							</tbody>
						</table>

					</div><!--.tab-pane-->
				</div><!--.tab-content-->
			</section><!--.tabs-section-->

			<input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
				<div class="box-typical box-typical-padding">
					<form action="?reportes" method="post">
						<div class="row">
							<div class="col-md-5">
								<div class="form-group">
									<small class="text-center">Desde</small>
									<div class="input-group date">
										<input id="dateDesde" value="<?= $this->desde ?>" class="form-control" type="text" name="desde">
									</div>
								</div>
							</div>
							<div class="col-md-5">
								<div class="form-group">
									<small class="text-center">Hasta</small>
									<div class="input-group date">
										<input id="dateHasta" value="<?= $this->hasta ?>" class="form-control" type="text" name="hasta">
									</div>
								</div>
							</div>
							<div class="col-md-2 text-center" style="padding-top: 25px">
								<button title="Aplicar" class="btn btn-success" type="submit"> <i class="fa fa-check" aria-hidden="true"></i> </button>
							</div>
						</div>
					</form><br>

					<table class="table table-striped" cellspacing="0" id="datatable-reporte" data-url="?ajax_reporte&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
						<thead>
							<tr>
								<th>Fecha</th>
								<th>Pais</th>
								<th>Destino</th>
								<th>IP</th>
								<th>Usuario</th>
								<th>Duración</th>
								<th>Precio</th>
								<th>Costo</th>
								<th>Utilidad</th>
							</tr>
						</thead>
						<tfoot>
			            <tr>
			               	<th> </th>
							<th> </th>
							<th> </th>
							<th> </th>
							<th> </th>
							<th style="text-align:center"> Totales: </th>
							<th> </th>
							<th> </th>
							<th> </th>

			            </tr>
			        	</tfoot>
						<tbody>
						</tbody>
					</table>
				</div>

	<?php endif ?>