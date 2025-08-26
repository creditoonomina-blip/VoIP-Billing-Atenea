(function(){




$("body").on("focusout","#usuario", function(){

	 	var username = $(this).val();      
        var dataString = 'username=' + username;

        $.ajax({

            type: "POST",
            url: "?ajax_usuario",
            data: dataString,
            success: function(data) {

                $("body #usuario_repetido").fadeIn(2000).html(data);

            }

        });

});

$("body").on("focusout","#mail", function() {

	 	var mail = $(this).val();      
        var dataString = 'mail=' + mail;

        $.ajax({

            type: "POST",
            url: "?ajax_usuario",
            data: dataString,
            success: function(data) {

                $("body #mail_repetido").fadeIn(2000).html(data);

            }

        });

});


$("#tipocliente").on("change",function(){

	if( $(this).val() == 2 ){

		var data = 	'<label class="form-label semibold" for="exampleInput">Dominio del revendedor</label>';
			data += '<div class="input-group">';
			data +='<div class="input-group-addon">';
			data +='<span class="fa fa-internet-explorer"></span>';
			data +='</div>';
			data +='<input name="dominio" class="form-control" type="text">';
			data +='</div>';

			$("#dominio_reseller").html(data);

	}else{

		$("#dominio_reseller").empty();

	}

});


})();