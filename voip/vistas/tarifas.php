<?php
	$ed = false;	
	if(isset($_GET['ed']) AND $_GET['ed'] != ""){$ed = true;}

	$adm = false;
	if($this->isUser(1)){
		$adm = true;
	}

	if(!isset($this->isCallshop)){
		$this->isCallshop = false;
	}

	if(!isset($this->reseller)){
		$this->reseller = false;
	}


	if(!isset($_GET['ed'])){
	 }else{
	 	$auxEd='<h4 align="center">Editar</h4>';
	 }
?>




<script type="text/javascript">

	function toggleadd(){
		element = document.getElementById("toggleadd");
			$("#addHidden").toggle("slow");
	}

	document.addEventListener("DOMContentLoaded", function(event) {
		var enterClick = document.getElementById("prefixID");

		enterClick.addEventListener("keyup", function(event) {
				event.preventDefault();
				if (event.keyCode == 13) {
						buscar();
				}
		});
	});




</script>




<div class="row">
	<div class="col-md-12">


		<div class="col-md-12 asd" id="puertos" style="display:block;">


<section class="tabs-section">
	<div class="tabs-section-nav tabs-section-nav-icons">
		<div class="tbl">
			<ul class="nav" role="tablist">
				
				<li class="nav-item">
					<a class="nav-link active" href="#tabs-1-tab-1" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<i class="glyphicon glyphicon-list-alt"></i>
							 &nbsp; &nbsp; &nbsp; &nbsp; Mis tarifas &nbsp; &nbsp; &nbsp; &nbsp;
						</span>
					</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="#tabs-1-tab-2" role="tab" data-toggle="tab">
						<span class="nav-link-in">
							<span class="glyphicon glyphicon-indent-left"></span>
							Actualizacion por prefijo
						</span>
					</a>
				</li>

			</ul>
		</div>
	</div><!--.tabs-section-nav-->

	<div class="tab-content">
		<div role="tabpanel" class="tab-pane fade in active" id="tabs-1-tab-1">
<div class="container-fluid">
				<div class="row">
					<section class="">



<script>

function agregar_t(){
	//alert("a");
	$("#ver_tarifas").hide();
	$("#crearTarifa").show(350);
}

function ver_t(){
	//alert("b");

	$("#crearTarifa").hide();
	$("#ver_tarifas").show(350);
}

</script>





						<header class="card-header">
						   Mis tarifas
						</header>



<br>
<?php if(!$this->isUser(4,3)): ?>
		<center>
			<ul id="generalTab" class="nav nav-tabs ul-edit" >
		       <?php
			       if(!$this->isUser(3,4)){
			       	?>
			       		<li class="<?php echo ($ed ? 'active':''); ?>"><a  onclick="agregar_t();"  href="#alert-tab" data-toggle="tab"><?php echo ($ed ? 'Editar':'Agregar'); ?></a></li>
			       <?php
			       }
		       ?>
		    </ul>
	    </center>

