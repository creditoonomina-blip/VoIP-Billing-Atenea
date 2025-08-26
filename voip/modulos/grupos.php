<?php
/* 
* 		Veflat, C.A
*
* Modulo: Rutas
* Autor: Jhoubert Rincon
* Framework v0.7
* 
*
*/

$this->logeado(true);

	if($this->isUser(1)){
		
		if(isset($_GET['del'])){

			$id = $_GET['del'];
			$delQry = "DELETE FROM grupos_enrutamiento WHERE id='".$id."' LIMIT 1;";
			$delQry2 = "DELETE FROM enrutamiento WHERE grupo='".$id."';";

			if($this->execMysql($delQry)){
				if($rEliminadas = $this->execMysql($delQry2)){
					$this->mensaje="Se ha eliminado el grupo correctamente. <br> Se han eliminado todas ($rEliminadas) las rutas asociadas.";
				}else{
					$this->mensaje="Se ha eliminado el grupo correctamente. <br> No se han encontrado rutas asociadas.";
				}
			}else{
				$this->mensaje="Error al eliminar el grupo!";
			}
		}

		if(isset($_POST['nombre'])){
			$_POST['activo']=1;
			if($this->insertData($_POST,"grupos_enrutamiento")){
				$this->mensaje="Grupo agregado con exito!";
			}else{
				
				$this->mensaje="Error al agregar grupo!".$this->conexion->errno.' - - '.$this->conexion->error;
			}
		}
	}
	Jhou::$qwerty['enrutamientos'] = $this->getData("SELECT enrutamiento,count(*) as num FROM `usuarios` WHERE 1 GROUP BY enrutamiento");

	function getUsers($elm,$row){
		$cantidadUsers = isset(Jhou::$qwerty['enrutamientos'][$row['id']]) ? Jhou::$qwerty['enrutamientos'][$row['id']] : 0;
		return str_replace("%users%",$cantidadUsers, $elm);
	}

	$rep = array(
		'id' => array(
			'formato'=>'</span></a><a href="javascript:editarNombre(\'rowEd{id}\');" class="btn btn-sm btn-inline btn-primary-outline"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Editar</a> <a href="?ruta&g={field}" class="btn btn-sm btn-inline btn-success-outline"><i class="fa fa-server" aria-hidden="true"></i> Gestionar rutas</a> <a href="?'.MODULO.'&del={field}" Onclick="return confirmDelete(%users%);" title="Eliminar Grupo" class="btn btn-sm btn-inline btn-danger-outline"><i class="fa fa-trash" aria-hidden="true"></i></a>',
			'titulo'=>'Acciones',
			'_callback'=>'getUsers'
			),

		'nombre' => array('formato'=>'<div id="rowEd{id}">{field}</div>'),
	);

$iduser = $this->sessionGet('id');
$this->tblGrupos = $this->arrayTable($this->getData("SELECT nombre,id FROM grupos_enrutamiento WHERE 1",FULLROWS),0,$rep);


?>