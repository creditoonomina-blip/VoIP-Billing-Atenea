$( document ).ready(function() {

	var tableAdmin = $('#datatable-girosAdmin');
	var buttonsAdmin = "<button id=\"edit\" class=\"btn btn-primary btn-sm\"><i class=\"fa fa-info\" aria-hidden=\"true\"></i></button>";
	
	tableAdmin.dataTable({
		"createdRow": function( row, data, dataIndex ) {
			statusAdmin( row, data, dataIndex );
		},
		"lengthMenu": [ 25, 50, 75, 100 ],
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: tableAdmin.data('url'),
		"ordering": false,
	   "columnDefs": [ {
		            "targets": -1,
		            "data": null,
		            "defaultContent": buttonsAdmin
		        } ],
		"language" : {

		    "sProcessing":     null,
		    "sLengthMenu":     "Mostrar _MENU_ registros",
		    "sZeroRecords":    "No se encontraron resultados",
		    "sEmptyTable":     "Ningún dato disponible en esta tabla",
		    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
		    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
		    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
		    "sInfoPostFix":    "",
		    "sSearch":         "",
		    "searchPlaceholder": "Buscar",
		    "sUrl":            "",
		    "sInfoThousands":  ",",
		    "sLoadingRecords": "Cargando...",
		    "oPaginate": {
		        "sFirst":    "Primero",
		        "sLast":     "Último",
		        "sNext":     "Siguiente",
		        "sPrevious": "Anterior"
		    },
		    "oAria": {
		        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
		        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
		    }
		}
	});


	function statusAdmin( row, data, dataIndex ) {

        $('td:eq(7)', row).html( '<b>' + data[7] + '</b>' );

		if( data[1] == "0" ) {
        	$('td:eq(1)', row).html( '<span  title="Giro Pendiente" style="color: red;" class="fa fa-warning" aria-hidden="true"><i></i></span>' );
		}

	}

	$('#close-giro-admin').click(function(e) {

		$('#nombre_sc').empty();
		$('#formNewGiroAdmin')[0].reset();
		$('#modalGiroAdmin').modal('hide');
	});


	$('#cancel-giro-admin').click( function(e) {
		e.preventDefault();
		var datos = $('#formNewGiroAdmin').serialize();
    	var link = "?ajax_giros&rechazoGiroAdmin=true";
    	$.ajax({

			type: "GET",
			data: datos,
			url: link,
			dataType: "json"

		}).done(function( data ) {


			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function() {
			
			tableAdmin.fnDraw();
			$('#formNewGiroAdmin')[0].reset();
			$('#modalGiroAdmin').modal('hide');

		});

	});


$("#formNewGiroAdmin").submit(function(e) {
    e.preventDefault();    

    var formData = new FormData(this);

    $.ajax({
        url: $(this).attr("action"),
        type: 'POST',
        data: formData,
        success: function (dt) {
            dt = JSON.parse(dt);
            $.notify({
				title: "<strong>Mensaje</strong>",
				message: dt.mensaje
			});

			tableAdmin.fnDraw();
			$('#formNewGiroAdmin')[0].reset();
			$('#modalGiroAdmin').modal('hide');

        },
        cache: false,
        contentType: false,
        processData: false
    });
});


	$('#datatable-girosAdmin tbody').on( 'click', '#edit', function () {
    	
    	var sData = tableAdmin.fnGetData( $(this).parents('tr') );
    	console.log("ID: " + sData[8]);

    	var link = "?ajax_giros&girosGestion=true&id=" + sData[8];
    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$('#nombre_sc').html( data.nombre_sc );
			$('#userGiro').val( data.clave );
			$('#ci-giro-admin').val( data.ci_cuenta );
			$('#name-giro-admin').val( data.nombre_cliente );
			$('#n-cuenta-admin').val( data.n_cuenta );
			$('#banco-giro-admin').val( data.nombre_banco );
			$('#telf-giro-admin').val( data.telefono );
			$('#correo-giro-admin').val( data.correo );
			$('#t-cuenta-admin').val( data.tipo_cuenta );
			$('#monto-pesos-admin').val( data.monto_t );
			$('#t-cambio-admin').val( data.tasa_venta_cliente );
			$('#cambio-bs-admin').val( data.monto_bs );
			$('#cambio-bs-admin').val( data.monto_bs );

			$('#modalGiroAdmin').modal({backdrop: 'static', keyboard: false});

		});


    });


	var table = $('#datatable-giros');
	var buttons = "<button id=\"edit\" class=\"btn btn-primary-outline btn-sm\"><i class=\"fa fa-info\" aria-hidden=\"true\"></i></button>";

	table.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#id_user").val();

		   	$.ajax({

				type: "GET",
				url: "?ajax_giros&totalesGiros=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id,
				dataType: "json"

			}).done(function( data ) {

				$( api.column( 4 ).footer() ).html( '<label class="label label-primary"><b>'+ data.precio +'$</b></label>' );
	            $( api.column( 5 ).footer() ).html( '<label class="label label-warning"><b>'+ data.costo +'$</b></label>' );
	            $( api.column( 6 ).footer() ).html( '<label class="label label-'+(data.utilidad < 1 ? 'danger':'success')+'"><b>'+ data.utilidad +'$</b></label>' );

			});

		},
		"createdRow": function( row, data, dataIndex ) {
			statusGiro( row, data, dataIndex );
		},
		"lengthMenu": [ 5, 25, 50, 75, 100 ],
		"ordering": false,
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: table.data('url'),
	   "columnDefs": [ {
		            "targets": -1,
		            "data": null,
		            "defaultContent": buttons
		        } ],
		"language" : {

		    "sProcessing":     null,
		    "sLengthMenu":     "Mostrar _MENU_ registros",
		    "sZeroRecords":    "No se encontraron resultados",
		    "sEmptyTable":     "Ningún dato disponible en esta tabla",
		    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
		    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
		    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
		    "sInfoPostFix":    "",
		    "sSearch":         "",
		    "searchPlaceholder": "Buscar",
		    "sUrl":            "",
		    "sInfoThousands":  ",",
		    "sLoadingRecords": "Cargando...",
		    "oPaginate": {
		        "sFirst":    "Primero",
		        "sLast":     "Último",
		        "sNext":     "Siguiente",
		        "sPrevious": "Anterior"
		    },
		    "oAria": {
		        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
		        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
		    }
		}
	});

	function statusGiro( row, data, dataIndex ) {

		console.log(data[1]);

		if( data[1] == "0" ) {
        	$('td:eq(1)', row).html( '<i title="En espera" style="color: gold;" class="fa fa-warning" aria-hidden="true"></i> <label class="label label-warning"> En espera</label>' );
		} else if (data[1] == "1") {

        	$('td:eq(1)', row).html( '<i title="Aprobada" style="color: green;" class="fa fa-check" aria-hidden="true"></i> <label class="label label-success"> Aprobada</label>' );

		} else if (data[1] == "2") {

        	$('td:eq(1)', row).html( '<i title="Rechazada" style="color: red;" class="fa fa-times" aria-hidden="true"></i> <label class="label label-danger"> Rechazada </label>' );

		}

	}

	$('#n_cuenta').mask('0000-0000-0000-0000-0000', {placeholder: "0000-0000-0000-0000-0000"});
	$('#monto_pesos').mask('000,000,000', {reverse: true} );
	$('#n_cuenta').keyup( function() { buscarBanco( $('#n_cuenta').val() ); });
	$('#monto_pesos').keyup( function() { calcularCambio( $('#monto_pesos').val() ); });
	$('#t_cambio').keyup( function() { calcularCambio( $('#monto_pesos').val() ); });


	$('#datatable-giros tbody').on( 'click', '#edit', function () {

		console.log( "info giros" );
    	
    	var sData = table.fnGetData( $(this).parents('tr') );
    	console.log("ID: " + sData[7]);

    	var link = "?ajax_giros&girosGestion=true&id=" + sData[7];
    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$('#userGiro').val( data.clave );
			$('#ci-giro-info').val( data.ci_cuenta );
			$('#name-giro-info').val( data.nombre_cliente );
			$('#n-cuenta-info').val( data.n_cuenta );
			$('#banco-giro-info').val( data.nombre_banco );
			$('#telf-giro-info').val( data.telefono );
			$('#correo-giro-info').val( data.correo );
			$('#t-cuenta-info').val( data.tipo_cuenta );
			$('#monto-pesos-info').val( data.monto_t );
			$('#t-cambio-info').val( data.tasa_venta_cliente );
			$('#cambio-bs-info').val( data.monto_bs );
			$('#cambio-bs-info').val( data.monto_bs );
			$('#coment-info').val( data.comentario );
			$('#ref_img').attr("href", data.img );
			$('#modalInfoGiro').modal({backdrop: 'static', keyboard: false});

		});


    });


	$('#save-giro').click( function(e) {
		e.preventDefault();


		var pesos = $('#monto_pesos').val();
		if( parseInt(pesos.replace(",", "")) < 10000 || parseInt(pesos.replace(",", "")) == "") {

			alert("El monto minimo para transferencia es de 10.000 Pesos");

		}	else {

			var r = confirm("POR FAVOR, Antes de enviar el giro:\n\n1. VERIFICAR EL DINERO\n2. VERIFICAR DATOS DE LA CUENTA\n3. VERIFICAR TASAS");
			if( r == true ) {

				$('#save-giro').attr('disabled','disabled');
				var datos = $('#formNewGiro').serialize();
		    	var link = "?ajax_giros&newGiro=true";
		    	$.ajax({

					type: "GET",
					data: datos,
					url: link,
					dataType: "json"

				}).done(function( data ) {

					console.log( data.deudaGiros );

					$('#ggGirosD').html( '<span class="font-icon font-icon-revers"></span> ' + data.deudaGiros + "$");

					$.notify({
						title: "<strong>Mensaje</strong>",
						message: data.mensaje
					});

				}).always( function() {
					
					table.fnDraw();
					$('#formNewGiro')[0].reset();
					$('#save-giro').removeAttr("disabled");
					$('#modalGiro').modal('hide');

				});

			} else { }

			
		}


	});

	$('.giroNew').click( function(e) {

		var link = "?ajax_giros&tasa_giro=true";
    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {
			$('#t_cambio').val( data.tasa_venta_cliente );
			$('#modalGiro').modal({backdrop: 'static', keyboard: false});

		});

	});

	$('#close-giro').click(function(e) {
		e.preventDefault();
		$('#formNewGiro')[0].reset();
		$('#modalGiro').modal('hide');
	});

	$('#close-info-giros').click(function(e) {
		e.preventDefault();
		$('#formNewGiroinfo')[0].reset();
		$('#modalInfoGiro').modal('hide');
	});


	/* TABLA DE HISTORIA ADMIN */

	var tableHisto = $('#datatable-giros-histo');
	var buttons = "<button id=\"edit_histo\" class=\"btn btn-primary-outline btn-sm\"><i class=\"fa fa-info\" aria-hidden=\"true\"></i></button>";

	tableHisto.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#id_user").val();

		   	$.ajax({

				type: "GET",
				url: "?ajax_giros&totalesGiros=true&desde=" + desde + "&hasta=" + hasta + "&histoAdmin=true",
				dataType: "json"

			}).done(function( data ) {

				$( api.column( 5 ).footer() ).html( '<label class="label label-primary"><b>'+ data.precio +'$</b></label>' );
	            $( api.column( 6 ).footer() ).html( '<label class="label label-warning"><b>'+ data.costo +'$</b></label>' );
	            $( api.column( 7 ).footer() ).html( '<label class="label label-'+(data.utilidad < 1 ? 'danger':'success')+'"><b>'+ data.utilidad +'$</b></label>' );

			});

		},
		"createdRow": function( row, data, dataIndex ) {
			statusGiro( row, data, dataIndex );
		},
		"lengthMenu": [ 5, 25, 50, 75, 100 ],
		"ordering": false,
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: tableHisto.data('url'),
	   "columnDefs": [ {
		            "targets": -1,
		            "data": null,
		            "defaultContent": buttons
		        } ],
		"language" : {

		    "sProcessing":     null,
		    "sLengthMenu":     "Mostrar _MENU_ registros",
		    "sZeroRecords":    "No se encontraron resultados",
		    "sEmptyTable":     "Ningún dato disponible en esta tabla",
		    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
		    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
		    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
		    "sInfoPostFix":    "",
		    "sSearch":         "",
		    "searchPlaceholder": "Buscar",
		    "sUrl":            "",
		    "sInfoThousands":  ",",
		    "sLoadingRecords": "Cargando...",
		    "oPaginate": {
		        "sFirst":    "Primero",
		        "sLast":     "Último",
		        "sNext":     "Siguiente",
		        "sPrevious": "Anterior"
		    },
		    "oAria": {
		        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
		        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
		    }
		}
	});

	setInterval( function() {

		table.fnDraw();
		tableAdmin.fnDraw();

	} , 10000 );


	$('#datatable-giros-histo tbody').on( 'click', '#edit_histo', function () {
    	
    	var sData = tableHisto.fnGetData( $(this).parents('tr') );
    	console.log("ID: " + sData[8]);

    	var link = "?ajax_giros&girosGestion=true&id=" + sData[8];
    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$('#userGiro').val( data.clave );
			$('#ci-giro-info').val( data.ci_cuenta );
			$('#name-giro-info').val( data.nombre_cliente );
			$('#n-cuenta-info').val( data.n_cuenta );
			$('#banco-giro-info').val( data.nombre_banco );
			$('#telf-giro-info').val( data.telefono );
			$('#correo-giro-info').val( data.correo );
			$('#t-cuenta-info').val( data.tipo_cuenta );
			$('#monto-pesos-info').val( data.monto_t );
			$('#t-cambio-info').val( data.tasa_venta_cliente );
			$('#cambio-bs-info').val( data.monto_bs );
			$('#cambio-bs-info').val( data.monto_bs );
			$('#coment-info').val( data.comentario );
			$('#ref_img').attr("href", data.img );
			$('#modalInfoGiro').modal({backdrop: 'static', keyboard: false});

		});


    });

});


