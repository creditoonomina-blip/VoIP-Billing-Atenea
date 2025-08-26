<style type="text/css">
	/* CSS REQUIRED */
.state-icon {
    left: -5px;
}
.list-group-item-primary {
    color: rgb(255, 255, 255);
    background-color: rgb(66, 139, 202);
}

/* DEMO ONLY - REMOVES UNWANTED MARGIN */
.well .list-group {
    margin-bottom: 0px;
}

</style>

<section class="box-typical">
<br>
	<div class="box-typical-body">

		<form method="POST" action="?ruta&g=<?=$_GET['g'];?>">

			<div class="table-responsive">
				<div id="aplicado"></div>
			</div>

			<div class="row container-fluid contaa" align="center">
				<div class="col-sm-12">
					<i class="fa fa-spinner fa-pulse fa-2x fa-fw"></i>
					<span class="sr-only">Cargando...</span>
				</div>
			</div>
			
			<div class="container-fluid contaa" style="display:none">
				<div class="row">
					<div class="col-md-2">
						<label class="form-label semibold" for="exampleInput">País</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-pencil-square-o"></span>
							</div>
							<input type="text" id="prefFilt" class="form-control" onkeyup="getList(this.value);">
						</div>
					</div>
					<div class="col-md-2">
						<label class="form-label semibold" for="exampleInput">Prioridad</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-sort-numeric-asc"></span>
							</div>
							<input type="text" class="form-control" id="tipo" value="1" name="tipo">
						</div>
					</div>
					<div class="col-md-2">
						<label class="form-label semibold" for="exampleInput">Quitar</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-minus"></span>
							</div>
							<input type="text" class="form-control" id="tag" name="quitar">
						</div>
					</div>
					<div class="col-md-2">
						<label class="form-label semibold" for="exampleInput">Agregar</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-plus"></span>
							</div>
							<input type="text" class="form-control" id="tag" name="agregar">
						</div>
					</div>
					<div class="col-md-4">
						<label class="form-label semibold" for="exampleInput">Proveedor</label>
						<div class="input-group">
							<div class="input-group-addon">
								<span class="fa fa-shopping-cart"></span>
							</div>
							<select class="select2 form-control" id="proveedor" name="proveedor">
								<?php
									foreach ($this->proveedores as $key => $value) {
										echo '<option value="'.$key.'">'.$value.'</option>';
									}
								?>
							</select>
						</div>
					</div>
				</div><br>
				<div class="row">
					<div class="col-md-3"></div>
			        <div class="col-md-6">
			            <div class="well" style="max-height: 300px;overflow: auto;">
			        		<ul class="list-group checked-list-box" id="prefixList">

			                </ul>
			            </div>
			        </div>
				</div><br>
				<div class="row">
					<div class="col-md-12" align="center">
						<button class="btn btn-success-outline" type="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Agregar</button>
					</div>
				</div>
			</div>
			<br>
		</form>

</section>
	<section class="box-typical">
	<br>
	
	<div class="box-typical-body">	

			<div class="text-right">
			<button class="btn btn-danger-outline" onClick="clearRuta();"><i class="fa fa-eraser" aria-hidden="true"></i> Limpiar ruta</button> &nbsp; &nbsp;</div>
		
				<br><br>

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
									<input class="form-control" placeholder="Buscar (Ej. 57x)" type="text" id="ajaxTable_filter" onKeyUp="setFilter(this.value,this.id);">
								</div>
							</div>
						</div>

					</div><br>
			<table class="table table-hover table-condensed" id="ajaxTable" data-source="?ajax_ruta&grupo=<?=$_GET['g'];?>">
				<thead>
					<tr>
						<th>Prefix</th>
						<th>Quitar</th>
						<th>Agregar</th>
						<th>Nombre</th>
						<th>Prioridad</th>
						<th>No saltar</th>
						<th>-</th>
						<th width="5px"></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="8" align="center"><i id="" class="fa fa-spinner fa-pulse fa-1x fa-fw"></i><br>Cargando...</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td><label><input type="checkbox" onClick="checkUncheckAll();" id="checkALL"> Seleccionar todos</label></td>
						<td>
							<select class="form-control" onChange="actionAll(this.value);" id="xChange">
								<option value="">Seleccione una acción</option>
								<option value="del">Eliminar</option>
								<option value="onn">Activar</option>
								<option value="off">Desactivar</option>
								<option value="up">Subir priodidad</option>
								<option value="down">Bajar priodidad</option>
							</select>
						</td>
					</tr>
				</tfoot>
			</table>

			<nav class="text-center">
				<ul class="pagination" id="ajaxTable_pag">
				</ul>
			</nav>

				</div>


		</div>
	</section>

	</div>

