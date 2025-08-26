<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: Solicitud
* Autor: Victor Riveros
* Framework v0.7
* 
*
*/

//$this->Vista("solicitud"); //vista a cargar (null no carga nada)

if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 
	if($this->sessionGet('id_grupo') == 1){
		// es del grupo admin id,iduser,serial_imei,modelo,extra
		$this->Qdata = $this->getData("SELECT id,iduser,serial_imei,modelo,extra,estatus,id as ind FROM solicitudes WHERE 1 LIMIT 30",true);
		
		$this->r2 = array(
			'ind' => array(
				'titulo' => 'Accion',
				'formato'=>'<a href="?solicitud&x={field}">Modificar</a>',
				),
			);


	}elseif($this->sessionGet('id_grupo') == 2){
		// es del grupo user		
		/************Crear form si tiene creditos************/
		if($this->mysqlExist("SELECT id FROM balances WHERE iduser='".$this->sessionGet('id')."'")){

			$solicitudForm = array(
				'tabla' => 'solicitudes',
				'Serial o Imei' => 'serial_imei',
				'Modelo' => 'modelo',
				'Informacion Adicional' => 'extra'
			);

			$this->setVisibleName(true);
			$this->Myform = $this->makeAlienForm($solicitudForm);

		}
		else{
			$this->Myform = "Usted no posee suficientes creditos para realizar una nueva solicitud..";
		}
		/****************************************************/


		$iduser = $this->sessionGet('id');
		$this->Qdata = $this->getData("SELECT * FROM solicitudes WHERE id_user=$iduser LIMIT 30");
	}
}


?> 
