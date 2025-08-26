$( document ).ready(function() {

   /*
	*
	* Configuariones de la tabla
	*
	*/
	var table = $('#datatable-electronicas-admin');

	table.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#id_user").val();

		   	$.ajax({

				type: "GET",
				url: "?ajax_electadmin=true&totales=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id,
				dataType: "json"

			}).done(function( data ) {

				console.log(data);

				$( api.column( 5 ).footer() ).html( '<label class="label label-primary"><b>'+ data['totales'] +'</b></label>' );
				$( api.column( 6 ).footer() ).html( '<label class="label label-success"><b>'+ data['admin'] +'</b></label>' );

			});

		},"createdRow": function( row, data, dataIndex ) {
			conversor( row, data, dataIndex );
		},
		"lengthMenu": [ 5, 25, 50, 75, 100 ],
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

	function text( text ) {


		alert(text);

	}

	function conversor(row, data, dataIndex ) {

		if( data[7] == 1 ) {

			$('td:eq(7)', row).html( '<span style="color: green; font-weight: bold"> Recarga Exitosa </span>' );

		} else {

			$('td:eq(7)', row).html( '<span style="color: red; font-weight: bold"> Recarga Rechazada </span>' );

		}

		//$('td:eq(5)', row).html( '<button title="'+ data[5] +'" class="btn btn-primary btn-sm"><i class="fa fa-info"></i></button>' );

	}



});