(function(){

    var desde = 'desdeVar';
    var hasta = 'hastaVar';
    var dataString = 'desde=' + desde + '&hasta=' + hasta;

    $.ajax({

        type: "GET",
        url: "?ajax_ventas",
        data: dataString,
        success: function( data ) {

            $("#vprefijo").html( data );
        }

    });

})();