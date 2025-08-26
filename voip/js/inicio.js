var ajaxTime;


	setInterval( function() {

		$.ajax({

			type: "GET",
			url: "?ajax_system&datosSistemaSC=true",
			dataType: "json"

		}).done(function( data ) {

			//Graficos
			$('#discoPercent').attr("value", data.usoDiscoPorcentaje);
			$('#ramPercent').attr("value", data.RAM.porcentaje);
			$('#cpuPercent').attr("value", data.CPU);

			//Porcentajes
			$('#cpu_prct').html( data.CPU + '%' );
			$('#ram_prct').html( data.RAM.porcentaje + '%' );
			$('#disk_prct').html( data.usoDiscoPorcentaje + '%' );
			$('#load_avg0').html(data.LoadAvg[0]);
			$('#load_avg1').html(data.LoadAvg[1]);
			$('#load_avg2').html(data.LoadAvg[2]);

			$('#voipStatus').html( data.voip );
			$('#apacheStatus').html( data.apache );
			$('#mysqlStatus').html( data.mysql );

		});

    }, 5000); 


	$.ajax({

		type: "GET",
		url: "?ajax_reporte&ventasInitc3=true",
		dataType: "json"

	}).done(function( data ) {

			var barChartInit = c3.generate({
		        bindto: '#bar-chart-ventas',
		        data: {
		        	x : 'x',
		        	json: data,
		            type: 'bar',
		        },
		        bar: {

            		width: {
                		ratio: 0.9
            		}
        		},
				axis: {
			       	x: {
			            type: 'category' // this needed to load string x value
			        },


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

	var gaugeChart = c3.generate({
        bindto: '#gauge-chart',
        data: {
            columns: [
                ['% Canales utilizados', 0]
            ],
            type: 'gauge',
            onclick: function (d, i) { console.log("onclick", d, i); },
            onmouseover: function (d, i) { console.log("onmouseover", d, i); },
            onmouseout: function (d, i) { console.log("onmouseout", d, i); }
        },
        gauge: {
        },
        color: {
            pattern: ['#60B044', '#60B044', '#F6C600', '#F97600'], // the three color levels for the percentage values.
            threshold: {
                values: [22, 44, 66, 85]
            }
        }
    });

    var gaugeChartLinea = c3.generate({
        bindto: '#gauge-chart-lineas',
        data: {
            columns: [
                ['% Llamadas conectadas', 0]
            ],
            type: 'gauge',
            onclick: function (d, i) { console.log("onclick", d, i); },
            onmouseover: function (d, i) { console.log("onmouseover", d, i); },
            onmouseout: function (d, i) { console.log("onmouseout", d, i); }
        },
        gauge: {
        },
        color: {
            pattern: ['#FF0000', '#F97600', '#F97600', '#60B044'], // the three color levels for the percentage values.
            threshold: {
                values: [22, 44, 66, 85]
            }
        }
    });

function calls() {

	clearTimeout(ajaxTime);
	ajaxTime = setTimeout('calls()',60000);

	var link = "?ajax_inicio";
	$.ajax({

		type: "GET",
		url: link,
		dataType: "json"

	}).done(function( data ) {

		$('#timbrando').html( data.timbrando );
		$('#conectadas').html( data.conectadas );
		$('#totales').html( data.total );

		$('.hour').html( data.hora );
		$('.min').html( data.min );
		$('.sec').html( data.sec );


		gaugeChart.load({

	        columns: [
	            ['% Canales utilizados', (data.total / 101) * 100 ]
	        ]

	    });


		gaugeChartLinea.load({

	        columns: [
	            ['% Llamadas conectadas', ( data.conectadas / data.total ) * 100 ]
	        ]

	    });


	}).always( function() {
		clearTimeout(ajaxTime);
		ajaxTime = setTimeout('calls()',2000);
	});
}


$( document ).ready(function() {

	$('#close-act').on('click', function(){

		$('#modalAct').modal('hide');

	});

	$('#actUser').on('click', function ( e ) {
		e.preventDefault();

		if( $('#tlfAct').val() == "" ) {

			$('#tlfAct').focus();
			$('#tlfAct').addClass('form-control-error');

		} else if( $('#mailAct').val() == "" ) {

			$('#mailAct').focus();
			$('#mailAct').addClass('form-control-error');

		}else if( $('#dirAct').val() == "" ) {

			$('#dirAct').focus();
			$('#dirAct').addClass('form-control-error');

		} else {

	    	var datos = $('#formActUser').serialize();
	    	var link = "?ajax_actualizar_usuario&act=true";
	    	$.ajax({

				type: "GET",
				data: datos,
				url: link,
				dataType: "json"

			}).done(function( data ) {

				$.notify({
					title: "<strong>Mensaje</strong>",
					message: data.msn
				});

			}).always( function() {

				$('#formActUser')[0].reset();
				$('#modalAct').modal('hide');

			});

		}

	});

	var splineChart = c3.generate({
        bindto: '#spline-chart',
        data: {
            columns: [
                ['Conectadas', 30, 200, 100, 400, 150, 250],
                ['No Conectadas', 130, 100, 140, 200, 150, 50]
            ],
            type: 'spline'
        }
    });

	setTimeout('calls()',2000);

});