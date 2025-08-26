
<?php for ($i=0; $i < count($this->cabinas) ; $i++) { ?>
	<div class="col-md-6">
		<section class="card card-blue-fill">
			<header class="card-header">
				<div class="row">
					<div id="<?php echo "lastms_".$this->cabinas[$i]['name']; ?>" title="Cabina Inactiva" class="col-md-1"><span id="<?php echo "colorms_".$this->cabinas[$i]['name']; ?>" style="color: red" ><i class="fa fa-rss" aria-hidden="true"></i></span></div>
					<div class="col-md-3">Cabina Nº <?php echo $i+1 ?></div>
					<div class="col-md-6 text-center"><div class="digital big"><div id="<?php echo "monto_".$this->cabinas[$i]['name']; ?>" ></div></div></div>
					<div class="col-md-2">
						<button onclick="trash(<?php echo "'".$this->cabinas[$i]['name']."'"; ?>);" class="btn btn-default" title="Limpiar Cabina"><i class="font-icon font-icon-trash"></i></button>
					</div>
				</div>
			</header>
			<div style="min-height: 80px; max-height: 80px;" id="<?php echo "cab_".$this->cabinas[$i]['name']; ?>" class="card-block cab"></div>

			<div> 
				<table class="table table-fixed">
					<thead> 
						<tr> 
							<th width="30%">Fecha</th>
							<th width="20%">Destino</th> 
							<th width="20%">Número</th> 
							<th width="20%">Duración</th> 
							<th width="10%">Venta</th> 
						</tr> 
					</thead>
				</table>
			</div>
			<div id="<?php echo "reg_".$this->cabinas[$i]['name']; ?>" class="panel-footer" style="min-height: 80px; max-height: 80px;overflow-y: scroll;">

			</div>
		</section>
	</div>
<?php } ?>