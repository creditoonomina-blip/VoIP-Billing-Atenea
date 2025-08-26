$( document ).ready(function() {

   /*
	*
	* Configuariones de la tabla
	*
	*/
	var table = $('#datatable-reportecs');

	table.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#id_user").val();

		   	$.ajax({

				type: "GET",
				url: "?ajax_totales=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id,
				dataType: "json"

			}).done(function( data ) {

				if(data.tipo == 4 ) {

					$( api.column( 4 ).footer() ).html( '<label class="label label-primary"><b>'+ data.costo +'$</b></label>' );

				} else {

					$( api.column( 4 ).footer() ).html( '<label class="label label-primary"><b>'+ data.precio +'$</b></label>' );
	            	$( api.column( 5 ).footer() ).html( '<label class="label label-warning"><b>'+ data.costo +'$</b></label>' );
	            	$( api.column( 6 ).footer() ).html( '<label class="label label-'+(data.utilidad < 1 ? 'danger':'success')+'"><b>'+ data.utilidad +'$</b></label>' );
					
				}

			});

		},
		"createdRow": function( row, data, dataIndex ) {
			conversor( row, data, dataIndex );
			checkNumber( row, data, dataIndex );
			checkFree( row, data, dataIndex );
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


   /*
	*
	* En estos metodos vamos a cambiar los datos por iconos
	*
	*/
	function checkFree( row, data, dataIndex ) {

		if( data[4] == "GRATIS" ) {

			$('td:eq(4)', row).html( '<span style="color: blue; font-weight: bold"> **'+ data[4] +'** </span>' );

		}

		if( data[5] == "GRATIS" ) {

			$('td:eq(5)', row).html( '<span style="color: blue; font-weight: bold"> **'+ data[5] +'** </span>' );

		}

		if( data[6] == "GRATIS" ) {

			$('td:eq(6)', row).html( '<span style="color: blue; font-weight: bold"> **'+ data[6] +'** </span>' );

		}

	}

	function checkNumber( row, data, dataIndex ) {

		if( data[6] < 1 ) {

			$('td:eq(6)', row).html( '<span style="color: red; font-weight: bold"> '+ data[6] +' </span>' );

		}
	}


	function conversor(row, data, dataIndex ) {

		var tiempo_en_segundos = data[3];
		var horas = Math.floor( tiempo_en_segundos / 3600);
		var minutos = Math.floor(( tiempo_en_segundos - ( horas * 3600 )) / 60);
		var segundos = tiempo_en_segundos - (horas * 3600) - (minutos * 60);

		var min = Math.ceil( tiempo_en_segundos / 60 );

		$('td:eq(3)', row).html( ( horas > 0 ? horas + ":" : '' ) + (minutos<10 ? '0'+minutos : minutos) + ":" + (segundos<10 ? '0'+segundos : segundos) + " ("+min+" min)" );

	}


});