<?php endif; ?>


		<div id="crearTarifa" style="display:<?php echo ($ed?'block':'none'); ?>">

			<?php
				echo $auxEd.$this->contenido;
			?>

		</div>
		<div id="ver_tarifas" style="display:<?php echo ($ed?'none':'block'); ?>">

			<div class="col-md-6">
				<div class="col-md-9"><input type="text" id="prefixID" class="form-control" placeholder="Buscar: Ej: Colombia, 58, ven">
				</div><div class="col-md-3">
				<button class="btn btn-primary-outline btn-xm" onclick="buscar();">Buscar</button>
				</div>
			</div>
				

		<table id="myTbl" class="table table-bordered table-striped table-condensed cf">
			<tr>
				<th>Prefijo</th>
				<th>Descripcion</th>
				<th>Precio <?php echo (!$adm ? "Compra":""); ?>/<b style="font-size:xx-small;">Min</b></th>
				<th>Cobro</th>
				<th>Gracia</th>
				<?php echo ($this->isCallshop || $this->reseller ? "<th>Precio venta</th><th>Utilidad</th>":""); ?>
				<?php echo ($adm ? "<th>Acciones</th>":""); ?>

			</tr>

			<?php

			if(isset($this->Qdata) AND is_array($this->Qdata)){
				foreach ($this->Qdata as $key => $row){

					$tarifa = $row['precio'];

					if(is_array($this->tarifasEspeciales)){					
						if(isset($this->tarifasEspeciales[$row['prefix']])){
							$tarifa = $this->tarifasEspeciales[$row['prefix']];
						}
					}


					echo '<tr>
							<td>'.$row['prefix'].'</td>
							<td>'.$row['descripcion'].'</td>
							<td id="inline_precio_'.$row['Acciones'].'">'.$tarifa.'  - </td>
							<td>'.($row['tarificacion'] == 1 ? 'Segundos':($row['tarificacion'] == 60 ? 'Minutos':$row['tarificacion'].' Seg')).'</td>
							<td>'.$row['periodo_gracia'].'</td>
							'.($this->isCallshop ? '<td><div id="inline_'.$row['Acciones'	].'">'.($row['venta']!=null ? $row['venta']: 0).' <span class="fa fa-pencil editInline btn btn-sm btn-inline btn-primary-outline" onClick="editarTarifa(\''.$row['Acciones'].'\',\''.$row['venta'].'\');"></span></div></td>':'').'
							'.($this->reseller ? '<td>'.($row['venta']!=null ? $row['venta']: 0).'</td>':'').'
							'.($this->isCallshop  || $this->reseller ? '<td id="inline_utilidad_'.$row['Acciones'].'">'.($row['venta'] ? $row['venta']-$tarifa : '0').'</td>':"").'
							'.($adm ? '<td><a href="?'.MODULO.'&tarifa='.$_GET['tarifa'].'&ed='.$row['Acciones'].'" class="btn btn-warning btn-xs">Editar</a> <a href="?'.MODULO.'&tarifa='.$_GET['tarifa'].'&del='.$row['Acciones'].'" class="btn btn-danger btn-xs">Eliminar</a></td>':"").'
						</tr>';
				
				}
			}else{
				echo '<tr>
							<td class="" colspan="4">No existen tarifas en este grupo, agregue una.<a href="javascript:toggleadd();" align="center" class="btn btn-success btn-xs">Agregar nueva tarifa.</a></td>
	  				 </tr>';
			}

			?>
			</table>



		</div>
		</div>
	</div></div><!--.tab-pane-->
		<div role="tabpanel" class="tab-pane fade" id="tabs-1-tab-2"><?php
	if($this->isUser(1,3)){
?>
			
						<header class="card-header">
						   Cambio de tarifa por prefijo
						</header>

						<div class="card-block">
						<div class="col-md-3">
							Prefijo
							<input class="form-control" type="text" id="prefixGrupo" size="5">
						</div>
						<div class="col-md-3">
							Precio
							<input class="form-control" type="text" id="newPriceR" size="5" />
						</div><br>
						<div class="col-md-3">
							<button class="btn btn-info btn-xm" onclick="filterReplace();">Realizar cambio</button>
						</div><br>
							
							
							
							<br>
							<small><b>Nota:</b> Use 'X' para todas las tarifas de ese prefijo. 
							<br>EJ.<b>57x</b> para todos los iniciales con 57
							<br>Use <b>57</b> solo prefijo(57) exacto</small>

<?php } ?></div><!--.tab-pane-->
	</div><!--.tab-content-->
</section>


                </div>

			</div>


<style type="text/css">
.editInline{
	color:#E74C3C;
}

.editInline:hover {
    color:black;
    cursor:pointer; cursor: hand;
}


</style>
<script>
function reqListener () {

  	var res = this.responseText;
  	var eq = <?php echo ($adm ? "'<th>Acciones</th>'" : ($this->isCallshop || $this->reseller ? "'<th>Precio venta</th><th>Utilidad</th>'":"''") ); ?>;
  	if(res == "Sesion expirada."){window.location = "index.php";}

  	if(res != '0' && res != 'null' && res != '1'){

  		var rows = JSON.parse(res);



		var allTable = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th><th>Cobro</th><th>Gracia</th>"+eq+"</tr>	";
		for (var i = rows.length - 1; i >= 0; i--) {
			rows[i].tarificacion = (rows[i].tarificacion == 1 ? 'Segundos' : (rows[i].tarificacion == 60 ? 'Minutos' : rows[i].tarificacion+' Seg'));

			var dw  = <?php echo '"'.($adm ? '<a href=\"?'.MODULO.'&tarifa='.$_GET['tarifa'].'&ed=" + rows[i].Acciones +"\" class=\"btn btn-warning btn-xs\">Editar</a> <a href=\"?'.MODULO.'&tarifa='.$_GET['tarifa'].'&del=" + rows[i].Acciones +"\" class=\"btn btn-danger btn-xs\">Eliminar</a>':($this->isCallshop  || $this->reseller ? '<div id=\"inline_"+rows[i].Acciones+"\">"+(rows[i].venta!=null ? rows[i].venta : 0)+" <span class=\"fa fa-pencil editInline btn btn-sm btn-inline btn-primary-outline\" onClick=\"editarTarifa(\'"+rows[i].Acciones+"\',\'"+rows[i].venta+"\');\"></span></div></td><td id=\"inline_utilidad_"+rows[i].Acciones+"\">"+(rows[i].venta!=null ? (rows[i].venta-rows[i].precio) : 0)+"':"")).'"'  ?>;
			allTable = allTable + "<tr><td>" + rows[i].prefix +"</td><td>" + rows[i].descripcion +"</td><td id=\"inline_precio_"+rows[i].Acciones+"\">" + rows[i].precio +"</td><td>" + rows[i].tarificacion + "</td><td>" + rows[i].periodo_gracia + "</td><td>"+dw.replace("{f}",rows[i].Acciones)+"</td></tr>" ;
		};

		document.getElementById("myTbl").innerHTML = allTable;

  	}else if(res == '0'){
  		document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> No se han encontrado resultado para su busqueda... </td></tr>	";
  	}else if(res == '1'){
  		document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> La busqueda debe contenar al menos 1 numero </td></tr>	";
  	}else if(res == 'null'){
  		document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> Error en la busqueda... </td></tr>	";
  	}

}

