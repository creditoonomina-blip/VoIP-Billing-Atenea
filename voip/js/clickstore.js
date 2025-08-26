$( document ).ready(function() {

	var desde = $("#dateDesde").val();
	var hasta = $("#dateHasta").val();
	var id = $("#cyberClick_id").val();

	$.ajax({

		type: "GET",
		url: "?ajax_click&ventasc3=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id,
		dataType: "json"

	}).done(function( data ) {

		console.log( data );

			var splineChart = c3.generate({
		        bindto: '#spline-chart',
		        data: {
		        	x : 'x',
		        	json: data,
		        	groups: [

            			['Internet', 'Extras', 'VoIP']
        			],
		            type: 'bar',
		            colors: {

			            'Internet': '#FF8000',
			            'Extras': '#FF0000',
			            'VoIP': '#408000',
			            'Total': '#0080FF'
			        }
		        },
				axis: {
			        x: {
			            type: 'category' // this needed to load string x value
			        }
			    }
		    });

	});


   /*
	*
	* Configuariones de la tabla
	*
	*/

	var table = $('#datatable-clickstore');

	table.dataTable({

		"footerCallback": function( row, data, start, end, display ) {
			
			var api = this.api(), data;

			var desde = $("#dateDesde").val();
			var hasta = $("#dateHasta").val();
			var id = $("#cyberClick_id").val();

		   	$.ajax({

				type: "GET",
				url: "?ajax_click&reporteclick=true&desde=" + desde + "&hasta=" + hasta + "&id=" + id,
				dataType: "json"

			}).done(function( data ) {

				console.log( data[0] );

				$( api.column( 1 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].internet +'$</b></label>' );
				$( api.column( 2 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].extras +'$</b></label>' );
				$( api.column( 3 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].voip +'$</b></label>' );
				$( api.column( 4 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].recargas +'$</b></label>' );
				$( api.column( 5 ).footer() ).html( '<label class="label label-primary"><b>'+ data[0].giros +'$</b></label>' );
				$( api.column( 6 ).footer() ).html( '<label class="label label-primary"><b>'+ data[0].depositos +'$</b></label>' );
				$( api.column( 7 ).footer() ).html( '<label class="label label-primary"><b>'+ data[0].extracciones +'$</b></label>' );

				$( api.column( 9 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].entrada +'$</b></label>' );
				$( api.column( 11 ).footer() ).html( '<label class="label label-success"><b>'+ data[0].total +'$</b></label>' );


			});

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


    $('#click_internet').mask('000,000,000', {reverse: true} );
	$('#click_extras').mask('000,000,000', {reverse: true} );
	$('#click_perdonado').mask('000,000,000', {reverse: true} );
	$('#click_depositos').mask('000,000,000', {reverse: true} );
	$('#click_extracciones').mask('000,000,000', {reverse: true} );
	$('#click_caja').mask('000,000,000', {reverse: true} );

	$('#save-ventas').click( function( e ) {
		e.preventDefault();

		if( $('#click_internet').val() != '' ) {

			$('#save-ventas').attr('disabled','disabled');
			var datos = $('#formventas').serialize();
	    	var link = "?ajax_click&ventas=true";
	    	$.ajax({

				type: "POST",
				data: datos,
				url: link,
				dataType: "json"

			}).done(function( data ) {

				$.notify({
					title: "<strong>Mensaje</strong>",
					message: data.msn
				});

			}).always(function(){

				$('#formventas')[0].reset();
				window.location.replace("?clickstore");

			});

		} else {

			$.notify({
	            icon: 'font-icon font-icon-warning',
	            title: '<strong>ERROR AL CALCULAR VENTA DE INTERNET</strong>',
	            message: 'Debe subir el archivo CSV del <strong>Control-Cyber</strong> para calcular la venta de INTERNET'
	        },{
	            type: 'danger'
	        });

		}

    });




});