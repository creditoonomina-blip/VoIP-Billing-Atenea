<?php if($this->isUser(4)): ?>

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
			</ul>
		</div><!--.tabs-section-nav-->

		<div class="tab-content">
			<div role="tabpanel" class="tab-pane fade in active" id="tabs-res-all">

				<div class="container-fluid">
					<div class="row">
						<div class="col-md-3"></div>
						<div class="col-md-6">
							
							<div class="col-md-4">


							</div>
							<div class="col-md-4">

								<section title="Costos" class="widget widget-simple-sm-fill">
									<div class="widget-simple-sm-icon">
										<i class="font-icon font-icon-dots"></i>
									</div>
									<div class="widget-simple-sm-fill-caption"><?php echo $this->datos['costo'] ?></div>
								</section>
								
							</div>
							<div class="col-md-4">

								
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
		</div><!--.tab-content-->
	</section><!--.tabs-section-->

<?php endif ?>

<div clas="container-fluid">
	<input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
	<div class="box-typical box-typical-padding">
		<form action="?CS_reportes" method="post">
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

		<table class="table table-striped" cellspacing="0" id="datatable-reportecs" data-url="?ajax_reporteCs&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>&tipo=<?php echo $this->sessionGet("id_grupo"); ?>">
			<thead>
				<tr>
					<?php if( $this->sessionGet("id_grupo") == 4 ){ ?>
					<th>Fecha</th>
					<th>Pais</th>
					<th>Destino</th>
					<th>Duración</th>
					<th>Costo</th>
					<th>Balance</th>
					<?php }else{ ?>
					<th>Fecha</th>
					<th>Pais</th>
					<th>Destino</th>
					<th>Duración</th>
					<th>Precio</th>
					<th>Costo</th>
					<th>Utilidad</th>
					<th>Balance</th>
					<?php } ?>
				</tr>
			</thead>
			<tfoot>
            <tr>
				<?php if( $this->sessionGet("id_grupo") == 4 ){ ?>
               	<th></th>
				<th></th>
				<th></th>
				<th style="text-align:center"> Totales: </th>
				<th></th>
				<th></th>
				<?php }else{ ?>
               	<th></th>
				<th></th>
				<th></th>
				<th style="text-align:center"> Totales: </th>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
				<?php } ?>


            </tr>
        	</tfoot>
			<tbody>
			</tbody>
		</table>

	</div>

	<label class="label label-success"></label>
