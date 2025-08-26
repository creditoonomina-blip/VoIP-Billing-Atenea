<?php
$this->vista("null");
$auxFilter  = "";

if(isset($_GET['filter']) AND !empty($_GET['filter'])){
	$auxFilter = "WHERE nombre LIKE '%".$_GET['filter']."%' OR prefijo LIKE '".$_GET['filter']."%' OR pais LIKE '%".$_GET['filter']."%'";
}
$sql = "SELECT nombre, LOWER(pais) as pais, prefijo FROM prefijos ".$auxFilter;

$filas = ( isset($_GET['filas']) ? $_GET['filas'] : DEFAULT_LIMIT_PAGINATION);
$pagina = ( isset($_GET['pagina']) ? $_GET['pagina'] : 1);

$reglas = array('pais'=>array('formato'=>'<i class="flag-icon flag-icon-{field}"></i>'));

echo json_encode($this->paginar($sql,$reglas,$pagina,"",$filas));


?>