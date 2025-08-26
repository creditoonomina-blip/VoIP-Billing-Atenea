<script type="text/javascript">
function credito(value){

	if (value=='2') {
		$("#banco").prop('readonly', true);
		$("#transaccion").prop('readonly', true);
	}

	if (value=='0') {
		$("#banco").prop('readonly', false);
		$("#transaccion").prop('readonly', false);
	}
}

function ver_historial(){
	window.location='?historial_pagos';
}
function ver_reporte(){
	$("#ver_reporte").show();
	$("#ver_payu").hide();
	$("#ver_paypal").hide();
}
/*
function ver_paypal(){

$("#ver_paypal").show();
$("#ver_payu").hide();
$("#ver_reporte").hide();

}


function ver_payu(){

$("#ver_payu").show();
$("#ver_paypal").hide();
$("#ver_reporte").hide();


}




//PAYU
//
//


function payu(value){


	//alert(value);


if (value==20000) {

$("#cop20").show();
$("#cop30").hide();	
$("#cop50").hide();	
$("#cop100").hide();		
$("#cop250").hide();	



};


if (value==30000) {

$("#cop30").show();
$("#cop20").hide();	
$("#cop50").hide();	
$("#cop100").hide();		
$("#cop250").hide();	



};





if (value==50000) {

$("#cop50").show();
$("#cop30").hide();	
$("#cop20").hide();	
$("#cop100").hide();		
$("#cop250").hide();	



};



if (value==100000) {

$("#cop100").show();
$("#cop30").hide();	
$("#cop50").hide();	
$("#cop200").hide();		
$("#cop250").hide();	



};




if (value==250000) {

$("#cop250").show();
$("#cop30").hide();	
$("#cop50").hide();	
$("#cop100").hide();		
$("#cop20").hide();	



};

*/


//}






</script>

<?php
	echo $this->contenido;
?>