</div>
</section>



<!-- Tarifas especiales -->
<div class="modal fade bs-example-modal-lg" id="modalPrefijos" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
     <div class="container-fluid">
		<section class="box-typical" id="prTbl">
			<header class="box-typical-header">
				<div class="tbl-row">
					<div class="tbl-cell tbl-cell-title">
						<h3>Prefijos</h3>
					</div>
				</div>
			</header>
			<div class="box-typical-body">
				<div class="row container-fluid" >
					<div class="col-sm-12">
						<form>
							
							<div class="tbl-cell tbl-cell-title">
								<h3>Agregar/Editar prefijo</h3>
							</div>
							<div class="row">
								<div class="col-md-3">Prefix<br><input type="text" name="prefix" id="prefix" class="form-control"></div>
								<div class="col-md-4">Nombre<input type="text" name="nombre" id="nombre" class="form-control"></div>
								<div class="col-md-3">País/ISO<br>
									<select class="form-control select2" id="pais">
										<?php
											$r=$this->getData("SELECT iso2,nombre FROM paises WHERE 1;");
											foreach ($r as $key => $value) {
												echo '<option value="'.$key.'">'.$value.'</option>';
											}
										?>
									</select>
								</div>
								<div class="col-md-1"><br><btn class="btn btn-primary" id="btnSavep" onClick="savePrefijo();">Guardar</btn></div>
							</div>
							<div class="row">
								<div class="col-md-12" align="center" id="saving" style="display:none">
									<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br>Guardando...
								</div>
							</div>
							<br>
						</form>
					</div>
				</div>

				<div class="row container-fluid" >
					<div class="col-sm-12">
						<form>
							<br>
							<div class="row">
							
							<div class="tbl-cell tbl-cell-title">
								<h3>Lista de prefijos</h3>
							</div>
						
						<div class="container-fluid">
							<div class="row">
								<div class="col-md-6">
									<div class="col-md-3">
										<select id="ajaxPrefixTable_filas" aria-controls="example" class="form-control input-sm" onChange="setFilas(this.value,this.id);"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="col-md-5"></div>
									<div class="col-md-7">
										<div class="input-group">
											<div class="input-group-addon">
												<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
											</div>
											<input class="form-control" placeholder="Buscar" type="text" id="ajaxPrefixTable_filter" onKeyUp="setFilter(this.value,this.id);">
										</div>
									</div>
								</div>

							</div>
						</div><br>

								<!--<div class="col-md-1">Filtro:</div>
								<div class="col-md-4"><input type="text" id="ajaxPrefixTable_filter" onKeyUp="setFilter(this.value);" class="form-control"></div>

								<div class="col-md-4"><select id="ajaxPrefixTable_filas" class="form-control" onChange="setFilas(this.value,this.id);"><option value="10">10</option><option value="15">15</option><option value="25">25</option><option value="30">30</option><option value="50">50</option><option value="100">100</option></select></div>-->

								
								<div class="col-md-4"><i id="ajaxPrefixTable_loading" style="display:none" class="fa fa-spinner fa-pulse fa-3x fa-fw"></i></div>
								
								<table class="table" id="ajaxPrefixTable" data-source="?atPrefix">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>País</th>
											<th>Prefijo</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="3" align="center"><i id="" class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><br>Cargando...</td>
										</tr>
									</tbody>
								</table>

								<nav class="text-center">
									<ul class="pagination" id="ajaxPrefixTable_pag">

									</ul>
								</nav>
							<br>
						</form>
					</div>
				</div>

			</div>
		</section>
      </div>
    </div>
  </div>
