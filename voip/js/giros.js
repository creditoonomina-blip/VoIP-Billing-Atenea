$( document ).ready(function() {
	actualizarInicio();

	$("#tasaVentaCliente").on("keyup", function() {

	 	var tasa_venta_cliente = parseFloat( $('#tasaVentaCliente').val() );
	 	var tasa_venta = ( tasa_venta_cliente * 0.95 );
	 	var tasa_compra = ( tasa_venta_cliente * 0.90 );

	 	if( isNaN(tasa_compra) ) { tasa_compra = 0; }
	 	if( isNaN(tasa_venta) ) { tasa_venta = 0; }

	 	$("#tasaCompra").val( tasa_compra.toFixed(8) );
	 	$("#tasaVenta").val( tasa_venta.toFixed(8) );

	 	if(  isNaN($('#tasaVentaCliente').val()) ) {$("#save-tasas").attr('disabled','disabled');} 
	 	else { $("#save-tasas").removeAttr("disabled"); }

	 	});

    $('#save-tasas').click( function( e ) {
    	var compra = $('#tasaCompra').val();
    	var venta = $('#tasaVenta').val();
    	var cliente = $('#tasaVentaCliente').val();
    	var link = "?ajax_giros&setCompra=true&tasaCompra=" + compra + "&tasaVenta=" + venta + "&tasaCliente=" + cliente;
    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function() {

			actualizarInicio();
			$('#tasaCompra').val("");
			$('#tasaVenta').val("");
		});

    });

});

function actualizarInicio() {

    var link = "?ajax_giros&act=true";
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		$("#tasa_compra").val( data.tasa_compra );
		$("#tasa_venta").val( data.tasa_venta );
		$("#tasa_venta_cliente").val( data.tasa_venta_cliente );
		$("#act_fecha").val( data.fecha );


	});
}