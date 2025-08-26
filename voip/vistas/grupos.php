

<section class="box-typical">
	<header class="box-typical-header">
		<div class="tbl-row">
			<div class="tbl-cell tbl-cell-title">
				<h3>Grupos de rutas</h3>
			</div>
		</div>
	</header>
	<div class="box-typical-body">
		<div class=" container-fluid" >
			<form action="?grupos" method="post">
				<div class="row">
					<div class="col-lg-6">
						<fieldset class="form-group">
							<label class="form-label semibold" for="exampleInput">Nuevo grupo</label>
							<input class="form-control" id="exampleInput" name="nombre" type="text">
							<small class="text-muted">Escriba el nombre del nuevo grupo</small>
						</fieldset>
					</div>
					<div class="col-lg-2">
						<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>
						<input type="submit" value="Crear Nueva Ruta"  class="btn btn-success" id="">
					</div>
				</div>
			</form>
			
			<div class="row">
				<div class="col-md-6">
					<?=$this->tblGrupos;?>
				</div>
			</div>

		</div>	
	</div>
</section>


<script type="text/javascript">
	
	function confirmDelete(usrs){

		if(usrs == 0){
			var x = confirm("La tarifa esta vacía, eliminar?");
		}else{
			var x = confirm("CUIDADO!! \n SE VA A ELIMINAR COMPLETAMENTE ESTA TARIFA,\n "+usrs+" USUARIOS TIENEN ASIGNADA ESTA RUTA ESTAS SEGURO QUE DESEA ELIMINARLA?");
		}

      if (x)
          return true;
      else
        return false;
    }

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

	$.post("?ajax_opts&grupoName",{id:id.replace("rowEd",""),nombre:$('#in_'+id).val()},function(data){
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

</script>