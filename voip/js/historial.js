$( document ).ready(function() {

   /*
	*
	* Configuariones de la tabla principal del historial del sistema
	*
	*/
	var table = $('#datatable-historial');

	table.dataTable({

		"lengthMenu": [ 15, 25, 50, 75, 100 ],
		bServerSide: true,
		bProcessing: true,
		sAjaxSource: table.data('url'),
		"ordering": false,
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


	$('.check-service').click(function( e ){

		console.log("click en servicios!");

	});



});