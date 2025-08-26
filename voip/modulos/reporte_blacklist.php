<?php

$this->Vista("default");

$this->contenido = "Sin Llamadas a BlackList";

if($this->logeado(true)) {
	if($this->isUser(1)){

		$data = $this->getData("SELECT user,clid,channel,mensaje,hora FROM log WHERE mensaje LIKE 'Blacklist%' LIMIT 5000",true);

		if(is_array($data)) foreach ($data as $key => $val) {
			$condiciones = array(
				'mensaje'=> array('nombre'=>' _ '),
				'channel'=> array('nombre'=>' destino '),
				);

			$cont = $this->arrayTable($data,1,$condiciones,'table-hover table-striped').'<script type="text/javascript">$(\'#example\').DataTable({"pageLength": 30});</script>';
 
			$this->contenido = $cont;

		}
	}
}

?>
