<?php
/* 
* Framework v0.7
* 
*
*/


$this->Vista("default"); //vista a cargar (null no carga nada)
$this->no = false;
$this->edit = false;
if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 

		if($this->sessionGet("id_grupo") == 1 OR $this->sessionGet("id_grupo") == 9){


			$pg = $this->getData("SELECT id , proveedor  FROM `user_prov` WHERE ".($this->sessionGet("id_grupo") != 1 ? "usuario = '".$this->sessionGet('id')."'" : '1'));
			$all = "";


			foreach ($pg as $id => $value) {
				$all .= ($all == "" ? '' : ',').$value; 
			}

			$Gw = $this->getData("SELECT p.nombre, c.prefijo as Prefijo, SUM(billsec) as segundos, concat( TRUNCATE((SUM(billsec)/COUNT(billsec))/60,2),' Mins <small>(',COUNT(billsec),'Llamadas)</small>' ) as ACD, p.id as id 
FROM proveedores as p LEFT OUTER JOIN CDR as c  ON c.proveedor = p.id AND c.hora >= DATE_SUB(NOW(), INTERVAL 1 HOUR) 
WHERE p.id IN ($all)
 GROUP BY p.nombre, c.prefijo",true);
			
			include("getSIPS.php");
			$camb = array(

				'nombre' => array(
					'formato'=>'<b><a href="?'.MODULO.'&m={id}"  >{field}</a></b>',),

				'id' => array(
					'formato'=>'<a class="btn btn-warning btn-xs" href="?'.MODULO.'&m={field}">Editar</a> <a class="btn btn-success btn-xs" href="?livecalls&gw={id}">LiveCalls</a> <a class="btn btn-info btn-xs" href="?puertos&s={id}">Puertos</a>',
					'titulo'=>'Acciones'),

				'Prefijo' => array('' => '<span style="color:red;">N/D</span>',),
				'segundos' => array('' => '<span style="color:red;">N/D</span>',),
				'ACD' => array('' => '<span style="color:red;">N/D</span>',),

				);

			$camb['nombre'] = array_merge($camb['nombre'],$proveedoresT4);
			$this->contenido = '<h3 style="color:black;" align="center">Mis Gateways</h3>'.$this->arrayTable($Gw,true,$camb,"table-striped table-hover");


		}else{
			$this->no = true;
		}

	}

	?> 
