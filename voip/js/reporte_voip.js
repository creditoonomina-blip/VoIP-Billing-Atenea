$( document ).ready(function() {

	var desde = $("#dateDesde").val();
	var hasta = $("#dateHasta").val();

	$.ajax({

		type: "GET",
		url: "?ajax_reporte&ventasc3=true&desde=" + desde + "&hasta=" + hasta,
		dataType: "json"

	}).done(function( data ) {

		console.log( data );

			var splineChart = c3.generate({
		        bindto: '#ventas-mes-sc',
		        data: {
		        	x : 'x',
		        	json: data,
		        	groups: [

            			['Vzla', 'Col', 'Otros']
        			],
		            type: 'bar',

		        },
				axis: {
			        x: {

			            type: 'category', // this needed to load string x value
			            tick: { rotate: 75, multiline: false },
						//height: 130
					}
			    },
			    grid: {
        			
        			y: {
			            lines: [

			                {value: 650000, text: 'Punto Equilibrio'}

			            ]
        			}
    			}
		    });

	});


   /*
	*
	* Configuariones de la tabla
	*
	*/
	var table = $('#datatable-reporte');

	table.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#id_user").val();

			if( $('#isReseller').val() == 1 ) { var link = "?ajax_totales=true&reseller=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id; } 
			else { link = "?ajax_totales=true&admin=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id; }

		   	$.ajax({

				type: "GET",
				url: link,
				dataType: "json"

			}).done(function( data ) {


				if( $('#isReseller').val() == 1 ) {

					$( api.column( 6 ).footer() ).html( '<label class="label label-primary"><b>'+ data.precio +'$</b></label>' );
		            $( api.column( 7 ).footer() ).html( '<label class="label label-warning"><b>'+ data.costo +'$</b></label>' );
		            $( api.column( 8 ).footer() ).html( '<label class="label label-'+(data.utilidad < 1 ? 'danger':'success')+'"><b>'+ data.utilidad +'$</b></label>' );

				} else {

					$( api.column( 7 ).footer() ).html( '<label class="label label-primary"><b>'+ data.precio +'$</b></label>' );
		            $( api.column( 8 ).footer() ).html( '<label class="label label-warning"><b>'+ data.costo +'$</b></label>' );
		            $( api.column( 9 ).footer() ).html( '<label class="label label-'+(data.utilidad < 1 ? 'danger':'success')+'"><b>'+ data.utilidad +'$</b></label>' );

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

		if( $('#isReseller').val() == 1 ) {

			if( data[6] == "GRATIS" ) { $('td:eq(6)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[6] +' </span>' ); }
			if( data[7] == "GRATIS" ) { $('td:eq(7)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[7] +' </span>' ); }
			if( data[8] == "GRATIS" ) { $('td:eq(8)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[8] +' </span>' ); }
			
		} else {

			if( data[7] == "GRATIS" ) { $('td:eq(7)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[7] +' </span>' ); }
			if( data[8] == "GRATIS" ) { $('td:eq(8)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[8] +' </span>' ); }
			if( data[9] == "GRATIS" ) { $('td:eq(9)', row).html( '<span style="color: blue; font-weight: bold"> '+ data[9] +' </span>' ); }

		}

	}

	function checkNumber( row, data, dataIndex ) {

		if( $('#isReseller').val() == 1 ) {  if( data[8] < 1 ) {  $('td:eq(6)', row).html( '<span style="color: red; font-weight: bold"> '+ data[6] +' </span>' ); } } 
		else {  if( data[9] < 1 ) {  $('td:eq(7)', row).html( '<span style="color: red; font-weight: bold"> '+ data[7] +' </span>' );  } }

	}


	function conversor(row, data, dataIndex ) {



		if( $('#isReseller').val() == 1 ) { var tiempo_en_segundos = data[5]; }
		else { var tiempo_en_segundos = data[6]; }
		var horas = Math.floor( tiempo_en_segundos / 3600);
		var minutos = Math.floor(( tiempo_en_segundos - ( horas * 3600 )) / 60);
		var segundos = tiempo_en_segundos - (horas * 3600) - (minutos * 60);

		var min = Math.ceil( tiempo_en_segundos / 60 );

		if( $('#isReseller').val() == 1 ) { $('td:eq(5)', row).html( ( horas > 0 ? horas + ":" : '' ) + (minutos<10 ? '0'+minutos : minutos) + ":" + (segundos<10 ? '0'+segundos : segundos) + " ("+min+" min)" ); } 
		else { $('td:eq(6)', row).html( ( horas > 0 ? horas + ":" : '' ) + (minutos<10 ? '0'+minutos : minutos) + ":" + (segundos<10 ? '0'+segundos : segundos) + " ("+min+" min)" ); }

	}

});