var cabinaTime;

function hangup(v) {

    var oReq = new XMLHttpRequest();
    oReq.open("GET", "hangup.php?colgar="+v);
    oReq.send();
}

function trash( cuentasip ) {

    console.log("sip: " + cuentasip);
    var link = "?trash&trash==true&sip=" + cuentasip;
    $.ajax({

        type: "GET",
        url: link,
        dataType: "json"

    }).done( function( data ) { 

        console.log( data );

    });

}

$(document).ready(function() {

function cabinas() {

    clearTimeout(cabinaTime);
    cabinaTime = setTimeout(cabinas,10000);
    var link = "?liveC";
    $.ajax({

        type: "POST",
        url: link,
        dataType: "json"

    }).done(function( data ) {

    $('#ggMinFree').html( '<i class="fa fa-life-ring"></i> ' + data.min_free + " Min" );
    $('#ggSaldo').html( '<span class="font-icon font-icon-phone"></span> ' + data.balance + "$");
    $('#ggCredit').html('<span class="font-icon font-icon-phone"></span> ' + data.credit + "$");

    $('#ggBalRecElec').html('<i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> ' + data.balance_electronica + "$");
    $('#ggCreRecElec').html('<i class="fa fa-refresh"></i> <i class="fa fa-mobile"></i> ' + data.credito_electronica + "$");


    $('.cab').html( "<h4> Cabina Libre </h4>" );
    $('.cab').removeClass().addClass("card-block cab");
    for (var i = 0; i < Object.keys(data.reg).length; i++) {

        if( data.live != "" ) {

            var id = '#' + 'cab_' + Object.keys(data.live)[i];
            $(id).html( data.live[Object.keys(data.live)[i]] );

            var id = '#' + 'cab_' + Object.keys(data.estado)[i];
            if( data.estado[Object.keys(data.estado)[i]] == "Timbrando") { $(id).addClass("btn-warning"); }
            if( data.estado[Object.keys(data.estado)[i]] == "Hablando")  { $(id).addClass("btn-success"); }

        }

        var id = '#' + 'reg_' + Object.keys(data.reg)[i];
        $(id).html( data.reg[Object.keys(data.reg)[i]] );

        var id = '#' + 'monto_' + Object.keys(data.monto)[i];
        var monto = data.monto[ Object.keys(data.monto)[i] ];
        (monto > 0) ?  $(id).html( "<span style=\"color: #00FF00; font-weight: bold;\">$ "+ monto +"</span>" ) : $(id).html( "<span style=\"color: white;\">$ "+ monto +"</span>" );

        var lastms = data.lastms[ Object.keys(data.lastms)[i] ];
        if( lastms > 0 ) {

            var id = '#' + 'lastms_' + Object.keys(data.lastms)[i];
            $(id).attr('title', 'Cabina Activa');

            var id = '#' + 'colorms_' + Object.keys(data.lastms)[i];
            $(id).attr('style', 'color: #00FF00;');
           
        } else {

            var id = '#' + 'lastms_' + Object.keys(data.lastms)[i];
            $(id).attr('title', 'Cabina Inactiva');

            var id = '#' + 'colorms_' + Object.keys(data.lastms)[i];
            $(id).attr('style', 'color: red;');

        }

    }
    clearTimeout(cabinaTime);
    cabinaTime = setTimeout(cabinas,2000);

    }).always( function(){} );

} 

cabinas();


});