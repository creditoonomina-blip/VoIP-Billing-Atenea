	<div class="box-typical box-typical-padding">
			<h4>Reporte de Pagos y Recargas</h4>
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
				<button class="btn btn-success" onClick="return setExtraFilter();"> Aplicar </button>
			</div>
		</div>
	</div>

	<div class="box-typical box-typical-padding text-left">





				<div class="container-fluid">
					<div class="row">
						<div class="col-md-6">
							<div class="col-md-3">
								<select id="ajaxTable_filas" name="example_length" aria-controls="example" class="form-control input-sm" onChange="setFilas(this.value,this.id);"><option value="10">10</option><option value="25" selected>25</option><option value="50">50</option><option value="100">100</option></select>
							</div>
						</div>
						<div class="col-md-6 text-right">
							<div class="col-md-5"><i id="ajaxTable_loading" style="display:none" class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>
							<div class="col-md-7">
								<div class="input-group">
									<div class="input-group-addon">
										<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
									</div>
									<input class="form-control" placeholder="Buscar" type="text" id="ajaxTable_filter" onKeyUp="setFilter(this.value,this.id);">
								</div>
							</div>
						</div>

					</div>
				</div><br>


			<table class="table table-hover table-condensed" id="ajaxTable" data-source="?ajax_table&table=pagos_admin">
				<thead>
					<tr>
						<th>Fecha</th>
						<th>Cliente</th>
						<th>Monto de recarga</th>
						<th>Recargas a credito</th>
						<th>Pagos realizados</th>
						<th>Servicio</th>
						<th>Notas</th>
						<th>-</th>
					</tr>
				</thead>
				<tbody>
					<tr>
					<td colspan="6" align="center"><i id="" class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br>Cargando...</td>
					</tr>
				</tbody>
			</table>
			
			<nav class="text-center">
				<ul class="pagination" id="ajaxTable_pag">

				</ul>
			</nav>


		<?php //echo $this->listaPagosRecargas; ?>






		<hr>
		<div class="row text-right">
				 <div class="col-sm-6">
		                <div>
		                    <div class=""><h3>Totales:</h3></div>
		                </div>
		        </div><!--.col-->
		        <div class="col-sm-2">
		                <div>
		                    <div class="btn btn-primary"><b><?php echo $this->totalVoIP[0]['total']." $"; ?></b></div>
		                    <div class="caption"><b><div>Total VoIP</div></b></div>
		                </div>
		        </div><!--.col-->
		        <div class="col-sm-2">
		                <div>
		                    <div class="btn btn-success"><b><?php echo $this->totalElectronicas[0]['total']." $"; ?></b></div>
		                    <div class="caption"><b><div>Total Electronicas</div></b></div>
		                </div>
		        </div><!--.col-->
		        <div class="col-sm-2">
		                <div>
		                    <div class="btn btn-warning"><b><?php echo $this->totalGiros[0]['total']." $"; ?></b></div>
		                    <div class="caption"><b><div>Total Giros</div></b></div>
		                </div>
		        </div><!--.col-->
		    </div>
	</div>

	<script type="text/javascript">
		function setExtraFilter(){

			var xDesde = document.getElementById("dateDesde").value;
			var xHasta = document.getElementById("dateHasta").value; 
			extraFilter = "&dateDesde="+xDesde+"&dateHasta="+xHasta;
			filter = filter.split("&desde")[0];
			setFilter(filter,"ajaxTable");
			return false;
		}

	</script>