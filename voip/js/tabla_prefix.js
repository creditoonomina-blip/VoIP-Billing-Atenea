
$( document ).ready(function() {
    
	var table = $('#datatable-ajax');
	var buttons = "<button id=\"edit\" class=\"btn btn-primary-outline btn-sm\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button> <button id=\"del\" class=\"btn btn-danger-outline btn-sm\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i></button>";

	table.dataTable({
		"lengthMenu": [ 5, 25, 50, 75, 100 ],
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

	// ELIMINAMOS DATOS DE LA TABLA
	$('#datatable-ajax tbody').on( 'click', '#del', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );
		if ( confirm("¿Esta Ud. seguro que desea ELIMINAR EL REGISTRO?\n\nPREFIJO: ("+ sData[1] +") \nPAIS: " + sData[0]) ) {

	       	$.ajax({

				type: "GET",
				url: "?/servicios/ajax_gestion_prefijos&del=true&id=" + sData[2],
				dataType: "json"

			}).done(function( data ){

				if( data.save == true ) {

					table.fnDraw();

					new PNotify({
						title: 'Registrado!',
						text: data.msn,
						type: 'success'
					});

				} else {

					new PNotify({
						title: 'Error!',
						text: data.msn,
						type: 'danger'
					});
				}
			});	
		}	
    });

	// EDITAMOS DATOS DE LA TABLA
    $('#datatable-ajax tbody').on( 'click', '#edit', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );

		$('#editar_pais').val(sData[0]);
		$('#editar_prefijo').val(sData[1]);
		$('#id_prefijo').val(sData[2]);
		$('#myModal').modal('show');
    });

    // AGREGAMOS DATOS A LA TABLA
    $('#add_Prefijo').click( function(){

    	$('input').val('');
		$('#myModal').modal('show');

    });


    //MODAL (NUEVO USUARIO)
	$('#newUser').on( 'click', function () {

    	$('#modal-usuarios').modal({backdrop: 'static', keyboard: false});

    });

    // EDITA O AGREGA A LA BASE DE DATOS
    $('#save_prefijo').click( function() {

    	var pais = $('#editar_pais').val();
    	var prefijo = $('#editar_prefijo').val();
    	var id = $('#id_prefijo').val();

    	if( $('#id_prefijo').val() == '' ) {

    		var link = "?/servicios/ajax_gestion_prefijos&add=true&pais="+ pais +"&prefijo="+ prefijo;

    	} else {

    		var link = "?/servicios/ajax_gestion_prefijos&edit=true&id="+ id +"&pais="+ pais +"&prefijo="+ prefijo;
    	}

    	$.ajax({

			type: "GET",
			url: link,
			dataType: "json"

		}).done(function( data ){

			if( data.save == true ) {

				table.fnDraw();

				$('#myModal').modal('hide');

				new PNotify({
					title: 'Registrado!',
					text: data.msn,
					type: 'success'
				});

			} else {

				new PNotify({
					title: 'Error!',
					text: data.msn,
					type: 'danger'
				});
			}
		});

    });

});

function makeid() {

  var text = "";
  var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!*+-$/##$?¿";

  for ( var i = 0; i < 20; i++ )
    text += possible.charAt(Math.floor(Math.random() * possible.length));

  return text;
}

console.log(makeid());