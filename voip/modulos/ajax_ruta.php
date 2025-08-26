<?php
$this->vista("null");


$qryFilter  = "";

$order="";

$grupo = $_GET['grupo'];


if(isset($_GET['filter']) AND !empty($_GET['filter'])){

	$qryFilter = " AND (p.nombre LIKE '%".$_GET['filter']."%' OR e.prefix LIKE '".str_replace('x', '%',str_replace('X', '%',$_GET['filter']))."' OR e.agregar LIKE '".$_GET['filter']."' OR e.quitar LIKE '".$_GET['filter']."' OR concat(px.nombre,' (',e.prefix,')') LIKE '%".$_GET['filter']."%' )";
}




$sql = "SELECT concat(px.nombre,' <b>(',e.prefix,')</b>') as pn,e.quitar,e.agregar,p.nombre,e.tipo,e.no_saltar,e.activo,e.id FROM enrutamiento as e, proveedores as p, prefijos as px WHERE e.grupo = ".$grupo." AND e.proveedor = p.id $qryFilter AND px.prefijo = e.prefix ORDER BY prefix ASC,LENGTH(prefix) ASC,tipo ASC";



function actDes($elm,$row){
	if($elm == 1){
		return 	'<button onclick="activarDesactivar('.$row['id'].',\'adid_'.$row['id'].'\',\'\');" id="adid_'.$row['id'].'" class="btn btn-warning-outline btn-sm">Desactivar</button> &nbsp; <button onclick="deleteRuta('.$_GET["grupo"].','.$row['id'].',\'dr_'.$row['id'].'\');" id="dr_'.$row['id'].'" class="btn btn-danger-outline btn-sm">Eliminar</button>';
	}else{
		return '<button onclick="activarDesactivar('.$row['id'].',\'adid_'.$row['id'].'\',\'\');" id="adid_'.$row['id'].'" class="btn btn-success-outline btn-sm">&nbsp; Activar &nbsp;</button> &nbsp; <button onclick="deleteRuta('.$_GET["grupo"].','.$row['id'].',\'dr_'.$row['id'].'\');" id="dr_'.$row['id'].'" class="btn btn-danger-outline btn-sm">Eliminar</button>';
	}

}


function addBtn($e,$r){
	return 'z'.$e;
}

$modo = array('1'=>'Prioridad','2'=>'Porcentaje');
$x = $this->getData("SELECT 'modo', tipo FROM grupos_enrutamiento WHERE id='$grupo' LIMIT 1");

$reglas = array('no_saltar' => array(
		'1' => 'checked="checked"',
		'0' => '',
		'formato'=>'<input type="checkbox" {field} id="{id}" class="typCheck" onClick="no_saltar({id})">'),
		
		'tipo' => array(
				'formato'=>'<button onclick="ePrior({id},\'minus\');" class="btn btn-sm btn-default-outline" ><i class="fa fa-minus"></i></button> <b id="prior_{id}">{field}</b> <button onclick="ePrior({id},\'plus\');" class="btn btn-sm btn-default-outline"><i class="fa fa-plus"></i></button>',
				'titulo'=>$modo[$x['modo']]),
		'activo'=>array('_callback'=>'actDes'),
		'pn'=>array(
			'formato'=>'<label><input type="checkbox" class="iCheck" value="{id}"> {field}</label>'
			),

		'id' => array(
		'formato'=>''
			),

		);
/*
$reglas = array(


	
);
*/

$filas = ( isset($_GET['filas']) ? $_GET['filas'] : DEFAULT_LIMIT_PAGINATION);
$pagina = ( isset($_GET['pagina']) ? $_GET['pagina'] : 1);

echo json_encode($this->paginar($sql,$reglas,$pagina,$order,$filas));

