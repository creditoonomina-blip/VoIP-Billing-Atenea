
function editarUsuario( id ) {


	var dataString = 'id=' + id;
        $.ajax({

            type: "GET",
            url: "?ajax_editUser",
            data: dataString,
            success: function( data ) {

                $("#userEdit").html( data );
            }

        });

        $('#modaledit').modal({backdrop: 'static', keyboard: false});

}