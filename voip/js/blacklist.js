$( document ).ready(function() {

   /*
	*
	* Configuariones de la tabla principal de usuarios del sistema
	*
	*/
	var table = $('#datatable-blacklist');
	var button = "<button title=\"Elimniar\" id=\"del\" class=\"btn btn-danger\"><i class=\"fa fa-trash-o\" aria-hidden=\"true\"></i> Eliminar</button>&nbsp";
	table.dataTable({

		"createdRow": function( row, data, dataIndex ) {},
		"lengthMenu": [ 25, 50, 75, 100 ],
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: table.data('url'),
		"ordering": false,
	   "columnDefs": [ {
		            "targets": -1,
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


    $('#datatable-blacklist tbody').on( 'click', '#del', function () {

       	var sData = table.fnGetData( $(this).parents('tr') );
		if( confirm( "¿Esta Seguro que desea eliminar este numero de la lista negra?" ) ) {

	       	$.ajax({

				type: "GET",
				url: "?ajax_blacklist&del=true&id=" + sData[3],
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

});