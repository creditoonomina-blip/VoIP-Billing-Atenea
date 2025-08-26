(function(){

	var $check_edit = $(".check_edit");

$check_edit.on("click", function(){

	if(($check_edit.is(":checked"))){

		console.log("esta seleccionado");
		var id = $check_edit.val();
		console.log("ID = "+id);


		
		$("").siblings('tr')
			.removeAll();

	}
	else{

		console.log("no esta seleccionado");

	}
	console.log("Termine el if");
});
























var contenido ='';
	contenido += '<div class="box-typical box-typical-padding text-center">';
	contenido += '<form action="?tarifasBase" method="post">';
	contenido += '<div class="row">';
	contenido += '<div class="col-lg-2">';
	contenido += '<input type="text" name="pais" class="form-control" placeholder="Pais">';
	contenido += '</div>';
	contenido += '<div class="col-lg-2">';
	contenido += '<input type="text" name="prefix" class="form-control" placeholder="Prefijo">';
	contenido += '</div>';
	contenido += '<div class="col-lg-2">';
	contenido += '<input type="text" id="precioTarifa" name="precio" class="form-control" placeholder="Precio">';
	contenido += '</div>';
	contenido += '<div class="col-lg-2">';
	contenido += '<input type="text" name="tarificacion" class="form-control" placeholder="Tarificación">';
	contenido += '</div>';
	contenido += '<div class="col-lg-2">';
	contenido += '<input type="text" name="gracia" class="form-control" placeholder="Periíodo de gracia">';
	contenido += '</div>';
	contenido += '<div class="col-lg-2">';
	contenido += '<button title="Agregar Nueva Tarifa" class="btn btn-success" type="submit"><i class="fa fa-check"></i></button>';
	contenido += '</div>';
	contenido += '</div>';
	contenido += '</form>';
	contenido += '</div>';

})();