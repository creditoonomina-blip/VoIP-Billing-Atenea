<?php
$this->vista("null");
if($this->logeado(true)){


#===================================================================
#			buscar los datos de las rutas por prefijo
#===================================================================


	$cuenta = $this->getData("SELECT nombre FROM usuarios WHERE id='".$this->sessionGet("id")."'", true)[0];

	function conversorSegundosHoras( $row )
	{	
		$minutos  = floor($row / 60);
		$segundos = $row - ($minutos * 60);
	 
		return $minutos . " <b>:</b> " . $segundos;
	}

	$rep = array(

			'Duracion (Mins:segs)' => array('_callback'=>'conversorSegundosHoras'),
		);

	$Qdata = $this->getData("SELECT paises.nombre, historico.prefijo, SUM(duracion) as 'Duracion (Mins:segs)' from historico, paises where date(fecha) = date(now()) AND historico.prefijo = paises.prefijo AND historico.precio != '0' AND historico.duracion > '0' AND usuario = '{$cuenta['nombre']}' group by prefijo DESC ", true);
		
		if(is_array($Qdata))
		{	
			echo $this->ventasPrefijo = $this->arrayTable($Qdata,true,$rep,'table-striped table-hover','tablaventasPrefijo');

		}else{

			$this->ventasPrefijo = '<label class="label label-pill label-success">Sin Registros para mostrar</label>';
		}

}else{

	$this->redirect(LOGIN);
}
?>