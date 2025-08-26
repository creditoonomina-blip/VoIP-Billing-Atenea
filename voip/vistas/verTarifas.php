<script>
var idTarifa = '<?=$_GET['tarifa']?>';
var editarTarifa = '<?=$this->editarTarifa?>';
var prefix = "<?=($this->editarTarifa==0?'':$this->editValues['prefix'])?>";
var descripcion = "<?=($this->editarTarifa==0?'':$this->editValues['descripcion'])?>";
var precio = "<?=($this->editarTarifa==0?'':$this->editValues['precio'])?>";
var cobro = "<?=($this->editarTarifa==0?'':$this->editValues['tarificacion'])?>";
var gracia = "<?=($this->editarTarifa==0?'':$this->editValues['periodo_gracia'])?>";

</script>
<div id="botonesAgregar">
	<div class="box-typical box-typical-padding">
		<div class="row">
			<div class="col-lg-12">
				
				<div class="col-md-1">
					<a title="Volver" href="?tarifaAdmin" class="btn btn-primary-outline"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
				</div>

				<div class="col-md-11">
				<div align="right">
					<button  title="Agregar Tarifa" id="botonAdd" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i></button>
					<button  title="Cambio de tarifa por Prefijo" id="botonEditar" class="btn btn-warning"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
					<button  title="Cargar por archivo (.CSV)" id="botonCsv" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i></button>

				</div>
				</div>

			</div>
		</div>
	</div>
</div>
<div id="opciones">
</div>

<div class="box-typical box-typical-padding">
<?php
	if(!empty($this->list)) {
		echo $this->list;
	}else{
		echo '<label class="label label-danger">No hay tarifas para mostrar</label>';
	}
?>

</div>
<script type="text/javascript">
	
function filterReplace(){
	var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", function(){
			


			alert(oReq.responseText);
			
			//var x3 = parseInt(document.getElementById("prefixGrupo").value);
			//filter(x3);
		});
		var x1 = document.getElementById("prefixGrupo").value;
		var x2 = parseInt(document.getElementById("newPriceR").value);

		oReq.open("GET", "?ajax_opts="+idTarifa+"&setTarifa2="+x1+"&price="+x2);
		oReq.send();
}


function DeleteTarifa()
    {
      var x = confirm("SE VA A ELIMINAR ESTA TARIFA, ESTAS SEGURO?");
      if (x)
          return true;
      else
        return false;
    }


</script>