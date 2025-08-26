<style type="text/css">
	.fa-4 {

    font-size: 2em;
}
</style>

<?php if($this->isUser(3,4)){ ?>
<section class="tabs-section">
	<div class="tabs-section-nav tabs-section-nav-icons">
		<div class="tbl">
			<ul class="nav" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" href="#tabs-1-tab-2" role="tab" data-toggle="tab" aria-expanded="false">
						<span class="nav-link-in">
							<span class="fa fa-shopping-cart"></span>
							Tarifas de Compra
						</span>
					</a>
				</li> 
			</ul>
		</div>
	</div><!--.tabs-section-nav-->
	<div class="tab-content">
		<div role="tabpanel" class="tab-pane active" id="tabs-1-tab-2" aria-expanded="false">
			<div class="container-fluid">
				<div class="tablaTarifas">
					<?=$this->compraTbl;?>
				</div>
			</div>	
		</div><!-- Tarifas de Compra -->
	</div><!--.tab-content-->
</section>
<?php }if($this->isUser(1,2)){ ?>
<section class="tabs-section">
	<div class="tabs-section-nav tabs-section-nav-icons">
		<div class="tbl">
			<ul class="nav" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" href="#tabs-1-tab-1" role="tab" data-toggle="tab" aria-expanded="false">
						<span class="nav-link-in">
							<i class="fa fa-calculator"></i>
							Tarifas de Venta
						</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-2" role="tab" data-toggle="tab" aria-expanded="false">
						<span class="nav-link-in">
							<span class="fa fa-shopping-cart"></span>
							Tarifas de Compra
						</span>
					</a>
				</li> 
				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-3" role="tab" data-toggle="tab" aria-expanded="false">
						<span class="nav-link-in">
							<span class="fa fa-mobile"></span>
							Planes de recargas
						</span>
					</a>
				</li> 
			</ul>
		</div>
	</div><!--.tabs-section-nav-->
	<div class="tab-content">
		<div role="tabpanel" class="tab-pane fade active in" id="tabs-1-tab-1" aria-expanded="true"><!-- Tarifas de Venta -->
			<div class="container-fluid">
			<form action="?tarifaAdmin" method="post">
				<div class="row">
					<div class="col-lg-6">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Nueva Tarifa</label>
							<input class="form-control" id="exampleInput" name="nombre" type="text">
							<small class="text-muted">Escriba el nombre de la nueva tarifa</small>
						</fieldset>
					</div>
					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">Tipo de moneda</label>
						<select id="exampleSelect" name="moneda" class="form-control">
							<option value="CoP">Pesos (COP$)</option>
						</select>
					</div>
					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>
						<button class="btn btn-success" type="submit" name="nuevaTarifaVenta"><i class="fa fa-plus" aria-hidden="true"></i></button>
					</div>
				</div>
			</form>	
				<div class="tablaTarifas">
					<?=$this->ventaTbl;?>
				</div> 
			</div>
		</div><!--.tab-pane-->
		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-2" aria-expanded="false">
			<div class="container-fluid">
			<?php }if($this->isUser(1)){ ?>
			<form action="?tarifaAdmin" method="post">
				<div class="row">
					<div class="col-lg-6">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Nueva Tarifa</label>
							<input class="form-control" id="exampleInput" name="nombre" type="text">
							<small class="text-muted">Escriba el nombre de la nueva tarifa</small>
						</fieldset>
					</div>
					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">Tipo de moneda</label>
						<select id="exampleSelect" name="moneda" class="form-control">
							<option value="CoP">Pesos (COP$)</option>
						</select>
					</div>

					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>
						<button class="btn btn-success" type="submit" name="nuevaTarifaCompra"><i class="fa fa-plus" aria-hidden="true"></i></button>
					</div>
				</div>
			</form>
				<div class="tablaTarifas">
					<?=$this->compraTbl;?>
				</div>
			<?php }if($this->isUser(2)){ ?>
				<div class="tablaTarifas">
					<?=$this->compraTbl;?>
				</div>
			<?php } ?>
			</div>	
		</div><!-- Tarifas de Compra -->


			<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-3" aria-expanded="false">
			<div class="container-fluid">
			<?php if($this->isUser(1)){ ?>
			<form action="?tarifaAdmin" method="post">
				<div class="row">
					<div class="col-lg-6">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Nuevo plan de recargas</label>
							<input class="form-control" id="exampleInput" name="nombre" type="text">
							<small class="text-muted">Nombre del plan</small>
						</fieldset>
					</div>

					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">Porcentaje</label>
						<select id="exampleSelect" name="porcentaje" class="form-control">
							<?php
							for ($perc=0; $perc < 100; $perc++) { 
								echo "<option value=\"".($perc/10)."\">".($perc/10)." %</option>";
							}
							?>
						</select>
					</div>
					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>
						<button class="btn btn-success" type="submit" name="nuevoPlanRecargas"><i class="fa fa-plus" aria-hidden="true"></i></button>
					</div>
				</div>
			</form>
				<div class="tablaTarifas">
					<?=""//.$this->compraTbl;?>
				</div>
			<?php }
			?>
			</div>	
		</div><!-- Tarifas de Compra -->



	</div><!--.tab-content-->





</section>


<script>

<?php 
	if($this->isUser(2)){

		?>
			function initCharts(){

           
			}
		<?php
	}
?>



var auxVar = {};
var idd;
var idd2;
var valXs;

function cancelbtn(id){
	$("#"+id).html(auxVar[id]);
}

function okbtn(id){

	var loading = '<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i> <span class="sr-only">Loading...</span>';
	
	idd=id;
	idd2=id.replace("rowEd","");
	valXs = $('#in_'+idd).val();

	$.post("?ajax_opts&tarifaName",{id:id.replace("rowEd",""),nombre:$('#in_'+id).val()},function(data){
		if(data == 1){
			$("#"+idd).html('<div id="'+idd+'">'+valXs+'</div>');
		}else{
			$("#"+idd).html('<div id="'+idd+'">'+auxVar[idd]+'</div>');
		}
	});
	$("#"+id).html(loading);

}

function kpVal(event,id){
	tecla = event.keyCode;
	console.log(tecla);
	if (tecla==13) {
		okbtn(id);
	}else if(tecla==27){
		cancelbtn(id);
	}

}
	

function editarNombre(id){
	auxVar[id] = $("#"+id).html();

	var input = '<div class="row"><div class="col-md-7"><input type="text" onkeyup="kpVal(event,\''+id+'\');" value="'+$("#"+id).text()+'" class="form-control deb" id="in_'+id+'"></div>';
	input += '<div class="col-md-4"><button onClick="okbtn(\''+id+'\');" class="btn btn-success-outline btn-xs"><span class="fa fa-check"></span></button> ';
	input += '<button  onClick="cancelbtn(\''+id+'\');" class="btn btn-danger-outline btn-xs"><span class="fa fa-times"></span></button></div></div>';
	$("#"+id).html(input);
	$("#in_"+id).focus();
	$("#in_"+id).select();
}



function ClearTarifa()
    {
      var x = confirm("SE ELIMINARAN LAS TARIFAS DE ESTE GRUPO, ESTAS SEGURO?");
      if (x)
          return true;
      else
        return false;
    }

function DeleteTarifa()
    {
      var x = confirm("SE VA A ELIMINAR COMPLETAMENTE ESTA TARIFA, ESTAS SEGURO?");
      if (x)
          return true;
      else
        return false;
    }

</script>