<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: Usuarios
* Autor: Victor Riveros
* Framework v0.7
* 
*
*/

$this->Vista("default"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 

	$this->contenido = 'Seleccione un usuario:
	<select name="user" id="listUsers"><option value="general">general</option><option value="pruebasast">pruebasast</option><option value="dinstar7">dinstar7</option><option value="dinstar6">dinstar6</option><option value="dinstar5">dinstar5</option><option value="dinstar1">dinstar1</option><option value="goip2">goip2</option><option value="goip3">goip3</option><option value="vps">vps</option></select>';

	
}

?> 