<?php

	if(isset($this->Myform )){
		echo '<h4>Ingresar nueva solicitud</h4><hr>
		'.$this->Myform.'<br>';
	}


	echo '<h4>Solicitudes:</h4><hr><br>';

	//var_dump($this->Qdata);

	$rep = array(
		'estatus' => array(
			'titulo' => 'Estado de la Solicitud',
			'0'=>'En espera',
			'1'=>'En proceso',
			'2'=>'Finalizado',
			),
		);

	if(isset($this->r2)){
		$rep= array_merge($rep,$this->r2);
	}


if(is_array($this->Qdata))
	echo $this->arrayTable($this->Qdata,true,$rep,"");
?>
