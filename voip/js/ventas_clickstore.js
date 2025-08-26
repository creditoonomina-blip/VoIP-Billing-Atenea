$( document ).ready(function() {

	$('.producto_click_store').on( 'click', function () {

		var id = $(this).data('id');
		var nombre = $(this).data('nombre');
		var precio = parseInt($(this).data('price'));

		var producto = "<tr> <td scope=\"row\">"+ id +"</td> <td>"+ nombre +"</td> <td>1</td> <td><input style=\"font-weight: bold\" class=\"form-control table-price\" type=\"text\" value=\""+ precio +"\"></td> <td class=\"text-center\"><span class=\"table-remove\"><button class=\"btn btn-inline btn-danger-outline btn-sm\"> <i class=\"fa fa-trash\"></i> </button></span></td> </tr>";
		$('#tabla_productos_click tbody').append( producto );

		var monto = calcularMonto( $('#tabla_productos_click') );
		$('#monto_venta_cs').val( monto );

	});


	$('#venta-clickstore').on( 'click', function () {

		$('#modalVentaClickStore').modal({backdrop: 'static', keyboard: false});

    });

    $('#close-venta-clickstore').on( 'click', function () {

		$('#modalVentaClickStore').modal('hide');
		$('#tabla_productos_click tbody').find('tr').remove();
		$('#venta_cs').val('');
		$('#send_json')[0].reset();

    });


    $('#tabla_productos_click tbody').on( 'keyup', '.table-price', function () {

    	var monto = calcularMonto( $('#tabla_productos_click') );
		$('#monto_venta_cs').val( monto );

	});

	$('#tabla_productos_click tbody').on( 'click', '.table-price', function () {

		$('#save-venta-clickstore').attr('disabled','disabled');
		$(this).val('');

	});

	$('#tabla_productos_click tbody').on( 'focusout', '.table-price', function () {

		this.value = this.value.replace(/\D/g,'');
		if(this.value == '') { this.value = 0; }
		var monto = calcularMonto( $('#tabla_productos_click') );
		$('#monto_venta_cs').val( monto );

	});


    $('#tabla_productos_click tbody').on( 'click', '.table-remove', function () {

		$(this).parents('tr').remove();

		var monto = calcularMonto( $('#tabla_productos_click') );
		$('#monto_venta_cs').val( monto );

	});

	function calcularMonto( table ) {

		var rowsLength = $(table.find('tbody tr')).length;
		var monto = 0;

		for (var i = 0; i < rowsLength; i++) {

			var tableRow = $(table.find('tbody tr')[i]);
			var precio = parseInt( tableRow.find(':input').val() );
			monto = monto + precio;
		}

		if(monto == 0 || isNaN( monto ) ) 
		{ 
			$('#save-venta-clickstore').attr('disabled','disabled'); 

		} else {

			$('#save-venta-clickstore').removeAttr('disabled');
		}

		return monto;

	}

    function htmlTableToJson(table, edit = 0, del = 1) {

        // If exists the cols: "edit" and "del" to remove from JSON just pass values = 1 to edit and del params
        var minus = edit + del;
        var data = [];
        var colsLength = $(table.find('thead tr')[0]).find('th').length - minus;
        var rowsLength = $(table.find('tbody tr')).length;

        // first row needs to be headers
        var headers = [];
        for (var i=0; i<colsLength; i++) {
            headers[i] = $(table.find('thead tr')[0]).find('th').eq(i).text();
        }

        // go through cells
        for (var i=0; i<rowsLength; i++) {

            var tableRow = $(table.find('tbody tr')[i]);
            var rowData = {};
            for (var j=0; j<colsLength; j++) {
                rowData[ headers[j] ] = tableRow.find('td').eq(j).text();
            }
            data.push(rowData);

        }       
        return data;
    }

    $('#save-venta-clickstore').on('click', function(e) {
    	e.preventDefault();
    	$('#save-venta-clickstore').attr('disabled','disabled');

    	var table = $('#tabla_productos_click');
    	var datos = JSON.stringify(htmlTableToJson(table));
    	$('#venta_cs').val( datos );

    	var link = "?ajax_click&venta_productos=true";
    	$.ajax({

			type: "POST",
			data: $('#send_json').serialize(),
			url: link,
			dataType: "json"

		}).done(function( data ) {

			$.notify({

	            icon: data.icono,
	            title: '<strong>Mensaje</strong>',
	            message: data.mensaje

	        },{

	            type: data.tipo

	        });


		}).always( function() {

			$('#modalVentaClickStore').modal('hide');
			$('#tabla_productos_click tbody').find('tr').remove();
			$('#venta_cs').val('');
			$('#send_json')[0].reset();

		});


    });



});