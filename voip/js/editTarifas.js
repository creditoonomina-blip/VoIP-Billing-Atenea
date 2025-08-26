function delTarifa(){

	$("#botonesAgregar").hide("fast",function(){});
	$("#opciones").show("fast",function(){});
}

function addTarifa(){

	$("#botonesAgregar").show("fast",function(){});
	$("#opciones").hide("fast",function(){});
}

(function(){

function csvTarifas(){

	var csv = '<div class="box-typical box-typical-padding text-center">';
	csv +='<form action="?verTarifas&tarifa='+idTarifa+'" method="post" enctype="multipart/form-data">';
	csv +='<div class="row text-center">';
	csv +='<div class="col-lg-2"></div>';
	csv +='<div class="col-lg-6">';
	csv +='<fieldset class="form-group">';
	csv +='<label class="form-label semibold" for="exampleInput">Seleccionar el archivo de tarifas</label>';
	csv +='<input class="form-control" name="csvTarifa" id="exampleInput" type="file">';
	csv +='</fieldset>';
	csv +='</div>';
	csv +='<div class="col-lg-2 text-left">';
	csv +='<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>';
	csv +='<button class="btn btn-success-outline"><i class="fa fa-check" aria-hidden="true"></i></button>';
	csv +='&nbsp&nbsp';
	csv +='<button onclick=" addTarifa();return false; " class="btn btn-danger-outline"><i class="fa fa-times" aria-hidden="true"></i></button>';
	csv +='</div>';
	csv +='<div class="col-lg-2"></div>';
	csv +='</div>';
	csv +='<small class="text-muted">El tipo de archivo es .CSV, con la siguiente estructura: prefijo, descripcion, precio, cobro, gracia</small>';
	csv +='</form>';
	csv +='</div>';

	delTarifa();
	$("#opciones").html( csv );

}

function editar(){

var edit = '<div class="box-typical box-typical-padding text-center">';
	edit += '<form action="?verTarifas&tarifa='+idTarifa+'" method="post">';
	edit += '<div class="row text-center">';
	edit += '<div class="col-lg-3"></div>';
	edit += '<div class="col-lg-2">';
	edit += '<fieldset class="form-group">';
	edit += '<label class="form-label semibold" for="exampleInput">Prefijo</label>';
	edit += '<input class="form-control" required="required" name="prefixGrupo" placeholder="57x" type="text">';
	edit += '</fieldset>';
	edit += '</div>';
	edit += '<div class="col-lg-2">';
	edit += '<fieldset class="form-group">';
	edit += '<label class="form-label semibold" for="exampleInput">Precio</label>';
	edit += '<input class="form-control" required="required" name="newPriceR" placeholder="50" type="text">';
	edit += '</fieldset>';
	edit += '</div>';
	edit += '<div class="col-lg-2 text-left">';
	edit += '<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>';
	edit += '<button type="submit" class="btn btn-success-outline"><i class="fa fa-check" aria-hidden="true"></i></button>';
	edit += '&nbsp&nbsp';
	edit += '<button onclick=" addTarifa();return false; " class="btn btn-danger-outline"><i class="fa fa-times" aria-hidden="true"></i></button>';
	edit += '</div>';
	edit += '<div class="col-lg-3"></div>';
	edit += '</div>';
	edit += '<small class="text-muted"> X para todas las tarifas de ese prefijo. EJ: 57x para todos los iniciales con 57, 57 solo prefijo exacto</small>';
	edit += '</form>';
	edit += '</div>';

	delTarifa();
	$("#opciones").html( edit );

}

function agregar(editar=false,prefix,descripcion,precio,cobro,gracia){

var add = '<div class="box-typical box-typical-padding text-center">';
	add += '<form action="?verTarifas&tarifa='+idTarifa+(editar?'&id='+idTarifa:'')+'" method="post">';
	add += '<div class="row text-center">';
	add += '<div class="col-lg-2">';
	add += '<fieldset class="form-group">';
	add += '<label class="form-label semibold" for="exampleInput">Prefijo</label>';
	add += '<input class="form-control" required="required" name="prefix" value="'+prefix+'" id="exampleInput" placeholder="57" type="text">';
	add += '</fieldset>';
	add += '</div>';	
	add += '<div class="col-lg-2">';
	add += '<fieldset class="form-group">';
	add += '<label class="form-label semibold" for="exampleInput">Descripción</label>';
	add += '<input class="form-control" required="required" name="descripcion" value="'+descripcion+'" id="exampleInput" placeholder="Colombia" type="text">';
	add += '</fieldset>';
	add += '</div>';	
	add += '<div class="col-lg-2">';
	add += '<fieldset class="form-group">';
	add += '<label class="form-label semibold" for="exampleInput">Precio</label>';
	add += '<input class="form-control" required="required" name="precio" value="'+precio+'" id="exampleInput" placeholder="100" type="text">';
	add += '</fieldset>';
	add += '</div>';	
	add += '<div class="col-lg-2">';
	add += '<fieldset class="form-group">';
	add += '<label class="form-label semibold" for="exampleInput">Cobro</label>';
	add += '<select name="tarificacion" id="tarificacionSelect" class="form-control"><option value="1">Segundos</option><option value="2">2 seg</option><option value="3">3 seg</option><option value="4">4 seg</option><option value="5">5 seg</option><option value="6">6 seg</option><option value="7">7 seg</option><option value="8">8 seg</option><option value="9">9 seg</option><option value="10">10 seg</option><option value="11">11 seg</option><option value="12">12 seg</option><option value="13">13 seg</option><option value="14">14 seg</option><option value="15">15 seg</option><option value="16">16 seg</option><option value="17">17 seg</option><option value="18">18 seg</option><option value="19">19 seg</option><option value="20">20 seg</option><option value="21">21 seg</option><option value="22">22 seg</option><option value="23">23 seg</option><option value="24">24 seg</option><option value="25">25 seg</option><option value="26">26 seg</option><option value="27">27 seg</option><option value="28">28 seg</option><option value="29">29 seg</option><option value="30">30 seg</option><option value="31">31 seg</option><option value="32">32 seg</option><option value="33">33 seg</option><option value="34">34 seg</option><option value="35">35 seg</option><option value="36">36 seg</option><option value="37">37 seg</option><option value="38">38 seg</option><option value="39">39 seg</option><option value="40">40 seg</option><option value="41">41 seg</option><option value="42">42 seg</option><option value="43">43 seg</option><option value="44">44 seg</option><option value="45">45 seg</option><option value="46">46 seg</option><option value="47">47 seg</option><option value="48">48 seg</option><option value="49">49 seg</option><option value="50">50 seg</option><option value="51">51 seg</option><option value="52">52 seg</option><option value="53">53 seg</option><option value="54">54 seg</option><option value="55">55 seg</option><option value="56">56 seg</option><option value="57">57 seg</option><option value="58">58 seg</option><option value="59">59 seg</option><option value="60">Minutos</option></select>';
	add += '</fieldset>';
	add += '</div>';
	add += '<div class="col-lg-2">';
	add += '<fieldset class="form-group">';
	add += '<label class="form-label semibold" for="exampleInput">Gracia</label>';
	add += '<input class="form-control" required="required" name="periodo_gracia" value="'+gracia+'" id="exampleInput" placeholder="10" type="text">';
	add += '</fieldset>';
	add += '</div>';
	add += '<div class="col-lg-2 text-left">';
	add += '<label class="form-label semibold" for="exampleInput">&nbsp&nbsp&nbsp&nbsp</label>';
	add += '<button type="submit" class="btn btn-success-outline"><i class="fa fa-check" aria-hidden="true"></i></button>';
	add += '&nbsp&nbsp';
	add += '<button onclick="addTarifa();return false;" class="btn btn-danger-outline"><i class="fa fa-times" aria-hidden="true"></i></button>';
	add += '</div>';
	add += '</div>';
	add += '</form>';
	add += '</div>';


	delTarifa();
	$("#opciones").html( add );


	if(editar){
		$("#tarificacionSelect").val(cobro);
		console.log("##tarificacion cobro"+cobro);
	}
	

}

	$("#botonEditar").on("click", function(){ editar(); });
	$("#botonAdd").on("click", function(){agregar(false,"","","","","");});
	$("#botonCsv").on("click", function(){ csvTarifas(); });
	
	if(typeof editarTarifa != "undefined")
	if(editarTarifa == 1){agregar(true,prefix,descripcion,precio,cobro,gracia);}

})();