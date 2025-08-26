<?php
$this->Vista("tarifasBase");
if($this->logeado(true))
{

//===========================================================================================================================
//										Editar O Eliminar Tarifas Base del sistema
//===========================================================================================================================




















//===========================================================================================================================
//										Mostrar tarifas Base del sistema
//===========================================================================================================================

			/*reglas*/
		$formato = '<button class="btn btn-warning" type="text"><i class="fa fa-pencil-square-o" ></i></button> <button class="btn btn-danger" type="text"><i class="fa fa-times" ></i></button>';

		$rep = array(

			'Edición' => array(
					'formato'=>$formato),
					'Pais' => array(
					'formato'=>'<span style=";font-weight:bold;">{field}</span>'),
		'-' => array(
		'formato'  => '<input id="{field}" type="checkbox" class="check_edit" value="{field}">'
				)
			);


		/*Query que trae la informacion que se muestra en la tabla de los clientes*/
		$Qdata = $this->getData("SELECT id as '-', descripcion as 'Pais', prefix as 'Prefijo', CONCAT(FORMAT(precio,2), ' $') as 'Precio',CONCAT(tarificacion,' seg') as 'Tarificación', CONCAT(periodo_gracia,' seg') as 'Gracia', id as 'Edición' FROM `tarifas` WHERE grupo_tarifa=1 AND iduser=1 ORDER BY descripcion ASC ",FULLROWS);
		
		if(is_array($Qdata))
		{	
			$this->tablaTarifasBase = $this->arrayTable($Qdata,true,$rep,"table-striped table-hover");

		}else{

			$this->tablaTarifasBase = '<label class="label label-pill label-success">Sin Registros para mostrar</label>';
		}
	}
	else{

		$this->no = true;

	}

?>