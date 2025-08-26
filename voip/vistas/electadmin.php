<div clas="container-fluid">
	<input id="id_user" type="hidden" value="<?php echo $this->sessionGet("id"); ?>">
	<div class="box-typical box-typical-padding">
		<form action="?electadmin" method="post">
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

		<table class="table table-striped" cellspacing="0" width="100%" id="datatable-electronicas-admin" data-url="?ajax_electadmin&tabla=true&desde=<?php echo $this->desde; ?>&hasta=<?php echo $this->hasta; ?>&id_user=<?php echo $this->sessionGet("id"); ?>">
			<thead>
				<tr>
					<th>Fecha</th>
					<th>Cliente</th>
					<th>IP Cliente</th>
					<th>Número</th>
					<th>Operador</th>
					<th>Monto Recarga</th>
					<th>Util. Recarga</th>
					<th>Estado</th>
					<th width="20%"> - </th>

				</tr>
			</thead>
			<tfoot>
            <tr>
               	<th></th>
				<th></th>
				<th></th>
				<th></th>
				<th style="text-align:center"> Totales: </th>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
            </tr>
        	</tfoot>
			<tbody>
			</tbody>
		</table>

	</div>
</div>