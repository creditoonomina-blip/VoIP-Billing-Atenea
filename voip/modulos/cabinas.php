<?php 
/* 
* SomosClick S.A.S
*
* Modulo: Cabinas
* Autor: Gianfranco Giordano
* Framework v2.0
*
*/

$this->no = false;
$this->edit = false;
if($this->logeado(true)) {
	
	$this->cabinas = $this->getData("SELECT name, id_user as usuario, lastms FROM pkg_sip WHERE pkg_sip.id_user = '".$this->sessionGet('id')."'", true);

}

?>