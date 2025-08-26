<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: Agregar proveedores a un Usuario.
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

		if($this->sessionGet("id_grupo") == 1){
			$sql = "SELECT proveedores.nombre as proveedor,user_prov.id as id FROM user_prov,usuarios,proveedores WHERE user_prov.proveedor = proveedores.id AND usuarios.id = user_prov.usuario AND user_prov.usuario = '".$_GET['u']."' ;";
			

			$usr=$this->getData("SELECT 'nombre',nombre FROM usuarios WHERE usuarios.id = '".$_GET['u']."';");

			$userForm = array(
				// tabla a manejar (SQL)
				'tabla' => 'user_prov',
				// Atributos del formulario.
				'form' => array('action'=>(isset($_GET['u']) ? "?".MODULO."&u=".$_GET['u'] : "?".MODULO)),
				'Proveedor' => array('name'=>'proveedor', 'type'=>'select', 'required'=>'required' ,'data'=>$this->getData("SELECT id,nombre FROM proveedores WHERE 1;")),
				'' => array('name'=>'usuario', 'type'=>'hidden', 'required'=>'required', 'value'=>$_GET['u'],),
				
			);


			if(isset($_GET['d']) AND $_GET['d'] != "")
			{	
				$sql = "DELETE FROM user_prov WHERE id = '".$_GET['d']."'";
				$this->execMysql($sql);
			}


			if(!isset($_GET['u'])){
				$this->redirect("?inicio");
			}

			$de = $this->makeAlienForm($userForm);
			
			$comb = array(
				'proveedor' => array(
					'formato'=>'<span style="color:black;">{field}</span>',
					),
				'id' => array(
					'titulo' => 'Eliminar',
					'formato' => '<a href="?addProv&d={id}&u='.$_GET['u'].'" class="btn btn-danger btn-xs">Eliminar</a>',
						),
				);

			$ht = $this->arrayTable($this->getData($sql,true),true,$comb,"table-hover table-striped");

			$this->contenido = $de.'<hr><h3 align="center" style="color:black;">'.($usr['nombre']).'</h3>'.$ht;

		}else{
			$this->no = true;
		}

	
}

?> 