/* FIN DEL DOCUMENT READY */

function calcularCambio( monto ) {

	var cambio = $('#t_cambio').val();
	if(monto == "") { monto = 0; }
	var monto = monto.replace(",", "").replace(",", "");
	var cambio =  parseInt(monto) / cambio;
		cambio = Math.floor( cambio );
	console.log("MONTO: " + monto + " CAMBIO: " + cambio);
	$('#cambio_bs').val(  parseFloat( cambio ).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') );
}

function buscarBanco( str ) {

	var banco = {

      "0156": "100%BANCO",
      "0196": "ABN AMRO BANK",
      "0172": "BANCAMIGA BANCO MICROFINANCIERO, C.A.",
      "0171": "BANCO ACTIVO BANCO COMERCIAL, C.A.",
      "0166": "BANCO AGRICOLA",
      "0175": "BANCO BICENTENARIO",
      "0128": "BANCO CARONI, C.A. BANCO UNIVERSA",
      "0164": "BANCO DE DESARROLLO DEL MICROEMPRESARIO",
      "0102": "BANCO DE VENEZUELA S.A.I.C.A.",
      "0114": "BANCO DEL CARIBE C.A.",
      "0149": "BANCO DEL PUEBLO SOBERANO C.A.",
      "0163": "BANCO DEL TESORO",
      "0176": "BANCO ESPIRITO SANTO, S.A.",
      "0115": "BANCO EXTERIOR C.A.",
      "0003": "BANCO INDUSTRIAL DE VENEZUELA.",
      "0173": "BANCO INTERNACIONAL DE DESARROLLO, C.A.",
      "0105": "BANCO MERCANTIL C.A.",
      "0191": "BANCO NACIONAL DE CREDITO",
      "0116": "BANCO OCCIDENTAL DE DESCUENTO.",
      "0138": "BANCO PLAZA",
      "0108": "BANCO PROVINCIAL BBVA",
      "0104": "BANCO VENEZOLANO DE CREDITO S.A.",
      "0168": "BANCRECER S.A. BANCO DE DESARROLLO",
      "0134": "BANESCO BANCO UNIVERSAL",
      "0177": "BANFANB",
      "0146": "BANGENTE",
      "0174": "BANPLUS BANCO COMERCIAL C.A",
      "0190": "CITIBANK.",
      "0121": "CORP BANCA.",
      "0157": "DELSUR BANCO UNIVERSAL",
      "0151": "FONDO COMUN",
      "0601": "INSTITUTO MUNICIPAL DE CREDITO POPULAR",
      "0169": "MIBANCO BANCO DE DESARROLLO, C.A.",
      "0137": "SOFITASA"
  }

	var res = str.split("-", 1);
	$('#banco_giro').val( banco[ res[0] ] );
}