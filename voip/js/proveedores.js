var timerGet;

function tableProv() {

	var link = "?ajax_proveedores&table_prov=true";
	clearTimeout(timerGet);
	timerGet = setTimeout(tableProv,10000);
	$.ajax({
		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {
		$('#tabla_proveedores tbody').html(data.table);
		clearTimeout(timerGet);
		timerGet = setTimeout(tableProv,3000);
	}).always( function(){
		clearTimeout(timerGet);
		timerGet = setTimeout(tableProv,3000);

	} );

}

function delStats( id ) {

	var link = "?ajax_proveedores&stats_prov=true&id=" + id;
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		$.notify({
			title: "<strong>Mensaje</strong>",
			message: data.mensaje
		});

	}).always( function(){ tableProv(); });

}

function delProv( id ) {

	if( confirm("¿Esta Ud. seguro que desea ELIMINAR EL PROVEEDOR?" )) {

		var link = "?ajax_proveedores&del_prov=true&id=" + id;
		$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function(){ tableProv(); });

	}

}

function editProv( id ) {

	var link = "?ajax_proveedores&get_prov=true&id=" + id;
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		if( data.modo == '1' ) {

			$('#id_name_ip').val( data.nombre );
			$('#id_host_ip').val( data.host );
			$('#id_call_ip').val( data.calllimit );
			$("#id_nat_ip option[value='"+ data.nat +"']").attr("selected",true);
			$("#id_tari_ip option[value="+ data.tarifa +"]").attr("selected",true);
			$('#id_prov_ip').val( data.clave );
			$('#modal-pro-ip').modal({backdrop: 'static', keyboard: false});
		}

		if( data.modo == '2' ) {

			$('#id_call_gate').val( data.calllimit );
			$('#name_gate').val( data.nombre );
			$('#user_gate').val( data.user );
			$('#secret_gate').val( data.secret );
			$("#id_nat_gate option[value='"+ data.nat +"']").attr("selected",true);
			$("#id_tari_gate option[value="+ data.tarifa +"]").attr("selected",true);
			$('#id_prov_gate').val( data.clave );
			$('#modal-pro-gate').modal({backdrop: 'static', keyboard: false});
		}

		if( data.modo == '3' ) {

			$('#id_name_sip').val( data.nombre );
			$('#id_user_sip').val( data.user );
			$('#id_secret_sip').val( data.secret );
			$('#id_host_sip').val( data.host );
			$('#id_call_sip').val( data.calllimit );
			$("#id_nat_sip option[value='"+ data.nat +"']").attr("selected",true);
			$("#id_tari_sip option[value="+ data.tarifa +"]").attr("selected",true);
			$('#id_prov_sip').val( data.clave );
			$('#modal-pro-sip').modal({backdrop: 'static', keyboard: false});
		}

	} ).always( function(){} );

}

function activeProv( id ) {

	var link = "?ajax_proveedores&activar_prov=true&id=" + id;
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		$.notify({
			title: "<strong>Mensaje</strong>",
			message: data.mensaje
		});

	}).always( function(){ tableProv(); });

}

$( document ).ready(function() {

	tableProv();

   /*
	*	SIP
	*/

	// Abrimos el Modal SIP
	$('#b_sip').on( 'click', function () {
		$('#modal-pro-sip').modal({backdrop: 'static', keyboard: false});
	});

	// Cerramos el Modal SIP
	$('#close-pro-sip').on( 'click', function () {
		$('#id_prov_sip').val('');
		$('#form_prov_sip')[0].reset();
		$('#modal-pro-sip').modal('hide');
    });


    // Guardamos el nuevo Proveedor SIP
	$('#save-pro-sip').on( 'click', function ( e ) {
		
		e.preventDefault();
    	var datos = $('#form_prov_sip').serialize();
    	var link = "?ajax_proveedores&add_prov=true&id_m=3";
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

		}).always( function(){

			$('#id_prov_sip').val('');
			$('#form_prov_sip')[0].reset();
			$('#modal-pro-sip').modal('hide');
			tableProv();

		});

    });

   /*
	*	Gateway
	*/

	// Abrimos el Modal GATEWAY
	$('#b_gate').on( 'click', function () {
		$('#modal-pro-gate').modal({backdrop: 'static', keyboard: false});
	});

	// Cerramos el Modal GATEWAY
	$('#close-pro-gate').on( 'click', function () {
		$('#id_prov_gate').val('');
		$('#form_prov_gate')[0].reset();
		$('#modal-pro-gate').modal('hide');
    });


    // Guardamos el nuevo Proveedor GATEWAY
	$('#save-pro-gate').on( 'click', function ( e ) {
		
		e.preventDefault();

    	var datos = $('#form_prov_gate').serialize();
    	var link = "?ajax_proveedores&add_prov=true&id_m=2";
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

			$('#id_prov_gate').val('');
			$('#form_prov_gate')[0].reset();
			$('#modal-pro-gate').modal('hide');
			tableProv();

		});
		
    });

   /*
	*	IP
	*/

	// Abrimos el Modal IP
	$('#b_ip').on( 'click', function () {
		$('#modal-pro-ip').modal({backdrop: 'static', keyboard: false});
	});

	// Cerramos el Modal IP
	$('#close-pro-ip').on( 'click', function () {
		$('#id_prov_ip').val('');
		$('#form_prov_ip')[0].reset();
		$('#modal-pro-ip').modal('hide');
    });


    // Guardamos el nuevo Proveedor IP
	$('#save-pro-ip').on( 'click', function ( e ) {
		
		e.preventDefault();

    	var datos = $('#form_prov_ip').serialize();
    	var link = "?ajax_proveedores&add_prov=true&id_m=1";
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

			$('#id_prov_ip').val('');
			$('#form_prov_ip')[0].reset();
			$('#modal-pro-ip').modal('hide');
			tableProv();

		});
		
    });

});