</div>






<script type="text/javascript">

	var ask = true;
	var actDesAux = "";
	function showPrfs(){
		$("#modalPrefijos").modal('show');
	}

	function initCharts(){
	

		$(".contaa").toggle("slow");
	
		$("#proveedor").change(function(){
			$.get("?ajax_opts&prefixProveedores="+$(this).val(),function(data){
				data = JSON.parse(data);
				var xAll;
				if(data.estado=="ok"){
					for (var i = data.result.length - 1; i >= 0; i--) {
						xAll += "<option value=\""+data.result[i].prefix+"\">"+data.result[i].prefix+" - "+data.result[i].descripcion+" ( $"+data.result[i].precio+" )</option>";
					}
				}else{
					xAll="";
				}
				$("#prefix").html(xAll);
			});
		});


		$("#prefix").change(function(){
			if($(".select2-selection__rendered").children("li").length == 1){
				$("#xTag").show();
			}else{$("#xTag").hide();}
		});

		$("#proveedor").change();

iniLL();

	}

function iniLL() {
    $('.list-group.checked-list-box .list-group-item').each(function () {
        
        // Settings
        var $widget = $(this),
            $checkbox = $('<input type="checkbox" class="hidden" name="prefix[]" value="'+this.value+'"/>'),
            color = ($widget.data('color') ? $widget.data('color') : "primary"),
            style = ($widget.data('style') == "button" ? "btn-" : "list-group-item-"),
            settings = {
                on: {
                    icon: 'glyphicon glyphicon-check'
                },
                off: {
                    icon: 'glyphicon glyphicon-unchecked'
                }
            };
            
        $widget.css('cursor', 'pointer')
        $widget.append($checkbox);

        // Event Handlers
        $widget.on('click', function () {
            $checkbox.prop('checked', !$checkbox.is(':checked'));
            $checkbox.triggerHandler('change');
            updateDisplay();
        });
        $checkbox.on('change', function () {
            updateDisplay();
        });
          

        // Actions
        function updateDisplay() {
            var isChecked = $checkbox.is(':checked');

            // Set the button's state
            $widget.data('state', (isChecked) ? "on" : "off");

            // Set the button's icon
            $widget.find('.state-icon')
                .removeClass()
                .addClass('state-icon ' + settings[$widget.data('state')].icon);

            // Update the button's color
            if (isChecked) {
                $widget.addClass(style + color + ' active');
            } else {
                $widget.removeClass(style + color + ' active');
            }
        }

        // Initialization
        function initList() {
            
            if ($widget.data('checked') == true) {
                $checkbox.prop('checked', !$checkbox.is(':checked'));
            }
            
            updateDisplay();

            // Inject the icon if applicable
            if ($widget.find('.state-icon').length == 0) {
                $widget.prepend('<span class="state-icon ' + settings[$widget.data('state')].icon + '"></span>');
            }
        }
        initList();
    });
    
    $('#get-checked-data').on('click', function(event) {
        event.preventDefault(); 
        var checkedItems = {}, counter = 0;
        $("#check-list-box li.active").each(function(idx, li) {
            checkedItems[counter] = $(li).text();
            counter++;
        });
        $('#display-json').html(JSON.stringify(checkedItems, null, '\t'));
    });
}


	function loadList(){
		var data = JSON.parse(this.responseText);
		 document.getElementById("prefixList").innerHTML= ""; 
		for (var i = 0; i < data.filas; i++) {
		    document.getElementById("prefixList").innerHTML=document.getElementById("prefixList").innerHTML+'<li class="list-group-item data-color="success" value="'+data.data[i].prefijo+'" name="prefix[]" id="p'+data.data[i].prefijo+'" data-checked="true">'+data.data[i].pais+''+ data.data[i].prefijo+' - '+ data.data[i].nombre+'</li>';
		}
		iniLL();
	}

	function getList(mFilt){

		if(mFilt.length >= 4){  ///// MINIMO 4 CARACTERES! 	
			clearTimeout(tWait);
			tWait=setTimeout(function() {
			 	var mReq = new XMLHttpRequest();
		        mReq.addEventListener("load", loadList);
				mReq.open("GET", "?atPrefix&tableid=ajaxTable&filas=999999&filter="+mFilt);
		        mReq.send();
	    	},350);
    	}


	}

        function actDesListener() {
            var d = this.responseText;
         	$.notify({title: "<strong>Mensaje</strong> ", message: d});
        }

        function activarDesactivar(val,dm,actDesAux){


        		var oReq = new XMLHttpRequest();
                
                if(actDesAux==""){
                	oReq.addEventListener("load", actDesListener);
                }else{
                	oReq.addEventListener("load", function (){
                		console.log(this.responseText);
                	});
                }
                
                oReq.open("GET", "?ajax_opts&ide="+val+"&"+actDesAux);
                oReq.send();
                
                var objBoton = document.getElementById(dm); 
                
                if(actDesAux==""){
	                if (objBoton.className == "btn btn-warning-outline btn-sm" ){
						objBoton.className = "btn btn-success-outline btn-sm";
						objBoton.innerHTML = "Activar";
	                }else{
						objBoton.className = "btn btn-warning-outline btn-sm";
						objBoton.innerHTML = "Desactivar";
	                }
                }else if(actDesAux=="dd=1"){
					objBoton.className = "btn btn-success-outline btn-sm";
					objBoton.innerHTML = "Activar";
                }else if(actDesAux=="aa=1"){
					objBoton.className = "btn btn-warning-outline btn-sm";
					objBoton.innerHTML = "Desactivar";

                }


                
        }  


        function ad_ns() {
            var re = this.responseText;
            if(re == "Ok"){
            	if($("#cambioIndex").is(":visible")){
					var cantidad = parseInt($("#cambioIndex").html());
					$("#cambioIndex").html((cantidad+1));
				}else{
					$.notify({
						title: "<strong>Mensaje</strong> ",
						message: "Cambio realizado con exito (<span id=\"cambioIndex\">1</span>).",

					},{
						delay:10000
					});
				}
            }else{
            	$.notify({title: "<strong>Mensaje</strong> ",message: "Error al modificar el id:"+re});
            	//$("#")
            	//$(this).parent().children()[0].id;
            	//document.getElementById(re).checked = false;
            }
            
        }
        function no_saltar(val){
        		var oReq = new XMLHttpRequest();
                oReq.addEventListener("load", ad_ns);
                oReq.open("GET", "?ajax_opts&ide_ns="+val);
                oReq.send();
        }  


 document.onreadystatechange = function () {
     if (document.readyState == "complete") {
     	
     	$(".iCheck-helper").click(function(){
  			no_saltar($(this).parent().children()[0].id);
  			console.log($(this).parent().children()[0].id);
  		});
   }
 }

