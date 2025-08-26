$( document ).ready(function() {

   /*
	*
	* Configuariones de la tabla principal de usuarios del sistema
	*
	*/
	var table = $('#datatable-user');

	var button ="<div class=\"dropdown\">";
        button +="<button class=\"btn dropdown-toggle\" id=\"dd-header-add\" type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">"
        button +="<span class=\"font-icon font-icon-zigzag\"></span>";
        button +="</button>";
        button +="<div class=\"dropdown-menu\" aria-labelledby=\"dd-header-add\">";

		button += "<button title=\"Magic Plan\" id=\"magicPlan\" class=\"dropdown-item\"><i class=\"fa fa-magic\" aria-hidden=\"true\"></i> Magic Plan</button>&nbsp";
		button += "<button title=\"Recargas\" id=\"recarga\" class=\"dropdown-item\"><i class=\"fa fa-battery-quarter\" aria-hidden=\"true\"></i> Recargas</button>&nbsp";
		button += "<button title=\"Cuentas\" id=\"cuentaSip\" class=\"dropdown-item\"><i class=\"fa fa-phone\" aria-hidden=\"true\"></i> Cuentas SIP</button>&nbsp";
		button += "<button title=\"Ajustes de usuario\" id=\"edit\" class=\"dropdown-item\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i> Ajustes Usuario</button>&nbsp";
		button += "<button title=\"Info\" id=\"info\" class=\"dropdown-item\"><i class=\"fa fa-info\" aria-hidden=\"true\"></i> Información</button>&nbsp";
		button += "<button title=\"Elimniar\" id=\"del\" class=\"dropdown-item\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i> Eliminar</button>&nbsp";
		button += "<button title=\"Entrar\" id=\"logIn\" class=\"dropdown-item\"><i class=\"fa fa-sign-in\" aria-hidden=\"true\"></i> Entrar</button>";

           
        button +="</div>";
    	button +="</div>";

	
	table.dataTable({

		"createdRow": function( row, data, dataIndex ) {
			colorType( row, data, dataIndex );
		},
		"lengthMenu": [ 5, 25, 50, 75, 100 ],
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: table.data('url'),
		"ordering": false,
	   "columnDefs": [ {
		            "targets": 2,
		            "data": null,
		            "defaultContent": button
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


   /*
	*
	* En estos metodos vamos a cambiar los datos por iconos
	*
	*/
	function colorType( row, data, dataIndex ) {

		if( data[11] == "1" ) {
        	$('td:eq(11)', row).html( '<i title="Usuario activo" style="color: green;" class="fa fa-check" aria-hidden="true"></i>' );
		}
		else {
        	$('td:eq(11)', row).html( '<i title="Usuario inactivo" style="color: red;" class="fa fa-times" aria-hidden="true"></i>' );
		}

		if( data[9] == "Cabina" ) { 
			$('td:eq(9)', row).html( '<i title="Cabina Telefónica" style="color: orange;" class="fa fa-usd" aria-hidden="true"> <i class="fa fa-phone-square" aria-hidden="true"></i></i>' );
		}

		if( data[9] == "Troncal" ) {
        	$('td:eq(9)', row).html( '<i title="Troncal" style="color: green;" class="fa fa-usd" aria-hidden="true"> <i class="fa fa-road" aria-hidden="true"></i></i>' );
		}

		if( data[9] == "Reseller" ) {
        	$('td:eq(9)', row).html( '<i title="Reseller" style="color: blue;" class="fa fa-usd" aria-hidden="true"> <i class="fa fa-recycle" aria-hidden="true"></i></i>' );
		}

		if( data[0] == '0' ) {
			$('td:eq(0)', row).html( '<i title="'+data[0]+'ms" style="color: gold;" class="fa fa-link" aria-hidden="true"></i>' );
		}
		if( data[0] == '-1' ) {
			$('td:eq(0)', row).html( '<i title="'+data[0]+'ms" style="color: red;" class="fa fa-rss" aria-hidden="true"></i>' );
		}
		if( data[0] >= 900 ) {
			$('td:eq(0)', row).html( '<i title="'+data[0]+'ms" style="color: orange;" class="fa fa-rss" aria-hidden="true"></i>' );
		} 
		if( data[0] < 900 && data[0] > 0 ) {
			$('td:eq(0)', row).html( '<i title="'+data[0]+'ms" style="color: #35CE25;" class="fa fa-rss" aria-hidden="true"></i>' );
		}
		if( data[0] == null ) {
			$('td:eq(0)', row).html( '<i title="Sin Cuenta" style="color: black;" class="fa fa-times" aria-hidden="true"></i>' );
		}

		$('td:eq(1)', row).html( "<span style=\"font-weight: bold\">" + data[1] + "</span>" );

		if( data[3] < 10000 ) {
			$('td:eq(3)', row).html( "<b><span style=\"color: orange\">" + parseFloat(data[3]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span></b>" );
		} else $('td:eq(3)', row).html( "<span style=\"color: green\">" + parseFloat(data[3]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span>" );

		if( data[4] > 0 ) {
			$('td:eq(4)', row).html( "<b><span style=\"color: red\">" + parseFloat(data[4]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span></b>" );
		} else $('td:eq(4)', row).html( "<span style=\"color: green\">" + parseFloat(data[4]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span>" );

		if( data[5] > 0 ) {
			$('td:eq(5)', row).html( "<b><span style=\"color: red\">" + parseFloat(data[5]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span></b>" );
		} else $('td:eq(5)', row).html( "<span style=\"color: green\">" + parseFloat(data[5]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span>" );
		
		if( data[6] > 0 ) {
			$('td:eq(6)', row).html( "<b><span style=\"color: red\">" + parseFloat(data[6]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span></b>" );
		} else $('td:eq(6)', row).html( "<span style=\"color: green\">" + parseFloat(data[6]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span>" );

		if( data[7] > 0 ) {
			$('td:eq(7)', row).html( "<b><span style=\"color: red\">" + parseFloat(data[7]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span></b>" );
		} else $('td:eq(7)', row).html( "<span style=\"color: green\">" + parseFloat(data[7]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" + "</span>" );

	}

   /*
	*
	* Agregamos la clave sugerida al input
	*
	*/
    $('.newPw').click(function() { 

    	$('.SIPsecret').val( passPw() ); //Nuevo SIP
    	$('.SIPsecretEdit').val( passPw() ); //Editando SIP

    });




   /*
	*
	* Abrimos el Modal de Informacion y bloqueamos salidas por teclado y fondo
	*
	*/
    $('#datatable-user tbody').on( 'click', '#info', function () {
    	
    	var sData = table.fnGetData( $(this).parents('tr') );
		infoUser(sData[2]);

    });

   /*
	*
	* Cerramos el Modal de informacion y lo reseteamos
	*
	*/    
	$('#close-info').on( 'click', function () {
		$('#modal-info').modal('hide');
    });




















   /*
	*
	* Abrimos el Modal de MagicPlan y bloqueamos salidas por teclado y fondo
	*
	*/
    $('#datatable-user tbody').on( 'click', '#magicPlan', function () {
    	
    	var sData = table.fnGetData( $(this).parents('tr') );
		magicPlan(sData[2]);

    });

   /*
	*
	* Cerramos el Modal de MagicPlan y lo reseteamos
	*
	*/    
	$('#close-magic').on( 'click', function () {
		$('#modalMagic').modal('hide');
    });


   /*
	*
	* Creamos un nuevo magicPlan
	*
	*/ 
	$('#saveMagic').on('click', function ( e ) {
		e.preventDefault();

		var id = $('#id_magic_user').val();
    	var datos = $('#formMagic').serialize();
    	var link = "?ajax_user&magicAdd=true&id=" + id;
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

			$('#formMagic')[0].reset();
			magicPlan(id);

		});


	});

   /*
	*
	* Abrimos el Modal de Nuevos Usuarios y bloqueamos salidas por teclado y fondo
	*
	*/
	$('#newUser').on( 'click', function () {
		$('#modal-usuarios').modal({backdrop: 'static', keyboard: false});
    });

   /*
	*
	* Cerramos el Modal de Nuevo Usuario y lo reseteamos
	*
	*/    
	$('#close-usuario').on( 'click', function () {
		$('#nuevoUsuario')[0].reset();
		$('#modal-usuarios').modal('hide');
    });

   /*
	*
	* Abrimos el modal para agregar nuevas cuentas SIP o IP
	*
	*/
    $('#datatable-user tbody').on( 'click', '#cuentaSip', function () {

    	var sData = table.fnGetData( $(this).parents('tr') );
    	cuentasSip( sData[2] );

    });

   /*
	*
	* Cerramos el modal para agregar nuevas cuentas SIP o IP
	*
	*/
	$('.close-cuentas').on( 'click', function () {

		$('#modal-cuentas').modal('hide');

    });

   /*
	*
	* Cerramos el modal para EDITAR nuevas cuentas SIP o IP
	*
	*/
	$('#close-edit-sip').on( 'click', function () {

		$('#ModalEditSip').modal('hide');
    	cuentasSip( $('#id_user').val() );

    });


   /*
	*
	* Editamos y guardamos el SIP
	*
	*/
	$('#save-edit-sip').on('click', function( e ) {
		e.preventDefault();
		var datos = $('#form_edit_sip').serialize();

		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&editSipSave=true",
			dataType: "json"

		}).done(function( data ) {


		}).always( function(){

			$('#ModalEditSip').modal('hide');
    		cuentasSip( $('#id_user').val() );

		});

	});


   /*
	*
	* Reseteamos el Modal de cuentas SIP - IP
	*
	*/
    $('#modal-cuentas').on('hidden.bs.modal', function (e) {

    	resetModalCuentas();

	});

   /*
	*
	* Savamos o Editamos el usuario nuevo del sistema (falta el edit)
	*
	*/
    $('#save-usuario').click( function( e ) {

    	e.preventDefault();
    	var datos = $('#nuevoUsuario').serialize();
    	var link = "?ajax_user&add=true";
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

			table.fnDraw();
			$('#nuevoUsuario')[0].reset();
			$('#modal-usuarios').modal('hide');

		});

    });

   /*
	*
	* Editamos usuarios del sistema
	*
	*/
    $('#datatable-user tbody').on( 'click', '#edit', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );
       	editarUsuario( sData[2] );
       	
    });


   /*
	*
	* Eliminacion de usuarios del sistema ( Falta eliminar sus cuentas SIP )
	*
	*/
    $('#datatable-user tbody').on( 'click', '#del', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );
		if( confirm("¿Esta Ud. seguro que desea ELIMINAR EL USUARIO?\n\nNOMBRE: " + sData[1] +"\nBALANCE: " + parseFloat(sData[3]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') +"$\nCREDITO: "+ parseFloat(sData[4]).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$" )) {

	       	$.ajax({

				type: "GET",
				url: "?ajax_user&del=true&id=" + sData[2],
				dataType: "json"

			}).done(function( data ) {

				table.fnDraw();
				$.notify({
					title: "<strong>Mensaje</strong>",
					message: data.mensaje
				});

			});	
		}	
    });

   /*
	*
	* Entrada a cuentas de usuarios ( Verificar entrada de resellers )
	*
	*/
    $('#datatable-user tbody').on( 'click', '#logIn', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );
       	window.location.href = "?inout&id=" + sData[2];
    });

       /*
	*
	* Recarga Electronica de usuarios
	*
	*/
    $('#save-recarga-elect').click( function( e ) {
    	e.preventDefault();

		$('#save-recarga-elect').attr('disabled','disabled');
    	var id = $('#id_user_elect').val();
    	datos = $('#recarga_electronica').serialize();
		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&rec_elect=true&id=" + id,
			dataType: "json"

		}).done(function( data ) {

			table.fnDraw();
			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function( data ){

			$('#modal-recargas').modal('hide');
			
		});

    });


   /*
	*
	* Recarga de usuarios VoIP
	*
	*/
    $('#save-recarga').click( function( e ) {
    	e.preventDefault();

    	$('#save-recarga').attr('disabled','disabled');
    	var id = $('#id_user_rec').val();
    	datos = $('#recarga_voip').serialize();
		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&rec_voip=true&id=" + id,
			dataType: "json"

		}).done(function( data ) {

			table.fnDraw();
			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function( data ){

			$('#modal-recargas').modal('hide');
			
		});

    });


   /*
	*
	* Recarga de usuarios 
	*
	*/
    $('#datatable-user tbody').on( 'click', '#recarga', function () {

    	var sData = table.fnGetData( $(this).parents('tr') );
    	cargarRecarga( sData[2] );
		$('#modal-recargas').modal({backdrop: 'static', keyboard: false});

    });

   /*
	*
	* Recarga de usuarios 
	*
	*/
    $('.close-recarga').click( function() {

    	$('#modal-recargas').modal('hide');

    });


   /*
	*
	* Reporte de Giros 
	*
	*/
    $('#save-giros').click( function( e ) {
    	e.preventDefault();

    	$('#save-giros').attr('disabled','disabled');
    	var id = $('#id_user').val();
    	datos = $('#reporte_giros').serialize();
		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&rep_giros=true&id=" + id,
			dataType: "json"

		}).done(function( data ) {

			table.fnDraw();
			$.notify({
				title: "<strong>Mensaje</strong>",
				message: data.mensaje
			});

		}).always( function( data ){

			$('#modal-recargas').modal('hide');
			
		});	

    });


   /*
	*
	* Configuramos el input de 'call-limit'
	*
	*/
	$("input[name='demo3']").TouchSpin();

   /*
	*
	* Creamos y guardamos la nueva cuenta SIP del usuario
	*
	*/
	$('.save-cuentas-sip').on('click', function( e ) {
		e.preventDefault();
		var id = $('#id_user').val();
		var datos = $('#new_sip').serialize();

		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&sip=true&id=" + id,
			dataType: "json"

		}).done(function( data ) {

			console.log(data);

		}).always(function() {

			resetModalCuentas();
			cuentasSip( $('#id_user').val() );

		});	

	});

   /*
	*
	* Creamos y guardamos la nueva cuenta IP del usuario
	*
	*/
	$('.save-cuentas-ip').on('click', function( e ) {
		e.preventDefault();
		var id = $('#id_user').val();
		var datos = $('#new_ip').serialize();

		$.ajax({

			type: "GET",
			data: datos,
			url: "?ajax_user&sip=true&id=" + id,
			dataType: "json"

		}).done(function( data ) {

			console.log(data);

		}).always(function(){

			resetModalCuentas();
			cuentasSip( $('#id_user').val() );

		});	

	});

});

/********************************************************************
 *  					Funciones del sistema						*
 ********************************************************************/

function sipEdit( id ) {

	$('#form_edit_sip')[0].reset();
	$('#edit_nat_sip option:selected').removeAttr('selected');
	$('#edit_sip').hide();
	$('#edit_ip').hide();

	$.ajax({

		type: "GET",
		url: "?ajax_user&sipEditar=true&idEdit=" + id,
		dataType: "json"

	}).done(function( data ) {

		console.log( data );

		if( data.edit == true ) {

			$('#edit_sip').show();
			$('#id_sip_edit').val( data.res.clave );
			$('#edit_name_sip').val( data.res.sip );
			$('#edit_secret_sip').val( data.res.secret );
			$('#edit_call_limit').val( data.res.llamada );
			$('#edit_nat_sip option:contains("'+ data.res.nat +'")').attr('selected','selected');


		} else {

			$('#edit_ip').show();
			$('#id_sip_edit').val( data.res.clave );
			$('#edit_name_ip').val( data.res.host );
			$('#edit_name_sip').val( data.res.sip );
			$('#edit_secret_sip').val( data.res.secret );
			$('#edit_call_limit').val( data.res.llamada );
			$('#edit_nat_sip option:contains("'+ data.res.nat +'")').attr('selected','selected');

		}

	}).always( function() {

		$('#modal-cuentas').modal('hide');
		$('#ModalEditSip').modal({backdrop: 'static', keyboard: false});

	});

}

function sipDel( id ) {

	if( confirm("¿Esta Ud. seguro que desea ELIMINAR LA CUENTA?") ) {

		$.ajax({

			type: "GET",
			url: "?ajax_user&DelSip&id=" + id,
			dataType: "json"

		}).done(function( data ) {


		}).always( function() {

			cuentasSip( $('#id_user').val() );

		});
	}
}


function passPw() {
		
	    var text = "";
		var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

		for ( var i = 0; i < 15; i++ ) {

			text += possible.charAt(Math.floor(Math.random() * possible.length));
		}

		//$('.SIPsecret').val(text);

		return text;

}

function cuentasSip( id ) {

	$('#modal-cuentas').modal({backdrop: 'static', keyboard: false});
	var link = "?ajax_user&sipid=true&id=" + id;
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		$('.sipnew').val( data.sip );
		$('#id_user').val( id );
		$('#nombre').empty();
		$('#nombre').append( data.name );
		$('#tCuentas').html(data.tabla);

		var total=parseInt(data.links.count);
		if(total%2==1){
			total++;
		}

		$('#links').html("");

		total = total / 2;

		for (var i = 1; i < total+1; i++) {
			var newLink='<input class="form-control" readonly="readonly" required="" type="text" value="http://atenea.somosclick.com/voip/index.php?getAtaSip&token='+data.links.user+'&ataID='+(i)+'&tipAta=1">';
			$('#links').append(newLink);
		}


	}).always( function(){

    	$('.SIPsecret').val( passPw() );

	});

}

function resetModalCuentas() {

	$('#new_sip')[0].reset();
	$('#new_ip')[0].reset();

	//reseteamos el nav
	$('#nAta').removeClass('active');
	$('#nIp').removeClass('active');
	$('#nSip').removeClass('active');
	$('#cuentas_sip').addClass('active');

	//reseteamos el tab
	$('#tabs-4-tab-4').removeClass('in active');
	$('#tabs-4-tab-3').removeClass('in active');
	$('#tabs-4-tab-2').removeClass('in active');
	$('#tabs-4-tab-1').addClass('in active');
}

function cargarRecarga( id ) {

	var link = "?ajax_user&recdata=true&id=" + id;
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done( function( data ){

		$('#save-recarga-elect').removeAttr('disabled');
		$('#save-recarga').removeAttr('disabled');
		$('#save-giros').removeAttr('disabled');

		$('#carga_f').empty();
		$('#name_rec').empty();

		$('#name_elect').empty();

		$('#balance_rec').empty();
		$('#credito_rec').empty();

		$('#balance_elec').empty();
		$('#credito_elec').empty();

		$('#carga_electronica').empty();

		$('#rec_dias').empty();
		$('#fecha_rec').empty();
		$('#name_giros').empty();
		$('#name_rec').append( data.user.nombre );
		$('#name_elect').append( data.user.nombre );
		$('#name_giros').append( data.user.nombre );
		$('#id_user_rec').val( data.user.clave );
		$('#id_user_free').val( data.user.clave );
		$('#id_user_giro').val( data.user.clave );
		$('#id_user_elect').val( data.user.clave );
		$('#pago_giro').val( data.user.deuda_giros );
		$('#balance_rec').append( "Balance VoIP: " + parseFloat(data.user.balance).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$");
		$('#credito_rec').append( "Credito VoIP: " + parseFloat(data.user.credito).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$");

		$('#balance_elec').append( "Balance Electronica: " + parseFloat(data.user.balance_electronica).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$");
		$('#credito_elec').append( "Credito Electronica: " + parseFloat(data.user.credito_electronica).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + "$");
		$('#rec_dias').append( data.saldo.tiempo + " Dias" );
		$('#fecha_rec').append( "<b>Fecha última recarga:</b> " + data.saldo.fecha );
		$('#carga_f').val( data.saldo.saldo );

	});

}


function magicPlan( id ) { 

	$.ajax({

		type: "GET",
		url: "?ajax_user&magic=true&id=" + id,
		dataType: "json"

	}).done(function( data ) {

		$('#magicPlan tbody').html(data.tabla);

	}).always(function() {

		$('#id_magic_user').val( id );
		$('#modalMagic').modal({backdrop: 'static', keyboard: false});

	});	

}

function magicDel( id ) {

	$.ajax({

		type: "GET",
		url: "?ajax_user&magicDel=true&id=" + id,
		dataType: "json"

	}).done(function( data ) {


	}).always(function() {

		var iduser = $('#id_magic_user').val();
		magicPlan(iduser);

	});


}


function infoUser( id ){

	$.ajax({

		type: "GET",
		url: "?ajax_user&info=true&id=" + id,
		dataType: "json"

	}).done(function( data ) {

		$("#info-img").attr("src", data.user.imagen );
		$("#info-name").html('<b>NOMBRE:</b> ' + data.user.nombre );
		$("#info-user").html( '<b>USUARIO:</b> ' + data.user.usuario );
		$("#info-mail").html( '<b>CORREO:</b> ' + data.user.correo );
		$("#info-tlf").html( '<b>TELEFONO:</b> ' + data.user.tlf );

		$("#info-direccion").html( '<span style="color: red"><i class="fa fa-location-arrow" aria-hidden="true"></i></span> ' + data.user.direccion );
		$("#info-departamento").html( '<span style="color: blue"><i class="fa fa-map-marker" aria-hidden="true"></i></span> ' + data.user.departamento );
		$("#info-municipio").html( '<span style="color: green"><i class="fa fa-map-marker" aria-hidden="true"></i></span> ' + data.user.municipio );

	}).always(function() {

		$('#modal-info').modal({backdrop: 'static', keyboard: false});

	});

}
