<?php
/* 
* 		RedVoz - Vattina Group
*
* Modulo: listUsers
* Autor: Victor Riveros
* Framework v0.7
* 
*
*/

$this->Vista("default"); //vista a cargar (null no carga nada)

if($this->logeado(true)){ // true para redireccionar a "?login" si no tiene sesion
	//... code here! 
	$auxSQL = "";

	if(isset($_GET['q'])){
		$auxSQL = "AND (u.nombre LIKE '%".$_GET['q']."%' OR u.usuario LIKE '%".$_GET['q']."%')";
	}

	$formato = '<a href="?addProv&u={field}" class="btn btn-default btn-xs">Proveedores</a> <a href="?user&j={field}" class="btn btn-warning btn-xs">Editar</a>  <a href="?delUser={field}" class="btn btn-danger btn-xs">Eliminar</a>';

	$rep = array(
		'Acciones' => array(
			'formato'=>$formato),

		'usuario' => array(
			'formato'=>'<span style="color:black;">{field}</span>'),

		'tipo' => array(

			'Revendedor'=>'{Acciones}{id}{field}<span style="color:blue;">Rev.</style>',
			'Proveedor'=>'<span style="color:green;">Prov.</style>',
			'Call Shop' => '<span style="color:orange;">C.S</style>',
			'Cliente' => '<span style="color:black;">Cli.</style>'),
		);
 
	$Qdata = $this->getData("SELECT u.nombre, u.usuario, u.balance, u.credito, u.moneda, t.nombre as tipo , u.id as Acciones FROM usuarios as u, tipo_usuarios as t WHERE u.iduser = ".$this->sessionGet("id")." AND t.id_grupo = u.id_grupo $auxSQL LIMIT 30",true);

	if(count($Qdata)>0){
		$this->contenido = '<h3>Usuarios</h3><hr>
		<form action="?'.MODULO.'" method="GET"><input type="hidden" name="listUsers"><input type="text" name="q"> <input type="submit"value="Buscar"> </form>


		<br>'.$this->arrayTable($Qdata,true,$rep,"table-striped table-hover");	
	}else{
		$this->contenido = '<h3>Usuarios</h3><hr><br>No hay usuarios para mostrar.';	
	}

}

?> 