function validateQty(event) {
    var key = window.event ? event.keyCode : event.which;

if (event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 46
 || event.keyCode == 37 || event.keyCode == 39 || event.keyCode == 188) {
    return true;
}
else if ( key < 48 || key > 57 ) {
    return false;
}
else return true;
};


function deleteRuta(grupo,id,that_id){

	if(ask)
    	var x = confirm("SE VA A ELIMINAR ESTE ELEMENTO DE LA RUTA, ESTAS SEGURO?");
    else{
    	x = true;
    }

    if (x){ 
        var tReq = new XMLHttpRequest();
        tReq.addEventListener("load", function(){
            var tResponse = this.responseText;

            if(tResponse == 'ok'){
				if($("#cnIndx").is(":visible")){
					var cantidad = parseInt($("#cnIndx").html());
					$("#cnIndx").html((cantidad+1));
				}else{
					$.notify({
						title: "<strong>Mensaje</strong> ",
						message: "Ruta eliminada correctamente.(<span id=\"cnIndx\">1</span>)",

					},{
						delay:10000
					});
				}

                $("#"+that_id).parent().parent().hide();

            }else{
            	if($("#cnIndx2").is(":visible")){
					var cantidad = parseInt($("#cnIndx2").html());
					$("#cnIndx2").html((cantidad+1));
				}else{
					$.notify({
						title: "<strong>Mensaje</strong> ",
						message: "Error al eliminar la ruta <span id=\"cnIndx2\">1</span>.",
					},{
						delay:10000
					});
				}


            }

        });
        tReq.open("GET", "?ajax_opts&delRuta="+id+"&grupo="+grupo);
        tReq.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        tReq.send();

    }else{
        //return false;
    } 
}