function filterR(dff){
	var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", reqListener);
		oReq.open("GET", "?ajax_filtro&prefix="+dff);
		oReq.send();
}

function filterReplace(){
	var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", function(){
			alert(this.responseText);
			var x3 = parseInt(document.getElementById("prefixGrupo").value);
			filterR(x3);
		});
		var x1 = document.getElementById("prefixGrupo").value;
		var x2 = parseInt(document.getElementById("newPriceR").value);

		oReq.open("GET", "?ajax_opts&setTarifa2="+x1+"&price="+x2);
		oReq.send();
}


function kpVal(e,id,val) {
	tecla = (document.all) ? e.keyCode : e.which;
	console.log(tecla);
	var loading = '<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i> <span class="sr-only">Loading...</span>';

  if (tecla==13) {
		var oReq = new XMLHttpRequest();
		oReq.addEventListener("load", function() {
			var d = this.responseText;

			document.getElementById("inline_"+id).blur();
			document.activeElement.blur();

			var pr = parseInt(document.getElementById("inline_precio_"+id).innerHTML);
			document.getElementById("inline_"+id).innerHTML = "<div id=\"inline_"+id+"\">"+(val!=null ? val : 0)+" <span class=\"fa fa-pencil editInline btn btn-sm btn-inline btn-primary-outline\" onClick=\"editarTarifa('"+id+"','"+val+"');\"></span></div>";
			document.getElementById("inline_utilidad_"+id).innerHTML= parseInt(val-pr);
		});


		oReq.open("GET", "?ajax_opts&setTarifa="+id+"&price="+val);
		oReq.send();
		document.getElementById("inline_"+id).innerHTML = loading;

	}else if(tecla==27){
		document.getElementById("cancelbtn_"+id).click();
	}
}

var idd;
var idd2;
var valXs;

function okbtn(id){

	var loading = '<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i> <span class="sr-only">Loading...</span>'
	
	idd=id;
	idd2=id.replace("rowEd","");
	valXs = $('#textInline_'+idd).val();


	var oReq = new XMLHttpRequest();
	oReq.addEventListener("load", function() {
	  	var d = this.responseText;

	  	document.getElementById("inline_"+id).blur();
	  	document.activeElement.blur();

	  	var pr = parseInt(document.getElementById("inline_precio_"+id).innerHTML);
	  	document.getElementById("inline_"+id).innerHTML = "<div id=\"inline_"+id+"\">"+(valXs!=null ? valXs : 0)+" <span class=\"fa fa-pencil editInline btn btn-sm btn-inline btn-primary-outline\" onClick=\"editarTarifa('"+id+"','"+valXs+"');\"></span></div>";
	  	document.getElementById("inline_utilidad_"+id).innerHTML= parseInt(valXs-pr);
	});

	oReq.open("GET", "?ajax_opts&setTarifa="+id+"&price="+valXs);
	oReq.send();


}


function revertInline(inline,target){
	document.getElementById(atob(target)).innerHTML = atob(inline);
}



function editarTarifa(id,venta){

	var inlineC = document.getElementById("inline_"+id).innerHTML;
	if(venta == null || venta == "null" || venta == "" || venta == 'undefined'){venta = 0;}

	var input = '<div class="row"><div class="col-md-7"><input class="form-control" id="textInline_'+id+'" type="text" value="'+venta+'" onkeyup="kpVal(event,\''+id+'\',this.value);" onfocus="this.select();"></div>';


input += '<div class="col-md-5"><button onClick="okbtn(\''+id+'\');" class="btn btn-success-outline btn-xs"><span class="fa fa-check"></span></button> ';


input += '<button id="cancelbtn_'+id+'" onClick="revertInline(\''+btoa(inlineC)+'\',\''+btoa("inline_"+id)+'\');" class="btn btn-danger-outline btn-xs"><span class="fa fa-times"></span></button></div></div>';



	document.getElementById("inline_"+id).innerHTML = input;

	document.getElementById("textInline_"+id).focus();


}


function buscar(){
  	var eq = <?php echo ($adm ? "'<th>Acciones</th>'":"''"); ?>;

<?php

	if($this->isCallshop){
		echo 'document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> Cargando... </td></tr>	"';
	}elseif($adm){
		echo 'document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> Cargando... </td></tr>	"';
	}else{
		echo 'document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> Cargando... </td></tr>	"';
	}

?>

  	document.getElementById("myTbl").innerHTML = "<tr><th>Prefijo</th><th>Descripcion</th><th>Precio</th>"+eq+"</tr><tr><td colspan=\"4\" align=\"center\"> Cargando... </td></tr>	";
	var pref = $("#prefixID").val();

	filterR(pref);

}

</script>