function clearRuta(){

	var procede = confirm("CUIDADO!! \nSE VAN A ELIMINAR TODOS LOS DATOS DE LA RUTA, ESTAS SEGURO?");
	if(procede){
		var tReq = new XMLHttpRequest();
		tReq.addEventListener("load", function(){
		    var tResponse = this.responseText;
		    if(tResponse == 'ok'){
				
				$.notify({
					title: "<strong>Mensaje</strong> ",
					message: "El enrutamiento ha sido limpiado completamente.<br> <b>Espere un momento...</B",
				});

				setTimeout(function(){
					window.location="?<?=MODULO."&g=".$_GET['g'];?>";
				},3000);

		    }else{
				
				$.notify({
					title: "<strong>Mensaje</strong> ",
					message: "Error al ejecutar la acción.",
				});
		    }
		});
		tReq.open("GET", "?ajax_opts&limpiarRuta="+<?=$_GET['g']?>);
		tReq.send();	
	}
}


function ePrior(id,mode){

	var actual = parseInt($("#prior_"+id).text());
	var procede = false;
	var valor = 0;
	if(mode == 'minus'){
		
		if(actual>1){
			procede = true;
			valor = -1;
		}else{
			$.notify({
				title: "<strong>Mensaje</strong> ",
				message: "La prioridad no puede ser menor a 1.",
			});
			procede = false;
		}

	}else if(mode == 'plus'){
		procede = true;
		valor = 1;
	}

	if(procede){
		var tReq = new XMLHttpRequest();
		tReq.addEventListener("load", function(){
		    var tResponse = this.responseText.split(":");
		    if(tResponse[0] == 'ok'){
		    	if($("#cnIndx3").is(":visible")){
					var cantidad = parseInt($("#cnIndx3").html());
					$("#cnIndx3").html((cantidad+1));
				}else{
					$.notify({
						title: "<strong>Mensaje</strong> ",
						message: "Prioridad cambiada correctamente. <span id=\"cnIndx3\">1</span>.",
					},{
						delay:10000
					});
				}

				$("#prior_"+id).text(tResponse[1]);

		    }else{
		    	if($("#cnIndx4").is(":visible")){
					var cantidad = parseInt($("#cnIndx4").html());
					$("#cnIndx4").html((cantidad+1));
				}else{
					$.notify({
						title: "<strong>Mensaje</strong> ",
						message: "Error al modificar prioridad. <span id=\"cnIndx4\">1</span>.",
					},{
						delay:10000
					});
				}

		    }
		});
		tReq.open("GET", "?ajax_opts&priorRuta="+id+"&valor="+valor);
		tReq.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
		tReq.send();	
	}



}
  
function checkUncheckAll(){
	var c = $("#checkALL").is(':checked');
	$( ".iCheck" ).prop('checked',c);
}

function actionAll(mod){

if(ask){
	ask = false;
	$( ".iCheck" ).each(function(){

		if($(this).is(':checked')){
			if(mod=='del'){
				$("#dr_"+$(this).val()).click();
			}else if(mod=='off'){
				console.log("des");
				activarDesactivar($(this).val(),'adid_'+$(this).val(),'dd=1');
			}else if(mod=='onn'){
				console.log("act");
				activarDesactivar($(this).val(),'adid_'+$(this).val(),'aa=1');
			}else if(mod=='up'){
				ePrior($(this).val(),"plus");
			}else if(mod=='down'){
				ePrior($(this).val(),"minus");
			}

		}else{
			console.log("Unchecked:" + $(this).val());
		}

	});
	
	actDesAux = "";
	$("#xChange").val("");
	$("#xChange").change();

}

	setTimeout(function(){ask = true;},500);


	

}


</script>